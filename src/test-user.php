<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/models/user.php';

try{
    $database = new Database();
    $userModel = new User($database);

    $user = $userModel->findByUsername('user_tidak_ada');
    if($user === null){
        echo "Berhasil user model berjalan, username tidak ditemukan.";
    }else{
        echo "Berhasil, Data pengguna ditemukan";
    }
} catch(throwable $e){
    echo "Terjadi kesalahan ". $e->getMessage();
}