<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use App\Support\AboutStats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutStatsTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_angka_follow_the_database(): void
    {
        $angka = app(AboutStats::class)->angka();

        $this->assertSame(Menu::where('tersedia', true)->count(), $angka['menu']);
        $this->assertSame(Review::count(), $angka['ulasan']);
        $this->assertSame(round((float) Review::avg('rating'), 1), $angka['rating']);
        $this->assertSame('35-100+', $angka['tamu']);

        Menu::where('slug', 'botok-ontong')->update(['tersedia' => false]);
        $this->assertSame($angka['menu'] - 1, app(AboutStats::class)->angka()['menu']);
    }

    public function test_rating_is_null_without_reviews(): void
    {
        Review::query()->delete();

        $angka = app(AboutStats::class)->angka();
        $this->assertNull($angka['rating']);
        $this->assertSame(0, $angka['ulasan']);
        $this->assertSame([], app(AboutStats::class)->ulasanPilihan());
    }

    public function test_featured_reviews_are_recent_good_and_commented(): void
    {
        Review::query()->delete();
        $budi = User::factory()->create(['nama' => 'Budi Santoso']);
        $citra = User::factory()->create(['nama' => 'Citra Dewi']);
        $booking = Booking::factory()->for($budi)->selesai()->withItems(3)->create();
        $bookingCitra = Booking::factory()->for($citra)->selesai()->withItems(1)->create();
        [$m2, $m3, $m4] = $booking->items->pluck('menu_id')->all();
        $m1 = $bookingCitra->items->first()->menu_id;
        $buat = fn ($user, $b, $menu, $rating, $komentar, $menitLalu) => Review::create([
            'user_id' => $user->id, 'menu_id' => $menu, 'booking_id' => $b->id,
            'rating' => $rating, 'komentar' => $komentar,
        ])->forceFill(['created_at' => now()->subMinutes($menitLalu)])->save();

        $buat($citra, $bookingCitra, $m1, 5, 'Lama tapi bagus', 30);
        $buat($budi, $booking, $m2, 3, 'Biasa saja', 1);       // rating < 4: tidak tampil
        $buat($budi, $booking, $m3, 5, null, 2);               // tanpa komentar: tidak tampil
        $buat($budi, $booking, $m4, 4, 'Terbaru', 3);

        $ulasan = app(AboutStats::class)->ulasanPilihan();

        $this->assertSame(['Terbaru', 'Lama tapi bagus'], array_column($ulasan, 'komentar'));
        $this->assertSame('Budi', $ulasan[0]['nama']);
        $this->assertSame(Menu::find($m4)->nama_menu, $ulasan[0]['menu']);
        $this->assertSame(4, $ulasan[0]['rating']);
        $this->assertCount(1, app(AboutStats::class)->ulasanPilihan(1));
    }

    public function test_featured_reviews_show_one_review_per_customer(): void
    {
        Review::query()->delete();
        $ani = User::factory()->create(['nama' => 'Ani Lestari']);
        $bayu = User::factory()->create(['nama' => 'Bayu Pratama']);
        $bookingAni = Booking::factory()->for($ani)->selesai()->withItems(3)->create();
        $bookingBayu = Booking::factory()->for($bayu)->selesai()->withItems(2)->create();
        $buat = fn ($user, $booking, $menu, $komentar, $menitLalu) => Review::create([
            'user_id' => $user->id, 'menu_id' => $menu, 'booking_id' => $booking->id,
            'rating' => 5, 'komentar' => $komentar,
        ])->forceFill(['created_at' => now()->subMinutes($menitLalu)])->save();

        [$a1, $a2, $a3] = $bookingAni->items->pluck('menu_id')->all();
        [$b1, $b2] = $bookingBayu->items->pluck('menu_id')->all();
        $buat($ani, $bookingAni, $a1, 'A1', 1);
        $buat($ani, $bookingAni, $a2, 'A2', 2);
        $buat($ani, $bookingAni, $a3, 'A3', 3);
        $buat($bayu, $bookingBayu, $b1, 'B1', 10);
        $buat($bayu, $bookingBayu, $b2, '', 0);   // komentar kosong: tidak tampil

        $ulasan = app(AboutStats::class)->ulasanPilihan();

        $this->assertSame(['A1', 'B1'], array_column($ulasan, 'komentar'));
        $this->assertSame(['Ani', 'Bayu'], array_column($ulasan, 'nama'));
    }
}
