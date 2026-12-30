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
            placeholder: 'Cari disini...',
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

    // Update status permntaan menggunakan fetch api
    document.querySelectorAll('.status-permintaan').forEach((element) =>{
        element.addEventListener('change', async function(){
            const select = this;
            const id = select.dataset.id;
            const statusAwal = select.dataset.statusAwal;
            const statusBaru = select.value;

            // konfirmasi perubahan status
            const konfirmasi = confirm(
                `Apakah anda yakin ingin mengubah status menjadi "${statusBaru}"?`
            );
            if(!konfirmasi){
                select.value = statusAwal;
                return;
            }

            //Mencegah perubahan berulang selama proses berlangsung
            select.disabled = true;
            const formData = new FormData();
            formData.append('id', id);
            formData.append('status', statusBaru);

            try{
                const response = await fetch(
                    'permintaan.php?page=update-status',
                    {
                        method: 'POST',
                        body: formData
                    }
                );
                const result = await response.json();
                if(!response.ok || !result.success){
                    throw new Error(result.message || 'Gagal memperbarui status');
                }                

                // Ambil elemen baris tabel terlebih dahulu
                const row = select.closest('tr');
                const kolomPetugas = row.querySelector('.petugas-gudang');
                const kolomAksi = row.querySelector('.kolom-aksi');
                // SImpan status baru sebagai status awal
                select.dataset.statusAwal = statusBaru;
                if (statusBaru === 'Serah Terima ke Faskes') {
                    const badge = document.createElement('span');

                    badge.className = 'badge text-bg-success';
                    badge.textContent = statusBaru;

                    select.replaceWith(badge);

                    const tombolBatal = kolomAksi.querySelector('.btn-batal-permintaan');

                    if (tombolBatal) {
                        tombolBatal.remove();
                    }
                }

                if(
                    statusBaru === 'Mulai Penyiapan' ||
                    statusBaru === 'Selesai Penyiapan'
                ){
                    kolomPetugas.textContent = result.petugasNama;
                }

                // Memperbarui tombol Checker
                if (statusBaru === 'Selesai Penyiapan') {
                    if (!kolomAksi.querySelector('.btn-checker-permintaan')) {
                        const tombolChecker = document.createElement('button');

                        tombolChecker.type = 'button';
                        tombolChecker.className = 'btn btn-sm btn-outline-success btn-checker-permintaan';
                        tombolChecker.dataset.id = id;
                        tombolChecker.title = 'Proses Checker';
                        tombolChecker.innerHTML = '<i class="bi bi-clipboard-check"></i>';

                        kolomAksi.insertBefore(
                            tombolChecker,
                            kolomAksi.querySelector('.btn-batal-permintaan')
                        );
                    }
                }

                alert(result.message);
            }catch(error){
                // Kembalikan dropdown ke status sebelumnya
                select.value = statusAwal;
                alert(error.message);
            }finally{
                select.disabled = false;
            }
        });
    });

    // Modal Pembatalan Permintaan
    const modalBatalElement = document.getElementById('modalBatalPermintaan');
    if(modalBatalElement){
        const modalBatal = new bootstrap.Modal(modalBatalElement);
        document.querySelectorAll('.btn-batal-permintaan').forEach((button) =>{
            button.addEventListener('click', function(){
                const id = this.dataset.id;
                document.getElementById('batalPermintaanId').value = id;
                document.getElementById('alasanPembatalan').value = '';
                modalBatal.show();
            });
        });
    }

    // Konfirmasi tombol modal
    const btnKonfirmasiBatal = document.getElementById('btnKonfirmasiBatal');
    if(btnKonfirmasiBatal){
        btnKonfirmasiBatal.addEventListener('click', function(){
            const id = document.getElementById('batalPermintaanId').value;
            const alasan = document.getElementById('alasanPembatalan').value.trim();

            if(alasan === ''){
                alert('Alasan pembatalan wajib diisi');
                return;
            }

            const formData = new FormData();
            formData.append('id', id);
            formData.append('alasan', alasan);

            console.log('ID yang dibatalkan: ', id);
            console.log('ALasan pembatalan : ', alasan );

            fetch('permintaan.php?page=cancel', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                console.log(result);
                if(!result.success){
                    alert(result.message);
                    return;
                }
                // tutup modal pembatalan
                const modalElement = document.getElementById('modalBatalPermintaan');
                const modalInstance = bootstrap.Modal.getInstance(modalElement);

                if(modalInstance){
                    modalInstance.hide();
                }
                //memuat ulang halaman
                window.location.reload();
            })           
            
            .catch(error =>{
                console.error('Terjadi kesalahan: ',error);
            });
        });
    }

    // Modal Checker Permintaan
    const modalCheckerElement = document.getElementById('modalCheckerPermintaan');

    if (modalCheckerElement) {
        const modalChecker = new bootstrap.Modal(modalCheckerElement);

        document.addEventListener('click', function(event) {
            if (!(event.target instanceof Element)) {
                return;
            }
            const button = event.target.closest('.btn-checker-permintaan');

            if (!button) {
                return;
            }

            const id = button.dataset.id;

            document.getElementById('checkerPermintaanId').value = id;
            document.getElementById('checkerGudang').value = '';
            document.getElementById('checkerPermintaan').value = '';

            modalChecker.show();
        });
    }

    // Konfirmasi Checker
    const btnKonfirmasiChecker = document.getElementById('btnKonfirmasiChecker');

    if (btnKonfirmasiChecker) {
        btnKonfirmasiChecker.addEventListener('click', async function () {

            const id = document.getElementById('checkerPermintaanId').value;
            const checkerGudangId = document.getElementById('checkerGudang').value;
            const checkerPermintaanId = document.getElementById('checkerPermintaan').value;

            if (checkerGudangId === '' || checkerPermintaanId === '') {
                alert('Kedua petugas Checker wajib dipilih');
                return;
            }

            if (checkerGudangId === checkerPermintaanId) {
                alert('Checker Gudang dan Checker Tim Permintaan harus orang yang berbeda');
                return;
            }

            const formData = new FormData();
            formData.append('id', id);
            formData.append('checker_gudang_id', checkerGudangId);
            formData.append('checker_permintaan_id', checkerPermintaanId);

            btnKonfirmasiChecker.disabled = true;

            try {
                const response = await fetch('permintaan.php?page=checker', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal menyimpan Checker');
                }

                alert(result.message);

                const modalInstance = bootstrap.Modal.getInstance(modalCheckerElement);

                if (modalInstance) {
                    modalInstance.hide();
                }

                window.location.reload();

            } catch (error) {
                alert(error.message);

            } finally {
                btnKonfirmasiChecker.disabled = false;
            }
        });
    }


