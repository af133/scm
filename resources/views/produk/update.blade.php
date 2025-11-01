@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 p-2">
    <div class="w-full max-w-4xl">
        <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg border border-amber-100">

            {{-- Header --}}
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-amber-800">Edit Data Produk</h1>
                <p class="text-gray-500 text-sm mt-1">Perbarui data produk yang sudah ada</p>
            </div>

            {{-- Form Produk --}}
            <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- Nama Produk --}}
                    <div class="md:col-span-2">
                        <label for="nama_produk" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" name="nama_produk" id="nama_produk"
                               value="{{ old('nama_produk', $produk->nama_produk) }}"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm"
                               placeholder="Cth: Tepung Terigu Segitiga Biru">
                    </div>

                    {{-- Stok --}}
                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stok" id="stok"
                               value="{{ old('stok', $produk->stok) }}"
                               min="0"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm">
                    </div>

                    {{-- Harga --}}
                    <div>
                        <label for="harga" class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                        <input type="number" name="harga" id="harga"
                               value="{{ old('harga', $produk->harga) }}"
                               step="0.01"
                               min="0"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm">
                    </div>

                    {{-- Promo --}}
                    <div>
                        <label for="promo" class="block text-sm font-medium text-gray-700 mb-1">Promo (%)</label>
                        <input type="number" name="promo" id="promo"
                               value="{{ old('promo', $produk->promo) }}"
                               min="0" max="100"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm"
                               placeholder="Contoh: 20 (untuk diskon 20%)">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada promo.</p>
                    </div>

                    {{-- Supply --}}
                    <div class="md:col-span-2">
                        <label for="id_supply" class="block text-sm font-medium text-gray-700 mb-1">Supply</label>
                        <select name="id_supply" id="id_supply" class="select2 w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-1 focus:ring-amber-500 focus:border-amber-500 text-sm">
                            <option value="" disabled>Pilih Supply</option>
                            @foreach ($supply as $s)
                                <option value="{{ $s->id_supply }}" {{ $s->id_supply == $produk->id_supply ? 'selected' : '' }}
                                    data-gambar="{{ $s->gambar ? asset('storage/'.$s->gambar) : '' }}">
                                    {{ $s->nama_supply }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Upload Gambar --}}
                    <div class="md:col-span-2">
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar Produk</label>
                        <img id="previewGambar" 
                             src="{{ $produk->gambar ? asset('storage/'.$produk->gambar) : ($produk->id_supply && $produk->supply?->gambar ? asset('storage/'.$produk->supply->gambar) : '') }}" 
                             class="h-24 w-24 object-cover rounded mb-2 {{ $produk->gambar || ($produk->id_supply && $produk->supply?->gambar) ? '' : 'hidden' }}">
                        <input type="file" id="gambar" name="gambar" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                        <p class="text-gray-500 text-xs mt-1">Jika produk dari supply, bisa gunakan gambar dari supply atau ganti dengan gambar sendiri.</p>
                    </div>

                    {{-- Status Konfirmasi --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Konfirmasi</label>
                        <div class="flex items-center space-x-2 p-2 bg-amber-50 border border-amber-200 rounded-md">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-xs font-medium text-amber-700 capitalize">
                                {{ $produk->status_konfirmasi }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <div class="pt-3">
                    <button type="submit"
                            class="w-full py-2.5 rounded-md shadow text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-amber-500 transition duration-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Select2 --}}
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({ placeholder: "Cari data...", width: '100%' });
    });

    const previewGambar = document.getElementById('previewGambar');
    const inputGambar = document.getElementById('gambar');
    const idSupply = document.getElementById('id_supply');

    // Preview gambar saat pilih file
    inputGambar.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(ev){
                previewGambar.src = ev.target.result;
                previewGambar.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            const selected = idSupply.selectedOptions[0];
            if(selected && selected.dataset.gambar){
                previewGambar.src = selected.dataset.gambar;
                previewGambar.classList.remove('hidden');
            } else {
                previewGambar.src = '';
                previewGambar.classList.add('hidden');
            }
        }
    });

    // Preview gambar dari supply jika dipilih
    idSupply.addEventListener('change', (e) => {
        const selected = e.target.selectedOptions[0];
        if(!inputGambar.files.length && selected.dataset.gambar){
            previewGambar.src = selected.dataset.gambar;
            previewGambar.classList.remove('hidden');
        }
    });
</script>
@endpush
@endsection
