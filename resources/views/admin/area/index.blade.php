@extends('layouts.app')

@section('title', 'Kelola Area Parkir')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3 d-flex justify-content-between align-items-center" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Daftar Area Parkir</h5>
        <a href="{{ route('area.create') }}" class="btn btn-parkir-action btn-sm shadow-sm">Tambah Area</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0 text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Area / Lantai</th>
                        <th>Motor / Mobil</th>
                        <th>Kapasitas Maks</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($areas as $index => $area)
                    <tr>
                        <td class="fw-bold text-secondary">{{ $loop->iteration }}</td>
                        <td>{{ $area->nama_area }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <div class="border rounded px-2 py-1 bg-light d-flex justify-content-between align-items-center" style="width: 120px;">
                                    <span style="font-size: 0.8rem;" class="fw-bold text-secondary">
                                        <i class="fa-solid fa-motorcycle me-1"></i> Motor
                                    </span>
                                    <span class="badge {{ $area->terisi_motor >= $area->kapasitas_motor ? 'bg-danger' : 'bg-success' }}">
                                        {{ $area->terisi_motor }} / {{ $area->kapasitas_motor }}
                                    </span>
                                </div>
                                
                                <div class="border rounded px-2 py-1 bg-light d-flex justify-content-between align-items-center" style="width: 120px;">
                                    <span style="font-size: 0.8rem;" class="fw-bold text-secondary">
                                        <i class="fa-solid fa-car me-1"></i> Mobil
                                    </span>
                                    <span class="badge {{ $area->terisi_mobil >= $area->kapasitas_mobil ? 'bg-danger' : 'bg-primary' }}">
                                        {{ $area->terisi_mobil }} / {{ $area->kapasitas_mobil }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary shadow-sm" style="font-size: 0.85rem;" title="Total Kapasitas dari Soal">
                                {{ $area->terisi }} / {{ $area->kapasitas }}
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
                        <td colspan="5" class="text-center">Belum ada data area parkir.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection