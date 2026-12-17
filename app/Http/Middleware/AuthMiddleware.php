<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: pastikan user sudah login.
 * Jika belum, redirect ke halaman login.
 */
class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('id_user')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
