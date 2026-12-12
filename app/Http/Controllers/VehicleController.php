<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('driver')->latest()->get();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $drivers = User::where('role', 'sopir')->orderBy('name')->get();
        return view('vehicles.create', compact('drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plat_nomor'        => 'required|string|max:20|unique:vehicles,plat_nomor',
            'merk_tipe'         => 'required|string|max:100',
            'tahun_pembuatan'   => 'required|digits:4|integer|min:1990|max:' . (date('Y') + 1),
            'odometer_terakhir' => 'required|integer|min:0',
            'driver_id'         => 'nullable|exists:users,id',
            'status'            => 'required|in:aktif,sedang_servis,nonaktif',
        ]);

        $validated['plat_nomor'] = strtoupper($validated['plat_nomor']);

        Vehicle::create($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Data armada berhasil ditambahkan.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['driver', 'schedules', 'serviceLogs.reporter']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $drivers = User::where('role', 'sopir')->orderBy('name')->get();
        return view('vehicles.edit', compact('vehicle', 'drivers'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'plat_nomor'        => 'required|string|max:20|unique:vehicles,plat_nomor,' . $vehicle->id,
            'merk_tipe'         => 'required|string|max:100',
            'tahun_pembuatan'   => 'required|digits:4|integer|min:1990|max:' . (date('Y') + 1),
            'odometer_terakhir' => 'required|integer|min:0',
            'driver_id'         => 'nullable|exists:users,id',
            'status'            => 'required|in:aktif,sedang_servis,nonaktif',
        ]);

        $validated['plat_nomor'] = strtoupper($validated['plat_nomor']);

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Data armada berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', 'Data armada berhasil dihapus.');
    }
}