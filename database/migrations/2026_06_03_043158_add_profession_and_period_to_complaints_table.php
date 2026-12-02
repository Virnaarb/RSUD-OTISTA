<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Profesi (checkbox, disimpan sebagai JSON array)
            $table->json('profesi')->nullable()->after('complaint_type');
            // Tahun periode (untuk filter tutup buku)
            $table->smallInteger('period_year')->default(date('Y'))->after('profesi')->index();
            // Dokumentasi tindak lanjut
        });

        Schema::table('complaint_responses', function (Blueprint $table) {
            $table->json('documentation_files')->nullable()->after('followup_result');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['profesi', 'period_year']);
        });
        Schema::table('complaint_responses', function (Blueprint $table) {
            $table->dropColumn('documentation_files');
        });
    }
};