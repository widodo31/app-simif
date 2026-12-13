<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

try{
    $database = new Database();
    $connection = $database->connect();

    // Akun khusus pengujian
    $username = 'administrator';
    $password = 'Seteran3517759';
    $namalengkap = 'Administrator Uji';
    $email = 'adminuji@gmail.com';

    //password diubah menjadi has sebelum disimpan
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, nama_lengkap, email) VALUES (?,?,?,?)";

    $stmt = $connecton->prepare($sql);
    $stmt->bind_param("ssss", $username, $passwordHash, $namalengkap, $role);
    $stmt->execute();

    echo "Akun Uji berhasil dibuat";
    
} catch(Throwable $e){
    echo "Terjadi Kesalahan: " . $e->getMessage();
}