<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Simpan bintang + komentar untuk menu di satu booking (form "Beri Ulasan" di Profil).
     * Hanya pemilik booking, hanya booking berstatus selesai, hanya menu yang ada di booking itu.
     */
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->status === 'selesai', 403, 'Ulasan bisa diberikan setelah acara selesai.');

        $menuIds = $booking->items()->pluck('menu_id')->all();

        $data = $request->validate([
            'rating' => ['required', 'array', 'min:1'],
            'rating.*' => ['integer', 'between:1,5'],
            'komentar' => ['array'],
            'komentar.*' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Pilih bintang untuk minimal satu menu.',
            'rating.*.between' => 'Bintang harus antara 1 sampai 5.',
            'komentar.*.max' => 'Komentar maksimal 500 karakter.',
        ]);

        // Menu yang tidak ada di booking ini diabaikan, jadi ulasan tidak bisa ditujukan ke menu lain
        $ratings = array_intersect_key($data['rating'], array_flip($menuIds));
        abort_if($ratings === [], 422, 'Menu tidak ada di pesanan ini.');

        DB::transaction(function () use ($request, $booking, $ratings, $data) {
            foreach ($ratings as $menuId => $rating) {
                Review::updateOrCreate(
                    ['user_id' => $request->user()->id, 'menu_id' => $menuId],
                    [
                        'booking_id' => $booking->id,
                        'rating' => $rating,
                        'komentar' => $data['komentar'][$menuId] ?? null,
                    ],
                );
            }
        });

        return redirect()->route('profile')->with('status', 'Terima kasih, ulasan Anda tersimpan.');
    }
}
