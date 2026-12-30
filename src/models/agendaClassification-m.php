<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class AgendaClassificationM{
    private mysqli $connection;

    public function __construct(){
        $database = new Database();
        $this->connection = $database->connect();
    }

    public function getAll(): array{
        $sql = "SELECT * FROM agenda_classifications ORDER BY id ASC";

        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($nama, $kode): int{
        $sql = "INSERT INTO agenda_classifications (classification_name, kode) VALUES (?, ?)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ss", $nama, $kode);
        $stmt->execute();
        return $stmt->insert_id;
    }

    public function getById(int $id): ?array{
        $sql = "SELECT id, classification_name, kode, is_active FROM agenda_classifications WHERE id = ? LIMIT 1";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function update(int $id, string $nama, string $kode, int $status ): bool{
        $sql = "UPDATE agenda_classifications SET classification_name = ?, kode = ?, is_active = ? WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ssii", $nama, $kode, $status, $id);
        return $stmt->execute();
    }

    public function countAll(string $keyword = ''): int{
        $sql = "SELECT COUNT(*) AS total FROM agenda_classifications WHERE classification_name LIKE ? OR kode LIKE ?";

        $stmt = $this->connection->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();
        $result =  $stmt->get_result();
        $row = $result->fetch_assoc();
        return (int) $row['total'];
    }

    public function getPagination(int $limit, int $offset, string $keyword = ''): array{
        $sql = "SELECT id, classification_name, kode, is_active FROM agenda_classifications WHERE classification_name LIKE ? OR kode LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?";

        $stmt = $this->connection->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->bind_param("ssii", $search, $search, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}