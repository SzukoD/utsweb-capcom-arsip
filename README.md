# Arsip Capcom

Tugas UTS Pemrograman Web 1, kelas TIF RP 24B CID, dosen Nova Agustina, S.T., M.Kom.

Oleh: M Dafa Dwi Saputra (24552011320)

Website informasi perusahaan **Capcom** (Project 1) dan **CRUD API** untuk data yang sama (Project 2), dalam satu repository dan satu database MySQL.

```
utsweb-capcom-arsip/
├── database.sql      Database bersama (tabel users + informasi)
├── project1-web/     Website: PHP, MySQL, Bootstrap 5
├── project2-api/     CRUD API: PHP PDO + koleksi Bruno
└── screenshots/      Bukti tampilan dan hasil uji
```

## Cara menjalankan (XAMPP)

1. Salin folder `capcom-arsip` ke `C:\xampp\htdocs\`, lalu nyalakan **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin`, tab **SQL**, tempel isi `database.sql`, lalu **Go**. Database `capcom_arsip` terbentuk beserta data awal.
3. Cek `project1-web/koneksi/connection.php` dan `project2-api/koneksi/connection.php`. Ubah `$database_port` jika port MySQL kamu bukan 3306.
4. Identitas untuk footer ada di `project1-web/config/identitas.php` (sudah terisi, ubah di sana jika perlu).
5. Buka website: `http://localhost/utsweb-capcom-arsip/project1-web/`

**Akun contoh:** username `dafadwis`, password `dafa123`. Kamu juga bisa membuat akun baru lewat halaman Daftar.

---

## Project 1: Website

**Teknologi:** PHP (PDO, session), MySQL, HTML, Bootstrap 5.3 (file lokal, tema kustom di `assets/css/style.css`).
JavaScript hanya dipakai untuk **validasi form** (`assets/js/validasi.js`, percabangan `if`) dan **notifikasi** toast Bootstrap (`assets/js/notifikasi.js`). Semua validasi diulang di PHP karena JavaScript bisa dilewati.

**Konsep desain:** papan skor arcade pada monitor CRT. Capcom berawal dari mesin arcade, dan data utamanya memang sebuah peringkat penjualan.

| Halaman | File | Keterangan |
|---|---|---|
| Halaman utama | `index.php` | Papan skor 8 franchise (dari database), profil, sejarah |
| Detail informasi | `detail.php?id=N` | Terbuka saat salah satu franchise dipilih |
| Login | `login.php` | Cek ke tabel `users`, password diperiksa dengan `password_verify` |
| Registrasi | `register.php` | Simpan ke tabel `users`, password di-hash dengan `password_hash` |
| Menu utama | `menu.php` | Hanya bisa dibuka setelah login, tabel franchise dengan pencarian |
| Keluar | `logout.php` | Menghapus sesi |

**Keamanan dasar:** prepared statement (anti SQL injection), `htmlspecialchars` pada semua output (anti XSS), token CSRF pada semua form POST, `session_regenerate_id` saat login.

**Footer** semua halaman berformat `@Copyright by 2452011320_M Dafa Dwi Saputra_TIF RP 24B CID`, diatur di `project1-web/config/identitas.php`.

### Screenshot

| Halaman utama | Detail informasi |
|---|---|
| ![Beranda](screenshots/01-beranda.png) | ![Detail](screenshots/02-detail.png) |

| Login (validasi + notifikasi) | Registrasi (validasi + notifikasi) |
|---|---|
| ![Login](screenshots/03-login-validasi.png) | ![Registrasi](screenshots/04-registrasi-validasi.png) |

| Menu utama (setelah login) | Tampilan mobile |
|---|---|
| ![Menu](screenshots/05-menu.png) | ![Mobile](screenshots/06-mobile-beranda.png) |

---

## Project 2: CRUD API

Mengikuti materi Pertemuan 7: PHP native, PDO, MySQL, diuji dengan Bruno. Tabel `informasi` adalah tabel yang sama dengan yang menampilkan papan skor di Project 1, jadi data yang diubah lewat API langsung terlihat di website.

Di Bruno: **Open Collection**, pilih `project2-api/bruno`, lalu pilih environment `local` (base URL `http://localhost/utsweb-capcom-arsip/project2-api`).

| Operasi | Method | URL | Body (form-data) |
|---|---|---|---|
| Read semua | GET | `/flow/get_data.php` | - |
| Read satu | GET | `/flow/get_data.php?id=3` | - |
| Create | POST | `/flow/insup_data.php` | `id` kosong + `judul`, `genre`, `tahun_debut`, `entri_terbaru`, `judul_terlaris`, `penjualan_juta`, `deskripsi` |
| Update | POST | `/flow/insup_data.php` | sama, tetapi `id` terisi |
| Delete | POST | `/flow/delete_data.php` | `id` |

Seperti di materi, `insup_data.php` menggabungkan insert dan update: **id kosong berarti insert, id terisi berarti update**. Semua query memakai prepared statement.

### Hasil uji

| # | Request | Status | Respons |
|---|---|---|---|
| 1 | GET `get_data.php` | 200 | Array 8 data, diurutkan dari penjualan terbesar |
| 2 | GET `get_data.php?id=3` | 200 | Objek Street Fighter |
| 3 | POST `insup_data.php` (id kosong) | 201 | `{"status":"success","message":"Data berhasil ditambahkan.","id":9}` |
| 4 | POST `insup_data.php` (id=9) | 200 | `{"status":"success","message":"Data berhasil diubah.","id":9}` |
| 5 | POST `delete_data.php` (id=9) | 200 | `{"status":"success","message":"Data berhasil dihapus."}` |
| 6 | POST `insup_data.php` (data kurang) | 400 | `{"status":"error","message":"judul, genre, tahun_debut, judul_terlaris, dan penjualan_juta wajib diisi."}` |
| 7 | GET `get_data.php?id=99` | 404 | `{"status":"error","message":"Data dengan id tersebut tidak ditemukan."}` |

### Screenshot Bruno

> Jalankan keenam request di koleksi Bruno, lalu simpan tangkapan layarnya ke folder `screenshots/` dengan nama berikut.

| Get semua data | Get satu data |
|---|---|
| ![Get semua](screenshots/api-1-get-semua.png) | ![Get satu](screenshots/api-2-get-satu.png) |

| Insert | Update |
|---|---|
| ![Insert](screenshots/api-3-insert.png) | ![Update](screenshots/api-4-update.png) |

| Delete | Validasi gagal |
|---|---|
| ![Delete](screenshots/api-5-delete.png) | ![Gagal](screenshots/api-6-gagal.png) |

---

## Catatan data

Angka penjualan adalah penjualan judul terlaris tiap franchise (juta kopian, dibulatkan) per 30 September 2026, bersumber dari daftar *Platinum Titles* Capcom. Profil perusahaan bersumber dari situs relasi investor Capcom. Seluruhnya dipakai sebagai data dummy untuk tugas ini.
