<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supply extends Model
{
    use HasFactory;

    protected $table = 'supply';
    protected $primaryKey = 'id_supply';

    protected $fillable = [
        'id_pemasok', 'jumlah', 'tanggal_supply', 'status_konfirmasi', 'id_jenis_supply', 'nama_supply','gambar'
    ];

    public function pemasok()
    {
        return $this->belongsTo(Pemasok::class, 'id_pemasok');
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_supply');
    }

    public function jenis_supply()
    {
        return $this->belongsTo(JenisSupply::class, 'id_jenis_supply');
    }
}
