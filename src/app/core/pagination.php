<?php
declare(strict_types=1);

class Pagination{
    private int $totalData;
    private int $limit;
    private int $currentPage;
    private int $totalPages;
    private int $offset;
    private string $mode;
    private int $range;

    public function __construct(
        int $totalData, 
        int $limit= 10, 
        int $currentPage= 1,
        string $mode = 'smart',
        int $range = 2){
        // validasi nilai
        $this->totalData = max(0, $totalData);
        $this->limit = max(1, $limit);
        
        $this->mode = in_array($mode, ['simple', 'smart'], true) ? $mode : 'smart';
        $this->range = max(1, $range);

        // menghitung jumlah halaman
        $this->totalPages = (int) ceil($this->totalData / $this->limit);

        // Memastikan halaman valid
        $this->currentPage = max(1, $currentPage);
        if($this->totalPages > 0){
            $this->currentPage = min(
                $this->currentPage,
                $this->totalPages
            );
        }else{
            $this->currentPage = 1;
        }

        // Menghitung Offset
        $this->offset = ($this->currentPage - 1) * $this->limit;
    }

    public function getTotalData(): int{
        return $this->totalData;
    }

    public function getLimit(): int{
        return $this->limit;
    }

    public function getCurrentPage(): int{
        return $this->currentPage;
    }

    public function getTotalPages(): int{
        return $this->totalPages;
    }

    public function getOffset(): int{
        return $this->offset;
    }

    public function getVisiblePages(): array{
        
        // halaman pertama dan terakhir
        $start = max(2, $this->currentPage - $this->range);
        $end = min(
            $this->totalPages - 1, 
            $this->currentPage + $this->range);

        // menyiapkan array nomor halaman
        $pages = [];

        // Selalu tampilkan  halaman pertama
        $pages[] = 1;

        //Tambahkan elipsis jika ada halaman yang dilewati
        if($start > 2){
            $pages[] = '...';

        }

        // Tambahkan halmaan disekitar halaman aktif
        for($page = $start; $page <= $end; $page++){
            $pages[] = $page;
        }

        // Tambahkan elipsis jika masih ada halaman yang dilewati
        if($end < $this->totalPages - 1){
            $pages[] = '...';
        }

        // Selalu tampilkan halaman terakhir jka lebih dari satu halaman
        if($this->totalPages > 1){
            $pages[] = $this->totalPages;
        }

        if($this->totalPages <= 0){
            return [];
        }

        return $pages;
    }

    public function getSimplePages(): array{
        if($this->totalPages <= 0){
            return[];
        }
        return range(1, $this->totalPages);
    }

    public function getMode(): string{
        return $this->mode;
    }

    public function getRange(): int{
        return $this->range;
    }
}
?>