<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peserta_magang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 150);
            
            // Kolom untuk MAC Address perangkat, harus unik untuk identifikasi
            $table->string('mac_address_perangkat', 17)->unique(); 
            
            $table->date('tanggal_mulai_magang');
            $table->date('tanggal_selesai_magang');
            
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_magang');
    }
};