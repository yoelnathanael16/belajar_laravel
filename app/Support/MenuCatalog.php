<?php

namespace App\Support;

use App\Models\Menu;

/**
 * Sumber data menu Pawon Ratu Roso.
 *
 * Membaca tabel menus (diisi MenuSeeder dari resources/data/menu.json) dan
 * mengembalikan struktur yang sama dengan menu.json, karena JS (menu-data.js)
 * membaca bentuk ini apa adanya. Menu dengan tersedia = false tidak ditampilkan.
 */
class MenuCatalog
{
    /**
     * @return array{favorites: list<string>, items: list<array<string, mixed>>}
     */
    public function all(): array
    {
        $menus = Menu::where('tersedia', true)->orderBy('menu_id')->get();

        return [
            'favorites' => $menus
                ->whereNotNull('urutan_favorit')
                ->sortBy('urutan_favorit')
                ->pluck('slug')
                ->values()
                ->all(),
            'items' => $menus->map(fn (Menu $m) => [
                'id' => $m->slug,
                'name' => $m->nama_menu,
                'desc' => (string) $m->keterangan,
                'price' => $m->harga,
                'unit' => $m->satuan,
                'cat' => $m->jenis ? "{$m->kategori}|{$m->jenis}" : $m->kategori,
                'img' => (string) $m->foto,
                'cold' => $m->harga_dingin ?? 0,
                'tags' => (string) $m->tags,
            ])->all(),
        ];
    }
}
