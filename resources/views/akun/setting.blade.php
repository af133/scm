@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-lg">

    @if(session('status'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('status') }}
        </div>
    @endif

    <h2 class="text-xl font-semibold mb-4">Profil Saya</h2>

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full border rounded px-3 py-2">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1">Email</label>
            <input type="email" name="email" value="{{ $user->email }}"
                class="w-full border rounded px-3 py-2 bg-gray-100 cursor-not-allowed"
                readonly>
        </div>


        <div class="mb-4">
            <label class="block mb-1">Password Baru (Opsional)</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2">
            @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
        </div>

        <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Simpan</button>
    </form>
</div>
@endsection
