<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use App\Support\AboutStats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        // Tidak perlu hasil build Vite untuk menguji isi halaman.
        $this->withoutVite();
    }

    public function test_about_page_shows_sections_and_live_numbers(): void
    {
        $angka = app(AboutStats::class)->angka();

        $this->get('/tentang-kami')->assertOk()
            ->assertSeeInOrder([
                'Setiap rasa ada ceritanya',
                '<b>'.number_format($angka['rating'], 1).'</b>dari '.$angka['ulasan'].' ulasan',
                "<b>{$angka['menu']}</b>Menu rumahan", '35-100+', 'Tamu per acara',
                'Ruang lapang untuk acara bersama',
                'Area Makan Luas', 'Spot Foto Jendela Roso', 'Playground Anak',
                'Parkir motor dan mobil yang luas', 'Buka setiap hari 08.00 - 17.00 WIB',
                'Mereka sudah merasakannya',
                'Rencanakan acara Anda di sini',
            ])
            ->assertSee(route('booking'), false)
            ->assertSee('https://wa.me/6281213865343', false)
            ->assertDontSee('40+');
    }

    public function test_featured_reviews_show_first_name_and_escape_html(): void
    {
        Review::query()->delete();
        $user = User::factory()->create(['nama' => 'Sari Wulandari']);
        $booking = Booking::factory()->for($user)->selesai()->withItems(1)->create();
        Review::create(['user_id' => $user->id, 'menu_id' => $booking->items->first()->menu_id,
            'booking_id' => $booking->id, 'rating' => 5, 'komentar' => '<script>alert(1)</script> Enak']);

        $this->get('/tentang-kami')
            ->assertSee('Sari')->assertDontSee('Wulandari')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_reviews_and_rating_hidden_when_there_are_none(): void
    {
        Review::query()->delete();

        $this->get('/tentang-kami')->assertOk()
            ->assertDontSee('Mereka sudah merasakannya')
            ->assertDontSee('dari 0 ulasan')
            ->assertSee('Menu rumahan');
    }

    public function test_home_and_about_show_the_same_intro_and_numbers(): void
    {
        Menu::where('slug', 'pepes-tuna')->update(['tersedia' => false]);
        $angka = app(AboutStats::class)->angka();

        foreach (['/', '/tentang-kami'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('Setiap rasa ada ceritanya')
                ->assertSee('Rumah makan Jawa dengan masakan rumahan dan taman luas')
                ->assertSee('<b>'.number_format($angka['rating'], 1).'</b>dari '.$angka['ulasan'].' ulasan', false)
                ->assertSee("<b>{$angka['menu']}</b>Menu rumahan", false)
                ->assertSee("<b>{$angka['tamu']}</b>Tamu per acara", false)
                ->assertDontSee('40+');
        }

        // Di Beranda judulnya h2 (h1 dipakai hero) dan ada tautan ke halaman Tentang Kami
        $this->get('/')
            ->assertSee('<h2>Setiap rasa ada ceritanya</h2>', false)
            ->assertSee('href="'.route('about').'"', false)
            ->assertSee('Selengkapnya tentang kami');
        $this->get('/tentang-kami')
            ->assertSee('<h1>Setiap rasa ada ceritanya</h1>', false)
            ->assertDontSee('Selengkapnya tentang kami');
    }
}
