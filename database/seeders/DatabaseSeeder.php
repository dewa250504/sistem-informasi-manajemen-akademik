<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cukup panggil file seeder lain
        $this->call([
            UserSeeder::class,       // Ini akan menjalankan Admin + Akun Anda + 50 Random
            MataKuliahSeeder::class, 
        ]);
    }
}