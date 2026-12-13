<?php
require_once __DIR__ . '/config/database.php';

try{
    $database = new Database();
    $connection = $database->connect();
    echo "Koneksi database berhasil";
}catch(RuntimeException $e){
    echo $e->getMessage();
}