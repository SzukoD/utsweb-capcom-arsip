<?php
// Dimuat di baris pertama setiap halaman: session, database, fungsi bantu.
session_start();
require_once __DIR__ . '/../koneksi/connection.php';   // menghasilkan $database_connection
require_once __DIR__ . '/../config/identitas.php';
require_once __DIR__ . '/../config/data_statis.php';

// Cegah XSS: selalu bungkus data yang ditampilkan dengan e()
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Angka satu desimal untuk font papan skor (titik dirapatkan lewat CSS)
function skor($angka) {
    return str_replace('.', '<span class="pt">.</span>', number_format((float)$angka, 1, '.', ''));
}

// Pesan sekali tampil (jadi notifikasi toast di halaman berikutnya)
function flash($tipe, $pesan) {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}
function ambil_flash() {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// Status login
function user_login() {
    return $_SESSION['user'] ?? null;
}
function wajib_login() {
    if (user_login() === null) {
        flash('warning', 'Silakan masuk dulu untuk membuka menu utama.');
        header('Location: login.php');
        exit;
    }
}
function wajib_tamu() {
    if (user_login() !== null) {
        header('Location: menu.php');
        exit;
    }
}

// Tombol mata untuk menampilkan / menyembunyikan password (dihidupkan assets/js/validasi.js)
function tombol_mata() {
    $svg = '<svg class="%s" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>';
    $mata = '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
    $coret = '<path d="M17.9 17.9A10.5 10.5 0 0 1 12 19C5.6 19 2 12 2 12a18 18 0 0 1 4.1-5.1"/><path d="M9.9 5.2A9.7 9.7 0 0 1 12 5c6.4 0 10 7 10 7a18 18 0 0 1-2.2 3.2"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="M3 3l18 18"/>';
    return '<button type="button" class="pw-toggle" aria-label="Tampilkan password" aria-pressed="false">'
         . sprintf($svg, 'ic-on', $mata) . sprintf($svg, 'ic-off', $coret) . '</button>';
}

// Token CSRF untuk semua form POST
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_valid() {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// Ambil data franchise dari database
function semua_informasi($db) {
    return $db->query('SELECT * FROM informasi ORDER BY penjualan_juta DESC, id ASC')->fetchAll();
}
?>
