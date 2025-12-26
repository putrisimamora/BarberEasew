<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pembayaran;
use Carbon\Carbon;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        for ($i = 0; $i < 10; $i++) {
            Pembayaran::create([
                'payer_name' => $faker->name(),
                'amount' => $faker->numberBetween(20000, 200000),
                'method' => $faker->randomElement(['cash','transfer','ewallet']),
                'status' => $faker->randomElement(['unpaid','paid','refunded']),
                'payment_date' => Carbon::now()->subDays(rand(0, 14))->toDateString(),
                'booking_id' => null,
            ]);
        }
    }
}
