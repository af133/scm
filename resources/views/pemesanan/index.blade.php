@extends('layouts.app')
@section('content')
<div class="container mx-auto p-4">

    {{-- Notifikasi --}}
    @if(session('status'))
        <div class="bg-green-100 text-green-800 border-green-300 
                    border px-4 py-3 rounded-lg mb-6 flex items-center justify-between shadow-sm">
            <span class="font-medium">{{ session('status') }}</span>
            <button onclick="this.parentElement.remove()" class="text-sm text-gray-600 hover:text-gray-800 ml-4">✕</button>
        </div>
    @endif
    
    
    {{-- Tombol Tambah Produk --}}
    @include('components.tombol-tambah-supply',['fitur'=>'pemesanan'])

    {{-- Tabel Produk --}}
    <x-table 
        :headers="['Nama Pelanggan','No Telp','Tanggal Pemesanan','Barang Dibeli','Total Harga','Status Pemesanan']"
        :rows="$barang"
        :userRole="$userRole"
        :konfirmasi="$userRole == 'admin' ? 'konfirmasi' : null"
        :fitur="$fitur='pemesanan'"
        :idField="'id_pemesanan'"
    />
    <div class="mt-4">
    {{ $paginatedPemesanan->links('vendor.pagination.tailwind') }}
</div>
</div>



@endsection