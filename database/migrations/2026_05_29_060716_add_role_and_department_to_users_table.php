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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->nullable()->after('name');
            $table->string('nik')->unique()->nullable()->after('username');
            $table->string('phone')->nullable()->after('email');
            $table->foreignId('role_id')->nullable()->constrained('roles')->onDelete('set null')->after('phone');
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null')->after('role_id');
            $table->string('position')->nullable()->after('department_id'); // Jabatan
            $table->boolean('is_active')->default(true)->after('position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['department_id']);
            $table->dropColumn(['username', 'nik', 'phone', 'role_id', 'department_id', 'position', 'is_active']);
        });
    }
};
