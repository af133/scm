{{-- Header, Export, dan Tombol Aksi --}}
<div class="space-y-6">

    {{-- Judul dan Tombol Utama (Tambahan) --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <h1 class="text-4xl font-bold text-gray-900 tracking-tight mb-4 sm:mb-0">
            Daftar {{ Str::title($fitur) }} Barang
        </h1>
        @if($role == 'admin' && $fitur == 'gaji')
            {{-- Grup Tombol Aksi (Tambah, Tambah Pemasok, Tambah Jenis) --}}
            
        @endif
        @if ($role == 'pegawai')
            <div class="flex flex-wrap gap-3 mt-2 sm:mt-0">
                {{-- Tombol Tambah Supply/Barang --}}
                <a 
                    href="{{ route($fitur.'.create') }}" 
                    class="flex items-center px-4 py-2 text-sm font-semibold rounded-xl text-white bg-green-600 hover:bg-green-700 transition duration-200 shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 min-w-max">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah {{ $fitur }}
                </a>
                
                @if ($fitur=='supply')
                
                {{-- Tombol Tambah Pemasok (Supply Khusus) --}}
                <button 
                    id="openModalPemasok"
                    type="button"
                    class="flex items-center px-4 py-2 text-sm font-semibold rounded-xl text-white bg-green-600 hover:bg-green-700 transition duration-200 shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 min-w-max">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM12 17H5a2 2 0 00-2 2v2h14v-2a2 2 0 00-2-2z" />
                    </svg>
                    Tambah Pemasok
                </button>
    
                {{-- Tombol Tambah Jenis Supply (Supply Khusus) --}}
                <button 
                    id="openModalJenisSupply"
                    type="button"
                    class="flex items-center px-4 py-2 text-sm font-semibold rounded-xl text-green-600 border border-green-600 bg-white hover:bg-green-50 transition duration-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 min-w-max">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Tambah Jenis
                </button>
                @endif
            </div>
        @endif
        </div>
        


    {{-- Baris Filter/Pencarian dan Export --}}
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 p-4 bg-white rounded-xl shadow-lg border border-gray-100">

        {{-- Search Bar --}}
        <form method="GET" action="{{ route($fitur.'.index') }}" class="w-full md:w-auto md:flex-grow">
            <div class="flex items-center space-x-2">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari nama {{ $fitur }}..." 
                    class="flex-grow border border-gray-300 focus:ring-green-500 focus:border-green-500 rounded-lg px-4 py-2 text-base transition duration-150 shadow-sm"
                >
                <button 
                    type="submit" 
                    class="px-4 py-2 bg-green-600 text-white text-base font-semibold rounded-lg hover:bg-green-700 transition shadow-md flex-shrink-0">
                    🔍 Cari
                </button>
                <a href="{{ route($fitur.'.index') }}" class="text-gray-500 hover:text-green-600 text-sm font-medium transition duration-150 flex-shrink-0 hidden sm:block">Reset</a>
            </div>
        </form>
        @if ($fitur!=='produk')
            
        {{-- Export Excel Form --}}
        <form action="{{ route($fitur.'.export') }}" method="GET" class="flex space-x-2 w-full md:w-auto flex-shrink-0">
            <input type="date" name="start_date" required class="border border-gray-300 px-3 py-2 rounded-lg text-sm focus:ring-green-500 focus:border-green-500 w-full md:w-32">
            <input type="date" name="end_date" required class="border border-gray-300 px-3 py-2 rounded-lg text-sm focus:ring-green-500 focus:border-green-500 w-full md:w-32">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700 shadow-md transition duration-200 min-w-max">
                Unduh Excel
            </button>
        </form>
        @endif

    </div>
</div>