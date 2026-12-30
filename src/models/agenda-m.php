<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
class AgendaM{
    private mysqli $connection;

    public function __construct(){
        $database = new Database();
        $this->connection = $database->connect();
    }

    public function countAll(string $keyword = ''): int{
        // 1. Buat query sql dengan join
        $sql = "SELECT COUNT(*) AS total FROM agenda_letters al 
                JOIN agenda_classifications ac
                    ON al.classification_id = ac.id
                WHERE CAST(al.agenda_number AS CHAR) LIKE ?
                    OR ac.kode LIKE ?
                    OR ac.classification_name LIKE ?
                    OR al.description LIKE ?";

        // 2. Siapkan prepare statement
        $stmt = $this->connection->prepare($sql);

        // 3. Buat vaiable pencarian
        $search = "%{$keyword}%";

        // 4. bind parameter
        $stmt->bind_param("ssss", $search, $search, $search, $search);

        // 5. Jalankan query
        $stmt->execute();

        // 6. Ambil hasil count
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        // 7. Kembalikan total sebagai integer
        return (int) $row['total'];
    }

    public function getPagination(int $limit, int $offset, string $keyword = ''): array{
        // 1. Query join empat tabel
        $sql = "SELECT
                    al.id,
                    ads.agenda_date,
                    al.agenda_number,
                    ac.kode,
                    ac.classification_name,
                    al.description,
                    u.nama_lengkap
                FROM agenda_letters al
                JOIN agenda_daily_sequences ads
                    ON al.sequence_id=ads.id
                JOIN agenda_classifications ac
                    ON al.classification_id=ac.id
                JOIN users u
                    ON al.created_by=u.id
                WHERE CAST(al.agenda_number AS CHAR) LIKE ?
                    OR ac.kode LIKE ?
                    OR ac.classification_name LIKE ?
                    OR al.description LIKE ?
                ORDER BY ads.agenda_date DESC, al.agenda_number DESC
                LIMIT ? OFFSET ?";
                

        // 2. prepare statement
        $stmt = $this->connection->prepare($sql);

        // 3. buat variabel pencarian
        $search = "%{$keyword}%";

        // 4. buat bind param
        $stmt->bind_param("ssssii", $search, $search, $search, $search, $limit, $offset);

        // 5. execute
        $stmt->execute();

        // 6. ambil hasil query
        $result = $stmt->get_result();
        $row = $result->fetch_all(MYSQLI_ASSOC);

        // 7. Return data dalam bentuk array
        return $row;
    }

