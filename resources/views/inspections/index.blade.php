@extends('layouts.sbadmin')

@section('title', 'Inspeksi Harian (P2H)')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Operasional Armada</div>
        <h1 class="ft-page-title">Inspeksi Kelaikan (P2H)</h1>
        <div class="ft-page-subtitle">Pemeriksaan kondisi harian sebelum kendaraan beroperasi.</div>
    </div>
    <a href="{{ route('inspections.create') }}" class="btn btn-primary">
        <i class="fas fa-clipboard-check me-1"></i> Input Cek Harian
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-exclamation-triangle me-1"></i> {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-clipboard-list text-primary me-2"></i>Riwayat Pemeriksaan Harian Armada</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Tanggal</th>
                        <th>Armada</th>
                        <th>Pemeriksa</th>
                        <th>Checklist Komponen</th>
                        <th>Surat</th>
                        <th>Hasil Kelaikan</th>
                        <th width="8%" class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inspections as $index => $ins)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($ins->tanggal_inspeksi)->format('d M Y') }}</td>
                            <td>
                                <strong>{{ $ins->vehicle->plat_nomor }}</strong><br>
                                <small class="text-muted">{{ $ins->vehicle->merk_tipe }}</small>
                            </td>
                            <td>{{ $ins->inspector->name }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge {{ $ins->rem === 'baik' ? 'badge-soft-success' : 'badge-soft-danger' }}">Rem</span>
                                    <span class="badge {{ $ins->ban === 'baik' ? 'badge-soft-success' : 'badge-soft-danger' }}">Ban</span>
                                    <span class="badge {{ $ins->lampu === 'baik' ? 'badge-soft-success' : 'badge-soft-danger' }}">Lampu</span>
                                    <span class="badge {{ $ins->oli_mesin === 'baik' ? 'badge-soft-success' : 'badge-soft-danger' }}">Oli</span>
                                    <span class="badge {{ $ins->air_radiator === 'baik' ? 'badge-soft-success' : 'badge-soft-danger' }}">Radiator</span>
                                </div>
                                @if($ins->catatan)
                                    <small class="text-muted d-block mt-1">Catatan: {{ $ins->catatan }}</small>
                                @endif
                            </td>
                            <td>
                                @if($ins->surat_kendaraan === 'lengkap')
                                    <span class="badge badge-soft-info">Lengkap</span>
                                @else
                                    <span class="badge badge-soft-danger">Tidak Lengkap</span>
                                @endif
                            </td>
                            <td>
                                @if($ins->status_kelaikan === 'layak_jalan')
                                    <span class="badge badge-soft-success">Layak Jalan</span>
                                @else
                                    <span class="badge badge-soft-danger">Perlu Perbaikan</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('inspections.destroy', $ins->id) }}" method="POST" onsubmit="return confirm('Hapus catatan inspeksi ini?')">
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
                            <td colspan="8" class="text-center text-muted py-4">Belum ada catatan inspeksi harian P2H.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection