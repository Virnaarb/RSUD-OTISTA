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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama bagian/bidang
            $table->string('code')->unique(); // Kode bagian
            $table->foreignId('parent_id')->nullable()->constrained('departments')->onDelete('cascade'); // Untuk hierarki
            $table->string('level'); // wakil_direktur, bagian, bidang
            $table->string('head_name')->nullable(); // Nama kepala bagian
            $table->string('head_title')->nullable(); // Gelar kepala bagian
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
