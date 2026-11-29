<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: users & menus dulu, baru bookings (beserta booking_items), lalu ulasan
        $this->call([
            UserSeeder::class,
            MenuSeeder::class,
            MenuDetailSeeder::class,
            BookingSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
