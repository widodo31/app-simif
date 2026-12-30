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

               <!-- Start Menu Administrasi -->
                <li class="nav-header">
                  Administrasi
                </li>
                <li class="nav-item <?= str_starts_with($currentPage, 'agenda-') ? 'menu-open' : '' ?>">
                  <a href="#" class="nav-link <?= str_starts_with($currentPage, 'agenda-') ? 'active' : '' ?>">
                     <i class="bi bi-journal-text nav-icon"></i>
                     <p>
                        Agenda
                        <i class="nav-arrow bi bi-chevron-right"></i>
                     </p>
                  </a>

                  <ul class="nav nav-treeview">
                     <li class="nav-item">
                        <a href="agenda.php?page=index" class="nav-link <?= $currentPage === 'agenda-input' ? 'active' : '' ?>">
                           <i class="bi bi-circle nav-icon"></i>
                           <p>Daftar No Agenda</p>
                        </a>
                     </li>

                     <li class="nav-item">
                        <a href="agenda.php?page=daily-sequence" class="nav-link <?= $currentPage === 'agenda-list' ? 'active' : '' ?>">
                           <i class="bi bi-circle nav-icon"></i>
                           <p>Informasi Agenda</p>
                        </a>
                     </li>

                     <li class="nav-item">
                        <a href="agenda.php?page=classifications" class="nav-link <?= $currentPage === 'agenda-classifications' ? 'active' : '' ?>">
                           <i class="bi bi-circle nav-icon"></i>
                           <p>Master Kode Surat</p>
                        </a>
                     </li>
                     
                  </ul>

                </li>
                <!-- End Menu Administrasi -->

                <!-- Start Manajemen farmasi -->
                 <li class="nav-header">
                     Pelayanan
                 </li>

                 <li class="nav-item">
                     <a href="permintaan.php?page=permintaan" class="nav-link">
                        <i class="bi bi-capsule nav-icon"></i>
                        <p>Pemantauan Permintaan Obat</p>
                     </a>
                 </li>
               <!-- End Manajemen farmasi -->

               <!-- Start Master Data -->
               <li class="nav-header">
                  Master Data
               </li>
               <li class="nav-item <?= str_starts_with($currentPage, 'master-')? 'menu-open' : '' ?>">
                  <a href="#" class="nav-link <?= str_starts_with($currentPage, 'master-') ? 'active' : '' ?>">
                     <i class="bi bi-database nav-icon"></i>
                     <p>
                        Master Data 
                        <i class="nav-arrow bi bi-chevron-right"></i>
                     </p>
                  </a>

                  <ul class="nav nav-treeview">
                     <li class="nav-item">
                        <a href="faskes.php?page=faskes" class="nav-link" >
                           <i class="bi bi_circle nav-icon"></i>
                           <p>Faskes</p>

                        </a>
                     </li>
                     <li class="nav-item">
                        <a href="#" class="nav-link <?= $currentPage === 'master-faskes' ? 'active' : '' ?>" >
                           <i class="bi bi_circle nav-icon"></i>
                           <p>User</p>

                        </a>
                     </li>
                  </ul>


               </li>
               <!-- End Master Data -->
            </ul>
        </nav>
     </div>

</aside>