<?php

namespace Database\Seeders;

use App\Models\FuelLog;
use App\Models\MaintenanceSchedule;
use App\Models\ServiceLog;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Utama Admin (Akun Sopir daftar mandiri via /register)
        $admin = User::create([
            'name' => 'Admin Logistik',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_hp' => '6281234567890',
        ]);

        // 2. Master Data Armada (Belum ditugaskan ke sopir)
        $mobil1 = Vehicle::create([
            'driver_id' => null,
            'plat_nomor' => 'B 9124 TKA',
            'merk_tipe' => 'Toyota Hilux Double Cabin',
            'tahun_pembuatan' => 2022,
            'odometer_terakhir' => 45200,
            'status' => 'aktif',
        ]);

        $mobil2 = Vehicle::create([
            'driver_id' => null,
            'plat_nomor' => 'B 9801 UXY',
            'merk_tipe' => 'Mitsubishi Colt Diesel FE 74',
            'tahun_pembuatan' => 2021,
            'odometer_terakhir' => 78500,
            'status' => 'aktif',
        ]);

        $mobil3 = Vehicle::create([
            'driver_id' => null,
            'plat_nomor' => 'B 9452 KLP',
            'merk_tipe' => 'Isuzu Traga Box',
            'tahun_pembuatan' => 2023,
            'odometer_terakhir' => 31800,
            'status' => 'sedang_servis',
        ]);

        // 3. Jadwal Perawatan Berkala
        MaintenanceSchedule::create([
            'vehicle_id' => $mobil1->id,
            'jenis_agenda' => 'ganti_oli',
            'tanggal_jatuh_tempo' => now()->addDays(4)->toDateString(),
            'target_km' => 50000,
            'status_reminder' => 'mendekati',
        ]);

        MaintenanceSchedule::create([
            'vehicle_id' => $mobil2->id,
            'jenis_agenda' => 'uji_kir',
            'tanggal_jatuh_tempo' => now()->addDays(21)->toDateString(),
            'target_km' => null,
            'status_reminder' => 'aman',
        ]);

        // 4. Riwayat Servis Awal (Untuk Grafik Dashboard Admin)
        ServiceLog::create([
            'vehicle_id' => $mobil1->id,
            'reported_by' => $admin->id,
            'tanggal_servis' => now()->subMonths(2)->toDateString(),
            'jenis_servis' => 'rutin',
            'keluhan_atau_detail' => 'Ganti oli mesin, filter oli, dan spooring balancing.',
            'biaya' => 1450000,
            'status_pengajuan' => 'selesai',
        ]);

        ServiceLog::create([
            'vehicle_id' => $mobil2->id,
            'reported_by' => $admin->id,
            'tanggal_servis' => now()->subMonth()->toDateString(),
            'jenis_servis' => 'rutin',
            'keluhan_atau_detail' => 'Penggantian kampas rem depan & pengecekan kaki-kaki.',
            'biaya' => 2350000,
            'status_pengajuan' => 'selesai',
        ]);

        ServiceLog::create([
            'vehicle_id' => $mobil1->id,
            'reported_by' => $admin->id,
            'tanggal_servis' => now()->toDateString(),
            'jenis_servis' => 'rutin',
            'keluhan_atau_detail' => 'Tune up berkala & ganti filter udara.',
            'biaya' => 980000,
            'status_pengajuan' => 'selesai',
        ]);

        ServiceLog::create([
            'vehicle_id' => $mobil3->id,
            'reported_by' => $admin->id,
            'tanggal_servis' => now()->toDateString(),
            'jenis_servis' => 'perbaikan_darurat',
            'keluhan_atau_detail' => 'Perbaikan sistem kelistrikan dan dinamo starter.',
            'biaya' => 0,
            'status_pengajuan' => 'disetujui',
        ]);

        // 5. Log Konsumsi BBM Awal
        FuelLog::create([
            'vehicle_id' => $mobil1->id,
            'driver_id' => null,
            'tanggal_isi' => now()->subMonths(2)->toDateString(),
            'jenis_bbm' => 'Dexlite',
            'liter' => 45.5,
            'total_harga' => 650000,
            'odometer_saat_isi' => 44100,
        ]);

        FuelLog::create([
            'vehicle_id' => $mobil2->id,
            'driver_id' => null,
            'tanggal_isi' => now()->subMonth()->toDateString(),
            'jenis_bbm' => 'Bio Solar',
            'liter' => 80.0,
            'total_harga' => 544000,
            'odometer_saat_isi' => 77900,
        ]);

        FuelLog::create([
            'vehicle_id' => $mobil1->id,
            'driver_id' => null,
            'tanggal_isi' => now()->toDateString(),
            'jenis_bbm' => 'Dexlite',
            'liter' => 40.0,
            'total_harga' => 580000,
            'odometer_saat_isi' => 45200,
        ]);
    }
}