<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lampu darurat tidak lagi memakai QR. Versi awal migrasi create_emergency_lights_table
 * sempat membuat kolom qr_token (wajib isi); database yang sudah menjalankan versi itu
 * dibersihkan di sini. Database baru tidak punya kolom ini, jadi migrasi ini tidak berbuat apa-apa.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('emergency_lights', 'qr_token')) {
            return;
        }

        Schema::table('emergency_lights', function (Blueprint $table) {
            $table->dropUnique(['qr_token']);
            $table->dropColumn('qr_token');
        });
    }

    public function down(): void
    {
        // Sengaja kosong: kolom qr_token tidak dipakai lagi.
    }
};
