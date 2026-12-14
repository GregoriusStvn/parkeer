<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'username' => 'admin_steven',
                'nama_lengkap' => 'Gregorius Steven',
                'password' => Hash::make('12345'),
                'role' => 'admin',
                'status_aktif' => true,
            ],
            [
                'username' => 'petugas_agung',
                'nama_lengkap' => 'Agung Setyo',
                'password' => Hash::make('12345'),
                'role' => 'petugas',
                'status_aktif' => true,
            ],
            [
                'username' => 'owner_andi',
                'nama_lengkap' => 'Andi Wijaya',
                'password' => Hash::make('12345'),
                'role' => 'owner',
                'status_aktif' => true,
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
