<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaianuser extends Model
{
    use HasFactory;

    protected $fillable = [
        'cepat_tanggap_respon_int',
        'cepat_tanggap_respon_ext',
        'kualitas_komunikasi_int',
        'kualitas_komunikasi_ext',
        'pemilihan_narasi',
        'ketepatan_penulisan',
        'total_pemeriksaan',
        'prestasi',
        'pelanggaran',
        'gaji',
        'catatan',
        'user_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id", "id");
    }
}
