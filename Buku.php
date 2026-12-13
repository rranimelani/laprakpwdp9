<?php
class Buku
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function tambah(string $judul, string $penulis, string $penerbit, string $edisi, int $tahun, int $stok): bool
    {
        $sql = "INSERT INTO buku (judul, penulis, penerbit, edisi, tahun_terbit, stok)
                VALUES (?, ?, ?, ?, ?, ?)";
        return $this->db->prepare($sql)->execute([$judul, $penulis, $penerbit, $edisi, $tahun, $stok]);
    }

    public function semua(string $cari = ''): array
    {
        if ($cari !== '') {
            $stmt = $this->db->prepare(
                "SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ? ORDER BY id DESC"
            );
            $stmt->execute(["%$cari%", "%$cari%"]);
        } else {
            $stmt = $this->db->query("SELECT * FROM buku ORDER BY id DESC");
        }
        return $stmt->fetchAll();
    }

    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function ubah(int $id, string $edisi, int $stok): bool
    {
        $sql = "UPDATE buku SET edisi = ?, stok = ? WHERE id = ?";
        return $this->db->prepare($sql)->execute([$edisi, $stok, $id]);
    }

    public function hapus(int $id): bool
    {
        return $this->db->prepare("DELETE FROM buku WHERE id = ?")->execute([$id]);
    }
}
