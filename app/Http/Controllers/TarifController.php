<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\LogAktivitas;
use App\Models\Tarif;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = Tarif::all();
        return view('admin.tarif.index', compact('tarifs'));
    }
    public function create()
    {
        return view('admin.tarif.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0',
        ]);

        Tarif::create([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam' => $request->tarif_per_jam,
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin menambahkan tarif baru untuk: ' . $request->jenis_kendaraan,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil ditambahkan!');
    }
    public function edit(string $id)
    {
        $tarif = Tarif::findOrFail($id);
        return view('admin.tarif.edit', compact('tarif'));
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0',
        ]);

        $tarif = Tarif::findOrFail($id);
        $tarif->update([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam' => $request->tarif_per_jam,
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin mengubah Harga tarif untuk: ' . $request->jenis_kendaraan,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil diperbarui!');
    }
    public function destroy(string $id)
    {
        $tarif = Tarif::findOrFail($id);

        $adaTransaksi = Transaksi::where('tarif_id', $id)->exists();

        if ($adaTransaksi) {
            return redirect()->route('tarif.index')->with('error', 'Tarif tidak bisa dihapus karena memiliki riwayat transaksi!');
        }

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin menghapus tarif: ' . $tarif->jenis_kendaraan,
            'waktu_aktivitas' => now(),
        ]);

        $tarif->delete();

        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil dihapus!');
    }
}