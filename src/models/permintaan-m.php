<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

class PermintaanM{
    private mysqli $connection;
    public function __construct(){
        $database = new Database();
        $this->connection = $database->connect();
    }

    public function countAll(
        string $keyword = '',
        int $bulan = 0,
        int $tahun = 0
    ): int{
        $sql = "SELECT COUNT(*) AS total
                FROM permintaan_obat AS po
                JOIN faskes AS f
                    ON f.id = po.faskes_id
                JOIN users AS peminta
                    ON peminta.id = po.petugas_permintaan_id
                WHERE
                    (
                        CAST(po.id AS CHAR) LIKE ?
                        OR f.nama_faskes LIKE ?
                        OR peminta.nama_lengkap LIKE ?
                    )
                    AND (? = 0 OR MONTH(po.waktu_permintaan) = ?)
                    AND (? = 0 OR YEAR(po.waktu_permintaan) = ?)";
        $stmt = $this->connection->prepare($sql);
        $search = '%' . $keyword . '%';
        $stmt->bind_param(
            "sssiiii",
            $keyword,
            $search,
            $search,
            $bulan,
            $bulan,
            $tahun,
            $tahun
        );
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return (int) $data['total'];
    }

    // fungsi mengambil data faskes
    public function getByFaskes(): array{
        $sql = "SELECT id, nama_faskes FROM faskes";
        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // menyimpan permintaan obat di tabel
    public function create(
        int $faskesId,
        string $keterangan,
        string $jenis,
        int $petugasId
    ): int{
        // mengambil waktu dari server php
        $waktu = date('Y-m-d H:i:s');

        // Status awal permintaan
        $status = 'Permintaan';

        try{
            // memulai database transaction
            $this->connection->begin_transaction();
            // menyimpan data ke tabel permintaan obat
            $sql = "INSERT INTO permintaan_obat (
                        faskes_id,
                        keterangan_permintaan,
                        jenis_permintaan,
                        status,
                        petugas_permintaan_id,
                        waktu_permintaan
                    ) values (?, ?, ?, ?, ?, ?)";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param(
                "isssis",
                $faskesId, $keterangan, $jenis, $status, $petugasId, $waktu
            );
            $stmt->execute();

            // mengambil id permintaan yang baru dibuat
            $permintaanId = $stmt->insert_id;
            $stmt->close();

            // menyimpan riwayat status awal
            $sqlRiwayat = "INSERT INTO permintaan_obat_riwayat (
                            permintaan_id, status, petugas_id, waktu) VALUES(
                            ?, ?, ?, ?)";
            $stmtRiwayat = $this->connection->prepare($sqlRiwayat);
            $stmtRiwayat->bind_param(
                "isis",
                $permintaanId, $status, $petugasId, $waktu
            );
            $stmtRiwayat->execute();
            $stmtRiwayat->close();

