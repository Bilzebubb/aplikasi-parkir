@extends('layouts.app')

@section('title', 'Tanbah Tarif Parkir')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Tambah Tarif Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('tarif.store') }}" method="POST" autocomplete="off">
            @csrf

            <div class="mb-3">
                <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                <select name="jenis_kendaraan" id="jenis_kendaraan" class="form-select" required>
                    <option value="">-- Pilih Jenis Kendaraan --</option>
                    <option value="motor">Motor</option>
                    <option value="mobil">Mobil</option>
                    <option value="lainnya">Lainnya(Truk/Bus)</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tarif_per_jam" class="form-label">Tarif per Jam (Rp)</label>
                <input type="number" name="tarif_per_jam" id="tarif_per_jam" class="form-control" required min="0" value="{{ old('tarif_per_jam') }}">
            </div>

            <a href="{{ route('tarif.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
            <button type="submit" class="btn btn-parkir-action btn-sm shadow-sm">Simpan Data</button>
        </form>
    </div>
</div>
@endsection