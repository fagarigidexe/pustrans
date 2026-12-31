<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * CheckAuth Middleware
 *
 * Middleware untuk mengecek apakah user sudah login atau belum.
 * Jika belum login, user akan diarahkan ke halaman login.
 *
 * @author Admin
 * @version 1.0
 */
class CheckAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah session 'is_login' ada dan bernilai true
        if (!session('is_login')) {
            return redirect()->route('login')
                ->with('warning', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
