@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center h-[80vh]">
    <div class="bg-[#181818] p-8 rounded-lg shadow-xl w-full max-w-md">
        <h2 class="text-white text-2xl font-bold mb-6">Buat Playlist Baru</h2>
        
        <form action="{{ route('playlists.store') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-zinc-400 text-xs font-bold uppercase mb-2">Nama Playlist</label>
                <input type="text" name="name" required autofocus
                    class="w-full bg-[#3e3e3e] border-none text-white p-3 rounded focus:ring-2 focus:ring-white outline-none"
                    placeholder="Contoh: Lagu Senja">
            </div>
            
            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('dashboard') }}" class="text-white font-bold text-sm hover:underline">Batal</a>
                <button type="submit" class="bg-[#1db954] text-black px-8 py-3 rounded-full font-bold hover:scale-105 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection