@extends('layouts.app')
@section('content')
<div class="container mx-auto p-4 max-w-xl">

    <h1 class="text-3xl font-bold mb-6">Tambah Gaji Pegawai</h1>

    {{-- Error --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('gaji.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-lg space-y-4">
        @csrf

        {{-- Pilih Pegawai --}}
        <div>
            <label class="block mb-1 font-semibold">Pegawai</label>
            <select name="id_pegawai" class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-green-500 focus:border-green-500">
                <option value="">-- Pilih Pegawai --</option>
                @foreach ($pegawai as $p)
                    <option value="{{ $p->id }}" {{ old('id_pegawai') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal Gaji --}}
        <div>
            <label class="block mb-1 font-semibold">Tanggal Gaji</label>
            <input type="date" name="tanggal_input" 
                   class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-green-500 focus:border-green-500"
                   value="{{ old('tanggal_input', date('Y-m-d')) }}">
        </div>

        {{-- Jumlah Gaji --}}
        <div>
            <label class="block mb-1 font-semibold">Jumlah Gaji</label>
            <input type="number" name="jumlah_gaji" 
                   class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-green-500 focus:border-green-500" 
                   placeholder="Masukkan jumlah gaji" 
                   value="{{ old('jumlah_gaji') }}">
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end mt-4">
            <a href="{{ route('gaji.index') }}" class="px-4 py-2 rounded-lg bg-gray-300 text-gray-800 mr-2 hover:bg-gray-400">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