            // menyelesaikan transaksi
            $this->connection->commit();
            return $permintaanId;
        }catch(Throwable $e){
            // jika terjasi kesalahan, batalkan seluruh proses
            $this->connection->rollback();
            throw $e;

            // // menampilkan detail error untuk debuging
            // echo "<pre>";
            // echo "Pesan Error : " . $e->getMessage().PHP_EOL;
            // echo "File : " . $e->getFile().PHP_EOL;
            // echo "Baris : " . $e->getLine().PHP_EOL;
            // echo "Kode Error : " . $e->getCode().PHP_EOL;
            // echo "</pre>";
        }
    }

    public function getAll(
        string $keyword = '',
        int $bulan = 0,
        int $tahun = 0,
        int $limit = 0,
        int $offset = 0
    ): array{
        $sql = "SELECT 
                    po.id,
                    po.waktu_permintaan,
                    po.keterangan_permintaan,
                    po.jenis_permintaan,
                    po.status,
                    f.nama_faskes,
                    peminta.nama_lengkap AS diminta_oleh,

                    CASE 
                        WHEN pc.id IS NOT NULL THEN 1
                        ELSE 0
                    END AS checker_selesai,
                    (
                        SELECT petugas.nama_lengkap
                        FROM permintaan_obat_riwayat AS riwayat 
                        JOIN users AS petugas
                            ON petugas.id = riwayat.petugas_id
                        WHERE riwayat.permintaan_id = po.id
                            AND riwayat.status IN (
                                'Mulai Penyiapan',
                                'Selesai penyiapan'
                            )
                        ORDER BY riwayat.waktu DESC, riwayat.id DESC
                        LIMIT 1
                    ) AS petugas_terakhir
                FROM permintaan_obat AS po
                JOIn faskes AS f
                    ON f.id = po.faskes_id
                JOIN users AS peminta
                    ON peminta.id = po.petugas_permintaan_id
                LEFT JOIN permintaan_obat_checker AS pc
                    ON pc.permintaan_id = po.id
                WHERE (
                    ? = ''
                    OR CAST(po.id AS CHAR) LIKE ?
                    OR f.nama_faskes LIKE ?
                    OR peminta.nama_lengkap LIKE ?
                    )
                    AND(? = 0 OR MONTH(po.waktu_permintaan) = ?)
                    AND(? = 0 OR YEAR(po.waktu_permintaan) = ?)                
                ORDER by po.waktu_permintaan DESC, po.id DESC LIMIT ? OFFSET ?";
        $stmt = $this->connection->prepare($sql);
        $search = '%' . $keyword . "%";
        $stmt->bind_param(
            "ssssiiiiii",
            $keyword,
            $search,
            $search,
            $search,
            $bulan,
            $bulan,
            $tahun,
            $tahun,
            $limit,
            $offset
        );
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }

    public function updateStatus(int $id, string $statusBaru, int $petugasId): void{
        try{
            $this->connection->begin_transaction();
            $sql = "SELECT id, status FROM permintaan_obat WHERE id = ? FOR UPDATE";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $permintaan = $result->fetch_assoc();
            $stmt->close();

            // Memeriksa data dan transisi status
            $transisiStatus = [
                'Permintaan' => 'Mulai Penyiapan',
                'Mulai Penyiapan' => 'Selesai Penyiapan',
                'Checker' => 'Serah Terima ke Faskes'
            ];

            if(!$permintaan){
                throw new DomainException('Data permintaan tidak ditemukan');
            }
            
            $statusSaatIni = $permintaan['status'];

            if(!isset($transisiStatus[$statusSaatIni]) ||
                $transisiStatus[$statusSaatIni] !== $statusBaru){
                    throw new DomainException(
                        'Perubahan status tidak sesuai urutan yang ditentukan'
                    );
            }

            // Update status
            $sql = "UPDATE permintaan_obat SET status = ? WHERE id = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("si", $statusBaru, $id);
            $stmt->execute();
            $stmt->close();

            // input riwayat status
            $waktu = date('Y-m-d H:i:s');
            $sql = "INSERT INTO permintaan_obat_riwayat (permintaan_id, status, petugas_id, waktu) VALUES (?, ?, ?, ?)";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("isis", $id, $statusBaru, $petugasId, $waktu);
            $stmt->execute();
            $stmt->close();

            $this->connection->commit();
        }catch(Throwable $e){
            $this->connection->rollback();
            throw $e;
        }
    }

    public function cancel(int $id, string $alasan, int $petugasId): void{
        try{
            //mulai transaksi
            $this->connection->begin_transaction();
            // ambil data ermintaan dan kunci baris
            $sql = "SELECT id, status FROM permintaan_obat WHERE id = ? FOR UPDATE";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $permintaan = $result->fetch_assoc();
            $stmt->close();

            // Pastikan data ditemukan
            if(!$permintaan){
                throw new DomainException(
                    'Data permintaan tidak ditemukan'
                );
            }

            // validasi status yang boleh dibatalkan
            $statusSaatIni = $permintaan['status'];
            $statusBolehDibatalkan = [
                'Permintaan',
                'Mulai Penyiapan',
                'Selesai Penyiapan',
                'Checker'
            ];

            if(!in_array($statusSaatIni, $statusBolehDibatalkan, true)){
                throw new DomainException(
                    'Permintaan tidak dapat dibatalkan pada status saat ini'
                );
            }
            // ubah status permintaan
            $statusBaru = 'Dibatalkan';
            $sql = "UPDATE permintaan_obat SET status = ? WHERE id = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("si", $statusBaru, $id);
            $stmt->execute();
            $stmt->close();

            // SImpan riwayat pembatalan
            $waktu = date('Y-m-d H:i:s');
            $sql = "INSERT INTO permintaan_obat_riwayat (permintaan_id, status, petugas_id, waktu, alasan_pembatalan) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("isiss", $id, $statusBaru, $petugasId, $waktu, $alasan);
            $stmt->execute();
            $stmt->close();

            // simpan transaksi
            $this->connection->commit();

        }catch(Throwable $e){
            $this->connection->rollback();
            throw $e;
        }
    }
    

        public function checker(int $id, int $checkerGudangId, int $checkerPermintaanId, int $petugasId): void{
            try{
                $this->connection->begin_transaction();
                $sql = "SELECT id, status FROM permintaan_obat WHERE id = ? FOR UPDATE";
                $stmt = $this->connection->prepare($sql);
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $permintaan = $result->fetch_assoc();
                $stmt->close();

                if(!$permintaan){
                    throw new DomainException('Data permintaan tidak ditemukan');
                }

                if($permintaan['status'] !== 'Selesai Penyiapan'){
                    throw new DomainException(
                        'Permintaan harus berstatus selesai penyiapan untuk proses checker'
                    );
                }

                if($checkerGudangId <= 0 || $checkerPermintaanId <= 0){
                    throw new DomainException('Kedua petugas checker wajib dipilih');

                }
                if($checkerGudangId === $checkerPermintaanId){
                    throw new DomainException('Checker gudang dan checker permintaan harus orang berbeda');
                }

                if($petugasId <= 0){
                    throw new DomainException('Petugas yang melakukan checker tidak valid');
                }

                $sql = "INSERT INTO permintaan_obat_checker (permintaan_id, checker_gudang_id, checker_permintaan_id, waktu_checker) VALUES (?, ?, ?, ?)";
                $stmt = $this->connection->prepare($sql);
                $waktuSekarang = date('Y-m-d H:i:s');
                $stmt->bind_param(
                    "iiis",
                    $id,
                    $checkerGudangId,
                    $checkerPermintaanId,
                    $waktuSekarang
                );
                $stmt->execute();
                $stmt->close();

                $sql = "UPDATE permintaan_obat SET status = ? WHERE id = ?";
                $statusBaru = 'Checker';
                $stmt = $this->connection->prepare($sql);
                $stmt->bind_param("si", $statusBaru, $id);
                $stmt->execute();
                $stmt->close();

                $sql = "INSERT INTO permintaan_obat_riwayat (permintaan_id, status, petugas_id, waktu) VALUES (?, ?, ?, ?)";
                $statusBaru = 'Checker';
                $stmt = $this->connection->prepare($sql);
                $stmt->bind_param("isis", $id, $statusBaru, $petugasId, $waktuSekarang);
                $stmt->execute();
                $stmt->close();

                $this->connection->commit();

            }catch(Throwable $e){
                $this->connection->rollback();
                throw $e;
            }

        }
    
    
    public function getDetail(int $id): ?array
    {
        $sql = "SELECT
                    po.id,
                    po.waktu_permintaan,
                    po.keterangan_permintaan,
                    po.jenis_permintaan,
                    po.status,
                    f.nama_faskes,
                    peminta.nama_lengkap AS diminta_oleh
                FROM permintaan_obat AS po
                JOIN faskes AS f
                    ON f.id = po.faskes_id
                JOIN users AS peminta
                    ON peminta.id = po.petugas_permintaan_id
                WHERE po.id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }


    public function getRiwayatDetail(int $id): array
    {
        $sql = "SELECT
                    r.id,
                    r.status,
                    r.waktu,
                    r.alasan_pembatalan,
                    u.nama_lengkap AS nama_petugas
                FROM permintaan_obat_riwayat AS r
                JOIN users AS u
                    ON u.id = r.petugas_id
                WHERE r.permintaan_id = ?
                ORDER BY r.waktu ASC, r.id ASC";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $data;
    }


    public function getCheckerDetail(int $id): ?array
    {
        $sql = "SELECT
                    pc.waktu_checker,
                    gudang.nama_lengkap AS checker_gudang,
                    permintaan.nama_lengkap AS checker_permintaan
                FROM permintaan_obat_checker AS pc
                JOIN users AS gudang
                    ON gudang.id = pc.checker_gudang_id
                JOIN users AS permintaan
                    ON permintaan.id = pc.checker_permintaan_id
                WHERE pc.permintaan_id = ?
                ORDER BY pc.id DESC
                LIMIT 1";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }


public function getById(int $id): ?array
    {
        $sql = "SELECT
                    po.id,
                    po.faskes_id,
                    f.nama_faskes,
                    po.keterangan_permintaan,
                    po.jenis_permintaan,
                    po.status
                FROM permintaan_obat AS po
                JOIN faskes as f ON f.id=po.faskes_id
                WHERE po.id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }

    public function update(
        int $id,
        string $keterangan,
        string $jenis
    ): void {
        try {
            $this->connection->begin_transaction();

            // Ambil dan kunci data permintaan
            $sql = "SELECT id, status
                    FROM permintaan_obat
                    WHERE id = ?
                    FOR UPDATE";

            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $result = $stmt->get_result();
            $permintaan = $result->fetch_assoc();
            $stmt->close();

            if (!$permintaan) {
                throw new DomainException('Data permintaan tidak ditemukan');
            }

            // Validasi status yang boleh diedit
            $statusBolehEdit = [
                'Permintaan',
                'Mulai Penyiapan',
                'Selesai Penyiapan'
            ];

            if (!in_array($permintaan['status'], $statusBolehEdit, true)) {
                throw new DomainException(
                    'Permintaan tidak dapat diedit pada status saat ini'
                );
            }

            // Update data permintaan
            $sql = "UPDATE permintaan_obat
                    SET keterangan_permintaan = ?,
                        jenis_permintaan = ?
                    WHERE id = ?";

            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param(
                "ssi",
                $keterangan,
                $jenis,
                $id
            );

            $stmt->execute();
            $stmt->close();

            $this->connection->commit();

        } catch (Throwable $e) {
            $this->connection->rollback();
            throw $e;
        }
    }





}
