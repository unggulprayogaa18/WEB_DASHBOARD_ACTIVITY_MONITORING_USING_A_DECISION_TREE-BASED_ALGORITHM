<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Kehadiran - {{ $kegiatan->nama_kegiatan }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        /* Custom focus ring color */
        .form-radio:focus {
            --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
            --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);
            box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000);
        }
        .form-radio.text-green-500:focus { --tw-ring-color: #22c55e; }
        .form-radio.text-red-500:focus { --tw-ring-color: #ef4444; }
        /* [DITAMBAHKAN] Warna untuk status pengumpulan */
        .form-radio.text-blue-500:focus { --tw-ring-color: #3b82f6; }
        .form-radio.text-orange-500:focus { --tw-ring-color: #f97316; }
    </style>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-sm"></nav>
    <main class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">
        <form action="{{ route('admin.kehadiran.store') }}" method="POST">
            @csrf
            <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">

            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center mb-6">
                        <a href="{{ route('admin.kehadiran.index') }}" class="text-gray-500 hover:text-gray-800 mr-5 p-2 rounded-full hover:bg-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        </a>
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Catat Kehadiran</h1>
                            <p class="text-gray-500 mt-1">Kegiatan: <strong>{{ $kegiatan->nama_kegiatan }}</strong></p>
                            <p class="text-sm text-gray-400 mt-1">Tanggal: <strong>{{ \Carbon\Carbon::today()->isoFormat('D MMMM YYYY') }}</strong></p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="py-3 px-6 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Warga Belajar</th>
                                    
                                    <th class="py-3 px-6 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <span>Status Kehadiran</span>
                                        <div class="flex justify-center items-center space-x-2 mt-1">
                                            <button type="button" id="pilihSemuaHadir" class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded hover:bg-green-200">Hadir Semua</button>
                                            <button type="button" id="pilihSemuaAbsen" class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded hover:bg-red-200">Absen Semua</button>
                                        </div>
                                    </th>

                                    <th class="py-3 px-6 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        <span>Status Pengumpulan</span>
                                        <div class="flex justify-center items-center space-x-2 mt-1">
                                            <button type="button" id="pilihSemuaMengumpulkan" class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded hover:bg-blue-200">Mengumpulkan Semua</button>
                                            <button type="button" id="pilihSemuaTidakMengumpulkan" class="px-2 py-1 bg-orange-100 text-orange-700 text-xs font-bold rounded hover:bg-orange-200">Belum Semua</button>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700 text-sm">
                                @foreach($wargaBelajars as $warga)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors duration-200">
                                        <td class="py-4 px-6 text-left whitespace-nowrap">
                                            <span class="font-medium">{{ $warga->nama_lengkap }}</span>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="flex justify-center space-x-6">
                                                <label class="flex items-center cursor-pointer">
                                                    <input type="radio" name="kehadiran[{{ $warga->id }}]" value="hadir" class="form-radio h-5 w-5 text-green-500 focus:ring-green-500" {{ optional($warga->kehadiran->first())->status == 'hadir' ? 'checked' : '' }} required>
                                                    <span class="ml-2 text-gray-700">Hadir</span>
                                                </label>
                                                <label class="flex items-center cursor-pointer">
                                                    <input type="radio" name="kehadiran[{{ $warga->id }}]" value="absen" class="form-radio h-5 w-5 text-red-500 focus:ring-red-500" {{ optional($warga->kehadiran->first())->status == 'absen' ? 'checked' : '' }} required>
                                                    <span class="ml-2 text-gray-700">Absen</span>
                                                </label>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="flex justify-center space-x-6">
                                                <label class="flex items-center cursor-pointer">
                                                    <input type="radio" name="pengumpulan[{{ $warga->id }}]" value="mengumpulkan" class="form-radio h-5 w-5 text-blue-500 focus:ring-blue-500" {{ optional($warga->kehadiran->first())->status_pengumpulan == 'mengumpulkan' ? 'checked' : '' }} required>
                                                    <span class="ml-2 text-gray-700">mengumpulkan</span>
                                                </label>
                                                <label class="flex items-center cursor-pointer">
                                                    <input type="radio" name="pengumpulan[{{ $warga->id }}]" value="tidak_mengumpulkan" class="form-radio h-5 w-5 text-orange-500 focus:ring-orange-500" {{ optional($warga->kehadiran->first())->status_pengumpulan == 'tidak_mengumpulkan' ? 'checked' : '' }} required>
                                                    <span class="ml-2 text-gray-700">Belum</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 sm:px-8 py-4 text-right border-t border-gray-200">
                    <button type="submit" class="px-8 py-3 bg-teal-600 text-white font-bold rounded-lg hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-300 transition-all duration-300">
                        Simpan Kehadiran
                    </button>
                </div>
            </div>
        </form>
    </main>

    <script>
        // Script untuk status kehadiran
        document.getElementById('pilihSemuaHadir').addEventListener('click', function() {
            document.querySelectorAll('input[type="radio"][value="hadir"]').forEach(radio => radio.checked = true);
        });
        document.getElementById('pilihSemuaAbsen').addEventListener('click', function() {
            document.querySelectorAll('input[type="radio"][value="absen"]').forEach(radio => radio.checked = true);
        });

        // [DITAMBAHKAN] Script untuk status pengumpulan
        document.getElementById('pilihSemuaMengumpulkan').addEventListener('click', function() {
            document.querySelectorAll('input[type="radio"][value="mengumpulkan"]').forEach(radio => radio.checked = true);
        });
        document.getElementById('pilihSemuaTidakMengumpulkan').addEventListener('click', function() {
            document.querySelectorAll('input[type="radio"][value="tidak_mengumpulkan"]').forEach(radio => radio.checked = true);
        });
    </script>
</body>
</html>