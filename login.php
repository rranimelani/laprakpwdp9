<?php
require_once 'auth.php';
wajibTamu();
require_once 'Database.php';
require_once 'User.php';

$user     = new User((new Database())->connect());
$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $data = $user->login($username, $password);

    if ($data) {
        session_regenerate_id(true);          // cegah session fixation
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['nama']     = $data['nama'];
        $_SESSION['username'] = $data['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}

$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Perpustakaan Rani Melani</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>📚 Perpustakaan Rani Melani</h1>
    <p>Silakan login untuk mengelola data buku</p>
  </header>

  <div class="container">
    <div class="card form-card">
      <h2>Login</h2>

      <?php if ($pesan === 'daftar'): ?>
        <div class="alert alert-sukses">Registrasi berhasil, silakan login.</div>
      <?php elseif ($pesan === 'logout'): ?>
        <div class="alert alert-sukses">Anda berhasil logout.</div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <label>Username</label>
        <input type="text" name="username" required value="<?= htmlspecialchars($username) ?>">

        <label>Password</label>
        <input type="password" name="password" required>

        <div class="form-aksi">
          <button class="btn" type="submit">Login</button>
        </div>
      </form>

      <p class="auth-link">Belum punya akun? <a href="register.php">Register di sini</a></p>
    </div>
  </div>
</body>
</html>
