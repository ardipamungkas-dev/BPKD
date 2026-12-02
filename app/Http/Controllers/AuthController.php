<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) return redirect()->route('dashboard');

        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        // validasi input sederhana saja (tidak wajib email)
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // ambil field login
        $login = $credentials['email'];

        // tentukan apakah input berupa email atau username
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // ubah credentials untuk Auth::attempt()
        $attempt = [
            $fieldType => $login,
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($attempt)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email / Username atau Password salah!',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
