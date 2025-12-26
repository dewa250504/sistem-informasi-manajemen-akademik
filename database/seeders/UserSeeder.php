<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Mahasiswa; // <--- Jangan lupa import Model Mahasiswa
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run() {
        
        // 1. BUAT AKUN ADMIN (Pakai firstOrCreate agar tidak error duplikat)
        User::firstOrCreate(
            ['username' => 'admin'], // Cek apakah username admin sudah ada?
            [
                'name'     => 'Administrator',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'email'    => 'admin@siakad.com' // Tambahkan email dummy
            ]
        );

        // 2. BUAT AKUN MANUAL ANDA (Opsional: Jika ingin akun khusus)
        User::firstOrCreate(
            ['username' => '1462300037'], 
            [
                'name'     => 'Dewangga Refastino',
                'password' => Hash::make('123456'),
                'role'     => 'mahasiswa',
                'email'    => 'dewangga@mhs.untag.ac.id' // Tambahkan email
            ]
        );

        // 3. GENERATE 50 MAHASISWA RANDOM + USERNYA
        // Logika ini kita pindahkan dari DatabaseSeeder ke sini
        Mahasiswa::factory(50)->create()->each(function ($mhs) {
            User::create([
                'name'      => $mhs->nama,
                'username'  => $mhs->nbi,      // Username pakai NBI
                'email'     => $mhs->email,    // Email dari factory
                'password'  => Hash::make('123456'), 
                'role'      => 'mahasiswa'
            ]);
        });
    }
}