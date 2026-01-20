@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-white">Daftar Artis</h1>
    <a href="{{ route('admin.artists.create') }}" class="bg-green-500 hover:bg-green-600 text-black px-4 py-2 rounded-lg font-bold transition">
        + Tambah Artis
    </a>
</div>

{{-- Pesan Sukses --}}
@if(session('success'))
    <div class="bg-green-500 text-black p-4 rounded-lg mb-6 font-bold">
        {{ session('success') }}
    </div>
@endif

<div class="bg-zinc-800 rounded-xl overflow-hidden border border-zinc-700">
    <table class="w-full text-left">
        <thead class="bg-zinc-900 text-gray-400 uppercase text-sm">
            <tr>
                <th class="p-4">Nama Artis</th>
                <th class="p-4">Bio</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-200">
            @forelse($artists as $artist)
            <tr class="border-t border-zinc-700 hover:bg-zinc-700/50 transition">
                <td class="p-4 font-bold">{{ $artist->name }}</td>
                <td class="p-4 text-gray-400">
                    {{ $artist->bio ? Str::limit($artist->bio, 50) : '-' }}
                </td>
                <td class="p-4 text-center">
                    <div class="flex justify-center items-center gap-4">
                        {{-- Tombol Hapus --}}
                        <form action="{{ route('admin.artists.destroy', $artist->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artis ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-400 font-bold flex items-center gap-1 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="p-10 text-center text-gray-500 italic">Belum ada artis di database.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection