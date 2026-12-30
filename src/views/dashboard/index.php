<?php
declare(strict_types=1);
$user = $_SESSION['user'] ?? [];
$namaLengkap = htmlspecialchars(
    $user['nama_lengkap'] ?? 'Pengguna',
    ENT_QUOTES,
    'UTF-8'
    );

$username = htmlspecialchars(
    $user['username'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dshboard SIMIF</title>
    <link rel="stylesheet" href="assets/vendor/adminlte/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        <!-- navbar -->
        <nav class="app-header navbar navbar-expand ng-body">
            <div class="container-fluid">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="#" data-lte-toggle="sidebar" role="button" class="nav-link">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link fw-semibold">SIMIF</span>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">
                            <?= $namaLengkap ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- sidebar -->
        <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

            <div class="sidebar-brand">
                <a href="dashboard.php" class="brand-link">
                    <span class="brand-text fw-light">SIMIF</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-columnt" data-lte-toggle="treeview" role="menu">
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link active">
                                <i class="bi bi-spedometer2 nav-icon"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">Administrasi</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="bi bi-journal-text nav-icon"></i>
                                <p>Nomor Agenda</p>
                            </a>
                        </li>

                        <li class="nav-header">Manajemen Farmasi</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="bi bi-capsule nav-icon"></i>
                                <p>Pemantauan Pemrintaan Obat</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
         <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <h3 class="mb-0">Dashboard</h3>
                    <p class="text-secobdary mb-0">
                        Sistem Informasi Manajemen Instalasi Farmasi
                    </p>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Selamat datang, <?= $namaLengkap ?> !</h5>
                                    <p class="mb-0">
                                        Anda berhasil masuk ke Sistem Informasi manajemen Instalasi Farmasi (SIMIF).
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-6 col-12">
                            <div class="small-box text-bg-primary">
                                <div class="inner">
                                    <h3>-</h3>
                                    <P>Nomor Agenda</P>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-12">
                            <div class="small-box text-bg-success">
                                <div class="inner">
                                    <h3>-</h3>
                                    <p>Permintaan Obat</p>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
         </main>

         <!-- Footer -->
        <footer class="app-footer">
            <strong>SIMIF</strong> - Sistem Informasi Manajemen Instalasi Farmasi
        </footer>
    </div>

    <script src="assets/vendor/adminlte/js/adminlte.min.js"></script>
    
</body>
</html>