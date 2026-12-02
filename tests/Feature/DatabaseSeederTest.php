<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_menu_matches_menu_json(): void
    {
        $this->assertSame(53, Menu::count());
        $this->assertSame(
            ['botok-ontong', 'garang-asem', 'mujair-bumbu', 'pepes-tuna'],
            Menu::where('favorit', true)->orderBy('slug')->pluck('slug')->all(),
        );

        $nasi = Menu::where('slug', 'nasi-putih')->first();
        $this->assertSame(['Menu 12k', 'Nasi'], [$nasi?->kategori, $nasi?->subkategori]);
    }

    public function test_reseeding_keeps_uploaded_photos(): void
    {
        Menu::where('slug', 'nasi-pecel')->update(['foto' => 'menu/x.jpg']);
        Menu::where('slug', 'pepes-tuna')->update(['foto' => 'lain.jpg']);

        $this->seed(MenuSeeder::class);

        // Foto unggahan (mengandung "/") tetap, foto bawaan kembali dari menu.json
        $this->assertSame('menu/x.jpg', Menu::where('slug', 'nasi-pecel')->value('foto'));
        $this->assertSame('pepes-tuna.jpg', Menu::where('slug', 'pepes-tuna')->value('foto'));
    }

    public function test_seeded_reviews_follow_the_review_rules(): void
    {
        $this->assertSame(4, Menu::where('best_seller', true)->count());
        // Setiap menu punya ulasan, bukan hanya beberapa menu acak
        $this->assertSame(0, Menu::doesntHave('reviews')->count());

        foreach (Review::with('booking.items')->get() as $review) {
            // Pemberi ulasan = pemilik booking selesai yang memuat menu tersebut
            $this->assertSame($review->user_id, $review->booking->user_id);
            $this->assertSame('selesai', $review->booking->status);
            $this->assertContains($review->menu_id, $review->booking->items->pluck('menu_id')->all());
            $this->assertContains($review->rating, [1, 2, 3, 4, 5]);
        }
    }

    public function test_bookings_use_form_options_and_correct_totals(): void
    {
        $this->assertTrue(User::where('role', 'admin')->exists());
        $this->assertGreaterThan(0, Booking::count());

        foreach (Booking::with('items')->get() as $booking) {
            $this->assertContains($booking->jenis_acara, Booking::JENIS_ACARA);
            $this->assertContains($booking->jumlah_tamu, Booking::JUMLAH_TAMU);
            $this->assertSame($booking->items->sum('subtotal'), $booking->total_harga);
            $this->assertMatchesRegularExpression('/^PRS-\d{4,}$/', $booking->kode);
        }
    }
}
