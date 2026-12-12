<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceSchedule;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceScheduleController extends Controller
{
    public function index()
    {
        $query = MaintenanceSchedule::with('vehicle.driver')
            ->orderBy('tanggal_jatuh_tempo', 'asc');

        if (Auth::user()->role === 'sopir') {
            $vehicleIds = Vehicle::where('driver_id', Auth::id())->pluck('id');
            $query->whereIn('vehicle_id', $vehicleIds);
        }

        $schedules = $query->get();

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('status', '!=', 'nonaktif')
            ->orderBy('plat_nomor')
            ->get();

        return view('schedules.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id'          => 'required|exists:vehicles,id',
            'jenis_agenda'        => 'required|in:ganti_oli,servis_rutin,pajak_tahunan,uji_kir',
            'tanggal_jatuh_tempo' => 'required|date',
            'target_km'           => 'nullable|integer|min:0',
        ]);

        MaintenanceSchedule::create($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal berkala berhasil ditambahkan.');
    }

    public function renew(MaintenanceSchedule $schedule)
    {
        $tanggalLama = Carbon::parse($schedule->tanggal_jatuh_tempo);

        // Otomatis geser jatuh tempo sesuai jenis agenda
        $tanggalBaru = match ($schedule->jenis_agenda) {
            'ganti_oli'     => $tanggalLama->addMonths(3),
            'servis_rutin'  => $tanggalLama->addMonths(6),
            'uji_kir'       => $tanggalLama->addMonths(6),
            'pajak_tahunan' => $tanggalLama->addYear(),
        };

        $targetKmBaru = $schedule->target_km
            ? $schedule->target_km + 5000
            : null;

        $schedule->update([
            'tanggal_jatuh_tempo' => $tanggalBaru->toDateString(),
            'target_km'           => $targetKmBaru,
            'status_reminder'     => 'aman',
        ]);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal diperbarui & otomatis diperpanjang ke ' . $tanggalBaru->format('d M Y') . '.');
    }

    public function destroy(MaintenanceSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal berkala berhasil dihapus.');
    }
}