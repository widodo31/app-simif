<?php
declare(strict_types=1);
session_start();
if(!isset($_SESSION['user'])){
    header('Location: index.php');
    exit;
}
require __DIR__ . '/controllers/permintaan-c.php';
$permintaanC = new PermintaanC();

// Konfigurasi default
$page = $_GET['page'] ?? 'permintaan';
$pageTitle = 'Permintaan Obat';
$pageHeading = $pageTitle;
$pageDescription = 'Daftar Permintaan obat oleh faskes';
$currentPage = 'permintaan';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    switch($page){
        case 'create':
            $permintaanC->create();
            break;
        case 'update-status':
            $permintaanC->updateStatus();
            break;
        case 'cancel':
            $permintaanC->cancel();
            break;
        case 'checker':
            $permintaanC->checker();
            break;
        case 'edit':
            $permintaanC->update();
            break;
        default:
            http_response_code(404);
            exit('halaman tidak ditemukan');
    }
}

switch($page){
    case 'permintaan':
        $permintaanC->index();
        break;
    case 'create':
        $permintaanC->createForm();
        break;
    case 'edit':
        $permintaanC->edit();
        break;
    case 'detail':
        $permintaanC->detail();
        exit;
    default:
        http_response_code(404);
        exit('Halaman tidak ditemukan');
}

require_once __DIR__ . '/views/layouts/main.php';