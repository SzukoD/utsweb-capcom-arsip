-- Database bersama untuk Project 1 (web) dan Project 2 (API).
-- Jalankan di phpMyAdmin tab SQL, atau:  mysql -u root < database.sql
CREATE DATABASE IF NOT EXISTS capcom_arsip CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE capcom_arsip;

-- ---------- Akun pengguna (login dan registrasi) ----------
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(100) NOT NULL,
  username   VARCHAR(30)  NOT NULL UNIQUE,
  email      VARCHAR(120) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,          -- hasil password_hash(), bukan teks asli
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun contoh: username player1, password capcom123
INSERT INTO users (nama, username, email, password) VALUES
  ('M Dafa Dwi Saputra', 'dafadwis', 'dafadwisaputra@gmail.com', '$2y$10$JCxKZodBOFhc8z1N0IRbm.GVSi3wsbuUH7TsH8R/AYYvwjPk3yu2W');

-- ---------- Informasi franchise (data dummy) ----------
DROP TABLE IF EXISTS informasi;
CREATE TABLE informasi (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  judul          VARCHAR(100)  NOT NULL,
  genre          VARCHAR(100)  NOT NULL,
  tahun_debut    SMALLINT UNSIGNED NOT NULL,
  entri_terbaru  VARCHAR(150)  NOT NULL DEFAULT '',
  judul_terlaris VARCHAR(150)  NOT NULL,
  penjualan_juta DECIMAL(5,1)  NOT NULL,
  deskripsi      TEXT          NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO informasi (id, judul, genre, tahun_debut, entri_terbaru, judul_terlaris, penjualan_juta, deskripsi) VALUES
  (1, 'Resident Evil', 'Survival horror', 1996, 'Resident Evil Requiem (2026)', 'Resident Evil 2 (remake)', 20.3, 'Seri survival horror yang debut di PlayStation pada 1996. Remake-nya dibangun di atas RE Engine, mesin game internal Capcom. Resident Evil Requiem rilis 27 Februari 2026 dan sudah melewati 8 juta kopian.'),
  (2, 'Monster Hunter', 'Action RPG', 2004, 'Monster Hunter Wilds (2025)', 'Monster Hunter: World', 22.5, 'Pemain memburu monster raksasa lalu membuat senjata dan zirah dari bagian tubuhnya, sendirian atau bersama tiga teman. Monster Hunter: World pada 2018 membawa seri ini ke pemain di luar Jepang.'),
  (3, 'Street Fighter', 'Fighting game', 1987, 'Street Fighter 6 (2023)', 'Street Fighter V', 8.0, 'Berawal dari mesin arcade pada 1987. Street Fighter II (1991) memicu ledakan game fighting di arcade di seluruh dunia dan membentuk kultur turnamen yang masih hidup sampai sekarang.'),
  (4, 'Devil May Cry', 'Action hack and slash', 2001, 'Devil May Cry 5 (2019)', 'Devil May Cry 5', 12.7, 'Aksi cepat dengan sistem penilaian gaya: semakin variatif serangannya, semakin tinggi peringkat pemain. Lahir di PlayStation 2 pada 2001 dan Devil May Cry 5 menjadi entri terlaris seri ini.'),
  (5, 'Mega Man', 'Action platformer', 1987, 'Mega Man 11 (2018)', 'Mega Man 11', 2.4, 'Platformer 2D yang terkenal karena pemain mengambil kemampuan musuh yang dikalahkan. Debut di Famicom pada 1987 dan sampai kini punya banyak sub-seri, dari Mega Man X sampai Zero.'),
  (6, 'Ace Attorney', 'Adventure visual novel', 2001, 'Ace Attorney Investigations Collection (2024)', 'Phoenix Wright: Ace Attorney Trilogy', 5.2, 'Pemain menjadi pengacara pembela yang mencari kontradiksi dalam kesaksian saksi di ruang sidang. Debut di Game Boy Advance pada 2001 dan ceritanya menjadi inti seri ini.'),
  (7, 'Dragon''s Dogma', 'Action RPG', 2012, 'Dragon''s Dogma 2 (2024)', 'Dragon''s Dogma 2', 4.3, 'RPG dunia terbuka dengan sistem pawn, yaitu pendamping yang bisa dipinjam dari pemain lain lewat internet. Dragon''s Dogma 2 rilis pada 2024 dan menjadi entri terlaris seri ini.'),
  (8, 'Onimusha', 'Action-adventure', 2001, 'Onimusha: Way of the Sword (2026)', 'Onimusha 2: Samurai''s Destiny', 2.1, 'Samurai melawan makhluk iblis di Jepang era Sengoku. Debut di PlayStation 2 pada 2001, lalu kembali lewat Onimusha: Way of the Sword pada 2026.');
