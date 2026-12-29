<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Akun extends Authenticatable
{
    protected $table = 'akun';
    protected $primaryKey = 'id_akun';

    protected $fillable = [
        'id_role',
        'username',
        'email',
        'google_id',
        'password',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function panitia()
    {
        return $this->hasMany(Panitia::class, 'id_akun', 'id_akun');
    }
}