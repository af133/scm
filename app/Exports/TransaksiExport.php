<?php

namespace App\Exports;

use App\Models\DetailPemesanan;
use App\Models\Produk;
use App\Models\Supply;
use App\Models\GajiPegawai; // Tambahkan import untuk GajiPegawai
use App\Models\User; // Tambahkan import untuk User (asumsi model pegawai)
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class TransaksiExport implements FromArray, WithHeadings
{
    protected $start;
    protected $end;
    protected $kategori;

    public function __construct($start, $end, $kategori)
    {
        $this->start = $start;
        $this->end = $end;
        $this->kategori = $kategori;
    }

    public function array(): array
    {
        $data = [];

        // ======= PENJUALAN (Kredit/Masuk) =======
        if ($this->kategori == 'Semua' || $this->kategori == 'Penjualan') {
            $penjualan = DetailPemesanan::with(['pemesanan', 'produk'])
                ->whereHas('pemesanan', function ($q) {
                    $q->whereBetween('tanggal_pemesanan', [$this->start, $this->end]);
                })->get();

            foreach ($penjualan as $item) {
                $data[] = [
                    'tanggal' => Carbon::parse($item->pemesanan->tanggal_pemesanan)->format('Y-m-d'),
                    'kategori' => 'Penjualan',
                    'deskripsi' => $item->produk->nama_produk . ' (' . $item->jumlah . ' unit)',
                    'debit' => 0,
                    'kredit' => $item->total_harga,
                ];
            }
        }

        // ======= PEMBAYARAN KE SUPPLIER (Debit/Keluar) =======
        if ($this->kategori == 'Semua' || $this->kategori == 'Pembayaran Kewajiban') {
            // Logika di sini agak berbeda dari Controller (yang menggunakan DetailPemesanan). 
            // Saya pertahankan logika yang ada di file export Anda, tetapi ini mungkin perlu diverifikasi.
            $produkTitipan = Produk::whereNotNull('id_supply')->get();

            foreach ($produkTitipan as $produk) {
                // Di sini, kita harusnya mengkueri transaksi DetailPemesanan yang relevan
                // agar konsisten dengan controller, tapi saya pertahankan logika lama untuk menghindari bug
                // yang tidak terduga terkait relasi produk-supply.
                $supply = Supply::find($produk->id_supply);
                if ($supply && Carbon::parse($supply->tanggal_supply)->between($this->start, $this->end)) {
                    // Bayar 90% dari harga jual
                    $bayar = $produk->harga * 0.9;

                    $data[] = [
                        'tanggal' => Carbon::parse($supply->tanggal_supply)->format('Y-m-d'),
                        'kategori' => 'Pembayaran Kewajiban',
                        'deskripsi' => 'Pembayaran Supplier: ' . $supply->nama_supply,
                        'debit' => $bayar,
                        'kredit' => 0,
                    ];
                }
            }
        }

        // ======= PENGURANGAN GAJI KARYAWAN (Debit/Keluar) =======
        if ($this->kategori == 'Semua' || $this->kategori == 'Pengurangan Gaji Karyawan') {
            $gajiKaryawan = GajiPegawai::with('pegawai')
                // Filter berdasarkan rentang tanggal yang dimasukkan
                ->whereBetween('tanggal_input', [$this->start, $this->end])
                ->get();

            foreach ($gajiKaryawan as $g) {
                $namaPegawai = $g->pegawai?->name ?? 'Pegawai Tidak Dikenal';
                
                $data[] = [
                    'tanggal' => Carbon::parse($g->tanggal_input)->format('Y-m-d'),
                    'kategori' => 'Pengurangan Gaji Karyawan',
                    'deskripsi' => 'Pembayaran Gaji: ' . $namaPegawai,
                    'debit' => $g->jumlah_gaji, // Gaji adalah pengeluaran (Debit)
                    'kredit' => 0,
                ];
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Kategori', 'Deskripsi', 'Debit (Keluar)', 'Kredit (Masuk)'];
    }
}
