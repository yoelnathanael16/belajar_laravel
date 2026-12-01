<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition(): array
    {
        $nama = fake()->randomElement([
            'Nasi Kuning', 'Nasi Liwet', 'Ayam Bakar Madu', 'Ayam Goreng Kremes',
            'Rendang Sapi', 'Sate Ayam', 'Soto Betawi', 'Gado-Gado',
            'Pepes Ikan', 'Capcay Kuah', 'Es Teh Manis', 'Es Jeruk',
            'Pudding Coklat', 'Es Buah', 'Risoles', 'Kue Lapis',
        ]);

        return [
            // Nama di atas bisa kembar, jadi slug diberi akhiran angka unik.
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(1, 999999),
            'nama_menu' => $nama,
            'keterangan' => fake('id_ID')->sentence(10),
            'tags' => implode(' ', fake()->randomElements(['gurih', 'pedas', 'manis', 'segar', 'vegetarian', 'seafood'], 2)),
            'kategori' => fake()->randomElement(['Makanan Utama', 'Lauk', 'Sayur', 'Minuman', 'Dessert', 'Snack']),
            'jenis' => fake()->randomElement(['Prasmanan', 'Nasi Box', 'Tumpeng', 'Snack Box']),
            'harga' => fake()->numberBetween(5, 150) * 1000,
            'satuan' => fake()->randomElement(['porsi', 'bungkus', 'gelas', 'paket']),
            'harga_dingin' => null,
            'foto' => null,
            'tersedia' => fake()->boolean(90),
            'urutan_favorit' => null,
        ];
    }

    public function tersedia(): static
    {
        return $this->state(fn () => ['tersedia' => true]);
    }

    public function favorit(int $urutan = 1): static
    {
        return $this->state(fn () => ['urutan_favorit' => $urutan]);
    }

    public function tidakTersedia(): static
    {
        return $this->state(fn () => ['tersedia' => false]);
    }
}
