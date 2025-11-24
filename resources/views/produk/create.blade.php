@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 p-4 sm:p-8">
    <div class="w-full max-w-lg">
        <div class="bg-white p-8 md:p-10 rounded-3xl shadow-2xl shadow-green-200/50 border border-gray-100">
            
            {{-- Header --}}
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-green-800 tracking-tight">Tambah Produk Baru</h1>
                <p class="text-gray-500 mt-2">Masukkan rincian untuk produk yang akan dijual, termasuk produk titipan.</p>
            </div>

            <form action="{{ route('produk.store') }}" method="POST" id="produkForm" class="space-y-6" enctype="multipart/form-data">
                @csrf

                {{-- Status Titipan --}}
                <div class="relative">
                    <label for="status_titipan" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Status Titipan</label>
                    <select id="status_titipan" name="status_titipan" required class="select-custom w-full px-4 py-2.5 border rounded-xl bg-gray-50 appearance-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-base">
                        <option value="" disabled selected>-- Pilih Status (Wajib) --</option>
                        <option value="ya">Ya (Produk dari Supply)</option>
                        <option value="tidak">Tidak (Produk Buatan Sendiri)</option>
                    </select>
                </div>

                {{-- Pilih Supply --}}
                <div class="relative hidden" id="supplyField">
                    <label for="id_supply" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pilih Barang Titipan (Supply)</label>
                    <select id="id_supply" name="id_supply" class="select-custom w-full px-4 py-2.5 border rounded-xl bg-gray-50 appearance-none focus:ring-2 focus:ring-green-500 focus:border-green-500 text-base">
                        <option value="">-- Pilih Supply --</option>
                        @foreach ($supply as $s)
                            <option value="{{ $s->id_supply }}"
                                data-nama="{{ $s->nama_supply }}"
                                data-stok="{{ $s->jumlah }}"
                                data-pemasok="{{ $s->pemasok->nama_pemasok ?? '-' }}"
                                data-gambar="{{ $s->gambar ? asset('storage/'.$s->gambar) : '' }}">
                                {{ $s->nama_supply }} - {{ $s->pemasok->nama_pemasok ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pemasok --}}
                <div class="relative hidden" id="pemasokField">
                    <label for="pemasok" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Pemasok (Otomatis dari Supply)</label>
                    <input type="text" id="pemasok" name="pemasok" readonly placeholder="Akan terisi otomatis jika Titipan" class="w-full px-4 py-2.5 border rounded-xl bg-gray-100 text-gray-600 cursor-not-allowed text-base">
                </div>

                {{-- Nama Produk --}}
                <div class="relative">
                    <label for="nama_produk" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Nama Produk</label>
                    <input type="text" id="nama_produk" name="nama_produk" placeholder="Contoh: Brownies Kukus" required class="w-full px-4 py-2.5 border rounded-xl bg-gray-50 text-base">
                </div>

                {{-- Harga & Stok --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="relative">
                        <label for="harga" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Harga Jual (Rp)</label>
                        <input type="number" id="harga" name="harga" placeholder="Cth: 25000" required min="0" class="w-full px-4 py-2.5 border rounded-xl bg-gray-50 text-base">
                    </div>
                    <div class="relative">
                        <label for="stok" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Stok Awal</label>
                        <input type="number" id="stok" name="stok" placeholder="Cth: 50" required min="0" class="w-full px-4 py-2.5 border rounded-xl bg-gray-50 text-base">
                    </div>
                </div>
                {{-- Promo --}}
                <div class="relative">
                    <label for="promo" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Promo (Persen)</label>
                    <input type="number" id="promo" name="promo" min="0" max="100" placeholder="Contoh: 10 untuk 10%" class="w-full px-4 py-2.5 border rounded-xl bg-gray-50 text-base">
                    <p class="text-gray-500 text-xs mt-1">Biarkan kosong jika tidak ada promo.</p>
                </div>

                {{-- Upload Gambar --}}
                <div class="relative">
                    <label for="gambar" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Gambar Produk</label>
                    <img id="previewGambar" src="" class="h-24 w-24 object-cover rounded mb-2 hidden">
                    <input type="file" id="gambar" name="gambar" accept="image/*" class="w-full px-4 py-2.5 border rounded-xl bg-gray-50 text-base">
                    <p class="text-gray-500 text-xs mt-1">Jika titipan, bisa gunakan gambar dari supply atau ganti dengan gambar sendiri.</p>
                </div>

                {{-- Tombol Simpan --}}
                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center items-center py-3 px-4 rounded-xl shadow-lg text-lg font-bold text-white bg-green-600 hover:bg-green-700 transition duration-300">
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const statusTitipan = document.getElementById('status_titipan');
    const supplyField = document.getElementById('supplyField');
    const pemasokField = document.getElementById('pemasokField');
    const idSupply = document.getElementById('id_supply');
    const namaProduk = document.getElementById('nama_produk');
    const stok = document.getElementById('stok');
    const pemasok = document.getElementById('pemasok');
    const previewGambar = document.getElementById('previewGambar');
    const inputGambar = document.getElementById('gambar');

    const resetFields = () => {
        namaProduk.value = '';
        stok.value = '';
        pemasok.value = '';
        previewGambar.src = '';
        previewGambar.classList.add('hidden');
        if(idSupply.value) idSupply.value = '';
    };

    statusTitipan.addEventListener('change', () => {
        if (statusTitipan.value === 'ya') {
            supplyField.classList.remove('hidden');
            pemasokField.classList.remove('hidden');
            idSupply.setAttribute('required', 'required');
            resetFields();
        } else {
            supplyField.classList.add('hidden');
            pemasokField.classList.add('hidden');
            idSupply.removeAttribute('required');
            resetFields();
        }
    });

    idSupply.addEventListener('change', (e) => {
        const selected = e.target.selectedOptions[0];
        if (selected.value) {
            namaProduk.value = selected.dataset.nama || '';
            stok.value = selected.dataset.stok || '';
            pemasok.value = selected.dataset.pemasok || '';

            if(selected.dataset.gambar) {
                previewGambar.src = selected.dataset.gambar;
                previewGambar.classList.remove('hidden');
            } else {
                previewGambar.src = '';
                previewGambar.classList.add('hidden');
            }
        } else {
            resetFields();
        }
    });

    inputGambar.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if(file) {
            const reader = new FileReader();
            reader.onload = function(ev){
                previewGambar.src = ev.target.result;
                previewGambar.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
