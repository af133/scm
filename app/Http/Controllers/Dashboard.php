<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pemesanan;
use App\Models\GajiPegawai;
use App\Models\Pemasok;
use App\Models\Supply;
use App\Models\Forecasting;

class Dashboard extends Controller
{
    public function index()
    {
        // Ringkasan data
        $total_produk = Produk::count();
        $total_stok = Produk::sum('stok');
        $total_pemasok = Pemasok::count();
        $total_pemesanan = Pemesanan::count();
        $total_gaji = GajiPegawai::sum('jumlah_gaji');
        $total_supply_pending = Supply::where('status_konfirmasi', 'pending')->count();
        $total_forecast = Forecasting::sum('jumlah_prediksi');
        $produk_habis=Produk::where('stok', '==', 0)->count();

        // Ambil 5 produk terakhir
        $recent_produk = Produk::latest()->take(5)->get();

        // Ambil 5 pesanan terakhir
        $recent_pemesanan = Pemesanan::latest()->take(5)->get();

        return view('dashboard', compact(
            'total_produk',
            'total_stok',
            'total_pemasok',
            'total_pemesanan',
            'total_gaji',
            'total_supply_pending',
            'total_forecast',
            'recent_produk',
            'recent_pemesanan',
            'produk_habis'
        ));
    }
}
