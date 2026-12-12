<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Biaya Servis Armada</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { margin: 0 0 4px 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 0; font-size: 11px; color: #555; }
        .meta { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { background-color: #f9f9f9; font-weight: bold; }
        .footer { margin-top: 25px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Biaya Perawatan & Servis Armada</h2>
        <p>Sistem Informasi Manajemen Armada (Fleet & Maintenance Tracker)</p>
    </div>

    <div class="meta">
        <strong>Unit Armada:</strong> {{ $vehicle ? $vehicle->plat_nomor . ' (' . $vehicle->merk_tipe . ')' : 'Semua Unit Armada' }} &nbsp;|&nbsp;
        <strong>Periode:</strong> {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} s/d {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }} &nbsp;|&nbsp;
        <strong>Dicetak:</strong> {{ now()->format('d M Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="11%">Tanggal</th>
                <th width="12%">Plat Nomor</th>
                <th width="17%">Kendaraan</th>
                <th width="12%">Jenis</th>
                <th width="20%">Detail Pekerjaan</th>
                <th width="12%">Bengkel</th>
                <th width="12%" class="text-right">Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $index => $log)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->tanggal_servis)->format('d/m/Y') }}</td>
                    <td><strong>{{ $log->vehicle->plat_nomor }}</strong></td>
                    <td>{{ $log->vehicle->merk_tipe }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $log->jenis_servis)) }}</td>
                    <td>{{ $log->keluhan_atau_detail }}</td>
                    <td>{{ $log->nama_bengkel ?? '-' }}</td>
                    <td class="text-right">{{ number_format($log->biaya, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data pengeluaran servis pada filter yang dipilih.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="7" class="text-right">TOTAL BIAYA PERAWATAN</td>
                <td class="text-right">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Mengetahui,<br><br><br><br>
        <strong>Manajer Operasional / Logistik</strong>
    </div>
</body>
</html>