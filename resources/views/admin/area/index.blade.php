@extends('layouts.app')

@section('title', 'Kelola Area Parkir')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Area Parkir</h5>
        <a href="{{ route('area.create') }}" class="btn btn-light btn-sm">Tambah Area</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Area</th>
                        <th>Kapasitas</th>
                        <th>Terisi</th>
                        <th>Sisa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($areas as $index => $area)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $area->nama_area }}</td>
                        <td>{{ $area->kapasitas }} Kendaraan</td>
                        <td>{{ $area->terisi }}</td>
                        <td>
                            <span class="badge bg-{{ ($area->kapasitas - $area->terisi) > 0 ? 'success' : 'danger' }}">
                                {{ $area->kapasitas - $area->terisi }} Kosong
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('area.edit', $area->id) }}" class="btn btn-warning btn-sm">edit</a>

                            <form action="{{ route('area.destroy' , $area->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus area ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data area parkir.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection