<!-- 
File: resources/views/admin/dashboard.blade.php
Desain ulang total: menggunakan Navbar atas dan dua chart (Doughnut & Line). [BUG FIX]
-->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PKBM Bangkit Mandiri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .nav-link.active {
            background-color: #14b8a6;
            /* teal-500 */
            color: white;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo & Menu Kiri -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img src="{{ asset('img/logo.png') }}" alt="PKBM Logo" class="h-10 w-auto">
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            <a href="{{ route('admin.dashboard') }}"
                                class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium active">Dashboard</a>
                            <a href="{{ route('admin.wargabelajar.index') }}"
                                class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Warga
                                Belajar</a>
                            <a href="{{ route('admin.kegiatan.index') }}"
                                class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Kegiatan</a>
                            <a href="{{ route('admin.kehadiran.index') }}"
                                class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Kehadiran</a>
                            <a href="{{ route('admin.klasifikasi.index') }}"
                                class="nav-link text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium active">Klasifikasi</a>
                        </div>
                    </div>
                </div>
                <!-- Menu Kanan (User & Logout) -->
                <div class="hidden md:block">
                    <div class="ml-4 flex items-center md:ml-6">
                        <span class="text-gray-600 mr-4 text-sm">Hi,
                            {{ Auth::user()->admin->nama_lengkap ?? Auth::user()->username }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-red-500 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-red-600">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md" role="alert">
                <p class="font-bold">Sukses</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-teal-500">
                <div class="flex items-center">
                    <div class="p-3 bg-teal-100 rounded-full"><svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Warga</p>
                        <p class="text-2xl font-semibold text-gray-800">{{ $totalWarga ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-orange-500">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 rounded-full"><svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Kegiatan</p>
                        <p class="text-2xl font-semibold text-gray-800">{{ $totalKegiatan ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full"><svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Warga Aktif</p>
                        <p class="text-2xl font-semibold text-gray-800">{{ $wargaAktif ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500">
                <div class="flex items-center">
                    <div class="p-3 bg-red-100 rounded-full"><svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                        </svg></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Warga Tdk Aktif</p>
                        <p class="text-2xl font-semibold text-gray-800">{{ $wargaTidakAktif ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid untuk Chart -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 mb-8">
            <div class="lg:col-span-3 bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Grafik Partisipasi Mingguan</h3>
                <!-- [FIX] Wrapper div dengan posisi relative dan tinggi spesifik -->
                <div class="relative h-80">
                    <canvas id="partisipasiChart"></canvas>
                </div>
            </div>
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Komposisi Keaktifan Warga</h3>
                <!-- [FIX] Wrapper div dengan posisi relative dan tinggi spesifik -->
                <div class="relative h-80">
                    <canvas id="statusKeaktifanChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabel Kegiatan Terbaru -->
        <div class="bg-white rounded-xl shadow-lg overflow-x-auto">
            <h3 class="text-lg font-semibold text-gray-800 p-6">Kegiatan Terbaru</h3>
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs leading-normal">
                    <tr>
                        <th class="py-3 px-6 text-left">Nama Kegiatan</th>
                        <th class="py-3 px-6 text-left">Jadwal Mulai</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @forelse ($kegiatans as $kegiatan)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 text-left whitespace-nowrap">{{ $kegiatan->nama_kegiatan }}</td>
                            <td class="py-3 px-6 text-left">{{ $kegiatan->jadwal_mulai->format('d M Y, H:i') }}</td>
                            <td class="py-3 px-6 text-center"><a href="{{ route('admin.kegiatan.edit', $kegiatan->id) }}"
                                    class="bg-blue-500 text-white py-1 px-3 rounded-full text-xs hover:bg-blue-600">Lihat
                                    Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 px-6 text-center text-gray-500">Belum ada data kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Data dari Controller
            const partisipasiLabels = {!! $partisipasiLabels !!};
            const partisipasiData = {!! $partisipasiData !!};
            const wargaAktif = {{ $wargaAktif ?? 0 }};
            const wargaTidakAktif = {{ $wargaTidakAktif ?? 0 }};

            // Line Chart - Partisipasi Mingguan
            const partisipasiCtx = document.getElementById('partisipasiChart').getContext('2d');
            const gradient = partisipasiCtx.createLinearGradient(0, 0, 0, 300); // Adjusted gradient height
            gradient.addColorStop(0, 'rgba(20, 184, 166, 0.4)');
            gradient.addColorStop(1, 'rgba(20, 184, 166, 0)');

            new Chart(partisipasiCtx, {
                type: 'line',
                data: {
                    labels: partisipasiLabels,
                    datasets: [{
                        label: 'Jumlah Partisipan',
                        data: partisipasiData,
                        borderColor: '#0d9488', // teal-700
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#0d9488',
                        pointBorderColor: '#fff',
                        pointHoverRadius: 6,
                        pointRadius: 4,
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
            });

            // Doughnut Chart - Status Keaktifan
            const statusCtx = document.getElementById('statusKeaktifanChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Tidak Aktif'],
                    datasets: [{
                        data: [wargaAktif, wargaTidakAktif],
                        backgroundColor: ['#10b981', '#f87171'], // green-500, red-400
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, cutout: '70%' }
            });
        });
    </script>

</body>

</html>