// Modal Detail Permintaan
const modalDetailElement = document.getElementById('modalDetailPermintaan');

if (modalDetailElement) {
    const modalDetail = new bootstrap.Modal(modalDetailElement);

    document.addEventListener('click', async function(event) {
        if (!(event.target instanceof Element)) {
            return;
        }

        const button = event.target.closest('.btn-detail-permintaan');

        if (!button) {
            return;
        }

        const id = button.dataset.id;

        // Tampilkan modal
        modalDetail.show();

        // Tampilkan loading sementara
        document.getElementById('detailRiwayat').textContent =
            'Memuat riwayat permintaan...';

        try {
            const response = await fetch(
                `permintaan.php?page=detail&id=${encodeURIComponent(id)}`
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Gagal mengambil detail permintaan');
            }

            const detail = result.detail;

            document.getElementById('detailId').textContent = detail.id;
            document.getElementById('detailWaktu').textContent = detail.waktu_permintaan;
            document.getElementById('detailFaskes').textContent = detail.nama_faskes;
            document.getElementById('detailPeminta').textContent = detail.diminta_oleh;
            document.getElementById('detailJenis').textContent = detail.jenis_permintaan;
            document.getElementById('detailStatus').textContent = detail.status;
            document.getElementById('detailKeterangan').textContent = detail.keterangan_permintaan;

            // Menampilkan riwayat status

            const riwayat = result.riwayat || [];
            const checker = result.checker;

            // Daftar status yang selalu ditampilkan
            const daftarStatus = [
                'Permintaan',
                'Mulai Penyiapan',
                'Selesai Penyiapan',
                'Checker',
                'Serah Terima ke Faskes',
                'Dibatalkan'
            ];

            const containerRiwayat = document.getElementById('detailRiwayat');
            containerRiwayat.replaceChildren();

            daftarStatus.forEach((status) => {

                const dataStatus = riwayat.find(
                    (item) => item.status === status
                );

                const item = document.createElement('div');
                item.className = 'border-start border-3 ps-3 pb-3 ms-2';

                const judul = document.createElement('h6');
                judul.className = 'fw-bold mb-2';
                judul.textContent = status;

                item.appendChild(judul);

                if (status === 'Checker') {

                    const namaGudang = checker?.checker_gudang || '-';
                    const namaPermintaan = checker?.checker_permintaan || '-';
                    const waktu = checker?.waktu_checker || '-';

                    const informasi = document.createElement('div');
                    informasi.className = 'small text-muted';

                    informasi.textContent =
                        `Checker Tim Gudang: ${namaGudang}`;

                    item.appendChild(informasi);

                    const informasiPermintaan = document.createElement('div');
                    informasiPermintaan.className = 'small text-muted';

                    informasiPermintaan.textContent =
                        `Checker Tim Permintaan: ${namaPermintaan}`;

                    item.appendChild(informasiPermintaan);

                    const waktuChecker = document.createElement('div');
                    waktuChecker.className = 'small text-muted';

                    waktuChecker.textContent = `Waktu: ${waktu}`;

                    item.appendChild(waktuChecker);

                } else {

                    const namaPetugas = document.createElement('div');
                    namaPetugas.className = 'small text-muted';

                    namaPetugas.textContent =
                        `Petugas: ${dataStatus?.nama_petugas || '-'}`;

                    item.appendChild(namaPetugas);

                    const waktu = document.createElement('div');
                    waktu.className = 'small text-muted';

                    waktu.textContent =
                        `Waktu: ${dataStatus?.waktu || '-'}`;

                    item.appendChild(waktu);

                    if (status === 'Dibatalkan') {
                        const alasan = document.createElement('div');
                        alasan.className = 'small text-muted';

                        alasan.textContent =
                            `Alasan: ${dataStatus?.alasan_pembatalan || '-'}`;

                        item.appendChild(alasan);
                    }
                }

                containerRiwayat.appendChild(item);
            });


        } catch (error) {
            document.getElementById('detailRiwayat').textContent = error.message;
        }
    });
}

</script>