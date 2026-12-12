<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleInspection extends Model
{
    protected $fillable = [
        'vehicle_id',
        'inspector_id',
        'tanggal_inspeksi',
        'rem',
        'ban',
        'lampu',
        'oli_mesin',
        'air_radiator',
        'surat_kendaraan',
        'status_kelaikan',
        'catatan',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}