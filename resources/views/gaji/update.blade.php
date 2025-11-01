@extends('layouts.app')
@section('content')
<div class="container mx-auto p-4 max-w-md bg-white shadow rounded-lg">
    <h2 class="text-xl font-semibold mb-4">Update Gaji: {{ $gaji->pegawai->name ?? '-' }}</h2>

    <form action="{{ route('gaji.update', $gaji->id_gaji) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700">Jumlah Gaji</label>
            <input type="number" name="jumlah_gaji" value="{{ old('jumlah_gaji', $gaji->jumlah_gaji) }}" 
                   class="w-full rounded-lg border-gray-300 p-2">
            @error('jumlah_gaji') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>


        <div>
            <label class="block text-sm font-medium text-gray-700">Tanggal Input</label>
            <input type="date" name="tanggal_input" value="{{ old('tanggal_input', $gaji->tanggal_input->format('Y-m-d')) }}" 
                   class="w-full rounded-lg border-gray-300 p-2">
            @error('tanggal_input') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('gaji.index') }}" class="px-3 py-1.5 rounded-md bg-gray-300 hover:bg-gray-400">Batal</a>
            <button type="submit" class="px-3 py-1.5 rounded-md bg-amber-600 hover:bg-amber-700 text-white">Simpan</button>
        </div>
    </form>
</div>
@endsection
