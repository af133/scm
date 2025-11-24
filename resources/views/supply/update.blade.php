@extends('layouts.app')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 p-2">
    <div class="w-full max-w-4xl">
        <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg border border-green-100">
            
            {{-- Header --}}
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-green-800">Edit Data Supply</h1>
                <p class="text-gray-500 text-sm mt-1">Perbarui data supply barang yang sudah ada</p>
            </div>

            {{-- Form Supply --}}
            <form action="{{ route('supply.update', $supply->id_supply) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Nama Pemasok --}}
        <div>
            <label for="id_pemasok" class="block text-sm font-medium text-gray-700 mb-1">Nama Pemasok</label>
            <select name="id_pemasok" id="id_pemasok" class="select2 w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-green-500 focus:border-green-500 text-sm" required>
                <option value="" disabled>Pilih Pemasok</option>
                @foreach ($pemasok as $p)
                    <option value="{{ $p->id_pemasok }}" {{ $p->id_pemasok == $supply->id_pemasok ? 'selected' : '' }}>
                        {{ $p->nama_pemasok }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Jenis Supply --}}
        <div>
            <label for="id_jenis_supply" class="block text-sm font-medium text-gray-700 mb-1">Jenis Supply</label>
            <select name="id_jenis_supply" id="id_jenis_supply" class="select2 w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-green-500 focus:border-green-500 text-sm" required>
                <option value="" disabled>Pilih Jenis Supply</option>
                @foreach ($jenisSupply as $jenis)
                    <option value="{{ $jenis->id_jenis_supply }}" {{ $jenis->id_jenis_supply == $supply->id_jenis_supply ? 'selected' : '' }}>
                        {{ $jenis->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Nama Barang --}}
        <div class="md:col-span-2">
            <label for="nama_supply" class="block text-sm font-medium text-gray-700 mb-1">Nama Barang / Supply</label>
            <input type="text" name="nama_supply" id="nama_supply" value="{{ old('nama_supply', $supply->nama_supply) }}" required placeholder="Cth: Tepung Terigu Segitiga Biru" class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-green-500 focus:border-green-500 text-sm">
        </div>

        {{-- Jumlah --}}
        <div>
            <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah (Unit/Pcs/Kg)</label>
            <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', $supply->jumlah) }}" required min="1" class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-green-500 focus:border-green-500 text-sm">
        </div>

        {{-- Tanggal --}}
        <div>
            <label for="tanggal_supply" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Supply</label>
            <input type="date" name="tanggal_supply" id="tanggal_supply" value="{{ old('tanggal_supply', $supply->tanggal_supply) }}" required class="w-full px-3 py-2 border rounded-md focus:ring-1 focus:ring-green-500 focus:border-green-500 text-sm">
        </div>

        {{-- Upload Gambar --}}
        <div class="md:col-span-2">
            <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar Barang</label>
            @if($supply->gambar)
                <img src="{{ asset('storage/' . $supply->gambar) }}" alt="Gambar Saat Ini" class="h-20 w-20 object-cover rounded mb-2">
            @endif
            <input type="file" name="gambar" id="gambar" accept="image/*" class="w-full px-3 py-2 border rounded-md text-sm">
            <p class="text-gray-500 text-xs mt-1">Kosongkan jika tidak ingin mengganti gambar.</p>
        </div>

        {{-- Status --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Status Konfirmasi</label>
            <div class="flex items-center space-x-2 p-2 bg-green-50 border border-green-200 rounded-md">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-xs font-medium text-green-700 capitalize">{{ $supply->status_konfirmasi }}</span>
            </div>
        </div>
    </div>

    {{-- Tombol Simpan --}}
    <div class="pt-3">
        <button type="submit" class="w-full py-2.5 rounded-md shadow text-sm font-semibold text-white bg-green-600 hover:bg-green-700 transition duration-200">
            Simpan Perubahan
        </button>
    </div>
</form>

        </div>
    </div>
</div>

{{-- Import Select2 --}}
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Cari data...",
                width: '100%'
            });
        });
    </script>
@endpush
@endsection
