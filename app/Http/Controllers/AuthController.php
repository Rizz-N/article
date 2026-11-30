<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
     // Menampilkan halaman login
    public function index()
    {
        return view('login');
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Username dan password sementara
        $username = 'admin';
        $password = '12345678';

        // Periksa username dan password
        if (
            $request->username === $username &&
            $request->password === $password
        ) {
            // Simpan status login ke session
            Session::put('is_login', true);
            Session::put('username', $username);

            return redirect('/dashboard');
        }

        // Jika login gagal
        return back()->withErrors([
            'login' => 'Username atau password salah.',
        ])->withInput($request->only('username'));
    }

    // Menampilkan dashboard
    public function dashboard()
    {
        // Periksa status login
        if (!Session::get('is_login')) {
            return redirect('/login')->withErrors([
                'login' => 'Silakan login terlebih dahulu.',
            ]);
        }

        return view('dashboard');
    }

    // Logout
    public function logout()
    {
        Session::flush();

        return redirect('/');
    }
}
