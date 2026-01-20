<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    // Menampilkan Form Upload
    public function create()
    {
        $artists = Artist::all();
        return view('admin.songs.create', compact('artists'));
    }

    // Proses Simpan Lagu
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'required|exists:artists,id',
            'audio_file' => 'required|mimes:mp3,wav|max:20480', // Max 20MB
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 2. Upload File Audio
        $audioPath = $request->file('audio_file')->store('songs', 'public');

        // 3. Upload Cover (Jika ada)
        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        // 4. Simpan ke Database
        Song::create([
            'title' => $request->title,
            'artist_id' => $request->artist_id,
            'file_path' => $audioPath,
            'cover_image' => $coverPath,
            // LOGIKA PREMIUM: Jika checkbox dicentang maka 1, jika tidak maka 0
            'is_premium_only' => $request->has('is_premium_only') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Lagu berhasil dipublikasikan!');
    }
}