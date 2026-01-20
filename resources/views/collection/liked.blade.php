@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        {{-- Header Liked Songs --}}
        <div class="col-12 mb-4">
            <div class="d-flex align-items-end p-4 rounded shadow-lg" 
                 style="background: linear-gradient(to bottom, #5038a0, #121212);">
                <div class="me-4 shadow-lg">
                    <div class="bg-gradient-to-br from-indigo-700 to-blue-300 rounded d-flex align-items-center justify-content-center shadow" style="width: 232px; height: 232px;">
                        <i class="fas fa-heart fa-5x text-white"></i>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <h6 class="text-uppercase mb-1 fw-bold text-white-50" style="font-size: 0.75rem; letter-spacing: 1px;">Playlist</h6>
                    <h1 class="display-3 fw-black mb-3 text-white" style="letter-spacing: -2px;">Lagu Disukai</h1>
                    <div class="d-flex align-items-center text-white">
                        <span class="fw-bold me-2">{{ Auth::user()->name }}</span>
                        <span class="text-white-50">• {{ $songs->count() }} lagu</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Daftar Lagu --}}
        <div class="col-12">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-5">
                    <thead class="text-secondary border-secondary">
                        <tr class="text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">
                            <th class="ps-4" style="width: 50px;">#</th>
                            <th>Judul</th>
                            <th>Album</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($songs as $index => $song)
                            @php
                                $filePath = asset('storage/' . $song->file_path);
                                $coverPath = asset('storage/' . $song->cover_path);
                                $title = addslashes($song->title);
                                $artist = addslashes($song->artist->name ?? 'Unknown');
                            @endphp
                            <tr class="align-middle border-transparent">
                                <td class="ps-4 text-secondary">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $coverPath }}" class="rounded me-3" width="40" height="40" style="object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-white cursor-pointer hover:underline"
                                                 onclick="playMusic('{{ $filePath }}', '{{ $title }}', '{{ $artist }}', '{{ $coverPath }}', {{ $song->id }})">
                                                {{ $song->title }}
                                            </div>
                                            <div class="text-secondary small">{{ $song->artist->name ?? 'Unknown Artist' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-secondary small">{{ $song->album->name ?? '-' }}</td>
                                <td class="text-end pe-4">
                                    {{-- Tombol untuk menghapus dari Like --}}
                                    <button onclick="handleLike({{ $song->id }}, this)" class="btn btn-link text-success p-0">
                                        <i class="fa-solid fa-heart"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-secondary mb-3"><i class="fas fa-heart fa-3x"></i></div>
                                    <h5 class="text-white">Lagu yang Anda sukai akan muncul di sini</h5>
                                    <a href="{{ route('dashboard') }}" class="btn btn-light rounded-pill px-4 fw-bold mt-3">Cari Lagu</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection