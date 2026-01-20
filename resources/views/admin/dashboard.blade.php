@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-8">Dashboard Admin</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="bg-zinc-800 p-6 rounded-xl">
        <p class="text-gray-400">Total Users</p>
        <h2 class="text-4xl font-bold">{{ $total_users }}</h2> 
    </div>

    <div class="bg-zinc-800 p-6 rounded-xl">
        <p class="text-gray-400">Total Songs</p>
        <h2 class="text-4xl font-bold">{{ $total_songs }}</h2>
    </div>

    <div class="bg-zinc-800 p-6 rounded-xl">
        <p class="text-gray-400">Playlists</p>
        <h2 class="text-4xl font-bold">{{ $total_playlists }}</h2>
    </div>

    <div class="bg-zinc-800 p-6 rounded-xl">
        <p class="text-gray-400">Total Likes</p>
        <h2 class="text-4xl font-bold text-pink-500">{{ $total_likes }}</h2>
    </div>
</div>

<div class="mt-10">
    <h2 class="text-xl font-semibold mb-4 text-green-500">Recent Users (Data Nyata)</h2>

    <div class="bg-zinc-900 rounded-xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-zinc-800">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent_users as $user)
                <tr class="border-t border-zinc-800">
                    <td class="p-4">{{ $user->name }}</td>
                    <td class="p-4 text-gray-400">{{ $user->email }}</td>
                    <td class="p-4 {{ $user->role === 'admin' ? 'text-red-400' : 'text-green-400' }}">
                        {{ ucfirst($user->role) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-4 text-center text-gray-500 italic">Belum ada user terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection