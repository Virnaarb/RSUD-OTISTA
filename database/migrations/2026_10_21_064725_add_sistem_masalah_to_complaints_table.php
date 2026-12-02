<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            if (!Schema::hasColumn('complaints', 'sistem_masalah')) {
                $table->json('sistem_masalah')->nullable()->after('fasilitas_matrix');
            }
            if (!Schema::hasColumn('complaints', 'sistem_masalah_lainnya')) {
                $table->string('sistem_masalah_lainnya')->nullable()->after('sistem_masalah');
            }
            if (!Schema::hasColumn('complaints', 'laporan_via')) {
                $table->json('laporan_via')->nullable()->after('sistem_masalah_lainnya');
            }
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('complaints', 'sistem_masalah')) {
                $columns[] = 'sistem_masalah';
            }
            if (Schema::hasColumn('complaints', 'sistem_masalah_lainnya')) {
                $columns[] = 'sistem_masalah_lainnya';
            }
            if (Schema::hasColumn('complaints', 'laporan_via')) {
                $columns[] = 'laporan_via';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
