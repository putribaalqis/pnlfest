<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    protected $guarded = [];

    public function event()
    {
        return $this->hasMany(Event::class, 'id_kategori', 'id_kategori');
    }
}