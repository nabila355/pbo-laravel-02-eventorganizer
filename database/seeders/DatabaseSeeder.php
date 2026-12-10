<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@eventorganizer.test'],
            [
                'name' => 'Admin EO',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@eventorganizer.test'],
            [
                'name' => 'Staff EO',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );
    }
}
