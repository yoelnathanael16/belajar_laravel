<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'menu_id',
        'qty',
        'dingin',
        'harga_satuan',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'dingin' => 'boolean',
            'harga_satuan' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    /** Nama menu plus pilihan suhu untuk minuman yang punya harga dingin, mis. "Teh (dingin)". */
    protected function namaLabel(): Attribute
    {
        return Attribute::get(fn () => $this->menu->nama_menu
            . ($this->dingin ? ' (dingin)' : ($this->menu->harga_dingin ? ' (panas)' : '')));
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
