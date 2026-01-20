<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtistController extends Controller
{
    // 📄 LIST ARTIST
    public function index()
    {
        $artists = Artist::latest()->paginate(10);
        return view('admin.artists.index', compact('artists'));
    }

    // ➕ FORM TAMBAH ARTIST
    public function create()
    {
        return view('admin.artists.create');
    }

    // 💾 SIMPAN ARTIST
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'genre' => 'nullable|string|max:100',
            'bio'   => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photo = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('artists', 'public');
        }

        Artist::create([
            'name'  => $request->name,
            'genre' => $request->genre,
            'bio'   => $request->bio,
            'photo' => $photo,
        ]);

        return redirect()->route('admin.artists.index')
            ->with('success', 'Artist berhasil ditambahkan');
    }

    // ✏️ FORM EDIT
    public function edit($id)
    {
        $artist = Artist::findOrFail($id);
        return view('admin.artists.edit', compact('artist'));
    }

    // 🔄 UPDATE ARTIST
    public function update(Request $request, $id)
    {
        $artist = Artist::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'genre' => 'nullable|string|max:100',
            'bio'   => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($artist->photo) {
                Storage::disk('public')->delete($artist->photo);
            }
            $artist->photo = $request->file('photo')->store('artists', 'public');
        }

        $artist->update([
            'name'  => $request->name,
            'genre' => $request->genre,
            'bio'   => $request->bio,
        ]);

        return redirect()->route('admin.artists.index')
            ->with('success', 'Artist berhasil diperbarui');
    }

    // 🗑️ HAPUS ARTIST
    public function destroy($id)
    {
        $artist = Artist::findOrFail($id);

        if ($artist->photo) {
            Storage::disk('public')->delete($artist->photo);
        }

        $artist->delete();

        return back()->with('success', 'Artist berhasil dihapus');
    }
}
