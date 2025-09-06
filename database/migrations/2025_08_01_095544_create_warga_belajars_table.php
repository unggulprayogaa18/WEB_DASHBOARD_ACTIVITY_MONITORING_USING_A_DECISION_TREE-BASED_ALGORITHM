<?php

// File: database/migrations/xxxx_xx_xx_xxxxxx_create_warga_belajars_table.php
// Jalankan: php artisan make:migration create_warga_belajars_table

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warga_belajars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->text('alamat')->nullable();
            $table->enum('status_keaktifan', ['aktif', 'tidak aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warga_belajars');
    }
};