    public function getActiveClassifications(): array{
        $sql = "SELECT id, classification_name, kode FROM agenda_classifications WHERE is_active = 1 ORDER BY classification_name ASC";
        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    

    public function getAgendaById(int $id): ?array{
        // 1. QUery mengambil satu data agenda berdasarkan id
        $sql = "SELECT al.id, ads.agenda_date, al.agenda_number, al.classification_id, al.description
                FROM agenda_letters al
                JOIN agenda_daily_sequences ads
                    ON al.sequence_id = ads.id
                WHERE al.id = ?
                LIMIT 1";
        
        //2. Membuat prepare statment
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        //3. Mengambil satu baris data
        $agenda = $result->fetch_assoc();
        $stmt->close();

        return $agenda ? : null;

    }

    public function updateAgenda(int $id, int $classificationId, string $keterangan): bool{
        $transactionStarted = false;
        try{
            $this->connection->begin_transaction();
            $transactionStarted = true;

            // Memastika data agenda tersedia
            $sql = "SELECT id FROM agenda_letters WHERE id = ? FOR UPDATE";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $result = $stmt->get_result();
            $agenda = $result->fetch_assoc();
            $stmt->close();

            if($agenda === null){
                throw new RuntimeException(
                    'Data nomor agenda tidak ditemukan'
                );
            }

            // memastikan klassifikasi masih aktif
            $sql = "SELECT id FROM agenda_classifications WHERE id =? AND is_active = 1 FOR UPDATE";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("i", $classificationId);
            $stmt->execute();

            $result = $stmt->get_result();
            $classification = $result->fetch_assoc();
            $stmt->close();

            if($classification === null){
                throw new RuntimeException(
                    'Klasifikasi surat tidak ditemukan atau sudah tidak aktif'
                );
            }

            // Memperbarui klasifikasi dan keterangan
            $sql = "UPDATE agenda_letters SET classification_id = ?, description = ? WHERE id = ?";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("isi", $classificationId, $keterangan, $id);
            $stmt->execute();
            $stmt->close();

            // Commit transaction
            $this->connection->commit();
            $transactionStarted = false;

            return true;
        }catch(throwable $e){
            if($transactionStarted){
                $this->connection->rollback();
            }
            throw $e;
        }
    }

    public function createAgenda(
        string $agendaDate,
        int $classificationId,
        string $keterangan,
        int $createdBy
    ): array{
                
        $transactionStarted = false;
        try{
            $this->connection->begin_transaction();
            $transactionStarted = true;

            //1. Mengambil dan kunci sequence
            $sql = "SELECT id, agenda_date, start_number, used_count, reserved_count, end_number, status FROM agenda_daily_sequences WHERE agenda_date = ? FOR UPDATE";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("s", $agendaDate);
            $stmt->execute();

            $result = $stmt->get_result();
            
            $sequence = $result->fetch_assoc();
            $stmt->close();

            //2. Periksa sequence
            if($sequence === null){
                throw new RuntimeException(
                    'Tanggal tersebut tidak terdaftar atau hari libur.'
                );
            }

            //3. menentukan tanggal hari ini berdasarkan zona waktu jakarta
            $today = (new DateTimeImmutable(
                'now',
                new DateTimeZone('Asia/Jakarta')
            ))->format('Y-m-d');

            //4. Menentukan nomor agenda
            $agendaNumber = 0;
            if($sequence['status'] === 'active'){
                // Sequence aktif tidak boleh digunakan sebelum tanggal tiba
                if($agendaDate > $today){
                    throw new RuntimeException(
                        'Tanggal agenda belum memasuki tanggal operasional'
                    );
                }

                $agendaNumber = (int) $sequence['start_number'] + (int)$sequence['used_count'];
            }elseif($sequence['status'] === 'closed'){
                // Tanggal masa depan tidak boleh digunakan
                if($agendaDate > $today){
                    throw new RuntimeException(
                        'Tanggal agenda belum dapat digunakan untuk input susulan'
                    );
                }

                $agendaNumber = (int) $sequence['start_number'] + (int) $sequence['used_count'];

                // Periksa ketersediaan nomor cadangan
                if($sequence['end_number'] === null || $agendaNumber > (int) $sequence['end_number']){
                    throw new RuntimeException(
                        'Alokasi nomor cadangan untuk tanggal tersebut sudah habis.'
                    );
                }
            }else{
                throw new RuntimeException(
                    'Status sequence tidak valid'
                );
            }

            // Memeriksa klasifikasi surat
            $sql = "SELECT id, kode, classification_name FROM agenda_classifications WHERE id = ? AND is_active = 1 FOR UPDATE";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("i", $classificationId);
            $stmt->execute();

            $result = $stmt->get_result();
            $classification = $result->fetch_assoc();
            $stmt->close();

            if($classification === null){
                throw new RuntimeException(
                    'Klasifikasi surat tidak ditemukan atau sudah tidak aktif'
                );
            }

            // throw new RuntimeException(
            //     'Simulasi kegagalan transaksi'
            // );

            //Insert ke agenda letetrs
            $agendaYear = (int) substr($agendaDate,0,4);

            $sql = "INSERT INTO agenda_letters(
                    sequence_id, agenda_number, agenda_year, classification_id, description, created_by)
                    VALUES (?,?,?,?,?,?)";
                    $stmt = $this->connection->prepare($sql);
                    $sequenceId = (int) $sequence['id'];
                    $stmt->bind_param(
                            "iiiisi",
                            $sequenceId,
                            $agendaNumber,
                            $agendaYear,
                            $classificationId,
                            $keterangan, $createdBy 
                            );
                    $stmt->execute();

                    if($stmt->affected_rows !== 1){
                        throw new RuntimeException(
                            'Gagal menyimpan data nomor agenda'
                        );
                    }
                    $stmt->close();


            // 7. update used count
            $sql = "UPDATE agenda_daily_sequences SET used_count = used_count + 1 WHERE id = ? AND status IN('active', 'closed')";
            $stmt = $this->connection->prepare($sql);
            $sequenceId = (int) $sequence['id'];
            $stmt->bind_param("i", $sequenceId);
            $stmt->execute();

            if($stmt->affected_rows !== 1){
                throw new RuntimeException(
                    'gagal memperharui jumlah nomor agenda yang digunakan'
                );
            }
            $stmt->close();

            // COmmit transaksi
            $this->connection->commit();
            $transactionStarted = false;

            // Mengembalikan hasil          
            return [
                'agenda_number' => $agendaNumber,
                'kode' => $classification['kode'],
                'agenda_date' => $agendaDate
            ];
        }catch(Throwable $e){

            // Rollback jika transaksi sudah dimulai
            if($transactionStarted){
                $this->connection->rollback();
            }            
            throw $e;
        }
    }

