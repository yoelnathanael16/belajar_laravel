# Halaman Tentang Kami: desain ulang + bagian Fasilitas

Tanggal: 2026-12-02 · Cabang: `final-branch` · Ukuran: perubahan kecil (desain singkat)

## Tujuan dan alasan

Pembaca utama halaman ini adalah **calon pelanggan yang ingin booking acara rombongan** (booking minimal 35 tamu).
Setelah membaca, mereka harus **tertarik dengan fasilitasnya** dan **bisa membayangkan dengan jelas seperti apa tempatnya**.

Kondisi sekarang: isi `/tentang-kami` sama persis dengan bagian "Tentang Kami" di Beranda (foto, paragraf, angka).
Kolom teksnya sempit dan tinggi (serif 28px, `max-width:32ch`), dan foto tegak 4:5 terpotong di bawah layar.
Angka "4.7" dan "40+ Menu" ditulis manual dan sudah tidak sesuai data (menu di database: 54).

## Sasaran

1. Tata ulang pembuka supaya rapi dan tidak terpotong.
2. Tambah bagian **Fasilitas** dengan foto dan deskripsi.
3. Angka diambil dari database, sehingga Beranda dan Tentang Kami selalu sama.
4. Tampilkan ulasan pelanggan asli sebagai bukti.
5. Akhiri halaman dengan ajakan booking.

**Bukan sasaran:** peta atau kontak (sudah ada di footer dan halaman Hubungi Kami), bagian "Kenapa Pawon"
(tumpang tindih dengan Fasilitas), dan perubahan pada halaman lain selain angka di Beranda.

**Yang tidak boleh terjadi:** menulis fasilitas atau angka yang belum dipastikan pemilik.
Contohnya, kapasitas area makan ditulis "luas", bukan angka.

## Pendekatan

Hanya ada satu cara yang masuk akal: **Blade dan CSS yang sudah ada**, ditambah method `PageController::about()`
yang mengirim angka dan ulasan dari database. Dua alternatif ditolak:

- **Angka ditulis manual:** sudah terbukti tidak sesuai data.
- **Render lewat JavaScript seperti halaman Menu:** halaman ini tidak interaktif, jadi render di server lebih sederhana.

## Susunan halaman (disetujui lewat mockup `halaman-lengkap-v4`)

### 1. Pembuka
- Dua kolom: teks di kiri, foto `about.jpg` mendatar (4:3) di kanan.
- Label kecil "TENTANG KAMI". Judul h1: **"Setiap rasa ada ceritanya"** (dari papan spot foto).
- Paragraf yang sudah ada, ditambah: "...di tengah taman yang lapang untuk acara bersama keluarga, kantor, atau teman lama."
  Huruf sans (`--role-intro`), lebar sekitar 46ch.
- Baris angka di bawah garis tipis:
  - **Rating:** rata-rata semua ulasan, 1 angka desimal, dengan keterangan "dari N ulasan". Disembunyikan bila belum ada ulasan.
  - **Jumlah menu:** menu dengan `tersedia = true`, keterangan "Menu rumahan".
  - **"35-100+":** keterangan "Tamu per acara", diturunkan dari `Booking::JUMLAH_TAMU`
    (angka pertama dari pilihan pertama, dan "100+" untuk "Lebih dari 100 orang").

### 2. Fasilitas (layout mosaik)
- Latar `--paper`. Label "FASILITAS", judul h2 "Ruang lapang untuk acara bersama",
  dan pengantar "Dari makan bersama sampai foto rombongan, semua ada di satu tempat."
- Mosaik: kiri satu foto besar setinggi dua baris, kanan dua foto bertumpuk. Teks ditaruh di atas foto,
  dengan gradasi gelap di bagian bawah foto supaya terbaca.
  - `seating.jpeg` (besar): **Area Makan Luas**, "Saung bambu dan meja kayu panjang, teduh untuk satu rombongan."
  - `photo-area.jpeg`: **Spot Foto Jendela Roso**, "Foto bersama di tengah taman hijau."
  - `playground.jpeg`: **Playground Anak**, "Anak bermain, orang tua tetap santai."
- Di bawah mosaik ada dua info berbentuk pil, **rata tengah dan tanpa ikon atau emoji**:
  "Parkir motor dan mobil yang luas" dan "Buka setiap hari 08.00 - 17.00 WIB".
- Di layar ≤760px, foto jadi satu kolom bertumpuk (rasio 4:3) dan teks tetap di atas foto.

### 3. Kata pelanggan
- Label "KATA PELANGGAN", judul "Mereka sudah merasakannya".
- Tiga kartu ulasan terbaru dengan **rating ≥ 4** dan **komentar tidak kosong**. Isi tiap kartu: bintang, kutipan komentar,
  **nama depan** pemberi ulasan · nama menu (aturan privasi sama dengan `MenuCatalog`).
- Satu kolom di layar ≤760px. Seluruh bagian disembunyikan bila tidak ada ulasan yang memenuhi syarat.

### 4. Ajakan booking
- Pita `--wood`: judul "Rencanakan acara Anda di sini", teks "Pilih tanggal, jumlah tamu, dan menu. Kami konfirmasi secepatnya."
- Tombol "Booking Meja" (`route('booking')`) dan "Tanya via WhatsApp" (`https://wa.me/6281213865343`, sama dengan footer).
- Di layar kecil, teks dan tombol bertumpuk.

### Warna
Hanya token yang sudah ada (krem, cokelat, `--clay`). **Tidak ada biru.** Label bernomor di mockup ("1 · Pembuka", dst.)
hanya penanda urutan dan **tidak** ikut ke halaman asli.

## Beranda
Angka "4.7" dan "40+" di bagian Tentang Kami di Beranda diganti dengan data yang sama (rating, jumlah ulasan, jumlah menu).
Perhitungannya dibuat di satu tempat supaya kedua halaman tidak pernah berbeda.

## Batasan
- Mengikuti `tokens.css` (peran huruf, jarak, sudut) dan breakpoint yang sudah ada (1120 / 980 / 760 / 380px).
- Gambar lewat `Vite::asset('resources/images/pawon/...')`. Gambar di bawah layar pertama memakai `loading="lazy"`.
  Setiap gambar punya `alt` yang deskriptif.
- Satu h1 per halaman.

## Diserahkan ke pembuat
- Letak perhitungan angka (method privat di `PageController` atau class kecil di `app/Support`).
- Nama class CSS. Gaya baru masuk ke `style.css` dan `mobile.css` di samping gaya `.about` yang sudah ada.
- Tes: halaman tampil, angka sesuai database, ulasan hanya yang ≥4 dan berkomentar dengan nama depan saja,
  bagian ulasan tersembunyi bila kosong, dan angka di Beranda sama dengan di Tentang Kami.
