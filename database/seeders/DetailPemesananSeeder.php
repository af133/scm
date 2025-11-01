<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DetailPemesananSeeder extends Seeder
{
    public function run(): void
    {
        $produkHarga = [
            1 => 15000,
            2 => 25000,
            3 => 12000,
            4 => 20000,
            5 => 18000,
            6 => 22000,
            7 => 24000,
        ];

        $today = Carbon::today();

        for ($i = 7; $i >= 0; $i--) {
            $tanggal = $today->copy()->subDays($i);

            // Ambil id pemesanan sesuai tanggal
            $id_pemesanan = DB::table('pemesanan')
                ->whereDate('tanggal_pemesanan', $tanggal)
                ->value('id_pemesanan');

            foreach ($produkHarga as $id_produk => $harga) {
                $jumlah = rand(5, 50);
                $total_harga = $jumlah * $harga;

                DB::table('detail_pemesanan')->insert([
                    'id_pemesanan' => $id_pemesanan,
                    'id_produk' => $id_produk,
                    'jumlah' => $jumlah,
                    'total_harga' => $total_harga,
                    'promo' => rand(0, 1),
                    'created_at' => $tanggal,
                    'updated_at' => $tanggal,
                ]);
            }
        }
    }
}
