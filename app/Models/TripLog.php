<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripLog extends Model
{
    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'tujuan',
        'keperluan',
        'tanggal_berangkat',
        'tanggal_kembali',
        'km_awal',
        'km_akhir',
        'status_perjalanan',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}