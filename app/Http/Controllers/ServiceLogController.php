<?php

namespace App\Http\Controllers;

use App\Models\ServiceLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceLogController extends Controller
{
    public function index()
    {
        $query = ServiceLog::with(['vehicle', 'reporter'])->latest();

        // Jika yang login sopir, tampilkan hanya laporan miliknya atau kendaraannya
        if (Auth::user()->role === 'sopir') {
            $query->where('reported_by', Auth::id());
        }

        $serviceLogs = $query->get();

        return view('services.index', compact('serviceLogs'));
    }

    public function create()
    {
    $query = Vehicle::where('status', '!=', 'nonaktif')->orderBy('plat_nomor');

    if (Auth::user()->role === 'sopir') {
        $query->where('driver_id', Auth::id());
    }

    $vehicles = $query->get();

    return view('services.create', compact('vehicles'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id'          => 'required|exists:vehicles,id',
            'tanggal_servis'      => 'required|date',
            'jenis_servis'        => 'required|in:rutin,perbaikan_darurat',
            'keluhan_atau_detail' => 'required|string',
            'nama_bengkel'        => 'nullable|string|max:100',
        ]);

        $isAdmin = Auth::user()->role === 'admin';

        $service = ServiceLog::create([
            'vehicle_id'          => $validated['vehicle_id'],
            'reported_by'         => Auth::id(),
            'tanggal_servis'      => $validated['tanggal_servis'],
            'jenis_servis'        => $validated['jenis_servis'],
            'keluhan_atau_detail' => $validated['keluhan_atau_detail'],
            'nama_bengkel'        => $validated['nama_bengkel'] ?? null,
            'status_pengajuan'    => $isAdmin ? 'disetujui' : 'pending',
        ]);

        // Jika diinput langsung oleh Admin, status kendaraan otomatis jadi sedang_servis
        if ($isAdmin) {
            $service->vehicle->update(['status' => 'sedang_servis']);
        }

        return redirect()->route('services.index')
            ->with('success', 'Data pengajuan servis berhasil disimpan.');
    }

    public function approve(ServiceLog $service)
    {
        $service->update(['status_pengajuan' => 'disetujui']);
        $service->vehicle->update(['status' => 'sedang_servis']);

        return redirect()->route('services.index')
            ->with('success', 'Pengajuan disetujui. Status unit ' . $service->vehicle->plat_nomor . ' diubah menjadi Sedang Servis.');
    }

    public function reject(ServiceLog $service)
    {
        $service->update(['status_pengajuan' => 'ditolak']);

        return redirect()->route('services.index')
            ->with('success', 'Pengajuan servis telah ditolak.');
    }

    public function completeForm(ServiceLog $service)
    {
        $service->load('vehicle');
        return view('services.complete', compact('service'));
    }

    public function completeStore(Request $request, ServiceLog $service)
    {
        $validated = $request->validate([
            'nama_bengkel'      => 'required|string|max:100',
            'biaya'             => 'required|integer|min:0',
            'odometer_terakhir' => 'required|integer|min:' . $service->vehicle->odometer_terakhir,
            'foto_nota'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pathNota = $service->foto_nota;
        if ($request->hasFile('foto_nota')) {
            if ($pathNota) {
                Storage::disk('public')->delete($pathNota);
            }
            $pathNota = $request->file('foto_nota')->store('nota-servis', 'public');
        }

        $service->update([
            'nama_bengkel'     => $validated['nama_bengkel'],
            'biaya'            => $validated['biaya'],
            'foto_nota'        => $pathNota,
            'status_pengajuan' => 'selesai',
        ]);

        // Kembalikan status kendaraan ke aktif & perbarui odometer terbaru
        $service->vehicle->update([
            'status'            => 'aktif',
            'odometer_terakhir' => $validated['odometer_terakhir'],
        ]);

        return redirect()->route('services.index')
            ->with('success', 'Servis selesai! Biaya tercatat dan unit ' . $service->vehicle->plat_nomor . ' kembali Aktif.');
    }

    public function destroy(ServiceLog $service)
    {
        if ($service->foto_nota) {
            Storage::disk('public')->delete($service->foto_nota);
        }
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Riwayat servis berhasil dihapus.');
    }
}