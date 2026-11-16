<!-- ─── JAVASCRIPT COMPONENT: INVOICING INTERACTIVITY & SWEETALERT2 ─── -->
<script>
// Pipeline Stage Advancement with SweetAlert2 Confirmation
function advancePipelineStage(id, currentStage, rigKode) {
    const nextStageMap = {
        'Prepare to CA': 'Verifikasi CA',
        'Verifikasi CA': 'BAST',
        'BAST': 'SAP',
        'SAP': 'SP3',
        'SP3': 'Finance JKT',
        'Finance JKT': 'Sudah Dibayar'
    };

    const nextStage = nextStageMap[currentStage];
    if (!nextStage) {
        Swal.fire({
            title: 'Tagihan Telah Selesai',
            text: 'Status invoice ini sudah berada di tahap akhir ("Sudah Dibayar").',
            icon: 'info',
            confirmButtonColor: '#3b82f6',
            background: '#0f172a',
            color: '#f8fafc'
        });
        return;
    }

    Swal.fire({
        title: 'Naikkan Tahap Penagihan?',
        html: `Apakah Anda yakin ingin memindahkan invoice <b>${rigKode}</b> dari tahap <br><span class="text-amber-400 font-bold">${currentStage}</span> ke <span class="text-emerald-400 font-bold">${nextStage}</span>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Lanjutkan Tahap',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        background: '#0f172a',
        color: '#f8fafc'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url('invoicing/pipeline/advance') ?>/' + id;
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Hapus Pipeline Tagihan
function hapusPipeline(id) {
    Swal.fire({
        title: 'Hapus Tagihan Pipeline?',
        text: 'Data proses invoice ini akan dihapus secara permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus Data',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        background: '#0f172a',
        color: '#f8fafc'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url('invoicing/pipeline/hapus') ?>/' + id;

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Hapus Provisional Sum Item
function hapusProvSum(id) {
    Swal.fire({
        title: 'Hapus Item Prov. Sum?',
        text: 'Alokasi item provisional sum / work order ini akan dihapus dari sistem.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus Item',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        background: '#0f172a',
        color: '#f8fafc'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url('invoicing/prov-sum/hapus') ?>/' + id;

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Keyboard ESC to Close Modals
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (typeof closeModalTambahPipeline === 'function') closeModalTambahPipeline();
        if (typeof closeModalInputRevenue === 'function') closeModalInputRevenue();
        if (typeof closeModalTambahProvSum === 'function') closeModalTambahProvSum();
        if (typeof closeModalExportInvoicing === 'function') closeModalExportInvoicing();
    }
});
</script>
