<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MergeKopiSusuMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_moves_bookings_and_reviews_to_kopi_susu_jahe(): void
    {
        $jahe = Menu::where('slug', 'kopi-susu-jahe')->first() ?? Menu::factory()->create(['slug' => 'kopi-susu-jahe']);
        $susu = Menu::factory()->create(['slug' => 'kopi-susu', 'nama_menu' => 'Kopi Susu']);
        [$ana, $budi] = User::factory()->count(2)->create();

        // Ana memesan keduanya (panas), Budi hanya Kopi Susu dingin
        $keduanya = Booking::factory()->create(['user_id' => $ana->id]);
        BookingItem::factory()->create(['booking_id' => $keduanya->id, 'menu_id' => $jahe->id, 'qty' => 2, 'harga_satuan' => 17000, 'subtotal' => 34000]);
        BookingItem::factory()->create(['booking_id' => $keduanya->id, 'menu_id' => $susu->id, 'qty' => 1, 'harga_satuan' => 15000, 'subtotal' => 15000]);
        $susuSaja = Booking::factory()->create(['user_id' => $budi->id]);
        $dingin = BookingItem::factory()->create(['booking_id' => $susuSaja->id, 'menu_id' => $susu->id, 'qty' => 3, 'dingin' => true, 'harga_satuan' => 16000, 'subtotal' => 48000]);

        Review::create(['user_id' => $ana->id, 'menu_id' => $jahe->id, 'booking_id' => $keduanya->id, 'rating' => 5]);
        Review::create(['user_id' => $ana->id, 'menu_id' => $susu->id, 'booking_id' => $keduanya->id, 'rating' => 3]);
        Review::create(['user_id' => $budi->id, 'menu_id' => $susu->id, 'booking_id' => $susuSaja->id, 'rating' => 4]);

        (require database_path('migrations/2026_12_04_000001_merge_kopi_susu_into_kopi_susu_jahe.php'))->up();

        $this->assertNull(Menu::where('slug', 'kopi-susu')->first());
        $this->assertSame([[$jahe->id, 3, 49000]], $keduanya->items()->get()->map(fn ($i) => [$i->menu_id, $i->qty, $i->subtotal])->all());
        // harga dan pilihan dingin yang sudah tercatat tidak berubah
        $this->assertSame([$jahe->id, true, 16000], [$dingin->fresh()->menu_id, $dingin->fresh()->dingin, $dingin->fresh()->harga_satuan]);

        $ulasan = Review::whereIn('user_id', [$ana->id, $budi->id])->orderBy('user_id')->get();
        $this->assertSame([[$jahe->id, 5], [$jahe->id, 4]], $ulasan->map(fn ($r) => [$r->menu_id, $r->rating])->all());
    }
}
