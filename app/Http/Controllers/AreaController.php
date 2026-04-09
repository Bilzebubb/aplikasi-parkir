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
            'kapasitas' => 'required|integer|min:1',
        ]);

        Area::create([
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas,
            'terisi' => 0,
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
            'kapasitas' => 'required|integer|min:1',
        ]);

        $area = Area::findOrFail($id);
        $area->update([
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas,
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