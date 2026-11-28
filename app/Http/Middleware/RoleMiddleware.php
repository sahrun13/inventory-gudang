<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware otorisasi akses rute berdasarkan role pengguna.
 */
class RoleMiddleware
{
    /**
     * Tangani permintaan masuk dan pastikan pengguna memiliki salah satu role yang diizinkan.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
