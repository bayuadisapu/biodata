<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin System',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin',
                'age' => 25,
                'country' => 'Indonesia',
                'is_active' => true,
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'Normal User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'user',
                'age' => 20,
                'country' => 'Indonesia',
                'is_active' => true,
            ]
        );
    }
}
