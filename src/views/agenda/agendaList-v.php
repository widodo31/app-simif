<?php
declare(strict_types=1);

?>
<div class="card">

    <!-- Start Card Header -->
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            
            <h5 class="card-title mb-0">
                Daftar Nomor Agenda
            </h5>

            <div class="d-flex gap-2">

                <a href="agenda.php?page=close-date" class="btn btn-warning btn-sm">
                    <i class="bi bi-calendar-check me-1"></i>
                    Close Tanggal
                </a>

                <a href="agenda.php?page=agenda-create" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah
                </a>
            </div>
        </div>
    </div>
    <!-- End Card Header -->

    <!-- Start Card Body -->
    <div class="card-body">
        <!-- Start Pencarian -->
        <div class="row mb-3">
            <div class="col-md-5 ms-auto">
                <form action="" method="get">
                    <input type="hidden" name="page" value="index">

                    <input type="search" name="keyword" id="" class="form-control" placeholder="Pencarian..." value="<?= htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </form>
            </div>
        </div>
        <!-- End Pencarian -->

        <!-- Start Tabel no agenda -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="60">No</th>
                        <th width="120">tanggal</th>
                        <th class="text-center" width="120">Nomor Agenda</th>
                        <th width="120">Kode</th>
                        <th width="180">Klasifikasi Surat</th>
                        <th>Keterangan</th>
                        <th width="150"> Pembuat</th>
                        <th class="text-center" width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($agendas)): ?>
                        <?php $no = $pagination->getOffset() + 1; ?>
                        <?php foreach($agendas as $agenda): ?>
                            <tr>
                                <td class="text-center">
                                    <?= $no++ ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(date('d-m-Y', strtotime($agenda['agenda_date']))) ?>
                                </td>

                                <td class="text-center">
                                    <?= htmlspecialchars((string) $agenda['agenda_number']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($agenda['kode']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($agenda['classification_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($agenda['description']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($agenda['nama_lengkap']) ?>
                                </td>

                                <td class="text-center">
                                    <a href="agenda.php?page=agenda-edit&id=<?= (int)$agenda['id'] ?>" class="btn btn-warning btn-sm" title="Update">
                                        <i class="btn bi-pencil-square"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td class="text-center text-mute py-4" colspan="8">
                                    Data nomor agenda tidak ditemukan
                                </td>
                            </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <!-- End tabel no agenda -->
    </div>
    <!-- End Card Body -->

    <!-- Start Card Footer -->
    <div clsass="card-footer clearfix">
        <?php require __DIR__ . '/../layouts/partials/pagination.php'; ?>
    </div>
    <!-- End Card Footer -->
</div>