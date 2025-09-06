<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasifikasi Keaktifan - PKBM Bangkit Mandiri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- [BARU] Tambahkan library SheetJS untuk export Excel -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .nav-link.active {
            background-color: #0d9488; /* teal-600 */
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                 <div class="flex-shrink-0">
                        <img src="{{ asset('img/logo.png') }}" alt="PKBM Logo" class="h-10 w-auto">
                    </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <a href="{{ route('admin.wargabelajar.index') }}" class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Warga Belajar</a>
                        <a href="{{ route('admin.kegiatan.index') }}" class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Kegiatan</a>
                        <a href="{{ route('admin.kehadiran.index') }}" class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Kehadiran</a>
                        <a href="{{ route('admin.klasifikasi.index') }}" class="nav-link active px-3 py-2 rounded-md text-sm font-medium">Klasifikasi</a>
                    </div>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                    <span class="text-gray-600 mr-4 text-sm">Hi, {{ Auth::user()->admin->nama_lengkap ?? Auth::user()->username }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-red-600">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Konten Utama -->
<main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Laporan Klasifikasi Keaktifan</h1>
            <p class="text-gray-500 mt-1">Analisis partisipasi warga belajar berdasarkan data kehadiran.</p>
        </div>
        <!-- Grup Tombol Aksi -->
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.klasifikasi.store') }}" method="POST" onsubmit="return confirm('Anda yakin ingin memproses dan menyimpan hasil klasifikasi ini? Tindakan ini akan memperbarui status semua warga belajar.');">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-teal-600 text-white font-medium text-sm rounded-lg shadow-md hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Proses & Simpan Hasil
                </button>
            </form>
            <button type="button" id="export-excel-btn" class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium text-sm rounded-lg shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor"><path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm2-1a1 1 0 00-1 1v2h14V5a1 1 0 00-1-1H4zM3 9v9a1 1 0 001 1h12a1 1 0 001-1V9H3z" /></svg>
                Export ke Excel
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md" role="alert"><p>{{ session('success') }}</p></div>
    @endif
    @if (session('error'))
        <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md" role="alert"><p>{{ session('error') }}</p></div>
    @endif

    <div class="bg-white rounded-xl shadow-lg overflow-x-auto">
        <table class="min-w-full bg-white" id="tabel-klasifikasi">
            <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <tr>
                    <th class="py-3 px-6 text-left">Nama Warga Belajar</th>
                    <th class="py-3 px-6 text-center">Status Saat Ini</th>
                    <th class="py-3 px-6 text-center">Jumlah Hadir</th>
                    <th class="py-3 px-6 text-center">Total Kegiatan</th>
                    <th class="py-3 px-6 text-center">Persentase</th>
                    <th class="py-3 px-6 text-left">Hasil Klasifikasi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm font-light">
                @forelse ($hasilKlasifikasi as $hasil)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left whitespace-nowrap">{{ $hasil->nama_lengkap }}</td>
                        <td class="py-3 px-6 text-center">
                            @if($hasil->status_keaktifan == 'aktif')
                                <span class="bg-green-200 text-green-800 py-1 px-3 rounded-full text-xs">Aktif</span>
                            @else
                                <span class="bg-red-200 text-red-800 py-1 px-3 rounded-full text-xs">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center">{{ $hasil->jumlah_hadir }}</td>
                        <td class="py-3 px-6 text-center">{{ $hasil->total_kegiatan }}</td>
                        <td class="py-3 px-6 text-center font-semibold">{{ $hasil->persentase }}%</td>
                        <td class="py-3 px-6 text-left font-medium">
                            @if($hasil->status_klasifikasi == 'Sangat Aktif') <span class="text-green-600">{{ $hasil->status_klasifikasi }}</span>
                            @elseif($hasil->status_klasifikasi == 'Aktif') <span class="text-blue-600">{{ $hasil->status_klasifikasi }}</span>
                            @elseif($hasil->status_klasifikasi == 'Kurang Aktif') <span class="text-yellow-600">{{ $hasil->status_klasifikasi }}</span>
                            @else <span class="text-red-600">{{ $hasil->status_klasifikasi }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 px-6 text-center text-gray-500">Data warga belajar atau kegiatan belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Link untuk navigasi pagination -->
    <div class="mt-6">
        {{ $hasilKlasifikasi->links() }}
    </div>
</main>

<!-- Script untuk Export ke Excel -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const exportBtn = document.getElementById('export-excel-btn');
    exportBtn.addEventListener('click', function () {
        const table = document.getElementById('tabel-klasifikasi');
        const wb = XLSX.utils.table_to_book(table, {sheet: "Laporan Klasifikasi"});
        const ws = wb.Sheets["Laporan Klasifikasi"];

        ws['!cols'] = [
            { wch: 30 }, // Nama Warga Belajar
            { wch: 15 }, // Status Saat Ini
            { wch: 15 }, // Jumlah Hadir
            { wch: 15 }, // Total Kegiatan
            { wch: 12 }, // Persentase
            { wch: 15 }  // Hasil Klasifikasi
        ];

        const today = new Date();
        const dateStr = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
        const fileName = `Laporan_Klasifikasi_Keaktifan_${dateStr}.xlsx`;

        XLSX.writeFile(wb, fileName);
    });
});
</script>

</body>
</html>
