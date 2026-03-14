<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {


            $request->session()->regenerate();

            if (auth()->user()->role !== 'admin') {
                Auth::logout();
                return back()->with('error', 'Akses ditolak! Kamu bukan admin.');
            }

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Login gagal! Email atau password salah.');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
