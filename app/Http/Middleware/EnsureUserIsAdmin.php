<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Menolak akses ke area admin untuk selain admin.
     *
     * Middleware ini dipasang SETELAH `auth`, sehingga pengunjung
     * sudah diarahkan ke halaman login. Pengguna biasa mendapat 403.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Halaman ini hanya dapat diakses admin.');
        }

        return $next($request);
    }
}
