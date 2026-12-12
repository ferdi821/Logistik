<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    protected $fillable = [
        'nama_bengkel',
        'spesialis',
        'no_telepon',
        'alamat',
    ];
}