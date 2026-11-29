<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if (! $user->is_aktif) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator Sistem.');
        }

        if (empty($roles)) {
            return $next($request);
        }

        // Map 'petugas_pendaftaran' to 'loket' if passed in route definition
        $normalizedRoles = array_map(
            fn (string $role) => $role === 'petugas_pendaftaran' ? 'loket' : $role,
            $roles
        );

        if (! in_array($user->peran, $normalizedRoles, true)) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini.');
        }

        return $next($request);
    }
}
