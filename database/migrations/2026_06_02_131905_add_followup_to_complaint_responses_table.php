<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaint_responses', function (Blueprint $table) {
            // Tindak lanjut
            $table->text('followup_action')->nullable()->after('response_text'); // Tindak lanjut yang dilakukan
            $table->text('followup_result')->nullable()->after('followup_action'); // Hasil perbaikan
            $table->string('followup_by')->nullable()->after('followup_result');   // Yang menindaklanjuti
            $table->date('followup_date')->nullable()->after('followup_by');       // Tanggal tindak lanjut
            $table->enum('followup_status', ['belum', 'proses', 'selesai'])->default('belum')->after('followup_date');
        });
    }

    public function down(): void
    {
        Schema::table('complaint_responses', function (Blueprint $table) {
            $table->dropColumn(['followup_action', 'followup_result', 'followup_by', 'followup_date', 'followup_status']);
        });
    }
};