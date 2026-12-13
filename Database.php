<?php
class Database
{
    private string $host = 'localhost';
    private string $user = 'root';     
    private string $pass = '';          
    private string $name = 'perpustakaan';

    public function connect(): PDO
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->name};charset=utf8mb4",
                $this->user,
                $this->pass
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
        } catch (PDOException $e) {
            die('Koneksi gagal: ' . htmlspecialchars($e->getMessage()));
        }
    }
}
