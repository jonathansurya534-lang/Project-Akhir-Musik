@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-[#1e1e1e] to-[#121212] text-white p-8 pb-32">
    
    {{-- Header Section --}}
    <div class="flex justify-between items-end mb-8">
        <div>
            <h1 class="text-4xl font-black tracking-tight text-white drop-shadow-md">
                Selamat Datang, <span class="text-[#1ed760]">{{ Auth::user()->name }}</span>
            </h1>
            <p class="text-zinc-400 mt-2 font-medium flex items-center">
                <i class="fa-solid fa-circle-play mr-2 text-[#1ed760]"></i>
                Dengarkan musik favoritmu tanpa gangguan.
            </p>
        </div>

        {{-- Status Akun --}}
        <div class="hidden md:flex items-center space-x-3 bg-white/5 border border-white/10 p-2 px-4 rounded-2xl backdrop-blur-md shadow-lg">
            @if(Auth::user()->membership === 'premium')
                <div class="flex items-center text-yellow-500 font-black text-xs tracking-[0.2em]">
                    <span class="mr-2 text-base">✨</span> PREMIUM MEMBER
                </div>
            @else
                <div class="flex items-center text-zinc-400 font-bold text-xs tracking-widest uppercase">
                    Free Plan
                </div>
            @endif
        </div>
    </div>

    {{-- Banner Premium (Hanya untuk User Free) --}}
    @if(Auth::user()->membership !== 'premium')
    <div class="relative overflow-hidden bg-gradient-to-br from-[#1ed760] via-[#1db954] to-[#14833b] rounded-3xl p-10 mb-12 shadow-[0_20px_50px_rgba(30,215,96,0.3)] group">
        <div class="relative z-10 max-w-2xl">
            <span class="bg-black/20 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-[0.2em] mb-4 inline-block">Penawaran Terbatas</span>
            <h2 class="text-4xl md:text-5xl font-black mb-4 leading-tight italic tracking-tighter text-white">
                TINGKATKAN <br> PENGALAMANMU!
            </h2>
            <p class="text-white/90 mb-8 font-semibold text-lg max-w-md leading-relaxed">
                Buka kualitas audio tertinggi <span class="text-black font-extrabold uppercase">320kbps</span>, download lagu, dan nikmati musik tanpa iklan.
            </p>
            <a href="{{ route('premium.upgrade') }}" class="inline-flex items-center bg-white text-black px-10 py-4 rounded-full font-black hover:scale-105 active:scale-95 transition-all duration-300 shadow-2xl">
                COBA PREMIUM SEKARANG
                <i class="fa-solid fa-arrow-right ml-3"></i>
            </a>
        </div>
        
        <div class="absolute -right-10 -bottom-10 opacity-20 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-1000">
            <i class="fa-solid fa-crown text-[250px] text-black"></i>
        </div>
        <div class="absolute top-0 right-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>
    @endif

    {{-- Section: Lagu Premium Eksklusif --}}
    @if(Auth::user()->membership === 'premium' && isset($premiumSongs) && count($premiumSongs) > 0)
    <div class="mb-12">
        <div class="flex items-center mb-6">
            <i class="fa-solid fa-star text-yellow-500 mr-3 text-2xl"></i>
            <h2 class="text-2xl font-bold tracking-tight uppercase italic">Eksklusif Untukmu</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-8 text-center">
            @foreach($premiumSongs as $pSong)
            <div class="group cursor-pointer" onclick="handlePlay('{{ $pSong->file_path }}', 1, {{ $pSong->id }}, '{{ addslashes($pSong->title) }}', '{{ addslashes($pSong->artist->name) }}', '{{ $pSong->cover_path }}')">
                <div class="relative aspect-square mb-3 overflow-hidden rounded-full border-4 border-yellow-500/30 group-hover:border-yellow-500 transition-all duration-500 shadow-2xl">
                    <img src="{{ asset('storage/' . $pSong->cover_path) }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-yellow-500/20 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-all">
                        <i class="fa-solid fa-play text-white text-3xl"></i>
                    </div>
                </div>
                <h4 class="font-bold text-sm truncate">{{ $pSong->title }}</h4>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Daftar Lagu Terbaru --}}
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold tracking-tight border-b-2 border-[#1ed760] pb-2">Lagu Terbaru</h2>
        <a href="#" class="group text-zinc-400 text-sm font-bold hover:text-white transition flex items-center">
            Tampilkan semua 
            <i class="fa-solid fa-chevron-right ml-2 group-hover:translate-x-1 transition-transform"></i>
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-8">
        @forelse($songs as $song)
        <div class="bg-[#181818]/60 p-5 rounded-2xl hover:bg-[#282828] transition-all duration-500 group relative border border-white/5 hover:border-white/10 shadow-2xl">
            
            <div class="relative aspect-square mb-5 overflow-hidden rounded-xl shadow-lg">
                <img src="{{ asset('storage/' . $song->cover_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                    <button 
                        onclick="handlePlay(
                            '{{ $song->file_path }}', 
                            {{ $song->is_premium_only ? 1 : 0 }}, 
                            {{ $song->id }}, 
                            '{{ addslashes($song->title) }}', 
                            '{{ addslashes($song->artist->name) }}', 
                            '{{ $song->cover_path }}'
                        )"
                        class="w-14 h-14 bg-[#1ed760] text-black rounded-full flex items-center justify-center shadow-[0_10px_30px_rgba(30,215,96,0.5)] transform translate-y-6 group-hover:translate-y-0 transition-all duration-500 hover:scale-110 active:scale-90">
                        
                        @if($song->is_premium_only && Auth::user()->membership !== 'premium')
                            <i class="fa-solid fa-lock text-xl"></i>
                        @else
                            <i class="fa-solid fa-play text-xl ml-1"></i>
                        @endif
                    </button>
                </div>

                @if($song->is_premium_only)
                <div class="absolute top-3 left-3 px-3 py-1 bg-gradient-to-r from-yellow-400 to-yellow-600 text-black text-[9px] font-black rounded-md shadow-lg flex items-center">
                    <i class="fa-solid fa-crown mr-1"></i> PREMIUM
                </div>
                @endif
            </div>

            <h3 class="font-bold text-white truncate group-hover:text-[#1ed760] transition-colors duration-300 mb-1">{{ $song->title }}</h3>
            <p class="text-zinc-500 text-xs font-bold truncate uppercase tracking-tighter">{{ $song->artist->name }}</p>

            <div class="flex items-center mt-5 pt-4 border-t border-white/5 justify-between opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                @php 
                    $isLiked = $song->interactions->where('user_id', Auth::id())->where('is_liked', true)->first();
                @endphp
                <button onclick="handleLike({{ $song->id }}, this)" class="focus:outline-none transform hover:scale-110 transition active:scale-90">
                    <i class="{{ $isLiked ? 'fa-solid text-red-500' : 'fa-regular text-zinc-500 hover:text-red-500' }} fa-heart"></i>
                </button>
                
                <button class="text-zinc-500 hover:text-white transition-colors"><i class="fa-solid fa-ellipsis"></i></button>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center opacity-30">
            <i class="fa-solid fa-music text-6xl mb-4"></i>
            <p class="text-lg font-bold">Musik belum tersedia</p>
        </div>
        @endforelse
    </div>
