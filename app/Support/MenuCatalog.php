<?php

namespace App\Support;

use App\Models\Menu;

/**
 * Data menu untuk halaman pelanggan, diambil dari tabel menus.
 *
 * Bentuk datanya sama dengan resources/data/menu.json, supaya JavaScript
 * (resources/js/pawon/menu-data.js) tidak perlu diubah.
 */
class MenuCatalog
{
    /**
     * @return array{favorites: list<string>, items: list<array<string, mixed>>}
     */
    public function all(): array
    {
        // Menu yang dimatikan admin (tersedia = false) tidak tampil di website
        // shortcut: semua ulasan dimuat lalu dipotong 3 terbaru di PHP; cukup untuk puluhan ulasan per menu,
        // ganti dengan query per menu (atau endpoint detail) bila ulasan sudah ribuan
        $menus = Menu::where('tersedia', true)->orderBy('id')
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['reviews' => fn ($q) => $q->with('user:id,nama')->latest()])
            ->get();

        return [
            'favorites' => $menus->where('favorit', true)->pluck('slug')->values()->all(),
            'items' => $menus->map(fn (Menu $m) => [
                'id' => $m->slug,
                'name' => $m->nama_menu,
                'desc' => $m->keterangan ?? '',
                'price' => $m->harga,
                'unit' => $m->satuan,
                'cat' => $m->subkategori ? "{$m->kategori}|{$m->subkategori}" : $m->kategori,
                // Foto bawaan: nama file (dicari Pawon.img), foto unggahan admin: URL lengkap
                'img' => $m->foto && str_contains($m->foto, '/') ? $m->foto_url : ($m->foto ?? ''),
                'cold' => $m->harga_dingin ?? 0,
                'tags' => $m->tags ?? '',
                'about' => $m->deskripsi ?? '',
                'bahan' => $m->bahan ? array_values(array_filter(array_map('trim', explode(',', $m->bahan)))) : [],
                'best' => $m->best_seller,
                'rating' => $m->reviews_count ? round((float) $m->reviews_avg_rating, 1) : null,
                'nrev' => $m->reviews_count,
                // Nama depan saja supaya data pelanggan tidak terpampang penuh
                'reviews' => $m->reviews->take(3)->map(fn ($r) => [
                    'by' => strtok($r->user->nama, ' '),
                    'r' => $r->rating,
                    'c' => $r->komentar ?? '',
                    'at' => $r->created_at->toDateString(),
                ])->values()->all(),
            ])->all(),
        ];
    }
}
