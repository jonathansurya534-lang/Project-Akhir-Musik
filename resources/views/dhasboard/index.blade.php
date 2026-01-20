@extends('layouts.app')

@section('content')
<div class="main-wrapper">
    <div class="content-area">
        <div class="d-flex align-items-end gap-4 mb-4">
            <img src="{{ asset('storage/' . ($songs->first()->album->cover_image ?? 'default.jpg')) }}" 
                 style="width: 230px; height: 230px; box-shadow: 0 4px 60px rgba(0,0,0,.5);">
            <div>
                <span class="text-uppercase small fw-bold">Single</span>
                <h1 style="font-size: 6rem; font-weight: 900; margin: 0;">{{ $songs->first()->title ?? 'Pilih Lagu' }}</h1>
                <p class="mt-3 fw-bold">
                    {{ $songs->first()->album->artist->name ?? 'Artis' }} • 2024 • 1 song, 4 min 57 sec
                </p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-4 mb-4">
            <button class="btn btn-success rounded-circle p-3" style="width: 60px; height: 60px;">
                <i class="fa-solid fa-play fs-3"></i>
            </button>
            <i class="fa-solid fa-shuffle fs-4 text-secondary"></i>
            <i class="fa-solid fa-circle-plus fs-4 text-secondary"></i>
            <i class="fa-solid fa-ellipsis fs-4 text-secondary"></i>
        </div>

        <table class="song-table text-white">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Title</th>
                    <th>Plays</th>
                    <th width="100"><i class="fa-regular fa-clock"></i></th>
                </tr>
            </thead>
            <tbody>
                @foreach($songs as $index => $song)
                <tr>
                    <td class="text-secondary">{{ $index + 1 }}</td>
                    <td>
                        <div class="fw-bold">{{ $song->title }}</div>
                        <div class="small text-secondary">{{ $song->album->artist->name }}</div>
                    </td>
                    <td class="text-secondary">3,835,693</td>
                    <td class="text-secondary">4:57</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="now-playing-right">
        <div class="d-flex justify-content-between w-100 mb-3">
            <h6 class="fw-bold">Ropang</h6>
            <i class="fa-solid fa-xmark text-secondary"></i>
        </div>
        <img src="{{ asset('storage/' . ($songs->first()->album->cover_image ?? 'default.jpg')) }}" 
             class="img-fluid rounded-3 mb-3 shadow-lg">
        <div class="w-100">
            <h4 class="fw-bold mb-0">{{ $songs->first()->title ?? '-' }}</h4>
            <p class="text-secondary">{{ $songs->first()->album->artist->name ?? '-' }}</p>
        </div>
    </div>
</div>
@endsection