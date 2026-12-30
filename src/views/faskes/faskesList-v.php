<?php
declare(strict_types=1);
?>

<div class="card">

    <!-- Start Card header -->
     <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">

            <h5 class="card-title mb-0">
                Daftar Fasilitas Kesehatan
            </h5>
            <a href="faskes.php?page=create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah
            </a>
        </div>
     </div>

    <!-- End Card Header -->

    <!-- Start Card Body -->
    <div class="card-body">

        <!-- Flash Message Success -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <!-- Flash Message Error -->
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']) ?>
        <?php endif; ?>
        <!-- Pencarian -->
        <div class="row mb-3">
            <div class="col-md-4 ms-auto">
                <form action="faskes.php" method="get">
                    <input type="hidden" name="page" value="faskes">
                    <input type="search" name="keyword" id="" class="form-control" placeholder="Cari Faskes..." value="<?php htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </form>
            </div>
        </div>

        <!-- Tabel Faskes -->
        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hove align-middle">
                <thead class="table-light">
                    <tr class="text-center">
                        <th width="60">No</th>
                        <th width="90">Kode</th>
                        <th>Nama Faskes</th>
                        <th width="120">Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(empty($faskesAll)): ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada Data</td>
                        </tr>
                        <?php 
                        else: 
                            foreach($faskesAll as $index => $faskes):
                                $no = $pagination->getOffset() + $index + 1
                        ?>
                        <tr>
                            <td class="text-center"><?= $no ?></td>
                            <td><?= htmlspecialchars($faskes['kode'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($faskes['nama_faskes'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center">
                                <?php
                                if((int) $faskes['is_active'] === 1):
                                ?>
                                <span class="badge text-bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Tidak aktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="faskes.php?page=edit&id=<?= (int) $faskes['id'] ?>" title="Edit" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- End Card Body -->

    <!-- Start Card Footer -->
    <div class="card-footer clearfix">
        <?php require __DIR__ . '/../layouts/partials/pagination.php'; ?>
    </div>

    <!-- End Card Footer -->

</div>