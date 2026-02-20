<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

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

        return redirect()->route('area.index')->with('successs', 'Area Parkir berhasil ditambahkan!');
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

        return redirect()->route('area.index')->with('success', 'Data Area berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $area = Area::findOrFail($id);
        $area->delete();

        return redirect()->route('area.index')->with('success', 'Area Parkir berhasil dihapus!');
    }
}