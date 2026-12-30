<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/core/pagination.php';
require_once __DIR__ . '/../models/faskes-m.php';

class FaskesC{

    private FaskesM $model;

    public function __construct(){

    $this->model = new FaskesM();
    }

    public function index(): void{
        // 1. Mengambil kata kunci $keyword
        $keyword = trim($_GET['keyword'] ?? '');

        // 2. konfigurasi pagination
        $limit = 10;
        $currentPageNumber = filter_var(
            $_GET['halaman'] ?? 1,
            FILTER_VALIDATE_INT
        );

        if($currentPageNumber === false || $currentPageNumber < 1 ){
            $currentPageNumber = 1;
        }

        // menghitung seluruh data faskes
        $totalData = $this->model->countAll($keyword);

        // membuat objek pagination
        $pagination = new Pagination(
            totalData: $totalData,
            limit: $limit,
            currentPage: $currentPageNumber,
            mode: 'smart',
            range: 1
        );

        // mengambil data sesuai halaman
        $faskesAll = $this->model->getPagination(
            $pagination->getLimit(),
            $pagination->getOffset(),
            $keyword
        );

        // menentukan url pagination
        $baseUrl = 'faskes.php?page=faskes';
        if($keyword !== ''){
            $baseUrl .= '&keyword=' . urlencode($keyword);
        }

        $pageParam = 'halaman';

        // Konfigurasi halaman
        $pageTitle = 'Daftar Fasilitas Kesehatan';
        $pageHeading = $pageTitle;
        $pageDescription = 'Daftar Fasilitas Kesehatan yang terdaftar di aplikasi SIMIF';
        $currentPage = 'faskes';

        // Menentukan view
        $contentView = __DIR__ . '/../views/faskes/faskesList-v.php';

        // menampilkan halaman
        require __DIR__ . '/../views/layouts/main.php';
    }
    
    // funsi untuk menampilkan form tambah
    public function createForm(): void{
        // Pastikan request menggunakan method post
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header('Location: faskes.php?page=create');
            exit;
        }

        // mengambil data input
        $kode = trim($_POST['kode'] ?? '');
        $nama = trim($_POST['nama'] ?? '');

        // Validasi input kosong
        if($nama === '' || $kode === ''){
            $_SESSION['error'] = 'Kode dan Nama Faskes tidak boleh kosong';
            header('Location: faskes.php');
            exit;
        }

        // Validasi panjang inputan
        if(mb_strlen($kode) > 5 || mb_strlen($nama) > 100){
            $_SESSION['error'] = 'Panjang input melebihi batas yang ditetapkan';
            header('Location: faskes.php');
            exit;
        }

        // Membuat insert dengan model
        try{
            $this->model->create($kode, $nama);
            $_SESSION['success'] = 'Data Faskes berhasil diinput';
            header('Location: faskes.php?page=faskes');
            exit;
        }catch(mysqli_sql_exception $e){
            // kode surat sudah digunakan
            if((int) $e->getCode() === 1062){
                $_SESSION['error'] = 'Kode Faskes sudah digunakan';
            }else{
                error_log($e->getMessage());
                $_SESSION['error'] = 'Terjadi kesalahan saat menyimpan data';
            }
            header('Location: faskes.php');
            exit;
        }       
    }

    public function edit(): void{
        // Mengambil id 
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if($id === false || $id === null || $id < 1){
            http_response_code(400);
            exit('ID Klasifikasi tidak valid');
        }

        // mengambil data dari model
        $faskes = $this->model->getById($id);

        // memeriksa apakah data null
        if($faskes === null){
            http_response_code(404);
            exit('Data klasifikasi tidak ditemukan');
        }


        // Konfigurasi halaman
        $pageTitle = 'Update Fasilitas Kesehatan';
        $pageHeading = $pageTitle;
        $pageDescription = 'Formulir perubahan fasilitas kesehatan';
        $currentPage = 'faskes';
        // menentukan view
        $contentView = __DIR__ . '/../views/faskes/faskesFormUpdate-v.php';
        // menentukan halaman
        require_once __DIR__ . '/../views/layouts/main.php';
    }

    public function update(): void{
        //Cek request post
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header('Location: faskes.php?page=faskes');
            exit;
        }

        // validasi id
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if(!$id || $id < 1){
            $_SESSION['error'] = 'ID Klasifikasi tidak valid';
            header('Location: faskes.php?page=faskes');
            exit;
        }

        // mengambil inputan dan membersihkan data
        $nama = trim($_POST['nama'] ?? '');
        $status = $_POST['is_active'] ?? '';

        // validasi inputan
        if($nama === ''){
            $_SESSION['error'] = 'Nama faskes tidak boleh kosong';
            header("Location: faskes.php?page=edit&id=$id");
            exit;
        }

        // validasi panjang inputan
        if(mb_strlen($nama) > 50){
            $_SESSION['error'] = 'panjang inputan melebihi batas yang ditentukan';
            header("Location: faskes.php?page=edit&id=$id");
            exit;
        }

        //validasi status
        if(!in_array($status, ['0','1'], true)){
            $_SESSION['error'] = 'Status klasifikasi tidak valid';
            header("Location: faskes.php?page=edit=$id");
            exit;
        }

        try{
            // Update dari dari model
            $this->model->update($id, $nama, (int)$status);
            $_SESSION['success'] = 'Data Faskes berhasil diupdate';
            header('Location: faskes.php?page=faskes');
            exit;
        }catch(mysqli_sql_exception $e){
            error_log($e->getMessage());
            $_SESSION['error'] = 'Terjadi kesalahan saat memperbarui data';
            header("Location: faskes.php?page=edit&id=$id");
            exit;
        }
    }
}

