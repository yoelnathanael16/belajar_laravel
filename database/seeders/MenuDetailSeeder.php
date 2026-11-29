<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class MenuDetailSeeder extends Seeder
{
    /**
     * Isi deskripsi, bahan, dan label Best Seller dari resources/data/menu-detail.json.
     * Meng-update menu yang sudah ada berdasarkan slug, jadi bisa dijalankan di database yang sudah terisi:
     * php artisan db:seed --class=MenuDetailSeeder (menimpa isian admin untuk kolom-kolom ini).
     */
    public function run(): void
    {
        $detail = json_decode(File::get(resource_path('data/menu-detail.json')), true, flags: JSON_THROW_ON_ERROR);

        foreach ($detail['items'] as $slug => $isi) {
            Menu::where('slug', $slug)->update([
                'deskripsi' => $isi['about'],
                'bahan' => $isi['bahan'],
                'best_seller' => in_array($slug, $detail['bestsellers'], true),
            ]);
        }
    }
}
