<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlaylistController extends Controller
{
    /**
     * Helper untuk mengambil data sidebar/layout agar tidak duplikasi kode
     */
    private function getLayoutData()
    {
        return [
            'recentSongs' => Song::with(['artist', 'album'])->latest()->take(10)->get(),
            'userPlaylists' => Playlist::where('user_id', Auth::id())->latest()->get()
        ];
    }

    /**
     * Tampilkan halaman form buat playlist baru
     */
    public function create()
    {
        $data = $this->getLayoutData();
        return view('playlists.create', $data);
    }

    /**
     * Simpan playlist baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $playlist = Playlist::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('playlists.show', $playlist->id)
                         ->with('success', 'Playlist berhasil dibuat!');
    }

    /**
     * Tampilkan isi detail playlist
     */
    public function show($id)
    {
        // Ambil playlist beserta lagunya
        $playlist = Playlist::with(['songs.artist', 'songs.album'])->findOrFail($id);
        
        if ($playlist->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke playlist ini.');
        }

        $data = $this->getLayoutData();
        $data['playlist'] = $playlist;
        $data['songs'] = $playlist->songs; 

        return view('playlists.show', $data);
    }

    /**
     * Tampilkan daftar lagu yang disukai user (Route: koleksi)
     * Menggunakan query ke tabel interactions agar mencakup semua user
     */
    public function likedSongs()
    {
        // Mengambil lagu yang di-LIKE oleh user saat ini
        $songs = Song::whereHas('interactions', function ($query) {
            $query->where('user_id', Auth::id())
                  ->where('is_liked', true);
        })->with(['artist', 'album'])->latest()->get();
        
        $data = $this->getLayoutData();
        $data['songs'] = $songs;
        $data['title'] = 'Lagu Disukai'; 
        
        // Pastikan Anda memiliki view 'liked-songs.blade.php' 
        // atau arahkan ke view yang Anda inginkan
        return view('liked-songs', $data); 
    }

    /**
     * API untuk mengambil playlist user (digunakan di modal add-to-playlist)
     */
    public function getUserPlaylists()
    {
        $playlists = Playlist::where('user_id', Auth::id())->get();
        return response()->json($playlists);
    }

    /**
     * Menambahkan lagu ke dalam playlist (Pivot Table)
     */
    public function addSong(Request $request)
    {
        $request->validate([
            'playlist_id' => 'required|exists:playlists,id',
            'song_id' => 'required|exists:songs,id'
        ]);

        $playlist = Playlist::findOrFail($request->playlist_id);
        
        if ($playlist->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Menggunakan syncWithoutDetaching agar tidak duplikat jika diklik dua kali
        $playlist->songs()->syncWithoutDetaching([$request->song_id]);

        return response()->json(['success' => true, 'message' => 'Berhasil ditambahkan ke playlist']);
    }

    /**
     * Hapus playlist
     */
    public function destroy($id)
    {
        $playlist = Playlist::findOrFail($id);

        if ($playlist->user_id !== Auth::id()) {
            abort(403);
        }

        $playlist->delete();

        return redirect()->route('dashboard')->with('success', 'Playlist dihapus.');
    }
}