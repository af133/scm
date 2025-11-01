<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin account
        User::updateOrCreate(
            ['email' => 'admin@latansan.test'],
            [
                'name' => 'Admin Latansan',
                'email' => 'admin@latansan.test',
                'email_verified_at' => now(),
                'password' => Hash::make('AdminPass123!'),
                'remember_token' => Str::random(10),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@latansan.test'],
            [
                'name' => 'User Latansan',
                'email' => 'user@latansan.test',
                'email_verified_at' => now(),
                'password' => Hash::make('UserPass123!'), 
                'remember_token' => Str::random(10),
                'role' => 'pegawai',
            ]
        );
    }
}
