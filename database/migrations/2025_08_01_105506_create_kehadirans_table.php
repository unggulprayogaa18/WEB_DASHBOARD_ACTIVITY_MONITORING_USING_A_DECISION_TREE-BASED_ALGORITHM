<?php
// MIGRATION
// Jalankan perintah: php artisan make:migration create_kehadirans_table
// File: database/migrations/xxxx_xx_xx_xxxxxx_create_kehadirans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehadirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->onDelete('cascade');
            $table->foreignId('warga_belajar_id')->constrained('warga_belajars')->onDelete('cascade');
            $table->date('tanggal_kehadiran');
            $table->enum('status', ['hadir', 'absen']);
            $table->timestamps();

            // Menambahkan unique constraint untuk mencegah duplikasi data
            $table->unique(['kegiatan_id', 'warga_belajar_id', 'tanggal_kehadiran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadirans');
    }
};