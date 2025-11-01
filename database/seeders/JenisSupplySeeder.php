<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisSupply;

class JenisSupplySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_jenis' => 'Elektronik'],
            ['nama_jenis' => 'Bahan Bangunan'],
            ['nama_jenis' => 'Alat Tulis Kantor'],
        ];

        foreach ($data as $row) {
            JenisSupply::firstOrCreate(['nama_jenis' => $row['nama_jenis']]);
        }
    }
}
