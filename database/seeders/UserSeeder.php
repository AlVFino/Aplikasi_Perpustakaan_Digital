<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'pino',
            'email' => 'pino1@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12341234'),
            'role' => 'administrator',
        ]);
        
        // Petugas
        User::create([
            'name' => 'budi',
            'email' => 'budi1@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12341234'),
            'role' => 'petugas',
        ]);

        // Peminjam
        User::create([
            'name' => 'sari',
            'email' => 'sari1@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12341234'),
            'role' => 'peminjam',
        ]);
    }
}
