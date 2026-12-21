# Pawon Ratu Roso

Website untuk **Pawon Ratu Roso**, rumah makan masakan Jawa rumahan dengan taman yang lapang. Lewat website ini calon pelanggan bisa melihat menu dan fasilitas, lalu memesan tempat dan menu untuk acara rombongan (35 tamu atau lebih). Admin restoran mengelola pesanan dan menu dari panel admin.

Dibuat dengan Laravel 13, Blade, dan Vite.

> Belum pernah ngoding? Baca [PANDUAN-INSTALL.md](PANDUAN-INSTALL.md): panduan install dari nol dan cara pakai setiap fitur, dengan bahasa sehari-hari.

## Fitur

**Untuk pelanggan**

- Beranda, Tentang Kami (fasilitas dan ulasan pelanggan), katalog menu, kontak, serta Syarat & Ketentuan.
- Daftar, masuk, keluar, lupa kata sandi, dan ubah profil (nama, email, nomor WhatsApp).
- Booking acara dalam 5 langkah: jenis acara, jumlah tamu, tanggal dan jam, menu, lalu konfirmasi dan kirim ke WhatsApp admin.
  - Minuman yang punya harga dingin bisa dipesan panas dan dingin, masing-masing dengan harganya sendiri.
  - Menu khusus akhir pekan tidak bisa dipilih untuk booking di hari kerja.
  - Pembayaran awal: DP minimal Rp200.000 atau langsung lunas.
- Halaman Profil berisi daftar pesanan dan statusnya: Menunggu konfirmasi, Diterima, Ditolak, Selesai, atau Dibatalkan.
- Membatalkan pesanan, atau meminta jadwal baru lewat WhatsApp (sekali, paling lambat H-3).
- Memberi ulasan (bintang dan komentar) untuk menu dari acara yang sudah selesai.
- Pop-up pemberitahuan saat status pesanan berubah.

**Untuk admin** (`/admin`)

- Dashboard ringkasan pesanan.
- Terima, tolak (dengan alasan), tandai selesai, batalkan, atau catat jadwal baru sebuah pesanan.
- Tambah menu, ubah harga, ketersediaan, foto, deskripsi, bahan, dan label Best Seller.
- Pop-up pemberitahuan untuk booking baru dan pembatalan.

## Kebutuhan

- PHP 8.3 atau lebih baru, dengan Composer
- Ekstensi PHP `pdo_mysql` (atau `pdo_sqlite`), `gd`, dan `exif`
- Node.js 20.19+ atau 22.12+, dengan npm
- MySQL, atau SQLite jika tidak ingin memasang MySQL

## Instalasi

1. Clone repository ini, lalu masuk ke foldernya:

   ```bash
   git clone https://github.com/yoelnathanael16/belajar_laravel.git
   cd belajar_laravel
   ```

2. Salin berkas konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Di Windows (Command Prompt), pakai `copy .env.example .env`.

3. Siapkan database. Pilih salah satu:

   - **MySQL** (bawaan `.env.example`): buat database kosong bernama `pawon_ratu_roso_db`, lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env`.
   - **SQLite**: ubah `DB_CONNECTION=sqlite` di `.env`, hapus baris `DB_HOST` sampai `DB_PASSWORD`, lalu buat berkas kosong `database/database.sqlite`.

4. Pasang dependensi, buat kunci aplikasi, jalankan migration, dan build aset sekaligus:

   ```bash
   composer setup
   ```

5. Isi data awal (akun contoh, menu, contoh pesanan, dan ulasan):

   ```bash
   php artisan db:seed
   ```

6. Buat tautan storage supaya foto menu yang diunggah admin bisa tampil:

   ```bash
   php artisan storage:link
   ```

## Menjalankan

Jalankan server Laravel dan Vite di dua terminal terpisah:

```bash
php artisan serve
```

```bash
npm run dev
```

Lalu buka http://127.0.0.1:8000.

Sebagai gantinya, `composer dev` menjalankan keduanya sekaligus dalam satu terminal. Perintah ini juga memakai `php artisan pail`, yang butuh ekstensi `pcntl` dan tidak tersedia di Windows.

## Akun contoh

Dibuat oleh seeder, hanya untuk pengembangan lokal.

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@example.com` | `password` |
| Pelanggan | `customer@example.com` | `password` |

Email belum dikirim sungguhan (`MAIL_MAILER=log`), jadi tautan lupa kata sandi langsung ditampilkan di layar dan dicatat di `storage/logs/laravel.log`.

## Halaman

| URL | Isi | Akses |
| --- | --- | --- |
| `/` | Beranda | Umum |
| `/tentang-kami` | Tentang kami, fasilitas, ulasan | Umum |
| `/menu` | Katalog menu | Umum |
| `/booking` | Form booking (tamu diminta masuk atau daftar sebelum mengirim) | Umum |
| `/hubungi-kami` | Kontak | Umum |
| `/syarat-ketentuan` | Syarat & Ketentuan | Umum |
| `/masuk`, `/daftar`, `/lupa-kata-sandi` | Akun | Tamu |
| `/profil` | Profil, pesanan, ulasan | Pelanggan yang sudah masuk |
| `/admin`, `/admin/pesanan`, `/admin/menu` | Panel admin | Admin |

## Perintah lain

Menjalankan tes (memakai SQLite di memori, jadi database Anda tidak tersentuh):

```bash
composer test
```

Mengimpor banyak foto menu sekaligus dari sebuah folder berisi berkas `.jpg`. Foto diperkecil dan disimpan sama seperti upload dari panel admin:

```bash
php artisan menu:import-foto path/ke/folder
```

Membangun ulang database dari awal. **Semua data akan terhapus.**

```bash
php artisan migrate:fresh --seed
```

## Struktur folder

| Lokasi | Isi |
| --- | --- |
| `routes/web.php` | Semua rute |
| `app/Http/Controllers/` | Halaman, akun, booking, ulasan |
| `app/Http/Controllers/Admin/` | Dashboard, pesanan, dan menu admin |
| `app/Models/` | `User`, `Menu`, `Booking`, `BookingItem`, `Review` |
| `app/Support/` | `MenuCatalog` (menu untuk halaman pelanggan) dan `AboutStats` (angka dan ulasan pilihan) |
| `app/Console/Commands/` | Perintah `menu:import-foto` |
| `database/seeders/` | Akun, menu, contoh pesanan, dan ulasan |
| `resources/data/` | `menu.json` dan `menu-detail.json`, sumber data awal menu |
| `resources/views/pawon/` | Tampilan halaman pelanggan |
| `resources/views/admin/` | Tampilan panel admin |
| `resources/css/` | `pawon.css` (pelanggan), `admin.css`, dan token desain di `pawon/tokens.css` |
| `resources/js/pawon/` | JavaScript halaman pelanggan, satu entry per halaman di `pages/` |
| `resources/images/pawon/` | Foto dan logo |
| `tests/Feature/` | Tes fitur |
