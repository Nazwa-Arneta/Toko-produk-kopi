<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 60;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $username = (string) $request->input('username');
        $key = Str::lower($username) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $detik = RateLimiter::availableIn($key);
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['login' => "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik."]);
        }

        if (Auth::attempt(['username' => $username, 'password' => $request->input('password')])) {
            RateLimiter::clear($key);
            $request->session()->regenerate();
            ActivityLog::catat(Auth::user()->username, 'Login');

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($key, self::LOCK_SECONDS);
        ActivityLog::catat($username, 'Login Gagal');

        // Pesan GENERIC (anti user enumeration): sama untuk username salah / password salah
        return back()
            ->withInput($request->only('username'))
            ->withErrors(['login' => 'Username atau password salah. Silakan coba lagi.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        $username = Auth::user()?->username ?? 'unknown';
        ActivityLog::catat($username, 'Logout');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
