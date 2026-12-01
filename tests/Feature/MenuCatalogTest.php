<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Support\MenuCatalog;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class MenuCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_from_database_matches_menu_json(): void
    {
        $this->seed(MenuSeeder::class);

        $json = json_decode(File::get(resource_path('data/menu.json')), true);

        $this->assertSame($json, app(MenuCatalog::class)->all());
    }

    public function test_seeder_can_run_twice_without_duplicates(): void
    {
        $this->seed(MenuSeeder::class);
        $this->seed(MenuSeeder::class);

        $this->assertSame(54, Menu::count());
    }

    public function test_unavailable_menus_are_hidden(): void
    {
        $this->seed(MenuSeeder::class);
        Menu::where('slug', 'pepes-tuna')->update(['tersedia' => false]);

        $catalog = app(MenuCatalog::class)->all();

        $this->assertNotContains('pepes-tuna', array_column($catalog['items'], 'id'));
        $this->assertNotContains('pepes-tuna', $catalog['favorites']);
        $this->assertCount(53, $catalog['items']);
    }
}
