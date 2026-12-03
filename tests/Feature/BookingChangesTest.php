<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** Pilihan panas/dingin, menu akhir pekan, pembatalan, dan ganti jadwal. */
class BookingChangesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function payload(array $items, string $tanggal): array
    {
        return [
            'jenis_acara' => 'Ulang Tahun', 'jumlah_tamu' => '35-50 orang', 'tanggal' => $tanggal, 'jam' => '12:00',
            'items' => $items, 'pembayaran' => 'dp', 'setuju' => true,
        ];
    }

    private function hari(bool $akhirPekan): string
    {
        $d = today()->addWeek();
        while ($d->isWeekend() !== $akhirPekan) {
            $d->addDay();
        }

        return $d->toDateString();
    }

    public function test_drinks_can_be_ordered_hot_and_cold_with_their_own_price(): void
    {
        $user = User::factory()->create();
        $teh = Menu::firstWhere('slug', 'teh');
        $this->assertNotNull($teh->harga_dingin);

        $this->actingAs($user)->postJson('/booking', $this->payload([
            ['id' => 'teh', 'qty' => 10],
            ['id' => 'teh', 'qty' => 20, 'dingin' => true],
        ], $this->hari(false)))->assertCreated();

        $items = $user->bookings()->sole()->items()->with('menu')->orderBy('dingin')->get();
        $this->assertSame([$teh->harga, $teh->harga_dingin], $items->pluck('harga_satuan')->all());
        $this->assertSame(['Teh (panas)', 'Teh (dingin)'], $items->pluck('nama_label')->all());
        $this->assertSame(10 * $teh->harga + 20 * $teh->harga_dingin, $user->bookings()->sole()->total_harga);
    }

    public function test_cold_choice_and_duplicates_are_rejected(): void
    {
        $user = User::factory()->create();

        // nasi putih tidak punya harga dingin; teh panas dikirim dua kali
        $this->actingAs($user)->postJson('/booking', $this->payload([
            ['id' => 'nasi-putih', 'qty' => 5, 'dingin' => true],
            ['id' => 'teh', 'qty' => 5],
            ['id' => 'teh', 'qty' => 5],
        ], $this->hari(false)))->assertUnprocessable()->assertJsonValidationErrors(['items.0.dingin', 'items.2.id']);

        $this->assertSame(0, $user->bookings()->count());
    }

    public function test_weekend_menu_only_on_saturday_or_sunday(): void
    {
        $user = User::factory()->create();
        $items = [['id' => 'nugget', 'qty' => 10]];

        $this->actingAs($user)->postJson('/booking', $this->payload($items, $this->hari(false)))
            ->assertUnprocessable()->assertJsonValidationErrors('items.0.id');
        $this->actingAs($user)->postJson('/booking', $this->payload($items, $this->hari(true)))->assertCreated();
    }

    public function test_customer_can_cancel_own_active_booking_only(): void
    {
        $user = User::factory()->create();
        $aktif = Booking::factory()->for($user)->dikonfirmasi()->create(['tanggal' => today()->addDays(5)]);
        $lewat = Booking::factory()->for($user)->dikonfirmasi()->create(['tanggal' => today()->subDay()]);
        $orangLain = Booking::factory()->menunggu()->create(['tanggal' => today()->addDays(5)]);

        $this->actingAs($user)->post(route('bookings.cancel', $aktif))->assertRedirect(route('profile'))->assertSessionHasNoErrors();
        $this->assertSame('dibatalkan', $aktif->fresh()->status);

        // acara sudah lewat atau sudah dibatalkan: tidak bisa dibatalkan lagi
        $this->actingAs($user)->post(route('bookings.cancel', $lewat))->assertSessionHasErrors('batal');
        $this->actingAs($user)->post(route('bookings.cancel', $aktif))->assertSessionHasErrors('batal');
        $this->assertSame('dikonfirmasi', $lewat->fresh()->status);

        $this->actingAs($user)->post(route('bookings.cancel', $orangLain))->assertNotFound();
        $this->assertSame('menunggu', $orangLain->fresh()->status);
    }

    public function test_reschedule_rule_is_h_minus_3_and_once(): void
    {
        $dekat = Booking::factory()->menunggu()->make(['tanggal' => today()->addDays(2)]);
        $jauh = Booking::factory()->menunggu()->make(['tanggal' => today()->addDays(3)]);
        $sudah = Booking::factory()->menunggu()->make(['tanggal' => today()->addDays(10), 'jadwal_diganti_at' => now()]);

        $this->assertFalse($dekat->bisaGantiTanggal());
        $this->assertTrue($jauh->bisaGantiTanggal());
        $this->assertFalse($sudah->bisaGantiTanggal());
    }

    public function test_admin_reschedules_and_cancels(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->dikonfirmasi()->withItems(1)->create(['tanggal' => today()->addDays(10)]);
        BookingItem::query()->where('booking_id', $booking->id)->update(['menu_id' => Menu::firstWhere('slug', 'nasi-putih')->id]);
        $baru = $this->hari(false);

        $this->actingAs($admin)->patch(route('admin.bookings.reschedule', $booking), ['tanggal' => $baru, 'jam' => '15:00'])
            ->assertSessionHasNoErrors();
        $booking->refresh();
        $this->assertSame([$baru, '15.00'], [$booking->tanggal->toDateString(), $booking->jam_label]);
        $this->assertNotNull($booking->jadwal_diganti_at);

        $this->actingAs($admin)->patch(route('admin.bookings.update', $booking), ['aksi' => 'batal'])->assertSessionHasNoErrors();
        $this->assertSame('dibatalkan', $booking->fresh()->status);

        // pesanan yang sudah dibatalkan tidak bisa diganti jadwalnya
        $this->actingAs($admin)->patch(route('admin.bookings.reschedule', $booking), ['tanggal' => $baru, 'jam' => '09:00'])
            ->assertSessionHasErrors('aksi');
    }

    public function test_notification_feeds_show_only_what_each_role_may_see(): void
    {
        $user = User::factory()->create();
        $mine = Booking::factory()->for($user)->menunggu()->create();
        $other = Booking::factory()->menunggu()->create();

        $ids = collect($this->actingAs($user)->getJson('/pesanan/status')->assertOk()->json('pesanan'))->pluck('id');
        $this->assertSame([$mine->id], $ids->all());

        $this->actingAs($user)->getJson('/admin/notifikasi')->assertForbidden();

        $admin = User::factory()->admin()->create();
        $feed = $this->actingAs($admin)->getJson('/admin/notifikasi')->assertOk()->json('pesanan');
        $this->assertContains($other->id, array_column($feed, 'id'));
        $this->assertSame(['id', 'kode', 'nama', 'status', 'label', 'jadwal'], array_keys($feed[0]));
    }

    public function test_guest_has_no_notification_feed(): void
    {
        $this->getJson('/pesanan/status')->assertUnauthorized();
        $this->getJson('/admin/notifikasi')->assertUnauthorized();
    }

    public function test_weekend_menu_booking_cannot_move_to_weekday(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->dikonfirmasi()->create(['tanggal' => $this->hari(true)]);
        BookingItem::factory()->for($booking)->for(Menu::firstWhere('slug', 'nugget'))->create();

        $this->actingAs($admin)->patch(route('admin.bookings.reschedule', $booking), ['tanggal' => $this->hari(false), 'jam' => '10:00'])
            ->assertSessionHasErrors('tanggal');
        $this->assertNull($booking->fresh()->jadwal_diganti_at);
    }
}
