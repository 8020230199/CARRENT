<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm($type)
    {
        // Jika sudah login (Admin via Auth atau Client via Session), cegah masuk ke halaman login
        if (Auth::check() || Session::has('user_login')) {
            return Auth::check() ? redirect()->route('admin.dashboard') : redirect('/');
        }

        return view('auth.login', ['type' => $type]);
    }

    public function login(Request $request, $type)
    {
        if ($type == 'admin') {
            // LOGIN ADMIN: Validasi Database Resmi
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }

            return back()->withErrors(['email' => 'Akun Admin tidak ditemukan di database!']);
        } else {
            // LOGIN CLIENT: Simulasi (Hanya butuh Nama/Email tanpa cek DB)
            $request->validate([
                'email' => 'required', // Input ini adalah Nama/Username client
            ]);

            // Daftarkan session agar dikenali oleh sistem
            Session::put('user_login', $request->email);
            Session::put('user_role', 'client');

            // MEKANISME INTENDED: Melempar user kembali ke halaman form booking
            // yang tadi mereka klik sebelum dipaksa masuk nama.
            return redirect()->intended('/')->with('success', 'Selamat Datang, ' . $request->email);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        Session::forget(['user_login', 'user_role']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
