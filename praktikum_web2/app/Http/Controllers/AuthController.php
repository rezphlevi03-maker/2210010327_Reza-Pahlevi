<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// Perhatikan: Kita tidak perlu lagi meng-import facade Hash di sini

class AuthController extends Controller
{
    // Menampilkan Halaman Login (welcome.blade.php)
    public function loginView()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('welcome');
    }

    // Memproses Login User
    public function loginStore(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return redirect()->back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah.');
    }

    // Menampilkan Halaman Register (register.blade.php)
    public function registerView()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('register');
    }

    // Memproses Pendaftaran
    public function registerStore(Request $request)
    {
        // Validasi input data registrasi
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|min:4|unique:users,username', 
            'password' => 'required|string|min:6',
        ], [
            'username.unique' => 'Username ini sudah digunakan.',
            'password.min' => 'Kata sandi minimal 6 karakter.'
        ]);

        // MENYIMPAN TANPA HASH::MAKE()
        // Menggunakan plain text $request->password langsung
        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => $request->password, 
        ]);

        return redirect()->route('auth.loginView')
            ->with('success', 'Registrasi berhasil! Silakan masuk menggunakan akun Anda.');
    }

    // Memproses Keluar / Logout Sesi
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.loginView');
    }
}