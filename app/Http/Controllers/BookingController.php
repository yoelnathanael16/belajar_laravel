<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /**
     * Simpan booking dari form 5 langkah (resources/js/pawon/booking.js).
     * Harga selalu diambil dari database, bukan dari browser.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'jenis_acara' => ['required', Rule::in(Booking::JENIS_ACARA)],
            'jumlah_tamu' => ['required', Rule::in(Booking::JUMLAH_TAMU)],
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'jam' => ['required', Rule::in(Booking::JAM)],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'string', Rule::exists('menus', 'slug')->where('tersedia', true)],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:500'],
            // Minuman dengan harga dingin: satu menu boleh muncul dua kali, sekali panas dan sekali dingin
            'items.*.dingin' => ['sometimes', 'boolean'],
            // DP minimal Rp200.000 atau langsung lunas
            'pembayaran' => ['required', Rule::in(array_keys(Booking::PEMBAYARAN))],
            // Pemesan wajib menyetujui Syarat & Ketentuan (pembayaran tidak bisa dikembalikan, dll.)
            'setuju' => ['accepted'],
        ], [
            'pembayaran.*' => 'Pilih pembayaran: DP atau lunas.',
            'setuju.accepted' => 'Centang persetujuan Syarat & Ketentuan sebelum mengirim booking.',
            'tanggal.after_or_equal' => 'Tanggal booking tidak boleh sebelum hari ini.',
            'items.required' => 'Pilih minimal satu menu.',
            'items.*.id.exists' => 'Ada menu yang sudah tidak tersedia. Muat ulang halaman lalu pilih lagi.',
        ]);

        $menus = Menu::whereIn('slug', array_column($data['items'], 'id'))->get()->keyBy('slug');
        $akhirPekan = Carbon::parse($data['tanggal'])->isWeekend();

        $salah = [];
        $dipilih = [];
        foreach ($data['items'] as $i => $item) {
            $menu = $menus[$item['id']];
            $dingin = (bool) ($item['dingin'] ?? false);
            if ($dingin && ! $menu->harga_dingin) {
                $salah["items.$i.dingin"] = "{$menu->nama_menu} tidak tersedia dingin.";
            } elseif (isset($dipilih[$item['id']][$dingin])) {
                $salah["items.$i.id"] = "{$menu->nama_menu} dipilih dua kali.";
            } elseif ($menu->hanyaAkhirPekan() && ! $akhirPekan) {
                $salah["items.$i.id"] = "{$menu->nama_menu} hanya tersedia untuk acara hari Sabtu dan Minggu.";
            }
            $dipilih[$item['id']][$dingin] = true;
        }
        if ($salah) {
            throw ValidationException::withMessages($salah);
        }

        $items = array_map(function (array $item) use ($menus) {
            $menu = $menus[$item['id']];
            $dingin = (bool) ($item['dingin'] ?? false);
            $harga = $dingin ? $menu->harga_dingin : $menu->harga;

            return [
                'menu_id' => $menu->id,
                'qty' => $item['qty'],
                'dingin' => $dingin,
                'harga_satuan' => $harga,
                'subtotal' => $harga * $item['qty'],
            ];
        }, $data['items']);

        // Satu transaksi: booking tidak pernah tersimpan tanpa itemnya
        $total = array_sum(array_column($items, 'subtotal'));
        // Total tidak lebih dari DP minimal: tidak ada yang tersisa untuk dicicil, jadi dicatat lunas
        $pembayaran = $total <= Booking::DP_MINIMAL ? 'lunas' : $data['pembayaran'];

        $booking = DB::transaction(function () use ($request, $data, $items, $total, $pembayaran) {
            $booking = $request->user()->bookings()->create([
                'jenis_acara' => $data['jenis_acara'],
                'jumlah_tamu' => $data['jumlah_tamu'],
                'tanggal' => $data['tanggal'],
                'jam' => $data['jam'],
                'total_harga' => $total,
                'pembayaran' => $pembayaran,
                'ketentuan_disetujui_at' => now(),
            ]);
            $booking->items()->createMany($items);

            return $booking;
        });

        return response()->json([
            'kode' => $booking->kode,
            'total' => $booking->total_harga,
            'pembayaran' => $booking->pembayaran,
            'bayar' => $booking->bayar_awal,
        ], 201);
    }

    /** Status pesanan milik pelanggan ini, dibaca pop-up notifikasi (resources/js/pawon/notif.js) tiap beberapa detik. */
    public function statuses(Request $request): JsonResponse
    {
        return response()->json(['pesanan' => Booking::ringkasNotifikasi($request->user()->bookings())]);
    }

    /**
     * Pelanggan membatalkan pesanannya sendiri dari Pesanan Saya.
     * Pembayaran yang sudah masuk tidak dikembalikan (Syarat & Ketentuan); admin melihatnya lewat notifikasi.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        // Update bersyarat: status bisa saja sudah diubah admin sejak halaman dibuka
        $berubah = $booking->bisaDibatalkan() && Booking::whereKey($booking->id)
            ->whereIn('status', Booking::AKTIF)->update(['status' => 'dibatalkan']);

        $kembali = redirect()->route('profile')->with('diubah', $booking->id);

        return $berubah
            ? $kembali->with('status', "Pesanan {$booking->kode} dibatalkan.")
            : $kembali->withErrors(['batal' => "Pesanan {$booking->kode} tidak bisa dibatalkan lagi. Hubungi admin lewat WhatsApp."]);
    }
}
