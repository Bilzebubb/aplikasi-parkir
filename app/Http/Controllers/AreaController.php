<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Transaksi;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::all();
        return view('admin.area.index', compact('areas'));
    }
    public function create()
    {
        return view('admin.area.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_area' => 'required|string|max:50',
            'kapasitas_motor' => 'required|integer|min:0',
            'kapasitas_mobil' => 'required|integer|min:0',
        ]);

        $kapasitas_total = $request->kapasitas_motor + $request->kapasitas_mobil; 

        Area::create([
            'nama_area' => $request->nama_area,

            'kapasitas' => $kapasitas_total,
            'terisi' => 0,

            'kapasitas_motor' => $request->kapasitas_motor,
            'kapasitas_mobil' => $request->kapasitas_mobil,
            'terisi_motor' => 0,
            'terisi_mobil' => 0,
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin menambahkan area parkir baru: ' . $request->nama_area,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('area.index')->with('success', 'Area Parkir berhasil ditambahkan!');
    }
    
    public function edit(string $id)
    {
        $area = Area::findOrFail($id);
        return view('admin.area.edit', compact('area'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_area' => 'required|string|max:50',
            'kapasitas_motor' => 'required|integer|min:0',
            'kapasitas_mobil' => 'required|integer|min:0',
        ]);

        $kapasitas_total = $request->kapasitas_motor + $request->kapasitas_mobil;

        $area = Area::findOrFail($id);
        
        if ($request->kapasitas_motor < $area->terisi_motor) {
            return back()->with('error', 'Gagal! Kapasitas motor baru (' . $request->kapasitas_motor . ') lebih kecil dari jumlah motor yang saat ini sedang parkir (' . $area->terisi_motor . ').');
        }

        if ($request->kapasitas_mobil < $area->terisi_mobil) {
            return back()->with('error', 'Gagal! Kapasitas mobil baru (' . $request->kapasitas_mobil . ') lebih kecil dari jumlah mobil yang saat ini sedang parkir (' . $area->terisi_mobil . ').');
        }

        $kapasitas_total = $request->kapasitas_motor + $request->kapasitas_mobil;

        $area->update([
            'nama_area' => $request->nama_area,
            
            'kapasitas' => $kapasitas_total,

            'kapasitas_motor' => $request->kapasitas_motor,
            'kapasitas_mobil' => $request->kapasitas_mobil,
        ]);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin mengubah data area parkir: ' . $area->nama_area,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('area.index')->with('success', 'Data Area berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $area = Area::findOrFail($id);

        if ($area->terisi > 0) {
            return redirect()->route('area.index')->with('error', 'Area tidak bisa dihapus karena masih ada kendaraan yang terparkir di dalamnya!');
        }

        $adaTransaksi = Transaksi::where('area_id', $id)->exists();
        if ($adaTransaksi) {
            return redirect()->route('area.index')->with('error', 'Area tidak bisa dihapus karena memiliki riwayat transaksi!');
        }

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Admin menghapus area parkir: ' . $area->nama_area,
            'waktu_aktivitas' => now(),
        ]);
        
        $area->delete();

        return redirect()->route('area.index')->with('success', 'Area Parkir berhasil dihapus!');
    }
}