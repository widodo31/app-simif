<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/core/pagination.php';
require_once __DIR__ . '/../models/agenda-m.php';

class AgendaC{
    private AgendaM $model;

    public function __construct(){
        $this->model = new AgendaM();
    }
    public function index(): void{
        // 1. Mengambil kata kunci pencarian
        $keyword = trim($_GET['keyword'] ?? '');

        // 2. Konfigurasi  pagination
        $limit = 10;
        $currentPageNumber = filter_var(
            $_GET['halaman'] ?? 1,
            FILTER_VALIDATE_INT
        );

        if($currentPageNumber === false || $currentPageNumber < 1){
            $currentPageNumber = 1;
        }

        //Menghitung seluruh data agenda
        $totalData = $this->model->countAll($keyword);

        // 4. Membuat objek pagination
        $pagination = new Pagination(
            totalData: $totalData,
            limit: $limit,
            currentPage: $currentPageNumber,
            mode:'smart',
            range: 2
        );

        // mengambil data agenda sesuai halaman
        $agendas = $this->model->getPagination(
            $pagination->getLimit(),
            $pagination->getOffset(),
            $keyword
        );

        // Menentukan URL pagination
        $baseUrl = 'agenda.php?page=index';
        if($keyword !== ''){
            $baseUrl .= '&keyword=' . urlencode($keyword);
        }
        $pageParam = 'halaman';

        // Konfigurasi Halaman
        $pageTitle = 'Daftar Nomor Agenda';
        $pageHeading = $pageTitle;
        $pageDescription = 'Daftar pencatatan nomor agenda surat Instalasi Farmasi';
        $currentPage = 'agenda';

        // Menentukan view
        $contentView = __DIR__ . '/../views/agenda/agendaList-v.php';

        // Menampilkan halaman
        require __DIR__ . '/../views/layouts/main.php';
    }

    public function createForm(): void{
        // Mengambil data klasifikasi aktif dari model
        $classifications = $this->model->getActiveClassifications();

        // Konfigurasi halaman
        $pageTitle = 'Tambaha Nomor Agenda';
        $pageHeading = $pageTitle;
        $pageDescription = 'Form pencatatan nomor agenda';
        $currentPage = 'agenda';

        //Tentukan view
        $contentView = __DIR__ . '/../views/agenda/agendaFormInput-v.php';

        // Tampilkan halaman
        require __DIR__ . '/../views/layouts/main.php';
    }

    public function editForm(): void{
        // mengambil id dari url
        $id = (int)($_GET['id'] ?? 0);

        // mengambil data dari agenda model
        $agenda = $this->model->getAgendaById($id);

        // mengambil daftar classifikasi yang aktif
        $classifications = $this->model->getActiveClassifications();
        
        // Konfigurasi halaman
        $pageTitle = 'Edit Nomor Agenda';
        $pageHeading = $pageTitle;
        $pageDescription = 'Form perubahan data nomor agenda';
        $currentPage = 'agenda';

        // Menentukan View
        $contentView = __DIR__ . '/../views/agenda/agendaFormUpdate-v.php';

        // Menampilkan halama
        require __DIR__ . '/../views/layouts/main.php';
    }

    public function registerAgendaLetter(): void{
        //1. Pastikan request menggunakan post
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            exit('Metode request tidak diizinkan');
        }

        // 2. Mengambil data dari form
        $agendaDate = trim($_POST['agenda_date'] ?? '');
        $classificationId = (int)($_POST['classification_id'] ?? 0);
        $keterangan = trim($_POST['keterangan'] ?? '');

        //3. Mengambil id pengguna yang sedang login
        $createdBy = (int)$_SESSION['user']['id'];

        //3. Validasi input
        $errors = [];
        // menggunakan timezone asia
        $today = (new DateTimeImmutable(
            'now',
            new DateTimeZone('Asia/Jakarta')
        ))->format('Y-m-d');
       
        $date = DateTime::createFromFormat('!Y-m-d', $agendaDate);
        if($agendaDate === '' || !$date || $date->format('Y-m-d') !== $agendaDate){
            $errors[] = 'Tanggal tidak valid';
        }elseif($agendaDate > $today){
            $errors[] = 'Tanggal agenda tidak boleh melebihi hari ini. Jika ingin tetap menggunakan tanggal tersebut, tutup terlebih dahulu tanggal hari ini';
        }

        if($classificationId <= 0){
            $errors[] = 'Silakan pilih klasifikasi surat';
        }

        if($keterangan === ''){
            $errors[] = 'Keterangan surat wajib diisi';
        }

