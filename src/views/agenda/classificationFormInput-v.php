<?php
declare(strict_types=1);
?>
<div class="row">
    <div class="col-lg-8 col-12">

        <div class="card">

            <!-- Card header -->
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Formulir Klasifikasi Surat
                </h5>
            </div>

            <!-- Card- Body -->
             <div class="card-body">
                <form action="agenda.php?page=create" method="post">

                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            Nama Klasifikasi
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama klasifikasi" maxlength="150" required >
                        <small class="text-secondary">Masukkan nama klasifikasi surat</small>
                    </div>

                    <div class="mb-3">
                        <label for="kode" class="form-label">
                            Kode Surat
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="kode" id="kode" class="form-control" plasceholder="masukkan kode surat" maxlength="50" required>
                        <small class="text-secondary">
                            Masukkan kode klasifikasi
                        </small>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="agenda.php" class="btn btn-secondary">
                            <i class="bi bi-arrow left me-1"></i>
                            Kembali
                        </a>

                        <button type="reset" class="btn btn-outline-secondary">
                            <i class="bi biarrow-counterclockwise me-1"></i>
                            Reset
                        </button>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                        </button>
                    </div>
                </form>
             </div>
        </div>
    </div>
</div>