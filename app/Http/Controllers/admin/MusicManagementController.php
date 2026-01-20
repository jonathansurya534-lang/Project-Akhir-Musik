<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Artist;
use App\Models\Album;
use App\Models\User;
use App\Models\Interaction;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class MusicManagementController extends Controller
{
    public function dashboard()
    {
        $songCount = Song::count();
        $artistCount = Artist::count();
        $albumCount = Album::count();
        $userCount = User::count();
        $totalLikes = Interaction::where('is_liked', true)->count();
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', [
            'total_songs' => $songCount,
            'total_users' => $userCount,
            'total_playlists' => $albumCount, 
            'total_likes' => $totalLikes,
            'recent_users' => $recentUsers
        ]);
    }

    public function index()
    {
        $songs = Song::with(['artist', 'album'])->latest()->paginate(10);
        return view('admin.songs.index', compact('songs'));
    }

    public function create()
    {
        $albums = Album::all();
        $artists = Artist::all();
        return view('admin.songs.create', compact('albums', 'artists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'required|exists:artists,id',
            'album_id' => 'nullable|exists:albums,id',
            'audio_file' => 'required|file|mimes:mp3,mpga,mpeg,wav,ogg|max:40000',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            $audioPath = $request->file('audio_file')->store('songs', 'public');
            
            $coverPath = null;
            if ($request->hasFile('cover_image')) {
                $coverPath = $request->file('cover_image')->store('covers', 'public');
            }

            Song::create([
                'title' => $request->title,
                'artist_id' => $request->artist_id,
                'album_id' => $request->album_id,
                'file_path' => $audioPath,
                'cover_path' => $coverPath,
                'duration' => 0,
                'is_premium_only' => $request->has('is_premium_only') ? 1 : 0,
            ]);

            return redirect()->route('admin.songs.index')->with('success', 'Lagu berhasil dipublikasikan!');

        } catch (\Exception $e) {
            if(isset($audioPath)) Storage::disk('public')->delete($audioPath);
            Log::error("Upload Gagal: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $song = Song::findOrFail($id);
        $artists = Artist::all();
        $albums = Album::all();
        return view('admin.songs.edit', compact('song', 'artists', 'albums'));
    }

    public function update(Request $request, $id)
    {
        $song = Song::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'artist_id' => 'required|exists:artists,id',
            'album_id' => 'nullable|exists:albums,id',
            'cover_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($song->cover_path) Storage::disk('public')->delete($song->cover_path);
            $song->cover_path = $request->file('cover_image')->store('covers', 'public');
        }

        $song->title = $request->title;
        $song->artist_id = $request->artist_id;
        $song->album_id = $request->album_id;
        $song->is_premium_only = $request->has('is_premium_only') ? 1 : 0;
        $song->save();

        return redirect()->route('admin.songs.index')->with('success', 'Lagu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $song = Song::findOrFail($id);
        if ($song->file_path) Storage::disk('public')->delete($song->file_path);
        if ($song->cover_path) Storage::disk('public')->delete($song->cover_path);
        $song->delete();
        return redirect()->route('admin.songs.index')->with('success', 'Lagu berhasil dihapus!');
    }

    // --- MANAJEMEN ARTIS ---
    public function artistIndex() 
    { 
        $artists = Artist::latest()->get(); 
        return view('admin.artists.index', compact('artists')); 
    }

    public function artistCreate()
    {
        return view('admin.artists.create');
    }

    public function artistStore(Request $request) 
    { 
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048'
        ]);
        
        $path = $request->hasFile('image') ? $request->file('image')->store('artists', 'public') : null;
        
        Artist::create([
            'name' => $request->name, 
            'bio' => $request->bio, 
            'image' => $path
        ]);
        
        return redirect()->route('admin.artists.index')->with('success', 'Artis berhasil ditambah');
    }

    public function artistDestroy($id)
    {
        $artist = Artist::findOrFail($id);
        if ($artist->image) Storage::disk('public')->delete($artist->image);
        $artist->delete();
        return redirect()->route('admin.artists.index')->with('success', 'Artis berhasil dihapus');
    }

    // --- MANAJEMEN ALBUM ---
    public function albumIndex()
    {
        $albums = Album::with('artist')->latest()->get();
        $artists = Artist::all();
        return view('admin.albums.index', compact('albums', 'artists'));
    }

    public function albumStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'artist_id' => 'required|exists:artists,id',
            'cover_image' => 'nullable|image|max:2048'
        ]);

        $path = $request->hasFile('cover_image') ? $request->file('cover_image')->store('albums', 'public') : null;

        Album::create([
            'name' => $request->name,
            'artist_id' => $request->artist_id,
            'cover_image' => $path
        ]);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil dibuat');
    }

    public function albumDestroy($id)
    {
        $album = Album::findOrFail($id);
        if ($album->cover_image) Storage::disk('public')->delete($album->cover_image);
        $album->delete();
        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil dihapus');
    }

    // --- MANAJEMEN KOMENTAR & LIKES ---
    public function komentarIndex()
    {
        $comments = Comment::with(['user', 'song'])->latest()->get();
        return view('admin.comments.index', compact('comments'));
    }

    public function komentarDestroy($id)
    {
        Comment::findOrFail($id)->delete();
        return redirect()->route('admin.comments.index')->with('success', 'Komentar dihapus');
    }

    /**
     * Menampilkan daftar like dan lagu populer
     */
    public function likesIndex()
    {
        // 1. Ambil data semua interaksi LIKE
        $likes = Interaction::with(['user', 'song'])
            ->where('is_liked', true)
            ->latest()
            ->get();

        // 2. Ambil data LAGU POPULER (Berdasarkan jumlah like terbanyak)
        // Ini untuk memperbaiki error "Undefined variable $popularSongs"
        $popularSongs = Song::with(['artist'])
            ->withCount(['interactions as likes_count' => function($query) {
                $query->where('is_liked', true);
            }])
            ->orderBy('likes_count', 'desc')
            ->take(5) // Ambil 5 teratas
            ->get();

        return view('admin.likes.index', compact('likes', 'popularSongs'));
    }
}