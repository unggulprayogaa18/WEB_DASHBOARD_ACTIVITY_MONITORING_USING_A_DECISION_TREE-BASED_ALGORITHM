<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ $wargaBelajar->nama_lengkap ?? '' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
                <div class="flex-shrink-0">
                        <img src="{{ asset('img/logo.png') }}" alt="PKBM Logo" class="h-10 w-auto">
                    </div>
            <div class="flex items-center">
                <span class="text-gray-600 mr-4 text-sm">Hi, {{ $wargaBelajar->nama_lengkap ?? '' }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-red-600">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Perkembangan Belajar Anda</h1>
        <p class="text-gray-600 mt-1">Selamat datang kembali, {{ $wargaBelajar->nama_lengkap ?? '' }}!</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-lg transition hover:shadow-xl hover:-translate-y-1">
            <h3 class="font-semibold text-gray-800 mb-2">Status Klasifikasi</h3>
            @if($wargaBelajar->status_keaktifan == 'aktif')
                <p class="text-3xl font-bold text-green-500">AKTIF</p>
                <p class="text-gray-500 text-sm mt-1">Partisipasi Anda sangat baik.</p>
            @else
                <p class="text-3xl font-bold text-red-500">TIDAK AKTIF</p>
                <p class="text-gray-500 text-sm mt-1">Ayo tingkatkan kehadiranmu.</p>
            @endif
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg transition hover:shadow-xl hover:-translate-y-1">
            <h3 class="font-semibold text-gray-800 mb-2">Total Kehadiran</h3>
            <p class="text-3xl font-bold text-teal-600">{{ $jumlahHadir ?? 0 }} <span class="text-lg font-medium text-gray-500">/ {{ $totalKegiatan ?? 0 }} Kegiatan</span></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg transition hover:shadow-xl hover:-translate-y-1">
            <h3 class="font-semibold text-gray-800 mb-2">Total Pengumpulan</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $jumlahMengumpulkan ?? 0 }} <span class="text-lg font-medium text-gray-500">/ {{ $totalKegiatan ?? 0 }} Kegiatan</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Persentase Kehadiran</h3>
            <div class="relative h-64 md:h-80">
                <canvas id="persentaseKehadiranChart"></canvas>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Persentase Pengumpulan</h3>
            <div class="relative h-64 md:h-80">
                <canvas id="persentasePengumpulanChart"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-x-auto">
        <h3 class="text-lg font-semibold text-gray-800 p-6">Riwayat Perkembangan Anda</h3>
        <table class="min-w-full bg-white">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs leading-normal">
                <tr>
                    <th class="py-3 px-6 text-left">Tanggal</th>
                    <th class="py-3 px-6 text-left">Nama Kegiatan</th>
                    <th class="py-3 px-6 text-center">Kehadiran</th>
                    <th class="py-3 px-6 text-center">Pengumpulan</th> </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse ($wargaBelajar->kehadiran->sortByDesc('tanggal_kehadiran') as $data)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-4 px-6 text-left">{{ \Carbon\Carbon::parse($data->tanggal_kehadiran)->isoFormat('dddd, D MMMM YYYY') }}</td>
                        <td class="py-4 px-6 text-left">{{ $data->kegiatan->nama_kegiatan ?? 'N/A' }}</td>
                        <td class="py-4 px-6 text-center">
                            @if($data->status == 'hadir')
                                <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-semibold">Hadir</span>
                            @else
                                <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs font-semibold">Absen</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($data->status_pengumpulan == 'mengumpulkan')
                                <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-xs font-semibold">Mengumpulkan</span>
                            @elseif($data->status_pengumpulan == 'tidak_mengumpulkan')
                                <span class="bg-orange-100 text-orange-800 py-1 px-3 rounded-full text-xs font-semibold">Belum</span>
                            @else
                                <span class="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs font-semibold">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 px-6 text-center text-gray-500">Belum ada riwayat.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Chart Kehadiran
    const persentaseKehadiran = {{ $persentaseKehadiran ?? 0 }};
    const sisaKehadiran = 100 - persentaseKehadiran;
    const ctxKehadiran = document.getElementById('persentaseKehadiranChart').getContext('2d');
    new Chart(ctxKehadiran, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Absen'],
            datasets: [{
                data: [persentaseKehadiran, sisaKehadiran],
                backgroundColor: ['#10b981', '#ef4444'], // green-500, red-500
                borderColor: '#ffffff',
                borderWidth: 4,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: {
                legend: { display: true, position: 'bottom' },
                tooltip: { callbacks: { label: (context) => context.label + ': ' + context.parsed + '%' } }
            }
        }
    });

    // [BARU] Chart Pengumpulan
    const persentasePengumpulan = {{ $persentasePengumpulan ?? 0 }};
    const sisaPengumpulan = 100 - persentasePengumpulan;
    const ctxPengumpulan = document.getElementById('persentasePengumpulanChart').getContext('2d');
    new Chart(ctxPengumpulan, {
        type: 'doughnut',
        data: {
            labels: ['Mengumpulkan', 'Belum Mengumpulkan'],
            datasets: [{
                data: [persentasePengumpulan, sisaPengumpulan],
                backgroundColor: ['#2563eb', '#f97316'], // blue-600, orange-500
                borderColor: '#ffffff',
                borderWidth: 4,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: {
                legend: { display: true, position: 'bottom' },
                tooltip: { callbacks: { label: (context) => context.label + ': ' + context.parsed + '%' } }
            }
        }
    });
});
</script>

</body>
</html>