<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Data produk unik yang diekstrak dari data penjualan dan harga
        $produkData = [
            [
                'nama_produk' => 'Bolu tape kecil',
                'harga' => 25000.00,
                'stok' => 50, // Default stok
                'deskripsi' => 'Bolu lembut dengan rasa tape manis dan sedikit asam.',
            ],
            [
                'nama_produk' => 'Bolu tape besar',
                'harga' => 45000.00,
                'stok' => 40,
                'deskripsi' => 'Versi besar dari Bolu tape, cocok untuk acara keluarga.',
            ],
            [
                'nama_produk' => 'Prol tape kecil',
                'harga' => 30000.00,
                'stok' => 60,
                'deskripsi' => 'Kue Prol dengan fermentasi tape yang khas, porsi personal.',
            ],
            [
                'nama_produk' => 'Prol tape besar',
                'harga' => 47000.00,
                'stok' => 35,
                'deskripsi' => 'Prol tape dalam ukuran besar, kaya rasa dan tekstur.',
            ],
            [
                'nama_produk' => 'Kukis bawang',
                'harga' => 45000.00,
                'stok' => 70,
                'deskripsi' => 'Kukis gurih dengan aroma dan rasa bawang yang kuat.',
            ],
            [
                'nama_produk' => 'Rolecake kopi',
                'harga' => 35000.00,
                'stok' => 55,
                'deskripsi' => 'Kue gulung dengan *filling* krim kopi yang lezat.',
            ],
            [
                'nama_produk' => 'Bolu buah naga',
                'harga' => 30000.00,
                'stok' => 45,
                'deskripsi' => 'Bolu dengan warna alami dan rasa manis segar dari buah naga.',
            ],
        ];

        foreach ($produkData as $data) {
            DB::table('produk')->insert([
                'nama_produk' => $data['nama_produk'],
                'stok' => $data['stok'],
                'harga' => $data['harga'],
                'deskripsi' => $data['deskripsi'],
                'promo' => null, // Diset null karena tidak ada info promo spesifik
                'gambar' => null, // Diset null
                'status_konfirmasi' => 'disetujui', // Asumsi produk ini siap dijual
                'id_supply' => null, // Diset null sesuai permintaan
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
