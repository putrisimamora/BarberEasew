<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        for ($i = 0; $i < 10; $i++) {
            Pelanggan::create([
                'nama' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'hp' => $faker->numerify('08##########'),
                'gender' => $faker->randomElement(['laki-laki','perempuan']),
                'alamat' => $faker->address(),
                'catatan' => $faker->sentence(),
                'status' => $faker->boolean(80),
            ]);
        }
    }
}
