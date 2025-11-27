<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\DetailPemesanan;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransaksiExport;
use App\Models\GajiPegawai;
use App\Models\User;

class Akumulasi extends Controller
{
    public function index(Request $request)
    {
        $end = $request->end? Carbon::parse($request->end)->addDay()
    : now()->addDay();
        $start = $request->start ? Carbon::parse($request->start) : $end->copy()->subDays(6);
        $kategoriFilter = $request->kategori ?? 'Semua';

        $transaksi = [];

        $penjualan = DetailPemesanan::with(['produk', 'pemesanan'])
            ->whereHas('pemesanan', fn($q) => $q->whereBetween('tanggal_pemesanan', [$start, $end]))
            ->get();

        foreach ($penjualan as $p) {
            $tanggal = $p->pemesanan->tanggal_pemesanan->format('Y-m-d');
            $transaksi[$tanggal][] = [
                'kategori' => 'Penjualan',
                'tipe' => 'masuk',
                'deskripsi' => "{$p->produk->nama_produk} ({$p->jumlah} unit)",
                'jumlah' => $p->total_harga,
                'detail' => ["{$p->produk->nama_produk} x{$p->jumlah} = Rp " . number_format($p->total_harga)],
            ];
        }

        $kewajiban = DetailPemesanan::with('produk.supply', 'pemesanan')
            ->whereHas('produk', fn($q) => $q->whereNotNull('id_supply'))
            ->whereHas('pemesanan', fn($q) => $q->whereBetween('tanggal_pemesanan', [$start, $end]))
            ->get();

        foreach ($kewajiban as $k) {
            $tanggal = $k->pemesanan->tanggal_pemesanan->format('Y-m-d');
            $jumlahBayar = $k->total_harga * 0.9;
            $namaSupply = $k->produk->supply ? $k->produk->supply->nama_supply : 'Unknown';

            $transaksi[$tanggal][] = [
                'kategori' => 'Pembayaran Kewajiban',
                'tipe' => 'keluar',
                'deskripsi' => "Pembayaran ke Supplier: {$namaSupply}",
                'jumlah' => $jumlahBayar,
                'detail' => ["Produk: {$k->produk->nama_produk}, Jumlah bayar: Rp " . number_format($jumlahBayar)],
            ];
        }

        $gajiKaryawan = GajiPegawai::with('pegawai')
            ->whereBetween('tanggal_input', [$start, $end])
            ->get();

        foreach ($gajiKaryawan as $g) {
            $namaPegawai = $g->pegawai?->name ?? 'Pegawai Tidak Dikenal';
            $tanggal = $g->tanggal_input->format('Y-m-d');
            $transaksi[$tanggal][] = [
                'kategori' => 'Pengurangan Gaji Karyawan',
                'tipe' => 'keluar',
                'deskripsi' => "Pembayaran Gaji: {$namaPegawai}",
                'jumlah' => $g->jumlah_gaji,
                'detail' => ["Gaji Bulan Ini: Rp " . number_format($g->jumlah_gaji)],
            ];
        }

        if ($kategoriFilter !== 'Semua') {
            $transaksiTerfilter = [];
            foreach ($transaksi as $tanggal => $items) {
                $filteredItems = collect($items)->filter(fn($item) => $item['kategori'] === $kategoriFilter)->toArray();
                if (!empty($filteredItems)) {
                    $transaksiTerfilter[$tanggal] = $filteredItems;
                }
            }
            $transaksi = $transaksiTerfilter;
        }

        ksort($transaksi);

        return view('akumulasiTransaksi.index', compact('transaksi', 'start', 'end'));
    }

    public function export(Request $request)
    {
        $start = $request->start ? Carbon::parse($request->start) : now()->subDays(6);
        $end = $request->end ? Carbon::parse($request->end) : now();
        $kategori = $request->kategori ?? 'Semua';

        return Excel::download(new TransaksiExport($start, $end, $kategori), 'Transaksi.xlsx');
    }
}
