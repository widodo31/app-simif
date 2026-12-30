<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/user.php';

class AuthController{
    private User $userModel;

    public function __construct(User $userModel){
        $this->userModel = $userModel;
    }

    public function handleLogin(): void{
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            return;
        }
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validasi input
        if($username === '' || $password === ''){
            $_SESSION['login_error'] = 'Username dan Password wajib diisi.';
            header("Location: index.php");
            exit;
        }

        // Cari pengguna berdasarkan username
        $user = $this->userModel->findByUsername($username);

        // periksa akun
        if($user === null){
            $_SESSION['login_error'] = 'Username tidak ditemukan';
            header("Location: index.php");
            exit;

            
        } elseif((int)$user['is_active'] !== 1){
            // Pemeriksaan akun yang tidak aktif
            $_SESSION['login_error'] = 'Akun anda sudah tidak aktif.';
            header("Location: index.php");
            exit;
        }elseif(!password_verify($password, $user['password'])){
            // Pemeriksaan password    
            $_SESSION['login_error'] = 'Password salah';
            header("Location: index.php");
            exit;
        }   

        // Login berhasil
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role' => $user['role']
        ];
        header("Location: permintaan.php");
        exit;

    }

    // fungsi untuk logout
    public function logout(): void{
        // Mengosongkan seluruh data session
        $_SESSION = [];

        // Menghapus cookie session
        if(ini_get('session.use_cookies')){
            $param = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42002,
                $param['path'],
                $param['domain'],
                $param['secure'],
                $param['httponly']
            );
        }

        // Menggancurkan session
        session_destroy();

        // Kembali ke halaman login
        header('Location: index.php');
        exit;
    }

   
}