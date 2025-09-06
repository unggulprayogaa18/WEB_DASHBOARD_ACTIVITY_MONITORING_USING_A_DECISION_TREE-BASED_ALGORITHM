<?php
// MIGRATIONS
// File: database/migrations/xxxx_xx_xx_xxxxxx_create_users_table.php
// (Ini adalah modifikasi dari file migrasi users bawaan Laravel)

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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique(); // Menggunakan username sesuai diagram
            $table->string('password');
            $table->enum('role', ['admin', 'warga_belajar']); // Kolom peran
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};