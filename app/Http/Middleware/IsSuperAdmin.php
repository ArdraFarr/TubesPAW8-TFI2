<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsSuperAdmin
{
    /**
     * Memastikan hanya akun dengan role 'Super Admin' yang dapat mengakses rute.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'Super Admin') {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Super Admin.');
        }

        return $next($request);
    }
}