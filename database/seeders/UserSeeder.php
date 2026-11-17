<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'kasir@senja.test'],
            [
                'name' => 'kasir01',
                'username' => 'kasir01',
                'role' => 'kasir',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'manajer@senja.test'],
            [
                'name' => 'Rani Manajer',
                'username' => 'rani.manajer',
                'role' => 'manajer',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
    }
}
            

