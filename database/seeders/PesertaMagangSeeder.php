<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PesertaMagang;

class PesertaMagangSeeder extends Seeder
{
    public function run(): void
    {
        PesertaMagang::create([
            'nama_lengkap' => 'Reki Wahyudi', // Ganti dengan nama Anda
            // Pastikan MAC Address ini sesuai dengan MAC Perangkat Anda (44:af:28:59:0e:d9)
            'mac_address_perangkat' => '44:af:28:59:0e:d9', 
            'tanggal_mulai_magang' => '2025-11-01',
            'tanggal_selesai_magang' => '2025-11-30',
        ]);
        // Anda bisa menambahkan data peserta lain di sini
    }
}