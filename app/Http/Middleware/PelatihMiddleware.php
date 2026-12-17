<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: hanya user dengan role 'pelatih' yang boleh akses.
 */
class PelatihMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('id_user')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session('role') !== 'pelatih') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Pelatih.');
        }

        return $next($request);
    }
}
