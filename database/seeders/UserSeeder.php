<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Mendaftarkan akun admin, gudang, dan produksi.
     */
    public function run(): void
    {
        $users = [
            [
                'id'       => 'USR00000000001',
                'nama'     => 'Administrator System',
                'username' => 'abshadmin@gmail.com',
                'password' => 'admin123',
                'level'    => 'administrator',
                'status'   => 'Y',
            ],
            [
                'id'       => 'USR00000000002',
                'nama'     => 'Petugas Gudang',
                'username' => 'gudang@gmail.com',
                'password' => 'admin123',
                'level'    => 'gudang',
                'status'   => 'Y',
            ],
            [
                'id'       => 'USR00000000003',
                'nama'     => 'Tim Produksi',
                'username' => 'produksi@gmail.com',
                'password' => 'admin123',
                'level'    => 'produksi',
                'status'   => 'Y',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['username' => $user['username']], $user);
        }
    }
}