@extends('layouts.app')

@section('title', 'Kendaraan Parkir (Masuk)')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3 d-flex justify-content-between align-items-center" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Daftar Kendaraan Parkir Saat Ini</h5>
        <a href="{{ route('transaksi.create') }}" class="btn btn-parkir-action btn-sm shadow-sm">Catat Kendaraan Masuk</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Waktu Masuk</th>
                        <th>Plat Nomor</th>
                        <th>Pemilik</th>
                        <th>Warna</th>
                        <th>Jenis/Tarif</th>
                        <th>Area Parkir</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $index => $trx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->waktu_masuk)->format('d-M-Y H:i') }}</td>
                        <td class="fw-bold">{{ $trx->kendaraan->plat_nomor }}</td>
                        <td>{{ $trx->kendaraan->pemilik }}</td>
                        <td>{{ $trx->kendaraan->warna }}</td>
                        <td class="text-capitalize">{{ $trx->tarif->jenis_kendaraan }} (Rp{{ number_format($trx->tarif->tarif_per_jam, 0, ',', '.') }}/jam)</td>
                        <td>{{ $trx->area->nama_area }}</td>
                        <td>{{ $trx->user->nama_lengkap }}</td>
                        <td>
                            <form action="{{ route('transaksi.keluar', $trx->id) }}" method="POST" onsubmit="return confirm('Proses kendaraan keluar untuk plat {{ $trx->kendaraan->plat_nomor }}?')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Proses Keluar</button>
                            </form>
                        </td>
                    </tr>  
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Saat ini tidak ada kendaraan yang sedang parkir.</td>
                    </tr>      
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection