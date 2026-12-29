<?php

namespace Database\Seeders;

use App\Models\Akun;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@pnlfest.test');
        $password = env('ADMIN_PASSWORD', 'Admin12345!');
        $username = env('ADMIN_USERNAME', 'admin_pnlfest');

        $data = [
            'password' => Hash::make($password),
        ];

        if (Schema::hasColumn('akun', 'username')) {
            $data['username'] = $username;
        }

        if (Schema::hasColumn('akun', 'role')) {
            $data['role'] = 'admin';
        } elseif (Schema::hasColumn('akun', 'level')) {
            $data['level'] = 'admin';
        }

        Akun::updateOrCreate(
            ['email' => $email],
            $data
        );
    }
}