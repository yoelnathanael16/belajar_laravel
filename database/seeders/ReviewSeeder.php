<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    private const KOMENTAR = [
        5 => ['Enak sekali, bumbunya meresap.', 'Juara, tamu kami semua suka.', 'Rasanya seperti masakan rumah, mantap.', 'Porsinya pas dan masih hangat saat disajikan.', null],
        4 => ['Enak, cuma kurang pedas sedikit.', 'Rasanya pas, akan pesan lagi.', 'Bumbunya enak, penyajiannya rapi.', null],
        3 => ['Lumayan, bisa lebih hangat lagi.', 'Rasanya cukup, porsinya agak kecil.', null],
    ];

    /**
     * Data awal ulasan. Mengikuti aturan yang sama dengan form ulasan:
     * pemberi ulasan punya booking berstatus selesai yang memuat menu tersebut.
     */
    public function run(): void
    {
        // Setiap pelanggan contoh punya dua acara yang sudah lewat
        User::where('role', 'customer')->each(function (User $user) {
            Booking::factory()->count(2)->for($user, 'user')->selesai()
                ->withItems(fake()->numberBetween(4, 7))->create();
        });

        Booking::where('status', 'selesai')->with('items')->get()->each(function (Booking $booking) {
            foreach ($booking->items as $item) {
                // Tidak semua pelanggan menulis ulasan
                if (fake()->boolean(25)) {
                    continue;
                }
                $rating = fake()->randomElement([5, 5, 5, 4, 4, 4, 3]);
                $waktu = $booking->tanggal->copy()->addDays(fake()->numberBetween(1, 4));

                Review::updateOrCreate(
                    ['user_id' => $booking->user_id, 'menu_id' => $item->menu_id],
                    [
                        'booking_id' => $booking->id,
                        'rating' => $rating,
                        'komentar' => fake()->randomElement(self::KOMENTAR[$rating]),
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ],
                );
            }
        });
    }
}
