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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('complaint_number')->unique(); // Nomor keluhan otomatis
            $table->string('reporter_name'); // Nama pelapor
            $table->string('reporter_username')->nullable(); // Username pelapor
            $table->string('reporter_nik')->nullable(); // NIK pelapor
            $table->date('reporter_birth_date')->nullable(); // Tanggal lahir
            $table->string('reporter_phone'); // No HP
            $table->text('reporter_address')->nullable(); // Alamat
            $table->string('patient_name')->nullable(); // Nama pasien (jika berbeda)
            $table->string('patient_medical_record')->nullable(); // No rekam medis
            $table->enum('complaint_type', ['pelayanan', 'fasilitas', 'administrasi', 'lainnya']); // Jenis keluhan
            $table->text('complaint_description'); // Isi keluhan
            $table->string('complaint_location')->nullable(); // Lokasi kejadian
            $table->dateTime('incident_date')->nullable(); // Tanggal kejadian
            $table->json('attachments')->nullable(); // File lampiran
            $table->enum('status', ['pending', 'in_progress', 'resolved', 'rejected'])->default('pending');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->foreignId('assigned_to_department_id')->nullable()->constrained('departments')->onDelete('set null');
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('internal_notes')->nullable(); // Catatan internal
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
