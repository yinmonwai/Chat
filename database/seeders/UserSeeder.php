<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Thu Ta',
            'email' => 'user@gmail.com',
            'password' => bcrypt('123'),
        ]);
        User::create([
            'name' => 'Tbeatz',
            'email' => 'admin@gmail.com',
            'is_admin' => true,
            'password' => bcrypt('123'),
        ]);
    }
}
