@extends('layouts.sbadmin')

@section('title', 'Pengajuan & Riwayat Servis')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Perawatan & Servis</div>
        <h1 class="ft-page-title">Pengajuan & Riwayat Servis</h1>
        <div class="ft-page-subtitle">Pencatatan perbaikan armada, persetujuan, dan kuitansi biaya.</div>
    </div>
    <a href="{{ route('services.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Input Servis Baru
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-wrench text-primary me-2"></i>Daftar Log & Pengajuan Servis</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Tanggal</th>
                        <th>Armada</th>
                        <th>Jenis & Keluhan</th>
                        <th>Bengkel</th>
                        <th>Biaya</th>
                        <th class="text-center">Nota</th>
                        <th>Status</th>
                        <th width="18%" class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceLogs as $index => $log)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($log->tanggal_servis)->format('d M Y') }}</td>
                            <td>
                                <strong>{{ $log->vehicle->plat_nomor }}</strong><br>
                                <small class="text-muted">{{ $log->vehicle->merk_tipe }}</small>
                            </td>
                            <td>
                                <span class="badge badge-soft-secondary text-uppercase mb-1">{{ str_replace('_', ' ', $log->jenis_servis) }}</span><br>
                                {{ $log->keluhan_atau_detail }}<br>
                                <small class="text-muted">Pelapor: {{ $log->reporter->name }}</small>
                            </td>
                            <td>{{ $log->nama_bengkel ?? '-' }}</td>
                            <td class="fw-semibold">Rp {{ number_format($log->biaya, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($log->foto_nota)
                                    <a href="{{ asset('storage/' . $log->foto_nota) }}" target="_blank" class="btn btn-sm btn-light border">
                                        <i class="fas fa-image text-primary"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($log->status_pengajuan === 'pending')
                                    <span class="badge badge-soft-warning">Pending</span>
                                @elseif($log->status_pengajuan === 'disetujui')
                                    <span class="badge badge-soft-primary">Sedang Dikerjakan</span>
                                @elseif($log->status_pengajuan === 'selesai')
                                    <span class="badge badge-soft-success">Selesai</span>
                                @else
                                    <span class="badge badge-soft-danger">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if(in_array(Auth::user()->role, ['admin', 'pimpinan']) && $log->status_pengajuan === 'pending')
                                    <form action="{{ route('services.approve', $log->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('services.reject', $log->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-secondary" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif

                                @if(Auth::user()->role === 'admin' && $log->status_pengajuan === 'disetujui')
                                    <a href="{{ route('services.complete.form', $log->id) }}" class="btn btn-sm btn-success">
                                        <i class="fas fa-flag-checkered me-1"></i> Selesaikan
                                    </a>
                                @endif

                                @if(Auth::user()->role === 'admin')
                                    <form action="{{ route('services.destroy', $log->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan servis ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border" title="Hapus">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada catatan atau pengajuan servis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection