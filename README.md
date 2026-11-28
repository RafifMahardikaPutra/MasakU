# Web Aplikasi Berbagi Resep Makanan Masak-U

Web Aplikasi Masak-U adalah sebuah Web Aplikasi yang mempermudah pengguna untuk menemukan inspirasi memasak dan saling berbagi kreasi makanan. Untuk pengguna yang bingung menentukan menu masakan harian dan ingin mempersingkat waktu dalam mencari atau menyimpan ide resep masakan yang praktis.

Web Aplikasi ini di khususkan untuk pengguna seperti:
1. Semua Mahasiswa
2. Ibu Rumah Tangga
3. Penggemar Kuliner

Fitur Pengguna
1. Memasukan / Menambah Resep Makanan
2. Mengedit Resep Makanan
3. Menyimpan Resep Pengguna Lain
4. Memberi Like Pada Resep
5. Mencari Resep
6. Menghapus Resep

### Aksesibilitas — Kontras Warna WCAG Level AA

Seluruh antarmuka project memakai palet warna terpusat di `assets/style.css` blok `:root`,
yang sudah dihitung dan dideklarasikan memenuhi **WCAG 2.1 Level AA**:

| Elemen | Warna | Rasio | Syarat |
|---|---|---|---|
| Teks utama / kartu | `#1a1a1a` atas putih | 17.40 : 1 | ≥ 4.5 (SC 1.4.3) |
| Teks sekunder (meta, label, kategori) | `#666666` atas putih | 5.74 : 1 | ≥ 4.5 |
| Judul & link aksen | `#C2410C` atas putih | 5.18 : 1 | ≥ 4.5 |
| State hover link | `#9A3412` atas putih | 7.31 : 1 | ≥ 4.5 |
| Tombol & badge (teks putih) | `#B45309` | 5.02 : 1 | ≥ 4.5 |
| State hover tombol | `#92400E` (teks putih) | 7.09 : 1 | ≥ 4.5 |
| Footer (teks putih) | `#6B3A2A` | 9.28 : 1 | ≥ 4.5 |
| Heading/link hover footer | `#F0A57E` atas `#6B3A2A` | 4.59 : 1 | ≥ 4.5 |
| Teks footer bawah | `#d6c7bb` atas `#6B3A2A` | 5.63 : 1 | ≥ 4.5 |
| Placeholder input | `#5f544c` | 6.33 : 1 | ≥ 4.5 |
| Border komponen & ikon (SC 1.4.11) | `#767676` atas putih | 4.54 : 1 | ≥ 3.0 |
| Indikator fokus keyboard (SC 2.4.7) | `#9A3412` (putih) / `#F0A57E` (footer) | 7.31 : 1 / 4.59 : 1 | ≥ 3.0 |
| Overlay latar background | putih 0.55 di atas foto | 5.18 : 1 (kasus terburuk) | ≥ 4.5 |

Aturan teknis yang ditambahkan:
- Blok `:root` sebagai satu-satunya sumber warna — mengganti semua hex hardcoded yang gagal kontras.
- `:focus-visible` global + varian khusus footer (SC 2.4.7 Focus Visible).
- Override focus ring & placeholder bawaan Bootstrap 5 pada halaman login/register.
- `tambah_resep.php` kini ikut memuat `assets/style.css` agar standar kontras berlaku di semua halaman.
- Pesan kesalahan login memakai kelas `.auth-message` (8.48 : 1).

### Susunan Tim

NIM          | Nama                  | Username Github
-------------|-----------------------|----------------
607062500044 | Muhammad Ikram Idrus  | muhikram2725-hub
607062500042 | Rafif Mahardika Putra | RafifMahardikaPutra
6070620xxxx  | Naufal Faturrahman    | Naufal200

