<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // LOGIKA REDIRECT BERDASARKAN ROLE
        // Mengambil data user yang baru saja login
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Jika admin, arahkan ke rute admin.dashboard
            return redirect()->route('admin.dashboard');
        }

        // Jika user biasa, arahkan ke dashboard user
        // Menggunakan intended() agar jika user sebelumnya mencoba akses link tertentu, 
        // mereka dikembalikan ke link tersebut setelah login.
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session (LOGOUT).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}