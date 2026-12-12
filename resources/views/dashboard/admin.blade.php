@extends('layouts.sbadmin')

@section('title', 'Dashboard')

@section('content')
<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-end mt-4 mb-4 gap-2">
    <div>
        <div class="ft-eyebrow">Ringkasan Operasional</div>
        <h1 class="ft-page-title">Dashboard Armada</h1>
        <div class="ft-page-subtitle">Pantau kesiapan armada, pengeluaran operasional, dan jadwal perawatan berkala.</div>
    </div>
    <div class="bg-white border rounded-3 px-3 py-2 small fw-semibold text-secondary shadow-sm">
        <i class="fas fa-calendar-alt text-primary me-1"></i> Tahun {{ date('Y') }}
    </div>
</div>

<!-- 4 Kartu Ringkasan dengan Aksen Warna -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card h-100" style="border-top: 3px solid #2563eb;">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="small fw-semibold text-muted">Armada Aktif</div>
                        <div class="fs-2 fw-bold text-dark mt-1">{{ $totalAktif }} <span class="fs-6 fw-normal text-muted">Unit</span></div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #dbeafe; color: #2563eb;">
                        <i class="fas fa-truck fa-lg"></i>
                    </div>
                </div>
                <div class="small text-muted">
                    <span class="text-primary fw-semibold">Siap jalan</span> &bull; Kendaraan berstatus aktif
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100" style="border-top: 3px solid #f59e0b;">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="small fw-semibold text-muted">Sedang Servis</div>
                        <div class="fs-2 fw-bold text-dark mt-1">{{ $sedangServis }} <span class="fs-6 fw-normal text-muted">Unit</span></div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #fef3c7; color: #d97706;">
                        <i class="fas fa-wrench fa-lg"></i>
                    </div>
                </div>
                <div class="small text-muted">
                    <span class="text-warning fw-semibold">Di bengkel</span> &bull; Dalam proses perawatan
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100" style="border-top: 3px solid #16a34a;">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="small fw-semibold text-muted">Biaya Servis Bulan Ini</div>
                        <div class="fs-4 fw-bold text-dark mt-2">Rp {{ number_format($biayaServisBulanIni, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #dcfce7; color: #16a34a;">
                        <i class="fas fa-file-invoice-dollar fa-lg"></i>
                    </div>
                </div>
                <div class="small text-muted">
                    <span class="text-success fw-semibold">{{ now()->translatedFormat('F Y') }}</span> &bull; Servis selesai
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100" style="border-top: 3px solid #0284c7;">
            <div class="card-body d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="small fw-semibold text-muted">Biaya BBM Bulan Ini</div>
                        <div class="fs-4 fw-bold text-dark mt-2">Rp {{ number_format($biayaBbmBulanIni, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #e0f2fe; color: #0284c7;">
                        <i class="fas fa-gas-pump fa-lg"></i>
                    </div>
                </div>
                <div class="small text-muted">
                    <span class="text-info fw-semibold">{{ now()->translatedFormat('F Y') }}</span> &bull; Pengisian bahan bakar
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris Grafik Chart.js -->
<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <div>
                    <div class="fw-bold text-dark" style="font-size: 1rem;">Tren Pengeluaran</div>
                    <div class="small text-muted fw-normal">Perbandingan biaya servis dan BBM sepanjang {{ date('Y') }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #eff6ff; color: #2563eb;">
                    <i class="fas fa-chart-bar"></i>
                </div>
            </div>
            <div class="card-body">
                <canvas id="expenseChart" height="115"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <div>
                    <div class="fw-bold text-dark" style="font-size: 1rem;">Status Kesiapan</div>
                    <div class="small text-muted fw-normal">Komposisi status unit kendaraan</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #eff6ff; color: #2563eb;">
                    <i class="fas fa-chart-pie"></i>
                </div>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="width: 100%; max-width: 250px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pengingat Jadwal Servis -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center py-3">
        <div>
            <i class="fas fa-bell text-warning me-2"></i>
            Peringatan Jadwal Servis, Oli, Pajak & Uji KIR
        </div>
        <a href="{{ route('schedules.index') }}" class="btn btn-sm btn-light border">Kelola Jadwal</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Plat Nomor</th>
                        <th>Kendaraan</th>
                        <th>Sopir</th>
                        <th>Jenis Agenda</th>
                        <th>Jatuh Tempo</th>
                        <th>Target KM</th>
                        <th class="pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalUrgent as $item)
                        @php
                            $sisaHari = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->startOfDay(), false);
                        @endphp
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $item->vehicle->plat_nomor }}</td>
                            <td>{{ $item->vehicle->merk_tipe }}</td>
                            <td>{{ $item->vehicle->driver->name ?? 'Belum ditentukan' }}</td>
                            <td class="text-uppercase fw-semibold">{{ str_replace('_', ' ', $item->jenis_agenda) }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                            <td>{{ $item->target_km ? number_format($item->target_km, 0, ',', '.') . ' KM' : '-' }}</td>
                            <td class="pe-4">
                                @if($sisaHari < 0)
                                    <span class="badge badge-soft-danger">Terlambat {{ abs($sisaHari) }} hari</span>
                                @elseif($sisaHari <= 7)
                                    <span class="badge badge-soft-warning">H-{{ $sisaHari }} (Mendekati)</span>
                                @else
                                    <span class="badge badge-soft-success">Aman ({{ $sisaHari }} hari lagi)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada jadwal perawatan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxExpense = document.getElementById('expenseChart').getContext('2d');
    new Chart(ctxExpense, {
        type: 'bar',
        data: {
            labels: @json($bulanLabels),
            datasets: [
                {
                    label: 'Biaya Servis (Rp)',
                    data: @json($dataServisBulanan),
                    backgroundColor: '#16a34a',
                    borderRadius: 6
                },
                {
                    label: 'Biaya BBM (Rp)',
                    data: @json($dataBbmBulanan),
                    backgroundColor: '#0284c7',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: { usePointStyle: true, boxWidth: 8 }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Sedang Servis', 'Nonaktif'],
            datasets: [{
                data: [{{ $totalAktif }}, {{ $sedangServis }}, {{ $nonaktif }}],
                backgroundColor: ['#2563eb', '#f59e0b', '#94a3b8'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            cutout: '68%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 16 }
                }
            }
        }
    });
</script>
@endpush