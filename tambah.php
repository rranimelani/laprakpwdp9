<?php
require_once 'Database.php';
require_once 'Buku.php';

$buku  = new Buku((new Database())->connect());
$error = '';
$val   = ['judul' => '', 'penulis' => '', 'penerbit' => '', 'edisi' => 'Edisi 1', 'tahun' => date('Y'), 'stok' => 1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $val['judul']    = trim($_POST['judul'] ?? '');
    $val['penulis']  = trim($_POST['penulis'] ?? '');
    $val['penerbit'] = trim($_POST['penerbit'] ?? '');
    $val['edisi']    = trim($_POST['edisi'] ?? '');
    $val['tahun']    = (int) ($_POST['tahun'] ?? 0);
    $val['stok']     = (int) ($_POST['stok'] ?? 0);

    if ($val['judul'] === '' || $val['penulis'] === '' || $val['penerbit'] === '' || $val['edisi'] === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif ($val['tahun'] < 1900 || $val['tahun'] > (int) date('Y')) {
        $error = 'Tahun terbit tidak valid.';
    } elseif ($val['stok'] < 0) {
        $error = 'Stok tidak boleh negatif.';
    } else {
        // CREATE
        $buku->tambah($val['judul'], $val['penulis'], $val['penerbit'], $val['edisi'], $val['tahun'], $val['stok']);
        header('Location: index.php?pesan=tambah');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Buku - Perpustakaan Rani Melani</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>📚 Perpustakaan Rani Melani</h1>
    <p>Tambah buku baru</p>
  </header>

  <div class="container">
    <div class="card form-card">
      <h2>Tambah Buku</h2>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <label>Judul Buku</label>
        <input type="text" name="judul" required value="<?= htmlspecialchars($val['judul']) ?>">

        <label>Penulis</label>
        <input type="text" name="penulis" required value="<?= htmlspecialchars($val['penulis']) ?>">

        <label>Penerbit</label>
        <input type="text" name="penerbit" required value="<?= htmlspecialchars($val['penerbit']) ?>">

        <label>Edisi</label>
        <input type="text" name="edisi" required placeholder="Contoh: Edisi 2" value="<?= htmlspecialchars($val['edisi']) ?>">

        <label>Tahun Terbit</label>
        <input type="number" name="tahun" required min="1900" max="<?= date('Y') ?>" value="<?= $val['tahun'] ?>">

        <label>Jumlah Stok</label>
        <input type="number" name="stok" required min="0" value="<?= $val['stok'] ?>">

        <div class="form-aksi">
          <button class="btn btn-hijau" type="submit">Simpan</button>
          <a class="btn btn-abu" href="index.php">Batal</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
