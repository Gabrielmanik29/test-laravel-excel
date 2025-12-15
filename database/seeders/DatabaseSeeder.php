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
            ['email' => 'admin@teluhotel.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );

        User::firstOrCreate(
            ['email' => 'gabriel@gmail.com'],
            ['name' => 'Gabriel', 'password' => Hash::make('password')]
        );
    }
}