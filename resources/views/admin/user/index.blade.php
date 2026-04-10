@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3 d-flex justify-content-between align-items-center" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Daftar Pengguna</h5>
        <a href="{{ route('user.create') }}" class="btn btn-parkir-action btn-sm shadow-sm">Tambah Pengguna</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0 text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->nama_lengkap }}</td>
                        <td>{{ $user->username }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $user->role }}</span></td>
                        <td>
                            @if ($user->status_aktif)
                            <span class="badge bg-success">Aktif</span>
                            @else
                            <span class="badge bg-danger">No-Aktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            @if ($user->role !== 'owner')
                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection