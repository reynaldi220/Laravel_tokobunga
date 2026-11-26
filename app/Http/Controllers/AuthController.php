<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan baris ini

class AuthController extends Controller
{
    // Menampilkan Halaman Login
    public function showLogin()
    {
        return view('login');
    }

    // Memproses data Login
    public function login(Request $request)
    {
        $akun = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cek ke database apakah akun cocok
        if (Auth::attempt($akun)) {
            // Buat session
            $request->session()->regenerate();
            return redirect()->route('products.index');
        }

        // Jika email/password salah kembalikan ke login dengan pesan error
        return back()->withErrors(['login_error' => 'Email atau password salah']);
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}