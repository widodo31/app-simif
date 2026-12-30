<?php
declare(strict_types=1);
session_start();

// pastikan pengguna sudah login
if(!isset($_SESSION['user'])){
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/controllers/faskes-c.php';

$faskesC = new FaskesC();



// konfigurasi halaman
$page = $_GET['page'] ?? 'faskes';

$pageTitle = 'Master Faskes';
$pageHeading = 'Master Faskes';
$pageDescription = 'Pengelolaan data fasilitas kesehatan';
$currentPage = 'master-faskes';

// ROuting jika requestnya post
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    switch($page){
        case 'create':
            $faskesC->createForm();
            break;
        case 'update':
            $faskesC->update();
            break;
        default:
            http_response_code(405);
            exit('metode request tidak diizinnkan');
    }
}

// Routing sementara
switch ($page) {
    case 'faskes' :
        $faskesC->index();
        break;
    case 'create':
        $contentView = __DIR__ . '/views/faskes/faskesFormInput-v.php';
        $pageTitle = 'Tambah Fasilitas Kesehatan';
        $pageHeading = $pageTitle;
        $pageDescription = 'Formulir penambahan fasilitas kesehatan';
        break;
    case 'edit':
        $faskesC->edit();
        break;

    
    default :
        http_response_code(404);
        exit('Halaman tidak ditemukan');
}

// Menampilkan main layout
require_once __DIR__ . '/views/layouts/main.php';