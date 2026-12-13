<?php
require_once 'auth.php';
wajibLogin();
require_once 'Database.php';
require_once 'Buku.php';

$buku  = new Buku((new Database())->connect());
$cari  = trim($_GET['cari'] ?? '');
$data  = $buku->semua($cari);           
$pesan = $_GET['pesan'] ?? '';

$daftarPesan = [
    'tambah' => 'Buku baru berhasil ditambahkan.',
    'ubah'   => 'Data buku berhasil diperbarui.',
    'hapus'  => 'Buku berhasil dihapus.',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perpustakaan Rani Melani</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
      <header>
    <div class="userbar">
      <span>👤 <?= htmlspecialchars($_SESSION['nama']) ?></span>
      <form method="post" action="logout.php">
        <button class="btn btn-merah btn-kecil" type="submit">Logout</button>
      </form>
    </div>
    <h1>📚 Perpustakaan Rani Melani</h1>
    <p>Kelola data buku: tambah, lihat, perbarui, dan hapus</p>
  </header>

  <div class="container">
    <?php if (isset($daftarPesan[$pesan])): ?>
      <div class="alert alert-sukses"><?= $daftarPesan[$pesan] ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="toolbar">
        <form method="get">
          <input type="text" name="cari" placeholder="Cari judul atau penulis..."
                 value="<?= htmlspecialchars($cari) ?>">
          <button class="btn" type="submit">Cari</button>
          <?php if ($cari !== ''): ?>
            <a class="btn btn-abu" href="index.php">Reset</a>
          <?php endif; ?>
        </form>
        <a class="btn btn-hijau" href="tambah.php">+ Tambah Buku</a>
      </div>

      <?php if (empty($data)): ?>
        <div class="kosong">Belum ada data buku.</div>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>Penulis</th>
              <th>Penerbit</th>
              <th>Tahun</th>
              <th>Edisi</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data as $i => $b): ?>
              <?php
                $kelas = $b['stok'] == 0 ? 'badge-habis' : ($b['stok'] <= 2 ? 'badge-tipis' : 'badge-ok');
              ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= htmlspecialchars($b['judul']) ?></strong></td>
                <td><?= htmlspecialchars($b['penulis']) ?></td>
                <td><?= htmlspecialchars($b['penerbit']) ?></td>
                <td><?= $b['tahun_terbit'] ?></td>
                <td><?= htmlspecialchars($b['edisi']) ?></td>
                <td><span class="badge <?= $kelas ?>"><?= $b['stok'] ?></span></td>
                <td class="aksi">
                  <a class="btn btn-kuning btn-kecil" href="edit.php?id=<?= $b['id'] ?>">Edit</a>
                  <form method="post" action="hapus.php"
                        onsubmit="return confirm('Hapus buku &quot;<?= htmlspecialchars(addslashes($b['judul'])) ?>&quot;?');">
                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                    <button class="btn btn-merah btn-kecil" type="submit">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>

  <footer>&copy; <?= date('Y') ?> Perpustakaan Rani Melani</footer>
</body>
</html>
