<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // admin account
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin12345'),
            'role' => 'admin',
        ]);
        
        // karyawan account
        User::create([
            'name' => 'Karyawan',
            'email' => 'karyawan@gmail.com',
            'password' => bcrypt('karyawan12345'),
            'role' => 'karyawan',
        ]);

        // user account
        User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => hash::make('user12345'),
            'role' => 'user',
        ]);
    }
}
