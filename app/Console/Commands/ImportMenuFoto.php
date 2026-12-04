<?php

namespace App\Console\Commands;

use App\Models\Menu;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportMenuFoto extends Command
{
    protected $signature = 'menu:import-foto {folder : Folder berisi foto menu (.jpg)}';

    protected $description = 'Impor foto menu dari sebuah folder ke storage (diperkecil, sama seperti upload admin)';

    /** Sisi terpanjang hasil import (px). */
    private const SISI_MAKS = 1200;

    /** Nama file => slug menu. Satu file bisa untuk beberapa menu. */
    public const PETA = [
        'Ayam Bakar Bumbu Rujak.jpg' => ['ayam-bakar'],
        'Ayam Goreng.jpg' => ['ayam-goreng'],
        'Bakwan Jagung.jpg' => ['bakwan', 'bakwan-12k'],
        'Botok Jamur.jpg' => ['botok-jamur'],
        'Botok Ontong.jpg' => ['botok-ontong'],
        'Es Kopi Cincau.jpg' => ['es-kopi-cincau'],
        'Garang Asem.jpg' => ['garang-asem'],
        'Karage.jpg' => ['karage'],
        'Kari Ayam.jpg' => ['kare-ayam'],
        'Kentang Goreng.jpg' => ['kentang'],
        'Kopi Jahe.jpg' => ['kopi-jahe'],
        'Kopi Susu Jahe.jpg' => ['kopi-susu-jahe'],
        'Kopi.jpg' => ['kopi'],
        'Teh.jpg' => ['teh'],
        'Bihun Goreng.jpg' => ['bihun-goreng'],
        'Es Milo.jpg' => ['es-milo'],
        'Pepes Tahu.jpg' => ['pepes-tahu'],
        'Sambal Terasi.jpg' => ['sambal-terasi'],
        'Kopi Susu Ogah Loro.jpg' => ['kopi-ogah-loro'],
        'Lele Bumbu.jpg' => ['lele-bumbu'],
        'Lodeh Nangka.jpg' => ['lodeh-tewel'],
        'Lodeh Tahu.jpg' => ['lodeh-tahu'],
        'Mujair Bumbu.jpg' => ['mujair-bumbu'],
        'Nasi Pecel.jpg' => ['nasi-pecel'],
        'Nasi Pecel Ayam.jpg' => ['nasi-pecel-ayam'],
        'Nasi Pecel Telur Puyuh.jpg' => ['nasi-pecel-telur'],
        'Nugget.jpg' => ['nugget'],
        'Pepes Tuna.jpg' => ['pepes-tuna'],
        'Pisang Goreng.jpg' => ['pisang'],
        'Sate Daging Sapi.jpg' => ['sate-sapi'],
        'Sate Telur Puyuh.jpg' => ['telur-puyuh'],
        'Sate Udang Krispi.jpg' => ['sate-udang'],
        'Singkong Goreng.jpg' => ['singkong'],
        'Sop Sosis.jpg' => ['sop-sosis'],
        'Sosis.jpg' => ['sosis'],
        'Tahu Goreng.jpg' => ['tahu'],
        'Teh Lemon Sereh.jpg' => ['teh-lemon-sereh'],
        'Telur Dadar.jpg' => ['telur-dadar'],
        'Telur Krispi.jpg' => ['telur-krispi'],
        'Tempe Mendoan.jpg' => ['mendoan', 'mendoan-12k'],
        'Tempe Penyet.jpg' => ['tempe-penyet'],
        'Urap2.jpg' => ['urap-urap'],
        'Weci.jpg' => ['weci'],
        'Wedang Jahe.jpg' => ['wedang-jahe'],
    ];

    public function handle(): int
    {
        if (! extension_loaded('gd') || ! function_exists('imagecreatefromjpeg')) {
            $this->error('Ekstensi GD (dengan dukungan JPEG) belum aktif.');

            return self::FAILURE;
        }

        if (! function_exists('exif_read_data')) {
            $this->warn('Ekstensi exif tidak aktif: foto tidak akan diputar otomatis sesuai orientasi.');
        }

        $folder = $this->argument('folder');
        if (! is_dir($folder) && is_dir(base_path($folder))) {
            $folder = base_path($folder);
        }
        if (! is_dir($folder)) {
            $this->error("Folder tidak ditemukan: {$folder}");

            return self::FAILURE;
        }

        $diperbarui = 0;
        foreach (self::PETA as $file => $slugs) {
            $path = $folder.'/'.$file;
            if (! is_file($path)) {
                $this->warn("Dilewati, file tidak ada: {$file}");

                continue;
            }

            $isi = $this->perkecil($path);
            if ($isi === null) {
                $this->warn("Dilewati, bukan JPEG yang valid: {$file}");

                continue;
            }

            foreach ($slugs as $slug) {
                $menu = Menu::where('slug', $slug)->first();
                if (! $menu) {
                    $this->warn("Dilewati, menu tidak ada: {$slug}");

                    continue;
                }

                // Tulis file baru dulu; bila gagal, foto lama tetap utuh.
                $baru = 'menu/'.Str::random(40).'.jpg';
                if (! Storage::disk('public')->put($baru, $isi)) {
                    $this->warn("Dilewati, gagal menulis foto untuk menu: {$slug}");

                    continue;
                }

                // Foto unggahan lama dihapus; foto bawaan (tanpa folder) tetap di resources.
                if ($menu->foto && str_contains($menu->foto, '/')) {
                    Storage::disk('public')->delete($menu->foto);
                }
                $menu->foto = $baru;
                $menu->save();
                $diperbarui++;
            }
        }

        $this->info("{$diperbarui} menu diperbarui.");

        return self::SUCCESS;
    }

    /** Baca JPEG, luruskan orientasi EXIF, perkecil, kembalikan isi JPEG (null bila gagal). */
    private function perkecil(string $path): ?string
    {
        $gambar = @imagecreatefromjpeg($path);
        if (! $gambar) {
            return null;
        }

        // Perkecil dulu, baru putar, dan bebaskan gambar sebelumnya agar memori tetap kecil.
        $w = imagesx($gambar);
        $h = imagesy($gambar);
        if (max($w, $h) > self::SISI_MAKS) {
            $skala = self::SISI_MAKS / max($w, $h);
            $kecil = imagescale($gambar, max(1, (int) round($w * $skala)), max(1, (int) round($h * $skala)));
            unset($gambar);
            if (! $kecil) {
                return null;
            }
            $gambar = $kecil;
        }

        if (function_exists('exif_read_data')) {
            $orientasi = @exif_read_data($path)['Orientation'] ?? 1;
            $sudut = [3 => 180, 6 => -90, 8 => 90][$orientasi] ?? 0;
            if ($sudut) {
                $putar = imagerotate($gambar, $sudut, 0);
                if ($putar) {
                    unset($gambar);
                    $gambar = $putar;
                }
            }
        }

        ob_start();
        imagejpeg($gambar, null, 82);

        return ob_get_clean();
    }
}
