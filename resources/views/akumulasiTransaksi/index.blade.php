@extends('layouts.app')
@section('content')

@php
    $all_items = collect($transaksi)->flatten(1);
    $total_pemasukan = $all_items->where('tipe', 'masuk')->sum('jumlah');
    $total_pengeluaran = $all_items->where('tipe', 'keluar')->sum('jumlah');
    $saldo_bersih = $total_pemasukan - $total_pengeluaran;
    $saldo_color = $saldo_bersih >= 0 ? 'text-green-600' : 'text-red-600';
    $chart_data = $transaksi;
@endphp

<div class="p-4 sm:p-6 lg:p-8 bg-gray-100 min-h-screen font-sans text-gray-800">
    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-8 pb-3 border-b border-gray-200">
        Laporan Arus Kas & Analisis Transaksi
    </h1>

    <div class="bg-white p-5 rounded-lg shadow-sm mb-8 border border-gray-200">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <form action="{{ route('akumulasi.index') }}" method="GET" class="flex flex-wrap gap-3 items-center">
                <input type="date" name="start" value="{{ request()->start ?? $start->format('Y-m-d') }}" 
                    class="p-2 border border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                <input type="date" name="end" value="{{ request()->end ?? $end->format('Y-m-d') }}" 
                    class="p-2 border border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                <select name="kategori" 
                    class="p-2 border border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                    <option value="Semua" {{ (request()->kategori ?? '') == 'Semua' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="Penjualan" {{ request()->kategori == 'Penjualan' ? 'selected' : '' }}>Pemasukan (Penjualan)</option>
                    <option value="Pembayaran Kewajiban" {{ request()->kategori == 'Pembayaran Kewajiban' ? 'selected' : '' }}>Pengeluaran (Bayar Supplier)</option>
                    <option value="Pengurangan Gaji Karyawan" {{ request()->kategori == 'Pengurangan Gaji Karyawan' ? 'selected' : '' }}>Pengeluaran (Gaji Karyawan)</option>
                </select>
                <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md shadow-sm transition duration-200">
                    Filter
                </button>
            </form>

            <form action="{{ route('transaksi.export') }}" method="GET">
                <input type="hidden" name="start" value="{{ request()->start ?? $start->format('Y-m-d') }}">
                <input type="hidden" name="end" value="{{ request()->end ?? $end->format('Y-m-d') }}">
                <button class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-md shadow-sm transition duration-200 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Unduh Excel</span>
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <p class="text-sm font-medium text-gray-500">Total Pemasukan</p>
            <p class="text-2xl font-bold text-green-700 mt-2">Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <p class="text-sm font-medium text-gray-500">Total Pengeluaran</p>
            <p class="text-2xl font-bold text-red-700 mt-2">Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <p class="text-sm font-medium text-gray-500">Saldo Bersih</p>
            <p class="text-2xl font-bold {{ $saldo_color }} mt-2">Rp {{ number_format($saldo_bersih, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm mb-8 border border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Tren Arus Kas Harian</h2>
        <div class="h-80 w-full relative">
            <canvas id="kasChart"></canvas>
        </div>
        <div class="mt-6 flex justify-center space-x-8 text-sm text-gray-600">
            <span class="flex items-center">
                <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span> Pemasukan
            </span>
            <span class="flex items-center">
                <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span> Pengeluaran
            </span>
        </div>
    </div>

    <div class="hidden lg:block bg-white rounded-lg shadow-sm overflow-hidden mt-8 border border-gray-200">
        <h3 class="px-6 py-4 text-xl font-semibold text-gray-900 border-b border-gray-200">Histori Transaksi Rinci</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12"></th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Ringkasan Kategori</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-red-600 uppercase tracking-wider w-1/6">Total Debit</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-green-600 uppercase tracking-wider w-1/6">Total Kredit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12"></th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100" id="transaction-table-body">
                @foreach($transaksi as $tanggal => $items)
                    @php
                        $unique_id = \Carbon\Carbon::parse($tanggal)->format('Ymd');
                        $total_harian_debit = collect($items)->where('tipe','keluar')->sum('jumlah');
                        $total_harian_kredit = collect($items)->where('tipe','masuk')->sum('jumlah');
                        $unique_categories = collect($items)->pluck('kategori')->unique()->implode(', ');
                    @endphp
                    <tr class="daily-summary-row cursor-pointer hover:bg-gray-50 transition duration-150" 
                        data-toggle-id="details-{{ $unique_id }}">
                        <td class="px-6 py-3 whitespace-nowrap text-center">
                            <svg data-icon-id="icon-{{ $unique_id }}" class="w-4 h-4 inline-block text-gray-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm font-semibold text-gray-700">
                            {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}
                            <span class="block text-xs font-normal text-gray-400">{{ \Carbon\Carbon::parse($tanggal)->format('l') }}</span>
                        </td>
                        <td class="px-6 py-3 text-sm text-gray-600">
                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ $unique_categories ?: 'N/A' }}</span>
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-red-600 text-right">
                            Rp {{ number_format($total_harian_debit, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-green-600 text-right">
                            Rp {{ number_format($total_harian_kredit, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-3"></td>
                    </tr>
                    @foreach($items as $item)
                        @php
                            $is_masuk = ($item['tipe'] ?? '') == 'masuk';
                            $tipe_class = $is_masuk ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700';
                            $tipe_text = $is_masuk ? 'Kredit' : 'Debit';
                        @endphp
                        <tr class="detail-row hidden transition-all duration-300 bg-white hover:bg-gray-50" 
                            data-parent-id="details-{{ $unique_id }}">
                            <td class="px-6 py-2 text-center text-gray-400">
                                <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 18V5l-3 3m0 0L3 6m3 2l-3-3m3 3V18"></path></svg>
                            </td>
                            <td class="px-6 py-2 text-xs text-gray-500">Detail</td> 
                            <td class="px-6 py-2 text-sm text-gray-900">
                                <span class="text-xs px-2 py-0.5 rounded-md {{ $tipe_class }}">{{ $item['kategori'] ?? 'N/A' }}</span>
                                <p class="font-medium text-gray-800 mt-1">{{ $item['deskripsi'] ?? 'Tanpa Deskripsi' }}</p>
                                @if(!empty($item['detail']))
                                <ul class="list-disc list-inside text-xs text-gray-500 mt-1 pl-4">
                                    @foreach($item['detail'] ?? [] as $d)
                                        <li>{{ $d }}</li>
                                    @endforeach
                                </ul>
                                @endif
                            </td>
                            <td class="px-6 py-2 whitespace-nowrap text-sm font-normal text-red-600 text-right">
                                {{ !$is_masuk ? 'Rp '.number_format($item['jumlah'] ?? 0, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-2 whitespace-nowrap text-sm font-normal text-green-600 text-right">
                                {{ $is_masuk ? 'Rp '.number_format($item['jumlah'] ?? 0, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-2 whitespace-nowrap text-xs text-gray-500">{{ $tipe_text }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
        @if($all_items->isEmpty())
            <div class="p-10 text-center text-gray-500 bg-white">
                <p class="text-lg font-semibold mb-2">Tidak ada data transaksi dalam periode ini.</p>
                <p>Coba ubah filter tanggal atau kategori di atas.</p>
            </div>
        @endif
    </div>

    <div class="lg:hidden mt-8">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">Histori Transaksi</h3>
        <div class="space-y-4">
            @foreach($transaksi as $tanggal => $items)
                <div class="p-3 bg-gray-200 rounded-md text-center font-semibold text-gray-700 text-sm shadow-sm">
                    {{ \Carbon\Carbon::parse($tanggal)->format('d F Y (l)') }}
                </div>
                @foreach($items as $item)
                    @php
                        $is_masuk = ($item['tipe'] ?? '') == 'masuk';
                        $indicator_color = $is_masuk ? 'border-green-500' : 'border-red-500';
                        $amount_color = $is_masuk ? 'text-green-700' : 'text-red-700';
                    @endphp
                    <div class="bg-white rounded-lg shadow-sm border-l-4 {{ $indicator_color }} overflow-hidden border border-gray-200">
                        <div class="p-4 flex justify-between items-start">
                            <div>
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $is_masuk ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $item['kategori'] ?? 'N/A' }}
                                </span>
                                <p class="text-base font-semibold text-gray-900 mt-1 leading-tight">{{ $item['deskripsi'] ?? 'Tanpa Deskripsi' }}</p>
                                @if(!empty($item['detail']))
                                <p class="text-xs text-gray-500 mt-1">Rincian: {{ implode(', ', $item['detail']) }}</p>
                                @endif
                            </div>
                            <div class="text-right ml-4">
                                <p class="text-lg font-bold {{ $amount_color }}">
                                    {{ $is_masuk ? '+' : '-' }}Rp {{ number_format($item['jumlah'] ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
            @if($all_items->isEmpty())
                <div class="p-6 text-center text-gray-500 bg-white rounded-lg shadow-sm border border-gray-200">
                    Tidak ada data transaksi.
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('kasChart').getContext('2d');
    const chartData = JSON.parse(`@json($chart_data)`);
    const dates = Object.keys(chartData).sort();
    let pemasukan = [];
    let pengeluaran = [];
    dates.forEach(date => {
        const transactions = chartData[date];
        let totalMasuk = 0;
        let totalKeluar = 0;
        transactions.forEach(t => {
            if (t.tipe === 'masuk') totalMasuk += t.jumlah || 0;
            else if (t.tipe === 'keluar') totalKeluar += t.jumlah || 0;
        });
        pemasukan.push(totalMasuk);
        pengeluaran.push(totalKeluar);
    });
    const chartLabels = dates.map(d => new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }));
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: pemasukan,
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    pointBackgroundColor: 'rgb(34, 197, 94)',
                    tension: 0.3,
                    fill: 'origin',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                },
                {
                    label: 'Pengeluaran',
                    data: pengeluaran,
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    pointBackgroundColor: 'rgb(239, 68, 68)',
                    tension: 0.3,
                    fill: 'origin',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    },
                    backgroundColor: 'rgba(30, 41, 59, 0.9)',
                    titleFont: { size: 13, weight: 'bold' },
                    bodyFont: { size: 13 },
                    padding: 10,
                    boxPadding: 4,
                    borderRadius: 6
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: 'rgb(107, 114, 128)' } },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + ' Jt';
                            else if (value >= 1000) return 'Rp ' + (value / 1000) + 'K';
                            return 'Rp ' + value.toLocaleString('id-ID');
                        },
                        color: 'rgb(107, 114, 128)'
                    },
                    grid: { color: 'rgb(229, 231, 235)', borderDash: [2, 2] }
                }
            }
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const summaryRows = document.querySelectorAll('.daily-summary-row');
        summaryRows.forEach(row => {
            row.addEventListener('click', () => {
                const targetId = row.getAttribute('data-toggle-id');
                const detailRows = document.querySelectorAll(`[data-parent-id="${targetId}"]`);
                const icon = document.querySelector(`[data-icon-id="icon-${targetId.split('-')[1]}"]`);
                detailRows.forEach(detailRow => detailRow.classList.toggle('hidden'));
                icon.style.transform = !detailRows[0].classList.contains('hidden') ? 'rotate(90deg)' : 'rotate(0deg)';
            });
        });
    });
</script>
@endsection
