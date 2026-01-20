@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[80vh] text-white px-4">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold mb-4 italic tracking-tighter">PILIH PAKET PREMIUM ANDA</h1>
        <p class="text-zinc-400">Dengarkan lagu kualitas tinggi tanpa iklan dan akses fitur eksklusif.</p>
    </div>

    {{-- Card Pricing --}}
    <div class="bg-zinc-900 border border-green-500/30 p-8 rounded-3xl max-w-sm w-full shadow-[0_20px_50px_rgba(0,0,0,0.5)] relative overflow-hidden group">
        {{-- Efek Cahaya --}}
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-green-500/10 rounded-full blur-3xl group-hover:bg-green-500/20 transition-all"></div>

        <div class="flex justify-between items-start mb-6 relative z-10">
            <div>
                <h2 class="text-2xl font-black text-green-500 italic">INDIVIDUAL</h2>
                <p class="text-sm text-zinc-400">Gratis 1 bulan pertama</p>
            </div>
            <span class="bg-green-500 text-black text-[10px] font-black px-2 py-1 rounded-md">PROMO</span>
        </div>

        <ul class="space-y-4 mb-8 relative z-10">
            <li class="flex items-center gap-3 text-sm">
                <i class="fa-solid fa-circle-check text-green-500"></i> 
                <span>Putar lagu penuh tanpa batas</span>
            </li>
            <li class="flex items-center gap-3 text-sm">
                <i class="fa-solid fa-circle-check text-green-500"></i> 
                <span>Bebas gangguan iklan</span>
            </li>
            <li class="flex items-center gap-3 text-sm">
                <i class="fa-solid fa-circle-check text-green-500"></i> 
                <span>Kualitas Audio High-End (320kbps)</span>
            </li>
            <li class="flex items-center gap-3 text-sm">
                <i class="fa-solid fa-circle-check text-green-500"></i> 
                <span>Akses lagu eksklusif label Premium</span>
            </li>
        </ul>

        <div class="text-4xl font-black mb-6 relative z-10">
            Rp 49.990 <span class="text-xs font-medium text-zinc-500 tracking-normal uppercase">/ bulan</span>
        </div>

        {{-- Form Proses Upgrade --}}
        <form action="{{ route('premium.process') }}" method="POST" class="relative z-10">
            @csrf
            <button type="submit" class="w-full bg-green-500 text-black font-black py-4 rounded-full hover:bg-green-400 hover:scale-[1.02] active:scale-95 transition-all duration-300 shadow-lg shadow-green-500/20">
                BERLANGGANAN SEKARANG
            </button>
        </form>

        <p class="text-[10px] text-zinc-500 mt-6 text-center leading-relaxed">
            Syarat dan ketentuan berlaku. Batalkan kapan saja melalui pengaturan akun.
        </p>
    </div>

    <a href="{{ route('dashboard') }}" class="mt-8 text-zinc-500 hover:text-white text-sm font-bold transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Dashboard
    </a>
</div>
@endsection