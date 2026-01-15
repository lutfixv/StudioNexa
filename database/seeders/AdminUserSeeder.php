<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'lfxvyz06339@gmail.com'],
            [
                'name'     => 'Admin Studio Nexa',
                'password' => Hash::make('marsa2505'), // ganti nanti
                'role'     => 'admin',
            ]
        );
    }
}
