# Panduan Install dan Cara Pakai Website Pawon Ratu Roso

Panduan ini untuk kamu yang **belum pernah ngoding sama sekali**. Ikuti saja langkahnya satu per satu dari atas sampai bawah, pelan-pelan, jangan ada yang dilompati. Kalau ada yang error, lihat bagian [Kalau ada masalah](#bagian-4-kalau-ada-masalah) di bawah.

Panduan untuk programmer (lebih singkat dan teknis) ada di [README.md](README.md).

**Daftar isi**

- [Bagian 1: Kenalan dulu](#bagian-1-kenalan-dulu)
- [Bagian 2: Install dari nol](#bagian-2-install-dari-nol)
- [Bagian 3: Cara pakai website](#bagian-3-cara-pakai-website)
- [Bagian 4: Kalau ada masalah](#bagian-4-kalau-ada-masalah)

---

## Bagian 1: Kenalan dulu

### Ini website apa?

Pawon Ratu Roso adalah rumah makan masakan Jawa rumahan yang punya taman luas. Website ini dipakai untuk:

- **Pelanggan**: melihat menu dan fasilitas, lalu booking tempat dan menu untuk acara rombongan (minimal 35 tamu), misalnya ulang tahun, acara kantor, atau reuni.
- **Admin restoran**: menerima atau menolak pesanan, dan mengatur daftar menu.

### Istilah yang akan sering muncul

Tenang, kamu tidak perlu hafal. Baca sekilas saja.

| Istilah | Artinya |
| --- | --- |
| **Terminal** / **Command Prompt** | Jendela hitam (atau putih) tempat kita mengetik perintah ke komputer. Di Windows namanya Command Prompt, di Mac namanya Terminal. |
| **Perintah** | Tulisan yang diketik di terminal, lalu dijalankan dengan menekan **Enter**. Di panduan ini perintah ditulis di dalam kotak abu-abu. |
| **Folder proyek** | Folder berisi semua file website ini. |
| **Server lokal** | Website yang jalan di komputer kamu sendiri, bukan di internet. Hanya bisa dibuka dari komputer itu. |
| **Database** | Tempat website menyimpan data, misalnya akun, menu, dan pesanan. Di panduan ini kita pakai SQLite, yaitu database berbentuk satu file, jadi tidak perlu install program database tambahan. |

### Yang perlu disiapkan

- Laptop atau komputer dengan **Windows 10/11** atau **macOS**.
- Koneksi internet (untuk download, sekitar 300-500 MB).
- Waktu kira-kira **30-45 menit** untuk pertama kali.
- Akun dengan hak administrator di laptop (biasanya akun yang kamu pakai sehari-hari sudah admin).

---

## Bagian 2: Install dari nol

Website ini dibuat dengan **Laravel**, jadi butuh 3 program pendukung:

1. **PHP**: bahasa pemrograman yang menjalankan website.
2. **Composer**: pengunduh "bahan-bahan" PHP yang dipakai website.
3. **Node.js** (sudah termasuk **npm**): pengolah tampilan (CSS dan JavaScript).

Kabar baiknya, ketiganya bisa didapat sekaligus dengan satu aplikasi gratis bernama **Laravel Herd**.

> **Jangan pakai XAMPP untuk proyek ini.** XAMPP versi terbaru masih membawa PHP 8.2, padahal website ini butuh PHP **8.3 atau lebih baru**.

### Langkah 1: Install Laravel Herd

1. Buka https://herd.laravel.com di browser.
2. Klik tombol download yang sesuai: **Windows** atau **macOS**.
3. Buka file yang terdownload.
   - **Windows**: klik dua kali file `.exe`, lalu ikuti petunjuknya (Next, Next, Install). Kalau muncul pertanyaan "Do you want to allow this app to make changes?", klik **Yes**.
   - **Mac**: buka file `.dmg`, lalu seret ikon Herd ke folder **Applications**. Setelah itu buka Herd dari Launchpad atau folder Applications.
4. Saat Herd pertama kali dibuka, ikuti langkah awalnya sampai selesai. Untuk pilihan versi PHP, pakai versi bawaan (yang paling baru) saja.
5. Herd tidak perlu dibuka terus-terusan. Yang penting sudah terpasang.

### Langkah 2: Buka terminal dan cek programnya

**Cara membuka terminal:**

- **Windows**: tekan tombol **Windows** di keyboard, ketik `cmd`, lalu klik **Command Prompt**.
- **Mac**: tekan **Command + Spasi**, ketik `Terminal`, lalu tekan **Enter**.

> **Penting:** kalau terminal sudah terbuka sebelum Herd selesai diinstall, **tutup lalu buka lagi** terminalnya. Terminal lama belum "kenal" program yang baru dipasang.

Sekarang ketik perintah di bawah ini satu per satu. Setelah mengetik satu baris, tekan **Enter**, tunggu hasilnya, baru ketik baris berikutnya.

```bash
php -v
```

Harus muncul tulisan seperti `PHP 8.4.x ...` atau `PHP 8.3.x ...`. Angka depannya harus **8.3 atau lebih besar**.

```bash
composer -V
```

Harus muncul tulisan seperti `Composer version 2.x.x ...`.

```bash
node -v
```

Harus muncul angka versi seperti `v22.x.x`. Angkanya minimal **v20.19** atau **v22.12**.

```bash
npm -v
```

Harus muncul angka versi, misalnya `10.x.x`.

**Kalau `node -v` atau `npm -v` muncul error** seperti `'node' is not recognized` atau `command not found`:

1. Buka https://nodejs.org, download versi yang bertanda **LTS**.
2. Install seperti aplikasi biasa (Next, Next, Install).
3. Tutup terminal, buka lagi, lalu cek ulang `node -v` dan `npm -v`.

Kalau `php -v` atau `composer -V` yang error, lihat [Kalau ada masalah](#bagian-4-kalau-ada-masalah).

### Langkah 3: Download file website

1. Buka https://github.com/yoelnathanael16/belajar_laravel di browser.
2. Klik tombol hijau **Code**, lalu klik **Download ZIP**.
3. Cari file ZIP yang terdownload (biasanya di folder **Downloads**), lalu ekstrak:
   - **Windows**: klik kanan file ZIP, pilih **Extract All...**, lalu klik **Extract**.
   - **Mac**: klik dua kali file ZIP.
4. Hasilnya folder bernama **`belajar_laravel-main`**. Pindahkan folder ini ke tempat yang gampang dicari, misalnya **Documents**.

> Kalau kamu sudah biasa pakai Git, boleh juga pakai `git clone https://github.com/yoelnathanael16/belajar_laravel.git`. Hasilnya sama saja.

### Langkah 4: Buka terminal di dalam folder proyek

Semua perintah selanjutnya **harus dijalankan dari dalam folder proyek**.

**Windows (cara paling gampang):**

1. Buka folder `belajar_laravel-main` di File Explorer sampai kamu melihat isinya (ada folder `app`, `public`, `resources`, dan file `artisan`).
2. Klik **kolom alamat** di bagian atas File Explorer (yang berisi tulisan lokasi folder).
3. Hapus tulisannya, ketik `cmd`, lalu tekan **Enter**.
4. Terminal akan terbuka dan sudah berada di folder proyek.

**Mac:**

1. Buka Terminal.
2. Ketik `cd` lalu **satu spasi** (jangan tekan Enter dulu).
3. Seret folder `belajar_laravel-main` dari Finder ke jendela Terminal. Lokasi folder akan otomatis tertulis.
4. Tekan **Enter**.

**Cek apakah sudah benar:** ketik perintah ini lalu Enter.

```bash
php artisan --version
```

Kalau muncul `Laravel Framework 13.x.x`, berarti kamu sudah di folder yang benar. Kalau muncul `Could not open input file: artisan`, berarti terminal belum di folder proyek. Ulangi Langkah 4.

> **Catatan:** sebelum Langkah 6 selesai, perintah di atas bisa muncul error tentang `vendor/autoload.php`. Itu wajar, karena bahan-bahannya belum diunduh. Selama errornya **bukan** `Could not open input file: artisan`, kamu sudah di folder yang benar.

### Langkah 5: Buat file pengaturan `.env`

File `.env` berisi pengaturan website (nama website, database yang dipakai, dan lain-lain). Kita buat dari contoh yang sudah disediakan.

**Windows:**

```bash
copy .env.example .env
```

**Mac:**

```bash
cp .env.example .env
```

Sekarang buka file `.env` untuk diedit:

**Windows:**

```bash
notepad .env
```

**Mac:**

```bash
open -e .env
```

Cari bagian ini (kira-kira di baris ke-24):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pawon_ratu_roso_db
DB_USERNAME=root
DB_PASSWORD=
```

Ganti **keenam baris itu** menjadi **satu baris** saja:

```
DB_CONNECTION=sqlite
```

Simpan file (**Ctrl + S** di Windows, **Command + S** di Mac), lalu tutup Notepad atau TextEdit.

> Dengan pengaturan ini website memakai database SQLite, yaitu satu file yang dibuat otomatis di `database/database.sqlite`. Tidak perlu install MySQL.

### Langkah 6: Install semua bahan website

Ketik perintah ini lalu Enter:

```bash
composer setup
```

Perintah ini mengerjakan banyak hal sekaligus:

- mengunduh bahan-bahan PHP (folder `vendor`)
- membuat kunci keamanan website (`APP_KEY` di `.env`)
- membuat database dan tabel-tabelnya
- mengunduh bahan-bahan tampilan (folder `node_modules`)
- mengolah file tampilan (folder `public/build`)

**Ini butuh waktu beberapa menit**, tergantung kecepatan internet. Akan muncul banyak sekali tulisan. Itu normal, tunggu saja sampai selesai dan terminal bisa diketik lagi.

Tanda berhasil: di bagian paling bawah ada tulisan seperti `✓ built in ...`.

> Tulisan **`warn`** atau **`npm warn`** berwarna kuning boleh diabaikan. Yang perlu diperhatikan hanya tulisan **`ERROR`** atau **`failed`** berwarna merah.

### Langkah 7: Isi data awal

Database masih kosong. Perintah ini mengisi akun contoh, daftar menu, contoh pesanan, dan contoh ulasan:

```bash
php artisan db:seed
```

Tanda berhasil: muncul beberapa baris `... DONE`, misalnya `Database\Seeders\MenuSeeder ...... DONE`.

### Langkah 8: Sambungkan folder foto

Supaya foto menu yang diunggah admin bisa tampil di website:

```bash
php artisan storage:link
```

Tanda berhasil: muncul tulisan `The [public/storage] link has been connected ...`.

### Langkah 9: Jalankan website

```bash
php artisan serve
```

Tanda berhasil: muncul tulisan seperti ini:

```
INFO  Server running on [http://127.0.0.1:8000].
Press Ctrl+C to stop the server
```

Sekarang buka browser (Chrome, Edge, Firefox, atau Safari), lalu ketik alamat ini di kolom alamat:

```
http://127.0.0.1:8000
```

Kalau muncul halaman beranda Pawon Ratu Roso dengan foto joglo, **selamat, website sudah jalan!** 🎉

**Penting selama website dijalankan:**

- **Jangan tutup terminalnya.** Kalau terminal ditutup, website ikut mati.
- Untuk mematikan website, klik jendela terminal lalu tekan **Ctrl + C**.

### Menjalankan lagi di hari lain

Langkah 1 sampai 8 cukup dilakukan **sekali saja**. Besok-besok, kalau mau membuka website lagi:

1. Buka terminal di folder proyek (Langkah 4).
2. Jalankan `php artisan serve` (Langkah 9).
3. Buka http://127.0.0.1:8000 di browser.

### Akun untuk mencoba

Data awal dari Langkah 7 sudah menyiapkan 2 akun:

| Untuk mencoba sebagai | Email | Kata sandi |
| --- | --- | --- |
| **Admin** (pemilik restoran) | `admin@example.com` | `password` |
| **Pelanggan** | `customer@example.com` | `password` |

Akun ini hanya untuk mencoba di laptop sendiri.

---

## Bagian 3: Cara pakai website

### Tombol-tombol di bagian atas

Di bagian atas setiap halaman ada menu: **Beranda**, **Tentang Kami**, **Menu**, **Hubungi Kami**, **Daftar** (berubah menjadi **Profil** setelah kamu masuk akun), dan tombol **Booking Meja**.

Kalau layar tidak terlalu lebar (HP, tablet, atau jendela browser yang dikecilkan), menu ini disembunyikan di tombol bergaris tiga **☰** di pojok kanan atas. Klik tombol itu untuk membukanya.

### 3.1 Untuk pengunjung (tanpa akun)

Halaman-halaman ini bisa dibuka siapa saja, tanpa perlu masuk akun.

#### Beranda

Halaman pertama yang muncul. Isinya:

- Foto utama dengan tombol **Booking Meja** dan **Lihat Menu**.
- Bagian **Tentang Kami** singkat, lengkap dengan rating rata-rata, jumlah menu, dan jumlah tamu per acara. Klik **Selengkapnya tentang kami** untuk membaca lebih lanjut.
- **Menu Favorit**: beberapa menu pilihan. Klik **Lihat semua menu** untuk ke halaman Menu.

#### Tentang Kami

Berisi cerita singkat restoran, lalu:

- **Fasilitas**: foto area makan, spot foto, dan taman bermain, plus info parkir dan jam buka (setiap hari 08.00 - 17.00 WIB).
- **Ulasan pelanggan**: beberapa ulasan pilihan dari pelanggan.
- Tombol **Booking Meja** dan tombol untuk chat admin lewat WhatsApp.

#### Menu

Daftar semua menu beserta harga dan ratingnya.

- **Cari menu**: ketik nama menu atau bahannya di kolom pencarian, misalnya `ayam`, `kopi`, atau `pepes`.
- **Lompat ke kategori**: klik tombol kategori (Best Seller, Favorit, Baru, 12k, Khusus Weekend, Daging, Utama, Cemilan, Khas Pawon, Seger-seger, Ombe'an) untuk langsung menuju bagian itu.
- **Tampilan Kartu atau Daftar**: klik **Kartu** untuk tampilan bergambar, atau **Daftar** untuk tampilan ringkas.
- **Lihat detail menu**: klik nama menu. Akan muncul jendela berisi foto, cerita menu, **Bahan & bumbu**, dan **Ulasan pelanggan**. Tutup dengan tombol ✕.
- Menu bertanda **Sabtu & Minggu** hanya tersedia untuk acara di akhir pekan.

#### Tanya Pawon (chat otomatis)

Di pojok kanan bawah ada tombol bulat bergambar balon chat. Klik untuk membuka **Tanya Pawon**.

- Klik salah satu tombol cepat: **Jam buka**, **Alamat**, **Rekomendasi Menu**, **Order via GoFood**, atau **Order via GrabFood**.
- Atau ketik pertanyaan sendiri di kolom bawah, lalu klik **Kirim**.
- Chat ini hanya menjawab pertanyaan dasar. Untuk cek ketersediaan meja, tetap lewat booking atau WhatsApp admin.

#### Hubungi Kami

- Tombol **Tanya Via WhatsApp** membuka chat WhatsApp ke admin. **Ini cara paling cepat untuk bertanya.**
- Ada juga formulir (nama, email, pertanyaan) dengan tombol **Kirim**. Catatan: untuk saat ini isi formulir hanya tersimpan di browser kamu sendiri dan **belum terkirim ke admin**. Jadi untuk pertanyaan penting, pakai WhatsApp.

#### Syarat & Ketentuan

Aturan booking: DP, pembatalan, ganti tanggal, dan konfirmasi H-1. Ringkasannya ada di [bagian Booking](#cara-booking-acara) di bawah.

### 3.2 Untuk pelanggan

#### Daftar akun

1. Klik **Daftar** di menu atas.
2. Isi:
   - **Nama lengkap**
   - **Email**
   - **Nomor WhatsApp**: harus diawali `08`, `628`, atau `+628`, contoh `081234567890`
   - **Kata sandi**: minimal 8 karakter
3. Klik **Buat Akun**.
4. Kamu langsung masuk dan dibawa ke halaman Profil. Kalau tadi kamu membuka halaman Booking dulu, kamu langsung dibawa ke halaman Booking.

#### Masuk dan keluar

- **Masuk**: klik **Daftar** di menu atas, lalu klik **Masuk di sini** di bawah formulir. (Bisa juga langsung membuka http://127.0.0.1:8000/masuk.) Isi email dan kata sandi, lalu klik tombol **Masuk**. Setelah masuk, di menu atas muncul huruf awal namamu dengan tulisan **Profil**.
- **Keluar**: buka **Profil**, lalu klik **Keluar**.

#### Lupa kata sandi

1. Di halaman Masuk, klik **Lupa kata sandi?**.
2. Isi **Email** akunmu, lalu klik **Kirim Tautan**.
3. Karena website ini masih jalan di laptop sendiri dan belum tersambung ke email sungguhan, emailnya tidak benar-benar terkirim. Sebagai gantinya, di layar muncul tulisan **Mode lokal** dengan tautan **Buka tautan atur ulang kata sandi**. Klik tautan itu.
4. Isi **Email**, **Kata sandi baru**, dan **Ulangi kata sandi baru** (minimal 8 karakter), lalu klik **Simpan Kata Sandi**.
5. Masuk dengan kata sandi yang baru.

#### Cara booking acara

Kamu harus sudah **masuk akun** untuk booking. Kalau belum, halaman Booking akan menampilkan tombol **Daftar Sekarang** dan **Sudah punya akun? Masuk**.

1. Klik **Booking Meja** di menu atas.
2. **Langkah 1, Acara**: pilih jenis acara (**Ulang Tahun**, **Acara Kantor / Organisasi**, **Reuni / Kumpul Keluarga**, atau **Lainnya**), lalu klik **Lanjut**.
3. **Langkah 2, Jumlah Tamu**: pilih perkiraan jumlah tamu (**35-50 orang**, **50-70 orang**, **70-100 orang**, atau **Lebih dari 100 orang**), lalu klik **Lanjut**.
4. **Langkah 3, Waktu**: pilih **Tanggal** dan **Jam** kedatangan (08.00 sampai 16.00 WIB), lalu klik **Lanjut**.
5. **Langkah 4, Menu**:
   - Pilih kategori **Makanan** atau **Minuman**.
   - Atur jumlah tiap menu dengan tombol **+** dan **−**, atau ketik angkanya langsung.
   - Klik **← Pilih kategori** untuk pindah ke kategori lain.
   - Minuman tertentu punya dua pilihan, misalnya **Teh · Panas** dan **Teh · Dingin**, masing-masing dengan harganya sendiri. Boleh pesan dua-duanya.
   - Menu bertanda **hanya untuk acara Sabtu & Minggu** tidak bisa dipilih kalau tanggal acaramu hari kerja.
   - Di bagian bawah terlihat jumlah porsi dan total harga. Kalau sudah, klik **Lanjut**.
6. **Langkah 5, Konfirmasi**:
   - Periksa lagi ringkasan pesananmu.
   - Pilih pembayaran awal:
     - **Bayar DP**: minimal Rp200.000, sisanya dibayar di hari acara.
     - **Bayar lunas**: bayar semuanya sekaligus.
   - Baca **Syarat & Ketentuan**, lalu centang kotak **Saya sudah membaca dan setuju...**.
   - Klik **Kirim ke WhatsApp Admin**.
7. Muncul tulisan **Pesanan terkirim** beserta **Kode pesanan** (contoh `PRS-0116`). WhatsApp akan terbuka dengan pesan yang sudah terisi. Kirim pesan itu ke admin. Kalau WhatsApp tidak terbuka, klik tombol **Kirim ke WhatsApp Admin** di layar.
8. Tunggu admin membalas. Setelah pesanan **diterima**, transfer DP atau pelunasan sesuai yang kamu pilih.

**Aturan penting (dari Syarat & Ketentuan):**

- Booking berlaku setelah admin menerima pesanan dan pembayaran awal sudah ditransfer.
- Pembayaran yang sudah ditransfer **tidak bisa dikembalikan**.
- Ganti tanggal hanya **satu kali**, paling lambat **H-3** sebelum acara.
- Batal di H-2 atau kurang, atau tidak datang tanpa kabar, membuat pembayaran hangus.
- Sehari sebelum acara (H-1), admin menghubungi kamu lewat WhatsApp untuk memastikan kehadiran.

#### Melihat pesanan (Profil)

Klik **Profil** di menu atas. Di sebelah kiri ada data akunmu, di sebelah kanan ada **Pesanan Saya** dengan dua tab:

- **Sedang diproses**: pesanan yang masih berjalan.
- **Riwayat**: pesanan yang sudah selesai, ditolak, atau dibatalkan.

Arti status pesanan:

| Status | Artinya |
| --- | --- |
| **Menunggu konfirmasi** | Admin belum memutuskan. |
| **Diterima** | Admin menerima pesananmu. Silakan transfer pembayaran awal. |
| **Ditolak** | Admin menolak pesanan. Alasannya ditampilkan di pesanan. |
| **Selesai** | Acara sudah berlangsung. Kamu bisa memberi ulasan. |
| **Dibatalkan** | Pesanan dibatalkan, oleh kamu atau oleh admin. |

Klik **Lihat detail menu** di sebuah pesanan untuk melihat daftar menu, total harga, dan pembayaran awal.

Selama kamu membuka website dalam keadaan masuk akun, website mengecek status pesanan tiap beberapa detik. Kalau admin mengubah status pesananmu, akan muncul **pop-up pemberitahuan** di layar.

#### Ganti tanggal acara

1. Di **Pesanan Saya**, klik **Ganti Tanggal** pada pesanan yang ingin diubah.
2. Pilih **Tanggal baru** dan **Jam**.
3. Klik **Kirim ke WhatsApp Admin**, lalu kirim pesan yang muncul di WhatsApp.
4. Jadwal di Pesanan Saya baru berubah **setelah admin menyetujuinya**.

Ingat: ganti tanggal hanya bisa **satu kali**, paling lambat **H-3**.

#### Batalkan pesanan

1. Di **Pesanan Saya**, klik **Batalkan Pesanan**.
2. Baca keterangannya. Kalau pesanan belum diterima admin, belum ada pembayaran yang hangus.
3. Klik **Ya, Batalkan Pesanan** untuk melanjutkan, atau **Kembali** kalau tidak jadi.

Pembatalan **tidak bisa diurungkan**. Kalau mau acara di tanggal lain, buat booking baru.

#### Hubungi admin soal pesanan

Klik **Hubungi Admin via WhatsApp** di pesanan. WhatsApp akan terbuka dengan pesan berisi kode pesananmu.

#### Memberi ulasan

Ulasan hanya bisa diberikan untuk pesanan yang statusnya **Selesai**.

1. Buka **Profil**, lalu tab **Riwayat**.
2. Klik **Beri Ulasan** pada pesanan yang sudah selesai.
3. Untuk menu yang ingin kamu ulas, pilih jumlah bintang (1 sampai 5) dan tulis komentar. Menu yang tidak diberi bintang dilewati, jadi tidak perlu mengulas semuanya.
4. Klik **Kirim Ulasan**.

Ulasanmu akan tampil di detail menu pada halaman Menu. Kalau ingin mengubahnya, klik **Ubah Ulasan**.

#### Ubah profil

1. Di **Profil**, klik **Ubah Profil**.
2. Ubah **Nama lengkap**, **Email**, atau **Nomor WhatsApp**.
3. Klik **Simpan**.

### 3.3 Untuk admin

Masuk dengan akun admin (`admin@example.com`). Kamu langsung dibawa ke **Panel Admin**. Di sebelah kiri ada 3 menu: **Ringkasan**, **Pesanan**, dan **Kelola Menu**. Tombol **Keluar** ada di bagian bawah menu kiri.

#### Ringkasan

Halaman pertama panel admin. Isinya:

- Jumlah pesanan yang **Menunggu konfirmasi**, **Diterima, akan datang**, **Selesai**, dan **Ditolak**.
- **Perlu ditindak lanjuti**: pesanan yang menunggu keputusan, diurutkan dari tanggal terdekat. Klik **Tinjau** untuk membukanya.
- Daftar acara yang sudah lewat dan tinggal ditandai selesai. Klik **Buka**.
- **Jadwal yang akan datang**: pesanan yang sudah diterima.

Angka di samping menu **Pesanan** menunjukkan jumlah pesanan yang menunggu konfirmasi.

Selama panel admin terbuka, akan muncul **pop-up pemberitahuan** setiap ada booking baru atau pembatalan dari pelanggan.

#### Pesanan

Daftar semua pesanan.

- **Cari**: ketik nama pemesan atau kode pesanan (misalnya `PRS-0116`) di kolom **Cari nama atau kode pesanan**.
- **Saring status**: klik **Semua**, **Menunggu**, **Diterima**, **Selesai**, **Ditolak**, atau **Dibatalkan**.
- Klik sebuah pesanan untuk membuka **detailnya** di sebelah kanan: data pemesan, acara, menu, total, pembayaran awal, dan **Pesanan lain di tanggal ini** (untuk membantu mengecek apakah meja masih cukup).

Yang bisa dilakukan di detail pesanan:

| Tombol | Kegunaan |
| --- | --- |
| **Terima Pesanan** | Menerima pesanan. Status berubah menjadi **Diterima**. |
| **Tolak** | Menolak pesanan. Isi **Alasan penolakan** (akan dilihat pemesan), lalu klik **Konfirmasi Tolak**. |
| **Tandai Selesai** | Muncul untuk pesanan yang sudah diterima. Bisa diklik setelah tanggal acara lewat. Setelah selesai, pelanggan bisa memberi ulasan. |
| **Ganti jadwal atau batalkan** | Klik untuk membuka pilihan: isi **Tanggal baru** dan **Jam** lalu klik **Simpan Jadwal Baru**, atau klik **Batalkan Pesanan**. Dipakai kalau pelanggan meminta lewat WhatsApp atau telepon. |
| **Hubungi Pemesan via WhatsApp** | Membuka chat WhatsApp ke pemesan. |

Tutup detail pesanan dengan tombol **✕**.

#### Kelola Menu

Semua menu tampil dalam satu tabel. Kamu bisa mengubah beberapa menu sekaligus, lalu menyimpannya bersamaan.

**Mengubah menu yang sudah ada:**

1. Ubah yang perlu diubah langsung di tabel:
   - **Keterangan**: kalimat singkat yang tampil di kartu menu.
   - **Harga (Rp)**: harga tanpa titik, misalnya `25000`.
   - **Best Seller**: geser tombolnya untuk memberi atau menghapus label Best Seller.
   - **Tersedia**: geser tombolnya ke posisi mati untuk menyembunyikan menu dari halaman Menu dan Booking (misalnya kalau bahannya sedang habis).
   - **Foto**: klik **Edit** di kolom Foto, lalu pilih file gambar (JPG, PNG, atau WebP, maksimal 2 MB).
2. Klik **Simpan Perubahan** di bagian atas tabel.

**Mengubah cerita dan bahan menu:**

1. Klik **Ubah detail** di bawah nama menu.
2. Ubah **Deskripsi** (cerita menu yang tampil saat pelanggan membuka detail menu) dan **Bahan & bumbu** (pisahkan dengan koma, misalnya `Ayam, kunyit, serai`).
3. Klik **Simpan Detail**.

**Menambah menu baru:**

1. Klik **+ Tambah Menu Baru**.
2. Isi **Nama menu**, **Keterangan**, **Deskripsi**, **Bahan & bumbu**, pilih **Kategori**, isi **Harga (Rp)**, dan pilih **Foto menu** (boleh dikosongkan dulu).
3. Klik **Simpan Menu**.

---

## Bagian 4: Kalau ada masalah

**`'php' is not recognized...` atau `php: command not found`**

Terminal belum kenal PHP. Tutup semua jendela terminal, buka lagi, lalu coba `php -v`. Kalau masih error, buka aplikasi Herd sekali, tunggu sampai selesai memuat, lalu coba lagi dengan terminal baru. Kalau tetap gagal, restart laptop.

**`'composer' is not recognized...`**

Sama seperti di atas. Composer ikut terpasang bersama Herd.

**`php -v` menunjukkan versi 8.2 atau lebih kecil**

Biasanya karena di laptop juga terpasang XAMPP, dan PHP dari XAMPP yang terpakai. Buka Herd, pastikan versi PHP yang dipilih 8.3 atau lebih baru. Kalau masih 8.2, hapus XAMPP dari laptop (atau minta bantuan teman untuk mengatur PATH), lalu buka terminal baru.

**`Could not open input file: artisan`**

Terminal tidak berada di folder proyek. Ulangi [Langkah 4](#langkah-4-buka-terminal-di-dalam-folder-proyek). Pastikan foldernya yang berisi file `artisan`. Kadang hasil ekstrak ZIP membuat folder di dalam folder (misalnya `belajar_laravel-main\belajar_laravel-main`), jadi masuk satu folder lebih dalam.

**`composer setup` berhenti dengan error tentang koneksi atau `timeout`**

Internet terputus atau lambat. Pastikan internet lancar, lalu jalankan `composer setup` lagi. Aman untuk diulang.

**Error `could not find driver` atau `database ... does not exist`**

Pengaturan database di `.env` belum benar. Buka lagi `.env` (Langkah 5) dan pastikan bagian database hanya berisi satu baris `DB_CONNECTION=sqlite`, tanpa baris `DB_HOST`, `DB_DATABASE`, dan seterusnya. Simpan, lalu jalankan:

```bash
php artisan migrate
```

Setelah itu lanjutkan dari Langkah 7.

**Halaman website tampil berantakan (tanpa warna dan gambar), atau muncul error `Vite manifest not found`**

File tampilan belum diolah. Jalankan:

```bash
npm install
```

```bash
npm run build
```

Lalu muat ulang halaman di browser (tekan **F5**, atau **Command + R** di Mac).

**Halaman tidak terbuka, browser bilang `This site can't be reached`**

Website belum dijalankan atau terminalnya sudah ditutup. Jalankan lagi `php artisan serve` (Langkah 9) dan biarkan terminalnya terbuka.

**`Failed to listen on 127.0.0.1:8000 (reason: Address already in use)`**

Website sudah jalan di terminal lain. Pakai terminal yang itu, atau tutup terminal lain itu dulu. Bisa juga jalankan di alamat lain:

```bash
php artisan serve --port=8001
```

Lalu buka http://127.0.0.1:8001.

**Foto menu yang diunggah admin tidak muncul**

Jalankan `php artisan storage:link` (Langkah 8), lalu muat ulang halaman.

**Lupa kata sandi akun contoh**

Kata sandi kedua akun contoh adalah `password`. Kalau kamu sudah mengubahnya dan lupa, pakai fitur [Lupa kata sandi](#lupa-kata-sandi).

**Ingin mengulang data dari awal**

Perintah ini **menghapus semua data** (akun baru, pesanan, ulasan, menu yang diubah), lalu mengisi ulang data awal:

```bash
php artisan migrate:fresh --seed
```

Hanya jalankan kalau kamu memang ingin mulai dari nol.
