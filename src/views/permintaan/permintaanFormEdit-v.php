<?php
declare(strict_types=1);
?>

<div class="card">
    <!-- Card Header -->
    <div class="card-header">
        <h5 class="card-title mb-0">
            Form Edit Permintaan Obat
        </h5>
    </div>

    <!-- Card Body -->
    <div class="card-body">

        <!-- Flash Message -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Form Edit -->
        <form
            action="permintaan.php?page=edit&id=<?= (int) $permintaan['id'] ?>"
            method="post">

            <!-- ID Permintaan -->
            <div class="mb-3">
                <label for="id" class="form-label">ID Permintaan</label>
                <input
                    type="text"
                    id="id"
                    class="form-control"
                    value="<?= (int) $permintaan['id'] ?>"
                    disabled>
            </div>

            <!-- Nama Faskes -->
            <div class="mb-3">
                <label for="faskes" class="form-label">
                    Nama Faskes
                </label>
                <input
                    type="text"
                    id="faskes"
                    class="form-control"
                    value="<?=  htmlspecialchars($permintaan['nama_faskes']) ?>"
                    disabled>

            <!-- Keterangan -->
            <div class="mb-3">
                <label for="keterangan" class="form-label">
                    Keterangan Permintaan
                </label>

                <textarea
                    name="keterangan"
                    id="keterangan"
                    rows="4"
                    required
                    placeholder="Masukkan keterangan permintaan"
                    class="form-control"><?= htmlspecialchars(
                        $permintaan['keterangan_permintaan'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></textarea>
            </div>

            <!-- Jenis Permintaan -->
            <div class="mb-3">
                <label for="jenis" class="form-label">
                    Jenis Permintaan
                </label>

                <select
                    name="jenis"
                    id="jenis"
                    required
                    class="form-select">

                    <option value="">Pilih Jenis Permintaan</option>

                    <option
                        value="Program"
                        <?= $permintaan['jenis_permintaan'] === 'Program'
                            ? 'selected'
                            : '' ?>>
                        Program
                    </option>

                    <option
                        value="Non Program"
                        <?= $permintaan['jenis_permintaan'] === 'Non Program'
                            ? 'selected'
                            : '' ?>>
                        Non Program
                    </option>

                </select>
            </div>

            <hr>

            <!-- Tombol -->
            <div class="d-flex justify-content-end gap-2">

                <a href="permintaan.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>
