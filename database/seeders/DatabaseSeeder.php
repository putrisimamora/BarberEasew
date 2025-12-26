<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@barber.com'],
            [
                'nama' => 'Admin Barber',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'status' => 1,
            ]
        );

        $this->call([
            PelangganSeeder::class,
            LayananSeeder::class,
            BookingSeeder::class,
            PembayaranSeeder::class,
        ]);
    }
}
