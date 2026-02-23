@extends('layouts.app')

@section('title', 'Kelola Tarif Parkir')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Tarif Parkir</h5>
        <a href="{{ route('tarif.create') }}" class="btn btn-light btn-sm">Tambah Tarif</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tarif per jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tarifs as $index => $tarif)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-capitalize">{{ $tarif->jenis_kendaraan }}</td>
                        <td>Rp {{ number_format($tarif->tarif_per_jam, 0, ',', ',') }}</td>
                        <td>
                            <a href="{{ route('tarif.edit', $tarif->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('tarif.destroy', $tarif->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus tarif ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data tarif.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection