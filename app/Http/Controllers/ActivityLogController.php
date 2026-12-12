<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')
            ->latest()
            ->limit(150)
            ->get();

        return view('activities.index', compact('logs'));
    }

    public function clear()
    {
        ActivityLog::truncate();

        return redirect()->route('activities.index')
            ->with('success', 'Seluruh riwayat log aktivitas berhasil dibersihkan.');
    }
}