<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Bagian Petugas matrix: ['Dokter' => ['Sikap 5S', 'Pelayanan Kurang'], ...]
            $table->json('petugas_matrix')->nullable()->after('profesi');
            // Bagian Fasilitas matrix: ['Toilet' => ['Kotor', 'Rusak'], ...]
            $table->json('fasilitas_matrix')->nullable()->after('petugas_matrix');
            // Permasalahan Sistem & Lainnya: ['Waktu tunggu...', 'BPJS...']
            $table->json('sistem_lainnya')->nullable()->after('fasilitas_matrix');
            // Sumber laporan juga diubah ke json (bisa multiple)
            $table->json('sumber_laporan')->nullable()->after('sistem_lainnya');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['petugas_matrix', 'fasilitas_matrix', 'sistem_lainnya', 'sumber_laporan']);
        });
    }
};