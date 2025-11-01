<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ForecastingSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        for ($id_produk = 1; $id_produk <= 7; $id_produk++) {
            for ($i = 7; $i >= 0; $i--) {
                $tanggal = $today->copy()->subDays($i);

                DB::table('forecasting')->insert([
                    'tanggal_prediksi' => $tanggal,
                    'id_produk' => $id_produk,
                    'jumlah_prediksi' => rand(10, 100),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
