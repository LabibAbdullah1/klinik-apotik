<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectForUser(Auth::user());
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $user = User::where('email', $credentials['email'])->first();

        if (! $user) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Kombinasi email dan kata sandi tidak ditemukan dalam sistem.']);
        }

        if (! $user->is_aktif) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda dinonaktifkan. Silakan hubungi Administrator Sistem.']);
        }

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['password' => 'Kata sandi yang Anda masukkan salah.']);
        }

        $request->session()->regenerate();

        return $this->redirectForUser(Auth::user())
            ->with('success', 'Selamat datang kembali, '.Auth::user()->nama_lengkap.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Sesi Anda telah berakhir secara aman.');
    }

    public static function redirectForUser(User $user): RedirectResponse
    {
        return match ($user->peran) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'loket' => redirect()->intended(route('loket.dashboard')),
            'dokter' => redirect()->intended(route('dokter.dashboard')),
            'apoteker' => redirect()->intended(route('apotek.dashboard')),
            'manajemen' => redirect()->intended(route('laporan.dashboard')),
            default => redirect()->intended('/'),
        };
    }
}
