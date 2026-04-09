<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use App\Models\Transaksi;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dataKendaraan(Request $request)
    {
        $query = Kendaraan::orderBy('created_at', 'desc');

        if ($request->filled('cari')) {
            $query->where('plat_nomor', 'LIKE', '%' . $request->cari . '%');
        }

        $kendaraans = $query->paginate(10)->withQueryString();
        return view('admin.kendaraan.index', compact('kendaraans'));
    }
    public function createKendaraan()
    {
        $tarifs = Tarif::all();
        return view('admin.kendaraan.create', compact('tarifs'));
    }
    public function storeKendaraan(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|unique:kendaraans,plat_nomor',
            'pemilik' => 'required',
            'warna' => 'required',
            'jenis_kendaraan' => 'required',

        ]);

        $kendaraan = Kendaraan::create([
            'plat_nomor' => strtoupper($request->plat_nomor),
            'pemilik' => $request->pemilik,
            'warna' => $request->warna,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'user_id' => Auth::id(),
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin menambahkan kendaraan baru: ' . $kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Data Kendaraan berhasil ditambahkan!');
    }
    public function editKendaraan($id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        $tarifs = Tarif::all();
        return view('admin.kendaraan.edit', compact('kendaraan', 'tarifs'));
    }
    public function updateKendaraan(Request $request, $id)
    {
        $request->validate([
            'plat_nomor' => 'required',
            'pemilik' => 'required',
            'warna' => 'required',
            'jenis_kendaraan' => 'required',
        ]);

        $kendaraan = Kendaraan::findOrFail($id);
        $kendaraan->update([
            'plat_nomor' => strtoupper($request->plat_nomor),
            'pemilik' => $request->pemilik,
            'warna' => $request->warna,
            'jenis_kendaraan' => $request->jenis_kendaraan,
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin mengubah data kendaraan: ' . $kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Data Kendaraan berhasil diperbarui!');
    }
    public function destroyKendaraan($id)
    {
        $adaTransaksi = Transaksi::where('kendaraan_id', $id)->exists();

        if ($adaTransaksi) {
            return redirect()->route('admin.kendaraan.index')->with('error', 'Data tidak bisa dihapus karena kendaraan ini memiliki riwayat transaksi parkir!');
        }
        $kendaraan = Kendaraan::findOrFail($id);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin menghapus data kendaraan: ' . $kendaraan->plat_nomor,
            'waktu_aktivitas' => now(),
        ]);

        $kendaraan->delete();

        return redirect()->route('admin.kendaraan.index')->with('success', 'Data Kendaraan berhasil dihapus!');
    }
    public function LogAktivitas(Request $request)
    {
        $query = LogAktivitas::with('user')->orderBy('waktu_aktivitas', 'desc');

        if ($request->filled('cari')) {
            $query->where('aktivitas', 'LIKE', '%' . $request->cari . '%')->orWhereHas('user', function($q) use ($request) {
                $q->where('nama_lengkap', 'LIKE', '%' . $request->cari . '%');
            });
        }

        $logs = $query->paginate(15)->withQueryString();
        return view('admin.log.index', compact('logs'));

    }
}