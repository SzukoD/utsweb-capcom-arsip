<?php
require_once 'includes/init.php';
wajib_tamu();

$lama  = ['nama' => '', 'username' => '', 'email' => ''];
$error = ['nama' => '', 'username' => '', 'email' => '', 'password' => '', 'ulang' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $ulang    = $_POST['ulang'] ?? '';
    $lama = ['nama' => $nama, 'username' => $username, 'email' => $email];

    if (!csrf_valid()) {
        flash('danger', 'Sesi form kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    } else {
        if ($nama === '') { $error['nama'] = 'Nama lengkap belum diisi.'; }

        if ($username === '') {
            $error['username'] = 'Username belum diisi.';
        } elseif (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $username)) {
            $error['username'] = 'Username 4 sampai 30 karakter: huruf, angka, atau garis bawah.';
        } else {
            $cek = $database_connection->prepare('SELECT 1 FROM users WHERE username = ?');
            $cek->execute([$username]);
            if ($cek->fetch()) { $error['username'] = 'Username sudah dipakai. Coba yang lain.'; }
        }

        if ($email === '') {
            $error['email'] = 'Email belum diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error['email'] = 'Format email belum benar, contoh: nama@contoh.id';
        } else {
            $cek = $database_connection->prepare('SELECT 1 FROM users WHERE email = ?');
            $cek->execute([$email]);
            if ($cek->fetch()) { $error['email'] = 'Email sudah terdaftar. Masuk saja atau pakai email lain.'; }
        }

        if ($password === '') {
            $error['password'] = 'Password belum diisi.';
        } elseif (strlen($password) < 6) {
            $error['password'] = 'Password minimal 6 karakter.';
        }

        if ($ulang === '') {
            $error['ulang'] = 'Ulangi password untuk memastikan tidak salah ketik.';
        } elseif ($ulang !== $password) {
            $error['ulang'] = 'Password dan ulangannya tidak sama.';
        }

        if (implode('', $error) === '') {
            $stmt = $database_connection->prepare('INSERT INTO users (nama, username, email, password) VALUES (?, ?, ?, ?)');
            $stmt->execute([$nama, $username, $email, password_hash($password, PASSWORD_DEFAULT)]);

            flash('success', 'Akun berhasil dibuat. Silakan masuk.');
            header('Location: login.php');
            exit;
        }
        flash('danger', 'Registrasi belum berhasil. Periksa isian yang bertanda merah.');
    }
}

function kelas_field($error, $nama) { return $error[$nama] !== '' ? 'is-invalid' : ''; }

$judul_halaman = 'Daftar - Arsip Capcom';
$menu_aktif = 'register';
$skrip_halaman = ['validasi'];
require 'includes/header.php';
?>
  <main class="auth">
    <aside class="auth-side">
      <div>
        <h1>Buat akun pemain baru</h1>
        <p>Isi data di samping. Setelah terdaftar kamu diarahkan ke halaman masuk.</p>
      </div>
      <div class="dotnum" aria-hidden="true">P2</div>
    </aside>
    <section class="auth-main">
      <div class="auth-card">
        <h2>Daftar</h2>
        <form id="formDaftar" method="post" action="register.php" novalidate>
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label" for="nama">Nama lengkap</label>
            <input class="form-control <?= kelas_field($error, 'nama') ?>" id="nama" name="nama" value="<?= e($lama['nama']) ?>" autocomplete="name">
            <div class="invalid-feedback"><?= e($error['nama']) ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input class="form-control <?= kelas_field($error, 'username') ?>" id="username" name="username" value="<?= e($lama['username']) ?>" autocomplete="username">
            <div class="form-text">4 sampai 30 karakter: huruf, angka, atau garis bawah.</div>
            <div class="invalid-feedback"><?= e($error['username']) ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control <?= kelas_field($error, 'email') ?>" type="email" id="email" name="email" value="<?= e($lama['email']) ?>" autocomplete="email">
            <div class="invalid-feedback"><?= e($error['email']) ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <div class="pw-wrap">
              <input class="form-control <?= kelas_field($error, 'password') ?>" type="password" id="password" name="password" autocomplete="new-password">
              <?= tombol_mata() ?>
            </div>
            <div class="form-text">Minimal 6 karakter.</div>
            <div class="invalid-feedback"><?= e($error['password']) ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="ulang">Ulangi password</label>
            <div class="pw-wrap">
              <input class="form-control <?= kelas_field($error, 'ulang') ?>" type="password" id="ulang" name="ulang" autocomplete="new-password">
              <?= tombol_mata() ?>
            </div>
            <div class="invalid-feedback"><?= e($error['ulang']) ?></div>
          </div>
          <button class="btn btn-capcom w-100 btn-lg mt-2" type="submit">Buat akun</button>
        </form>
        <p class="mt-3 mb-0">Sudah punya akun? <a href="login.php">Masuk</a></p>
      </div>
    </section>
  </main>
<?php require 'includes/footer.php'; ?>
