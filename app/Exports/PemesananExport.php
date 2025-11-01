<?php

namespace App\Exports;

use App\Models\Pemesanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PemesananExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // gunakan nama relasi yang benar: 'detail'
        return Pemesanan::with(['detail.produk'])->get();
    }

    public function map($pemesanan): array
    {
        // akses juga dengan nama relasi 'detail'
        $produkList = $pemesanan->detail->map(function ($detail) {
            return "{$detail->produk->nama_produk} (x{$detail->jumlah})";
        })->implode(', ');

        return [
            $pemesanan->id_pemesanan,
            $pemesanan->nama_pelanggan,
            $pemesanan->tanggal_pemesanan->format('d-m-Y'),
            $produkList,
            $pemesanan->total_harga,
            $pemesanan->status_pemesanan,
        ];
    }

    public function headings(): array
    {
        return [
            'ID Pemesanan',
            'Nama Pelanggan',
            'Tanggal Pemesanan',
            'Produk Dipesan',
            'Total Harga',
            'Status Pemesanan',
        ];
    }
}
