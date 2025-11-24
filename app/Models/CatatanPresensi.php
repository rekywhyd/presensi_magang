<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanPresensi extends Model
{
    use HasFactory;

    protected $table = 'catatan_presensi';

    protected $fillable = [
        'peserta_magang_id',
        'tanggal_presensi',
        'waktu_presensi_masuk',
        'waktu_presensi_pulang',
        'status',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(PesertaMagang::class, 'peserta_magang_id', 'id');
    }
}