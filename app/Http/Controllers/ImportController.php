<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Produk;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ImportController extends Controller
{
    public function index()
    {
        return view('admin.upload_csv');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt',
        ]);

        $path = $request->file('file')->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        $header = array_shift($rows); // ambil header CSV

        $totalInserted = 0;

        foreach ($rows as $row) {
            if (count($row) < 9) continue;

            $produk = Produk::where('nama_produk', trim($row[1]))->first();
            if (!$produk) continue; // skip kalau produk tidak ditemukan

            $pemesanan = Pemesanan::create([
                'nama_pelanggan' => 'Pelanggan ' . strtoupper(Str::random(4)),
                'no_telp' => '08' . rand(1000000000, 9999999999),
                'alamat' => 'Alamat Random ' . rand(1, 99),
                'tanggal_pemesanan' => Carbon::parse($row[0]),
                'status_pemesanan' => 'selesai',
            ]);

            DetailPemesanan::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'id_produk' => $produk->id_produk,
                'jumlah' => (int) $row[3],
                'total_harga' => (float) $row[8],
                'promo' => strtolower(trim($row[7])) == 'ada' ? 1 : 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $totalInserted++;
        }

        return back()->with('success', "✅ Berhasil import {$totalInserted} baris ke database!");
    }
}
