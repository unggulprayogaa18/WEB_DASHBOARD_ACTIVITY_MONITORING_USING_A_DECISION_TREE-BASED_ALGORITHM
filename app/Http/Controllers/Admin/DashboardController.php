<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WargaBelajar;
use App\Models\Kegiatan;
use App\Models\Kehadiran;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin beserta data yang diperlukan.
     *
     * @return \Illuminate\View\View
     */
  public function index()
    {
        // Data untuk kartu statistik
        $totalWarga = WargaBelajar::count();
        $totalKegiatan = Kegiatan::count();
        
        // Data untuk tabel kegiatan terbaru
        $kegiatanTerbaru = Kegiatan::orderBy('jadwal_mulai', 'desc')->take(5)->get();

        // Data untuk Doughnut Chart (Status Keaktifan)
        $wargaAktif = WargaBelajar::where('status_keaktifan', 'aktif')->count();
        $wargaTidakAktif = WargaBelajar::where('status_keaktifan', 'tidak aktif')->count();

        // [DIPERBARUI] Menyiapkan data REAL untuk Line Chart (Partisipasi Mingguan)
        $partisipasiLabels = [];
        $partisipasiData = [];
        $endDate = Carbon::today();
        $startDate = Carbon::today()->subDays(6);

        // 1. Mengambil data jumlah kehadiran per tanggal dalam 7 hari terakhir dalam satu query
        $kehadiranMingguan = Kehadiran::where('status', 'hadir')
            ->whereBetween('tanggal_kehadiran', [$startDate, $endDate])
            ->groupBy('tanggal_kehadiran')
            ->orderBy('tanggal_kehadiran', 'ASC')
            ->get([
                DB::raw('DATE(tanggal_kehadiran) as tanggal'),
                DB::raw('COUNT(*) as jumlah')
            ])
            ->keyBy('tanggal'); // Membuat collection dengan key berupa tanggal (e.g., '2025-08-01')

        // 2. Iterasi selama 7 hari untuk memastikan semua hari ada di chart, termasuk yang partisipasinya 0
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $formattedDate = $date->format('Y-m-d');
            
            // Menambahkan label hari (e.g., 'Jumat')
            $partisipasiLabels[] = $date->isoFormat('dddd');
            
            // Cek apakah ada data kehadiran untuk tanggal ini di hasil query
            if (isset($kehadiranMingguan[$formattedDate])) {
                // Jika ada, gunakan jumlahnya
                $partisipasiData[] = $kehadiranMingguan[$formattedDate]->jumlah;
            } else {
                // Jika tidak ada, berarti partisipasinya 0
                $partisipasiData[] = 0;
            }
        }

        // Mengirim semua data ke view
        return view('admin.dashboard', [
            'totalWarga' => $totalWarga,
            'totalKegiatan' => $totalKegiatan,
            'kegiatans' => $kegiatanTerbaru,
            'wargaAktif' => $wargaAktif,
            'wargaTidakAktif' => $wargaTidakAktif,
            'partisipasiLabels' => json_encode($partisipasiLabels),
            'partisipasiData' => json_encode($partisipasiData),
        ]);
    }
}
