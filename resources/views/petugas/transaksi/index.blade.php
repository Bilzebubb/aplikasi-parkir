@extends('layouts.app')

@section('title', 'Kendaraan Parkir (Masuk)')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3 d-flex justify-content-between align-items-center" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Daftar Kendaraan Parkir Saat Ini</h5>
        <form action="{{ route('transaksi.index') }}" method="GET" autocomplete="off">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white text-secondary border-end-0">
                    <i class="fa-solid fa-search"></i>
                </span>

                <input type="text" name="cari" id="cari" class="form-control text-uppercase border-start-0 ps-0" placeholder="Cari Plat Nomor..." value="{{ request('cari') }}">

                <button type="submit" class="btn btn-parkir-action text-white px-4">Cari</button>

                @if (request('cari'))
                    <a href="{{ route('transaksi.index') }}" class="btn btn-danger px-3" title="Hapus Pencarian">
                        <i class="fa-solid fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
        <a href="{{ route('transaksi.create') }}" class="btn btn-parkir-action btn-sm shadow-sm">Catat Kendaraan Masuk</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light text-center align-middle">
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
                <tbody class="align-middle">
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
                        <td colspan="9" class="text-center">Saat ini tidak ada kendaraan yang sedang parkir.</td>
                    </tr>      
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            {{ $transaksi->links() }}
        </div>

    </div>
</div>
@endsection