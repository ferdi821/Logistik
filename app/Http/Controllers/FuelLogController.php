<?php

namespace App\Http\Controllers;

use App\Models\FuelLog;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FuelLogController extends Controller
{
    public function index()
    {
        $query = FuelLog::with(['vehicle', 'driver'])
            ->orderBy('tanggal_isi', 'desc')
            ->orderBy('id', 'desc');

        if (Auth::user()->role === 'sopir') {
            $query->where('driver_id', Auth::id());
        }

        $fuelLogs = $query->get();
        $totalPengeluaranBbm = $fuelLogs->sum('total_harga');
        $totalLiter = $fuelLogs->sum('liter');

        return view('fuels.index', compact('fuelLogs', 'totalPengeluaranBbm', 'totalLiter'));
    }

    public function create()
    {
        if (Auth::user()->role === 'sopir') {
            $vehicles = Vehicle::where('status', '!=', 'nonaktif')->where('driver_id', Auth::id())->orderBy('plat_nomor')->get();
            $drivers = User::where('id', Auth::id())->get();
        } else {
            $vehicles = Vehicle::where('status', '!=', 'nonaktif')->orderBy('plat_nomor')->get();
            $drivers = User::where('role', 'sopir')->orderBy('name')->get();
        }

        return view('fuels.create', compact('vehicles', 'drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id'        => 'required|exists:vehicles,id',
            'driver_id'         => 'nullable|exists:users,id',
            'tanggal_isi'       => 'required|date',
            'jenis_bbm'         => 'required|string|max:50',
            'liter'             => 'required|numeric|min:0.1',
            'total_harga'       => 'required|integer|min:1000',
            'odometer_saat_isi' => 'required|integer|min:0',
        ]);

        if (Auth::user()->role === 'sopir') {
            $validated['driver_id'] = Auth::id();
        }

        $fuel = FuelLog::create($validated);

        if ($validated['odometer_saat_isi'] > $fuel->vehicle->odometer_terakhir) {
            $fuel->vehicle->update([
                'odometer_terakhir' => $validated['odometer_saat_isi'],
            ]);
        }

        return redirect()->route('fuels.index')
            ->with('success', 'Catatan pengisian BBM berhasil disimpan.');
    }

    public function destroy(FuelLog $fuel)
    {
        $fuel->delete();

        return redirect()->route('fuels.index')
            ->with('success', 'Catatan BBM berhasil dihapus.');
    }
}