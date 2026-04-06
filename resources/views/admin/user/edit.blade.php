@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Edit Pengguna: {{ $user->nama_lengkap }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('user.update', $user->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required value="{{ $user->nama_lengkap }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" required value="{{ $user->username}}">
            </div>
            <div class="mb-3">
                <label class="form-label">Password Baru (Kosongkan jika tidak ingin mengubah password)</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Akun</label>
                <select name="status_aktif" id="status_aktif" class="form-select" required>
                    <option value="1" {{ $user->status_aktif == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $user->status_aktif == 0 ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>
            <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
            <button type="submit" class="btn btn-parkir-action btn-sm shadow-sm">Update Data</button>
        </form>
    </div>
</div>
@endsection