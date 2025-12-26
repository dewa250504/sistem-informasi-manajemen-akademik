<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matakuliah; // Pastikan Model di-import

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar data yang Anda berikan
        $daftarMatkul = [
            [
                'kode_mk' => 'MK001',
                'nama_mk' => 'Algoritma dan Pemrograman',
                'sks' => 3,
                'semester' => 1,
            ],
            [
                'kode_mk' => 'MK002',
                'nama_mk' => 'Pemrograman Web',
                'sks' => 4,
                'semester' => 3,
            ],
            [
                'kode_mk' => 'MK003',
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'semester' => 3,
            ],
            [
                'kode_mk' => 'MK004',
                'nama_mk' => 'Kecerdasan Buatan',
                'sks' => 3,
                'semester' => 5,
            ],
            [
                'kode_mk' => 'MK006',
                'nama_mk' => 'Kecerdasan Buatan', // Pastikan nama ini benar (duplikat nama MK004?)
                'sks' => 3,
                'semester' => 6,
            ],
            [
                'kode_mk' => 'MK007',
                'nama_mk' => 'Kecerdasan Buatan',
                'sks' => 3,
                'semester' => 5,
            ],
            [
                'kode_mk' => 'MK008',
                'nama_mk' => 'Kecerdasan Buatan',
                'sks' => 3,
                'semester' => 5,
            ],
            [
                'kode_mk' => 'MK009',
                'nama_mk' => 'Kecerdasan Buatan',
                'sks' => 3,
                'semester' => 5,
            ],
        ];

        // Looping agar aman (Cek dulu apakah Kode MK sudah ada?)
        foreach ($daftarMatkul as $data) {
            Matakuliah::firstOrCreate(
                ['kode_mk' => $data['kode_mk']], // Kunci pengecekan (Kode MK harus unik)
                $data                            // Data yang disimpan jika belum ada
            );
        }
    }
}