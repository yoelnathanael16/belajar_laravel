<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    // Semua test class memakai DatabaseSeeder yang sama: SQLite di memori hanya di-seed sekali per run
    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'jenis_acara' => 'Ulang Tahun',
            'jumlah_tamu' => '35-50 orang',
            'tanggal' => now()->addWeek()->toDateString(),
            'jam' => '12:00',
            'items' => [
                ['id' => 'nasi-putih', 'qty' => 40],
                ['id' => 'garang-asem', 'qty' => 10],
            ],
            'pembayaran' => 'dp',
            'setuju' => true,
        ], $override);
    }

    public function test_booking_requires_terms_agreement_and_payment_choice(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/booking', $this->payload(['setuju' => false, 'pembayaran' => 'cicil']))
            ->assertUnprocessable()->assertJsonValidationErrors(['setuju', 'pembayaran']);
        $this->assertSame(0, $user->bookings()->count());

        // total 40 nasi + 10 garang asem > Rp200.000: DP = Rp200.000
        $response = $this->actingAs($user)->postJson('/booking', $this->payload())->assertCreated();
        $booking = $user->bookings()->sole();
        $this->assertNotNull($booking->ketentuan_disetujui_at);
        $this->assertSame(['dp', Booking::DP_MINIMAL], [$response->json('pembayaran'), $response->json('bayar')]);

        // lunas: seluruh total ditransfer, tidak ada sisa
        $response = $this->actingAs($user)->postJson('/booking', $this->payload(['pembayaran' => 'lunas']))->assertCreated();
        $this->assertSame($response->json('total'), $response->json('bayar'));
    }

    public function test_small_total_is_always_paid_in_full(): void
    {
        $user = User::factory()->create();

        // 1 porsi nasi putih jauh di bawah DP minimal: dicatat lunas walau browser memilih DP
        $response = $this->actingAs($user)->postJson('/booking', $this->payload([
            'items' => [['id' => 'nasi-putih', 'qty' => 1]],
        ]))->assertCreated();

        $this->assertSame('lunas', $response->json('pembayaran'));
        $this->assertSame($response->json('total'), $response->json('bayar'));
        $this->assertSame(0, $user->bookings()->sole()->sisa_bayar);
    }

    public function test_guest_cannot_book(): void
    {
        $this->postJson('/booking', $this->payload())->assertUnauthorized();
    }

    public function test_booking_uses_database_prices_not_browser_prices(): void
    {
        $user = User::factory()->create();
        $nasi = Menu::firstWhere('slug', 'nasi-putih');
        $garang = Menu::firstWhere('slug', 'garang-asem');

        // Browser mencoba mengirim harga dan total palsu
        $response = $this->actingAs($user)->postJson('/booking', $this->payload([
            'total' => 1,
            'items' => [
                ['id' => 'nasi-putih', 'qty' => 40, 'price' => 1],
                ['id' => 'garang-asem', 'qty' => 10, 'price' => 1],
            ],
        ]))->assertCreated();

        $booking = $user->bookings()->with('items')->sole();
        $expected = 40 * $nasi->harga + 10 * $garang->harga;

        $response->assertExactJson(['kode' => $booking->kode, 'total' => $expected, 'pembayaran' => 'dp', 'bayar' => $booking->bayar_awal]);
        $this->assertSame($expected, $booking->total_harga);
        $this->assertSame('menunggu', $booking->status);
        $this->assertSame([$nasi->harga, $garang->harga], $booking->items->pluck('harga_satuan')->all());
    }

    public function test_booking_rejects_unavailable_menu_past_date_and_unknown_options(): void
    {
        $user = User::factory()->create();
        Menu::where('slug', 'garang-asem')->update(['tersedia' => false]);

        $this->actingAs($user)->postJson('/booking', $this->payload([
            'jenis_acara' => 'Pernikahan',
            'jumlah_tamu' => '1000 orang',
            'tanggal' => now()->subDay()->toDateString(),
            'jam' => '22:00',
        ]))->assertUnprocessable()->assertJsonValidationErrors([
            'jenis_acara', 'jumlah_tamu', 'tanggal', 'jam', 'items.1.id',
        ]);

        $this->actingAs($user)->postJson('/booking', $this->payload(['items' => []]))
            ->assertUnprocessable()->assertJsonValidationErrors('items');

        $this->assertSame(0, $user->bookings()->count());
    }

    public function test_profile_shows_only_own_bookings(): void
    {
        $user = User::factory()->create();
        $mine = Booking::factory()->for($user)->withItems(2)->create(['status' => 'ditolak', 'alasan_penolakan' => 'Meja penuh.']);
        $other = Booking::factory()->withItems(2)->create();

        $this->actingAs($user)->get('/profil')
            ->assertOk()
            ->assertSee($mine->kode)
            ->assertSee('Meja penuh.')
            ->assertSee('Ditolak')
            ->assertDontSee('"code":"' . $other->kode . '"', false);
    }
}
