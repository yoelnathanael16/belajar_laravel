<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /**
     * Simpan booking dari wizard (dikirim booking.js lewat fetch, balasan JSON).
     *
     * Harga TIDAK diambil dari browser: harga satuan, subtotal, dan total dihitung
     * ulang dari tabel menus.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'jenis_acara' => ['required', Rule::in(Booking::JENIS_ACARA)],
            'tamu' => ['required', Rule::in(Booking::RENTANG_TAMU)],
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.now('Asia/Jakarta')->toDateString()],
            'jam' => ['required', Rule::in(Booking::JAM_TERSEDIA)],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.id' => ['required', 'string', 'distinct'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:1000'],
        ], [
            'jenis_acara.*' => 'Pilih jenis acara.',
            'tamu.*' => 'Pilih perkiraan jumlah tamu.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'tanggal.*' => 'Pilih tanggal kedatangan.',
            'jam.*' => 'Pilih jam kedatangan.',
            'items.required' => 'Pilih minimal satu menu.',
            'items.min' => 'Pilih minimal satu menu.',
            'items.*.qty.*' => 'Jumlah porsi harus antara 1 dan 1000.',
            'items.*' => 'Data menu tidak valid.',
        ]);

        $menus = Menu::where('tersedia', true)
            ->whereIn('slug', array_column($data['items'], 'id'))
            ->get()
            ->keyBy('slug');

        $akhirPekan = Carbon::parse($data['tanggal'])->isWeekend();

        foreach ($data['items'] as $i => $item) {
            $menu = $menus->get($item['id']);

            if (! $menu) {
                throw ValidationException::withMessages([
                    "items.$i.id" => 'Ada menu yang sudah tidak tersedia. Muat ulang halaman lalu pilih lagi.',
                ]);
            }

            if ($menu->kategori === 'Menu Khusus Weekend' && ! $akhirPekan) {
                throw ValidationException::withMessages([
                    "items.$i.id" => "{$menu->nama_menu} hanya tersedia hari Sabtu & Minggu.",
                ]);
            }
        }

        $booking = DB::transaction(function () use ($request, $data, $menus) {
            $booking = $request->user()->bookings()->create([
                'kode_pesanan' => Booking::buatKode(),
                'jenis_acara' => $data['jenis_acara'],
                'jumlah_tamu' => array_search($data['tamu'], Booking::RENTANG_TAMU, true),
                'tanggal' => $data['tanggal'],
                'jam' => $data['jam'],
                'status' => 'menunggu',
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                $menu = $menus->get($item['id']);
                $subtotal = $menu->harga * $item['qty'];
                $total += $subtotal;

                $booking->items()->create([
                    'menu_id' => $menu->menu_id,
                    'qty' => $item['qty'],
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                ]);
            }

            $booking->update(['total_harga' => $total]);

            return $booking;
        });

        $booking->load('items.menu');

        return response()->json([
            'kode' => $booking->kode_pesanan,
            'total' => $booking->total_harga,
            'items' => $booking->items->map(fn ($it) => [
                'name' => $it->menu->nama_menu,
                'qty' => $it->qty,
                'price' => $it->harga_satuan,
            ])->all(),
        ], 201);
    }
}
