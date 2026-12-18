<?php
declare(strict_types=1);
//Identifikasi halaman yang sedang dibuka
$currentPage = $currentPage ?? '';
?>

<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

    <!-- Brand -->
     <div class="sidebar-brand">
        <a href="/dashboard.php" class="brand-link">
            <span class="brand-text fw-light">SIMIF</span>
        </a>
     </div>

    <!-- Sidebar Menu -->
     <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">

               <!-- Dashboard -->
                <li class="nav-item">
                  <a href="dashboard.php" class="nav-link <?= $currentPage === 'dashboard' ?  'active' : '' ?>">
                     <i class="bi bi-spedoometer2 nav-icon"></i>
                     <p>Dashboard</p>
                  </a>
                </li>

               <!-- Administrasi -->
                <li class="nav-header">
                  Agenda
                </li>
                <li class="nav-item <?= str_starts_with($currentPage, 'agenda-') ? 'menu-open' : '' ?>">
                  <a href="#" class="nav-link <?= str_starts_with($currentPage, 'agenda-') ? 'active' : '' ?>">
                     <i class="bi bi-journal-text nav-icon"></i>
                     <p>
                        Nomor Agenda
                        <i class="nav-arrow bi bi-chevron-right"></i>
                     </p>
                  </a>

                  <ul class="nav nav-treeview">
                     <li class="nav-item">
                        <a href="#" class="nav-link <?= $currentPage === 'agenda-input' ? 'active' : '' ?>">
                           <i class="bi bi-circle nav-icon"></i>
                           <p>Input Nomor Agenda</p>
                        </a>
                     </li>

                     <li class="nav-item">
                        <a href="#" class="nav-link <?= $currentPage === 'agenda-list' ? 'active' : '' ?>">
                           <i class="bi bi-circle nav-icon"></i>
                           <p>Daftar Nomor Agenda</p>
                        </a>
                     </li>

                     <li class="nav-item">
                        <a href="agenda.php?page=classifications" class="nav-link <?= $currentPage === 'agenda-classifications' ? 'active' : '' ?>">
                           <i class="bi bi-circle nav-icon"></i>
                           <p>Master Kode Surat</p>
                        </a>
                     </li>

                     <li class="nav-item">
                        <a href="#" class="nav-link <?= $currentPage === 'agenda-reports' ? 'active' : '' ?>">
                           <i class="bi bi-circle nav-icon"></i>
                           <p>Laporan Agenda</p>
                        </a>
                     </li>
                  </ul>
                </li>

                <!-- manajemen farmasi -->
                 <li class="nav-header">
                     Manajemen Farmasi
                 </li>

                 <li class="nav-item">
                     <a href="#" class="nav-link">
                        <i class="bi bi-capsule nav-icon"></i>
                        <p>Pemantauan Permintaan Obat</p>
                     </a>
                 </li>
            </ul>
        </nav>
     </div>

</aside>