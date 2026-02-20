@extends('layouts.app')

@section('title', 'Tambah Area Parkir')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Tambah Area Parkir Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('area.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama_area" class="form-label">Nama Area (contoh : Lantai 1 Motor)</label>
                <input type="text" name="nama_area" id="nama_area" class="form-control" required value="{{ old('nama_area') }}">
            </div>

            <div class="mb-3">
                <label for="kapasitas" class="form-label">Kapasitas Kendaraan</label>
                <input type="number" name="kapasitas" id="kapasitas" class="form-control" required min="1" value="{{ old('kapasitas') }}">
            </div>

            <a href="{{ route('area.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-success">Simpan Data</button>
        </form>
    </div>
</div>
@endsection