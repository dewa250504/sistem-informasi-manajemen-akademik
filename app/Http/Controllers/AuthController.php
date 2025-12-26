<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function login(Request $request) {
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 1. Jika Admin -> Arahkan ke Route Admin
            if (Auth::user()->role == 'admin') {
                return redirect('/admin/dashboard'); 
            }
            
            // 2. Jika Mahasiswa -> Arahkan ke Route Mahasiswa
            // JANGAN '/dashboard' saja, karena route Anda ada di dalam group prefix 'mahasiswa'
            return redirect('/mahasiswa/dashboard'); 
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}