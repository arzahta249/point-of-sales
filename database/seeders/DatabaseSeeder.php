<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama'          => 'Administrator',
                'password_hash' => Hash::make('password123'),
                'role'          => 'admin',
                'status'        => 'aktif',
            ]
        );

        User::firstOrCreate(
            ['username' => 'pemilik'],
            [
                'nama'          => 'Pemilik Toko',
                'password_hash' => Hash::make('password123'),
                'role'          => 'pemilik',
                'status'        => 'aktif',
            ]
        );
    }
}
