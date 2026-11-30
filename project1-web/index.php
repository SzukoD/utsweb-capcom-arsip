<?php
require_once 'includes/init.php';

$franchise = semua_informasi($database_connection);
$maks = count($franchise) > 0 ? (float)$franchise[0]['penjualan_juta'] : 1;

$judul_halaman = 'Arsip Capcom - Game dari Osaka sejak 1979';
$menu_aktif = 'beranda';
require 'includes/header.php';
?>
  <main>
    <header class="hero">
      <div class="container">
        <div class="row align-items-center gy-5 gx-lg-5">
          <div class="col-lg-5">
            <h1>Game dari Osaka, sejak 1979</h1>
            <p class="lead">Capcom memulai dari mesin arcade dan kini punya delapan franchise besar. Pilih satu dari papan skor untuk membaca detailnya.</p>
            <a class="btn btn-coin btn-lg" href="#papan-skor">Lihat papan skor</a>
          </div>
          <div class="col-lg-7" id="papan-skor">
            <section class="scoreboard" aria-labelledby="judulBoard">
              <div class="board-head">
                <h2 id="judulBoard">Papan skor franchise</h2>
                <small>Judul terlaris, juta kopian</small>
              </div>
              <?php if (count($franchise) === 0): ?>
                <p class="board-foot">Belum ada data. Impor <code>database.sql</code> lalu muat ulang halaman.</p>
              <?php else: ?>
              <ol class="board-list">
                <?php foreach ($franchise as $i => $f):
                    $lebar = round(((float)$f['penjualan_juta'] / $maks) * 100); ?>
                <li>
                  <a class="board-row" href="detail.php?id=<?= (int)$f['id'] ?>" aria-label="<?= e($f['judul']) ?>, <?= e(number_format((float)$f['penjualan_juta'], 1)) ?> juta kopian. Lihat detail">
                    <span class="rank"><?= $i + 1 ?></span>
                    <span>
                      <span class="name"><?= e($f['judul']) ?></span>
                      <span class="meta"><?= e($f['genre']) ?>, sejak <?= (int)$f['tahun_debut'] ?></span>
                    </span>
                    <span class="bar" aria-hidden="true"><i style="--w:<?= $lebar ?>%"></i></span>
                    <span class="score"><?= skor($f['penjualan_juta']) ?></span>
                  </a>
                </li>
                <?php endforeach; ?>
              </ol>
              <?php endif; ?>
              <p class="board-foot">Data per 30 September 2026, dibulatkan. Sumber: daftar Platinum Titles Capcom.</p>
            </section>
          </div>
        </div>
      </div>
    </header>

    <section class="section" id="profil-perusahaan">
      <div class="container">
        <div class="row gy-5 gx-lg-5">
          <div class="col-lg-4">
            <h2 class="section-title">Profil perusahaan</h2>
            <p class="section-note">Capcom membuat dan menerbitkan game untuk konsol, PC, ponsel, dan arcade. Salah satu mesin game internalnya, RE Engine, dipakai di seri Resident Evil dan Monster Hunter Wilds.</p>
          </div>
          <div class="col-lg-8">
            <dl class="spec">
              <?php foreach ($PROFIL as $p): ?>
                <div><dt><?= e($p[0]) ?></dt><dd><?= e($p[1]) ?></dd></div>
              <?php endforeach; ?>
            </dl>
          </div>
        </div>
      </div>
    </section>

    <section class="section band-ink" id="sejarah-singkat">
      <div class="container">
        <div class="row gy-5 gx-lg-5">
          <div class="col-lg-4">
            <h2 class="section-title">Sejarah singkat</h2>
            <p class="section-note">Dari mesin arcade pertama sampai rilis terbaru, urut berdasarkan tahun.</p>
          </div>
          <div class="col-lg-8">
            <ol class="history">
              <?php foreach ($SEJARAH as $s): ?>
                <li><span class="yr"><?= e($s[0]) ?></span><span><?= e($s[1]) ?></span></li>
              <?php endforeach; ?>
            </ol>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require 'includes/footer.php'; ?>
