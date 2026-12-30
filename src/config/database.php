<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

class Database{
    private string $host = 'db';
    private string $username = 'root';
    private string $password = 'Seteran3517759';
    private string $database = 'simif_db';

    private ? mysqli $connection = null;

    public function connect(): mysqli{
        if($this->connection === null){
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            try{
                $this->connection = new mysqli(
                    $this->host, 
                    $this->username, 
                    $this->password, 
                    $this->database
                );
                $this->connection->set_charset('utf8mb4');
                $this->connection->query("SET time_zone = '+07:00'");
            } catch(mysqli_sql_exception $e){
                throw new RuntimeException(
                    'koneksi database gagal.', 0, $e
                );
            }
        }
        return $this->connection;
    }
}