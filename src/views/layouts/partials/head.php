<?php
declare(strict_types=1);

// Judul halaman dapat ditentukan oleh masing masing halaman
$pageTitle = $pageTitle ?? 'SIMIF';
?>

<meta charset=UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | SIMIF</title>

<!-- Admin LTE CSS -->
 <link
    rel="stylesheet"
    href="/assets/vendor/adminlte/css/adminlte.min.css"
>

<!-- Bootstrap Icons -->
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
>

<!-- CSS TOm Select -->
 <link
    href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css"
    rel="stylesheet"
> 

<!-- SIMIF Custom Style -->
<style>
    /* Background utama */
    body {
        background-color: #f4f6f9;
    }

    .app-main {
        background-color: #f4f6f9;
    }

    .app-content,
    .app-content-header {
        background-color: #f4f6f9;
    }

    /* Card */
    .card {
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    /* Footer */
    .app-footer {
        background-color: #ffffff;
        color: #6c757d;
    }
</style>