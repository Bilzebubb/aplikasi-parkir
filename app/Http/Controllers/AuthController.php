<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->status_aktif == 0) {
                Auth::logout();
                return back()->withErrors(['username' => 'Akun Anda dinonaktifkan.']);
            }

            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->intended(route('area.index'));
            } elseif ($role === 'petugas') {
                return redirect()->intended(route('transaksi.index'));
            } elseif ($role === 'owner') {
                return redirect()->intended(route('laporan.index'));
            }

            return redirect('/');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}