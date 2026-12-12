@extends('layouts.sbadmin')

@section('title', 'Data Sopir & Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Manajemen Pengguna</div>
        <h1 class="ft-page-title">Data Sopir & Pengguna</h1>
        <div class="ft-page-subtitle">Kelola akun akses sistem, kontak HP, dan masa berlaku SIM sopir.</div>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus me-1"></i> Tambah Pengguna
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-users text-primary me-2"></i>Daftar Akun Terdaftar</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>No. HP / WA</th>
                        <th>Nomor & Masa Berlaku SIM</th>
                        <th width="14%" class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge badge-soft-primary">ADMIN</span>
                                @elseif($user->role === 'pimpinan')
                                    <span class="badge badge-soft-secondary">PIMPINAN</span>
                                @else
                                    <span class="badge badge-soft-info">SOPIR</span>
                                @endif
                            </td>
                            <td>{{ $user->no_hp ?? '-' }}</td>
                            <td>
                                @if($user->no_sim)
                                    {{ $user->no_sim }}<br>
                                    @if($user->masa_berlaku_sim)
                                        @php
                                            $sisaSim = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($user->masa_berlaku_sim)->startOfDay(), false);
                                        @endphp
                                        <small class="{{ $sisaSim < 0 ? 'text-danger fw-bold' : ($sisaSim <= 30 ? 'text-warning fw-bold' : 'text-muted') }}">
                                            Exp: {{ \Carbon\Carbon::parse($user->masa_berlaku_sim)->format('d M Y') }}
                                        </small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="fas fa-edit text-warning"></i>
                                </a>
                                @if($user->id !== Auth::id())
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border" title="Hapus">
                                            <i class="fas fa-trash text-danger"></i>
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