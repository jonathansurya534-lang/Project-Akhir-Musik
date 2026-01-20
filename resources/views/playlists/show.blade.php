@extends('layouts.app')

@section('content')
<div class="relative">
    {{-- Header Playlist --}}
    <div class="flex items-end gap-6 mb-8 mt-4">
        <div class="w-48 h-48 md:w-60 md:h-60 shadow-2xl flex-shrink-0 bg-gradient-to-br from-zinc-700 to-zinc-900 rounded-lg flex items-center justify-center overflow-hidden">
            @if(isset($playlist) && $playlist->songs->first())
                <img src="{{ asset('storage/' . $playlist->songs->first()->cover_path) }}" class="w-full h-full object-cover">
            @else
                <i class="fa-solid fa-music text-6xl text-white/20"></i>
            @endif
        </div>
        <div class="flex flex-col">
            <span class="text-xs font-bold uppercase tracking-wider">Playlist</span>
            <h1 class="text-5xl md:text-7xl font-black my-2 tracking-tight">
                {{ $playlist->name ?? $title ?? 'Koleksi' }}
            </h1>
            <div class="flex items-center gap-2 mt-4 text-sm font-medium">
                <span class="text-white">{{ Auth::user()->name }}</span>
                <span class="text-zinc-400">• {{ $songs->count() }} lagu</span>
            </div>
        </div>
    </div>

    {{-- Kontrol Utama --}}
    <div class="flex items-center gap-6 mb-8">
        <button class="w-14 h-14 bg-[#1db954] rounded-full flex items-center justify-center hover:scale-105 transition shadow-lg text-black">
            <i class="fa-solid fa-play text-2xl ml-1"></i>
        </button>
        <button class="text-zinc-400 hover:text-white transition text-3xl"><i class="fa-regular fa-heart"></i></button>
    </div>

    {{-- Tabel Lagu --}}
    <div class="w-full mb-20">
        {{-- Header Tabel --}}
        <div class="grid grid-cols-[16px_4fr_3fr_minmax(120px,1fr)] gap-4 px-4 py-2 border-b border-zinc-800 text-zinc-400 text-xs font-bold uppercase tracking-widest mb-4">
            <div>#</div>
            <div>Judul</div>
            <div>Album</div>
            <div class="text-right"><i class="fa-regular fa-clock text-lg"></i></div>
        </div>

        {{-- Loop Data Lagu --}}
        @forelse($songs as $index => $song)
        <div class="grid grid-cols-[16px_4fr_3fr_minmax(120px,1fr)] gap-4 px-4 py-3 rounded-md hover:bg-white/10 transition group items-center text-zinc-400 cursor-pointer"
             onclick="playMusic('{{ asset('storage/' . $song->file_path) }}', '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ asset('storage/' . $song->cover_path) }}', {{ $song->id }})">
            
            <div class="text-sm group-hover:text-white">{{ $index + 1 }}</div>
            
            <div class="flex items-center gap-3 overflow-hidden">
                <img src="{{ asset('storage/' . $song->cover_path) }}" class="w-10 h-10 rounded flex-shrink-0">
                <div class="flex flex-col min-w-0">
                    <span class="text-white font-medium truncate">{{ $song->title }}</span>
                    <span class="text-xs group-hover:text-white truncate">{{ $song->artist->name }}</span>
                </div>
            </div>

            <div class="text-sm truncate group-hover:text-white">{{ $song->album->title ?? 'Single' }}</div>

            <div class="flex items-center justify-end gap-6">
                <button onclick="event.stopPropagation(); handleLike({{ $song->id }}, this)" class="opacity-0 group-hover:opacity-100 transition hover:scale-110">
                    <i class="{{ Auth::user()->likedSongs()->where('song_id', $song->id)->exists() ? 'fa-solid text-[#1db954]' : 'fa-regular' }} fa-heart text-lg"></i>
                </button>
                <span class="text-sm tabular-nums">3:45</span>
                <button onclick="event.stopPropagation(); openCommentModal({{ $song->id }})" class="opacity-0 group-hover:opacity-100 transition hover:text-[#1db954]">
                    <i class="fa-regular fa-comment text-lg"></i>
                </button>
            </div>
        </div>
        @empty
        <div class="py-20 text-center text-zinc-500">
            <i class="fa-solid fa-music text-4xl mb-4 block opacity-20"></i>
            <p>Belum ada lagu di sini.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection