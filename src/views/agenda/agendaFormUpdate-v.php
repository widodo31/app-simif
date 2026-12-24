<?php
declare(strict_types=1);

$agendaErrors = $_SESSION['agenda_errors'] ?? [];
unset($_SESSION['agenda_errors']);
?>
<div class="card">

    <!-- Start Card Header -->
    <div class="card-header">
        <h5 class="card-title mb-0">
            Edit Nomor Agenda
        </h5>
    </div>
    <!-- End Card Header -->

    <!-- Start Card Header -->
    <div class="card-body">

    <?php if(!empty($agendaErrors)): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach($agendaErrors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php endif; ?>

    <form action="agenda.php?page=agenda-edit&id=<?= (int) $agenda['id'] ?>" method="post">

        <!-- Informasi nomor Agenda -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal Agenda</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars(date('d-m-Y', strtotime($agenda['agenda_date']))) ?>" disabled>
            </div>

            <div class="col-md-3">
                <label class="form-label">Nomor Agenda</label>
                <input type="text"  class="form-control" value="<?= htmlspecialchars((string) $agenda['agenda_number']) ?>" disabled>
            </div>
        </div>

        <!-- Klasifikasi Surat -->
        <div class="mb-3">
            <label for="classification_id" class="form-label">
                Klasifikasi Surat
            </label>

            <select name="classification_id" id="classification_id" class="form-select searchable-select" required>
                <option value="">Pilih Klasifikasi Surat</option>
                <?php foreach($classifications as $classification): ?>
                    <option value="<?= (int) $classification['id'] ?>" <?= (int) $agenda['classification_id'] === (int) $classification['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($classification['kode'] . ' - ' . $classification['classification_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">
                Keterangan
            </label>

            <textarea name="keterangan" id="keterangan" class="form-control" rows="4" required><?= htmlspecialchars($agenda['description']) ?></textarea>
        </div>

        <!-- Tombol -->
        <div class="d-flex justify-content-end gap-2">

                    <a href="agenda.php?page=index" class="btn btn-secondary">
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

    <!-- End Card Header -->
</div>