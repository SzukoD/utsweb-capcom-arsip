<?php
// Variabel yang diisi halaman sebelum memuat file ini:
//   $judul_halaman (string), $menu_aktif (string)
$judul_halaman = $judul_halaman ?? 'Arsip Capcom';
$menu_aktif    = $menu_aktif ?? '';
$user          = user_login();
$flash         = ambil_flash();

function nav_link($href, $label, $kunci, $aktif) {
    $cls = $kunci === $aktif ? 'nav-link active' : 'nav-link';
    $cur = $kunci === $aktif ? ' aria-current="page"' : '';
    return '<li class="nav-item"><a class="' . $cls . '" href="' . $href . '"' . $cur . '>' . $label . '</a></li>';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul_halaman) ?></title>
  <meta name="description" content="Informasi perusahaan Capcom. Situs fan tidak resmi untuk tugas kuliah.">
  <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg site-nav" aria-label="Navigasi utama">
    <div class="container">
      <a class="navbar-brand" href="index.php">Arsip Capcom</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav" aria-controls="menuNav" aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menuNav">
        <ul class="navbar-nav me-auto">
          <?= nav_link('index.php', 'Beranda', 'beranda', $menu_aktif) ?>
          <?php if ($user): ?>
            <?= nav_link('menu.php', 'Menu utama', 'menu', $menu_aktif) ?>
          <?php else: ?>
            <?= nav_link('index.php#profil-perusahaan', 'Profil', 'profil', $menu_aktif) ?>
            <?= nav_link('index.php#sejarah-singkat', 'Sejarah', 'sejarah', $menu_aktif) ?>
          <?php endif; ?>
        </ul>
        <div class="d-flex align-items-lg-center flex-column flex-lg-row">
          <?php if ($user): ?>
            <span class="user-chip me-lg-3 mb-2 mb-lg-0">Masuk sebagai <strong><?= e($user['username']) ?></strong></span>
            <form method="post" action="logout.php" class="m-0">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-coin btn-sm">Keluar</button>
            </form>
          <?php else: ?>
            <a class="btn btn-line btn-sm me-2 mb-2 mb-lg-0" href="login.php">Masuk</a>
            <a class="btn btn-coin btn-sm" href="register.php">Daftar</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <!-- Wadah notifikasi (diisi assets/js/notifikasi.js) -->
  <div class="toast-container position-fixed top-0 end-0 p-3" id="wadahNotif" aria-live="polite" aria-atomic="true"></div>
  <?php if ($flash): ?>
    <div id="dataFlash" hidden data-tipe="<?= e($flash['tipe']) ?>" data-pesan="<?= e($flash['pesan']) ?>"></div>
  <?php endif; ?>
