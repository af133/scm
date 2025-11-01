<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forecasting extends Model
{
    use HasFactory;
    protected $table = 'forecasting';
    protected $primaryKey = 'id_forecasting';
    protected $fillable = [
        'tanggal_prediksi', 'id_produk', 'jumlah_prediksi'
    ];
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
