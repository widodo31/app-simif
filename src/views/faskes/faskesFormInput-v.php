<?php
declare(strict_types=1);
?>

<div class="card">
    <!-- Start Card header -->
     <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                Form Input Fasilitas Kesehatan 
            </h5>
        </div>
     </div>
    <!-- End Card header -->

    <!-- Start Card body -->
     <div class="card-body">
        <form action="faskes.php?page=create" method="post">
            <div class="mb-0">
                <label for="kode" class="form-label">
                    Kode Faskes
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="kode" maxlength="5" required id="kode" placeholder="Masukkan kode faskes" class="form-control" >
            </div>

            <div class="mb-0">
                <label for="nama" class="form-label">
                    Nama Faskes
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama" maxlength="50" required id="nama" placeholder="Masukkan nama faskes"  class="form-control">
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="faskes.php" class="btn btn-secondary">
                    <i class="bi bi-arrow left me-1"></i>
                    Kembali
                </a>

                <button type="reset" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow counter-clockwise me-1"></i>
                    Reset
                </button>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Save
                </button>
            </div>
        </form>
     </div>

    <!-- End Card body -->
</div>