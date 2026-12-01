<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $primaryKey = 'booking_id';

    /** Pilihan jenis acara di wizard booking (resources/js/pawon/booking.js). */
    public const JENIS_ACARA = [
        'Ulang Tahun',
        'Acara Kantor / Organisasi',
        'Reuni / Kumpul Keluarga',
        'Lainnya',
    ];

    /**
     * Pilihan jumlah tamu di wizard berupa rentang, sedangkan kolom jumlah_tamu berupa angka.
     * Yang disimpan adalah batas bawah rentang; label dipakai lagi saat menampilkan pesanan.
     */
    public const RENTANG_TAMU = [
        35 => '35-50 orang',
        50 => '50-70 orang',
        70 => '70-100 orang',
        101 => 'Lebih dari 100 orang',
    ];

    /** Jam kedatangan yang bisa dipilih (buka 08.00 - 17.00 WIB). */
    public const JAM_TERSEDIA = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'];

    /** Label status untuk pelanggan. */
    public const LABEL_STATUS = [
        'menunggu' => 'Menunggu konfirmasi',
        'dikonfirmasi' => 'Dikonfirmasi',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /** Status yang tampil di tab "Sedang diproses"; sisanya masuk "Riwayat". */
    public const STATUS_PROSES = ['menunggu', 'dikonfirmasi'];

    public static function buatKode(): string
    {
        do {
            $kode = 'BK-'.now('Asia/Jakarta')->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (static::where('kode_pesanan', $kode)->exists());

        return $kode;
    }

    /** Label rentang tamu untuk ditampilkan, mis. "35-50 orang". */
    public function rentangTamu(): string
    {
        return self::RENTANG_TAMU[$this->jumlah_tamu] ?? $this->jumlah_tamu.' orang';
    }

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'jenis_acara',
        'jumlah_tamu',
        'tanggal',
        'jam',
        'total_harga',
        'status',
        'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah_tamu' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    /**
     * Bentuk data untuk daftar "Pesanan Saya" di profil (dibaca resources/js/pawon/profile.js).
     * Butuh relasi items.menu sudah dimuat.
     *
     * @return array<string, mixed>
     */
    public function untukProfil(): array
    {
        return [
            'code' => $this->kode_pesanan,
            'ev' => $this->jenis_acara,
            'g' => $this->rentangTamu(),
            'date' => $this->tanggal->toDateString(),
            'time' => str_replace(':', '.', substr($this->jam, 0, 5)).' WIB',
            'items' => $this->items->map(fn (BookingItem $it) => [
                'n' => $it->menu->nama_menu,
                'q' => $it->qty,
                'p' => $it->harga_satuan,
            ])->all(),
            'total' => $this->total_harga,
            'status' => self::LABEL_STATUS[$this->status] ?? $this->status,
            'proses' => in_array($this->status, self::STATUS_PROSES, true),
            'alasan' => $this->status === 'ditolak' ? $this->alasan_penolakan : null,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class, 'booking_id');
    }
}
