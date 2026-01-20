<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Artist;
use App\Models\User;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Dashboard: Statistik Nyata
     */
    public function dashboard() 
    {
        return view('admin.dashboard', [
            'total_users'     => User::count(),
            'total_songs'     => Song::count(),
            'total_artists'   => Artist::count(),
            'total_playlists' => Playlist::count(),
            'total_likes'     => DB::table('likes')->count(),
            'recent_users'    => User::latest()->take(5)->get()
        ]);
    }

    /**
     * Manajemen Lagu
     */
    public function songIndex() 
    {
        $songs = Song::with('artist')->latest()->get();
        return view('admin.songs.index', compact('songs'));
    }

    public function songCreate() 
    {
        $artists = Artist::all();
        return view('admin.songs.create', compact('artists'));
    }

    public function songStore(Request $request) 
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'artist_id'   => 'required|exists:artists,id',
            'audio_file'  => 'required|mimes:mp3,wav|max:10240',
            'cover_image' => 'nullable|image|max:2048'
        ]);

        $song = new Song();
        $song->title = $request->title;
        $song->artist_id = $request->artist_id;

        if ($request->hasFile('audio_file')) {
            $song->file_path = $request->file('audio_file')->store('songs', 'public');
        }

        if ($request->hasFile('cover_image')) {
            // Pastikan kolom di database bernama 'cover_path'
            $song->cover_path = $request->file('cover_image')->store('covers', 'public');
        }

        $song->save();
        return redirect()->route('admin.songs')->with('success', 'Lagu berhasil diupload!');
    }

    /**
     * Manajemen Artis
     */
    public function artistIndex() 
    {
        $artists = Artist::all();
        return view('admin.artists.index', compact('artists'));
    }

    public function artistCreate() 
    {
        return view('admin.artists.create');
    }

    public function artistStore(Request $request) 
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'bio'   => 'nullable'
        ]);

        $artist = new Artist();
        $artist->name = $request->name;
        $artist->bio  = $request->bio;

        if ($request->hasFile('photo')) {
            // Kolom ini yang menyebabkan error jika belum ada di DB
            $artist->photo_path = $request->file('photo')->store('artists', 'public');
        }

        $artist->save();
        return redirect()->route('admin.artists')->with('success', 'Artis berhasil ditambahkan!');
    }

    /**
     * Komentar & Likes
     */
    public function commentIndex() 
    {
        $comments = DB::table('comments')
            ->join('users', 'comments.user_id', '=', 'users.id')
            ->join('songs', 'comments.song_id', '=', 'songs.id')
            ->select('comments.*', 'users.name as user_name', 'songs.title as song_title')
            ->latest()
            ->get();

        return view('admin.comments.index', compact('comments'));
    }

    public function likeIndex() 
    {
        $likes = DB::table('likes')
            ->join('songs', 'likes.song_id', '=', 'songs.id')
            ->select('songs.title', DB::raw('count(likes.id) as total_likes'))
            ->groupBy('songs.id', 'songs.title')
            ->orderBy('total_likes', 'desc')
            ->get();

        return view('admin.likes.index', compact('likes'));
    }
}