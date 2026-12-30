<?php
$user = $_SESSION['user'] ?? [];

$namaLengkap = htmlspecialchars(
    $user['nama_lengkap'] ?? 'Pengguna',
    ENT_QUOTES,
    'UTF-8'
);
?>

<nav class="app-header navbar navbar-expand bg-white shadow-sm">
    <div class="container-fluid">

        <!-- bagian kiri navbar -->
         <ul class="navbar-nav">
            <li class="nav-item">
                <a href="#" class="nav-link" data-lte-toggle="sidebar" role="button" aria-label="Toggle sidebar">
                    <i class="bi bi-list"></i>
                </a>
            </li>

            <li class="nav-item">
                <span class="nav-link fw-semibold text-dark">SIMIF</span>
            </li>
         </ul>

        <!-- Bagian kanan navbar -->
         <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <span class="nav-link text-dark">
                    <i class="bi bi-person-circle me-1"></i>
                    <?= $namaLengkap ?>
                </span>
            </li>

            <li class="nav-item">
                <a href="logout.php" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </a>
            </li>
         </ul>
    </div>
</nav>