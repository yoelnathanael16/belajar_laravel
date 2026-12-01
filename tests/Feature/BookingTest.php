<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Menu;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(MenuSeeder::class);
        // Senin, 7 Des 2026 pukul 10.00 WIB
        Carbon::setTestNow(Carbon::parse('2026-12-07 10:00', 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'jenis_acara' => 'Ulang Tahun',
            'tamu' => '50-70 orang',
            'tanggal' => '2026-12-09', // Rabu
            'jam' => '10:00',
            'items' => [
                ['id' => 'botok-ontong', 'qty' => 40],
                ['id' => 'pepes-tuna', 'qty' => 10],
            ],
        ], $overrides);
    }

    public function test_customer_can_create_booking_with_server_side_prices(): void
    {
        $user = User::factory()->create();
        $botok = Menu::where('slug', 'botok-ontong')->first();
        $tuna = Menu::where('slug', 'pepes-tuna')->first();

        $payload = $this->payload();
        // Harga/total kiriman browser harus diabaikan.
        $payload['items'][0]['price'] = 1;
        $payload['total'] = 1;

        $response = $this->actingAs($user)->postJson('/booking', $payload)->assertCreated();

        $total = 40 * $botok->harga + 10 * $tuna->harga;
        $response->assertJsonPath('total', $total)
            ->assertJsonPath('items.0.name', 'Botok Ontong')
            ->assertJsonPath('items.0.qty', 40)
            ->assertJsonPath('items.0.price', $botok->harga);

        $booking = Booking::with('items')->firstOrFail();
        $this->assertSame($response->json('kode'), $booking->kode_pesanan);
        $this->assertMatchesRegularExpression('/^BK-20261207-[A-Z0-9]{5}$/', $booking->kode_pesanan);
        $this->assertSame($user->user_id, $booking->user_id);
        $this->assertSame('Ulang Tahun', $booking->jenis_acara);
        $this->assertSame(50, $booking->jumlah_tamu);
        $this->assertSame('50-70 orang', $booking->rentangTamu());
        $this->assertSame('2026-12-09', $booking->tanggal->toDateString());
        $this->assertSame('10:00', substr($booking->jam, 0, 5));
        $this->assertSame('menunggu', $booking->status);
        $this->assertSame($total, $booking->total_harga);
        $this->assertCount(2, $booking->items);
        $this->assertSame(40 * $botok->harga, $booking->items->firstWhere('menu_id', $botok->menu_id)->subtotal);
    }

    public function test_guest_cannot_create_booking(): void
    {
        $this->postJson('/booking', $this->payload())->assertUnauthorized();

        $this->assertSame(0, Booking::count());
    }

    public function test_invalid_input_is_rejected(): void
    {
        $user = User::factory()->create();

        $cases = [
            'tanggal' => ['tanggal' => '2026-12-06'],         // kemarin
            'jam' => ['jam' => '20:00'],                      // di luar jam buka
            'tamu' => ['tamu' => '5 orang'],
            'jenis_acara' => ['jenis_acara' => 'Pernikahan'],
            'items' => ['items' => []],
            'items.0.qty' => ['items' => [['id' => 'botok-ontong', 'qty' => 0]]],
            'items.0.id' => ['items' => [['id' => 'tidak-ada', 'qty' => 1]]],
        ];

        foreach ($cases as $field => $override) {
            $this->actingAs($user)->postJson('/booking', $this->payload($override))
                ->assertUnprocessable()
                ->assertJsonValidationErrors($field);
        }

        $this->assertSame(0, Booking::count());
    }

    public function test_unavailable_menu_is_rejected(): void
    {
        Menu::where('slug', 'pepes-tuna')->update(['tersedia' => false]);

        $this->actingAs(User::factory()->create())
            ->postJson('/booking', $this->payload())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('items.1.id');

        $this->assertSame(0, Booking::count());
    }

    public function test_weekend_menu_only_on_saturday_and_sunday(): void
    {
        $weekend = Menu::where('kategori', 'Menu Khusus Weekend')->firstOrFail();
        $user = User::factory()->create();
        $items = ['items' => [['id' => $weekend->slug, 'qty' => 5]]];

        $this->actingAs($user)->postJson('/booking', $this->payload($items)) // Rabu
            ->assertUnprocessable()
            ->assertJsonValidationErrors('items.0.id');

        $this->actingAs($user)->postJson('/booking', $this->payload($items + ['tanggal' => '2026-12-12'])) // Sabtu
            ->assertCreated();
    }

    public function test_booking_page_has_csrf_token_and_store_url(): void
    {
        $this->actingAs(User::factory()->create())->get('/booking')
            ->assertOk()
            ->assertSee('name="csrf-token"', false)
            ->assertSee('data-store="'.route('booking.store').'"', false);
    }
}
