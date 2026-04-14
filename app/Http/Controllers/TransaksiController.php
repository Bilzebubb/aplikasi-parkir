<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Tarif;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['kendaraan', 'area', 'user', 'tarif'])->where('status', 'masuk')->orderBy('waktu_masuk', 'desc');

        if ($request->has('cari') && $request->cari != '') {
            $kataKunci = $request->cari;
            
            $query->whereHas('kendaraan', function ($q) use ($kataKunci) {
                $q->where('plat_nomor', 'LIKE', '%' . $kataKunci . '%');
            });
        }

        $transaksi = $query->paginate(10)->withQueryString();

        return view('petugas.transaksi.index', compact('transaksi'));
    }
    public function create()
    {
        $tarifs = Tarif::all();
        $areas = Area::all();

        return view('petugas.transaksi.create', compact('tarifs', 'areas'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:15|regex:/^[A-Z0-9 -]+$/i', 
            'warna' => 'required',
            'pemilik' => 'required',
            'tarif_id' => 'required|exists:tarifs,id',
            'area_id' => 'required|exists:areas,id',
        ]);

        $cekParkir = Transaksi::whereHas('kendaraan', function ($query) use ($request) {
            $query->where('plat_nomor', strtoupper($request->plat_nomor));
        })->where('status', 'masuk')->first();

        if ($cekParkir) {
            return back()->withErrors(['plat_nomor' => 'Gagal! Kendaraan dengan plat ' . strtoupper($request->plat_nomor) . ' saat ini MASIH BERADA di dalam area parkir.'])->withInput();
        }

        $tarif = Tarif::findOrFail($request->tarif_id);
        $area = Area::findOrFail($request->area_id);

        if ($tarif->jenis_kendaraan == 'motor') {
            if ($area->terisi_motor >= $area->kapasitas_motor) {
                return back()->with('error', 'Gagal! Kapasitas Motor di area ini sudah penuh.');
            }
            $area->increment('terisi_motor', 1);
            $area->increment('terisi', 1);
        } elseif ($tarif->jenis_kendaraan == 'mobil') {
            if ($area->terisi_mobil >= $area->kapasitas_mobil) {
                return back()->with('error', 'Gagal! Kapasitas Mobil di area ini sudah penuh.');
            }
            $area->increment('terisi_mobil', 1);
            $area->increment('terisi', 1);
        } elseif ($tarif->jenis_kendaraan == 'lainnya') {
            if (($area->terisi_mobil + 2) > $area->kapasitas_mobil) {
                return back()->with('error', 'Gagal! Sisa Kapasitas Mobil tidak cukup. Kendaraan besar butuh 2 slot mobil kosong.');
            }
            $area->increment('terisi_mobil', 2);
            $area->increment('terisi', 2);
        }

        $kendaraan = Kendaraan::updateOrCreate(
            ['plat_nomor' => strtoupper($request->plat_nomor)],
            [
                'warna' => $request->warna,
                'pemilik' => $request->pemilik,
                'jenis_kendaraan' => $tarif->jenis_kendaraan,
                'user_id' => Auth::id(),
                ]
        );

        $transaksi = Transaksi::create([
            'area_id' => $area->id,
            'kendaraan_id' => $kendaraan->id,
            'tarif_id' => $request->tarif_id,
            'user_id' => Auth::id(),
            'waktu_masuk' => now(),
            'status' => 'masuk',
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Mencatat Kendaraan masuk: ' . $kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('transaksi.index')->with('success' , 'Kendaraan berhasil masuk!');
    }
    public function keluar(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $area = Area::findOrFail($transaksi->area_id);
        $jenis_kendaraan = $transaksi->tarif->jenis_kendaraan;

        if ($jenis_kendaraan == 'motor') {
            $area->decrement('terisi_motor', 1);
            $area->decrement('terisi', 1);
        } elseif ($jenis_kendaraan == 'mobil') {
            $area->decrement('terisi_mobil', 1);
            $area->decrement('terisi', 1);
        } elseif ($jenis_kendaraan == 'lainnya') {
            $area->decrement('terisi_mobil', 2);
            $area->decrement('terisi', 2);
        }

        $waktu_keluar = now();

        $waktu_masuk = Carbon::parse($transaksi->waktu_masuk);
        $selisih_menit = $waktu_masuk->diffInMinutes($waktu_keluar);

        $durasi_jam = ceil($selisih_menit / 60);

        if ($durasi_jam < 1) {
            $durasi_jam = 1;
        }

        $biaya_total = $durasi_jam * $transaksi->tarif->tarif_per_jam;

        $transaksi->update([
            'waktu_keluar' => $waktu_keluar,
            'durasi_jam' => $durasi_jam,
            'biaya_total' => $biaya_total,
            'status' => 'keluar',
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Memproses keluar plat: ' . $transaksi->kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('transaksi.struk', $transaksi->id)->with('success', 'Kendaraan berhasil keluar!');
    }

    public function struk($id)
    {
        $transaksi = Transaksi::with(['kendaraan', 'area', 'tarif', 'user'])->findOrFail($id);

        if ($transaksi->status == 'masuk') {
            return redirect()->route('transaksi.index')->withErrors(['error' => 'Kendaraan belum Keluar!']);
        }

        return view('petugas.transaksi.struk', compact('transaksi'));
    }
    public function cekKendaraan(Request $request)
    {
        $kendaraan = Kendaraan::where('plat_nomor', strtoupper($request->plat_nomor))->first();

        if ($kendaraan) {
            $transaksiTerakhir = Transaksi::where('kendaraan_id', $kendaraan->id)->orderBy('id', 'desc')->first();

            return response()->json([
                'status' => 'ditemukan',
                'pemilik' => $kendaraan->pemilik,
                'warna' => $kendaraan->warna,
                'tarif_id' => $transaksiTerakhir ? $transaksiTerakhir->tarif_id : null
            ]);
        }

        return response()->json(['status' => 'kosong']);
    }
}