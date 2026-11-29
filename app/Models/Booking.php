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

    // Uang muka: persen dari total, dibayar lewat transfer setelah admin menerima booking
    public const DP_PERSEN = 50;

    // Batas pindah tanggal: paling lambat sekian hari sebelum acara (lihat Syarat & Ketentuan)
    public const BATAS_GANTI_TANGGAL_HARI = 3;

    // Nilai di database -> teks yang tampil di desain
    public const STATUS_LABEL = [
        'menunggu' => 'Menunggu konfirmasi',
        'dikonfirmasi' => 'Diterima',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
    ];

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
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total_harga' => 'integer',
            'ketentuan_disetujui_at' => 'datetime',
        ];
    }

    /** Uang muka yang harus ditransfer, dibulatkan ke atas ke ribuan rupiah. */
    protected function dp(): Attribute
    {
        return Attribute::get(fn () => (int) (ceil($this->total_harga * self::DP_PERSEN / 100 / 1000) * 1000));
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
