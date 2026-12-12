@extends('layouts.sbadmin')

@section('title', 'Mitra Bengkel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Perawatan & Servis</div>
        <h1 class="ft-page-title">Data Mitra Bengkel</h1>
        <div class="ft-page-subtitle">Daftar bengkel rekanan resmi untuk perawatan dan perbaikan armada.</div>
    </div>
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('workshops.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Bengkel
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-store text-primary me-2"></i>Daftar Bengkel Rekanan</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Nama Bengkel</th>
                        <th>Bidang Spesialis</th>
                        <th>No. Telepon / PIC</th>
                        <th class="{{ Auth::user()->role !== 'admin' ? 'pe-4' : '' }}">Alamat</th>
                        @if(Auth::user()->role === 'admin')
                            <th width="14%" class="text-end pe-4">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($workshops as $index => $ws)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $ws->nama_bengkel }}</td>
                            <td><span class="badge badge-soft-primary">{{ $ws->spesialis }}</span></td>
                            <td>{{ $ws->no_telepon ?? '-' }}</td>
                            <td class="{{ Auth::user()->role !== 'admin' ? 'pe-4' : '' }}">{{ $ws->alamat ?? '-' }}</td>
                            @if(Auth::user()->role === 'admin')
                                <td class="text-end pe-4">
                                    <a href="{{ route('workshops.edit', $ws->id) }}" class="btn btn-sm btn-light border" title="Edit">
                                        <i class="fas fa-edit text-warning"></i>
                                    </a>
                                    <form action="{{ route('workshops.destroy', $ws->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus bengkel {{ $ws->nama_bengkel }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border" title="Hapus">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" class="text-center text-muted py-4">Belum ada data mitra bengkel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection