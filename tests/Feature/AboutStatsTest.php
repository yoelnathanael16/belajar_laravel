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
        $booking = Booking::factory()->for($budi)->selesai()->withItems(4)->create();
        [$m1, $m2, $m3, $m4] = $booking->items->pluck('menu_id')->all();
        $buat = fn ($menu, $rating, $komentar, $menitLalu) => Review::create([
            'user_id' => $budi->id, 'menu_id' => $menu, 'booking_id' => $booking->id,
            'rating' => $rating, 'komentar' => $komentar,
        ])->forceFill(['created_at' => now()->subMinutes($menitLalu)])->save();

        $buat($m1, 5, 'Lama tapi bagus', 30);
        $buat($m2, 3, 'Biasa saja', 1);       // rating < 4: tidak tampil
        $buat($m3, 5, null, 2);               // tanpa komentar: tidak tampil
        $buat($m4, 4, 'Terbaru', 3);

        $ulasan = app(AboutStats::class)->ulasanPilihan();

        $this->assertSame(['Terbaru', 'Lama tapi bagus'], array_column($ulasan, 'komentar'));
        $this->assertSame('Budi', $ulasan[0]['nama']);
        $this->assertSame(Menu::find($m4)->nama_menu, $ulasan[0]['menu']);
        $this->assertSame(4, $ulasan[0]['rating']);
        $this->assertCount(1, app(AboutStats::class)->ulasanPilihan(1));
    }
}
