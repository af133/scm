<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Forecasting, Produk, DetailPemesanan};
use Carbon\Carbon;
use Illuminate\Support\Facades\{Http, DB, Log};

class ForecastingController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $tomorrow = $today->copy()->addDay();
        $currentHour = now()->hour;

        $produk_ids = $this->getProdukAktif14Hari();
        $prediksi_list = [];

        foreach ($produk_ids as $id_produk) {
            $produk = Produk::find($id_produk);
            if (!$produk) continue;

            $historical = $this->getDataHistoris($id_produk);
            $lags = $this->getLagFeatures($historical);
            $rolling = $this->getRollingFeatures($historical);
            $dataInput = $this->getDataInput($produk, $historical, $lags, $rolling, $today);

            $adaTransaksiHariIni = DetailPemesanan::where('id_produk', $id_produk)
                ->whereHas('pemesanan', fn($q) => $q->whereDate('tanggal_pemesanan', $today))
                ->exists();

            if (!$adaTransaksiHariIni) continue;

            $response = $this->callForecastAPI($dataInput, $produk->id_produk);
            if (!$response) continue;

            $prediksi_PO = (int) round($response['prediksi']);
            $jumlah_po = (int) $historical->sum('jumlah');
            $historyPo = Forecasting::sum('jumlah_prediksi');

            $prediksi_list[] = [
                'produk_id' => $id_produk,
                'produk' => $produk->nama_produk,
                'prediksi' => $prediksi_PO,
                'jumlah_po' => $jumlah_po,
                'deviasi' => abs($historyPo - $jumlah_po),
            ];

            if ($currentHour >= 15 && $currentHour < 24) {
                Forecasting::updateOrCreate(
                    [
                        'id_produk' => $id_produk,
                        'tanggal_prediksi' => $tomorrow->toDateString(),
                    ],
                    ['jumlah_prediksi' => $prediksi_PO]
                );
            }
        }

        $total_po_minggu_ini = $this->getTotalPOMingguIni();
        $average_deviation = $this->getAverageDeviation();
        $win_rate_7hari = $this->getWinRate7Hari();
        $rekomendasi = $this->getRekomendasiProduk($today);
        $chart_data = $this->buildChartData($produk_ids, $prediksi_list, $today);

        return view('forecasting.index', compact(
            'prediksi_list',
            'chart_data',
            'total_po_minggu_ini',
            'average_deviation',
            'win_rate_7hari',
            'rekomendasi'
        ))->with([
            'today_date' => $today->toDateString(),
            'tomorrow_date' => $tomorrow->toDateString(),
            'today_label' => $today->translatedFormat('l'),
            'tomorrow_label' => $tomorrow->translatedFormat('l'),
        ]);
    }

    private function getProdukAktif14Hari()
    {
        return DetailPemesanan::whereDate('created_at', '>=', Carbon::now()->subDays(14))
            ->pluck('id_produk')
            ->unique();
    }

    private function getDataHistoris($id_produk)
    {
        return DetailPemesanan::join('pemesanan', 'pemesanan.id_pemesanan', '=', 'detail_pemesanan.id_pemesanan')
            ->where('detail_pemesanan.id_produk', $id_produk)
            ->orderBy('pemesanan.tanggal_pemesanan', 'desc')
            ->select('detail_pemesanan.*', 'pemesanan.tanggal_pemesanan')
            ->take(14)
            ->get();
    }

    private function getLagFeatures($historical)
    {
        return [
            'Lag_1' => $historical->get(0)->jumlah ?? 0,
            'Lag_3' => $historical->get(2)->jumlah ?? 0,
            'Lag_7' => $historical->get(6)->jumlah ?? 0,
            'Lag_14' => $historical->get(13)->jumlah ?? 0,
        ];
    }

    private function getRollingFeatures($historical)
    {
        $last_7 = $historical->take(7)->pluck('jumlah')->toArray();
        $last_14 = $historical->pluck('jumlah')->toArray();

        return [
            'RollingMean_7' => $this->avg($last_7),
            'RollingStd_7' => $this->std($last_7),
            'RollingMean_14' => $this->avg($last_14),
            'RollingStd_14' => $this->std($last_14),
        ];
    }

    private function getDataInput($produk, $historical, $lags, $rolling, $today)
    {
        return [
            'Produk' => $produk->nama_produk,
            'Harga' => (float)$produk->harga,
            'Hari' => $today->format('l'),
            'Bulan' => $today->format('F'),
            'Event_Hari_Besar' => 0,
            'Promo' => $produk->promo ?? 'tidak ada',
            'Total_Pendapatan_PO' => (float)$historical->sum('total_harga'),
            'Tahun' => (int)$today->year,
            'WeekOfYear' => (int)$today->weekOfYear,
            'DayOfMonth' => (int)$today->day,
            ...$lags,
            ...$rolling
        ];
    }

    private function callForecastAPI($data, $produkId)
    {
        $apiUrl = 'http://pesonahacker123.pythonanywhere.com/predict';
        try {
            $response = Http::timeout(15)->post($apiUrl, $data);
            if ($response->successful() && isset($response->json()['prediksi'])) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error("API request failed for product {$produkId}: " . $e->getMessage());
        }
        return null;
    }

    private function getTotalPOMingguIni()
    {
        return DetailPemesanan::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->sum('jumlah');
    }

    private function getAverageDeviation()
    {
        $data = Forecasting::whereBetween('tanggal_prediksi', [
                Carbon::today()->subDays(6),
                Carbon::today()
            ])
            ->get()
            ->map(function ($f) {
                $real = DetailPemesanan::where('id_produk', $f->id_produk)
                    ->whereDate('created_at', $f->tanggal_prediksi)
                    ->sum('jumlah');
                return abs($f->jumlah_prediksi - $real);
            });
        return $data->count() ? $data->avg() : 0;
    }

    private function getWinRate7Hari()
    {
        return Forecasting::where('tanggal_prediksi', '>=', Carbon::now()->subDays(7))
            ->avg('jumlah_prediksi') ?? 0;
    }

    private function getRekomendasiProduk($today)
    {
        return DetailPemesanan::select('id_produk', DB::raw('SUM(jumlah) as total'))
            ->whereDate('created_at', $today)
            ->groupBy('id_produk')
            ->orderByDesc('total')
            ->limit(6)
            ->get()
            ->map(function ($item) {
                $produk = Produk::find($item->id_produk);
                return [
                    'produk' => $produk->nama_produk ?? 'Produk Tidak Ditemukan',
                    'terjual' => $item->total
                ];
            });
    }

    private function buildChartData($produk_ids, $prediksi_list, $today)
    {
        $chart_data = [];
        $tomorrow = $today instanceof Carbon ? $today->copy()->addDay() : Carbon::now()->addDay();

        foreach ($produk_ids as $id_produk) {
            $produk = Produk::find($id_produk);
            if (!$produk) continue;

            $real_map = DetailPemesanan::where('id_produk', $id_produk)
                ->whereDate('created_at', '>=', Carbon::now()->subDays(6))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('SUM(jumlah) as total'))
                ->orderBy('tanggal')
                ->pluck('total', 'tanggal')
                ->toArray();

            $db_prediksi_map = Forecasting::where('id_produk', $id_produk)
                ->whereDate('tanggal_prediksi', '>=', Carbon::now()->subDays(6))
                ->orderBy('tanggal_prediksi')
                ->pluck('jumlah_prediksi', 'tanggal_prediksi')
                ->toArray();

            $api_prediksi_today = collect($prediksi_list)->firstWhere('produk_id', $id_produk);
            if ($api_prediksi_today) {
                $db_prediksi_map[$tomorrow->toDateString()] = $api_prediksi_today['prediksi'];
            }

            $chart_data[] = [
                'produk_id' => $id_produk,
                'produk' => $produk->nama_produk,
                'real' => $this->fill7Days($real_map, $today),
                'prediksi' => $this->fill7Days($db_prediksi_map, $today, true),
            ];
        }

        return $chart_data;
    }

    private function fill7Days($data_map, $today, $isPrediksi = false)
    {
        $result = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = $today->copy()->subDays($i)->toDateString();
            $result[] = $data_map[$d] ?? 0;
        }
        if ($isPrediksi) {
            $tomorrow = $today->copy()->addDay()->toDateString();
            $result[] = $data_map[$tomorrow] ?? 0;
        }
        return array_map(fn($v) => (int)$v, $result);
    }

    private function avg($array)
    {
        return count($array) ? array_sum($array) / count($array) : 0;
    }

    private function std($array)
    {
        if (!count($array)) return 0;
        $mean = $this->avg($array);
        $sum = 0;
        foreach ($array as $value) {
            $sum += pow($value - $mean, 2);
        }
        return sqrt($sum / count($array));
    }
}
