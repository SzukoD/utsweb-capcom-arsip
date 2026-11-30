<?php
require_once 'includes/init.php';

$id = $_GET['id'] ?? '';
$stmt = $database_connection->prepare('SELECT * FROM informasi WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();

$menu_aktif = 'beranda';

// Percabangan: id tidak ada di database -> tampilkan pesan 404, bukan halaman kosong
if (!$item) {
    http_response_code(404);
    $judul_halaman = 'Informasi tidak ditemukan - Arsip Capcom';
    require 'includes/header.php';
    ?>
  <main>
    <section class="section">
      <div class="container" style="max-width:40rem">
        <h1 class="section-title">Informasi tidak ditemukan</h1>
        <p>Nomor informasi di alamat halaman ini tidak ada di database. Pilih salah satu franchise dari papan skor.</p>
        <a class="btn btn-capcom" href="index.php#papan-skor">Kembali ke papan skor</a>
      </div>
    </section>
  </main>
<?php
    require 'includes/footer.php';
    exit;
}

$maks = (float)$database_connection->query('SELECT MAX(penjualan_juta) FROM informasi')->fetchColumn();
$lebar = $maks > 0 ? round(((float)$item['penjualan_juta'] / $maks) * 100) : 0;

// Navigasi sebelumnya / berikutnya (melingkar menurut id)
$sebelum = $database_connection->prepare('SELECT id, judul FROM informasi WHERE id < ? ORDER BY id DESC LIMIT 1');
$sebelum->execute([$item['id']]);
$sebelum = $sebelum->fetch() ?: $database_connection->query('SELECT id, judul FROM informasi ORDER BY id DESC LIMIT 1')->fetch();
$sesudah = $database_connection->prepare('SELECT id, judul FROM informasi WHERE id > ? ORDER BY id ASC LIMIT 1');
$sesudah->execute([$item['id']]);
$sesudah = $sesudah->fetch() ?: $database_connection->query('SELECT id, judul FROM informasi ORDER BY id ASC LIMIT 1')->fetch();


$inisial = '';
foreach (explode(' ', $item['judul']) as $kata) { $inisial .= mb_substr($kata, 0, 1); }
$inisial = mb_substr($inisial, 0, 2);

$judul_halaman = $item['judul'] . ' - Arsip Capcom';
require 'includes/header.php';
?>
  <main>
    <header class="detail-hero">
      <div class="container">
        <nav aria-label="Jejak halaman">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item"><a href="index.php#papan-skor">Franchise</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= e($item['judul']) ?></li>
          </ol>
        </nav>
        <h1><?= e($item['judul']) ?></h1>
        <p class="tagline"><?= e($item['genre']) ?>, pertama rilis pada <?= (int)$item['tahun_debut'] ?></p>
        <span class="ghost" aria-hidden="true"><?= e($inisial) ?></span>
      </div>
    </header>

    <section class="section">
      <div class="container">
        <div class="row gy-5 gx-lg-5">
          <div class="col-lg-7">
            <h2 class="section-title">Tentang seri ini</h2>
            <p style="max-width:62ch"><?= e($item['deskripsi']) ?></p>
            <dl class="spec mt-4">
              <div><dt>Genre</dt><dd><?= e($item['genre']) ?></dd></div>
              <div><dt>Debut</dt><dd><?= (int)$item['tahun_debut'] ?></dd></div>
              <div><dt>Entri terbaru</dt><dd><?= e($item['entri_terbaru']) ?></dd></div>
              <div><dt>Judul terlaris</dt><dd><?= e($item['judul_terlaris']) ?></dd></div>
            </dl>
          </div>
          <div class="col-lg-5">
            <div class="score-card">
              <p class="label">Penjualan judul terlaris</p>
              <div class="big"><?= skor($item['penjualan_juta']) ?><small>juta kopian</small></div>
              <p class="title-sold"><?= e($item['judul_terlaris']) ?></p>
              <div class="bar" role="img" aria-label="<?= $lebar ?> persen dari franchise terlaris"><i style="width:<?= $lebar ?>%"></i></div>
              <p class="cmp">Dibanding franchise teratas (<?= e(number_format($maks, 1)) ?> juta). Data per 30 September 2026.</p>
            </div>
          </div>
        </div>

        <div class="pager">
          <a href="detail.php?id=<?= (int)$sebelum['id'] ?>"><small>Sebelumnya</small><span class="name"><?= e($sebelum['judul']) ?></span></a>
          <a class="next" href="detail.php?id=<?= (int)$sesudah['id'] ?>"><small>Berikutnya</small><span class="name"><?= e($sesudah['judul']) ?></span></a>
        </div>
      </div>
    </section>
  </main>
<?php require 'includes/footer.php'; ?>
