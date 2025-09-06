<?php
// File: database/seeders/DatabaseSeeder.php
// Diperbarui untuk membuat 25 data warga belajar dan 50 data kegiatan secara otomatis.

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use App\Models\WargaBelajar;
use App\Models\Kegiatan; // <-- [BARU] Import model Kegiatan
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat Akun Admin
        $adminUser = User::create([
            'username' => 'admin',
            'password' => 'password',
            'role' => 'admin',
        ]);

        Admin::create([
            'user_id' => $adminUser->id,
            'nama_lengkap' => 'Administrator Utama',
            'kontak' => '081234567890',
        ]);

        // Inisialisasi Faker untuk data Indonesia
        $faker = Faker::create('id_ID');

        // 2. Membuat 25 Akun Warga Belajar secara otomatis
        for ($i = 1; $i <= 25; $i++) {
            $namaLengkap = $faker->name;
            $username = strtolower(str_replace(' ', '.', $namaLengkap)) . $i;

            $wargaUser = User::create([
                'username' => $username,
                'password' => 'password',
                'role' => 'warga_belajar',
            ]);

            WargaBelajar::create([
                'user_id' => $wargaUser->id,
                'nama_lengkap' => $namaLengkap,
                'alamat' => $faker->address,
                'status_keaktifan' => $faker->randomElement(['aktif', 'tidak aktif']),
            ]);
        }
        
        // 3. [BARU] Membuat 50 Data Kegiatan secara otomatis
        $namaKegiatan = [
            'Pelatihan Komputer Dasar', 'Kelas Bahasa Inggris Pemula', 'Kursus Menjahit Tingkat Lanjut',
            'Workshop Kewirausahaan Digital', 'Pelatihan Desain Grafis', 'Kelas Memasak Kuliner Nusantara',
            'Bimbingan Belajar Paket C', 'Kursus Otomotif Roda Dua', 'Pelatihan Pertanian Hidroponik',
            'Kelas Public Speaking', 'Seminar Motivasi Belajar', 'Workshop Fotografi Dasar'
        ];

        for ($i = 0; $i < 50; $i++) {
            $jadwalMulai = $faker->dateTimeBetween('-3 months', '+3 months');
            $jadwalSelesai = (clone $jadwalMulai)->modify('+' . $faker->numberBetween(2, 4) . ' hours');

            Kegiatan::create([
                'nama_kegiatan' => $faker->randomElement($namaKegiatan) . ' Angkatan ' . $faker->numberBetween(1, 5),
                'deskripsi' => $faker->sentence(15),
                'jadwal_mulai' => $jadwalMulai,
                'jadwal_selesai' => $jadwalSelesai,
            ]);
        }
    }
}
