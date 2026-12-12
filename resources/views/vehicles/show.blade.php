@extends('layouts.sbadmin')

@section('title', 'Detail Armada')

@section('content')
<div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <div>
        <h1 class="mb-0">Detail Unit: {{ $vehicle->plat_nomor }}</h1>
        <small class="text-muted">{{ $vehicle->merk_tipe }} ({{ $vehicle->tahun_pembuatan }})</small>
    </div>
    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header fw-bold">Informasi Kendaraan</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="40%">Plat Nomor</th>
                        <td>: {{ $vehicle->plat_nomor }}</td>
                    </tr>
                    <tr>
                        <th>Merk / Tipe</th>
                        <td>: {{ $vehicle->merk_tipe }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Pembuatan</th>
                        <td>: {{ $vehicle->tahun_pembuatan }}</td>
                    </tr>
                    <tr>
                        <th>Odometer Terkini</th>
                        <td>: {{ number_format($vehicle->odometer_terakhir, 0, ',', '.') }} KM</td>
                    </tr>
                    <tr>
                        <th>Sopir</th>
                        <td>: {{ $vehicle->driver->name ?? 'Belum ditentukan' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header fw-bold">Jadwal Berkala Terdaftar</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($vehicle->schedules as $sch)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="text-uppercase">{{ str_replace('_', ' ', $sch->jenis_agenda) }}</strong><br>
                                <small class="text-muted">Jatuh tempo: {{ \Carbon\Carbon::parse($sch->tanggal_jatuh_tempo)->format('d M Y') }}</small>
                            </div>
                            <span class="badge bg-primary">{{ $sch->target_km ? number_format($sch->target_km, 0, ',', '.') . ' KM' : 'Rutin' }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada jadwal berkala untuk unit ini.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header fw-bold">Riwayat Perbaikan & Servis</div>
    <div class="card-body">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Keluhan / Detail</th>
                    <th>Bengkel</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicle->serviceLogs as $log)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($log->tanggal_servis)->format('d M Y') }}</td>
                        <td class="text-uppercase">{{ str_replace('_', ' ', $log->jenis_servis) }}</td>
                        <td>{{ $log->keluhan_atau_detail }}</td>
                        <td>{{ $log->nama_bengkel ?? '-' }}</td>
                        <td>Rp {{ number_format($log->biaya, 0, ',', '.') }}</td>
                        <td><span class="badge bg-info text-dark text-uppercase">{{ $log->status_pengajuan }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada riwayat servis tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection