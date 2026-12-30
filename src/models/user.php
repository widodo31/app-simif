<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

class User{
    private mysqli $connection;

    public function __construct(){
        $database = new Database();
        $this->connection = $database->connect();
    }

    public function findByUsername (string $username): ?array{
        $sql = "SELECT id, username, password, nama_lengkap, email, role, is_active FROM users WHERE username = ? LIMIT 1";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();
        return $user ?: null;
    }

    public function getAllActive(): array{
        $sql = "SELECT id, nama_lengkap
                FROM users
                WHERE is_active = 1
                ORDER BY nama_lengkap ASC";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute();

        $result = $stmt->get_result();
        $users = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $users;
    }
}