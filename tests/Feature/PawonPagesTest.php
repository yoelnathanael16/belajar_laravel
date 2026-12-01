<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PawonPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Data menu sekarang dibaca dari tabel menus.
        $this->seed(MenuSeeder::class);

        // Tidak perlu hasil build Vite untuk menguji rute dan view.
        $this->withoutVite();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'home' => ['home', '/'],
            'about' => ['about', '/tentang-kami'],
            'menu' => ['menu', '/menu'],
            'booking' => ['booking', '/booking'],
            'contact' => ['contact', '/hubungi-kami'],
            'login' => ['login', '/masuk'],
            'register' => ['register', '/daftar'],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $name, string $uri): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee('Pawon Ratu Roso')
            ->assertSee(route($name), false);
    }

    public function test_profile_page_renders_for_logged_in_user(): void
    {
        $user = User::factory()->create(['nama' => 'Sari Wulandari']);

        $this->actingAs($user)->get('/profil')
            ->assertOk()
            ->assertSee(route('profile'), false)
            ->assertSee('Sari Wulandari');
    }

    public function test_menu_data_is_embedded_for_menu_page(): void
    {
        $this->get('/menu')
            ->assertOk()
            ->assertSee('id="pawon-menu"', false)
            ->assertSee('Botok Ontong');
    }
}
