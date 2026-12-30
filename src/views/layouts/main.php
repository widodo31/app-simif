<?php
declare(strict_types=1);
/*
main layout simif
file ini menjadi kerangka utama seluruh halaman aplikasi.
komponen desain dipanggil melalui file partials.
*/

// pastikan konten halaman tersedia
if(!isset($contentView) || !is_file($contentView)){
    throw new RuntimeException('File view tidak ditemukan');
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <?php require __DIR__ . '/partials/head.php'; ?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">
        
         <?php 
         // Navbar
         require __DIR__ . '/partials/navbar.php'; 

         // sidebar
         require __DIR__ . '/partials/sidebar.php';
         ?>

         <!-- Main Content -->
          <main class="app-main">
                <!-- Content Header -->
                 <?php require __DIR__ . '/partials/content-header.php'; ?>

                 <!-- Page Content -->
                <div class="app-content">
                    <div class="container-fluid">
                        <?php require $contentView; ?>
                    </div>
                </div>
          </main>

        <!-- Footer -->
        <?php require __DIR__ . '/partials/footer.php'; ?>
    </div>

    <!-- Script -->
    <?php require __DIR__ . '/partials/scripts.php' ?>
    
</body>
</html>