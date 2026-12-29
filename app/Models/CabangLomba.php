<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CabangLomba extends Model
{
    protected $table = 'cabang_lomba';
    protected $primaryKey = 'id_cabang'; // sesuaikan jika nama PK berbeda

    protected $fillable = [
        'id_event',
        'nama_cabang',
        'tanggal',
        'lokasi',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event', 'id_event');
    }
}