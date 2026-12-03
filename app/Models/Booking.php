<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    // Pilihan yang sama dengan form booking (resources/js/pawon/booking.js)
    public const JENIS_ACARA = ['Ulang Tahun', 'Acara Kantor / Organisasi', 'Reuni / Kumpul Keluarga', 'Lainnya'];

    public const JUMLAH_TAMU = ['35-50 orang', '50-70 orang', '70-100 orang', 'Lebih dari 100 orang'];

    // Jam buka 08.00 - 17.00, kedatangan terakhir 16.00
    public const JAM = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'];

    // Pembayaran awal setelah admin menerima booking: DP minimal Rp200.000, atau langsung lunas
    public const DP_MINIMAL = 200_000;

    public const PEMBAYARAN = ['dp' => 'DP', 'lunas' => 'Lunas'];

    // Batas pindah tanggal: paling lambat sekian hari sebelum acara (lihat Syarat & Ketentuan)
    public const BATAS_GANTI_TANGGAL_HARI = 3;

    // Nilai di database -> teks yang tampil di desain
    public const STATUS_LABEL = [
        'menunggu' => 'Menunggu konfirmasi',
        'dikonfirmasi' => 'Diterima',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    // Pesanan yang masih berjalan: bisa dibatalkan atau diganti tanggalnya
    public const AKTIF = ['menunggu', 'dikonfirmasi'];

    protected $fillable = [
        'user_id',
        'jenis_acara',
        'jumlah_tamu',
        'tanggal',
        'jam',
        'total_harga',
        'status',
        'alasan_penolakan',
        'ketentuan_disetujui_at',
        'pembayaran',
        'jadwal_diganti_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total_harga' => 'integer',
            'ketentuan_disetujui_at' => 'datetime',
            'jadwal_diganti_at' => 'datetime',
        ];
    }

    /** Pelanggan boleh membatalkan sampai hari acara (pembayaran yang sudah masuk hangus, lihat Syarat & Ketentuan). */
    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, self::AKTIF, true) && $this->tanggal->gte(today());
    }

    /** Ganti tanggal satu kali, paling lambat H-BATAS_GANTI_TANGGAL_HARI sebelum acara. */
    public function bisaGantiTanggal(): bool
    {
        return in_array($this->status, self::AKTIF, true)
            && $this->jadwal_diganti_at === null
            && $this->tanggal->gte(today()->addDays(self::BATAS_GANTI_TANGGAL_HARI));
    }

    /**
     * Pembayaran awal yang harus ditransfer: lunas = total, DP = Rp200.000 (pemesan boleh transfer lebih).
     * Total di bawah DP minimal selalu dibayar lunas.
     */
    protected function bayarAwal(): Attribute
    {
        return Attribute::get(fn () => $this->pembayaran === 'lunas'
            ? $this->total_harga
            : min(self::DP_MINIMAL, $this->total_harga));
    }

    /** Sisa yang dilunasi di hari acara. */
    protected function sisaBayar(): Attribute
    {
        return Attribute::get(fn () => $this->total_harga - $this->bayar_awal);
    }

    /** Kode pesanan untuk pelanggan dan admin, mis. PRS-0014. */
    protected function kode(): Attribute
    {
        return Attribute::get(fn () => 'PRS-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT));
    }

    /** Jam seperti di desain, mis. "13.00". */
    protected function jamLabel(): Attribute
    {
        return Attribute::get(fn () => str_replace(':', '.', substr($this->jam, 0, 5)));
    }

    /**
     * Ringkasan pesanan yang terakhir berubah, untuk pop-up notifikasi admin dan pelanggan.
     * Browser membandingkannya dengan ringkasan sebelumnya untuk tahu apa yang baru.
     *
     * @return list<array{id: int, kode: string, nama: string, status: string, label: string, jadwal: string}>
     */
    public static function ringkasNotifikasi($query): array
    {
        return $query->with('user:id,nama')->latest('updated_at')->limit(50)->get()
            ->map(fn (self $b) => [
                'id' => $b->id,
                'kode' => $b->kode,
                'nama' => $b->user->nama,
                'status' => $b->status,
                'label' => $b->statusLabel(),
                'jadwal' => $b->tanggal->locale('id')->translatedFormat('j F Y') . ', ' . $b->jam_label . ' WIB',
            ])->all();
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABEL[$this->status];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
