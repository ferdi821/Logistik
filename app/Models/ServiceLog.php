<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceLog extends Model
{
    protected $fillable = [
        'vehicle_id',
        'reported_by',
        'tanggal_servis',
        'jenis_servis',
        'keluhan_atau_detail',
        'nama_bengkel',
        'biaya',
        'foto_nota',
        'status_pengajuan',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}