<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Pastikan role user termasuk salah satu role yang diizinkan.
     * Contoh pemakaian di route: ->middleware('checkrole:Admin')
     *                            ->middleware('checkrole:Admin,Pelanggan')
     *
     * - Belum login          -> 401 (pada praktiknya sudah dicegat middleware 'auth' -> redirect login)
     * - Role tidak diizinkan -> 403
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
