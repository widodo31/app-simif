<?php
declare(strict_types=1);

?>

<div class="card">
    <!-- Card-header -->
     <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">

            <h5 class="card-title mb-0">
                Daftar Klasifikasi Surat
            </h5>
            <a href="agenda.php?page=create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah
            </a>
        </div>
     </div>

     <!-- Card Body -->
      <div class="card-body">
        <!-- Pencarian -->
         <div class="row mb-3">
            <div class="col-md-4 ms-auto">
                <form action="agenda.php" method="get">

                    <input type="hidden" name="page" value="classifications">
                    <input type="search" name="keyword" id="" class="form-control" placeholder="Cari Klasifikasi..." value="<?= htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </form>
                
            </div>
         </div>

        <!-- tabel Klasifikasi -->
         <div class="table-responsive">

            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif ?>

            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="60">No</th>
                        <th width="180">Kode Surat</th>
                        <th>Nama Klasifikasi</th>
                        <th class="text-center" width="120">Status</th>
                        <th class="text-center" width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php                    
                        foreach($classifications as $index => $classification) :
                    ?>
                    <tr>
                        <td class="text-center">
                            <?= $pagination->getOffset() + $index + 1 ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($classification['kode'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($classification['classification_name'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td class="text-center">
                            <?php if((int)$classification['is_active'] === 1) : ?>
                            <span class="badge text-bg-success">Aktif</span>
                            <?php else : ?>
                            <span class="badge text-bg-secondary">Tidak Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="agenda.php?page=edit&id=<?= (int)$classification['id'] ?>" class="btn btn-warning btn-sm" title="Update">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                    endforeach; 
                    ?>


                </tbody>
            </table>
         </div>
         <small class="text-secondary">
            Data masih berupa contoh
         </small>
      </div>
      
      <div class="card-footer clearfix">
        <?php require __DIR__ . '/../layouts/partials/pagination.php'; ?>
       </div>
</div>