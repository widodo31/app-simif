<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/permintaan-m.php';
require_once __DIR__ . '/../app/core/pagination.php';
require_once __DIR__ . '/../models/user.php';
class PermintaanC{
    private PermintaanM $model;
    private User $userModel;
    public function __construct(){
        $this->model = new PermintaanM();
        $this->userModel = new User();
    }
    public function index(){
        $keyword = trim($_GET['keyword'] ?? '');
        $bulan = filter_input(INPUT_GET, 'bulan', FILTER_VALIDATE_INT);
        $tahun = filter_input(INPUT_GET, 'tahun', FILTER_VALIDATE_INT);

        // Normaisasi nilai filter
        $bulan = $bulan !== false && $bulan !== null && $bulan >= 1 && $bulan <= 12 ? $bulan : 0;
        $tahun = $tahun !== false && $tahun !== null && $tahun >= 2000 && $tahun <= 2100 ? $tahun : 0;

        $limit = 25;
        $currentPageNumber = filter_var(
            $_GET['halaman'] ?? 1,
            FILTER_VALIDATE_INT
        );
        if($currentPageNumber === false || $currentPageNumber <1){
            $currentPageNumber = 1;
        }

        // menghitung seluruh data dari tabel
        $totalData = $this->model->countAll($keyword, $bulan, $tahun);

        // buat object pagination
        $pagination = new Pagination(
            totalData: $totalData,
            limit: $limit,
            currentPage: $currentPageNumber,
            mode: 'smart',
            range: 2
        );

        $permintaanAll = $this->model->getAll(
            $keyword,
            $bulan,
            $tahun,
            $pagination->getLimit(),
            $pagination->getOffset()
        );

        $usersChecker = $this->userModel->getAllActive();

        $baseUrl = 'permintaan.php?page=permintaan';
        if($keyword !== ''){
            $baseUrl .= '&keyword=' . urlencode($keyword);
        }
        $pageParam = 'halaman';

        $pageTitle = 'Permintaan Obat';
        $pageHeading = $pageTitle;
        $pageDescription = 'Daftar Permintaan obat oleh faskes';
        $currentPage = 'permintaan';
        $contentView = __DIR__ . '/../views/permintaan/permintaanList-v.php';
        require __DIR__ . '/../views/layouts/main.php';
    }

    public function create(){
        // memastikan request menggunakan method post
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            header('Location: permintaan.php?page=create');
            exit;
        }

        // memngambil data dari form
        $faskesId = filter_input(INPUT_POST, 'faskes', FILTER_VALIDATE_INT);
        $keterangan = trim($_POST['keterangan'] ?? '');
        $jenis = trim($_POST['jenis'] ?? '');
        $petugasId = (int) ($_SESSION['user']['id'] ?? 0);

        // validasi
        if(!$faskesId || $keterangan === '' || $jenis === ''){
            $_SESSION['error'] = 'Semua inputan wajib diisi';
            header('Location: permintaan.php?page=create');
            exit;
        }

        if($petugasId <= 0){
            $_SESSION['error'] = 'Sesi login sudah berakhir, silakan login kembali';
            header('Location: index.php');
            exit;
        }

