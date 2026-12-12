@extends('layouts.sbadmin')

@section('title', 'Dashboard Sopir')

@section('content')
@php
    $user = Auth::user();
    $simExpired = $user->masa_berlaku_sim
        ? now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($user->masa_berlaku_sim)->startOfDay(), false)
        : null;
@endphp

<!-- Hero Banner Portal Sopir -->
<div class="card border-0 text-white mt-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); border-radius: 18px;">
    <div class="card-body p-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 mb-2">
                    <i class="fas fa-id-badge me-1"></i> PORTAL OPERASIONAL SOPIR
                </span>
                <h2 class="fw-bold mb-1 text-white">Selamat Bertugas, {{ $user->name }}</h2>
                <p class="text-white-50 small mb-3">
                    Pastikan pemeriksaan harian (P2H) selesai sebelum berangkat dan laporkan kendala armada lebih awal.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('inspections.create') }}" class="btn btn-primary">
                        <i class="fas fa-clipboard-check me-1"></i> Cek Harian (P2H)
                    </a>
                    <a href="{{ route('trips.create') }}" class="btn btn-light text-dark">
                        <i class="fas fa-route text-primary me-1"></i> Catat Perjalanan
                    </a>
                    <a href="{{ route('fuels.create') }}" class="btn btn-outline-light">
                        <i class="fas fa-gas-pump me-1"></i> Isi BBM
                    </a>
                    <a href="{{ route('services.create') }}" class="btn btn-outline-warning">
                        <i class="fas fa-wrench me-1"></i> Lapor Rusak
                    </a>
                </div>
            </div>

            <!-- Kartu Status SIM -->
            <div class="col-lg-5">
                <div class="p-3 rounded-4" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-uppercase text-white-50 fw-bold" style="letter-spacing: 0.06em;">Status Lisensi Mengemudi</span>
                        @if($simExpired === null)
                            <span class="badge bg-secondary">Belum Diisi</span>
                        @elseif($simExpired < 0)
                            <span class="badge bg-danger">SIM Kedaluwarsa</span>
                        @elseif($simExpired <= 30)
                            <span class="badge bg-warning text-dark">Segera Perpanjang</span>
                        @else
                            <span class="badge bg-success">SIM Aktif</span>
                        @endif
                    </div>
                    <div class="fs-5 fw-bold text-white mb-1">
                        {{ $user->no_sim ? 'SIM: ' . $user->no_sim : 'Nomor SIM belum dilengkapi' }}
                    </div>
                    <div class="small text-white-50 d-flex justify-content-between align-items-center">
                        <span>
                            Berlaku s/d:
                            <strong class="text-white">
                                {{ $user->masa_berlaku_sim ? \Carbon\Carbon::parse($user->masa_berlaku_sim)->format('d M Y') : '-' }}
                            </strong>
                        </span>
                        <a href="{{ route('profile.edit') }}" class="text-info text-decoration-none small fw-semibold">
                            Update &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4 Kartu KPI Ringkas -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card h-100" style="border-top: 3px solid #2563eb;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small fw-semibold text-muted">Unit Dipegang</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $myVehicles->count() }} <span class="fs-6 fw-normal text-muted">Unit</span></div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #dbeafe; color: #2563eb;">
                    <i class="fas fa-truck fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100" style="border-top: 3px solid {{ $cekP2hHariIni ? '#16a34a' : '#f59e0b' }};">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small fw-semibold text-muted">Inspeksi P2H Hari Ini</div>
                    <div class="fs-5 fw-bold mt-2 {{ $cekP2hHariIni ? 'text-success' : 'text-warning' }}">
                        {{ $cekP2hHariIni ? 'Sudah Dicek' : 'Belum Dicek' }}
                    </div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: {{ $cekP2hHariIni ? '#dcfce7' : '#fef3c7' }}; color: {{ $cekP2hHariIni ? '#16a34a' : '#d97706' }};">
                    <i class="fas fa-clipboard-check fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100" style="border-top: 3px solid #0284c7;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small fw-semibold text-muted">Riwayat Perjalanan</div>
                    <div class="fs-3 fw-bold text-dark mt-1">
                        {{ $totalPerjalanan }}
                        @if($perjalananAktif > 0)
                            <span class="badge badge-soft-primary align-middle ms-1">{{ $perjalananAktif }} Aktif</span>
                        @endif
                    </div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #e0f2fe; color: #0284c7;">
                    <i class="fas fa-route fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100" style="border-top: 3px solid #dc2626;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small fw-semibold text-muted">Servis Diproses</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $servisAktif }} <span class="fs-6 fw-normal text-muted">Laporan</span></div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #fee2e2; color: #dc2626;">
                    <i class="fas fa-wrench fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info Kendaraan yang Dipegang -->
