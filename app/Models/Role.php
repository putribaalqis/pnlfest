<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'role';
    protected $primaryKey = 'id_role';
    protected $guarded = [];

    public function akun()
    {
        return $this->hasMany(Akun::class, 'id_role', 'id_role');
    }
}