        if(!empty($errors)){
            $_SESSION['agenda_errors'] = $errors;
            header('Location: agenda.php?page=agenda-create');
            exit;
        }
        try{

            error_log('tanggal dari form : ' . $agendaDate);
            $result = $this->model->createAgenda(
                $agendaDate,
                $classificationId,
                $keterangan,
                $createdBy
            );
            $_SESSION['agenda_success'] = $result;
            header('Location: agenda.php?page=agenda-create');
            exit;
        }catch(Throwable $e){
            
            error_log($e->getMessage());
            $_SESSION['agenda_errors'] = [
                $e->getMessage()
            ];

            header('Location: agenda.php?page=agenda-create');
            exit;
        }

    }

    public function updateAgendaLetter(): void{
        // Memastikan request menggunakan method POST
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            exit('Metode request tidak diizinkan');
        }

        // mengambil id dari URL
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        // mengambil data dari form
        $classificationId = (int) ($_POST['classification_id'] ?? 0);
        $keterangan = trim($_POST['keterangan'] ?? '');

        // membuat validasi input
        $errors = [];
        if($id === false || $id === null || $id <= 0){
            $errors = 'ID nomor ageda tidak valid';
        }

        if($classificationId <= 0){
            $errors = 'Silakan pilih klasifikasi surat';
        }

        if($keterangan === ''){
            $errors = 'Keterangan wajib diisi';
        }

        // jika validasi error
        if(!empty($errors)){
            $_SESSION['agenda_error'] = $errors;
            header('Location: agenda.php?page=edit&id=' . (int) $id);
            exit;
        }

        //proses update melalui model
        try{
            $this->model->updateAgenda(
                $id, $classificationId, $keterangan
            );
            $_SESSION['agenda_update_success'] = 'Agenda berhasil diperbarui';
            header('Location: agenda.php?page=index');
            exit;
        }catch(Throwable $e){
            error_log($e->getMessage());
            $_SESSION['agenda_errors'] = [
                $e->getMessage()
            ];
            header('Location: agenda.php?page=agenda-edit&id=' . $id);
            exit;
        }
    }

    public function closeDateForm(): void{
        // mengambil sequence aktif dari model
        $sequence = $this->model->getActiveSequence();

        // Konfigurasi halaman
        $pageTitle = 'Penutupan Tanggal';
        $pageHeading = $pageTitle;
        $pageDescription = 'Konfirmasi penutupan tanggal agenda';
        $currentPage = 'agenda';

        // Menentukan view
        $contentView = __DIR__ . '/../views/agenda/agendaCloseDate-v.php';

        //Menampilkan halaman
        require __DIR__ . '/../views/layouts/main.php';
    }

    public function closeDate(): void{
        // pastikan request menggunakan post
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            http_response_code(405);
            exit('Metode request tidak diizinkan');
        }

        // mengambil input dari form
        $reservedCount = filter_var(
            $_POST['reserved_count'] ?? null,
            FILTER_VALIDATE_INT
        );
        $activeDate = trim($_POST['active_date'] ?? '');
        
        // Validasi jumlah nomor cadangan
        if($reservedCount === false || $reservedCount === null || $reservedCount < 0){
            $_SESSION['agenda_errors'] = [
                'Jumlah nomor cadangan harus berupa bilangan bulat dan tidak boleh negative'
            ];
            header('Location: agenda.php?page=close-date');
            exit;
        }

        // memastikan format tanggal valid (Y-m-d)
        $dateObject = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $activeDate
        );
        $dataErrors = DateTimeImmutable::getLastErrors();
        

        if(
            $dateObject === false ||
            ($dataErrors !== false &&
                ($dataErrors['warning_count'] > 0 || $dataErrors['error_count'] > 0)) ||
            $dateObject->format('Y-m-d') !== $activeDate
        ){
            $_SESSION['agenda_errors'] = [
                'Format tanggal aktif berikutnya tidak valid'
            ];

            header('Location: agenda.php?page=close-date');
            exit;
        }

        try{
            
            $hasil =  $this->model->closeDate($reservedCount, $activeDate);
            
        }catch(Throwable $e){
            $_SESSION['agenda_errors'] = [$e->getMessage()];
            header('Location: agenda.php?page=close-date');
            exit;
        }

        // Menyimpan pesan sukses
        $_SESSION['agenda_success'] = 'tanggal agenda berhasil ditutup dan tanggal aktif berikutnya berjasil dibuat';

        // kembali ke halaman daftar agenda
        header('location: agenda.php?page=index');
        exit;
    }

    public function dailySequence(): void
    {
        // Mengambil data agenda daily sequence
        $dailySequences = $this->model->getDailySequences();

        // Konfigurasi halaman
        $pageTitle = 'Monitoring Agenda Daily';
        $pageHeading = $pageTitle;
        $pageDescription = 'Monitoring alokasi dan ketersediaan nomor agenda harian';
        $currentPage = 'agenda';

        // Menentukan View
        $contentView = __DIR__ . '/../views/agenda/agendaDailySequence-v.php';

        // Menampilkan halaman
        require __DIR__ . '/../views/layouts/main.php';
    }
}