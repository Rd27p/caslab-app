<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Tampilkan form login
    public function loginForm()
    {
        return view('login');
    }

    // Proses login
    public function login(Request $request)
    {
        // validasi sederhana
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Username & password sederhana untuk contoh
        if ($request->username == "admin" && $request->password == "123") {
            
            // simpan ke session
            session([
                'isLogin' => true,
                'username' => $request->username
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau password salah');
    }

    // Halaman setelah login
    public function dashboard()
    {
        // cek login
        if (!session('isLogin')) {
            return redirect('/login');
        }

        return view('dashboard', [
            'username' => session('username')
        ]);
    }

    // Logout
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
