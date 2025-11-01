<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supply;
use App\Models\JenisSupply;
use App\Models\Pemasok;

class SupplySeeder extends Seeder
{
    public function run(): void
    {
        // Ambil data referensi
        $allJenis = JenisSupply::all();
        $allPemasok = Pemasok::all();

        // Pastikan data referensi sudah ada
        if ($allJenis->isEmpty() || $allPemasok->isEmpty()) {
            $this->command->warn('⚠️ JenisSupplySeeder dan PemasokSeeder harus dijalankan terlebih dahulu.');
            return;
        }

        // Data contoh
        $data = [
            [
                'nama_supply' => 'Kabel Listrik',
                'jumlah' => 50,
                'tanggal_supply' => now()->subDays(2),
                'status_konfirmasi' => 'pending',
                'id_jenis_supply' => $allJenis->where('nama_jenis', 'Bahan Bangunan')->first()->id_jenis_supply ?? 1,
                'id_pemasok' => $allPemasok->where('nama_pemasok', 'PT Maju Jaya')->first()->id_pemasok ?? 1,
            ],
            [
                'nama_supply' => 'Printer Canon',
                'jumlah' => 10,
                'tanggal_supply' => now()->subDays(5),
                'status_konfirmasi' => 'disetujui',
                'id_jenis_supply' => $allJenis->where('nama_jenis', 'Elektronik')->first()->id_jenis_supply ?? 1,
                'id_pemasok' => $allPemasok->where('nama_pemasok', 'CV Sumber Makmur')->first()->id_pemasok ?? 1,
            ],
            [
                'nama_supply' => 'Pulpen Pilot',
                'jumlah' => 200,
                'tanggal_supply' => now()->subDays(1),
                'status_konfirmasi' => 'pending',
                'id_jenis_supply' => $allJenis->where('nama_jenis', 'Alat Tulis Kantor')->first()->id_jenis_supply ?? 1,
                'id_pemasok' => $allPemasok->where('nama_pemasok', 'UD Sentosa Abadi')->first()->id_pemasok ?? 1,
            ],
        ];

        // Simpan data
        foreach ($data as $row) {
            Supply::create($row);
        }

        $this->command->info('✅ SupplySeeder berhasil dijalankan!');
    }
}
