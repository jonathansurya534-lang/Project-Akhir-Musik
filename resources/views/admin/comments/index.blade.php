@extends('layouts.admin') {{-- Sesuaikan dengan nama layout adminmu --}}

@section('content')
<div class="p-6">
    <h2 class="text-3xl font-bold text-green-500 mb-6">Komentar User</h2>

    <div class="bg-[#181818] rounded-lg overflow-hidden shadow-xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-black text-xs font-bold uppercase tracking-wider text-gray-400 border-b border-zinc-800">
                    <th class="px-6 py-4">USER</th>
                    <th class="px-6 py-4">LAGU</th>
                    <th class="px-6 py-4">KOMENTAR</th>
                    <th class="px-6 py-4">AKSI</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-zinc-800">
                @forelse($comments as $comment)
                <tr class="hover:bg-[#282828] transition">
                    <td class="px-6 py-4 font-bold uppercase">{{ $comment->user->name }}</td>
                    <td class="px-6 py-4 text-green-500 font-medium uppercase">{{ $comment->song->title }}</td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $comment->content }} {{-- Ini adalah kuncinya! --}}
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline italic" onclick="return confirm('Hapus komentar ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">Belum ada komentar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection