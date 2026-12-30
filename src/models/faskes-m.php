<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

class FaskesM{

    private mysqli $connection;
    public function __construct(){
        $database = new Database();
        $this->connection = $database->connect();
    }

    // fungsi menghitung total tabel
    public function countAll(string $keyword =''): int{
        $sql = "SELECT COUNT(*) AS total FROM faskes WHERE nama_faskes LIKE ?";
        $stmt = $this->connection->prepare($sql);

        // membuat variabel search
        $search = "%{$keyword}%";

        $stmt->bind_param("s", $search);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return (int) $row['total'];
    }

    // fungsi untuk menampilkan data dengan pagination
    public function getPagination(int $limit, int $offset, string $keyword=''): array{
        $sql = "SELECT id, kode, nama_faskes, is_active FROM faskes WHERE nama_faskes LIKE ? ORDER BY id DESC LIMIT ? OFFSET ? ";
        $stmt = $this->connection->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->bind_param("sii", $search, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_all(MYSQLI_ASSOC);
        return $row;

    }

    // Fungsi input data di tabel
    public function create(string $kode, string $nama): int{
        $sql = "INSERT INTO faskes (kode, nama_faskes) VALUES (?, ?)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ss", $kode, $nama);
        $stmt->execute();
        return $stmt->insert_id;
    }

    // Fungsi mengambil data berdasarkan id
    public function getById(int $id): array{
        $sql = "SELECT id, kode, nama_faskes, is_active FROM faskes WHERE id = ? LIMIT 1";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    // fungsi update data
    public function update(int $id, string $nama, int $is_active): bool{
        $sql = "UPDATE faskes SET nama_faskes = ?, is_active = ? WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("sii", $nama, $is_active, $id);
        return $stmt->execute();
    }

    
}