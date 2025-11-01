<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    use HasFactory;

    protected $table = 'pemasok';
    protected $primaryKey = 'id_pemasok';
    protected $fillable = [
        'nama_pemasok', 'alamat', 'no_telp'
    ];

  

    public function supply()
    {
        return $this->hasMany(Supply::class, 'id_pemasok');
    }
}
