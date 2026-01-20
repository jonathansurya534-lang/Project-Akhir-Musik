@extends('layouts.guest')

@section('content')
    <h2 class="text-2xl font-bold text-center mb-6">Login Musicfy</h2>
    
    @if ($errors->any())
        <div class="mb-4 p-2 bg-red-100 border border-red-400 text-red-700 rounded text-sm">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border @error('email') border-red-500 @enderror">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" required 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border @error('password') border-red-500 @enderror">
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 font-bold">
            Masuk
        </button>
        
        <p class="mt-4 text-center text-sm">
            Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600">Daftar di sini</a>
        </p>
    </form>
@endsection