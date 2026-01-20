@extends('layouts.app')

@section('content')
<div class="relative min-h-screen text-white pb-32">
    <div class="absolute inset-0 bg-gradient-to-b from-indigo-900/40 via-[#121212] to-[#121212] pointer-events-none h-[500px]"></div>

    <div class="relative p-8">
        {{-- HERO SECTION --}}
        <header class="mb-12 flex flex-col md:flex-row justify-between items-end gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-[10px] font-black uppercase tracking-[0.2em] text-indigo-400 border border-white/5">
                        Streaming Now
                    </span>
                </div>
                <h1 class="text-5xl md:text-6xl font-black tracking-tighter leading-none">
                    Selamat Datang, <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-zinc-500">{{ Auth::user()->name }}</span>
                </h1>
                <p class="text-zinc-400 text-lg font-medium max-w-xl italic">"Musik adalah bahasa universal yang tidak butuh diterjemahkan."</p>
            </div>

            <div class="flex flex-col items-end gap-4">
                @if(!Auth::user()->is_premium)
                    <a href="{{ route('premium.upgrade') }}" class="group relative flex items-center gap-3 bg-white text-black px-8 py-4 rounded-full font-black hover:scale-105 transition-all duration-300 shadow-[0_10px_30px_rgba(255,255,255,0.15)]">
                        <i class="fa-solid fa-bolt-lightning animate-pulse"></i>
                        DAPATKAN PREMIUM
                    </a>
                @else
                    <div class="group flex items-center gap-3 bg-gradient-to-r from-yellow-500 to-amber-600 px-8 py-4 rounded-full shadow-[0_10px_20px_rgba(245,158,11,0.2)] border border-yellow-400/20">
                        <i class="fa-solid fa-crown text-black animate-bounce"></i>
                        <span class="text-black font-black uppercase tracking-widest text-sm">Premium Member</span>
                    </div>
                @endif
            </div>
        </header>

        {{-- INFO TIERS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            <div class="bg-white/5 backdrop-blur-xl p-6 rounded-3xl border border-white/10 hover:bg-white/10 transition group">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:rotate-12 transition-transform duration-500">
                        <i class="fa-solid fa-wave-square text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-zinc-500 text-xs font-black uppercase tracking-widest">Kualitas Audio</p>
                        <p class="font-bold text-xl {{ Auth::user()->is_premium ? 'text-green-400' : 'text-zinc-300' }}">
                            {{ Auth::user()->is_premium ? '320 kbps Ultra HQ' : '128 kbps Standard' }}
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white/5 backdrop-blur-xl p-6 rounded-3xl border border-white/10 hover:bg-white/10 transition group">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 bg-emerald-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:rotate-12 transition-transform duration-500">
                        <i class="fa-solid fa-shield-heart text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-zinc-500 text-xs font-black uppercase tracking-widest">Iklan</p>
                        <p class="font-bold text-xl {{ Auth::user()->is_premium ? 'text-green-400' : 'text-zinc-300' }}">
                            {{ Auth::user()->is_premium ? 'Bebas Gangguan' : 'Didukung Iklan' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white/5 backdrop-blur-xl p-6 rounded-3xl border border-white/10 hover:bg-white/10 transition group">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 bg-rose-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:rotate-12 transition-transform duration-500">
                        <i class="fa-solid fa-cloud-arrow-down text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-zinc-500 text-xs font-black uppercase tracking-widest">Offline Mode</p>
                        <p class="font-bold text-xl {{ Auth::user()->is_premium ? 'text-green-400' : 'text-zinc-300' }}">
                            {{ Auth::user()->is_premium ? 'Tersedia' : 'Hanya Online' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT: SONGS --}}
        <section>
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-4">
                    <h2 class="text-3xl font-black tracking-tight">Koleksi Lagu</h2>
                    <div class="h-[2px] w-20 bg-indigo-500 hidden md:block"></div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 xl:grid-cols-6 gap-8">
                @foreach($songs as $song)
                <div class="group relative bg-white/[0.03] backdrop-blur-sm p-5 rounded-[2rem] hover:bg-white/[0.08] transition-all duration-500 transform hover:-translate-y-3 border border-transparent hover:border-white/10">
                    <div class="relative mb-5 aspect-square overflow-hidden rounded-[1.5rem] shadow-2xl">
                        {{-- Efek Grayscale untuk Lagu Premium yang Terkunci --}}
                        <img src="{{ asset('storage/' . $song->cover_image) }}" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 {{ $song->is_premium_only && !Auth::user()->is_premium ? 'grayscale brightness-50' : '' }}">
                        
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-center justify-center backdrop-blur-[2px]">
                            @if($song->is_premium_only && !Auth::user()->is_premium)
                                {{-- Ikon Gembok untuk Free User --}}
                                <button onclick="showPremiumAlert()" class="bg-white/20 w-16 h-16 rounded-full flex items-center justify-center backdrop-blur-md border border-white/30 shadow-2xl">
                                    <i class="fa-solid fa-lock text-yellow-500 text-2xl"></i>
                                </button>
                            @else
                                {{-- Tombol Play Normal --}}
                                <button 
                                    onclick="handlePlayLogic('{{ asset('storage/' . $song->file_path) }}', '{{ $song->title }}', '{{ $song->artist->name ?? 'Unknown' }}', '{{ asset('storage/' . $song->cover_image) }}', '{{ $song->id }}')"
                                    class="bg-[#1db954] w-16 h-16 rounded-full flex items-center justify-center shadow-[0_10px_20px_rgba(29,185,84,0.4)] transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 hover:scale-110 active:scale-95"
                                >
                                    <i class="fa-solid fa-play text-black text-2xl ml-1"></i>
                                </button>
                            @endif
                        </div>

                        {{-- Badge Label --}}
                        @if($song->is_premium_only)
                            <div class="absolute top-3 right-3 bg-yellow-500 text-black px-3 py-1 rounded-full flex items-center gap-1.5 shadow-lg">
                                <i class="fa-solid fa-crown text-[8px]"></i>
                                <span class="text-[9px] font-black uppercase tracking-tighter">Premium</span>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-1 px-1">
                        <h3 class="font-black truncate text-lg group-hover:text-indigo-400 transition-colors">{{ $song->title }}</h3>
                        <p class="text-sm text-zinc-500 font-bold truncate group-hover:text-zinc-300">{{ $song->artist->name ?? 'Unknown Artist' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    </div>
</div>

<script>
    const isPremiumUser = {{ Auth::user()->is_premium ? 'true' : 'false' }};

    function showPremiumAlert() {
        Swal.fire({
            title: 'Konten Eksklusif!',
            text: 'Lagu ini hanya tersedia untuk anggota Premium. Nikmati kualitas 320kbps dan bebas iklan sekarang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Upgrade ke Premium',
            cancelButtonText: 'Nanti Saja',
            confirmButtonColor: '#1db954',
            cancelButtonColor: '#333',
            background: '#181818',
            color: '#fff',
            customClass: {
                popup: 'rounded-[2rem] border border-white/10 shadow-2xl',
                confirmButton: 'rounded-full font-bold px-6',
                cancelButton: 'rounded-full font-bold px-6'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('premium.upgrade') }}";
            }
        });
    }

    function handlePlayLogic(url, title, artist, img, id) {
        if (typeof playMusic === "function") {
            playMusic(url, title, artist, img, id);
        }
    }
</script>
@endsection