@extends('layouts.app')

@section('title', 'Tambah Area Parkir')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Tambah Area Parkir Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('area.store') }}" method="POST" autocomplete="off">
            @csrf

            <div class="mb-3">
                <label for="nama_area" class="form-label fw-bold">Nama Area / Lantai</label>
                <input type="text" name="nama_area" id="nama_area" class="form-control" required value="{{ old('nama_area') }}">
            </div>

            <div class="row border p-3 rounded bg-light mb-3 mx-0">
                <p class="text-muted small mb-2"><i class="fa-solid fa-circle-info text-primary me-1"></i> Kapasitas total akan dihitung secara otomatis oleh sistem.</p>
                
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="kapasitas_motor" class="form-label fw-bold">
                        <i class="fa-solid fa-motorcycle text-secondary me-1"></i> Kuota Slot Motor
                    </label>
                    <input type="number" name="kapasitas_motor" id="kapasitas_motor" class="form-control" placeholder="Contoh: 30" required min="0" value="{{ old('kapasitas_motor') }}">
                </div>
                
                <div class="col-md-6">
                    <label for="kapasitas_mobil" class="form-label fw-bold">
                        <i class="fa-solid fa-car text-secondary me-1"></i> Kuota Slot Mobil
                    </label>
                    <input type="number" name="kapasitas_mobil" id="kapasitas_mobil" class="form-control" placeholder="Contoh: 20" required min="0" value="{{ old('kapasitas_mobil') }}">
                </div>
            </div>

            <a href="{{ route('area.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
            <button type="submit" class="btn btn-parkir-action btn-sm shadow-sm">Simpan Data</button>
        </form>
    </div>
</div>
@endsection