        // menyimpan data melalui model
        try{
            $permintaanId = $this->model->create($faskesId, $keterangan, $jenis, $petugasId);
            $_SESSION['success'] = 'Permintaan obat berhasil disimpan. ID Permintaan: #' .$permintaanId;
            header('Location: permintaan.php?page=permintaan');
            exit;
        }catch(Throwable $e){
            error_log($e->getMessage());
            $_SESSION['error'] = 'Terjadi kesalahan saat menyimpan permintaan obat';
            header('Location: permintaan.php?page=create');
            exit;
        }
    }

    public function createForm(): void{
        // Mengambil data dari tabel faskes
        $faskesAll = $this->model->getByFaskes();

        // Konfigurasi halaman
        $pageTitle = 'Tambah permintaan';
        $pageHeading = $pageTitle;
        $pageDescription = 'Tambah permintaan obat oleh faskes';
        $currentPage = 'permintaan';
        $contentView = __DIR__ . '/../views/permintaan/permintaanFormInput-v.php';
        require __DIR__ . '/../views/layouts/main.php';
    }

    public function updateStatus(): void{
        header('Content-Type: application/json; charset=utf-8');
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Metode request tidak diizinkan'
            ]);
            exit;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = trim($_POST['status'] ?? '');
        $petugasId = (int)($_SESSION['user']['id'] ?? 0);

        if($id === false || $id === null || $id <=0){
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'ID permintaan tidak valid'
            ]);
            exit;
        }
        $statusValid = [
            'Mulai Penyiapan',
            'Selesai Penyiapan',
            'Serah Terima ke Faskes'
        ];
        if(!in_array($status,$statusValid, true)){
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Status tujuan tidak valid'
            ]);
            exit;
        }
        if($petugasId <= 0){
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Sesi pengguna tidak valid'
            ]);
            exit;
        }

        try{
            $this->model->updateStatus($id, $status, $petugasId);
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Status permintaan berhasil diperbarui',
                'petugasNama' => $_SESSION['user']['nama_lengkap'] ?? ''
            ]);
            exit;
        }catch(DomainException $e){
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
            exit;
        }catch(Throwable $e){
            error_log($e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status'
            ]);
            exit;
        }
    }

    public function cancel(): void{
        header('Content-Type: application/json; charset=utf-8');
        //1. validasi method request
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Metode request tidak diizinkan'
            ]);
            exit;
        }

        // mengambil datat dari request
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $alasan = trim($_POST['alasan'] ?? '');
        $petugasId = (int)($_SESSION['user']['id'] ?? 0);

        // validasi ID
        if($id === false || $id === null || $id <= 0){
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'ID pemrintaan tidak valid'
            ]);
            exit;
        }

        // validasi alasan
        if($alasan === ''){
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Alasan pembatalan wajib diisi'
            ]);
            exit;
        }

        // validasi petugas
        if($petugasId <= 0){
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Sesi pengguna tidak valid'
            ]);
            exit;
        }

        // proses pembatalan melalui model
        try{
            $this->model->cancel($id, $alasan, $petugasId);
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Permintaan berhasil dibatalkan'
            ]);
            exit;
        }catch(DomainException $e){
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
            exit;
        }catch(Throwable $e){
            error_log($e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membatalkan permintaan'
            ]);
            exit;
        }
    }

    public function checker(): void{
        header('Content-Type: application/json; charset=utf-8');

        // 1. Validasi metode request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Metode request tidak diizinkan'
            ]);
            exit;
        }

        // 2. Mengambil data dari request
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $checkerGudangId = filter_input(INPUT_POST, 'checker_gudang_id', FILTER_VALIDATE_INT);
        $checkerPermintaanId = filter_input(INPUT_POST, 'checker_permintaan_id', FILTER_VALIDATE_INT);
        $petugasId = (int) ($_SESSION['user']['id'] ?? 0);

        // 3. Validasi ID permintaan
        if ($id === false || $id === null || $id <= 0) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'ID permintaan tidak valid'
            ]);
            exit;
        }

        // 4. Validasi Checker Gudang
        if ($checkerGudangId === false || $checkerGudangId === null || $checkerGudangId <= 0) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Checker Gudang wajib dipilih'
            ]);
            exit;
        }

        // 5. Validasi Checker Tim Permintaan
        if ($checkerPermintaanId === false || $checkerPermintaanId === null || $checkerPermintaanId <= 0) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Checker Tim Permintaan wajib dipilih'
            ]);
            exit;
        }

        // 6. Validasi kedua Checker tidak boleh sama
        if ($checkerGudangId === $checkerPermintaanId) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Checker Gudang dan Checker Tim Permintaan harus orang yang berbeda'
            ]);
            exit;
        }

        // 7. Validasi pengguna login
        if ($petugasId <= 0) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Sesi pengguna tidak valid'
            ]);
            exit;
        }

        // 8. Proses Checker melalui Model
        try {
            $this->model->checker(
                $id,
                $checkerGudangId,
                $checkerPermintaanId,
                $petugasId
            );

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Proses Checker berhasil disimpan'
            ]);
            exit;

        } catch (DomainException $e) {
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data Checker'
            ]);
            exit;
        }
    }


    public function detail(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID permintaan tidak valid'
            ]);
            return;
        }

        try {
            $detail = $this->model->getDetail($id);

            if (!$detail) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Data permintaan tidak ditemukan'
                ]);
                return;
            }

            $riwayat = $this->model->getRiwayatDetail($id);
            $checker = $this->model->getCheckerDetail($id);

            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => true,
                'detail' => $detail,
                'riwayat' => $riwayat,
                'checker' => $checker
            ]);

        } catch (Throwable $e) {
            error_log($e->getMessage());

            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil detail permintaan'
            ]);
        }
    }


    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            $_SESSION['error'] = 'ID permintaan tidak valid';
            header('Location: permintaan.php');
            exit;
        }

        $permintaan = $this->model->getById($id);

        if (!$permintaan) {
            $_SESSION['error'] = 'Data permintaan tidak ditemukan';
            header('Location: permintaan.php');
            exit;
        }

        // Validasi status yang boleh diedit
        $statusBolehEdit = [
            'Permintaan',
            'Mulai Penyiapan',
            'Selesai Penyiapan'
        ];

        if (!in_array($permintaan['status'], $statusBolehEdit, true)) {
            $_SESSION['error'] = 'Permintaan tidak dapat diedit pada status saat ini';
            header('Location: permintaan.php');
            exit;
        }

        $faskesAll = $this->model->getByFaskes();
        // Konfigurasi halaman
            $pageTitle = 'Edit permintaan';
            $pageHeading = $pageTitle;
            $pageDescription = 'Edit permintaan obat oleh faskes';
            $currentPage = 'permintaan';
            $contentView = __DIR__ . '/../views/permintaan/permintaanFormEdit-v.php';
            require __DIR__ . '/../views/layouts/main.php';
    }
    
        public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: permintaan.php');
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $keterangan = trim($_POST['keterangan'] ?? '');
        $jenis = trim($_POST['jenis'] ?? '');

        // Validasi ID permintaan
        if (!$id || $id <= 0) {
            $_SESSION['error'] = 'ID permintaan tidak valid.';
            header('Location: permintaan.php');
            exit;
        }

        // Validasi input wajib
        if ($keterangan === '' || $jenis === '') {
            $_SESSION['error'] = 'Semua kolom wajib diisi.';
            header("Location: permintaan.php?page=edit&id={$id}");
            exit;
        }

        // Validasi jenis permintaan
        if (!in_array($jenis, ['Program', 'Non Program'], true)) {
            $_SESSION['error'] = 'Jenis permintaan tidak valid.';
            header("Location: permintaan.php?page=edit&id={$id}");
            exit;
        }

        try {
            $this->model->update(
                $id,
                $keterangan,
                $jenis
            );

            $_SESSION['success'] = 'Permintaan obat berhasil diperbarui.';
            header('Location: permintaan.php');
            exit;

        } catch (DomainException $e) {
            $_SESSION['error'] = $e->getMessage();
            header("Location: permintaan.php?page=edit&id={$id}");
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $_SESSION['error'] = 'Terjadi kesalahan saat memperbarui permintaan obat.';
            header("Location: permintaan.php?page=edit&id={$id}");
            exit;
        }
    }


}