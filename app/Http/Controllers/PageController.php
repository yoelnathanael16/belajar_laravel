<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\AboutStats;
use App\Support\MenuCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(private readonly MenuCatalog $catalog)
    {
    }

    public function home(AboutStats $stats): View
    {
        return view('pawon.home', ['menu' => $this->catalog->all(), 'angka' => $stats->angka()]);
    }

    public function about(AboutStats $stats): View
    {
        return view('pawon.about', ['angka' => $stats->angka(), 'ulasan' => $stats->ulasanPilihan()]);
    }

    public function menu(): View
    {
        return view('pawon.menu', ['menu' => $this->catalog->all()]);
    }

    public function booking(): View
    {
        if (! auth()->check()) {
            // Setelah masuk atau daftar dari halaman ini, pelanggan kembali ke form booking
            redirect()->setIntendedUrl(route('booking'));
        }

        return view('pawon.booking', ['menu' => $this->catalog->all()]);
    }

    public function contact(): View
    {
        return view('pawon.contact');
    }

    public function terms(): View
    {
        return view('pawon.terms');
    }

    public function profile(Request $request): View
    {
        // Bentuk data sama dengan yang dibaca resources/js/pawon/profile.js
        // Ulasan milik pelanggan ini per menu, untuk mengisi ulang form "Ubah Ulasan"
        $ulasan = $request->user()->reviews()->get()->keyBy('menu_id');

        $orders = $request->user()->bookings()->with('items.menu')->latest('id')->get()
            ->map(fn (Booking $b) => [
                'id' => $b->id,
                'code' => $b->kode,
                'ev' => $b->jenis_acara,
                'g' => $b->jumlah_tamu,
                'date' => $b->tanggal->toDateString(),
                'time' => $b->jam_label . ' WIB',
                'items' => $b->items->map(fn ($i) => [
                    'id' => $i->menu_id,
                    'n' => $i->nama_label,
                    'rv' => $i->menu->nama_menu,
                    'q' => $i->qty,
                    'r' => $ulasan[$i->menu_id]->rating ?? 0,
                    'c' => $ulasan[$i->menu_id]->komentar ?? '',
                ])->all(),
                'total' => $b->total_harga,
                // pembayaran awal: label (DP/Lunas) dan nominal yang ditransfer setelah booking diterima
                'pay' => Booking::PEMBAYARAN[$b->pembayaran],
                'bayar' => $b->bayar_awal,
                // Acara selesai: pelanggan boleh memberi ulasan untuk menu di pesanan ini
                'review' => $b->status === 'selesai' ? route('reviews.store', $b) : null,
                'status' => $b->statusLabel(),
                // Tab "Sedang diproses": belum diputuskan atau sudah diterima tapi acaranya belum lewat
                'open' => in_array($b->status, Booking::AKTIF, true),
                'reason' => $b->alasan_penolakan,
                // Tombol Batalkan (langsung tercatat) dan Ganti Tanggal (diajukan ke admin lewat WhatsApp)
                'cancel' => $b->bisaDibatalkan() ? route('bookings.cancel', $b) : null,
                'paid' => $b->status === 'dikonfirmasi',
                'resched' => $b->bisaGantiTanggal(),
                'reschedDone' => $b->jadwal_diganti_at !== null,
            ]);

        return view('pawon.profile', ['menu' => $this->catalog->all(), 'orders' => $orders]);
    }
}
