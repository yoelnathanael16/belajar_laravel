<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Kolom tambahan agar tabel menus bisa menampung semua data di resources/data/menu.json
 * (yang dipakai JS: id, unit, cold, tags, dan daftar favorit).
 *
 * Pemetaan dari menu.json:
 *   id     -> slug            (mis. "botok-ontong"; dipakai JS untuk P.byId, anchor #m-..., booking)
 *   unit   -> satuan          (porsi, gelas, paket, ...)
 *   cold   -> harga_dingin    (harga versi dingin untuk minuman; null kalau tidak ada)
 *   tags   -> tags            (kata kunci pencarian & chatbot, dipisah spasi)
 *   cat    -> kategori|jenis  ("Menu 12k|Sayur Kering" -> kategori "Menu 12k", jenis "Sayur Kering")
 *   favorites[i] -> urutan_favorit = i + 1 (null = bukan menu favorit)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('slug', 100)->nullable()->after('menu_id');
            $table->string('satuan', 20)->default('porsi')->after('harga');
            $table->unsignedBigInteger('harga_dingin')->nullable()->after('satuan');
            $table->string('tags')->nullable()->after('keterangan');
            $table->unsignedTinyInteger('urutan_favorit')->nullable()->after('tersedia');
        });

        // Isi slug untuk baris yang sudah ada, supaya kolom bisa dibuat wajib & unik.
        $used = [];
        foreach (DB::table('menus')->orderBy('menu_id')->get(['menu_id', 'nama_menu']) as $row) {
            $slug = Str::slug($row->nama_menu) ?: 'menu';
            if (isset($used[$slug])) {
                $slug .= '-'.$row->menu_id;
            }
            $used[$slug] = true;
            DB::table('menus')->where('menu_id', $row->menu_id)->update(['slug' => $slug]);
        }

        Schema::table('menus', function (Blueprint $table) {
            $table->string('slug', 100)->nullable(false)->change();
            $table->unique('slug');
            // Sub-kelompok (mis. "Sayur Kering" di Menu 12k) hanya ada di sebagian kategori.
            $table->string('jenis', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('menus')->whereNull('jenis')->update(['jenis' => '']);

        Schema::table('menus', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->string('jenis', 50)->nullable(false)->change();
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['slug', 'satuan', 'harga_dingin', 'tags', 'urutan_favorit']);
        });
    }
};
