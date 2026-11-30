<?php
require_once 'includes/init.php';
wajib_tamu(); // sudah login? langsung ke menu

$username_lama = '';
$error = ['username' => '', 'password' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $username_lama = $username;

    // Validasi di sisi server
    if (!csrf_valid()) {
        flash('danger', 'Sesi form kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    } elseif ($username === '') {
        $error['username'] = 'Username belum diisi.';
    } elseif ($password === '') {
        $error['password'] = 'Password belum diisi.';
    } else {
        $stmt = $database_connection->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $akun = $stmt->fetch();

        if (!$akun) {
            $error['username'] = 'Username tidak terdaftar. Daftar dulu atau pakai akun contoh.';
        } elseif (!password_verify($password, $akun['password'])) {
            $error['password'] = 'Password salah. Periksa lagi, huruf besar dan kecil dibedakan.';
        } else {
            // Login berhasil -> simpan sesi, pindah ke Halaman Menu Utama
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'       => (int)$akun['id'],
                'nama'     => $akun['nama'],
                'username' => $akun['username'],
                'email'    => $akun['email'],
            ];
            flash('success', 'Berhasil masuk. Selamat datang, ' . $akun['nama'] . '.');
            header('Location: menu.php');
            exit;
        }
    }
    if ($error['username'] !== '' || $error['password'] !== '') {
        flash('danger', 'Login gagal. ' . ($error['username'] ?: $error['password']));
    }
}

$judul_halaman = 'Masuk - Arsip Capcom';
$menu_aktif = 'login';
$skrip_halaman = ['validasi'];
require 'includes/header.php';
?>
  <main class="auth">
    <aside class="auth-side">
      <div>
        <h1>Masuk untuk membuka menu utama</h1>
        <p>Menu utama berisi tabel semua franchise yang bisa dicari dan dibuka detailnya.</p>
      </div>
      <div class="dotnum" aria-hidden="true">1UP</div>
    </aside>
    <section class="auth-main">
      <div class="auth-card">
        <h2>Masuk</h2>
        <form id="formLogin" method="post" action="login.php" novalidate>
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input class="form-control <?= $error['username'] ? 'is-invalid' : '' ?>" id="username" name="username" value="<?= e($username_lama) ?>" autocomplete="username" autofocus>
            <div class="invalid-feedback"><?= e($error['username']) ?></div>
          </div>
          <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <div class="pw-wrap">
              <input class="form-control <?= $error['password'] ? 'is-invalid' : '' ?>" type="password" id="password" name="password" autocomplete="current-password">
              <?= tombol_mata() ?>
            </div>
            <div class="invalid-feedback"><?= e($error['password']) ?></div>
          </div>
          <button class="btn btn-capcom w-100 btn-lg" type="submit">Masuk</button>
        </form>
        <p class="mt-3 mb-4">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
        <div class="notice">
          <strong>Akun login:</strong> username <code>dafadwis</code>, password <code>dafa123</code>.
        </div>
      </div>
    </section>
  </main>
<?php require 'includes/footer.php'; ?>
