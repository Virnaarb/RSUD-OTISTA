<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // petugas_matrix & fasilitas_matrix sudah dibuat oleh migration
        // 2026_06_03_051809, jadi tiap kolom dicek dulu agar fresh install tidak gagal.
        Schema::table('complaints', function (Blueprint $table) {
            // Matrix Petugas: { "Dokter": ["Sikap 5S", "Pelayanan Kurang"], "Perawat": ["Komunikasi Kurang"] }
            if (!Schema::hasColumn('complaints', 'petugas_matrix')) {
                $table->json('petugas_matrix')->nullable()->after('profesi');
            }
            // Matrix Fasilitas: { "Toilet": ["Kotor", "Rusak"], "Ruang Tunggu": ["Tidak Lengkap"] }
            if (!Schema::hasColumn('complaints', 'fasilitas_matrix')) {
                $table->json('fasilitas_matrix')->nullable()->after('petugas_matrix');
            }
            // Permasalahan Sistem & Lainnya: ["BPJS/aplikasi MobileJKN", "Ketersediaan Obat"]
            if (!Schema::hasColumn('complaints', 'sistem_masalah')) {
                $table->json('sistem_masalah')->nullable()->after('fasilitas_matrix');
            }
            // Field lainnya (isian bebas di "Yang lain")
            if (!Schema::hasColumn('complaints', 'sistem_masalah_lainnya')) {
                $table->string('sistem_masalah_lainnya')->nullable()->after('sistem_masalah');
            }
            // Laporan Via (bisa lebih dari 1 sumber - checkbox)
            if (!Schema::hasColumn('complaints', 'laporan_via')) {
                $table->json('laporan_via')->nullable()->after('sistem_masalah_lainnya');
            }
        });
    }

    public function down(): void
    {
        // petugas_matrix & fasilitas_matrix dibiarkan: di-drop oleh rollback 2026_06_03_051809.
        Schema::table('complaints', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['sistem_masalah', 'sistem_masalah_lainnya', 'laporan_via'],
                fn ($column) => Schema::hasColumn('complaints', $column)
            ));
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};