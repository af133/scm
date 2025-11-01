<?php

namespace App\Exports;

use App\Models\Supply;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SupplyExport implements FromCollection, WithHeadings
{
    protected $start;
    protected $end;

    public function __construct($start, $end)
    {
        $this->start = $start;
        $this->end   = $end;
    }

    public function collection()
    {
        return Supply::with('pemasok', 'jenis_supply')
            ->when($this->start && $this->end, function($query){
                $query->whereBetween('tanggal_supply', [$this->start, $this->end]);
            })
            ->get()
            ->map(function($s){
                return [
                    'Nama' => $s->nama_supply,
                    'Jumlah' => $s->jumlah,
                    'Tanggal' => $s->tanggal_supply,
                    'Jenis Barang' => $s->jenis_supply->nama_jenis ?? '-',
                    'Nama Supplier' => $s->pemasok->nama_pemasok ?? '-',
                    'Status Konfirmasi' => $s->status_konfirmasi,
                ];
            });
    }

    public function headings(): array
    {
        return ['Nama','Jumlah','Tanggal','Jenis Barang','Nama Supplier','Status Konfirmasi'];
    }
}
