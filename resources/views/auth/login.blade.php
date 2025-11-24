@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-4 " style="background-image: url('https://assets.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/2022/09/14/962566729.jpg'); background-size: cover; background-position: center;">
        
        <div class="w-full max-w-sm md:max-w-md lg:max-w-lg">
            <div class="bg-white p-8 md:p-10 lg:p-12 rounded-xl shadow-2xl shadow-green-100/50 border border-green-50">
                <div class="text-center mb-8">
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-green-800 tracking-tight">LATANSA</h1>
                    <p class="text-sm text-gray-500 mt-1">Toko Bolu UMKM</p>
                </div>
                <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Masuk ke Akun Anda</h2>
                @if ($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-2 rounded-lg mb-4 text-sm" role="alert">
                        {{ $errors->first('email') ?? 'Terjadi kesalahan saat login.' }}
                    </div>
                @endif
                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            required 
                            value="{{ old('email') }}"
                            placeholder="example@example.com"
                            {{-- Input styling yang fokus pada warna green --}}
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-150 ease-in-out placeholder-gray-400"
                        >
                    </div>

                    {{-- Input Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Password
                        </label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            required 
                            placeholder="••••••••"
                            {{-- Input styling yang fokus pada warna green --}}
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-150 ease-in-out placeholder-gray-400"
                        >
                    </div>

                    

                    {{-- Tombol Login (Paling Menonjol) --}}
                    <div>
                        <button 
                            type="submit" 
                            {{-- Tombol dibuat lebih tebal di layar besar, dan diberi efek transisi hover --}}
                            class="w-full flex justify-center py-3 px-4 rounded-lg shadow-md text-lg font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-300 ease-in-out transform hover:scale-[1.01]"
                        >
                            Masuk
                        </button>
                    </div>
                </form>

              
            </div>
            
            {{-- Footer Minimalis --}}
            <div class="mt-8 text-center text-xs text-gray-400">
                &copy; 2025 Latansa. Hak Cipta Dilindungi.
            </div>
        </div>
    </div>
@endsection