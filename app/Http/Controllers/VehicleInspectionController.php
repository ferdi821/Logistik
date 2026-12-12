<?php

namespace App\Http\Controllers;

use App\Models\ServiceLog;
use App\Models\Vehicle;
use App\Models\VehicleInspection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleInspectionController extends Controller
{
    public function index()
    {
        $query = VehicleInspection::with(['vehicle', 'inspector'])
            ->orderBy('tanggal_inspeksi', 'desc')
            ->orderBy('id', 'desc');

        if (Auth::user()->role === 'sopir') {
            $query->where('inspector_id', Auth::id());
        }

        $inspections = $query->get();

        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        $query = Vehicle::where('status', '!=', 'nonaktif')->orderBy('plat_nomor');

        if (Auth::user()->role === 'sopir') {
            $query->where('driver_id', Auth::id());
        }

        $vehicles = $query->get();

        return view('inspections.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id'       => 'required|exists:vehicles,id',
            'tanggal_inspeksi' => 'required|date',
            'rem'              => 'required|in:baik,rusak',
            'ban'              => 'required|in:baik,rusak',
            'lampu'            => 'required|in:baik,rusak',
            'oli_mesin'        => 'required|in:baik,rusak',
            'air_radiator'     => 'required|in:baik,rusak',
            'surat_kendaraan'  => 'required|in:lengkap,tidak_lengkap',
            'catatan'          => 'nullable|string',
        ]);

        $kerusakan = [];
        foreach (['rem' => 'Rem', 'ban' => 'Ban', 'lampu' => 'Lampu', 'oli_mesin' => 'Oli Mesin', 'air_radiator' => 'Air Radiator'] as $field => $label) {
            if ($validated[$field] === 'rusak') {
                $kerusakan[] = $label;
            }
        }

        $perluPerbaikan = count($kerusakan) > 0;
        $validated['inspector_id'] = Auth::id();
        $validated['status_kelaikan'] = $perluPerbaikan ? 'perlu_perbaikan' : 'layak_jalan';

        $inspection = VehicleInspection::create($validated);

        if ($perluPerbaikan) {
            $detailKerusakan = 'Temuan Inspeksi P2H (' . $inspection->tanggal_inspeksi . '): Komponen rusak pada ' . implode(', ', $kerusakan) . '. ' . ($validated['catatan'] ?? '');

            ServiceLog::create([
                'vehicle_id'          => $validated['vehicle_id'],
                'reported_by'         => Auth::id(),
                'tanggal_servis'      => $validated['tanggal_inspeksi'],
                'jenis_servis'        => 'perbaikan_darurat',
                'keluhan_atau_detail' => trim($detailKerusakan),
                'status_pengajuan'    => 'pending',
            ]);

            return redirect()->route('inspections.index')
                ->with('warning', 'Inspeksi disimpan dengan status PERLU PERBAIKAN. Draf pengajuan servis otomatis dibuat!');
        }

        return redirect()->route('inspections.index')
            ->with('success', 'Inspeksi harian P2H berhasil disimpan. Unit dinyatakan Layak Jalan.');
    }

    public function destroy(VehicleInspection $inspection)
    {
        $inspection->delete();

        return redirect()->route('inspections.index')
            ->with('success', 'Data inspeksi berhasil dihapus.');
    }
}