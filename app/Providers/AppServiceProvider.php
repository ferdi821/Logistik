<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\FuelLog;
use App\Models\MaintenanceSchedule;
use App\Models\ServiceLog;
use App\Models\TripLog;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleInspection;
use App\Models\Workshop;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $monitoredModels = [
            Vehicle::class             => ['Data Armada', 'plat_nomor'],
            MaintenanceSchedule::class => ['Jadwal Berkala', 'jenis_agenda'],
            FuelLog::class             => ['Konsumsi BBM', 'jenis_bbm'],
            Workshop::class            => ['Mitra Bengkel', 'nama_bengkel'],
            ServiceLog::class          => ['Servis Armada', 'keluhan_atau_detail'],
            User::class                => ['Manajemen Pengguna', 'name'],
            VehicleInspection::class   => ['Inspeksi P2H', 'status_kelaikan'],
            TripLog::class             => ['Log Perjalanan', 'tujuan'],
        ];

        foreach ($monitoredModels as $modelClass => [$modulName, $labelField]) {
            $modelClass::created(function ($model) use ($modulName, $labelField) {
                if (Auth::check()) {
                    $label = $model->{$labelField} ?? ('ID #' . $model->id);
                    ActivityLog::record($modulName, 'Tambah', "Menambahkan data baru ({$label})");
                }
            });

            $modelClass::updated(function ($model) use ($modulName, $labelField) {
                if (Auth::check()) {
                    $label = $model->{$labelField} ?? ('ID #' . $model->id);
                    ActivityLog::record($modulName, 'Ubah', "Memperbarui data ({$label})");
                }
            });

            $modelClass::deleted(function ($model) use ($modulName, $labelField) {
                if (Auth::check()) {
                    $label = $model->{$labelField} ?? ('ID #' . $model->id);
                    ActivityLog::record($modulName, 'Hapus', "Menghapus data ({$label})");
                }
            });
        }
    }
}