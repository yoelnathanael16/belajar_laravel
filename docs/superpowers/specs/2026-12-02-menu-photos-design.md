# Foto Menu: Import ke Storage — Desain

## Tujuan

Menu yang belum punya foto (dan beberapa yang fotonya masih kecil/lama) mendapat foto asli dari
pemilik. Foto disimpan dengan cara yang sama seperti upload lewat panel admin: di
`storage/app/public/menu`, kolom `foto` berisi path dengan folder (`menu/xxx.jpg`), tidak masuk repo.

## Keputusan

- **Cara upload:** perintah artisan `php artisan menu:import-foto {folder}` (bukan klik satu per satu
  di admin). Pemetaan nama file → slug menu ada di dalam perintah (masuk repo); fotonya tidak.
  Bisa diulang di server lain dengan folder foto yang sama.
- **Ukuran:** foto diperkecil ke sisi terpanjang 1200px, JPEG kualitas 82 (asli 2–4 MB).
  Upload admin dibatasi 2 MB, jadi hasil import tetap sejalan.
- **Foto lama diganti:** Botok Ontong, Garang Asem, Mujair Bumbu, Pepes Tuna, Nasi Pecel,
  Nasi Pecel Ayam, Nasi Pecel Telur. Foto bawaan di `resources/images/pawon` (botok.jpg dll) tetap
  di repo dan tidak dihapus; foto unggahan lama di storage dihapus saat diganti (sama seperti admin).
- **Foto `IMG_...` dilewati semua.**
- **MenuSeeder** tidak lagi menimpa kolom `foto` yang berisi foto unggahan (path dengan `/`).
- **File asli** (47 foto baru, 115 MB) dipindah ke `~/Documents/foto-pawon`, di luar repo.

## Pemetaan

| File | Menu (slug) |
|---|---|
| Ayam Bakar Bumbu Rujak | ayam-rujak |
| Ayam Goreng | ayam-goreng |
| Bakwan Jagung | bakwan, bakwan-12k |
| Botok Jamur | botok-jamur |
| Botok Ontong | botok-ontong |
| Es Kopi Cincau | es-kopi-cincau |
| Garang Asem | garang-asem |
| Karage | karage |
| Kari Ayam | kare-ayam |
| Kentang Goreng | kentang |
| Kopi Jahe | kopi-susu-jahe |
| Kopi Susu Ogah Loro | kopi-ogah-loro |
| Lele Bumbu | lele-bumbu |
| Lodeh Nangka | lodeh-tewel |
| Lodeh Tahu | lodeh-tahu |
| Mujair Bumbu | mujair-bumbu |
| Nasi Pecel | nasi-pecel |
| Nasi Pecel Ayam | nasi-pecel-ayam |
| Nasi Pecel Telur Puyuh | nasi-pecel-telur |
| Nugget | nugget |
| Pepes Tuna | pepes-tuna |
| Pisang Goreng | pisang |
| Sate Daging Sapi | sate-sapi |
| Sate Telur Puyuh | telur-puyuh |
| Sate Udang Krispi | sate-udang |
| Singkong Goreng | singkong |
| Sop Sosis | sop-sosis |
| Sosis | sosis |
| Tahu Goreng | tahu |
| Teh Lemon Sereh | teh-lemon-sereh |
| Telur Dadar | telur-dadar |
| Telur Krispi | telur-krispi |
| Tempe Mendoan | mendoan, mendoan-12k |
| Tempe Penyet | tempe-penyet |
| Urap2 | urap-urap |
| Weci | weci |
| Wedang Jahe | wedang-jahe |

**Foto tanpa menu (tidak diimpor):** Bihun Goreng, Es Milo, Pepes Tahu, semua `IMG_...`.

**Menu yang masih tanpa foto:** Pepes Udang, Ayam Bakar, Nasi Putih, Nasi Jagung, Terong,
Daun Pepaya, Daun Singkong, Pare, Bir Pawon Ratu Roso, Soda Mesem, Soda Yakult, Teh, Kopi,
Kopi Susu, Jeruk.

## Pendekatan yang dipertimbangkan

1. **Perintah artisan dengan pemetaan di repo** (dipilih): bisa diulang di server mana pun.
2. Script sekali pakai mengisi DB lokal: lebih cepat, tapi harus diulang manual di server lain.
3. Commit foto ke `resources/images/pawon`: ditolak, repo bertambah ±115 MB dan bertentangan
   dengan cara "upload lewat admin".

## Perilaku perintah

- File yang tidak ada di folder atau slug yang tidak ada di DB: dilewati dengan peringatan, tidak gagal.
- Satu file untuk dua menu: tiap menu dapat salinannya sendiri, supaya mengganti foto satu menu
  lewat admin tidak menghapus foto menu lain.
- Butuh ekstensi GD.
- Setelah import, tetap perlu `php artisan storage:link` sekali per server.
