<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Labo',
            'email' => 'labo@test.com',
            'password' => Hash::make('123456'),
            'role' => 'labo'
        ]);

        User::create([
            'name' => 'Production',
            'email' => 'prod@test.com',
            'password' => Hash::make('123456'),
            'role' => 'production'
        ]);
    }
}