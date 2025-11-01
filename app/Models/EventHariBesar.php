<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventHariBesar extends Model
{
    protected $table = 'event_hari_besar';
    protected $primaryKey = 'id_event';

    protected $fillable = [
        'nama_event', 'tanggal_event'
    ];
    public function pemesanan()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_event');
    }
}
