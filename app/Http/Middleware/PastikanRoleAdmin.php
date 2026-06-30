<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanRoleAdmin
{
    /**
     * Tangani request yang masuk
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth('admin')->check() && auth('admin')->user()->role === 'admin') {
            return $next($request);
        }

        return redirect('/admin/auth/login')->with('error', 'Anda harus login sebagai admin untuk mengakses halaman ini');
    }
}
