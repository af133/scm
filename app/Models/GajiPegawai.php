<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GajiPegawai extends Model
{
    use HasFactory;

    protected $table = 'gaji_pegawai';
    protected $primaryKey = 'id_gaji';
    protected $fillable = [
        'id_pegawai',  'jumlah_gaji', 'tanggal_input'
    ];
    protected $casts = [
    'tanggal_input' => 'date',
];

   public function pegawai()
{
    return $this->belongsTo(User::class, 'id_pegawai');
}

}
