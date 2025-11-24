@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-8 bg-gray-50 min-h-screen font-sans">
    <h1 class="text-4xl font-extrabold mb-8 text-gray-800 border-b-4 border-green-500 pb-3">
        Dashboard Prediksi PO Harian
    </h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-green-500 transition hover:shadow-xl">
                    <p class="text-sm font-medium text-gray-500">Total PO Minggu Ini</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($total_po_minggu_ini) }}</p>
                    <p class="text-xs text-gray-400 mt-2">Dihitung dari Senin s/d Hari Ini.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-blue-500 transition hover:shadow-xl">
                    <p class="text-sm font-medium text-gray-500">Deviasi Rata-rata (7 Hari)</p>
                    <p class="text-3xl font-bold text-blue-800 mt-1">{{ number_format($average_deviation, 1) }} Unit</p>
                    <p class="text-xs text-gray-400 mt-2">Selisih Aktual & Prediksi. Semakin kecil, semakin akurat.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-green-500 transition hover:shadow-xl">
                    <p class="text-sm font-medium text-gray-500">Rata-rata Prediksi Harian (7 Hari)</p>
                    <p class="text-3xl font-bold text-green-800 mt-1">{{ number_format($win_rate_7hari, 0) }} Unit</p>
                    <p class="text-xs text-gray-400 mt-2">Rata-rata PO yang diprediksi dalam 7 hari terakhir.</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-2xl">
                <h2 class="font-extrabold text-2xl mb-4 pb-2 text-green-600 border-b border-gray-100">
                    Total Tren PO Aktual & Prediksi (Semua Produk)
                </h2>
                <div class="relative h-96">
                    <canvas id="poChartTotal"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-2xl">
                <h2 class="font-extrabold text-2xl mb-4 pb-2 text-purple-600 border-b border-gray-100">
                    Analisis & Saran Bisnis AI
                </h2>
                <button 
                    id="adviceButton" 
                    onclick="getBusinessAdvice()"
                    class="w-full py-3 px-6 bg-purple-600 text-white font-bold rounded-lg hover:bg-purple-700 transition duration-300 shadow-md flex items-center justify-center disabled:opacity-50"
                >
                    <svg id="loadingSpinner" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Dapatkan Saran Strategi Bisnis Berdasarkan Data Ini
                </button>

                <div id="adviceOutput" class="mt-4 p-4 bg-purple-50 border-l-4 border-purple-400 text-gray-700 rounded-lg hidden"></div>
                <div id="adviceError" class="mt-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-lg hidden"></div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-xl shadow-2xl h-full">
                <h2 class="font-extrabold text-2xl mb-4 pb-2 text-green-600 border-b border-gray-100">
                    Rekomendasi Produksi Besok (H+1)
                </h2>
                <p class="text-sm text-gray-500 mb-4">
                    Prediksi untuk tanggal: 
                    <span class="font-bold text-green-700">
                        {{ \Carbon\Carbon::tomorrow()->format('d-m-Y') }}
                    </span>
                </p>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-green-100">
                            <th class="px-4 py-3 text-left text-xs font-bold text-green-800 uppercase tracking-wider rounded-tl-lg">Produk</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-green-800 uppercase tracking-wider rounded-tr-lg">Prediksi PO</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($prediksi_list as $p)
                            <tr class="hover:bg-green-50 transition duration-150">
                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $p['produk'] }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-base text-right font-extrabold text-green-700">{{ $p['prediksi'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-3 text-center text-sm text-gray-500 italic">Tidak ada prediksi PO untuk besok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <h3 class="font-extrabold text-xl mt-8 mb-4 pb-2 text-gray-700 border-b border-gray-100">
                    Produk Terlaris Hari Ini
                </h3>
                <ul class="space-y-2">
                    @foreach($rekomendasi as $item)
                        <li class="flex justify-between items-center text-sm text-gray-600 border-b pb-1">
                            <span>{{ $item['produk'] }}</span>
                            <span class="font-bold text-blue-600">{{ $item['terjual'] }} Unit</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawChartData = @json($chart_data);
    const todayDate = "{{ $today_date }}";
    const tomorrowDate = "{{ $tomorrow_date }}";
    const totalPoMingguIni = {{ $total_po_minggu_ini }};
    const averageDeviation = {{ $average_deviation }};
    const averagePredictedPo = {{ $win_rate_7hari }};
    const prediksiList = @json($prediksi_list);
    const rekomendasiList = @json($rekomendasi);

    let labels = [];
    let realData = [];
    let predData = [];

    for (let i = 6; i >= 0; i--) {
        let d = new Date(todayDate);
        d.setDate(d.getDate() - i);
        let dateStr = d.toISOString().split('T')[0];
        labels.push(dateStr);

        let realSum = 0;
        let predSum = 0;

        rawChartData.forEach(prod => {
            realSum += prod.real[6 - i] ?? 0;
            predSum += prod.prediksi[6 - i] ?? 0;
        });

        realData.push(realSum);
        predData.push(predSum);
    }

    labels.push(tomorrowDate);
    realData.push(0);
    let predHPlus1 = 0;

    rawChartData.forEach(prod => {
        predHPlus1 += prod.prediksi[prod.prediksi.length - 1] ?? 0;
    });

    predData.push(predHPlus1);

    const ctx = document.getElementById('poChartTotal').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'PO Aktual',
                    data: realData,
                    borderColor: 'rgb(59,130,246)',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    borderWidth: 3,
                    fill: 'start',
                    tension: 0.3
                },
                {
                    label: 'PO Prediksi',
                    data: predData,
                    borderColor: 'rgb(245,158,11)',
                    backgroundColor: 'transparent',
                    borderDash: [5, 5],
                    pointBackgroundColor: labels.map((d, index) => index === labels.length - 1 ? 'rgb(245,158,11)' : 'rgba(245,158,11,0.5)'),
                    pointRadius: labels.map((d, index) => index === labels.length - 1 ? 7 : 4),
                    tension: 0.3,
                    borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Jumlah PO (Unit)' } },
                x: { title: { display: true, text: 'Tanggal' } }
            },
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        title: function(items) {
                            return items[0].label + (items[0].dataIndex === labels.length - 1 ? ' (H+1 Prediksi)' : '');
                        },
                        label: function(ctx) {
                            let label = ctx.dataset.label ? ctx.dataset.label + ': ' : '';
                            label += ctx.parsed.y.toLocaleString('id-ID') + ' Unit';
                            return label;
                        }
                    }
                }
            }
        }
    });

    const apiKey = "AIzaSyA78t0JLTp-PH4w1RzZc-xazjf2_pCFXsU";
    const apiUrl = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`;
    const adviceButton = document.getElementById('adviceButton');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const adviceOutput = document.getElementById('adviceOutput');
    const adviceError = document.getElementById('adviceError');

    function formatChartDataForPrompt() {
        let trendSummary = `Tren PO H-7 s/d H+1:\n`;
        labels.forEach((date, index) => {
            const actual = realData[index] > 0 ? realData[index].toLocaleString('id-ID') : 'N/A';
            const pred = predData[index].toLocaleString('id-ID');
            if (index < labels.length - 1) {
                trendSummary += `- ${date}: Aktual = ${actual} Unit, Prediksi = ${pred} Unit\n`;
            } else {
                trendSummary += `- ${date} (H+1 Prediksi): Prediksi = ${pred} Unit\n`;
            }
        });
        return trendSummary;
    }

    async function fetchWithBackoff(url, options, maxRetries = 3) {
        for (let attempt = 0; attempt < maxRetries; attempt++) {
            try {
                const response = await fetch(url, options);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                return response;
            } catch (error) {
                if (attempt === maxRetries - 1) throw error;
                const delay = Math.pow(2, attempt) * 1000;
                await new Promise(resolve => setTimeout(resolve, delay));
            }
        }
    }

    window.getBusinessAdvice = async function() {
        adviceOutput.classList.add('hidden');
        adviceError.classList.add('hidden');
        adviceOutput.innerHTML = '';
        adviceError.innerHTML = '';
        adviceButton.disabled = true;
        loadingSpinner.classList.remove('hidden');

        const dataContext = `
            STATISTIK UTAMA:
            - Total PO Minggu Ini: ${totalPoMingguIni.toLocaleString('id-ID')} Unit
            - Deviasi Rata-rata (Akurasi Prediksi): ${averageDeviation.toFixed(1)} Unit (Semakin kecil, semakin baik)
            - Rata-rata Prediksi Harian (7 Hari): ${averagePredictedPo.toLocaleString('id-ID')} Unit

            REKOMENDASI PRODUKSI BESOK (${tomorrowDate}):
            ${prediksiList.map(p => `- Produk ${p.produk}: ${p.prediksi} Unit`).join('\n')}

            PRODUK TERLARIS HARI INI:
            ${rekomendasiList.map(item => `- Produk ${item.produk}: ${item.terjual} Unit`).join('\n')}

            TREND PO AKTUAL VS PREDIKSI (7 Hari Terakhir + H+1):
            ${formatChartDataForPrompt()}
        `;

        const systemPrompt = `Anda adalah seorang Konsultan Strategi Bisnis dan Analis Rantai Pasok yang handal. Berdasarkan data PO (Purchase Order) harian dan prediksi produksi yang diberikan dalam bahasa Indonesia, berikan analisis yang tajam dan 3 hingga 5 saran bisnis yang paling ACTIONABLE (dapat ditindaklanjuti) untuk optimalisasi produksi, manajemen inventaris, atau strategi pemasaran. Pastikan respons Anda menggunakan bahasa Indonesia yang formal namun mudah dipahami dan diformat menggunakan Markdown (bold, list, dan heading). Buat dalam bentuk mudah dipahami dan jangan terlalu panjang kalimatnya`;

        const userQuery = `Berikut adalah data historis dan prediksi PO harian:
        --- DATA PO ---
        ${dataContext}
        --- END DATA ---
        
        Tolong analisis data di atas dan berikan saran strategis Anda.`;

        const payload = {
            contents: [{ parts: [{ text: userQuery }] }],
            systemInstruction: { parts: [{ text: systemPrompt }] },
            tools: [{ "google_search": {} }]
        };

        try {
            const response = await fetchWithBackoff(apiUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            const text = result.candidates?.[0]?.content?.parts?.[0]?.text;

            if (text) {
                adviceOutput.innerHTML = `<h3 class="font-bold text-lg mb-2 text-purple-700">Hasil Analisis AI:</h3>${text}`;
                adviceOutput.classList.remove('hidden');
            } else {
                adviceError.innerHTML = 'Gagal mendapatkan saran dari AI. Coba lagi.';
                adviceError.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Gemini API Error:', error);
            adviceError.innerHTML = 'Terjadi kesalahan saat menghubungi layanan AI. Silakan periksa koneksi atau coba lagi.';
            adviceError.classList.remove('hidden');
        } finally {
            adviceButton.disabled = false;
            loadingSpinner.classList.add('hidden');
        }
    };
</script>
@endsection
