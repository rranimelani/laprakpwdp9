<?php
class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function usernameAda(string $username): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return (bool) $stmt->fetch();
    }

    public function daftar(string $nama, string $username, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql  = "INSERT INTO users (nama, username, password) VALUES (?, ?, ?)";
        return $this->db->prepare($sql)->execute([$nama, $username, $hash]);
    }

    // Mengembalikan data user jika benar, null jika salah
    public function login(string $username, string $password): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }
}
