@extends('layouts.sbadmin')

@section('title', 'Log Aktivitas Sistem')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Manajemen Pengguna</div>
        <h1 class="ft-page-title">Log Aktivitas (Audit Trail)</h1>
        <div class="ft-page-subtitle">Rekam jejak seluruh perubahan data operasional oleh pengguna sistem.</div>
    </div>
    @if($logs->count() > 0)
        <form action="{{ route('activities.clear') }}" method="POST" onsubmit="return confirm('Bersihkan seluruh riwayat log aktivitas?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-light border text-danger">
                <i class="fas fa-broom me-1"></i> Bersihkan Log
            </button>
        </form>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-history text-primary me-2"></i>150 Aktivitas Terbaru</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="16%" class="ps-4">Waktu</th>
                        <th width="18%">Pengguna</th>
                        <th width="16%">Modul</th>
                        <th width="10%">Aksi</th>
                        <th>Keterangan Aktivitas</th>
                        <th width="12%" class="pe-4">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $log->created_at->format('d M Y, H:i') }}</td>
                            <td class="fw-semibold">{{ $log->user->name ?? 'Sistem' }}</td>
                            <td><span class="badge badge-soft-secondary">{{ $log->modul }}</span></td>
                            <td>
                                @if($log->aksi === 'Tambah')
                                    <span class="badge badge-soft-success">Tambah</span>
                                @elseif($log->aksi === 'Ubah')
                                    <span class="badge badge-soft-warning">Ubah</span>
                                @else
                                    <span class="badge badge-soft-danger">Hapus</span>
                                @endif
                            </td>
                            <td>{{ $log->deskripsi }}</td>
                            <td class="pe-4 text-muted small">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada aktivitas terekam.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection