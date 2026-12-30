<?php
declare(strict_types=1);

// ambill informasi dari objek pagination
$currentPage = $pagination->getCurrentPage();
$totalPages = $pagination->getTotalPages();
$mode = $pagination->getMode();

// Tentukan daftar nomor halaman
$pages = $mode === 'simple'
    ? $pagination->getSimplepages()
    : $pagination->getVisiblePages();

// Tentukan pemisal parameter URL
$separator = str_contains($baseUrl, '?') ? '&' : '?';

// Buat Url dasar untuk navigasi halaman
$pageUrl = $baseUrl . $separator .rawurlencode($pageParam).'=';

// Tidak perlu menampilkan navigasi jika hanya ada satu halaman
if($totalPages <= 1){
    return;
}
?>

<nav aria-label="Navigasi halaman">
    <ul class="pagination justify-content-end">


        <!-- Tombol previous -->
         <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
            <?php if($currentPage > 1) : ?>
            <a href="<?= htmlspecialchars($pageUrl . ($currentPage - 1), ENT_QUOTES, 'UTF-8') ?>" class="page-link">
                Previous
            </a>
            <?php else: ?>
                <span class="page-link">Previous</span>
            <?php endif; ?>
         </li>

         <!-- Nomor Halaman -->
          <?php foreach($pages as $page) : ?>
                <?php if($page === '...'): ?>
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                <?php else : ?>
                    <li class="page-item <?= $page === $currentPage ? 'active' : '' ?>">
                        <a href="<?= htmlspecialchars($pageUrl . $page, ENT_QUOTES, 'UTF-8') ?>" class="page-link">
                            <?= $page ?>
                        </a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>

        <!-- Tombol Next -->
        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
            <?php if($currentPage < $totalPages): ?>
                <a href="<?= htmlspecialchars($pageUrl. ($currentPage + 1), ENT_QUOTES, 'UTF-8') ?>" class="page-link">
                    Next
                </a>
            <?php else : ?>
                <span class="page-link">Next</span>
            <?php endif; ?>
        </li>
    </ul>
</nav>