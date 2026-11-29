<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function bookingSelesai(User $user): Booking
    {
        return Booking::factory()->for($user)->selesai()->withItems(2)->create();
    }

    public function test_customer_reviews_menus_from_finished_booking(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingSelesai($user);
        [$a, $b] = $booking->items->pluck('menu_id')->all();

        $this->actingAs($user)->post("/pesanan/{$booking->id}/ulasan", [
            'rating' => [$a => 5, $b => 3],
            'komentar' => [$a => 'Enak sekali'],
        ])->assertRedirect('/profil')->assertSessionHas('status');

        $this->assertSame(5, Review::where(['user_id' => $user->id, 'menu_id' => $a])->value('rating'));
        $this->assertSame('Enak sekali', Review::where(['user_id' => $user->id, 'menu_id' => $a])->value('komentar'));

        // Kirim lagi = ubah ulasan, bukan menambah
        $this->actingAs($user)->post("/pesanan/{$booking->id}/ulasan", ['rating' => [$a => 4]]);
        $this->assertSame(1, Review::where(['user_id' => $user->id, 'menu_id' => $a])->count());
        $this->assertSame(4, Review::where(['user_id' => $user->id, 'menu_id' => $a])->value('rating'));
    }

    public function test_review_rules_owner_finished_and_menu_in_booking(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $booking = $this->bookingSelesai($owner);
        $menuId = $booking->items->first()->menu_id;
        $bukanPesanan = Menu::whereNotIn('id', $booking->items->pluck('menu_id'))->value('id');

        // Bukan pemilik booking
        $this->actingAs($other)->post("/pesanan/{$booking->id}/ulasan", ['rating' => [$menuId => 5]])->assertForbidden();

        // Booking belum selesai
        $menunggu = Booking::factory()->for($owner)->menunggu()->withItems(1)->create();
        $this->actingAs($owner)->post("/pesanan/{$menunggu->id}/ulasan", [
            'rating' => [$menunggu->items->first()->menu_id => 5],
        ])->assertForbidden();

        // Menu yang tidak ada di pesanan
        $this->actingAs($owner)->post("/pesanan/{$booking->id}/ulasan", ['rating' => [$bukanPesanan => 5]])->assertStatus(422);

        // Bintang di luar 1-5
        $this->actingAs($owner)->post("/pesanan/{$booking->id}/ulasan", ['rating' => [$menuId => 9]])->assertSessionHasErrors('rating.' . $menuId);

        // Tamu
        auth()->logout();
        $this->post("/pesanan/{$booking->id}/ulasan", ['rating' => [$menuId => 5]])->assertRedirect('/masuk');

        $this->assertSame(0, Review::where('user_id', $owner->id)->count() + Review::where('user_id', $other->id)->count());
    }

    public function test_menu_page_shows_rating_best_seller_and_ingredients(): void
    {
        $menu = Menu::firstWhere('slug', 'garang-asem');
        $menu->update(['best_seller' => true, 'bahan' => 'Ayam, belimbing wuluh']);
        $user = User::factory()->create(['nama' => 'Sari Wulandari']);
        $booking = Booking::factory()->for($user)->selesai()->create();
        $booking->items()->create(['menu_id' => $menu->id, 'qty' => 1, 'harga_satuan' => $menu->harga, 'subtotal' => $menu->harga]);
        Review::create(['user_id' => $user->id, 'menu_id' => $menu->id, 'booking_id' => $booking->id, 'rating' => 5, 'komentar' => 'Segar']);

        $item = collect($this->get('/menu')->assertOk()->viewData('menu')['items'])->firstWhere('id', 'garang-asem');

        $this->assertTrue($item['best']);
        $this->assertSame(['Ayam', 'belimbing wuluh'], $item['bahan']);
        $this->assertSame($menu->reviews()->count(), $item['nrev']);
        $this->assertEqualsWithDelta($menu->reviews()->avg('rating'), $item['rating'], 0.05);
        // Hanya nama depan pemberi ulasan yang dikirim ke browser
        $this->assertContains('Sari', array_column($item['reviews'], 'by'));
        $this->assertNotContains('Sari Wulandari', array_column($item['reviews'], 'by'));
    }
}
