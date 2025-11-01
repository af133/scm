<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSupply extends Model
{
    protected $table='jenis_supply';
    protected $primaryKey = 'id_jenis_supply';
    protected $fillable=[
        'id_jenis_supply',
        'nama_jenis'
    ];
    public $timestamps = false;
    public function supply(){
        return $this->hasMany(Supply::class, 'id_jenis_supply');
    }
}
