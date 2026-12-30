<?php
declare(strict_types=1);
?>
<script src="/assets/js/bootstrap.bundle.min.js"></script>
<script src="/assets/vendor/adminlte/js/adminlte.min.js"></script>

<!-- Java Script Tom Select -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>
    document.querySelectorAll('.searchable-select').forEach((element) => {
        new TomSelect(element, {
            create: false,
            placeholder: 'Cari kode atau nama klasifikasi...',
            maxOptions: null
        });
    });

    document.addEventListener('DOMContentLoaded', function(){
        const modalElement = document.getElementById('agendaSuccessModal');

        if(modalElement){
            const agendaModal = new bootstrap.Modal(modalElement);
            agendaModal.show();
        }
    });
</script>