<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WargaBelajar;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WargaBelajarController extends Controller
{
    /**
     * [BARU] Menampilkan daftar semua warga belajar.
     */
    // app/Http/Controllers/Admin/WargaBelajarController.php

public function index()
{
    // [MODIFIED] Change get() to paginate() to get 10 items per page
    $wargaBelajars = WargaBelajar::with('user')
                                ->orderBy('nama_lengkap', 'asc')
                                ->paginate(15); // You can change 10 to any number

    return view('admin.warga.index', compact('wargaBelajars'));
}
    /**
     * Menampilkan form untuk membuat warga belajar baru.
     */
    public function create()
    {
        return view('admin.warga.create');
    }

    /**
     * Menyimpan warga belajar baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'warga_belajar',
            ]);

            WargaBelajar::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->nama_lengkap,
                'alamat' => $request->alamat,
                'status_keaktifan' => 'aktif',
            ]);
        });

        return redirect()->route('admin.wargabelajar.index')->with('success', 'Warga Belajar berhasil ditambahkan.');
    }

    /**
     * [BARU] Menampilkan form untuk mengedit warga belajar.
     */
    public function edit(WargaBelajar $wargaBelajar)
    {
        // Laravel akan otomatis mencari WargaBelajar berdasarkan ID dari URL
        return view('admin.warga.edit', compact('wargaBelajar'));
    }

    /**
     * [BARU] Memperbarui data warga belajar di database.
     */
    public function update(Request $request, WargaBelajar $wargaBelajar)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            // Pastikan username unik, kecuali untuk user ini sendiri
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($wargaBelajar->user_id)],
            // Password bersifat opsional, hanya diupdate jika diisi
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($request, $wargaBelajar) {
            // 1. Update data di tabel warga_belajars
            $wargaBelajar->update([
                'nama_lengkap' => $request->nama_lengkap,
                'alamat' => $request->alamat,
            ]);

            // 2. Update data di tabel users
            $userData = ['username' => $request->username];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $wargaBelajar->user()->update($userData);
        });

        return redirect()->route('admin.wargabelajar.index')->with('success', 'Data Warga Belajar berhasil diperbarui.');
    }

    /**
     * [BARU] Menghapus data warga belajar dari database.
     */
    public function destroy(WargaBelajar $wargaBelajar)
    {
        DB::transaction(function () use ($wargaBelajar) {
            // Hapus data user terkait, yang akan otomatis menghapus warga belajar karena relasi
            // Pastikan Anda mengatur onDelete('cascade') di migrasi jika perlu
            // Atau hapus secara manual:
            $user = $wargaBelajar->user;
            $wargaBelajar->delete();
            $user->delete();
        });

        return redirect()->route('admin.wargabelajar.index')->with('success', 'Warga Belajar berhasil dihapus.');
    }
}