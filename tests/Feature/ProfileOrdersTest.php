<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Daftar pesanan di halaman Profil: data JSON di <script id="pawon-orders"> yang dibaca
 * resources/js/pawon/profile.js. Bentuknya dibuat di PageController::profile().
 */
class ProfileOrdersTest extends TestCase
{
    use RefreshDatabase;

    // Semua test class memakai DatabaseSeeder yang sama: SQLite di memori hanya di-seed sekali per run
    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /** @return list<array<string, mixed>> */
    private function ordersOnProfile(User $user): array
    {
        $html = $this->actingAs($user)->get('/profil')->assertOk()->getContent();

        $pola = '/<script type="application\/json" id="pawon-orders">(.*?)<\/script>/s';
        $this->assertMatchesRegularExpression($pola, $html);
        preg_match($pola, $html, $m);

        return json_decode($m[1], true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_profile_lists_own_bookings_newest_first_in_js_shape(): void
    {
        $user = User::factory()->create();
        $botok = Menu::where('slug', 'botok-ontong')->firstOrFail();

        $lama = Booking::factory()->for($user)->menunggu()->create([
            'jenis_acara' => 'Ulang Tahun', 'jumlah_tamu' => '50-70 orang',
            'tanggal' => '2026-12-09', 'jam' => '13:00',
            'total_harga' => 40 * $botok->harga, 'pembayaran' => 'dp',
        ]);
        BookingItem::factory()->for($lama)->for($botok)->create(['qty' => 40]);

        $baru = Booking::factory()->for($user)->ditolak('Tanggal sudah penuh.')->create();
        $orangLain = Booking::factory()->create();

        $orders = $this->ordersOnProfile($user);

        $this->assertSame([$baru->kode, $lama->kode], array_column($orders, 'code'));
        $this->assertNotContains($orangLain->kode, array_column($orders, 'code'));

        $this->assertSame([
            'id' => $lama->id,
            'code' => $lama->kode,
            'ev' => 'Ulang Tahun',
            'g' => '50-70 orang',
            'date' => '2026-12-09',
            'time' => '13.00 WIB',
            'items' => [['id' => $botok->id, 'n' => 'Botok Ontong', 'rv' => 'Botok Ontong', 'q' => 40, 'r' => 0, 'c' => '']],
            'total' => 40 * $botok->harga,
            'pay' => 'DP',
            'bayar' => min(Booking::DP_MINIMAL, 40 * $botok->harga),
            'review' => null,
            'status' => 'Menunggu konfirmasi',
            'open' => true,
            'reason' => null,
            // tanggal tetap di atas: nilainya mengikuti hari tes dijalankan
            'cancel' => $lama->bisaDibatalkan() ? route('bookings.cancel', $lama) : null,
            'paid' => false,
            'resched' => $lama->tanggal->gte(today()->addDays(Booking::BATAS_GANTI_TANGGAL_HARI)),
            'reschedDone' => false,
        ], $orders[1]);

        $this->assertSame('Ditolak', $orders[0]['status']);
        $this->assertFalse($orders[0]['open']);
        $this->assertSame('Tanggal sudah penuh.', $orders[0]['reason']);
    }

    public function test_only_pending_and_accepted_bookings_are_in_progress(): void
    {
        $user = User::factory()->create();
        $kode = [];
        foreach (array_keys(Booking::STATUS_LABEL) as $status) {
            $kode[$status] = Booking::factory()->for($user)->create(['status' => $status])->kode;
        }

        $proses = collect($this->ordersOnProfile($user))->where('open', true)->pluck('code')->sort()->values()->all();

        $this->assertSame([$kode['menunggu'], $kode['dikonfirmasi']], $proses);
    }

    public function test_booking_made_through_wizard_shows_on_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/booking', [
            'jenis_acara' => 'Lainnya',
            'jumlah_tamu' => 'Lebih dari 100 orang',
            'tanggal' => now()->addWeek()->toDateString(),
            'jam' => '09:00',
            'items' => [['id' => 'pepes-tuna', 'qty' => 2]],
            'pembayaran' => 'dp',
            'setuju' => true,
        ])->assertCreated();

        $orders = $this->ordersOnProfile($user);

        $this->assertCount(1, $orders);
        $this->assertSame('Lebih dari 100 orang', $orders[0]['g']);
        $this->assertSame('09.00 WIB', $orders[0]['time']);
        $this->assertSame('Pepes Tuna', $orders[0]['items'][0]['n']);
        $this->assertSame(2, $orders[0]['items'][0]['q']);
    }

    public function test_html_in_booking_data_cannot_break_out_of_script_tag(): void
    {
        $user = User::factory()->create();
        Booking::factory()->for($user)->ditolak('</script><script>alert(1)</script>')->create();

        $html = $this->actingAs($user)->get('/profil')->getContent();

        $this->assertStringNotContainsString('<script>alert(1)', $html);
    }
}
