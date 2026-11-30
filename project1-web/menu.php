<?php
require_once 'includes/init.php';
wajib_login(); // belum login -> kembali ke login.php

$user = user_login();
$q = trim($_GET['q'] ?? '');

$total = (int)$database_connection->query('SELECT COUNT(*) FROM informasi')->fetchColumn();
if ($q === '') {
    $hasil = semua_informasi($database_connection);
} else {
    $like = '%' . $q . '%';
    $stmt = $database_connection->prepare(
        'SELECT * FROM informasi WHERE judul LIKE ? OR genre LIKE ? OR judul_terlaris LIKE ?
         ORDER BY penjualan_juta DESC, id ASC'
    );
    $stmt->execute([$like, $like, $like]);
    $hasil = $stmt->fetchAll();
}

$judul_halaman = 'Menu utama - Arsip Capcom';
$menu_aktif = 'menu';
require 'includes/header.php';
?>
  <main>
    <header class="menu-head">
      <div class="container">
        <h1>Halo, <?= e($user['nama']) ?></h1>
        <p>Semua franchise Capcom dalam satu tabel, diurutkan dari penjualan judul terlaris. Ketik di kolom cari untuk menyaring.</p>
      </div>
    </header>

    <section class="section">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-9">
            <form class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3" method="get" action="menu.php" role="search">
              <div style="flex:1 1 16rem; max-width:26rem">
                <label class="form-label" for="cari">Cari franchise, genre, atau judul</label>
                <div class="input-group">
                  <input class="form-control" id="cari" name="q" type="search" value="<?= e($q) ?>" placeholder="Contoh: horror">
                  <button class="btn btn-ink-line" type="submit">Cari</button>
                </div>
              </div>
              <p class="mb-2 text-secondary"><?= count($hasil) ?> dari <?= $total ?> franchise<?php if ($q !== ''): ?>, <a href="menu.php">hapus pencarian</a><?php endif; ?></p>
            </form>

            <div class="table-wrap table-responsive">
              <table class="table">
                <thead>
                  <tr><th>Franchise</th><th>Genre</th><th>Debut</th><th>Judul terlaris</th><th class="text-end">Juta</th><th></th></tr>
                </thead>
                <tbody>
                  <?php foreach ($hasil as $x): ?>
                  <tr>
                    <td class="fr"><?= e($x['judul']) ?></td>
                    <td><?= e($x['genre']) ?></td>
                    <td class="num"><?= (int)$x['tahun_debut'] ?></td>
                    <td><?= e($x['judul_terlaris']) ?></td>
                    <td class="num text-end"><?= skor($x['penjualan_juta']) ?></td>
                    <td class="text-end"><a class="btn btn-ink-line btn-sm text-nowrap" href="detail.php?id=<?= (int)$x['id'] ?>">Lihat detail</a></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <?php if (count($hasil) === 0): ?>
                <p class="p-4 mb-0">Tidak ada franchise yang cocok dengan kata kunci itu. Hapus kata kunci untuk melihat semuanya.</p>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-3">
            <aside class="account-card" aria-label="Akun saya">
              <h2 class="mb-3" style="font-size:1.15rem">Akun saya</h2>
              <dl>
                <dt>Nama</dt><dd><?= e($user['nama']) ?></dd>
                <dt>Username</dt><dd><?= e($user['username']) ?></dd>
                <dt>Email</dt><dd style="overflow-wrap:anywhere"><?= e($user['email']) ?></dd>
              </dl>
              <a class="btn btn-capcom w-100" href="index.php#papan-skor">Ke papan skor</a>
            </aside>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php require 'includes/footer.php'; ?>
