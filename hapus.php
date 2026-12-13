<?php
require_once 'Database.php';
require_once 'Buku.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        (new Buku((new Database())->connect()))->hapus($id);
    }
    header('Location: index.php?pesan=hapus');
    exit;
}

header('Location: index.php');
exit;
