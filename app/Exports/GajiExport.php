<?php

namespace App\Exports;

use App\Models\GajiPegawai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GajiExport implements FromCollection, WithHeadings
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate   = $endDate;
    }

    public function collection()
    {
        return GajiPegawai::join('users','gaji_pegawai.id_pegawai','=','users.id')
            ->select('users.name as Nama Pegawai','bulan as Bulan','jumlah_gaji as Jumlah Gaji','tanggal_input as Tanggal Input')
            ->whereBetween('gaji_pegawai.tanggal_input', [$this->startDate, $this->endDate])
            ->get();
    }

    public function headings(): array
    {
        return ['Nama Pegawai', 'Bulan', 'Jumlah Gaji', 'Tanggal Input'];
    }
}
