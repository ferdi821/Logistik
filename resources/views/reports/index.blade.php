@extends('layouts.sbadmin')

@section('title', 'Laporan Biaya Servis')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Perawatan & Servis</div>
        <h1 class="ft-page-title">Laporan Biaya Perawatan</h1>
        <div class="ft-page-subtitle">Rekapitulasi pengeluaran servis selesai dan ekspor dokumen PDF.</div>
    </div>
    <a href="{{ route('reports.pdf', request()->query()) }}" class="btn btn-danger">
        <i class="fas fa-file-pdf me-1"></i> Export PDF
    </a>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-filter text-primary me-2"></i>Filter Laporan</div>
    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Unit Armada</label>
                <select name="vehicle_id" class="form-select">
                    <option value="">-- Semua Armada --</option>
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>
                            {{ $v->plat_nomor }} - {{ $v->merk_tipe }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('reports.index') }}" class="btn btn-light border">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-table text-primary me-2"></i>Rincian Pengeluaran Servis</span>
        <span class="badge badge-soft-success fs-6">Total: Rp {{ number_format($totalBiaya, 0, ',', '.') }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Tanggal</th>
                        <th>Plat Nomor</th>
                        <th>Kendaraan</th>
                        <th>Jenis Servis</th>
                        <th>Detail Pekerjaan</th>
                        <th>Bengkel</th>
                        <th class="text-end pe-4">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $index => $log)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($log->tanggal_servis)->format('d M Y') }}</td>
                            <td class="fw-bold">{{ $log->vehicle->plat_nomor }}</td>
                            <td>{{ $log->vehicle->merk_tipe }}</td>
                            <td class="text-uppercase">{{ str_replace('_', ' ', $log->jenis_servis) }}</td>
                            <td>{{ $log->keluhan_atau_detail }}</td>
                            <td>{{ $log->nama_bengkel ?? '-' }}</td>
                            <td class="text-end fw-semibold pe-4">Rp {{ number_format($log->biaya, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data servis selesai pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($logs->count() > 0)
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="7" class="text-end">TOTAL PENGELUARAN</td>
                            <td class="text-end pe-4">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection