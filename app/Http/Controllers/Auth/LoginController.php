<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'nim' => ['required'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        // izinkan login pakai NIM atau email
        $attempt = auth()->attempt([
            filter_var($cred['nim'], FILTER_VALIDATE_EMAIL) ? 'email' : 'nim' => $cred['nim'],
            'password' => $cred['password'],
        ], $remember);

        if (!$attempt) {
            throw ValidationException::withMessages([
                'nim' => 'NIM/Email atau password tidak cocok.',
            ]);
        }

        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Berhasil masuk. Selamat datang!');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
