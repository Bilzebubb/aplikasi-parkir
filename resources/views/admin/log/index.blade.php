@extends('layouts.app')
@section('title', 'Log Aktivitas Sistem')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0"><i class="fa-solid fa-list-check me-2"></i>Log Aktivitas Pengguna</h5>
    </div>
    
    <div class="card-body">
        <form action="{{ route('admin.log.index') }}" method="GET" class="mb-3" style="max-width: 400px;">
            <div class="input-group shadow-sm">
                <input type="text" name="cari" class="form-control" placeholder="Cari aktivitas atau nama..." value="{{ request('cari') }}" autocomplete="off">
                <button type="submit" class="btn btn-parkir-action px-3">Cari</button>
                @if (request('cari'))
                    <a href="{{ route('admin.log.index') }}" class="btn btn-danger px-3"><i class="fa-solid fa-times"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive shadow-sm" style="border-radius: 8px;">
            <table class="table table-bordered table-hover mb-0 align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Waktu Kejadian</th>
                        <th>Pengguna (Role)</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $index => $log)
                    <tr>
                        <td class="text-center">{{ $logs->firstItem() + $index }}</td>
                        <td class="text-center text-muted" style="font-size: 0.9rem;">
                            {{ \Carbon\Carbon::parse($log->waktu_aktivitas)->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="fw-bold">
                            {{ $log->user->nama_lengkap ?? 'Sistem' }} 
                            <span class="badge bg-info text-dark ms-1">{{ $log->user->role ?? '-' }}</span>
                        </td>
                        <td>{{ $log->aktivitas }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas yang tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-end">{{ $logs->links() }}</div>
    </div>
</div>
@endsection