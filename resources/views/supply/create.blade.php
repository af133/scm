@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-6">
    <div class="w-full max-w-4xl">
        <div class="bg-white p-10 rounded-2xl shadow-xl border border-green-100">
            
            {{-- Header --}}
            <div class="text-center mb-6">
                <h1 class="text-3xl font-extrabold text-green-800">Tambah Supply Baru</h1>
                <p class="text-gray-500 mt-1">Isi data pemasukan barang ke gudang Latansa.</p>
            </div>

            {{-- Form --}}
            <form action="{{ route('supply.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nama Pemasok --}}
                    <div>
                        <label for="id_pemasok" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Pemasok
                        </label>
                        <select 
                            name="id_pemasok" 
                            id="id_pemasok"
                            class="select2 w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            required
                        >
                            <option value="" disabled selected>Pilih Pemasok</option>
                            @foreach ($pemasok as $p)
                                <option value="{{ $p->id_pemasok }}">{{ $p->nama_pemasok }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Jenis Supply --}}
                    <div>
                        <label for="id_jenis_supply" class="block text-sm font-medium text-gray-700 mb-1">
                            Jenis Supply
                        </label>
                        <select 
                            name="id_jenis_supply" 
                            id="id_jenis_supply"
                            class="select2 w-full border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            required
                        >
                            <option value="" disabled selected>Pilih Jenis Supply</option>
                            @foreach ($jenis_supply as $jenis)
                                <option value="{{ $jenis->id_jenis_supply }}">{{ $jenis->nama_jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nama Supply --}}
                    <div class="md:col-span-2">
                        <label for="nama_supply" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Barang / Supply
                        </label>
                        <input 
                            type="text" 
                            name="nama_supply" 
                            id="nama_supply" 
                            placeholder="Cth: Tepung Terigu Segitiga Biru"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        >
                    </div>

                    {{-- Jumlah --}}
                    <div>
                        <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">
                            Jumlah (Unit/Pcs/Kg)
                        </label>
                        <input 
                            type="number" 
                            name="jumlah" 
                            id="jumlah" 
                            min="1"
                            placeholder="Cth: 500"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        >
                    </div>

                    {{-- Tanggal Supply --}}
                    <div>
                        <label for="tanggal_supply" class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Supply
                        </label>
                        <input 
                            type="date" 
                            name="tanggal_supply" 
                            id="tanggal_supply" 
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        >
                    </div>

                    {{-- Upload Gambar --}}
                    <div class="md:col-span-2">
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">
                            Upload Gambar Barang (Opsional)
                        </label>
                        <input 
                            type="file" 
                            name="gambar" 
                            id="gambar" 
                            accept="image/*"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                        >
                    </div>
                </div>

                {{-- Status Konfirmasi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Status Konfirmasi Awal
                    </label>
                    <div class="flex items-center gap-2 bg-green-50 border border-green-200 p-3 rounded-lg">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-semibold text-green-700 text-sm">Pending</span>
                        <span class="text-gray-500 text-sm">(Akan dikonfirmasi oleh Admin)</span>
                    </div>
                    <input type="hidden" name="status_konfirmasi" value="pending">
                </div>

                {{-- Tombol Submit --}}
                <div>
                    <button 
                        type="submit" 
                        class="w-full py-3 px-4 text-lg font-semibold text-white bg-green-600 rounded-lg shadow-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 transition-transform duration-200 hover:scale-[1.02]"
                    >
                        Simpan Data Supply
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
                placeholder: "Ketik untuk mencari...",
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endpush
@endsection
