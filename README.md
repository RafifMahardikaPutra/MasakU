# Masak-U — Web Aplikasi Berbagi Resep Makanan

Aplikasi web berbagi resep masakan yang dibangun dengan **PHP + MySQL (MariaDB)** dan antarmuka **Bootstrap 5 + jQuery + AJAX**.

---

## Masalah

1. **Sulit menentukan menu harian.** Mahasiswa, ibu rumah tangga, dan penggemar kuliner sering kehabisan ide memasak dan menghabiskan waktu lama hanya untuk mencari inspirasi menu.
2. **Resep tersebar dan tidak tersimpan.** Resep yang menarik ditemukan di media sosial/forum, tetapi mudah hilang dan sulit dicari kembali karena tidak terpusat.
3. **Tidak ada tempat berbagi resep secara sederhana.** Pengguna yang punya kreasi makanan tidak punya wadah ringan untuk mempublikasikannya tanpa proses rumit seperti media sosial.
4. **Tidak ada umpan balik dari resep yang dibagikan.** Pengunggah resep tidak tahu resepnya disukai atau tidak.
5. **Masalah aksesibilitas antarmuka.** Banyak web resep menggunakan warna dengan kontras rendah sehingga sulit dibaca oleh pengguna dengan keterbatasan penglihatan, serta fokus keyboard yang tidak terlihat.

---

## Solusi

Membangun web aplikasi **Masak-U** yang menyediakan satu tempat untuk mencari, menyimpan, menerbitkan, dan menilai resep masakan.

| Masalah | Solusi |
|---|---|
| Ide menu terbatas | Fitur **cari resep** (real-time via AJAX) dan **filter kategori** (Makanan Berat, Makanan Ringan, Minuman) |
| Resep tersebar | Fitur **simpan resep** milik pengguna lain ke halaman profil |
| Sulit berbagi kreasi | Fitur **tambah / edit / hapus resep** dengan upload foto makanan |
| Tidak ada umpan balik | Fitur **like** pada setiap resep dengan jumlah like |
| Aksesibilitas buruk | Palet warna terpusat di `assets/style.css` (`:root`) yang memenuhi **WCAG 2.1 Level AA**, `:focus-visible` global, dan focus ring khusus footer |

**Cara kerja singkat:**

- Halaman dibangun dengan PHP prosedural (`mysqli`) dan satu file koneksi: `connection.php`.
- Data resep diambil lewat endpoint JSON `rest/list_makanan.php` lalu dirender oleh `ajax.js` secara asinkron (halaman tidak perlu reload).
- Autentikasi memakai `session` PHP dengan `password_hash()`/`password_verify()` (bcrypt).
- Struktur file interaksi: `index.php` (beranda), `login.php` / `register.php`, `profile.php`, `detail_resep.php`, `tambah_resep.php`, `edit_resep.php`, plus file aksi `submit_resep.php`, `like_resep.php`, `unlike_resep.php`, `simpan_resep.php`, `hapus_simpan_resep.php`, `hapus_resep.php`.

---

## Hasil

**Fitur yang dihasilkan:**

- ✅ Registrasi & login pengguna (password ter-hash bcrypt, session-based)
- ✅ Tambah resep (nama makanan, bahan, langkah, kategori, upload foto)
- ✅ Edit & hapus resep milik sendiri
- ✅ Simpan / lepas simpan resep milik pengguna lain
- ✅ Like / unlike resep beserta jumlah like
- ✅ Pencarian resep real-time (nama makanan & bahan)
- ✅ Filter resep per kategori
- ✅ Halaman detail resep dan halaman profil pengguna
- ✅ Profil pengguna dengan foto (default bila belum diunggah)

**Struktur database (`DB/masaku.sql`):**

| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna (`username`, `password` bcrypt, `name`, `photo`) |
| `posts` | Resep (`nama_makanan`, `bahan_bahan`, `langkah_langkah`, `kategori`, `foto`, `created_at`) |
| `likes` | Like pengguna terhadap resep |
| `simpan_resep` | Daftar resep yang disimpan pengguna |

**Data contoh bawaan (seed):**

- Akun: `joko` / `kuro` (password ter-hash, bisa diganti lewat register baru)
- 4 resep contoh & beberapa data like/simpan


## Cara Menjalankan Project

### 1. Prasyarat

- [XAMPP](https://www.apachefriends.org/) (Apache, MariaDB/MySQL, PHP 8.x) — atau WAMP/Laragon
- Browser (Chrome/Firefox/Edge)

### 2. Salin folder project

Salin folder `MasakU` ke folder dokument root XAMPP:

```
C:\xampp\htdocs\MasakU
```

### 3. Jalankan Apache & MySQL

Buka **XAMPP Control Panel** → klik **Start** pada **Apache** dan **MySQL**.

### 4. Import database

1. Buka `http://localhost/phpmyadmin`
2. Klik tab **Import** → pilih file `DB/masaku.sql`
3. Klik **Go** — database `masaku` beserta 4 tabel (`users`, `posts`, `likes`, `simpan_resep`) dan data contoh akan terbuat.

> File dump juga bisa dijalankan lewat terminal:
> ```bash
> mysql -u root < DB/masaku.sql
> ```

### 5. Cek koneksi database

Pastikan isi `connection.php` sesuai dengan konfigurasi XAMPP Anda:

```php
$host = "localhost";
$user = "root";
$pass = "";        // default XAMPP: kosong
$db   = "masaku";  // harus sama dengan nama database hasil import
```

### 6. Buka aplikasi

Arahkan browser ke:

```
http://localhost/MasakU/
```

Halaman utama (`index.php`) akan menampilkan daftar resep. Daftar resep, pencarian, dan filter dimuat lewat AJAX dari `rest/list_makanan.php`, jadi pastikan Apache berjalan lancar agar data tampil.

### 7. Login / daftar

- Buka `http://localhost/MasakU/register.php` untuk membuat akun baru, atau
- Login di `http://localhost/MasakU/login.php` (data contoh: `joko`).

Setelah login, Anda dapat menambah, mengedit, menyimpan, dan menyukai resep.

![image Alt](https://github.com/RafifMahardikaPutra/MasakU/blob/main/MasakU%20Dashboard.png?raw=true)


### Troubleshooting

| Gejala | Penyebab / Solusi |
|---|---|
| Halaman blank / `Database error!` | MySQL belum jalan atau nama database bukan `masaku` |
| Daftar resep kosong | Import `DB/masaku.sql` belum dilakukan, atau `rest/list_makanan.php` gagal (cek Network di DevTools) |
| Foto resep tidak muncul | Folder `makanan/` (upload resep) & `profile/` (foto pengguna) tidak ada atau tidak dapat ditulis |
| Foto profil pengguna default semua | Pastikan folder `profile/` berisi `default.png` |
| CSS tidak termuat | Folder `assets/style.css` tidak ada di lokasi yang benar |
| Port 80 bentrok | Ubah port Apache di `http://localhost:8080` (XAMPP → Config → Apache → httpd.conf) |

---

### Susunan Tim

NIM          | Nama                  | Username Github
-------------|-----------------------|----------------
607062500044 | Muhammad Ikram Idrus  | muhikram2725-hub
607062500042 | Rafif Mahardika Putra | RafifMahardikaPutra
6070620xxxx  | Naufal Faturrahman    | Naufal200
