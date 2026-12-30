<?php
declare(strict_types=1);
session_start();

//pastikan pengguna sudah login
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}

// Panggil Controller
require_once __DIR__ . '/controllers/agendaClassification-c.php';
require_once __DIR__ . '/controllers/agenda-c.php';
$controller = new AgendaClassificationC();
$agendaController = new AgendaC();


// Tentukan halaman yang diminta
$page = $_GET['page'] ?? 'classifications';

// Konfigurasi default
$pageTitle = 'Master Kode Surat';
$pageHeading = 'Master Kode Surat';
$pageDescription = 'Daftar klasifikasi dan kode surat Instalasi Farmasi';
$currentPage = 'agenda-classifications';

// Jika formulir dikirim, jalankan proses penyimpanan
IF($_SERVER['REQUEST_METHOD'] === 'POST'){
    switch($page){
        case 'create' :
            $controller->create();
            break;
        
        case 'update' :
           $controller->update();
            break;

        case 'agenda-create' :
            $agendaController->registerAgendaLetter();
            break;

        case 'agenda-edit' :
            $agendaController->updateAgendaLetter();
            break;

        case 'close-date' :
            $agendaController->closeDate();
            break;
        
        default :
            http_response_code(405);
            exit('Metode request tidak diizinkan');
    }
}


// Tentukan view berdasarkan halaman
switch($page){
    case 'index' :
        $agendaController->index();
        break;

    case 'agenda-create' :
        $agendaController->createForm();
        break;

    case 'agenda-edit' :
        $agendaController->editForm();
        break;

    case 'close-date' :
        $agendaController->closeDateForm();
        break;

    case 'classifications' :
        $controller->index();
        break;

    case 'edit' :
        $controller->edit();
        break;
    
    case 'create' :
        $contentView = __DIR__ . '/views/agenda/classificationFormInput-v.php';

        $pageTitle = 'Tambah Klasifikasi';
        $pageHeading = 'Tambah Klasifikasi';
        $pageDescription = 'Formulir penambahan klasifikasi surat';
        break;
    case 'daily-sequence':
        $agendaController->dailySequence();
        break;

    default :
        http_response_code(404);
        exit('Halaman tidak ditemukan');
}

// Tampilkan main layout
require_once __DIR__ . '/views/layouts/main.php';