<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'nama_produk', 'stok', 'harga', 'deskripsi', 'status_konfirmasi', 'id_supply','gambar','promo'
    ];

    public function supply()
    {
        return $this->belongsTo(Supply::class, 'id_supply');
    }

    public function detailPemesanan()
    {
        return $this->belongsTo(DetailPemesanan::class, 'id_produk');
    }
    public function forecasting()
    {
        return $this->hasMany(Forecasting::class, 'id_produk');
    }
    public function fitur(){
        return $this->hasMany(FiturPrediksiPo::class, 'id_produk');

    }
}

