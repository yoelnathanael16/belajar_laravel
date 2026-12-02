<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    private const KOMENTAR_MAKANAN = [
        5 => ['Enak sekali, bumbunya meresap.', 'Juara, tamu kami semua suka.', 'Rasanya seperti masakan rumah, mantap.', 'Porsinya pas dan masih hangat saat disajikan.', 'Bumbunya khas, bikin kangen kampung.', 'Anak-anak dan orang tua sama-sama suka.', 'Pas untuk acara keluarga.', 'Pasti pesan lagi untuk acara berikutnya.', null],
        4 => ['Enak, cuma kurang pedas sedikit.', 'Rasanya pas, akan pesan lagi.', 'Bumbunya enak, penyajiannya rapi.', 'Enak, porsinya bisa ditambah sedikit.', 'Rasanya mantap, datangnya agak lama.', null],
        3 => ['Lumayan, bisa lebih hangat lagi.', 'Rasanya cukup, porsinya agak kecil.', 'Agak keasinan untuk selera kami.', null],
    ];

    private const KOMENTAR_MINUMAN = [
        5 => ['Segar, cocok untuk siang hari.', 'Rasanya pas, tidak terlalu manis.', 'Tamu kami banyak yang pesan ulang.', 'Wangi dan enak, wajib coba.', null],
        4 => ['Enak, manisnya bisa dikurangi sedikit.', 'Segar dan harganya pas.', 'Enak, gelasnya bisa lebih besar.', null],
        3 => ['Lumayan, agak terlalu manis.', 'Biasa saja, tapi cukup segar.', null],
    ];

    /**
     * Data awal ulasan: setiap menu mendapat 8-15 pelanggan yang pernah memesannya.
     * Mengikuti aturan form ulasan: pemberi ulasan punya booking berstatus selesai yang memuat menu tersebut.
     */
    public function run(): void
    {
        $pelanggan = User::where('role', 'customer')->get();

        // Setiap pelanggan contoh punya 2-3 acara yang sudah lewat; menunya diisi per menu di bawah
        $acara = $pelanggan->mapWithKeys(fn (User $user) => [
            $user->id => Booking::factory()->count(fake()->numberBetween(2, 3))->for($user, 'user')->selesai()->create(),
        ]);

        foreach (Menu::all() as $menu) {
            $komentar = str_contains((string) $menu->tags, 'minuman') ? self::KOMENTAR_MINUMAN : self::KOMENTAR_MAKANAN;
            $jumlah = min(fake()->numberBetween(8, 15), $pelanggan->count());

            foreach ($pelanggan->random($jumlah) as $user) {
                $booking = $acara[$user->id]->random();
                BookingItem::factory()->for($booking)->for($menu)->create();

                // Tidak semua pemesan menulis ulasan
                if (fake()->boolean(15)) {
                    continue;
                }
                $rating = fake()->randomElement([5, 5, 5, 4, 4, 4, 3]);
                $waktu = $booking->tanggal->copy()->addDays(fake()->numberBetween(1, 4));
                $waktu = $waktu->isFuture() ? now() : $waktu;

                Review::create([
                    'user_id' => $user->id,
                    'menu_id' => $menu->id,
                    'booking_id' => $booking->id,
                    'rating' => $rating,
                    'komentar' => fake()->randomElement($komentar[$rating]),
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);
            }
        }

        // Total harga dari subtotal item; acara yang tidak kebagian menu dibuang
        $acara->flatten()->each(function (Booking $booking) {
            $total = $booking->items()->sum('subtotal');
            $total > 0 ? $booking->update(['total_harga' => $total]) : $booking->delete();
        });
    }
}
