<?php
declare(strict_types=1);
?>

<div class="card">
    <!-- Start Card header -->
     <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                Form Edit Fasilitas Kesehatan 
            </h5>
        </div>
     </div>
    <!-- End Card header -->

    <!-- Start Card body -->
     <div class="card-body">
        <!-- Flash Message Error -->
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <form action="faskes.php?page=update" method="post">
            <input type="hidden" name="id" value="<?= $faskes['id'] ?>">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="kode" class="form-label">
                        Kode Faskes
                    </label>
                    <input type="text" value="<?= $faskes['kode'] ?>" name="kode" required id="kode" class="form-control" disabled>
                </div>
            </div>

                <div class="col-md-4 mb-3">
                    <label for="nama" class="form-label">
                        Nama Faskes
                        <span class="text-danger">*</span>
                    </label>
                    <input type="text" value="<?= $faskes['nama_faskes'] ?>" name="nama" maxlength="50" required id="nama" placeholder="Masukkan nama faskes"  class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="is_active" class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= (int)$faskes['is_active'] === 1 ? 'selected' : '' ?>>
                            Aktif
                        </option>
                        <option value="0" <?= (int)$faskes['is_active'] === 0 ? 'selected' : '' ?>>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="faskes.php" class="btn btn-secondary">
                    <i class="bi bi-arrow left me-1"></i>
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Save
                </button>
            </div>
        </form>
     </div>

    <!-- End Card body -->
</div>