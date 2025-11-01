<?php

namespace App\Exports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Http\Request;

class ProdukExport implements FromCollection, WithHeadings
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Produk::with('supply.pemasok')
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        return $query->map(function($item){
            $supply = $item->supply;
            $pemasok = $supply ? $supply->pemasok : null;

            return [
                'Nama Produk' => $item->nama_produk,
                'Stok' => $supply ? $supply->jumlah : $item->stok,
                'Harga' => $item->harga,
                'Nama Supplier' => $pemasok->nama_pemasok ?? '-',
                'Status Konfirmasi' => $item->status_konfirmasi,
                'Tanggal Dibuat' => $item->created_at->format('Y-m-d'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Produk',
            'Stok',
            'Harga',
            'Nama Supplier',
            'Status Konfirmasi',
            'Tanggal Dibuat',
        ];
    }
}
