@extends('layouts.app')

@section('title', 'Edit Tarif Parkir')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h5 class="mb-0">Edit Tarif Parkir</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('tarif.update', $tarif->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                <select name="jenis_kendaraan" id="jenis_kendaraan" class="form-select" required>
                    <option value="motor" {{ $tarif->jenis_kendaraan == 'motor' ? 'selected' : '' }}>Motor</option>
                    <option value="mobil" {{ $tarif->jenis_kendaraan == 'mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="lainnya" {{ $tarif->jenis_kendaraan == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tarif_per_jam" class="form-label">Tarif per jam (Rp)</label>
                <input type="number" name="tarif_per_jam" id="tarif_per_jam" class="form-control" required min="0" value="{{ $tarif->tarif_per_jam }}">
            </div>

            <a href="{{ route('tarif.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Update Data</button>
        </form>
    </div>
</div>
@endsection