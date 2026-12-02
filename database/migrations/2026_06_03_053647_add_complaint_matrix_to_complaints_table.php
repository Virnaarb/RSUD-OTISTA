<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Matrix Petugas: { "Dokter": ["Sikap 5S", "Pelayanan Kurang"], "Perawat": ["Komunikasi Kurang"] }
            $table->json('petugas_matrix')->nullable()->after('profesi');
            // Matrix Fasilitas: { "Toilet": ["Kotor", "Rusak"], "Ruang Tunggu": ["Tidak Lengkap"] }
            $table->json('fasilitas_matrix')->nullable()->after('petugas_matrix');
            // Permasalahan Sistem & Lainnya: ["BPJS/aplikasi MobileJKN", "Ketersediaan Obat"]
            $table->json('sistem_masalah')->nullable()->after('fasilitas_matrix');
            // Field lainnya (isian bebas di "Yang lain")
            $table->string('sistem_masalah_lainnya')->nullable()->after('sistem_masalah');
            // Laporan Via (bisa lebih dari 1 sumber - checkbox)
            $table->json('laporan_via')->nullable()->after('sistem_masalah_lainnya');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn([
                'petugas_matrix', 'fasilitas_matrix',
                'sistem_masalah', 'sistem_masalah_lainnya', 'laporan_via',
            ]);
        });
    }
};