<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        for ($i = 0; $i < 10; $i++) {
            Booking::create([
                'customer_name' => $faker->name(),
                'service_name' => ucfirst($faker->words(2, true)),
                'booking_date' => Carbon::now()->subDays(rand(0, 14))->toDateString(),
                'status' => $faker->randomElement(['pending','confirmed','completed','cancelled']),
                'notes' => $faker->optional()->sentence(),
            ]);
        }
    }
}
