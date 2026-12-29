<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';

    protected $fillable = [
        'id_peserta',
        'id_cabang',
        'tanggal_daftar',
        'status_pendaftaran',
        'keterangan',
    ];

    public function cabangLomba()
    {
        return $this->belongsTo(CabangLomba::class, 'id_cabang', 'id_cabang');
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id_peserta');
    }
}