<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "Ayam Bakar" dan "Ayam B. Rujak" ternyata masakan yang sama (Ayam Bakar Bumbu Rujak).
 * Database yang sudah terisi digabung ke slug ayam-bakar tanpa kehilangan booking dan ulasan.
 * Database baru tidak terpengaruh: menu.json sudah hanya berisi ayam-bakar.
 */
return new class extends Migration
{
    public function up(): void
    {
        $rujak = DB::table('menus')->where('slug', 'ayam-rujak')->first();
        if (! $rujak) {
            return;
        }

        DB::transaction(function () use ($rujak) {
            $bakar = DB::table('menus')->where('slug', 'ayam-bakar')->first();
            if (! $bakar) {
                DB::table('menus')->where('id', $rujak->id)->update(['slug' => 'ayam-bakar', 'nama_menu' => 'Ayam Bakar Bumbu Rujak']);

                return;
            }

            // Item booking: bila satu booking memesan keduanya, jumlahnya disatukan ke ayam-bakar
            foreach (DB::table('booking_items')->where('menu_id', $rujak->id)->get() as $item) {
                $ada = DB::table('booking_items')->where('booking_id', $item->booking_id)->where('menu_id', $bakar->id)->first();
                if ($ada) {
                    DB::table('booking_items')->where('id', $ada->id)->update([
                        'qty' => $ada->qty + $item->qty,
                        'subtotal' => $ada->subtotal + $item->subtotal,
                    ]);
                    DB::table('booking_items')->where('id', $item->id)->delete();
                } else {
                    DB::table('booking_items')->where('id', $item->id)->update(['menu_id' => $bakar->id]);
                }
            }

            // Ulasan unik per (user, menu): bila pengguna sudah mengulas ayam-bakar, ulasan ayam-rujak dibuang
            $sudah = DB::table('reviews')->where('menu_id', $bakar->id)->pluck('user_id');
            DB::table('reviews')->where('menu_id', $rujak->id)->whereIn('user_id', $sudah)->delete();
            DB::table('reviews')->where('menu_id', $rujak->id)->update(['menu_id' => $bakar->id]);

            DB::table('menus')->where('id', $rujak->id)->delete();
            DB::table('menus')->where('id', $bakar->id)->update([
                'nama_menu' => 'Ayam Bakar Bumbu Rujak',
                'keterangan' => 'Daging ayam + bumbu rujak',
                'deskripsi' => $rujak->deskripsi ?? $bakar->deskripsi,
                'bahan' => $rujak->bahan ?? $bakar->bahan,
                // foto unggahan admin (ada "/") dipertahankan; selain itu pakai foto bawaan yang baru
                'foto' => collect([$bakar->foto, $rujak->foto])->first(fn ($f) => str_contains((string) $f, '/')) ?? 'ayam-bakar.jpg',
            ]);
        });
    }

    public function down(): void
    {
        // Tidak bisa dipisah lagi: booking dan ulasan sudah disatukan ke ayam-bakar.
    }
};
