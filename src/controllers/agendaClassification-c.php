<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/agendaClassification-m.php';
require_once __DIR__ . '/../app/core/pagination.php';

class AgendaClassificationC{
    private AgendaClassificationM $model;

    public function __construct(){
        $this->model = new AgendaClassificationM();
    }

    public function index(): void{

        // Parameter pencarian
        $keyword = trim($_GET['keyword'] ?? '');

        // konfigurasi Jumlah data per halaman
        $limit = 50;
        
        $currentPageNumber = filter_var(
            $_GET['halaman'] ?? 1,
            FILTER_VALIDATE_INT
        );

        if($currentPageNumber === false || $currentPageNumber < 1){
            $currentPageNumber = 1;
        }

        // Menghitung seluruh data dari database
        $totalData = $this->model->countAll($keyword);
        
        // buat objek pagination
        $pagination = new Pagination(
            totalData: $totalData, 
            limit: $limit,
            currentPage: $currentPageNumber,
            mode: 'smart',
            range: 2
            );

        // ambil data sesuai halaman aktif
        $classifications = $this->model->getPagination(
            $pagination->getlimit(),
            $pagination->getOffset(),
            $keyword
        );

        // Konfigurasi URL pagination
        $baseUrl = 'agenda.php?page=classifications';
        if($keyword !== ''){
            $baseUrl .= '&keyword=' . urlencode($keyword);
        }
        $pageParam = 'halaman';


        //Mengambil data didatabase dari model

        // Konfigurasi Halaman
        $pageTitle = 'Master Kode Surat';
        $pageHeading = 'Master Kode Surat';
       $pageDescription = 'Daftar klasifikasi dan kode surat Instalasi Farmasi';
        $currentPage = 'agenda-classification';


        // Menentukan View
        $contentView = __DIR__ . '/../views/agenda/classificationList-v.php';

        // Menampilkan halaman dari main layout
        require __DIR__ . '/../views/layouts/main.php';
    }

    public function create(): void{
        // pastikan request mengunakan post
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header('Location: agenda.php?page=create');
            exit;
        }

        // Ambil dan bersihkan input
        $nama = trim($_POST['nama'] ?? '');
        $kode = trim($_POST['kode'] ?? '');

        //Validasi input
        if($nama === '' || $kode === ''){
            $_SESSION['error'] = 'Nama klasifikasi dan kode wajib diisi';
            header('Location: agenda.php?page=create');
            exit;
        }

        // Validasi panjang input
        if(mb_strlen($nama) > 150 || mb_strlen($kode) >50){
            $_SESSION['error'] = 'Panjang input melebihi batas yang diizinkan';
            header('Location: agenda.php?page=create');
            exit;
        }

        try{
            // SImpan data melalui model
            $this->model->create($nama, $kode);
            $_SESSION['success'] = 'Klasifikasi surat berhasil ditambahkan';
            header('Location: agenda.php?page=classifications');
            exit;
        }catch(mysqli_sql_exception $e){
            // Kode surat sudah digunakan
            if((int) $e->getCode() === 1062){
                $_SESSION['error'] = 'Kode surat sudah terdaftar';
            }else{
                error_log($e->getMessage());
                $_SESSION['error'] = 'Terjadi kesalahan saat menyimpan data';
            }
            header('Location: agenda.php?page=create');
            exit;
        }
    }

    public function edit(): void{
        
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        
        if($id === false || $id === null || $id < 1){
            http_response_code(400);
            exit('ID klasifikasi tidak valid indsv');
        }

        // Ambil data dari model
        $classification = $this->model->getById($id);

        // Periksa apakah data ditemukan
        if($classification === null){
            http_response_code(404);
            exit('Data klasifikasi tidak ditemukan');
        }

        // Konfigurasi halaman
        $pageTitle = 'Update Klasifikasi';
        $pageHeading = 'Update Klasifikasi Surat';
        $pageDescription = 'Formulir perubahan klasifikasi dan kode surat';
        $currentPage = 'agenda-classifications';

        // Tentukan view
        $contentView = __DIR__ . '/../views/agenda/classificationFormUpdate-v.php';

        // Tampilkan halaman
        require __DIR__ . '/../views/layouts/main.php';
    }

    public function update(): void{
        // Pastikan request menggunakan method POST
        
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header('Location: agenda.php?page=classifications');
            exit;
        }

        // AMbil dan validasi ID
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
       // $id = $_POST['id'];
        if(!$id || $id < 1){
            $_SESSION['error'] = 'ID Klasifikasi tidak valid';
            header('Location: agenda.php?page=classifications');
            exit;
        }
        

        // AMbil dan bersihan input
        $nama = trim($_POST['nama'] ?? '');
        $kode = trim($_POST['kode'] ?? '');
        $status = $_POST['is_active'] ?? '';

        // Validasi input wajib
        if($nama === '' || $kode === ''){
            $_SESSION['error'] = 'Nama Kalsifikasi dan kode klasifikasi wajib diisi';
            header("Location: agenda.php?page=edit&id=$id");
           echo 'nama atau kode kosong';
            exit;
        }
        

        // Validasi Panjang input
        if(mb_strlen($nama) > 150 || mb_strlen($kode) > 50){
            $_SESSION['error'] = 'Panjang input melebihi batas yang diizinkan';
            header("Location: agenda.php?page=edit&id=$id");
            exit;
        }

        // validasi status
        if(!in_array($status, ['0','1'], true)){
            $_SESSION['error'] = 'Status klasifikasi tidak valid';
            header("Location: agenda.php?page=edit&id=$id");
            exit;
        }

        // Pastikan data masih tersedia
        if($this->model->getById($id) === null){
            $_SESSION['erro'] = 'Data klasifikasi tidak ditemukan';
            header('Location: agenda.php?page=classifications');
        }

        try{
            // Proses update melalui model
            $this->model->update($id, $nama, $kode, (int)$status);
            $_SESSION['success'] = 'Klasifikasi surat berhasil diperbarui';
            header('Location: agenda.php?page=classifications');
            exit;
        }catch(mysqli_sql_exception $e){
            // Penanganan kode surat duplikat
            if((int) $e->getCode() === 1062){
                $_SESSION['error'] = 'kode surat sudah digunakan';
            }else{
                erro_log($e->getMessage());
                $_SESSION['error'] = 'terjadi kesalahan saat memperbarui data';
            }

            header("Location: agenda.php?page=edit&id=$id");
            exit;
        }

    }
}