</div>

<script>
    // FUNGSI PLAY LAGU
    function handlePlay(filePath, isPremium, id, title, artist, coverPath) {
        const userMembership = "{{ Auth::user()->membership }}";

        // Cek apakah lagu premium dan user bukan premium
        if (isPremium === 1 && userMembership !== 'premium') {
            alert('Ups! Lagu ini khusus untuk member Premium. Silakan upgrade akun Anda!');
            window.location.href = "{{ route('premium.upgrade') }}";
            return;
        }

        // Jika fungsi playMusic tersedia di layout utama (Audio Player)
        if (typeof playMusic === 'function') {
            playMusic(filePath, title, artist, coverPath);
        } else {
            console.error('Audio player function not found in layout.');
        }
    }

    // FUNGSI LIKE AJAX
    function handleLike(songId, btn) {
        const icon = btn.querySelector('i');
        
        fetch(`/songs/${songId}/like`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'liked') {
                icon.classList.replace('fa-regular', 'fa-solid');
                icon.classList.add('text-red-500');
            } else {
                icon.classList.replace('fa-solid', 'fa-regular');
                icon.classList.remove('text-red-500');
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>

<style>
    .backdrop-blur-md { backdrop-filter: blur(12px); }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    .group:hover .fa-crown { animation: float 3s ease-in-out infinite; }

    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #121212; }
    ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #444; }
</style>
@endsection