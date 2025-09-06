<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WargaBelajar;
use App\Models\Kegiatan;

class WargaDashboardController extends Controller
{
    /**
     * Menampilkan dashboard untuk warga belajar yang sedang login.
     */
    public function index()
    {
        // 1. Dapatkan user yang sedang login
        $user = Auth::user();

        // 2. Cari data WargaBelajar dan muat relasi yang diperlukan
        $wargaBelajar = WargaBelajar::where('user_id', $user->id)
                                        ->with(['kehadiran.kegiatan'])
                                        ->first();

        if (!$wargaBelajar) {
            Auth::logout();
            return redirect('/login')->withErrors(['username' => 'Data profil Anda tidak ditemukan. Silakan hubungi admin.']);
        }

        // 3. Menghitung statistik perkembangan untuk chart dan kartu info
        $totalKegiatan = Kegiatan::count();
        
        // Statistik Kehadiran
        $jumlahHadir = $wargaBelajar->kehadiran->where('status', 'hadir')->count();
        $persentaseKehadiran = ($totalKegiatan > 0) ? round(($jumlahHadir / $totalKegiatan) * 100) : 0;

        // [BARU] Statistik Pengumpulan
        $jumlahMengumpulkan = $wargaBelajar->kehadiran->where('status_pengumpulan', 'mengumpulkan')->count();
        $persentasePengumpulan = ($totalKegiatan > 0) ? round(($jumlahMengumpulkan / $totalKegiatan) * 100) : 0;

        // 4. Kirim semua data yang diperlukan ke view
        return view('admin.warga.dashboard', compact(
            'wargaBelajar', 
            'totalKegiatan', 
            'jumlahHadir', 
            'persentaseKehadiran',
            'jumlahMengumpulkan',       // <-- [BARU] Kirim data pengumpulan
            'persentasePengumpulan'     // <-- [BARU] Kirim data pengumpulan
        ));
    }
}