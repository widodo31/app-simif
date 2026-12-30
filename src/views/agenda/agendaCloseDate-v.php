<?php
declare(strict_types=1);
// Mengambil pesan dari session
$agendaErrors = $_SESSION['agenda_errors'] ?? [];
$agendaSuccess = $_SESSION['agenda_success'] ?? null;

//mengambil session setelah pesan diambil
unset($_SESSION['agenda_errors']);
unset($_SESSION['agenda_success']);
?>
<div class="row">
    <div class="col-12">
        <!-- Start Card -->
        <div class="card card-warning card-outline">

            <!-- Start Card Header -->
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1">
                            <i class="bi bi-calendar-check me-2"></i>
                            Penutupan Tanggal Agenda
                        </h5>
                        <small class="text-muted">
                            Pengaturan alokasi nomor agenda harian
                        </small>
                    </div>

                    <span class="badge text-bg-warning">
                        Menunggu Penutupan
                    </span>
                </div>
            </div>

            <!-- End Card Header -->

            <!-- Start Card Body -->
            <div class="card-body">
                
                <!-- Notifikasi errors -->
                 <?php if(!empty($agendaErrors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi Kesalahan</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach($agendaErrors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Notifikasi success -->
                <?php if(!empty($agendaSuccess)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Berhasil</strong>
                        <?= htmlspecialchars($agendaSuccess) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($sequence === null): ?>
                    <div class="alert alert-warning">
                        Tidak ditemukan tanggal agenda aktif
                    </div>

                    <?php else: ?>
                    <form action="agenda.php?page=close-date" method="post">
                            
                        
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">
                                Informasi Sequence Aktif
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded border">
                                        <small class="text-muted">
                                            Tanggal Agenda
                                        </small>
                                        <h5 class="fw-bold mb-0">
                                            <?= htmlspecialchars(date('d F Y', strtotime($sequence['agenda_date']))) ?>
                                        </h5>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded border">
                                        <small class="text-muted">
                                            Status Sequence
                                        </small>
                                        <h5 class="fw-bold mb-0">
                                            <span class="badge text-bg-success">
                                                <?= htmlspecialchars($sequence['status']) ?>
                                            </span>
                                        </h5>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded border">
                                        <small class="text-muted">
                                            Nomor Awal
                                        </small>
                                        <h4 class="fw-bold mb-0">
                                            <?= (int) $sequence['start_number'] ?>
                                        </h4>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded border">
                                        <small class="text-muted">
                                            Nomor Digunakan
                                        </small>
                                        <h4 class="fw-bold mb-0">
                                            <?= (int) $sequence['used_count'] ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Start Pengaturan Alokasi -->
                         <div class="mb-4">
                            <h6 class="fw-bold mb-2">
                                Alokasi Nomor Cadangan
                            </h6>

                            <p class="text-muted small">
                                tentukan jumlah nomor cadangan untuk mengantisipasi nomor agenda susulan pada tanggal ini
                            </p>

                            <label for="active_date" class="form-label">
                                Tanggal Aktif Berikutnya
                            </label>
                            <input type="date" name="active_date" id="active_date" class="form-control" required>
                            <p><small class="text-muted">
                                Pilih tanggal operasional berikutnya.
                                Tanggal non operasional dapat dilewati
                            </small></p>

                            
                            <label class="form-label">
                                Jumlah Nomor Cadangan
                            </label>
                            <input type="number" step="1" required id="reserved_count" name="reserved_count" class="form-control" min="0" value="0" placeholder="masukkan jumlah nomor cadangan">

                            <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                    <div class="p-3 bg-light border rounded">
                                        <small class="text-muted">Nomor Akhir tanggal ini</small>
                                        <h4 class="fw-bold mb-0" id="end_number">-</h4>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-3 bg-light border rounded">
                                        <small class="text-muted">Nomor Awal tanggal berikutnya</small>
                                        <h4 class="fw-bold mb-0" id="next_start_number">-</h4>
                                    </div>
                                </div>
                            </div>

                            <small class="text-muted">
                                Nilai dapat ditentukan mulai dari 0
                            </small>
                         </div>

                        <!-- End Pengaturan Alokasi -->

                        <!-- Start Informasi penutupan -->
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Perhatian</strong>
                            Setelah tanggal ditutup, tanggal tersebut tidak dapat dibuka kembali dan alokasi nomor tidak dapat diubah.
                        </div>

                        <!-- End Informasi penutupan -->

                        <!-- Start Tombol -->
                        <div class="d-flex justify-content-end gap-2">

                        <a href="agenda.php?page=index" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-lock me-1"></i>
                            Tutup tanggal
                        </button>
                        </div>

                        <!-- End Tombol -->
                    </form>

                    <script>
                        const reservedInput = document.getElementById('reserved_count');
                        const activeDateInput = document.getElementById('active_date');

                        const startNumber = <?= (int) $sequence['start_number'] ?>;
                        const usedCount = <?= (int) $sequence['used_count'] ?>;
                        const oldDate = <?= json_encode($sequence['agenda_date']) ?>;

                        const endNumberElement = document.getElementById('end_number');
                        const nextStartElement = document.getElementById('next_start_number');

                        function calculateSequence(){
                            const reservedCount = Number(reservedInput.value);
                            const activeDate = activeDateInput.value;

                            if(
                                reservedInput.value === '' ||
                                !Number.isInteger(reservedCount) ||
                                reservedCount < 0 || activeDate === '' || activeDate <= oldDate
                            ){
                                endNumberElement.textContent = '-';
                                nextStartElement.textContent = '-';
                                return;
                            }

                            const endNumber = startNumber + usedCount + reservedCount - 1;

                            const oldYear = oldDate.substring(0,4);
                            const newYear = activeDateInput.value.substring(0,4);
                            const nextStartNumber = oldYear === newYear
                                ? endNumber + 1
                                : 1;

                            endNumberElement.textContent = endNumber;
                            nextStartElement.textContent = nextStartNumber;
                        }

                        if(reservedInput && activeDateInput){
                            reservedInput.addEventListener('input', calculateSequence);
                            activeDateInput.addEventListener('change', calculateSequence);
                            calculateSequence();
                        }
                        
                    </script>
                <?php endif; ?>
            </div>

            <!-- End Card Body -->
        </div>
        <!-- End Card -->
    </div>
</div>

