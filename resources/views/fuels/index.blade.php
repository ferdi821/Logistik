@extends('layouts.sbadmin')

@section('title', 'Konsumsi BBM')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Operasional Armada</div>
        <h1 class="ft-page-title">Log Konsumsi BBM</h1>
        <div class="ft-page-subtitle">Pencatatan pengisian bahan bakar dan pemantauan odometer unit.</div>
    </div>
    <a href="{{ route('fuels.create') }}" class="btn btn-primary">
        <i class="fas fa-gas-pump me-1"></i> Catat Pengisian BBM
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-semibold">Total Volume BBM Tercatat</div>
                    <div class="fs-3 fw-bold mt-1">{{ number_format($totalLiter, 2, ',', '.') }} <span class="fs-6 fw-normal text-muted">Liter</span></div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #e0f2fe; color: #0284c7;">
                    <i class="fas fa-gas-pump fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-semibold">Total Pengeluaran BBM</div>
                    <div class="fs-3 fw-bold mt-1">Rp {{ number_format($totalPengeluaranBbm, 0, ',', '.') }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #dcfce7; color: #16a34a;">
                    <i class="fas fa-money-bill-wave fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-list text-primary me-2"></i>Riwayat Pengisian Bahan Bakar</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Tanggal</th>
                        <th>Armada</th>
                        <th>Sopir</th>
                        <th>Jenis BBM</th>
                        <th class="text-end">Volume</th>
                        <th class="text-end">Total Harga</th>
                        <th class="text-end">Odometer</th>
                        <th width="8%" class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fuelLogs as $index => $fuel)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($fuel->tanggal_isi)->format('d M Y') }}</td>
                            <td>
                                <strong>{{ $fuel->vehicle->plat_nomor }}</strong><br>
                                <small class="text-muted">{{ $fuel->vehicle->merk_tipe }}</small>
                            </td>
                            <td>{{ $fuel->driver->name ?? '-' }}</td>
                            <td><span class="badge badge-soft-info">{{ $fuel->jenis_bbm }}</span></td>
                            <td class="text-end">{{ number_format($fuel->liter, 2, ',', '.') }} L</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($fuel->total_harga, 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($fuel->odometer_saat_isi, 0, ',', '.') }} KM</td>
                            <td class="text-end pe-4">
                                <form action="{{ route('fuels.destroy', $fuel->id) }}" method="POST" onsubmit="return confirm('Hapus catatan BBM ini?')">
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
                            <td colspan="9" class="text-center text-muted py-4">Belum ada catatan pengisian BBM.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection