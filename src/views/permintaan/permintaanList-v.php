<?php
declare(strict_types=1);

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$statusOptions = [
    'Permintaan',
    'Mulai Penyiapan',
    'Selesai Penyiapan',
    'Serah Terima ke Faskes'
];
?>
<div class="card border-0 shadow-sm">
    <!-- Start Card Header -->
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Daftar Permintaan Obat</h5>
            <a href="permintaan.php?page=create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah
            </a>
        </div>
    </div>
    <!-- End Card Header -->

    <!-- Start Card Body -->
    <div class="card-body">
        <!-- Pencarian dan filter -->
        <form action="permintaan.php" method="get" class="mb-4">
            <input type="hidden" name="page" value="permintaan">
            <div class="row g-3 align-items-end">
                <!-- Pencarian -->
                <div class="col-md-5">
                    <label for="keyword" class="form-label">Pencarian</label>
                    <input 
                        type="text" 
                        name="keyword" 
                        id="keyword" 
                        placeholder="Cari ID, Nama faskes atau petugas..." 
                        value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                        class="form-control">
                </div>

                <!-- Filter Bulan -->
                <div class="col-md-3">
                    <label for="bulan" class="form-label">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select">
                        <option value="0">Semua Bulan</option>
                        <?php
                            foreach($namaBulan as $nomor => $nama):
                        ?>
                                <option value="<?= $nomor ?>" <?= $bulan === $nomor ? 'selected' : '' ?>>
                                    <?= $nama ?>
                                </option>
                            <?php endforeach; ?>
                        
                    </select>
                </div>

                <!-- FIlter Tahun -->
                <div class="col-md-2">
                    <label for="tahun" class="form-label">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select">
                        <option value="0">Semua Tahun</option>
                        <option value="2026" <?= $tahun === 2026 ? 'selected' : '' ?>>2026</option>
                        <option value="2027" <?= $tahun === 2027 ? 'selected' : '' ?>>2027</option>
                    </select>
                </div>

                <!-- TOombol -->
                 <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="permintaan.php" class="btn btn-outline-secondary" title="Reset">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                 </div>
            </div>
        </form>
        
        <!-- Flash Message Success -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <h5><?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php  endif; ?>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Faskes</th>
                        <th>Keterangan</th>
                        <th>Diminta Oleh</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th class="text-center">Checker</th>
                        <th>Petugas Gudang</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(empty($permintaanAll)): ?>
                        <tr>
                            <td class="text-center text-muted py-4" colspan="10">
                                Belum ada data permintaan
                            </td>
                        </tr>
                    <?php 
                        else :
                            $no = 1;
                            foreach($permintaanAll as $row):
                    ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center">
                                    <span class="badge text-bg-success">
                                        <?= (int) $row['id']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?= htmlspecialchars(
                                        date('d-m-Y H:i', strtotime($row['waktu_permintaan'])),
                                        ENT_QUOTES, 'UTF-8'
                                    ) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['nama_faskes'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['keterangan_permintaan'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['diminta_oleh'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['jenis_permintaan'], ENT_QUOTES, 'UTF-8')  ?>
                                </td>
                                <td>
                                    <?php
                                    $status = $row['status'];
                                    if(in_array($status,['Dibatalkan', 'Serah Terima ke Faskes'], true)):
                                        $badgeClass = $status === 'Dibatalkan'
                                            ? 'text-bg-danger'
                                            : 'text-bg-success';
                                    ?>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php else : ?>

                                    <select 
                                        class="form-select form-select-sm status-permintaan"
                                        data-id="<?= (int)$row['id'] ?>"
                                        data-status-awal="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                        <?php 
                                            $optionsTampil = $status === 'Checker' 
                                                ? ['Checker', 'Serah Terima ke Faskes']
                                                : $statusOptions;
                                            foreach($optionsTampil as $option): ?>
                                           
                                            <option 
                                                value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"
                                                <?= $status === $option ? 'selected' : '' ?>
                                            >
                                            <?= htmlspecialchars($option,ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($row['checker_selesai']): ?>
                                        <i class="bi bi-check-square-fill text-success"
                                        title="Checker sudah dilakukan"></i>
                                    <?php else: ?>
                                        <i class="bi bi-square text-muted"
                                        title="Checker belum dilakukan"></i>
                                    <?php endif; ?>
                                </td>
                                <td class="petugas-gudang">
                                    <?= htmlspecialchars($row['petugas_terakhir'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="text-center kolom-aksi">
                                    <!-- Detail -->
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary btn-detail-permintaan"
                                        data-id="<?= (int) $row['id'] ?>"
                                        title="Detail Permintaan">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <!-- Edit -->
                                    <?php if(in_array($status, ['Permintaan', 'Mulai Penyiapan', 'Selesai Penyiapan'], true)): ?>
                                        <a 
                                            href="permintaan.php?page=edit&id=<?= (int)$row['id'] ?>" 
                                            class="btn btn-sm btn-outline-warning"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    <?php endif ?>

                                    <!-- Batalkan -->
                                    <?php if ($status === 'Selesai Penyiapan'): ?>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-success btn-checker-permintaan"
                                            data-id="<?= (int) $row['id'] ?>"
                                            title="Proses Checker">
                                            <i class="bi bi-clipboard-check"></i>
                                        </button>
                                    <?php endif; ?>

                                    <!-- Batalkan -->
                                    <?php if(in_array($status, ['Permintaan', 'Mulai Penyiapan', 'Selesai Penyiapan', 'Checker'], true)): ?>
                                        <button 
                                        type="button" 
                                        class="btn btn-outline-danger btn-batal-permintaan"
                                        data-id="<?= (int)$row['id'] ?>"
                                        title="Batalkan Permintaan">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach;?>
                    <?php endif; ?>


                </tbody>

            </table>
        </div>

    </div>
    <!-- End Card body -->

    <!-- Start Card Footer -->
    <div class="card-footer clearfix">
        <?php require __DIR__ . '/../layouts/partials/pagination.php'; ?>
    </div>
    <!-- End Card Footer -->
</div>

<!-- Modal pembatalan permintaan -->
<div class="modal fade" id="modalBatalPermintaan" tabindex="-1"
    aria-labelledby="modalBatalPermintaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalBatalPermintaanLabel">
                    Pembatalan Permintaan Obat
                </h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p>
                    Apakah anda yakin ingin membatalkan permintaan ini?
                </p>

                <input type="hidden" id="batalPermintaanId">

                <div class="mb-3">
                    <label for="alasanPembatalan" class="form-label">
                        Alasan Pembatalan
                    </label>

                    <textarea 
                    class="form-control" 
                    id="alasanPembatalan"
                    rows="4"
                    placeholder="Masukkan alasan pembatalan..."
                    required></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                data-bs-dismiss="modal">Kembali</button>

                <button type="button" class="btn btn-danger" id="btnKonfirmasiBatal">
                    <i class="bi bi-x-circle me-1"></i>
                    Konfirmasi Pembatalan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Checker Permintaan -->
<div class="modal fade" id="modalCheckerPermintaan" tabindex="-1"
    aria-labelledby="modalCheckerPermintaanLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalCheckerPermintaanLabel">
                    Checker Permintaan Obat
                </h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="checkerPermintaanId">

                <div class="mb-3">
                    <label for="checkerGudang" class="form-label">
                        Checker Tim Gudang
                    </label>

                    <select class="form-select" id="checkerGudang">
                        <option value="">Pilih Checker Gudang</option>

                        <?php foreach ($usersChecker as $user): ?>
                            <option value="<?= (int) $user['id'] ?>">
                                <?= htmlspecialchars($user['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="checkerPermintaan" class="form-label">
                        Checker Tim Permintaan
                    </label>

                    <select class="form-select" id="checkerPermintaan">
                        <option value="">Pilih Checker Tim Permintaan</option>

                        <?php foreach ($usersChecker as $user): ?>
                            <option value="<?= (int) $user['id'] ?>">
                                <?= htmlspecialchars($user['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="alert alert-info mb-0">
                    Kedua Checker wajib dipilih dan harus merupakan dua orang berbeda.
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Kembali
                </button>

                <button type="button" class="btn btn-success" id="btnKonfirmasiChecker">
                    <i class="bi bi-check-circle me-1"></i>
                    Konfirmasi Checker
                </button>
            </div>

        </div>
    </div>
</div>


<!-- Modal Detail Permintaan -->
<div class="modal fade" id="modalDetailPermintaan" tabindex="-1"
    aria-labelledby="modalDetailPermintaanLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalDetailPermintaanLabel">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Detail Permintaan Obat
                </h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <!-- Informasi Utama -->
                <h6 class="fw-bold mb-3">Informasi Permintaan</h6>

                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">ID Permintaan</small>
                        <div id="detailId">-</div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Tanggal Permintaan</small>
                        <div id="detailWaktu">-</div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Faskes</small>
                        <div id="detailFaskes">-</div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Diminta Oleh</small>
                        <div id="detailPeminta">-</div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Jenis Permintaan</small>
                        <div id="detailJenis">-</div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <small class="text-muted">Status Terkini</small>
                        <div id="detailStatus">-</div>
                    </div>

                    <div class="col-12 mb-2">
                        <small class="text-muted">Keterangan</small>
                        <div id="detailKeterangan">-</div>
                    </div>
                </div>

                <hr>

                <!-- Riwayat Status -->
                <h6 class="fw-bold mb-3">Riwayat Proses Permintaan</h6>

                <div id="detailRiwayat">
                    <p class="text-muted text-center">Belum ada riwayat.</p>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>


