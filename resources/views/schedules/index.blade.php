@extends('layouts.sbadmin')

@section('title', 'Jadwal Berkala')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Operasional Armada</div>
        <h1 class="ft-page-title">Jadwal Perawatan Berkala</h1>
        <div class="ft-page-subtitle">Monitoring ganti oli, servis rutin, pajak tahunan, dan uji KIR.</div>
    </div>
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('schedules.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Jadwal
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
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-calendar-check text-primary me-2"></i>Daftar Agenda Terjadwal</span>
        <span class="badge badge-soft-secondary">{{ $schedules->count() }} Agenda</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Plat Nomor</th>
                        <th>Kendaraan</th>
                        <th>Jenis Agenda</th>
                        <th>Jatuh Tempo</th>
                        <th>Target KM</th>
                        <th class="{{ Auth::user()->role !== 'admin' ? 'pe-4' : '' }}">Status</th>
                        @if(Auth::user()->role === 'admin')
                            <th width="20%" class="text-end pe-4">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $index => $item)
                        @php
                            $sisaHari = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->startOfDay(), false);
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $item->vehicle->plat_nomor }}</td>
                            <td>
                                {{ $item->vehicle->merk_tipe }}<br>
                                <small class="text-muted">Sopir: {{ $item->vehicle->driver->name ?? '-' }}</small>
                            </td>
                            <td class="text-uppercase fw-semibold">{{ str_replace('_', ' ', $item->jenis_agenda) }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                            <td>{{ $item->target_km ? number_format($item->target_km, 0, ',', '.') . ' KM' : '-' }}</td>
                            <td class="{{ Auth::user()->role !== 'admin' ? 'pe-4' : '' }}">
                                @if($sisaHari < 0)
                                    <span class="badge badge-soft-danger">Terlambat {{ abs($sisaHari) }} hari</span>
                                @elseif($sisaHari <= 7)
                                    <span class="badge badge-soft-warning">H-{{ $sisaHari }} (Mendekati)</span>
                                @else
                                    <span class="badge badge-soft-success">Aman ({{ $sisaHari }} hari lagi)</span>
                                @endif
                            </td>
                            @if(Auth::user()->role === 'admin')
                                <td class="text-end pe-4">
                                    <form action="{{ route('schedules.renew', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tandai selesai dan perpanjang jadwal ke periode berikutnya?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" title="Selesai & Perpanjang">
                                            <i class="fas fa-check me-1"></i> Perpanjang
                                        </button>
                                    </form>

                                    <form action="{{ route('schedules.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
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
                            <td colspan="{{ Auth::user()->role === 'admin' ? 8 : 7 }}" class="text-center text-muted py-4">Belum ada jadwal berkala terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection