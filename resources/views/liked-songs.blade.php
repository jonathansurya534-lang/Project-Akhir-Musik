@extends('layouts.app')

@section('content')
<div class="h-full bg-gradient-to-b from-[#2e2e2e] to-[#121212] overflow-y-auto">
    {{-- Header --}}
    <div class="flex items-end gap-6 p-8 pb-6">
        <div class="w-48 h-48 shadow-[0_8px_24px_rgba(0,0,0,0.5)] bg-gradient-to-br from-[#450af5] to-[#c4efd9] flex items-center justify-center rounded">
            <i class="fa-solid fa-heart text-7xl text-white"></i>
        </div>
        <div>
            <p class="text-xs font-bold uppercase text-white">Playlist</p>
            <h1 class="text-8xl font-black text-white mt-2 mb-4 tracking-tighter">Lagu yang Disukai</h1>
            <div class="flex items-center gap-1 text-sm font-bold text-white">
                <span>{{ Auth::user()->name }}</span>
                <span class="text-zinc-300 before:content-['•'] before:mr-1 uppercase">{{ count($songs) }} lagu</span>
            </div>
        </div>
    </div>

    {{-- Tabel Lagu --}}
    <div class="px-8 pb-20">
        <table class="w-full text-left border-separate border-spacing-y-0">
            <thead>
                <tr class="text-zinc-400 text-sm border-b border-white/10">
                    <th class="pb-3 pl-4 font-normal w-12 border-b border-white/10">#</th>
                    <th class="pb-3 font-normal border-b border-white/10">Judul</th>
                    <th class="pb-3 font-normal border-b border-white/10 hidden md:table-cell">Artis</th>
                    <th class="pb-3 pr-8 text-right font-normal border-b border-white/10"><i class="fa-regular fa-clock"></i></th>
                </tr>
            </thead>
            <tbody>
                <tr class="h-4"></tr> {{-- Spacer --}}
                @foreach($songs as $index => $song)
                <tr class="group hover:bg-white/10 transition-colors duration-200">
                    <td class="py-2 pl-4 text-zinc-400 rounded-l-md">{{ $index + 1 }}</td>
                    <td class="py-2">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('storage/'.$song->cover_path) }}" class="w-10 h-10 shadow-lg">
                            <div>
                                <div class="text-white font-medium cursor-pointer hover:underline" 
                                     onclick="handlePlay('{{ $song->file_path }}', {{ $song->is_premium_only }}, {{ $song->id }}, '{{ $song->title }}', '{{ $song->artist->name }}', '{{ asset('storage/'.$song->cover_path) }}')">
                                    {{ $song->title }}
                                </div>
                                <div class="text-zinc-400 text-sm md:hidden">{{ $song->artist->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-2 text-zinc-400 text-sm hidden md:table-cell">{{ $song->artist->name }}</td>
                    <td class="py-2 pr-8 text-right text-zinc-400 rounded-r-md">
                        <button onclick="handleLike({{ $song->id }}, this)" class="mr-4 opacity-0 group-hover:opacity-100 transition">
                            <i class="fa-solid fa-heart text-[#1db954]"></i>
                        </button>
                        3:45
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection