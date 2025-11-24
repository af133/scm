@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 p-4 sm:p-8">
    <div class="w-full max-w-4xl">
        <div class="bg-white p-6 sm:p-10 rounded-2xl border border-gray-100">
            
            {{-- Header --}}
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-green-700 tracking-tight">
                    Tambah Pemesanan Baru
                </h1>
                <p class="text-gray-500 mt-2 text-sm">Masukkan detail pelanggan dan item yang dipesan secara lengkap.</p>
            </div>

            <form action="{{ route('pemesanan.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Info Pelanggan --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 border-b pb-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" placeholder="Nama Lengkap" required class="w-full px-4 py-2.5 border rounded-xl bg-white focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nomor HP</label>
                        <input type="text" name="no_telp" placeholder="081xxxx" required class="w-full px-4 py-2.5 border rounded-xl bg-white focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Tanggal & Waktu (Otomatis)</label>
                        <input type="datetime-local" name="tanggal_pemesanan" value="{{ now()->format('Y-m-d\TH:i') }}" readonly class="w-full px-4 py-2.5 border rounded-xl bg-gray-100 text-gray-600 cursor-not-allowed">
                    </div>
                </div>

                {{-- Alamat --}}
                <div class="relative mb-6">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Alamat Pengiriman</label>
                    <textarea name="alamat" placeholder="Alamat lengkap pelanggan" rows="2" required class="w-full px-4 py-2.5 border rounded-xl bg-white focus:ring-green-500 focus:border-green-500"></textarea>
                </div>

                {{-- Detail Barang --}}
                <h2 class="text-xl font-bold text-green-700 border-b pb-2 mb-4">Detail Barang yang Dibeli</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Barang (Pilih)</label>
                        <select name="produk_id[]" required class="w-full px-4 py-2.5 border rounded-xl bg-white focus:ring-green-500 focus:border-green-500">
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            @forelse($produk as $p)
                                @php
                                    // promo = persen (misal 20 berarti 20%)
                                    $hargaAkhir = $p->promo 
                                        ? $p->harga - ($p->harga * $p->promo / 100) 
                                        : $p->harga;
                                @endphp
                                <option value="{{ $p->id_produk }}">
                                    {{ $p->nama_produk }} - 
                                    @if($p->promo)
                                        <span class="line-through text-gray-400">Rp{{ number_format($p->harga,0,',','.') }}</span>
                                        <span class="text-green-700 font-semibold">Rp{{ number_format($hargaAkhir,0,',','.') }}</span>
                                        (Diskon {{ $p->promo }}%)
                                    @else
                                        Rp{{ number_format($p->harga,0,',','.') }}
                                    @endif
                                </option>
                            @empty
                                <option value="" disabled>Tidak ada produk</option>
                            @endforelse
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jumlah Barang</label>
                        <input type="number" name="jumlah[]" placeholder="Minimal 1" min="1" required class="w-full px-4 py-2.5 border rounded-xl bg-white focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <input type="hidden" name="status_pemesanan" value="menunggu">

                <div class="pt-6">
                    <button type="submit" class="w-full py-3 px-4 rounded-xl shadow-lg text-lg font-bold text-white bg-green-600 hover:bg-green-700 transition duration-300">
                        Simpan Pemesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
