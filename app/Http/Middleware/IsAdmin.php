<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Mengecek apakah ada user yang login di guard 'admin'
        if (!Auth::guard('admin')->check()) {
            // Jika bukan admin, tendang ke halaman login
            return redirect()->route('login')->with('error', 'Akses ditolak! Anda bukan Admin.');
        }

        return $next($request);
    }
}