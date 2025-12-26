<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Gunakan Faker bahasa Indonesia
        $faker = \Faker\Factory::create('id_ID');

        return [
            // NBI Random 10 digit
            'nbi'           => $faker->unique()->numerify('1462#####'), 
            'nama'          => $faker->name(),
            'email'         => $faker->unique()->safeEmail(),
            'jurusan'       => $faker->randomElement(['Teknik Informatika', 'Sistem Informasi', 'Teknik Industri', 'Teknik Sipil', 'Psikologi']),
            
            // Data Pribadi
            'tempat_lahir'  => $faker->city(),
            'tanggal_lahir' => $faker->date('Y-m-d', '2005-01-01'), // Kelahiran max 2005
            'jenis_kelamin' => $faker->randomElement(['L', 'P']),
            'agama'         => $faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha']),
            
            // Alamat
            'alamat'        => $faker->address(),
            'provinsi'      => $faker->state(),
            'kabupaten'     => $faker->city(),
            'kodepos'       => $faker->postcode(),
            'telepon'       => $faker->phoneNumber(),
            
            // Akademik & Ortu
            'tahun_masuk'   => $faker->randomElement(['2021', '2022', '2023', '2024']),
            'nama_ayah'     => $faker->name('male'),
            'nama_ibu'      => $faker->name('female'),
            
            // Foto dikosongi dulu (null)
            'foto'          => null, 
        ];
    }
}