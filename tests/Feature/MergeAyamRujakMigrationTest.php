<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MergeAyamRujakMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_moves_bookings_and_reviews_to_ayam_bakar(): void
    {
        // database test bisa sudah berisi ayam-bakar dari seeder
        $bakar = Menu::where('slug', 'ayam-bakar')->first() ?? Menu::factory()->create(['slug' => 'ayam-bakar']);
        $bakar->update(['nama_menu' => 'Ayam Bakar', 'foto' => 'ayam-rujak.jpg']);
        $rujak = Menu::factory()->create(['slug' => 'ayam-rujak', 'nama_menu' => 'Ayam B. Rujak', 'bahan' => 'Daging ayam, sereh']);
        [$ana, $budi] = User::factory()->count(2)->create();

        // satu booking memesan keduanya, satu booking hanya ayam-rujak
        $keduanya = Booking::factory()->create(['user_id' => $ana->id]);
        BookingItem::factory()->create(['booking_id' => $keduanya->id, 'menu_id' => $bakar->id, 'qty' => 2, 'harga_satuan' => 23000, 'subtotal' => 46000]);
        BookingItem::factory()->create(['booking_id' => $keduanya->id, 'menu_id' => $rujak->id, 'qty' => 1, 'harga_satuan' => 23000, 'subtotal' => 23000]);
        $rujakSaja = Booking::factory()->create(['user_id' => $budi->id]);
        $item = BookingItem::factory()->create(['booking_id' => $rujakSaja->id, 'menu_id' => $rujak->id, 'qty' => 3, 'harga_satuan' => 23000, 'subtotal' => 69000]);

        // Ana mengulas keduanya (ulasan ayam-rujak dibuang), Budi hanya ayam-rujak (dipindah)
        Review::create(['user_id' => $ana->id, 'menu_id' => $bakar->id, 'booking_id' => $keduanya->id, 'rating' => 5]);
        Review::create(['user_id' => $ana->id, 'menu_id' => $rujak->id, 'booking_id' => $keduanya->id, 'rating' => 3]);
        Review::create(['user_id' => $budi->id, 'menu_id' => $rujak->id, 'booking_id' => $rujakSaja->id, 'rating' => 4]);

        (require database_path('migrations/2026_12_02_000001_merge_ayam_rujak_into_ayam_bakar.php'))->up();

        $this->assertNull(Menu::where('slug', 'ayam-rujak')->first());
        $bakar->refresh();
        $this->assertSame('Ayam Bakar Bumbu Rujak', $bakar->nama_menu);
        $this->assertSame('Daging ayam, sereh', $bakar->bahan);
        $this->assertSame('ayam-bakar.jpg', $bakar->foto);

        $this->assertSame([[$bakar->id, 3, 69000]], $keduanya->items()->get()->map(fn ($i) => [$i->menu_id, $i->qty, $i->subtotal])->all());
        $this->assertSame($bakar->id, $item->fresh()->menu_id);

        $ulasan = Review::whereIn('user_id', [$ana->id, $budi->id])->orderBy('user_id')->get();
        $this->assertSame([[$bakar->id, 5], [$bakar->id, 4]], $ulasan->map(fn ($r) => [$r->menu_id, $r->rating])->all());
    }
}
