<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kegiatan - PKBM Bangkit Mandiri</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; margin: 0; padding: 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .header-left { display: flex; align-items: center; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #1f2937; }
        .back-link { color: #4b5563; margin-right: 1rem; text-decoration: none; }
        .btn { display: inline-flex; align-items: center; padding: 0.5rem 1rem; background-color: #0d9488; color: white; font-weight: 500; border-radius: 0.5rem; text-decoration: none; border: none; cursor: pointer; }
        .btn:hover { background-color: #0f766e; }
        .btn svg { margin-right: 0.5rem; }
        .alert-success { margin-bottom: 1rem; background-color: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 1rem; border-radius: 0.25rem; }
        .card { background-color: white; border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        thead { background-color: #f3f4f6; color: #4b5563; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; }
        th, td { padding: 1rem 1.5rem; text-align: left; }
        tbody tr { border-bottom: 1px solid #e5e7eb; }
        tbody tr:hover { background-color: #f9fafb; }
        .actions { display: flex; justify-content: center; align-items: center; }
        .action-btn { width: 2rem; height: 2rem; border-radius: 9999px; color: white; display: flex; align-items: center; justify-content: center; text-decoration: none; margin: 0 0.25rem; }
        .edit-btn { background-color: #3b82f6; } .edit-btn:hover { background-color: #2563eb; }
        .delete-btn { background-color: #ef4444; } .delete-btn:hover { background-color: #dc2626; }
        .text-center { text-align: center; }
        .font-medium { font-weight: 500; }
        .text-sm { font-size: 0.875rem; }

        /* [BARU] Styling untuk badge status */
        .badge { display: inline-block; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 700; line-height: 1; text-align: center; white-space: nowrap; vertical-align: baseline; border-radius: 9999px; }
        .badge-green { color: #065f46; background-color: #d1fae5; }
        .badge-blue { color: #1e40af; background-color: #dbeafe; }
        .badge-gray { color: #374151; background-color: #f3f4f6; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="header-left">
            <a href="{{ route('admin.dashboard') }}" class="back-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
            <h1>Manajemen Kegiatan</h1>
        </div>
        <a href="{{ route('admin.kegiatan.create') }}" class="btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
            Tambah Kegiatan Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Nama Kegiatan</th>
                    <th>Jadwal</th>
                    <th>Status</th> <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatans as $kegiatan)
                    <tr>
                        <td>
                            <div class="font-medium text-gray-800">{{ $kegiatan->nama_kegiatan }}</div>
                            <div class="text-sm text-gray-500">{{ $kegiatan->keterangan_waktu }}</div> </td>
                        <td class="text-sm text-gray-600">
                           {{ $kegiatan->jadwal_mulai->isoFormat('D MMM YYYY, HH:mm') }} &ndash; <br>
                           {{ $kegiatan->jadwal_selesai->isoFormat('D MMM YYYY, HH:mm') }}
                        </td>
                        <td>
                            @php
                                $badgeClass = '';
                                if ($kegiatan->status == 'Sedang Berlangsung') $badgeClass = 'badge-green';
                                elseif ($kegiatan->status == 'Akan Datang') $badgeClass = 'badge-blue';
                                else $badgeClass = 'badge-gray';
                            @endphp
                            <span class="badge {{ $badgeClass }}">
                                {{ $kegiatan->status }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.kegiatan.edit', $kegiatan->id) }}" class="action-btn edit-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L16.732 3.732z" /></svg>
                                </a>
                                <form action="{{ route('admin.kegiatan.destroy', $kegiatan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-500">Belum ada data kegiatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>