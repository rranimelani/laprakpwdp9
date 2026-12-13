<?php
require_once 'Database.php';
require_once 'Buku.php';

$buku = new Buku((new Database())->connect());
$id   = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$item = $buku->cari($id);

if (!$item) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $edisi = trim($_POST['edisi'] ?? '');
    $stok  = (int) ($_POST['stok'] ?? -1);

    if ($edisi === '') {
        $error = 'Edisi wajib diisi.';
    } elseif ($stok < 0) {
        $error = 'Stok tidak boleh negatif.';
    } else {
        $buku->ubah($id, $edisi, $stok);
        header('Location: index.php?pesan=ubah');
        exit;
    }
    $item['edisi'] = $edisi;
    $item['stok']  = $stok;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Buku - Perpustakaan Rani Melani</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>📚 Perpustakaan Rani Melani</h1>
    <p>Perbarui stok atau edisi buku</p>
  </header>

  <div class="container">
    <div class="card form-card">
      <h2>Edit Buku</h2>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <input type="hidden" name="id" value="<?= $item['id'] ?>">

        <label>Judul Buku</label>
        <input type="text" value="<?= htmlspecialchars($item['judul']) ?>" readonly>

        <label>Penulis</label>
        <input type="text" value="<?= htmlspecialchars($item['penulis']) ?>" readonly>

        <label>Edisi</label>
        <input type="text" name="edisi" required value="<?= htmlspecialchars($item['edisi']) ?>">

        <label>Jumlah Stok</label>
        <input type="number" name="stok" required min="0" value="<?= (int) $item['stok'] ?>">

        <div class="form-aksi">
          <button class="btn btn-kuning" type="submit">Perbarui</button>
          <a class="btn btn-abu" href="index.php">Batal</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
