<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Kategori;
use App\Models\Panitia;
use App\Models\Peserta;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Role Sistem
        $roleAdmin = Role::firstOrCreate(
            ['nama_role' => 'admin'],
            ['deskripsi' => 'Mengelola seluruh data sistem']
        );

        $rolePanitia = Role::firstOrCreate(
            ['nama_role' => 'panitia'],
            ['deskripsi' => 'Mengelola event dan cabang lomba']
        );

        $rolePeserta = Role::firstOrCreate(
            ['nama_role' => 'peserta'],
            ['deskripsi' => 'Mendaftar dan mengikuti kegiatan']
        );

        // 2. Kategori Event
        $kategoris = [
            ['nama_kategori' => 'Seni', 'deskripsi' => 'Kegiatan seni dan budaya'],
            ['nama_kategori' => 'Talkshow', 'deskripsi' => 'Kegiatan talkshow dan seminar'],
            ['nama_kategori' => 'Olahraga', 'deskripsi' => 'Kegiatan olahraga dan pertandingan'],
            ['nama_kategori' => 'Pameran', 'deskripsi' => 'Kegiatan pameran dan bazar'],
        ];

        foreach ($kategoris as $kat) {
            Kategori::firstOrCreate(
                ['nama_kategori' => $kat['nama_kategori']],
                ['deskripsi' => $kat['deskripsi']]
            );
        }

        // 3. Akun Admin (dibuat otomatis oleh sistem dengan hash Bcrypt)
        $adminPassword = env('ADMIN_PASSWORD', 'password123');

        Akun::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@pnlfest.test')],
            [
                'id_role'  => $roleAdmin->getKey(),
                'username' => env('ADMIN_USERNAME', 'admin'),
                'password' => Hash::make($adminPassword),
            ]
        );

        // 4. Akun Pengujian Panitia & Peserta
        $akunPanitia = Akun::updateOrCreate(
            ['email' => 'panitia@pnlfest.test'],
            [
                'id_role'  => $rolePanitia->getKey(),
                'username' => 'panitia',
                'password' => Hash::make('password123'),
            ]
        );

        $akunPeserta = Akun::updateOrCreate(
            ['email' => 'peserta@pnlfest.test'],
            [
                'id_role'  => $rolePeserta->getKey(),
                'username' => 'peserta',
                'password' => Hash::make('password123'),
            ]
        );

        // 5. Data Profil Panitia & Peserta
        Panitia::firstOrCreate(
            ['id_akun' => $akunPanitia->getKey()],
            [
                'id_event'     => null,
                'nama_panitia' => 'Panitia Contoh',
                'jabatan'      => 'Ketua Pelaksana',
                'no_hp'        => '081234567890',
            ]
        );

        Peserta::firstOrCreate(
            ['id_akun' => $akunPeserta->getKey()],
            [
                'nama_lengkap'  => 'Peserta Contoh',
                'nim'           => '2024573010001',
                'prodi'         => 'Teknik Informatika',
                'kelas'         => 'TI 2B',
                'no_hp'         => '081298765432',
                'jenis_kelamin' => 'Perempuan',
            ]
        );
    }
}