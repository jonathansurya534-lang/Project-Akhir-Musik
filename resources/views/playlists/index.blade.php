@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white fw-bold">Playlist Saya</h2>
        <a href="{{ route('playlists.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="fas fa-plus me-2"></i> Buat Playlist Baru
        </a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4">
        @forelse($playlists as $pl)
        <div class="col">
            <div class="card h-100 bg-dark border-0 shadow-sm hover-card">
                <a href="{{ route('playlists.show', $pl->id) }}" class="text-decoration-none">
                    <div class="p-3">
                        @if($pl->cover_path)
                            <img src="{{ asset('storage/' . $pl->cover_path) }}" class="card-img-top rounded shadow" alt="cover">
                        @else
                            <div class="ratio ratio-1x1 bg-secondary rounded d-flex align-items-center justify-content-center shadow">
                                <i class="fas fa-music fa-3x text-white-50"></i>
                            </div>
                        @endif
                    </div>
                    <div class="card-body pt-0">
                        <h5 class="card-title text-white text-truncate mb-1">{{ $pl->name }}</h5>
                        <p class="card-text text-secondary small">{{ $pl->songs->count() }} Lagu</p>
                    </div>
                </a>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-secondary">Kamu belum punya playlist.</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    .hover-card:hover { background-color: #282828 !important; transition: 0.3s; }
</style>
@endsection
