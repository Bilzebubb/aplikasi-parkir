@extends('layouts.app')

@section('title', 'Laporan Pendapatan Parkir')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Filter Laporan Transaksi</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('laporan.index') }}" method="GET" class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" value="{{ $tgl_awal }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" value="{{ $tgl_akhir }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn text-white w-100" style="background-color: var(--parkir-orange)">Tampilkan Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card shadow border-0 mb-4">
    <div class="card-header text-white d-flex p-3 justify-content-between align-items-center" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Rekap Pendapatan: {{ \Carbon\Carbon::parse($tgl_awal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tgl_akhir)->format('d/m/Y') }}</h5>
        <h4 class="mb-0 fw-bold">Total: Rp{{ number_format($total_pendapatan, 0, ',', '.') }}</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0 text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Kendaraan</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $index => $trx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $trx->kendaraan->plat_nomor }}</td>
                        <td class="text-capitalize">{{ $trx->tarif->jenis_kendaraan }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->waktu_masuk)->format('d/m/Y H:i') }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->waktu_keluar)->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->durasi_jam }} Jam</td>
                        <td class="text-end fw-bold">Rp{{ number_format($trx->biaya_total, 0, ',', '.') }}</td>
                        <td>{{ $trx->user->nama_lengkap }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-danger">Tidak ada data transaksi pada rentang tanggal tersebut.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <button onclick="window.print()" class="btn btn-secondary mt-3">Cetak Rekap Laporan</button>
    </div>
</div>

<style>
    @media print {
        form, .btn { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .card-header { background-color: #fff !important; color: #000 !important; border-bottom: 2px solid #000; }
    }
</style>
@endsection