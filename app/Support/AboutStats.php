<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Menu;
use App\Models\Review;

/**
 * Angka dan ulasan unggulan untuk halaman Tentang Kami, diambil dari database.
 */
class AboutStats
{
    /**
     * @return array{rating: ?float, ulasan: int, menu: int, tamu: string}
     */
    public function angka(): array
    {
        $ulasan = Review::count();

        return [
            // Belum ada ulasan: rating null, bukan 0
            'rating' => $ulasan > 0 ? round((float) Review::avg('rating'), 1) : null,
            'ulasan' => $ulasan,
            'menu' => Menu::where('tersedia', true)->count(),
            'tamu' => $this->rentangTamu(),
        ];
    }

    /**
     * @return list<array{nama: string, menu: string, rating: int, komentar: string}>
     */
    public function ulasanPilihan(int $limit = 3): array
    {
        // Satu ulasan per pelanggan: hanya yang terbaru di antara ulasannya yang memenuhi syarat
        return Review::with(['user:id,nama', 'menu:id,nama_menu'])
            ->where('rating', '>=', 4)
            ->whereNotNull('komentar')
            ->where('komentar', '!=', '')
            ->whereNotExists(function ($q) {
                $q->from('reviews as lebih_baru')
                    ->whereColumn('lebih_baru.user_id', 'reviews.user_id')
                    ->where('lebih_baru.rating', '>=', 4)
                    ->whereNotNull('lebih_baru.komentar')
                    ->where('lebih_baru.komentar', '!=', '')
                    ->where(function ($w) {
                        $w->whereColumn('lebih_baru.created_at', '>', 'reviews.created_at')
                            ->orWhere(function ($t) {
                                $t->whereColumn('lebih_baru.created_at', 'reviews.created_at')
                                    ->whereColumn('lebih_baru.id', '>', 'reviews.id');
                            });
                    });
            })
            ->latest()->latest('id')
            ->limit($limit)
            ->get()
            ->map(fn (Review $r) => [
                'nama' => strtok($r->user->nama, ' '),
                'menu' => $r->menu->nama_menu,
                'rating' => $r->rating,
                'komentar' => $r->komentar,
            ])
            ->all();
    }

    // Rentang tamu dari pilihan pertama dan terakhir di Booking::JUMLAH_TAMU, mis. "35-100+"
    private function rentangTamu(): string
    {
        $pilihan = Booking::JUMLAH_TAMU;
        preg_match('/\d+/', reset($pilihan), $awal);
        preg_match('/\d+/', end($pilihan), $akhir);

        return $awal[0].'-'.$akhir[0].'+';
    }
}
