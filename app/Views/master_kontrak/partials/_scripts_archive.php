<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- SCRIPT COMPONENT: SWEETALERT2 ARCHIVE & RESTORE HANDLERS             -->
<!-- Konfirmasi manual archive (EOC/Alasan) & restore audit-safe          -->
<!-- ══════════════════════════════════════════════════════════════════════ -->

<script>
// Manual Archive dengan Konfirmasi SweetAlert2 & Catatan Alasan
function konfirmasiArsipkanKontrak(kontrakId, nomorKontrak) {
    Swal.fire({
        title: 'Selesaikan & Arsipkan Kontrak?',
        html: `
            <div class="text-left text-xs space-y-3 font-sans">
                <p class="text-slate-300">
                    Kontrak <strong class="text-amber-400 font-mono">${nomorKontrak}</strong> akan dipindahkan ke <b>Tab 3 (Arsip &amp; Riwayat Kontrak)</b>.
                </p>
                <div class="p-2.5 rounded-lg bg-slate-900 border border-slate-700 text-slate-400 text-[11px]">
                    <i class="fa-solid fa-shield-halved text-emerald-400 mr-1"></i>
                    <b>Anti-Data Loss:</b> Data tidak dihapus permanen dan tetap tersimpan utuh untuk audit komersial. Penugasan rig akan diselesaikan secara aman.
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-200">Alasan / Catatan Pengarsipan *</label>
                    <input type="text" id="swalArchiveReason" 
                           placeholder="Contoh: EOC / Digantikan Kontrak Baru / Selesai Lebih Awal"
                           value="EOC (End of Contract)"
                           class="w-full h-10 px-3 rounded-lg bg-slate-950 border border-slate-700 text-white text-xs outline-none focus:border-amber-500">
                </div>
            </div>
        `,
        icon: 'question',
        iconColor: '#f59e0b',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-box-archive mr-1.5"></i> Ya, Selesaikan & Arsipkan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#d97706',
        cancelButtonColor: '#475569',
        background: '#0f172a',
        color: '#f8fafc',
        preConfirm: () => {
            const reason = document.getElementById('swalArchiveReason').value.trim();
            if (!reason) {
                Swal.showValidationMessage('Harap masukkan alasan pengarsipan.');
                return false;
            }
            return reason;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const reason = result.value;
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `<?= base_url('master-kontrak/arsipkan') ?>/${kontrakId}`;

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            const reasonInput = document.createElement('input');
            reasonInput.type = 'hidden';
            reasonInput.name = 'archive_reason';
            reasonInput.value = reason;
            form.appendChild(reasonInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Pulihkan Kontrak dari Arsip ke Status Aktif
function konfirmasiPulihkanKontrak(kontrakId, nomorKontrak) {
    Swal.fire({
        title: 'Pulihkan Kontrak ke Status Aktif?',
        html: `
            <div class="text-left text-xs space-y-2 font-sans text-slate-300">
                <p>
                    Kontrak <strong class="text-blue-400 font-mono">${nomorKontrak}</strong> akan dipulihkan dari arsip dan kembali tampil pada daftar kontrak aktif di <b>Tab 1</b>.
                </p>
                <p class="text-slate-400 text-[11px]">
                    Pastikan jadwal rig tidak beririsan dengan kontrak aktif lain sebelum mengaktifkan kembali.
                </p>
            </div>
        `,
        icon: 'question',
        iconColor: '#3b82f6',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-rotate-left mr-1.5"></i> Ya, Pulihkan Kontrak',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#475569',
        background: '#0f172a',
        color: '#f8fafc'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `<?= base_url('master-kontrak/pulihkan') ?>/${kontrakId}`;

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
</script>
