<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pemesanan';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_pemesanan',
        'id_produk',
        'jumlah',
        'total_harga',
        'promo',
    ];

    /**
     * Relasi ke tabel Pemesanan
     */
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan');
    }

    /**
     * Relasi ke tabel Produk
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }

    /**
     * Relasi ke tabel EventHariBesar
     */
    public function eventHariBesar()
    {
        return $this->belongsTo(EventHariBesar::class, 'id_event');
    }
}
