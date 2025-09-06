<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\WargaBelajar;
use App\Models\Kehadiran;
use Carbon\Carbon;

class KehadiranController extends Controller
{
    /**
     * Menampilkan daftar kegiatan untuk dipilih.
     */
    public function index()
    {
        // 1. [DIUBAH] Ambil semua kegiatan dan urutkan berdasarkan tanggal mulai (paling awal dulu)
        $kegiatans = Kegiatan::orderBy('jadwal_mulai', 'asc')->get();

        // 2. Proses setiap kegiatan untuk menambahkan status dinamis
        foreach ($kegiatans as $kegiatan) {
            $sekarang = now();

            // Pastikan jadwal_mulai dan jadwal_selesai adalah objek Carbon
            $jadwalMulai = Carbon::parse($kegiatan->jadwal_mulai);
            $jadwalSelesai = Carbon::parse($kegiatan->jadwal_selesai);

            if ($sekarang->isBefore($jadwalMulai)) {
                $kegiatan->status = 'Akan Datang';
            } elseif ($sekarang->isBetween($jadwalMulai, $jadwalSelesai)) {
                $kegiatan->status = 'Sedang Berlangsung';
            } else {
                $kegiatan->status = 'Selesai';
            }
        }

        // 3. Kirim data yang sudah memiliki status ke view
        return view('admin.kehadiran.index', compact('kegiatans'));
    }

    /**
     * Menampilkan form untuk mencatat kehadiran pada kegiatan tertentu.
     */
    public function create(Request $request)
    {
        $request->validate(['kegiatan_id' => 'required|exists:kegiatans,id']);
        
        $kegiatan = Kegiatan::findOrFail($request->kegiatan_id);
        $wargaBelajars = WargaBelajar::with(['kehadiran' => function ($query) use ($kegiatan) {
            $query->where('kegiatan_id', $kegiatan->id)->whereDate('tanggal_kehadiran', Carbon::today());
        }])->orderBy('nama_lengkap')->get();

        return view('admin.kehadiran.create', compact('kegiatan', 'wargaBelajars'));
    }

    /**
     * Menyimpan data kehadiran.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'kehadiran' => 'required|array',
            'kehadiran.*' => 'in:hadir,absen',
            'pengumpulan' => 'required|array',
            'pengumpulan.*' => 'in:mengumpulkan,tidak_mengumpulkan',
        ]);

        $kegiatanId = $request->kegiatan_id;
        $tanggal = Carbon::today();

        foreach ($request->kehadiran as $wargaId => $status) {
            $statusPengumpulan = $request->pengumpulan[$wargaId];

            Kehadiran::updateOrCreate(
                [
                    'kegiatan_id' => $kegiatanId,
                    'warga_belajar_id' => $wargaId,
                    'tanggal_kehadiran' => $tanggal,
                ],
                [
                    'status' => $status,
                    'status_pengumpulan' => $statusPengumpulan,
                ]
            );
        }

        return redirect()->route('admin.kehadiran.index')->with('success', 'Data kehadiran dan pengumpulan berhasil disimpan.');
    }
}