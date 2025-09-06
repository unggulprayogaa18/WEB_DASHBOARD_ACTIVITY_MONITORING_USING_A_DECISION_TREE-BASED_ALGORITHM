<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Warga Belajar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- [NEW] Add SheetJS library for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">
<div class="container mx-auto p-8">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center">
            <!-- [NEW] Back Button -->
            <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-800 mr-4 p-2 rounded-full hover:bg-gray-200" title="Kembali ke Dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Manajemen Warga Belajar</h1>
        </div>
        <div class="flex items-center space-x-2">
            <!-- [NEW] Export to Excel Button -->
            <button id="export-excel-btn" class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Export Excel
            </button>
            <a href="{{ route('admin.wargabelajar.create') }}" class="inline-flex items-center px-4 py-2 bg-teal-600 text-white font-bold rounded-lg hover:bg-teal-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                Tambah Warga Baru
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md" role="alert"><p>{{ session('success') }}</p></div>
    @endif

    <div class="bg-white rounded-xl shadow-lg overflow-x-auto">
        <table class="min-w-full bg-white" id="warga-table">
            <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <tr>
                    <th class="py-3 px-6 text-left">Nama Lengkap</th>
                    <th class="py-3 px-6 text-left">Username</th>
                    <th class="py-3 px-6 text-center">Status Keaktifan</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 text-sm">
                @forelse ($wargaBelajars as $warga)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left whitespace-nowrap">{{ $warga->nama_lengkap }}</td>
                        <td class="py-3 px-6 text-left">{{ $warga->user->username ?? 'N/A' }}</td>
                        <td class="py-3 px-6 text-center">
                            @if($warga->status_keaktifan == 'aktif')
                                <span class="bg-green-200 text-green-800 py-1 px-3 rounded-full text-xs font-semibold">Aktif</span>
                            @else
                                <span class="bg-red-200 text-red-800 py-1 px-3 rounded-full text-xs font-semibold">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex item-center justify-center">
                                <a href="{{ route('admin.wargabelajar.edit', $warga->id) }}" class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center mr-2 hover:bg-blue-600" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L16.732 3.732z" /></svg>
                                </a>
                                <form action="{{ route('admin.wargabelajar.destroy', $warga->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-full bg-red-500 text-white flex items-center justify-center hover:bg-red-600" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-4 px-6 text-center text-gray-500">Belum ada data warga belajar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- [NEW] Pagination Links -->
    <div class="mt-6">
        {{ $wargaBelajars->links() }}
    </div>
</div>

<!-- [NEW] Excel Export Script -->
<script>
document.getElementById('export-excel-btn').addEventListener('click', function () {
    // 1. Get the table element
    const table = document.getElementById('warga-table');
    
    // 2. Clone the table to avoid modifying the original table
    const tableClone = table.cloneNode(true);

    // 3. Remove the "Aksi" column from the cloned table for a cleaner export
    Array.from(tableClone.rows).forEach(row => {
        row.deleteCell(-1); // -1 is the last cell
    });

    // 4. Convert the modified table to a worksheet
    const wb = XLSX.utils.table_to_book(tableClone, { sheet: "WargaBelajar" });

    // 5. Style the worksheet (optional but recommended)
    const ws = wb.Sheets["WargaBelajar"];
    const headerStyle = {
        font: { bold: true, color: { rgb: "FFFFFF" } },
        fill: { fgColor: { rgb: "0D9488" } }, // Teal color
        alignment: { horizontal: "center", vertical: "center" }
    };
    
    // Apply style to header row (A1, B1, C1)
    ['A1', 'B1', 'C1'].forEach(cellRef => {
        if(ws[cellRef]) ws[cellRef].s = headerStyle;
    });

    // Auto-fit column widths
    const colWidths = [
        { wch: 30 }, // Nama Lengkap
        { wch: 20 }, // Username
        { wch: 15 }  // Status Keaktifan
    ];
    ws['!cols'] = colWidths;

    // 6. Trigger the download
    XLSX.writeFile(wb, "Daftar_Warga_Belajar.xlsx");
});
</script>

</body>
</html>