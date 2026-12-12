<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceSchedule extends Model
{
    protected $fillable = [
        'vehicle_id',
        'jenis_agenda',
        'tanggal_jatuh_tempo',
        'target_km',
        'status_reminder',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}