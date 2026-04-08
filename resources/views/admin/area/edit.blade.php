@extends('layouts.app')

@section('title', 'Edit Area Parkir')

@section('content')
<div class="card shadow">
    <div class="card-header text-white border-0 p-3" style="border-radius: 15px 15px 0 0; background-color: var(--parkir-navy);">
        <h5 class="mb-0">Edit Area Parkir: {{ $area->nama_area }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('area.update', $area->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT') <div class="mb-3">
                <label for="nama_area" class="form-label">Nama Area</label>
                <input type="text" name="nama_area" id="nama_area" class="form-control" required value="{{ $area->nama_area }}">
            </div>

            <div class="mb-3">
                <label for="kapasitas" class="form-label">Kapasitas Kendaraan</label>
                <input type="number" name="kapasitas" id="kapasitas" class="form-control" required min="1" value="{{ $area->kapasitas }}">
            </div>

            <a href="{{ route('area.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
            <button type="submit" class="btn btn-parkir-action btn-sm shadow-sm">Update Data</button>
        </form>
    </div>
</div>
@endsection