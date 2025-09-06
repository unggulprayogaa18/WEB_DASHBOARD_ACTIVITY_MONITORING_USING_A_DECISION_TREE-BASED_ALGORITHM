<?php
// File: app/Http/Controllers/Admin/KlasifikasiController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WargaBelajar;
use App\Models\Kegiatan;
use App\Models\Kehadiran;
use Illuminate\Support\Facades\DB;

class KlasifikasiController extends Controller
{
    /**
     * Menampilkan halaman klasifikasi dengan data yang sudah dihitung dan dipaginasi.
     */
    public function index()
    {
        // Ambil total kegiatan sekali saja untuk efisiensi
        $totalKegiatan = Kegiatan::count();

        // Ambil data warga belajar dengan paginasi dan hitung jumlah hadir secara efisien
        $hasilKlasifikasi = WargaBelajar::with('user')
            ->withCount(['kehadiran as jumlah_hadir' => function ($query) {
                $query->where('status', 'hadir');
            }])
            ->paginate(15); // Menampilkan 15 data per halaman

        // [DIUBAH] Lakukan kalkulasi tambahan dengan perulangan pada hasil paginasi.
        // Cara ini kompatibel dengan semua versi Laravel dan mengatasi error.
        foreach ($hasilKlasifikasi as $warga) {
            $persentaseKehadiran = ($totalKegiatan > 0) ? ($warga->jumlah_hadir / $totalKegiatan) * 100 : 0;

            // Logika Decision Tree Sederhana untuk klasifikasi
            $statusKlasifikasi = 'Tidak Aktif';
            if ($persentaseKehadiran >= 75) {
                $statusKlasifikasi = 'Sangat Aktif';
            } elseif ($persentaseKehadiran >= 50) {
                $statusKlasifikasi = 'Aktif';
            } elseif ($persentaseKehadiran > 0) {
                $statusKlasifikasi = 'Kurang Aktif';
            }

            // Tambahkan atribut baru ke objek warga belajar untuk digunakan di view
            $warga->total_kegiatan = $totalKegiatan;
            $warga->persentase = round($persentaseKehadiran);
            $warga->status_klasifikasi = $statusKlasifikasi;
        }

        return view('admin.klasifikasi.index', compact('hasilKlasifikasi'));
    }

    /**
     * Memproses dan menyimpan hasil klasifikasi ke database.
     */
    public function store(Request $request)
    {
        $wargaBelajar = WargaBelajar::all();
        $totalKegiatan = Kegiatan::count();

        if ($totalKegiatan == 0) {
            return redirect()->route('admin.klasifikasi.index')->with('error', 'Tidak ada kegiatan untuk diproses.');
        }

        DB::transaction(function () use ($wargaBelajar, $totalKegiatan) {
            foreach ($wargaBelajar as $warga) {
                $jumlahHadir = Kehadiran::where('warga_belajar_id', $warga->id)
                                        ->where('status', 'hadir')
                                        ->count();
                
                $persentaseKehadiran = ($jumlahHadir / $totalKegiatan) * 100;

                // Tentukan status 'aktif' atau 'tidak aktif' berdasarkan persentase
                $statusTerbaru = ($persentaseKehadiran >= 50) ? 'aktif' : 'tidak aktif';
                
                // Update status di tabel warga_belajars
                $warga->status_keaktifan = $statusTerbaru;
                $warga->save();
            }
        });

        return redirect()->route('admin.klasifikasi.index')->with('success', 'Hasil klasifikasi keaktifan warga belajar berhasil disimpan.');
    }
}
