<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan - PKBM Bangkit Mandiri</title>
    <style>
        @import url('[https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap](https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap)');
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; margin: 0; padding: 0; }
        .container { max-width: 800px; margin: 0 auto; padding: 2rem; }
        .header { display: flex; align-items: center; margin-bottom: 1.5rem; }
        .header h1 { font-size: 1.875rem; font-weight: 700; color: #1f2937; }
        .back-link { color: #4b5563; margin-right: 1rem; text-decoration: none; }
        .card { background-color: white; border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1); padding: 2rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; color: #374151; font-size: 0.875rem; font-weight: 700; margin-bottom: 0.5rem; }
        .form-control { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; box-sizing: border-box; }
        .form-control:focus { outline: none; border-color: #0d9488; box-shadow: 0 0 0 2px rgba(13, 148, 136, 0.5); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .col-span-2 { grid-column: span 2 / span 2; }
        .form-actions { display: flex; justify-content: flex-end; align-items: center; margin-top: 2rem; }
        .btn { display: inline-flex; align-items: center; padding: 0.5rem 1.5rem; background-color: #0d9488; color: white; font-weight: 700; border-radius: 0.5rem; text-decoration: none; border: none; cursor: pointer; }
        .btn:hover { background-color: #0f766e; }
        .btn-link { font-weight: 700; font-size: 0.875rem; color: #4b5563; text-decoration: none; margin-right: 1.5rem; }
        .btn-link:hover { color: #1f2937; }
        @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } .col-span-2 { grid-column: span 1 / span 1; } }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <a href="{{ route('admin.kegiatan.index') }}" class="back-link">
            <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <h1>Form Edit Kegiatan</h1>
    </div>

    <div class="card">
        <form action="{{ route('admin.kegiatan.update', $kegiatan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group col-span-2">
                <label for="nama_kegiatan">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" id="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" class="form-control" required>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="jadwal_mulai">Jadwal Mulai</label>
                    <input type="datetime-local" name="jadwal_mulai" id="jadwal_mulai" value="{{ old('jadwal_mulai', $kegiatan->jadwal_mulai->format('Y-m-d\TH:i')) }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="jadwal_selesai">Jadwal Selesai</label>
                    <input type="datetime-local" name="jadwal_selesai" id="jadwal_selesai" value="{{ old('jadwal_selesai', $kegiatan->jadwal_selesai->format('Y-m-d\TH:i')) }}" class="form-control" required>
                </div>
            </div>
            <div class="form-group col-span-2">
                <label for="deskripsi">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
            </div>
            <div class="form-actions">
                <a href="{{ route('admin.kegiatan.index') }}" class="btn-link">Batal</a>
                <button type="submit" class="btn">Perbarui Kegiatan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>