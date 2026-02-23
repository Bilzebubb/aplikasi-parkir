@extends('layouts.app')

@section('title', 'Catat Kendaraan Masuk')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Form Kendaraan Masuk</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label fw-bold">Plat Nomor Kendaraan</label>
                <input type="text" class="form-control text-uppercase" name="plat_nomor" placeholder="Contoh: D 1234 ABC" required autofocus value="{{ old('plat_nomor') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Jenis Kendaraan (Tarif)</label>
                <select class="form-select text-capitalize" name="tarif_id" required>
                    <option value="">-- Pilih Jenis Kendaraan --</option>
                    @foreach($tarifs as $tarif)
                        <option value="{{ $tarif->id }}" {{ old('tarif_id') == $tarif->id ? 'selected' : '' }}>
                            {{ $tarif->jenis_kendaraan }} - Rp{{ number_format($tarif->tarif_per_jam, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Area Parkir Tujuan</label>
                <select class="form-select" name="area_id" required>
                    <option value="">-- Pilih Area Parkir --</option>
                    @foreach($areas as $area)
                        @if($area->terisi < $area->kapasitas)
                            <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>
                                {{ $area->nama_area }} (Sisa: {{ $area->kapasitas - $area->terisi }} slot)
                            </option>
                        @else
                            <option value="{{ $area->id }}" disabled class="text-danger">
                                {{ $area->nama_area }} (PENUH)
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-success px-4">Simpan & Masuk</button>
        </form>
    </div>
</div>
@endsection