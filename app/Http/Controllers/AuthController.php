<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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

        $login = trim($credentials['email']);

        $user = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? \App\Models\User::whereRaw('LOWER(email) = ?', [strtolower($login)])->first()
            : \App\Models\User::whereRaw('LOWER(TRIM(username)) = ?', [strtolower($login)])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);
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
