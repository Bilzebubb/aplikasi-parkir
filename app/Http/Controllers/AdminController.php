<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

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