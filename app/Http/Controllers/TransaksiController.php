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
    public function index()
    {
        $transaksi = Transaksi::with(['kendaraan', 'area', 'tarif', 'user'])->where('status', 'masuk')->orderBy('waktu_masuk', 'desc')->get();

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
            'plat_nomor' => 'required|string|max:15|regex:/^[A-Z0-9 -]+$/i', // Memastikan format plat masuk akal
            'tarif_id' => 'required|exists:tarifs,id',
            'area_id' => 'required|exists:areas,id',
        ]);

        $area = Area::findOrFail($request->area_id);
        if ($area->terisi >= $area->kapasitas) {
            return back()->withErrors(['area_id' => 'Gagal! Area parkir ' . $area->nama_area . ' sudah penuh.'])->withInput();
        }

        $kendaraan = Kendaraan::firstOrCreate(
            ['plat_nomor' => strtoupper($request->plat_nomor)],
            ['warna' => null, 'pemilik' => null]
        );

        $area = Area::findOrFail($request->area_id);
        if ($area->terisi >= $area->kapasitas) {
            return back()->withErrors(['area_id' => 'Gagal! Area parkir ' . $area->nama_area . ' sudah penuh.'])->withInput();
        }

        $kendaraan = Kendaraan::firstOrCreate(
            ['plat_nomor' => strtoupper($request->plat_nomor)],
            ['warna' => null, 'pemilik' => null]
        );

        $transaksi = Transaksi::create([
            'area_id' => $area->id,
            'kendaraan_id' => $kendaraan->id,
            'tarif_id' => $request->tarif_id,
            'user_id' => Auth::id(),
            'waktu_masuk' => now(),
            'status' => 'masuk',
        ]);

        $area->increment('terisi');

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

        $waktu_keluar = now();

        $waktu_masuk = \Carbon\Carbon::parse($transaksi->waktu_masuk);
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

        $transaksi->area->decrement('terisi');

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
}