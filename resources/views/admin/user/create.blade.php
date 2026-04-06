@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Tambah Pengguna Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('user.store') }}" method="POST" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required value="{{ old('nama_lengkap') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" required value="{{ old('username') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role (Hak Akses)</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Akun</label>
                <select name="status_aktif" id="status_aktif" class="form-select" required>
                    <option value="1">Aktif</option>
                    <option value="0">Non-Aktif</option>
                </select>
            </div>
            <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
            <button type="submit" class="btn btn-parkir-action btn-sm shadow-sm">Simpan Data</button>
        </form>
    </div>
</div>
@endsection