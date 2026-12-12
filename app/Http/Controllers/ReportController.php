<?php

namespace App\Http\Controllers;

use App\Models\ServiceLog;
use App\Models\Vehicle;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::orderBy('plat_nomor')->get();
        $logs = $this->getFilteredLogs($request);
        $totalBiaya = $logs->sum('biaya');

        return view('reports.index', compact('vehicles', 'logs', 'totalBiaya'));
    }

    public function exportPdf(Request $request)
    {
        $logs = $this->getFilteredLogs($request);
        $totalBiaya = $logs->sum('biaya');
        $vehicle = $request->vehicle_id ? Vehicle::find($request->vehicle_id) : null;

        $pdf = Pdf::loadView('reports.pdf', [
            'logs'       => $logs,
            'totalBiaya' => $totalBiaya,
            'startDate'  => $request->start_date,
            'endDate'    => $request->end_date,
            'vehicle'    => $vehicle,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Biaya-Servis-Armada-' . date('Ymd') . '.pdf');
    }

    private function getFilteredLogs(Request $request)
    {
        $query = ServiceLog::with(['vehicle', 'reporter'])
            ->where('status_pengajuan', 'selesai')
            ->orderBy('tanggal_servis', 'desc');

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_servis', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_servis', '<=', $request->end_date);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        return $query->get();
    }
}