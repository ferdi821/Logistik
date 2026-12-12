@extends('layouts.sbadmin')

@section('title', 'Data Armada')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Operasional Armada</div>
        <h1 class="ft-page-title">Data Armada</h1>
        <div class="ft-page-subtitle">Kelola seluruh unit kendaraan operasional dan penugasan sopir.</div>
    </div>
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Armada
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-car text-primary me-2"></i>Daftar Unit Kendaraan</span>
        <span class="badge badge-soft-secondary">{{ $vehicles->count() }} Unit</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Plat Nomor</th>
                        <th>Merk / Tipe</th>
                        <th>Tahun</th>
                        <th>Odometer</th>
                        <th>Sopir</th>
                        <th>Status</th>
                        <th width="16%" class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $index => $vehicle)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $vehicle->plat_nomor }}</td>
                            <td>{{ $vehicle->merk_tipe }}</td>
                            <td>{{ $vehicle->tahun_pembuatan }}</td>
                            <td>{{ number_format($vehicle->odometer_terakhir, 0, ',', '.') }} KM</td>
                            <td>{{ $vehicle->driver->name ?? '-' }}</td>
                            <td>
                                @if($vehicle->status === 'aktif')
                                    <span class="badge badge-soft-success">Aktif</span>
                                @elseif($vehicle->status === 'sedang_servis')
                                    <span class="badge badge-soft-warning">Sedang Servis</span>
                                @else
                                    <span class="badge badge-soft-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-sm btn-light border" title="Detail">
                                    <i class="fas fa-eye text-primary"></i>
                                </a>
                                <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="fas fa-edit text-warning"></i>
                                </a>
                                <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus unit {{ $vehicle->plat_nomor }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border" title="Hapus">
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data armada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection