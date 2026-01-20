<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah user punya role admin
        if (Auth::user()->role !== 'admin') {
            // Jika bukan admin, lempar ke dashboard biasa
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses admin.');
        }

        return $next($request);
    }
}