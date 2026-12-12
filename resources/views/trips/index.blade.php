@extends('layouts.sbadmin')

@section('title', 'Log Perjalanan Unit')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Operasional Armada</div>
        <h1 class="ft-page-title">Log Perjalanan & Penugasan</h1>
        <div class="ft-page-subtitle">Catatan keluar-masuk operasional unit, tujuan, dan jarak tempuh KM.</div>
    </div>
    <a href="{{ route('trips.create') }}" class="btn btn-primary">
        <i class="fas fa-route me-1"></i> Catat Perjalanan Baru
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-route text-primary me-2"></i>Riwayat Penugasan Armada</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Armada</th>
                        <th>Sopir</th>
                        <th>Tujuan & Keperluan</th>
                        <th>Waktu Operasi</th>
                        <th>Jarak Tempuh</th>
                        <th>Status</th>
                        <th width="16%" class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trips as $index => $trip)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $trip->vehicle->plat_nomor }}</strong><br>
                                <small class="text-muted">{{ $trip->vehicle->merk_tipe }}</small>
                            </td>
                            <td>{{ $trip->driver->name ?? '-' }}</td>
                            <td>
                                <strong>{{ $trip->tujuan }}</strong><br>
                                <small class="text-muted">{{ $trip->keperluan ?? '-' }}</small>
                            </td>
                            <td>
                                Berangkat: {{ \Carbon\Carbon::parse($trip->tanggal_berangkat)->format('d M Y') }}<br>
                                <small class="text-muted">
                                    Kembali: {{ $trip->tanggal_kembali ? \Carbon\Carbon::parse($trip->tanggal_kembali)->format('d M Y') : '-' }}
                                </small>
                            </td>
                            <td>
                                Awal: {{ number_format($trip->km_awal, 0, ',', '.') }} KM<br>
                                @if($trip->km_akhir)
                                    <small class="text-success fw-semibold">
                                        Akhir: {{ number_format($trip->km_akhir, 0, ',', '.') }} KM (+{{ number_format($trip->km_akhir - $trip->km_awal, 0, ',', '.') }} KM)
                                    </small>
                                @else
                                    <small class="text-muted">Akhir: -</small>
                                @endif
                            </td>
                            <td>
                                @if($trip->status_perjalanan === 'berlangsung')
                                    <span class="badge badge-soft-warning">Sedang Jalan</span>
                                @else
                                    <span class="badge badge-soft-success">Selesai</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($trip->status_perjalanan === 'berlangsung')
                                    <a href="{{ route('trips.complete.form', $trip->id) }}" class="btn btn-sm btn-success">
                                        <i class="fas fa-flag-checkered me-1"></i> Selesai
                                    </a>
                                @endif
                                <form action="{{ route('trips.destroy', $trip->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan perjalanan ini?')">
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
                            <td colspan="8" class="text-center text-muted py-4">Belum ada log perjalanan tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection