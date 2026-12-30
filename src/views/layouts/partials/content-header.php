<?php
declare(strict_types=1);

// Konfigusrasi judul dan deskripsi halaman
$pageHeading = $pageHeading ?? 'Dashboard';
$pageDescription = $pageDescription ?? 'Sistem Informasi Manajemen Instlasi Farmas'; 

?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="mb-0">
                    <?= htmlspecialchars($pageHeading, ENT_QUOTES, 'UTF-8') ?>
                </h3>
                <p class="text-secondary mb-0">
                    <?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
        </div>
    </div>
</div>