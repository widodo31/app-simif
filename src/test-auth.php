<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/user.php';
require_once __DIR__ . '/controllers/authController.php';

try{
    $database = new Database();
    $userModel = new User($database);
    $authController = new AuthController($userModel);

    $login = $authController->login(
        'username_tidak_ada',
        'password_salah'
    );

    if($login === false){
        echo " Berhasil!! AuthController berjalan dan menolak login yag tidak valid";

    }
}catch(throwable $e){
    echo "Terjadi kesalahan: " . $e->getMessage();
}