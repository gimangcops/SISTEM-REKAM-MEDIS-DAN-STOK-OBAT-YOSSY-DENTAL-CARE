<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    use HasFactory;
    protected $fillable = [
        'tgl_periksa',
        'gigi',
        'keluhan',
        'diagnosa',
        'perawatan',
        'paraf_dokter',
        'catatan'
    ];

    protected $casts = [
        'paraf_dokter' => 'boolean'
    ];
}
