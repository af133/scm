<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PemesananSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        for ($i = 7; $i >= 0; $i--) {
            $tanggal = $today->copy()->subDays($i);

            DB::table('pemesanan')->insert([
                'nama_pelanggan' => 'Pelanggan ' . ($i + 1),
                'no_telp' => '08123' . rand(100000, 999999),
                'alamat' => 'Jl. Contoh No.' . rand(1, 50),
                'tanggal_pemesanan' => $tanggal,
                'status_pemesanan' => 'selesai',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
