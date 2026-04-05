@extends('layouts.app')
@section('title', 'Master Data Kendaraan')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0"><i class="fa-solid fa-car me-2"></i>Master Data Kendaraan</h5>
    </div>
    
    <div class="card-body">
        <form action="{{ route('admin.kendaraan.index') }}" method="GET" class="mb-3" style="max-width: 400px;">
            <div class="input-group shadow-sm">
                <input type="text" name="cari" class="form-control text-uppercase" placeholder="Cari Plat Nomor..." value="{{ request('cari') }}">
                <button type="submit" class="btn btn-parkir-action text-white px-3">Cari</button>
                @if (request('cari'))
                    <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-danger px-3"><i class="fa-solid fa-times"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive shadow-sm" style="border-radius: 8px;">
            <table class="table table-bordered table-hover mb-0 text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Pemilik</th>
                        <th>Warna</th>
                        <th>Tanggal Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kendaraans as $index => $k)
                    <tr>
                        <td>{{ $kendaraans->firstItem() + $index }}</td>
                        <td class="fw-bold text-uppercase"><span class="bg-light px-2 py-1 border rounded">{{ $k->plat_nomor }}</span></td>
                        <td class="text-capitalize">{{ $k->pemilik }}</td>
                        <td class="text-capitalize">{{ $k->warna }}</td>
                        <td>{{ $k->created_at ? $k->created_at->format('d-M-Y') : '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-muted py-4">Data kendaraan belum ada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-end">{{ $kendaraans->links() }}</div>
    </div>
</div>
@endsection