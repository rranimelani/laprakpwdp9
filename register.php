<?php
require_once 'auth.php';
wajibTamu();
require_once 'Database.php';
require_once 'User.php';

$user  = new User((new Database())->connect());
$error = '';
$val   = ['nama' => '', 'username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $val['nama']     = trim($_POST['nama'] ?? '');
    $val['username'] = trim($_POST['username'] ?? '');
    $password        = $_POST['password'] ?? '';
    $konfirmasi      = $_POST['konfirmasi'] ?? '';

    if ($val['nama'] === '' || $val['username'] === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $val['username'])) {
        $error = 'Username 4-30 karakter, hanya huruf, angka, dan underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif ($user->usernameAda($val['username'])) {
        $error = 'Username sudah dipakai, pilih yang lain.';
    } else {
        $user->daftar($val['nama'], $val['username'], $password);
        header('Location: login.php?pesan=daftar');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Perpustakaan Rani Melani</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>📚 Perpustakaan Rani Melani</h1>
    <p>Buat akun baru</p>
  </header>

  <div class="container">
    <div class="card form-card">
      <h2>Register</h2>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required value="<?= htmlspecialchars($val['nama']) ?>">

        <label>Username</label>
        <input type="text" name="username" required value="<?= htmlspecialchars($val['username']) ?>">

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" required>

        <div class="form-aksi">
          <button class="btn btn-hijau" type="submit">Daftar</button>
        </div>
      </form>

      <p class="auth-link">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
  </div>
</body>
</html>
