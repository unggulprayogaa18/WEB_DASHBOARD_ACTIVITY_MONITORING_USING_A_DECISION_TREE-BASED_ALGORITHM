<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kegiatan - Manajemen Kehadiran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        option:disabled {
            color: #9ca3af;
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                   <div class="flex-shrink-0">
                        <img src="{{ asset('img/logo.png') }}" alt="PKBM Logo" class="h-10 w-auto">
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            {{-- Menggunakan route helper dari Laravel --}}
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                            <a href="{{ route('admin.wargabelajar.index') }}" class="text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Warga Belajar</a>
                            <a href="{{ route('admin.kegiatan.index') }}" class="text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Kegiatan</a>
                            <a href="{{ route('admin.kehadiran.index') }}" class="bg-teal-500 text-white px-3 py-2 rounded-md text-sm font-medium">Kehadiran</a>
                            <a href="{{ route('admin.klasifikasi.index') }}" class="text-gray-700 hover:bg-teal-500 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Klasifikasi</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Manajemen Kehadiran</h1>
        
        @if (session('success'))
            <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md" role="alert"><p>{{ session('success') }}</p></div>
        @endif

        <div class="bg-white p-8 rounded-xl shadow-lg">
            {{-- Mengarahkan form ke route yang benar --}}
            <form action="{{ route('admin.kehadiran.create') }}" method="GET">
                <label for="kegiatan_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Kegiatan untuk Mencatat Kehadiran:</label>
                
                <div id="filter-buttons" class="flex flex-wrap gap-2 mb-4">
                    <button type="button" data-status="Sedang Berlangsung" class="filter-btn px-4 py-1.5 text-sm rounded-lg focus:outline-none bg-gray-100 text-gray-800 hover:bg-gray-200 font-medium">🟢 Berlangsung</button>
                    <button type="button" data-status="Semua" class="filter-btn px-4 py-1.5 text-sm rounded-lg focus:outline-none bg-teal-600 bg-gray-100 text-white font-semibold">Semua</button>
                    {{-- <button type="button" data-status="Akan Datang" class="filter-btn px-4 py-1.5 text-sm rounded-lg focus:outline-none bg-gray-100 text-gray-800 hover:bg-gray-200 font-medium">🔵 Akan Datang</button> --}}
                    {{-- <button type="button" data-status="Selesai" class="filter-btn px-4 py-1.5 text-sm rounded-lg focus:outline-none bg-gray-100 text-gray-800 hover:bg-gray-200 font-medium">⚫ Selesai</button> --}}
                </div>

                <select name="kegiatan_id" id="kegiatan_id" class="shadow border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                    <option value="">-- Pilih Kegiatan --</option>
                    
                    {{-- [DIUBAH] Blok data dummy dihapus. Kode ini sekarang akan menggunakan variabel $kegiatans dari controller --}}
                    @foreach($kegiatans as $kegiatan)
                        @php
                            $prefix = '';
                            $disabled = '';
                            if ($kegiatan->status == 'Sedang Berlangsung') {
                                $prefix = '🟢';
                            } elseif ($kegiatan->status == 'Akan Datang') {
                                $prefix = '🔵';
                                  $disabled = 'disabled';
                            } else { // Status 'Selesai'
                                $prefix = '⚫';
                                $disabled = 'disabled';
                            }
                        @endphp
                        <option value="{{ $kegiatan->id }}" data-status="{{ $kegiatan->status }}" {{ $disabled }}>
                            {{ $prefix }} [{{ $kegiatan->status }}] - {{ $kegiatan->nama_kegiatan }} ({{ $kegiatan->jadwal_mulai->format('d M Y') }})
                        </option>
                    @endforeach

                </select>
                <div class="mt-6">
                    <button type="submit" class="px-6 py-2 bg-teal-600 text-white font-bold rounded-lg hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">Lanjutkan</button>
                </div>
            </form>
        </div>
    </main>

 <script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const kegiatanSelect = document.getElementById('kegiatan_id');
        const allOptions = Array.from(kegiatanSelect.options).slice(1);

        const activeClasses = ['bg-teal-600', 'text-white', 'font-semibold'];
        const inactiveClasses = ['bg-gray-100', 'text-gray-800', 'hover:bg-gray-200', 'font-medium'];

        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                const statusToFilter = this.dataset.status;

                // Mengatur style tombol aktif/tidak aktif
                filterButtons.forEach(btn => {
                    btn.classList.remove(...activeClasses);
                    btn.classList.add(...inactiveClasses);
                });
                this.classList.add(...activeClasses);
                this.classList.remove(...inactiveClasses);

                // Mengisi ulang dropdown select berdasarkan filter
                kegiatanSelect.innerHTML = '';
                kegiatanSelect.appendChild(new Option('-- Pilih Kegiatan --', ''));

                const filteredOptions = allOptions.filter(option => {
                    return statusToFilter === 'Semua' || option.dataset.status === statusToFilter;
                });

                filteredOptions.forEach(option => {
                    kegiatanSelect.appendChild(option.cloneNode(true));
                });
            });
        });

        // [BARU] Secara otomatis klik tombol "Berlangsung" saat halaman dimuat
        document.querySelector('button[data-status="Sedang Berlangsung"]').click();
    });
</script>

</body>
</html>