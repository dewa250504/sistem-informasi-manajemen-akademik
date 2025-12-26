<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Cek apakah role user sesuai dengan yang diminta di route
        // Contoh: di route tertulis 'role:admin', maka variabel $role isinya 'admin'
        if (Auth::user()->role !== $role) {
            // Jika role tidak cocok, batalkan akses (403 Forbidden)
            abort(403, 'Akses ditolak. Anda bukan ' . $role);
        }

        // 3. Jika cocok, lanjutkan
        return $next($request);
    }
}