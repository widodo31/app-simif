<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            Form Update Klasifikasi
        </h5>
    </div>

    <form action="agenda.php?page=update" method="post">
        <input type="hidden" name="id" value="<?= (int)$classification['id'] ?>">
        <div class="card-body">

            <!-- Pesan Error -->
            <?php if(isset($_SESSION['error'])) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
                    <button type="button" class="btn-close" data-bs-dismiss></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Klasifikasi</label>
                <input type="text" name="nama" id="nama" class="form-control" value="<?= htmlspecialchars($classification['classification_name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="150" >

            </div>

            <div class="mb-3">
                <label for="kode" class="form-label">Kode Klasifikasi</label>
                <input type="text" name="kode" id="kode" class="form-control" value="<?= htmlspecialchars($classification['kode'], ENT_QUOTES, 'UTF-8') ?>" maxlength="79" >
            </div>

            <div class="mb-3">
                <label for="is_active" class="form-label">Status</label>
                <select name="is_active" id="is_active" class="form-select">
                    <option value="1" <?= (int)$classification['is_active'] === 1 ? 'selected' : '' ?> >
                        Aktif
                    </option>

                    <option value="0" <?= (int)$classification['is_active'] === 0 ? 'selected' : '' ?> >
                        Tidak Aktif
                    </option>
                </select>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="agenda.php?page=classification" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>