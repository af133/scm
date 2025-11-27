@php
    use Carbon\Carbon
@endphp
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Dashboard UMKM</h1>

    <div class="grid grid-cols-3 gap-6 mb-6">
        <div class="p-4 bg-blue-500 text-white rounded shadow">
            <h2 class="text-xl font-semibold">Total Produk</h2>
            <p class="text-2xl">{{ $total_produk }}</p>
        </div>
        <div class="p-4 bg-green-500 text-white rounded shadow">
            <h2 class="text-xl font-semibold">Total Stok</h2>
            <p class="text-2xl">{{ $total_stok }}</p>
        </div>
        <div class="p-4 bg-yellow-500 text-white rounded shadow">
            <h2 class="text-xl font-semibold">Pemasok</h2>
            <p class="text-2xl">{{ $total_pemasok }}</p>
        </div>
        <div class="p-4 bg-green-500 text-white rounded shadow">
            <h2 class="text-xl font-semibold">Pemesanan</h2>
            
            <p class="text-2xl">{{ $total_pemesanan }}</p>
        </div>
        <div class="p-4 bg-red-500 text-white rounded shadow">
            <h2 class="text-xl font-semibold">Produk Yang  Habis</h2>
            <p class="text-2xl">{{ $produk_habis}}</p>
        </div>
        <div class="p-4 bg-purple-500 text-white rounded shadow">
            <h2 class="text-xl font-semibold">Total Gaji</h2>
            <p class="text-2xl">Rp {{ number_format($total_gaji,0,',','.') }}</p>
        </div>
        <div class="p-4 bg-gray-500 text-white rounded shadow">
            <h2 class="text-xl font-semibold">Supply Pending</h2>
            <p class="text-2xl">{{ $total_supply_pending }}</p>
        </div>
        <div class="p-4 bg-indigo-500 text-white rounded shadow">
            <h2 class="text-xl font-semibold">Total Forecast</h2>
            <p class="text-2xl">{{ $total_forecast }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div>
            <h3 class="text-2xl font-semibold mb-2">Produk Terbaru</h3>
            <ul class="bg-white rounded shadow p-4">
                @foreach($recent_produk as $produk)
                    <li class="border-b py-2">{{ $produk->nama_produk }} - Stok: {{ $produk->stok }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <h3 class="text-2xl font-semibold mb-2">Pemesanan Terbaru</h3>
            <ul class="bg-white rounded shadow p-4">
                @foreach($recent_pemesanan as $pemesanan)
                    <li class="border-b py-2">{{ $pemesanan->nama_pelanggan }} - Tanggal: {{ Carbon::parse($pemesanan->tanggal_pemesanan)->format('d-m-y') }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
