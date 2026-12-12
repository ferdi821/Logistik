<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\FuelLogController;
use App\Http\Controllers\MaintenanceScheduleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceLogController;
use App\Http\Controllers\TripLogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleInspectionController;
use App\Http\Controllers\WorkshopController;
use App\Models\FuelLog;
use App\Models\MaintenanceSchedule;
use App\Models\ServiceLog;
use App\Models\TripLog;
use App\Models\Vehicle;
use App\Models\VehicleInspection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    // Tampilan khusus Role Sopir
    if ($user->role === 'sopir') {
        $myVehicles = Vehicle::where('driver_id', $user->id)->get();
        $vehicleIds = $myVehicles->pluck('id');

        $mySchedules = MaintenanceSchedule::with('vehicle')
            ->whereIn('vehicle_id', $vehicleIds)
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->get();

        $myServices = ServiceLog::with('vehicle')
            ->where('reported_by', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $cekP2hHariIni = VehicleInspection::where('inspector_id', $user->id)
            ->whereDate('tanggal_inspeksi', now()->toDateString())
            ->exists();

        $totalPerjalanan = TripLog::where('driver_id', $user->id)->count();
        $perjalananAktif = TripLog::where('driver_id', $user->id)
            ->where('status_perjalanan', 'berlangsung')
            ->count();

        $servisAktif = ServiceLog::where('reported_by', $user->id)
            ->whereIn('status_pengajuan', ['pending', 'disetujui'])
            ->count();

        return view('dashboard.sopir', compact(
            'myVehicles',
            'mySchedules',
            'myServices',
            'cekP2hHariIni',
            'totalPerjalanan',
            'perjalananAktif',
            'servisAktif'
        ));
    }

    // Tampilan Role Admin
    $totalAktif = Vehicle::where('status', 'aktif')->count();
    $sedangServis = Vehicle::where('status', 'sedang_servis')->count();
    $nonaktif = Vehicle::where('status', 'nonaktif')->count();

    $jadwalUrgent = MaintenanceSchedule::with('vehicle.driver')
        ->orderBy('tanggal_jatuh_tempo', 'asc')
        ->get();

    $biayaServisBulanIni = ServiceLog::where('status_pengajuan', 'selesai')
        ->whereYear('tanggal_servis', now()->year)
        ->whereMonth('tanggal_servis', now()->month)
        ->sum('biaya');

    $biayaBbmBulanIni = FuelLog::whereYear('tanggal_isi', now()->year)
        ->whereMonth('tanggal_isi', now()->month)
        ->sum('total_harga');

    $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $dataServisBulanan = [];
    $dataBbmBulanan = [];

    for ($m = 1; $m <= 12; $m++) {
        $dataServisBulanan[] = (int) ServiceLog::where('status_pengajuan', 'selesai')
            ->whereYear('tanggal_servis', now()->year)
            ->whereMonth('tanggal_servis', $m)
            ->sum('biaya');

        $dataBbmBulanan[] = (int) FuelLog::whereYear('tanggal_isi', now()->year)
            ->whereMonth('tanggal_isi', $m)
            ->sum('total_harga');
    }

    return view('dashboard.admin', compact(
        'totalAktif',
        'sedangServis',
        'nonaktif',
        'jadwalUrgent',
        'biayaServisBulanIni',
        'biayaBbmBulanIni',
        'bulanLabels',
        'dataServisBulanan',
        'dataBbmBulanan'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Rute yang dapat diakses oleh Admin dan Sopir
    Route::get('/inspections', [VehicleInspectionController::class, 'index'])->name('inspections.index');
    Route::get('/inspections/create', [VehicleInspectionController::class, 'create'])->name('inspections.create');
    Route::post('/inspections', [VehicleInspectionController::class, 'store'])->name('inspections.store');

    Route::get('/trips', [TripLogController::class, 'index'])->name('trips.index');
    Route::get('/trips/create', [TripLogController::class, 'create'])->name('trips.create');
    Route::post('/trips', [TripLogController::class, 'store'])->name('trips.store');
    Route::get('/trips/{trip}/complete', [TripLogController::class, 'completeForm'])->name('trips.complete.form');
    Route::post('/trips/{trip}/complete', [TripLogController::class, 'completeStore'])->name('trips.complete.store');

    Route::get('/schedules', [MaintenanceScheduleController::class, 'index'])->name('schedules.index');

    Route::get('/fuels', [FuelLogController::class, 'index'])->name('fuels.index');
    Route::get('/fuels/create', [FuelLogController::class, 'create'])->name('fuels.create');
    Route::post('/fuels', [FuelLogController::class, 'store'])->name('fuels.store');

    Route::get('/workshops', [WorkshopController::class, 'index'])->name('workshops.index');

    Route::get('/services', [ServiceLogController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceLogController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceLogController::class, 'store'])->name('services.store');

    // Rute khusus Admin (Terkunci oleh Role Middleware)
    Route::middleware('role:admin')->group(function () {
        Route::resource('vehicles', VehicleController::class);
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('workshops', WorkshopController::class)->except(['index', 'show']);

        Route::delete('/inspections/{inspection}', [VehicleInspectionController::class, 'destroy'])->name('inspections.destroy');
        Route::delete('/trips/{trip}', [TripLogController::class, 'destroy'])->name('trips.destroy');
        Route::delete('/fuels/{fuel}', [FuelLogController::class, 'destroy'])->name('fuels.destroy');

        Route::get('/schedules/create', [MaintenanceScheduleController::class, 'create'])->name('schedules.create');
        Route::post('/schedules', [MaintenanceScheduleController::class, 'store'])->name('schedules.store');
        Route::patch('/schedules/{schedule}/renew', [MaintenanceScheduleController::class, 'renew'])->name('schedules.renew');
        Route::delete('/schedules/{schedule}', [MaintenanceScheduleController::class, 'destroy'])->name('schedules.destroy');

        Route::patch('/services/{service}/approve', [ServiceLogController::class, 'approve'])->name('services.approve');
        Route::patch('/services/{service}/reject', [ServiceLogController::class, 'reject'])->name('services.reject');
        Route::get('/services/{service}/complete', [ServiceLogController::class, 'completeForm'])->name('services.complete.form');
        Route::post('/services/{service}/complete', [ServiceLogController::class, 'completeStore'])->name('services.complete.store');
        Route::delete('/services/{service}', [ServiceLogController::class, 'destroy'])->name('services.destroy');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');

        Route::get('/activities', [ActivityLogController::class, 'index'])->name('activities.index');
        Route::delete('/activities/clear', [ActivityLogController::class, 'clear'])->name('activities.clear');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';