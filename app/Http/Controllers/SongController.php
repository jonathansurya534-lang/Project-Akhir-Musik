<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    /**
     * Menampilkan Form Upload Lagu
     */
    public function create()
    {
        // Mengambil semua artis untuk dropdown di form
        $artists = Artist::all();
        return view('admin.songs.create', compact('artists'));
    }

    /**
     * Proses Simpan Lagu ke Storage dan Database
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'required|exists:artists,id',
            'audio_file' => 'required|mimes:mp3,wav,ogg|max:20480', // Maksimal 20MB
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Maksimal 2MB
        ]);

        // 2. Simpan File Audio ke storage/app/public/songs
        $audioPath = $request->file('audio_file')->store('songs', 'public');

        // 3. Simpan File Cover ke storage/app/public/covers
        $coverPath = 'covers/default_cover.jpg'; // Path default jika user tidak upload cover
        
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        // 4. Simpan Informasi ke Database
        // Catatan: Key di bawah harus sesuai dengan $fillable di Model Song
        Song::create([
            'title'           => $request->title,
            'artist_id'       => $request->artist_id,
            'file_path'       => $audioPath,
            'cover_path'      => $coverPath, // DISESUAIKAN: Menggunakan cover_path sesuai database kamu
            'is_premium_only' => $request->has('is_premium_only') ? 1 : 0,
            'duration'        => 0, // Bisa dikembangkan dengan library getID3 untuk durasi otomatis
        ]);

        // 5. Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->route('admin.songs.create')->with('success', 'Lagu "' . $request->title . '" berhasil dipublikasikan!');
    }
}