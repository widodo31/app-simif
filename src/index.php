<?php
declare(strict_types=1);

//memulai session
session_start();
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit;
}

// Memnaggil file yang dibutuhkan
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/user.php';
require_once __DIR__ . '/controllers/authController.php';

// Membuat objek aplikasi
$database = new Database();
$userModel = new User($database);
$authController = new AuthCOntroller($userModel);

// menangani proses login jika ada request post
$authController->handleLogin();

// menampilkan halaman login
require_once __DIR__ . '/views/auth/login.php';