    public function getActiveSequence(): ?array{
        // menngambil sequence yang masih aktif
        $sql = "SELECT id, agenda_date, start_number, used_count, reserved_count, end_number, status FROM agenda_daily_sequences WHERE status = 'active' ORDER BY agenda_date ASC LIMIT 1";

        // Menjalankan query
        $result = $this->connection->query($sql);

        // mengambil satu data
        $sequence = $result->fetch_assoc();

        // mengembalikan data
        return $sequence ?: null;
    }

    public function closeDate(int $reservedCount, string $activeDate): bool{
        $transactionStarted = false;

        try{
            $this->connection->begin_transaction();
            $transactionStarted = true;

            // mengambil dan mengunci sequence aktif
            $sql = "SELECT id, agenda_date, start_number, used_count, reserved_count, end_number, status FROM agenda_daily_sequences WHERE status = 'active' FOR UPDATE";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            $sequence = $result->fetch_assoc();
            $anotherActive = $result->fetch_assoc();
            $stmt->close();
            
            // memastikan sequence aktif tersedia
            if($sequence === null){
                throw new RuntimeException(
                    'Tidak ada tanggal yang sedang aktif'
                );
            }

            // memastikan hanya ada satu sequence aktif
            if($anotherActive !== null){
                throw new RuntimeException(
                    'Terdapat lebih dari satu tanggal agenda yang aktif'
                );
            }

            // memastikan jumlah nomor cadangan tidak aktif
            if($reservedCount < 0){
                throw new RuntimeException(
                    'Jumlah nomor cadangan tidak boleh kurang dari 0'
                );
                
            }

            // memastikan tanggal aktif berikutnya lebih besar atau sama dengan
            if($activeDate <= $sequence['agenda_date']){
                throw new RuntimeException(
                    'Tanggal aktif berikutnya harus setelah tanggal ditutup'
                );
            }

            // menghitung nomor terakhir tanggal yang ditutup
            $endNumber = (int) $sequence['start_number'] + (int) $sequence['used_count'] + $reservedCount - 1;

            // Menentukan nomor awal tanggal aktif berikutnya
            $oldYear = (int) substr($sequence['agenda_date'], 0, 4);
            $newYear = (int) substr($activeDate, 0, 4);

            $nextStartNumber = ($oldYear === $newYear) ? $endNumber + 1 : 1;

            // memastikan tanggal  aktif berikutnya belum terdaftar
            $sql = "SELECT id FROM agenda_daily_sequences WHERE agenda_date = ? LIMIT 1";

            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("s", $activeDate);
            $stmt->execute();

            $result = $stmt->get_result();
            $existingSequence = $result->fetch_assoc();
            $stmt->close();

            if($existingSequence !== null){
                throw new RuntimeException(
                    'tanggal aktif berikutnya sudah terdaftar'
                );
            }

            // Menutup sequence tanggal lama
            $sql = "UPDATE agenda_daily_sequences SET reserved_count = ?, end_number = ?, status = 'closed' WHERE id = ? AND status = 'active'";
            $stmt = $this->connection->prepare($sql);
            $sequenceId = (int) $sequence['id'];

            $stmt->bind_param("iii", $reservedCount, $endNumber, $sequenceId);
            $stmt->execute();

            if($stmt->affected_rows !== 1){
                throw new RuntimeException(
                    'gagal menutup tanggal agenda'
                );
            }
            $stmt->close();

            // Membuat sequence tanggal aktif berikutnya
            $sql = "INSERT INTO agenda_daily_sequences (agenda_date, start_number, used_count, reserved_count, end_number, status) VALUES (?, ?, 0, 0, null, 'active')";
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param("si", $activeDate, $nextStartNumber);
            $stmt->execute();

            if($stmt->affected_rows !== 1){
                throw new RuntimeException(
                    'Gagal membuat tanggal aktif berikutnya'
                );
            }

            $stmt->close();

            // Menyimpan seluruh perubahan transaksi
            $this->connection->commit();
            $transactionStarted = false;
            return true;
        } catch(Throwable $e){
            if($transactionStarted){
                $this->connection->rollback();
            }
            throw $e;
        }
    }

    public function getDailySequences(): array
    {
        $sql = "SELECT
                    id,
                    agenda_date,
                    start_number,
                    used_count,
                    reserved_count,
                    end_number,
                    status,
                    (used_count + reserved_count) AS total_allocation
                FROM agenda_daily_sequences
                ORDER BY agenda_date DESC, id DESC";

        $result = $this->connection->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}