<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        for ($i = 0; $i < 10; $i++) {
            Layanan::create([
                'nama' => ucfirst($faker->words(2, true)),
                'harga' => $faker->numberBetween(10000, 150000),
                'durasi_menit' => $faker->numberBetween(15, 90),
                'deskripsi' => $faker->sentence(),
                'status' => $faker->boolean(85),
                'gambar' => null,
            ]);
        }
    }
}
