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
        
    @include('components.tombol-tambah-supply',['fitur'=>'produk','role'=>$userRole])

    {{-- Tabel Produk --}}
    <x-table 
        :headers="['Gambar','Nama Produk','Stok','Harga','Promo','Nama Pemasok','Status Konfirmasi']"
        :rows="$barang"
        :userRole="$userRole"
        :konfirmasi="$userRole == 'admin' ? 'konfirmasi' : 'update'"
        :fitur="$fitur='produk'"
        :idField="'id_produk'"
    />
    <div class="mt-4">
    {{ $paginatedProduk->links('vendor.pagination.tailwind') }}
</div>
</div>


@endsection
