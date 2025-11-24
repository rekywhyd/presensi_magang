<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PesertaMagang extends Model
{
    use HasFactory;

    protected $table = 'peserta_magang';

    protected $fillable = [
        'nama_lengkap',
        'mac_address_perangkat',
        'tanggal_mulai_magang',
        'tanggal_selesai_magang',
    ];

    public function catatanPresensi(): HasMany
    {
        // Pastikan foreign key sesuai dengan tabel catatan_presensi (peserta_magang_id)
        return $this->hasMany(CatatanPresensi::class, 'peserta_magang_id', 'id');
    }
}