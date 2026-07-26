<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResepObat extends Model
{
    use HasFactory;
    protected $fillable = [
        'aturan_pakai',
        'jumlah',
        'catatan',
        'obat_id',
        'rekam_medik_id',
    ];

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, "obat_id", "id");
    }

    public function rekam_medik(): BelongsTo
    {
        return $this->belongsTo(RekamMedik::class, "rekam_medik_id", "id");
    }
}
