<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Akun;
use App\Models\Event;

class Panitia extends Model
{
    protected $table = 'panitia';
    protected $primaryKey = 'id_panitia';

   protected $fillable = [
    'id_akun',
    'id_event',
    'nama_ketua',
    'nama_instansi',
    'jabatan',
    'no_hp',
    'logo',
    'instagram',
    'tiktok',
];

    public function akun()
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_event', 'id_event');
    }
}