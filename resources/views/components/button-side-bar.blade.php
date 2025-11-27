<ul class="space-y-2 font-medium">

    {{-- Fungsi Helper untuk Styling Aktif --}}
    @php
        // Warna green: Lebih modern dan konsisten
        $activeClass = 'bg-green-600 text-white shadow-lg dark:bg-green-700/80 transform scale-[1.02]'; 
        $defaultClass = 'text-gray-700 dark:text-gray-300 hover:bg-green-50 dark:hover:bg-green-700/30';
        $activeIconClass = 'text-white dark:text-white';
        $defaultIconClass = 'text-gray-500 dark:text-gray-400 group-hover:text-green-600 dark:group-hover:text-green-300';
    @endphp

    {{-- 1. Dashboard --}}
    @php $isActive = request()->routeIs('dashboard'); @endphp 
    <li>
        <a href="{{ route('dashboard') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
            <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
            </svg>
            <span class="ms-3">Dashboard</span>
        </a>
    </li>

    {{-- 2. Tambah Akun --}}
    @if (auth()->user()->role === 'admin')
        @php $isActive = request()->routeIs('tambahAkun'); @endphp
        <li>
            <a href="{{ route('tambahAkun') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
                <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM12 18h-2a4 4 0 00-4-4H4a4 4 0 00-4 4v2h12v-2zM21 21v-2a4 4 0 00-4-4h-3"/>
                </svg>
                <span class="ms-3">Tambah Akun</span>
            </a>
        </li>
    @endif
    ---

    <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400 mt-4 mb-2 ms-3">Manajemen Bisnis</h3>

    {{-- 3. Manajemen Pemasok (Fokus Supply Anda) --}}
    @php $isActive = request()->routeIs('supply.*'); @endphp 
    <li>
        <a href="{{ route('supply.index') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
            <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h-3V10h3m-7 10h-3V14h3m-7 6H3V18h3m14 0h3v-4h-3m-7-6a4 4 0 11-8 0 4 4 0 018 0zM12 18h-2a4 4 0 00-4-4H4a4 4 0 00-4 4v2h12v-2zM21 21v-2a4 4 0 00-4-4h-3"/>
            </svg>
            <span class="ms-3">Manajemen Pemasok</span>
        </a>
    </li>

    {{-- 4. Produk --}}
    @php $isActive = request()->routeIs('produk.*'); @endphp
    <li>
        <a href="{{ route('produk.index') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
            <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4z"/>
            </svg>
            <span class="ms-3">Produk</span>
        </a>
    </li>

    {{-- 5. Pemesanan --}}
    @php $isActive = request()->routeIs('pemesanan.*'); @endphp
    <li>
        <a href="{{ route('pemesanan.index') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
            <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span class="ms-3">Pemesanan</span>
        </a>
    </li>
    
    @if(auth()->user()->role === 'admin')
    ---

    <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400 mt-4 mb-2 ms-3">Keuangan & Analisis</h3>

    {{-- 8. Akumulasi Transaksi (Hanya Admin) --}}
    @php $isActive = request()->routeIs('akumulasi.*'); @endphp
        <li>
            <a href="{{ route('akumulasi.index') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
                <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m0 5v2m0 2v2m0-8h-3a2 2 0 00-2 2v4a2 2 0 002 2h3v-4h-3a2 2 0 00-2-2v4a2 2 0 002 2h3"/>
                </svg>
                <span class="ms-3">Akumulasi Transaksi</span>
            </a>
        </li>
    @endif

    {{-- 9. Forecasting --}}
    @if (auth()->user()->role === 'admin')
        
        @php $isActive = request()->routeIs('forecasting.*'); @endphp
        <li>
            <a href="{{ route('forecasting.index') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
                <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m0 5v2m0 2v2m0-8h-3a2 2 0 00-2 2v4a2 2 0 002 2h3v-4h-3a2 2 0 00-2-2v4a2 2 0 002 2h3"/>
                </svg>
                <span class="ms-3">Forecasting</span>
            </a>
        </li>
    @endif
    
    {{-- 6. Manajemen Gaji (Hanya Admin) --}}
    @if(auth()->user()->role === 'admin')
        @php $isActive = request()->routeIs('gaji.*'); @endphp
        <li>
            <a href="{{ route('gaji.index') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
                <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span class="ms-3">Manajemen Gaji</span>
            </a>
        </li>
    @endif

        {{-- 7. Setting Akun (Hanya Admin) --}}
        @php $isActive = request()->routeIs('setting.*'); @endphp
        <li>
            <a href="{{ route('setting.index') }}" class="flex items-center p-3 rounded-xl group transition duration-200 ease-in-out {{ $isActive ? $activeClass : $defaultClass }}">
                <svg class="w-5 h-5 transition duration-200 {{ $isActive ? $activeIconClass : $defaultIconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.105 0-2 .895-2 2s.895 2 2 2 2-.895 2-2-.895-2-2-2zm6.364 2a6.002 6.002 0 00-.364-2.236l1.518-1.518a1 1 0 00-1.414-1.414l-1.518 1.518A6.002 6.002 0 0012 5.636V4a1 1 0 10-2 0v1.636a6.002 6.002 0 00-2.236.364L6.246 4.482a1 1 0 00-1.414 1.414l1.518 1.518A6.002 6.002 0 005.636 12H4a1 1 0 100 2h1.636a6.002 6.002 0 00.364 2.236l-1.518 1.518a1 1 0 001.414 1.414l1.518-1.518A6.002 6.002 0 0012 18.364V20a1 1 0 102 0v-1.636a6.002 6.002 0 002.236-.364l1.518 1.518a1 1 0 001.414-1.414l-1.518-1.518a6.002 6.002 0 00.364-2.236H20a1 1 0 100-2h-1.636z"/>
                </svg>
                <span class="ms-3">Setting Akun</span>
            </a>
        </li>
    
    ---
    
    {{-- 10. Log Out --}}
    <li>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center p-3 text-gray-700 rounded-xl dark:text-gray-300 hover:bg-red-50 dark:hover:bg-red-700/30 group transition duration-200 ease-in-out">
            <svg class="w-5 h-5 text-gray-500 transition duration-200 dark:text-gray-400 group-hover:text-red-600 dark:group-hover:text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
            <span class="ms-3">Log Out</span>
        </a>
    </li>
</ul>