<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Artist;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Menampilkan Dashboard Utama User (Free & Premium)
     */
    public function index()
    {
        $user = Auth::user();
        
        // 1. Ambil lagu terbaru untuk umum (dengan cek status Like)
        $songs = Song::with(['artist', 'interactions' => function($q) {
            $q->where('user_id', Auth::id());
        }])->latest()->take(18)->get();

        // 2. Data pendukung layout
        $recentSongs = $songs->take(5);
        $artists = Artist::take(6)->get();
        $albums = Album::take(6)->get();

        // 3. LOGIKA PREMIUM: Ambil lagu eksklusif (Kolom diperbaiki sesuai Tinker: is_premium_only)
        $premiumSongs = collect(); 
        if ($user && $user->membership === 'premium') {
            $premiumSongs = Song::where('is_premium_only', true) // FIX: Nama kolom disesuaikan
                ->with('artist')
                ->latest()
                ->take(6)
                ->get();
        }

        // Catatan: Jika file Anda ada di resources/views/user/dashboard.blade.php, 
        // pastikan menggunakan 'user.dashboard'.
        return view('dashboard', compact('songs', 'recentSongs', 'artists', 'albums', 'premiumSongs'));
    }

    /**
     * Fitur Koleksi: Lagu yang Disukai
     */
    public function likedSongs()
    {
        $songs = Song::whereHas('interactions', function($query) {
            $query->where('user_id', Auth::id())->where('is_liked', true);
        })->with('artist')->latest()->get();

        $recentSongs = Song::latest()->take(5)->get();
        $artists = Artist::take(6)->get();
        $albums = Album::take(6)->get();
        $premiumSongs = collect(); 

        return view('liked-songs', compact('songs', 'recentSongs', 'artists', 'albums', 'premiumSongs'));
    }

    /**
     * Fitur Upgrade Premium: Mengubah Status Membership
     */
    public function upgradeToPremium()
    {
        $user = Auth::user();
        
        $user->membership = 'premium';
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Selamat! Akun anda sekarang menjadi PREMIUM.');
    }

    /**
     * Fitur Pencarian Lagu dan Artis
     */
    public function search(Request $request)
    {
        $query = $request->input('query');
        
        $songs = Song::with(['artist', 'interactions' => function($q) {
                $q->where('user_id', Auth::id());
            }])
            ->where(function($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhereHas('artist', function($sq) use ($query) {
                      $sq->where('name', 'LIKE', "%{$query}%");
                  });
            })
            ->get();

        $recentSongs = Song::with('artist')->latest()->take(10)->get();
        $artists = Artist::take(6)->get();
        $albums = Album::take(6)->get();
        $premiumSongs = collect(); 

        return view('dashboard', compact('songs', 'recentSongs', 'artists', 'albums', 'query', 'premiumSongs'));
    }
}