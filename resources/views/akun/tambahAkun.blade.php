@extends('layouts.app')
@section('content')
@if (session('success'))
    <div class="mb-4 p-4 text-sm font-semibold text-green-800 bg-green-100 rounded-lg dark:bg-green-700 dark:text-green-50" role="alert">
        {{ session('success') }}
    </div>
@endif
<form action="{{ route('akun.store') }}" method="POST" class="space-y-6">
    @csrf

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap</label>
        <input type="text" name="name" id="name" required 
               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-white" 
               placeholder="Masukkan nama pengguna">
        @error('name')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
        <input type="email" name="email" id="email" required 
               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-white" 
               placeholder="Contoh: user@domain.com">
        @error('email')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
        <input type="password" name="password" id="password" required 
               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-white" 
               placeholder="Minimal 8 karakter">
        @error('password')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <input type="hidden" name="role" value="pegawai">
    
    <div class="bg-green-50 dark:bg-green-900/20 p-3 rounded-lg border border-green-300 dark:border-green-700">
        <p class="text-sm text-green-800 dark:text-green-300">
            Hak Akses (Role) untuk akun ini telah diatur secara otomatis sebagai: 
            <span class="font-bold">Pegawai</span>
        </p>
    </div>

    <div class="pt-4">
        <button type="submit" 
                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-md text-base font-medium text-white 
                       bg-green-600 hover:bg-green-700 
                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 
                       transition duration-150 ease-in-out">
            Simpan Akun
        </button>
    </div>
</form>
@endsection