<?php

namespace Tests\Feature;

use App\Models\Menu;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Isi katalog vs menu.json dan menu yang disembunyikan sudah diuji di PawonPagesTest;
 * di sini: MenuSeeder aman dijalankan ulang.
 */
class MenuCatalogTest extends TestCase
{
    use RefreshDatabase;

    // Semua test class memakai DatabaseSeeder yang sama: SQLite di memori hanya di-seed sekali per run
    protected $seed = true;

    public function test_seeder_can_run_twice_without_duplicates(): void
    {
        $idSebelum = Menu::orderBy('slug')->pluck('id', 'slug')->all();

        $this->seed(MenuSeeder::class);

        $this->assertSame(54, Menu::count());
        // Baris lama diperbarui, bukan dibuat ulang: booking_items dan ulasan tetap menunjuk menu yang sama
        $this->assertSame($idSebelum, Menu::orderBy('slug')->pluck('id', 'slug')->all());
    }

    public function test_reseeding_keeps_menus_hidden_by_admin_hidden(): void
    {
        Menu::where('slug', 'pepes-tuna')->update(['tersedia' => false]);

        $this->seed(MenuSeeder::class);

        $this->assertFalse(Menu::where('slug', 'pepes-tuna')->value('tersedia'));
    }
}
