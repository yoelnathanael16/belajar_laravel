<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $primaryKey = 'menu_id';

    protected $fillable = [
        'slug',
        'nama_menu',
        'keterangan',
        'tags',
        'kategori',
        'jenis',
        'harga',
        'satuan',
        'harga_dingin',
        'foto',
        'tersedia',
        'urutan_favorit',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'harga_dingin' => 'integer',
            'tersedia' => 'boolean',
            'urutan_favorit' => 'integer',
        ];
    }

    public function bookingItems(): HasMany
    {
        return $this->hasMany(BookingItem::class, 'menu_id');
    }
}
