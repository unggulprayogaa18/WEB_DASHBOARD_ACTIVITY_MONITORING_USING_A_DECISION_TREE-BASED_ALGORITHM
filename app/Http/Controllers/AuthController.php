<?php
// File: app/Http/Controllers/AuthController.php
// Tambahkan Log untuk debugging

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // <-- 1. Import Log Facade
use App\Models\User;                  // <-- 2. Import User Model
use Illuminate\Support\Facades\Hash; // <-- 3. Import Hash Facade

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // --- MULAI BLOK LOGGING ---
        Log::info('Login attempt for username: ' . $credentials['username']);
        $user = User::where('username', $credentials['username'])->first();

        if ($user) {
            Log::info('User found in database.');
            // Memeriksa apakah password yang diinput cocok dengan hash di database
            if (Hash::check($credentials['password'], $user->password)) {
                Log::info('Password check successful.');
            } else {
                Log::error('PASSWORD CHECK FAILED. The provided password does not match the stored hash.');
                Log::info('Password from request (plain): ' . $credentials['password']);
                Log::info('Password from DB (hashed): ' . $user->password);
            }
        } else {
            Log::warning('User with username "' . $credentials['username'] . '" not found.');
        }
        // --- SELESAI BLOK LOGGING ---

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            if ($user->role == 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->role == 'warga_belajar') {
                return redirect()->intended('/warga/dashboard');
            }
        }

        return back()->withErrors([
            'username' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('username');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
