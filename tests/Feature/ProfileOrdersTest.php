<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Menu;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileOrdersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(MenuSeeder::class);
    }

    /** @return list<array<string, mixed>> */
    private function ordersOnProfile(User $user): array
    {
        $html = $this->actingAs($user)->get('/profil')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<script type="application\/json" id="pawon-orders">(.*?)<\/script>/s', $html);
        preg_match('/<script type="application\/json" id="pawon-orders">(.*?)<\/script>/s', $html, $m);

        return json_decode($m[1], true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_profile_lists_own_bookings_newest_first_in_js_shape(): void
    {
        $user = User::factory()->create();
        $botok = Menu::where('slug', 'botok-ontong')->first();

        $lama = Booking::factory()->for($user)->menunggu()->create([
            'kode_pesanan' => 'BK-LAMA', 'jenis_acara' => 'Ulang Tahun', 'jumlah_tamu' => 50,
            'tanggal' => '2026-12-09', 'jam' => '13:00', 'total_harga' => 40 * $botok->harga,
        ]);
        BookingItem::factory()->for($lama)->for($botok)->create(['qty' => 40]);

        Booking::factory()->for($user)->ditolak('Tanggal sudah penuh.')->create(['kode_pesanan' => 'BK-BARU']);
        Booking::factory()->for(User::factory())->create(['kode_pesanan' => 'BK-ORANG-LAIN']);

        $orders = $this->ordersOnProfile($user);

        $this->assertSame(['BK-BARU', 'BK-LAMA'], array_column($orders, 'code'));
        $this->assertSame([
            'code' => 'BK-LAMA',
            'ev' => 'Ulang Tahun',
            'g' => '50-70 orang',
            'date' => '2026-12-09',
            'time' => '13.00 WIB',
            'items' => [['n' => 'Botok Ontong', 'q' => 40, 'p' => $botok->harga]],
            'total' => 40 * $botok->harga,
            'status' => 'Menunggu konfirmasi',
            'proses' => true,
            'alasan' => null,
        ], $orders[1]);

        $this->assertSame('Ditolak', $orders[0]['status']);
        $this->assertFalse($orders[0]['proses']);
        $this->assertSame('Tanggal sudah penuh.', $orders[0]['alasan']);
    }

    public function test_status_tabs(): void
    {
        $user = User::factory()->create();
        foreach (['menunggu', 'dikonfirmasi', 'ditolak', 'selesai', 'dibatalkan'] as $status) {
            Booking::factory()->for($user)->create(['status' => $status, 'kode_pesanan' => "BK-$status"]);
        }

        $proses = collect($this->ordersOnProfile($user))->where('proses', true)->pluck('code')->sort()->values()->all();

        $this->assertSame(['BK-dikonfirmasi', 'BK-menunggu'], $proses);
    }

    public function test_booking_made_through_wizard_shows_on_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/booking', [
            'jenis_acara' => 'Lainnya',
            'tamu' => 'Lebih dari 100 orang',
            'tanggal' => now('Asia/Jakarta')->addDays(3)->toDateString(),
            'jam' => '09:00',
            'items' => [['id' => 'pepes-tuna', 'qty' => 2]],
        ])->assertCreated();

        $orders = $this->ordersOnProfile($user);

        $this->assertCount(1, $orders);
        $this->assertSame('Lebih dari 100 orang', $orders[0]['g']);
        $this->assertSame('09.00 WIB', $orders[0]['time']);
        $this->assertSame('Pepes Tuna', $orders[0]['items'][0]['n']);
    }

    public function test_html_in_booking_data_cannot_break_out_of_script_tag(): void
    {
        $user = User::factory()->create();
        Booking::factory()->for($user)->ditolak('</script><script>alert(1)</script>')->create();

        $html = $this->actingAs($user)->get('/profil')->getContent();

        $this->assertStringNotContainsString('<script>alert(1)', $html);
    }
}
