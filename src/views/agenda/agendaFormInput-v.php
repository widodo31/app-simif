<?php
declare(strict_types=1);

// Mengambil hasil penerbitan nomor agenda
$agendaSuccess = $_SESSION['agenda_success'] ?? null;

// Menghapus session agar hanya tampil sekali
unset($_SESSION['agenda_success']);

// Mengambil pesan error
$agendaErrors = $_SESSION['agenda_errors'] ?? [];

// Mengahpus session error agar hanya tampil sekali
unset($_SESSION['agenda_errors']);
?>

<div class="card">
    <?php if(!empty($agendaErrors)): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach($agendaErrors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <!-- Start Card Header -->
     <div class="card-header">
        <h5 class="card-title">
            Tambah Nomor Agenda
        </h5>
     </div>
    <!-- End Card Header -->

    <!-- Start Card body -->
    <div class="card-body">
        <form action="agenda.php?page=agenda-create" method="post">

            <div class="row mb-3">
                <!-- Tanggal -->
                <div class="col-md-3">
                    <label for="agenda_date" class="form-label">
                        Tanggal Agenda
                    </label>
                    <input type="date" name="agenda_date" id="agenda_date" required class="form-control">
                </div>

                <!-- klasifikasi Surat -->
                <div class="col-md-9">
                    <label for="classification_id" class="form-label">
                        Klasifikasi Surat
                    </label>
                    <select name="classification_id" id="classification_id" required class="form-select searchable-select" >
                        <option value="">Pilih Klasifikasi Surat</option>
                        <?php foreach($classifications as $classification): ?>
                            <option value="<?= htmlspecialchars((string)$classification['id']) ?>">
                                <?= htmlspecialchars($classification['kode'] . ' - ' . $classification['classification_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>            

            <!-- Keterangan -->
            <div class="mb-3">
                <label for="keterangan" class="form-label">
                    Keterangan
                </label>
                <textarea name="keterangan" id="keterangan" class="form-control" rows="4" placeholder="Masukkan keterangan agenda" required></textarea>
            </div>

            <!-- Tombol -->
            <div class="d-flex justify-content-end gap-2">
                <a href="agenda.php?page=index" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
    <!-- End Card Body -->
</div>
<?php if($agendaSuccess !== null): ?>
    <div class="modal fade" id="agendaSuccessModal" tabindex="-1" aria-labelledby="agendaSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="agendaSuccessModalLabel">
                        Nomor Agenda Berhasil diterbitkan
                    </h5>
                </div>

                <div class="modal-body text-center">
                    <h6 class="text-secondary">Nomor Agenda</h6>
                    <h1 class="text-success fw-bold">
                        <?= htmlspecialchars((string) $agendaSuccess['agenda_number']) ?>

                    </h1>

                    <p>
                        <strong>Kode Surat : </strong>
                        <?= htmlspecialchars($agendaSuccess['kode']) ?>
                    </p>
                </div>

                <div class="modal-footer">
                    <a href="agenda.php?page=index" class="btn btn-secondary">
                        Kembali ke daftar
                    </a>

                    <a href="agenda.php?page=agenda-create" class="btn btn-primary">
                        Input Nomor Agenda baru
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>