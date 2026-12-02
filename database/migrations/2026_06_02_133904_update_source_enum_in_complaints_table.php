<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL: ubah enum source menjadi string agar lebih fleksibel
        DB::statement("ALTER TABLE complaints MODIFY COLUMN source VARCHAR(50) NOT NULL DEFAULT 'google_review'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE complaints MODIFY COLUMN source ENUM('google_review','instagram_dm','call_center') NOT NULL DEFAULT 'google_review'");
    }
};