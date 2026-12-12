<?php

namespace App\Http\Controllers;

use App\Models\TripLog;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripLogController extends Controller
{
    public function index()
    {
        $query = TripLog::with(['vehicle', 'driver'])
            ->orderBy('tanggal_berangkat', 'desc')
            ->orderBy('id', 'desc');

        if (Auth::user()->role === 'sopir') {
            $query->where('driver_id', Auth::id());
        }

        $trips = $query->get();

        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        if (Auth::user()->role === 'sopir') {
            $vehicles = Vehicle::where('status', 'aktif')->where('driver_id', Auth::id())->orderBy('plat_nomor')->get();
            $drivers = User::where('id', Auth::id())->get();
        } else {
            $vehicles = Vehicle::where('status', 'aktif')->orderBy('plat_nomor')->get();
            $drivers = User::where('role', 'sopir')->orderBy('name')->get();
        }

        return view('trips.create', compact('vehicles', 'drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id'        => 'required|exists:vehicles,id',
            'driver_id'         => 'nullable|exists:users,id',
            'tujuan'            => 'required|string|max:150',
            'keperluan'         => 'nullable|string|max:150',
            'tanggal_berangkat' => 'required|date',
            'km_awal'           => 'required|integer|min:0',
        ]);

        if (Auth::user()->role === 'sopir') {
            $validated['driver_id'] = Auth::id();
        }

        $validated['status_perjalanan'] = 'berlangsung';

        TripLog::create($validated);

        return redirect()->route('trips.index')
            ->with('success', 'Penugasan perjalanan unit berhasil dicatat.');
    }

    public function completeForm(TripLog $trip)
    {
        if (Auth::user()->role === 'sopir' && $trip->driver_id !== Auth::id()) {
            abort(403);
        }

        $trip->load(['vehicle', 'driver']);
        return view('trips.complete', compact('trip'));
    }

    public function completeStore(Request $request, TripLog $trip)
    {
        if (Auth::user()->role === 'sopir' && $trip->driver_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal_kembali' => 'required|date|after_or_equal:' . $trip->tanggal_berangkat,
            'km_akhir'        => 'required|integer|min:' . $trip->km_awal,
        ]);

        $trip->update([
            'tanggal_kembali'   => $validated['tanggal_kembali'],
            'km_akhir'          => $validated['km_akhir'],
            'status_perjalanan' => 'selesai',
        ]);

        if ($validated['km_akhir'] > $trip->vehicle->odometer_terakhir) {
            $trip->vehicle->update([
                'odometer_terakhir' => $validated['km_akhir'],
            ]);
        }

        return redirect()->route('trips.index')
            ->with('success', 'Perjalanan selesai! Odometer unit ' . $trip->vehicle->plat_nomor . ' diperbarui.');
    }

    public function destroy(TripLog $trip)
    {
        $trip->delete();

        return redirect()->route('trips.index')
            ->with('success', 'Riwayat perjalanan berhasil dihapus.');
    }
}