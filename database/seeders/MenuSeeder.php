<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Mengisi tabel menus dari resources/data/menu.json (54 menu + daftar favorit).
 *
 * Aman dijalankan berulang: baris dicocokkan lewat slug, jadi menu yang sudah ada
 * diperbarui, bukan diduplikasi. Pemetaan kolom ada di migration
 * 2026_11_30_000001_add_catalog_columns_to_menus_table.
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            File::get(resource_path('data/menu.json')),
            associative: true,
            flags: JSON_THROW_ON_ERROR,
        );

        $favorit = array_flip($data['favorites']);

        foreach ($data['items'] as $item) {
            // "Menu 12k|Sayur Kering" -> kategori "Menu 12k", jenis "Sayur Kering"
            [$kategori, $jenis] = array_pad(explode('|', $item['cat'], 2), 2, null);

            Menu::updateOrCreate(
                ['slug' => $item['id']],
                [
                    'nama_menu' => $item['name'],
                    'keterangan' => $item['desc'] ?: null,
                    'tags' => $item['tags'] ?: null,
                    'kategori' => $kategori,
                    'jenis' => $jenis,
                    'harga' => $item['price'],
                    'satuan' => $item['unit'],
                    'harga_dingin' => $item['cold'] ?: null,
                    'foto' => $item['img'] ?: null,
                    'tersedia' => true,
                    'urutan_favorit' => isset($favorit[$item['id']]) ? $favorit[$item['id']] + 1 : null,
                ],
            );
        }
    }
}
