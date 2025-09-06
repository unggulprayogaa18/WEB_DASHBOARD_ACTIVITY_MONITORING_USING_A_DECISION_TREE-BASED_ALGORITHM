<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_status_pengumpulan_to_kehadirans_table.php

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
        Schema::table('kehadirans', function (Blueprint $table) {
            // Tambahkan kolom baru setelah kolom 'status'
            // Nilainya bisa 'mengumpulkan' atau 'tidak_mengumpulkan' dan boleh kosong (nullable)
            $table->string('status_pengumpulan')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kehadirans', function (Blueprint $table) {
            $table->dropColumn('status_pengumpulan');
        });
    }
};