@extends('layouts.admin')

@section('content')
<div class="animate-fadeIn p-4">
    {{-- Header --}}
    <div class="flex justify-between items-end mb-8">
        <div>
            <h3 class="text-3xl font-bold text-white tracking-tight">Top Lagu Disukai</h3>
            <p class="text-gray-400 mt-2">Daftar peringkat lagu yang paling populer di kalangan pengguna.</p>
        </div>
        <div class="text-right hidden md:block">
            <span class="text-xs text-gray-500 uppercase tracking-widest font-semibold">Total Data</span>
            <p class="text-2xl font-bold text-green-500">{{ $popularSongs->count() }} Lagu</p>
        </div>
    </div>

    {{-- Table Container --}}
    <div class="bg-black/40 border border-gray-800 rounded-2xl overflow-hidden shadow-2xl backdrop-blur-sm">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-800/50 text-gray-400 text-[11px] uppercase tracking-[0.2em] font-black">
                    <th class="p-5 text-center w-20">Rank</th>
                    <th class="p-5">Informasi Lagu</th>
                    <th class="p-5">Artis</th>
                    <th class="p-5 text-center">Statistik</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                @forelse($popularSongs as $index => $song)
                <tr class="hover:bg-green-500/5 transition-all duration-300 group">
                    {{-- Peringkat --}}
                    <td class="p-5 text-center font-black">
                        @if($index == 0)
                            <span class="text-yellow-500 text-2xl">👑</span>
                        @elseif($index == 1)
                            <span class="text-gray-300 text-xl">🥈</span>
                        @elseif($index == 2)
                            <span class="text-orange-500 text-xl">🥉</span>
                        @else
                            <span class="text-gray-600 font-mono">{{ $index + 1 }}</span>
                        @endif
                    </td>

                    {{-- Info Lagu --}}
                    <td class="p-5">
                        <div class="flex items-center gap-4">
                            <div class="relative w-12 h-12 flex-shrink-0">
                                @if($song->cover_path)
                                    <img src="{{ asset('storage/' . $song->cover_path) }}" 
                                         class="w-full h-full object-cover rounded-lg shadow-md group-hover:scale-105 transition-transform"
                                         alt="Cover">
                                @else
                                    <div class="w-full h-full bg-gray-800 rounded-lg flex items-center justify-center text-gray-600">
                                        <i class="fa-solid fa-music"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-bold text-white group-hover:text-green-500 transition-colors">{{ $song->title }}</h4>
                                <p class="text-xs text-gray-500 mt-1 uppercase tracking-tighter">ID Lagu: #{{ $song->id }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Artis --}}
                    <td class="p-5">
                        <span class="text-gray-300 font-medium italic">
                            <i class="fa-solid fa-user-pen mr-2 text-gray-600"></i>{{ $song->artist->name ?? 'Unknown Artist' }}
                        </span>
                    </td>

                    {{-- Likes Count --}}
                    <td class="p-5 text-center">
                        <div class="inline-flex items-center gap-2 bg-green-500/10 border border-green-500/20 text-green-500 px-5 py-2 rounded-full font-black text-sm shadow-sm">
                            <i class="fa-solid fa-heart animate-pulse"></i> 
                            {{ number_format($song->likes_count) }}
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fa-solid fa-heart-crack text-6xl mb-4 text-gray-600"></i>
                            <p class="text-xl font-bold">Belum ada lagu yang disukai</p>
                            <p class="text-sm">Interaksi dari pengguna akan otomatis muncul di sini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection