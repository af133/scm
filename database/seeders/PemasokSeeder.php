<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pemasok;

class PemasokSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_pemasok' => 'PT Maju Jaya'],
            ['nama_pemasok' => 'CV Sumber Makmur'],
            ['nama_pemasok' => 'UD Sentosa Abadi'],
        ];

        foreach ($data as $row) {
            Pemasok::firstOrCreate(['nama_pemasok' => $row['nama_pemasok']]);
        }
    }
}
