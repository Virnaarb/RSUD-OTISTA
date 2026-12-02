<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->enum('source', ['google_review', 'instagram_dm', 'call_center'])->after('complaint_number');
            $table->text('source_details')->nullable()->after('source'); // Link review, username IG, dll
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['source', 'source_details']);
        });
    }
};