<?php
// $skrip_halaman (array nama file di assets/js) boleh diisi halaman sebelum memuat file ini.
$skrip_halaman = $skrip_halaman ?? [];
?>
  <footer class="site-footer">
    <div class="container">
      <p class="copy">@Copyright by <?= e($IDENTITAS['npm'] . '_' . $IDENTITAS['nama'] . '_' . $IDENTITAS['kelas']) ?></p>
      <p class="disc">Dibuat sebagai tugas mata kuliah Pemrograman Web 1.</p>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap.bundle.min.js"></script>
  <script src="assets/js/notifikasi.js"></script>
<?php foreach ($skrip_halaman as $s): ?>
  <script src="assets/js/<?= e($s) ?>.js"></script>
<?php endforeach; ?>
</body>
</html>
