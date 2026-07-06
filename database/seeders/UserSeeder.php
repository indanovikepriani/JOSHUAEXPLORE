<?php

namespace Database\Seeders;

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
        // Membuat akun admin pertama
        User::create([
            'name' => 'Admin ExplorePeak',
            'email' => 'admin@explorepeak.com',
            'password' => Hash::make('admin12345'), // Password dienkripsi dengan aman
            'role' => 'admin', // Mengatur role sebagai admin
        ]);

        // Opsional: Kamu juga bisa menambahkan satu contoh akun user biasa di sini untuk testing
        User::create([
            'name' => 'Randi Pendaki',
            'email' => 'randi@gmail.com',
            'password' => Hash::make('user12345'),
            'role' => 'user', // Mengatur role sebagai user biasa
        ]);
    }
}