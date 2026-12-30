<?php
declare(strict_types=1);

?>
<div class="card">
    <!-- Start Card Header -->
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                Form Input Permintaan Sediaan Farmasi
            </h5>
        </div>
    </div>
    <!-- End Card Header -->

    <!-- Start Card Body -->
    <div class="card-body">
        <!-- Flash Message -->
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']) ?>
        <?php endif; ?>

        <!-- Form Input -->
        <form action="permintaan.php?page=create" method="post">
            <div class="mb-0">
                <label for="faskes" class="form-label">Nama Faskes</label>
                <select name="faskes" id="faskes" required class="form-select searchable-select">

                    <option value="">Pilih Nama Puskesmas</option>
                    <?php foreach($faskesAll as $faskes): ?>
                        <option value="<?= htmlspecialchars($faskes['id']) ?>">
                            <?= htmlspecialchars($faskes['nama_faskes']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-0">
                <label for="keterangan" class="form-label">Keterangan Permintaan</label>
                <textarea name="keterangan" id="keterangan" rows="4" required placeholder="Masukkan keterangan disini"  class="form-control"></textarea>
            </div>

            <div class="mb-0">
                <label for="jenis" required class="form-label">Jenis Permintaan</label>
                <select name="jenis" id="jenis" class="form-select">
                    <option value="">Pilih Jenis Permintaan</option>
                    <option value="Program">Program</option>
                    <option value="Non Program">Non Program</option>
                </select>
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="permintaan.php" class="btn btn-secondary">
                    <i class="bi bi-arrow left me-1"></i>
                    Kembali
                </a>

                <button type="reset" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset
                </button>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Save
                </button>
            </div>
        </form>
    </div>

    <!-- End Card Body -->
</div>