<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tgl_awal = $request->tgl_awal ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $tgl_akhir = $request->tgl_akhir ?? Carbon::now()->format('Y-m-d');

        $transaksis = Transaksi::with(['kendaraan', 'area', 'tarif', 'user'])->where('status', 'keluar')->whereDate('waktu_keluar', '>=', $tgl_awal)->whereDate('waktu_keluar', '<=', $tgl_akhir)->orderBy('waktu_keluar', 'desc')->get();

        $total_pendapatan = $transaksis->sum('biaya_total');

        return view('owner.laporan.index', compact('transaksis', 'tgl_awal', 'tgl_akhir', 'total_pendapatan'));
    }
}