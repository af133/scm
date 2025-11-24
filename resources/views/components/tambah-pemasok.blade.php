<div id="modalPemasok" class="fixed inset-0 bg-neutral-100/55 bg-opacity-50 z-50 flex items-center justify-center hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-md transform transition-all duration-300 scale-95 opacity-0" id="modalContentPemasok">
        
        {{-- Header Modal --}}
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <h3 class="text-xl font-bold text-green-800" id="modal-title">Tambah Data Pemasok Baru</h3>
            <button id="closeModalPemasok" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        {{-- Form Pemasok --}}
        <form action="{{ Route('pemasok.store') }}" method="POST" class="space-y-4">
            @csrf
            
            {{-- Nama Pemasok --}}
            <div>
                <label for="nama_pemasok" class="block text-sm font-medium text-gray-700 mb-1">Nama Pemasok</label>
                <input type="text" name="nama_pemasok" id="nama_pemasok" required placeholder="Cth: PT Sinar Jaya"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 transition duration-150">
            </div>

            {{-- Alamat --}}
            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                <textarea name="alamat" id="alamat" rows="3" required placeholder="Cth: Jl. Anggrek No. 10, Jakarta Barat"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 transition duration-150"></textarea>
            </div>

            {{-- No. Telepon --}}
            <div>
                <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                <input type="string" name="no_telp" id="no_telp" required placeholder="Cth: 081234567890"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 transition duration-150">
            </div>
            
            {{-- Tombol Submit --}}
            <div class="pt-2">
                <button type="submit" 
                    class="w-full py-2 px-4 rounded-lg text-sm font-semibold text-white bg-green-600 hover:bg-green-700 transition duration-150 shadow-md">
                    Simpan Pemasok
                </button>
            </div>
        </form>

    </div>
</div>