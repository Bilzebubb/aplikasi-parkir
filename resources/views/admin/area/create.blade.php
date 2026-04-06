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
                <label for="nama_area" class="form-label">Nama Area (contoh : Lantai 1 Motor)</label>
                <input type="text" name="nama_area" id="nama_area" class="form-control" required value="{{ old('nama_area') }}">
            </div>

            <div class="mb-3">
                <label for="kapasitas" class="form-label">Kapasitas Kendaraan</label>
                <input type="number" name="kapasitas" id="kapasitas" class="form-control" required min="1" value="{{ old('kapasitas') }}">
            </div>

            <a href="{{ route('area.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
            <button type="submit" class="btn btn-parkir-action btn-sm shadow-sm">Simpan Data</button>
        </form>
    </div>
</div>
@endsection