<div class="row g-3 mb-4">
    @forelse($myVehicles as $v)
        <div class="col-md-6">
            <div class="card h-100" style="border-left: 4px solid {{ $v->status === 'aktif' ? '#2563eb' : '#f59e0b' }};">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge {{ $v->status === 'aktif' ? 'badge-soft-success' : 'badge-soft-warning' }} mb-2">
                                {{ $v->status === 'aktif' ? 'Siap Operasional' : 'Sedang Servis' }}
                            </span>
                            <h3 class="fw-bold mb-0">{{ $v->plat_nomor }}</h3>
                            <div class="text-muted">{{ $v->merk_tipe }} ({{ $v->tahun_pembuatan }})</div>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #dbeafe; color: #2563eb;">
                            <i class="fas fa-truck fa-lg"></i>
                        </div>
                    </div>
                    <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Odometer Terakhir</small>
                            <span class="fw-bold fs-5">{{ number_format($v->odometer_terakhir, 0, ',', '.') }} KM</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('inspections.create') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-check-square me-1"></i> P2H
                            </a>
                            <a href="{{ route('services.create') }}" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-exclamation-circle me-1"></i> Ajukan Servis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card" style="border: 1.5px dashed #cbd5e1; background-color: #ffffff;">
                <div class="card-body d-flex flex-wrap align-items-center justify-content-between p-4 gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #eff6ff; color: #2563eb;">
                            <i class="fas fa-car-side fa-lg"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Belum Ada Unit Armada yang Ditugaskan</div>
                            <div class="small text-muted">Akun Anda sudah aktif. Silakan hubungi Admin Logistik agar unit kendaraan dipasangkan ke akun Anda.</div>
                        </div>
                    </div>
                    <a href="{{ route('workshops.index') }}" class="btn btn-sm btn-light border">
                        <i class="fas fa-store text-primary me-1"></i> Lihat Mitra Bengkel
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="row g-3">
    <!-- Jadwal Servis Unit Sopir -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-check text-primary me-2"></i>Jadwal Servis Unit Anda</span>
                <a href="{{ route('schedules.index') }}" class="btn btn-sm btn-light border">Detail</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Unit</th>
                                <th>Agenda</th>
                                <th>Jatuh Tempo</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mySchedules as $item)
                                @php
                                    $sisaHari = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->startOfDay(), false);
                                @endphp
                                <tr>
                                    <td class="ps-4 fw-bold">{{ $item->vehicle->plat_nomor }}</td>
                                    <td class="text-uppercase">{{ str_replace('_', ' ', $item->jenis_agenda) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                                    <td class="pe-4">
                                        @if($sisaHari < 0)
                                            <span class="badge badge-soft-danger">Terlambat {{ abs($sisaHari) }} hr</span>
                                        @elseif($sisaHari <= 7)
                                            <span class="badge badge-soft-warning">H-{{ $sisaHari }}</span>
                                        @else
                                            <span class="badge badge-soft-success">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Tidak ada jadwal servis terdekat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Pengajuan Servis Sopir -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-wrench text-warning me-2"></i>Pengajuan Servis Terbaru</span>
                <a href="{{ route('services.index') }}" class="btn btn-sm btn-light border">Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Unit</th>
                                <th>Keluhan</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myServices as $srv)
                                <tr>
                                    <td class="ps-4">{{ \Carbon\Carbon::parse($srv->tanggal_servis)->format('d M Y') }}</td>
                                    <td class="fw-bold">{{ $srv->vehicle->plat_nomor }}</td>
                                    <td>{{ Str::limit($srv->keluhan_atau_detail, 35) }}</td>
                                    <td class="pe-4">
                                        @if($srv->status_pengajuan === 'pending')
                                            <span class="badge badge-soft-warning">Menunggu</span>
                                        @elseif($srv->status_pengajuan === 'disetujui')
                                            <span class="badge badge-soft-primary">Dikerjakan</span>
                                        @elseif($srv->status_pengajuan === 'selesai')
                                            <span class="badge badge-soft-success">Selesai</span>
                                        @else
                                            <span class="badge badge-soft-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada pengajuan servis.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection