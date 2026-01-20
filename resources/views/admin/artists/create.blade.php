@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">

    <h2 class="text-3xl font-bold mb-6 text-green-500">
        Tambah Profil Artis
    </h2>

    <form 
        action="{{ route('admin.artists.store') }}" 
        method="POST" 
        enctype="multipart/form-data"
        class="bg-gray-800 p-8 rounded-xl border border-gray-700"
    >
        @csrf

        <!-- Nama Artis -->
        <div class="mb-6">
            <label class="block text-gray-400 mb-2">
                Nama Artis
            </label>
            <input 
                type="text" 
                name="name" 
                class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-white focus:border-green-500 outline-none"
                placeholder="Nama penyanyi atau band"
                required
            >
        </div>

        <!-- Biografi -->
        <div class="mb-6">
            <label class="block text-gray-400 mb-2">
                Biografi
            </label>
            <textarea 
                name="bio" 
                rows="4"
                class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-white focus:border-green-500 outline-none"
                placeholder="Ceritakan sedikit tentang artis ini..."
            ></textarea>
        </div>

        <!-- Tombol -->
        <div class="flex gap-4">
            <button 
                type="submit"
                class="flex-1 bg-green-500 hover:bg-green-600 text-black font-bold py-3 rounded-lg transition"
            >
                Simpan Profil Artis
            </button>

            <a 
                href="{{ route('admin.artists.index') }}"
                class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 rounded-lg transition text-center"
            >
                Batal
            </a>
        </div>

    </form>
</div>
@endsection
