<?php
declare(strict_types=1);
session_start();

//pastikan pengguna sudah login
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

// Menampilkan halaman dashboard
require_once __DIR__ . '/views/dashboard/index.php';