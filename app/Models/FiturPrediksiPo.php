<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FiturPrediksiPo extends Model
{ protected $table = 'fitur_prediksi_po';
    protected $primaryKey = 'id_fitur';

    protected $fillable = [
        'tanggal',
        'id_produk',
        'lag_1',
        'lag_3',
        'lag_7',
        'lag_14',
        'rolling_mean_7',
        'rolling_std_7',
        'rolling_mean_14',
        'rolling_std_14',
    ];

    // Cast otomatis untuk tanggal jadi instance Carbon (bisa diformat langsung)
    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi ke tabel produk
     * Setiap fitur_prediksi_po dimiliki oleh satu produk
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
