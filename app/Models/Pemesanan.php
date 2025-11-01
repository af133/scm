<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;
    protected $casts = [
    'tanggal_pemesanan' => 'date', ];


    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    protected $fillable = [
        'nama_pelanggan', 'tanggal_pemesanan', 'total_harga', 'status_pemesanan','no_telp','alamat'
    ];
   

    public function detail()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_pemesanan');
    }
    
}
