@extends('layouts.app')

@section('title', 'Edit Data Kendaraan')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Edit Data Kendaraan: {{ $kendaraan->plat_nomor }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.kendaraan.update', $kendaraan->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="plat_nomor" class="form-label">Plat Nomor Kendaraan</label>
                <input type="text" name="plat_nomor" id="plat_nomor" class="form-control text-uppercase" required value="{{ $kendaraan->plat_nomor }}">
            </div>
            <div class="mb-3">
                <label for="pemilik" class="form-label">Nama Pemilik</label>
                <input type="text" name="pemilik" id="pemilik" class="form-control" required value="{{ $kendaraan->pemilik }}">
            </div>
            <div class="mb-3">
                <label for="warna" class="form-label">Warna Kendaraan</label>
                <input type="text" name="warna" id="warna" class="form-control" required value="{{ $kendaraan->warna }}">
            </div>
            <div class="mb-3">
                <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                <input type="text" name="jenis_kendaraan" id="jenis_kendaraan" class="form-control text-capitalize" required value="{{ $kendaraan->jenis_kendaraan }}">
            </div>
            <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
            <button type="submit" class="btn btn-parkir-action btn-sm shadow-sm">Update Data</button>
        </form>
    </div>
</div>
@endsection