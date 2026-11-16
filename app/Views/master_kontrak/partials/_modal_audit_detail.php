<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL COMPONENT: DETAIL AUDIT KONTRAK (READ-ONLY & AUDIT-LOCKED)     -->
<!-- Menyajikan snapshot resmi nilai kontrak, riwayat ODR, & alasan arsip -->
<!-- ══════════════════════════════════════════════════════════════════════ -->

<div id="modalAuditDetail" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalAuditDetail()">
    <div class="mk-modal-dialog w-full max-w-3xl max-h-[90vh] text-left flex flex-col overflow-hidden shadow-2xl relative" onclick="event.stopPropagation()">
        
        <!-- Header Modal -->
        <div class="p-5 border-b mk-divider flex items-center justify-between shrink-0 bg-slate-50/70 dark:bg-white/[0.03]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-500 border border-amber-500/20 flex items-center justify-center text-lg font-bold shrink-0">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-base font-bold font-mono text-slate-900 dark:text-white" id="auditModalTitle">
                            Snapshot Audit: CTR-...
                        </h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-slate-700">
                            <i class="fa-solid fa-lock text-[9px] mr-1"></i>TERKUNCI / ARSIP AUDIT
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" id="auditModalSubTitle">
                        Data historis operasional &amp; komersial terlindungi dari perubahan
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeModalAuditDetail()" class="w-8 h-8 rounded-lg mk-btn-sec flex items-center justify-center text-xs mk-muted hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Body Modal (Scrollable) -->
        <div class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-5" id="auditModalBody">
            <div class="text-center py-12 text-xs font-mono text-slate-400">
                <i class="fa-solid fa-circle-notch fa-spin text-lg text-amber-500 block mb-2"></i>
                Memuat snapshot data audit...
            </div>
        </div>

        <!-- Footer -->
        <div class="p-4 border-t mk-divider flex items-center justify-between shrink-0 bg-slate-50/50 dark:bg-white/[0.02]">
            <div id="auditModalRestoreContainer">
                <!-- Tombol Pulihkan dinamis -->
            </div>
            <button type="button" onclick="closeModalAuditDetail()" class="mk-btn-sec h-9 px-4 text-xs font-semibold rounded-xl cursor-pointer">
                Tutup Dokumen
            </button>
        </div>

    </div>
</div>

<script>
async function openModalAuditDetail(kontrakId) {
    if (typeof ensureModalsOnBody === 'function') ensureModalsOnBody();
    const modal = document.getElementById('modalAuditDetail');
    const body  = document.getElementById('auditModalBody');
    if (!modal) return;

    modal.classList.remove('hidden');
    if (typeof lockBackgroundScroll === 'function') lockBackgroundScroll();
    body.innerHTML = `
        <div class="text-center py-12 text-xs font-mono text-slate-400">
            <i class="fa-solid fa-circle-notch fa-spin text-lg text-amber-500 block mb-2"></i>
            Mengambil snapshot data audit kontrak...
        </div>
    `;

    try {
        const res = await fetch(`<?= base_url('master-kontrak/audit-detail') ?>/${kontrakId}`);
        const json = await res.json();
        if (json.status !== 'success') {
            body.innerHTML = '<div class="text-center py-6 text-xs text-rose-500 font-mono">Gagal memuat snapshot data audit.</div>';
            return;
        }

        const k = json.data;
        document.getElementById('auditModalTitle').textContent = `Snapshot Audit: ${k.nomor_kontrak}`;
        document.getElementById('auditModalSubTitle').textContent = `${k.nama_kontrak} • ${k.klien}`;

        // Render Tombol Pulihkan
        const restoreContainer = document.getElementById('auditModalRestoreContainer');
        restoreContainer.innerHTML = `
            <button type="button" 
                    onclick="konfirmasiPulihkanKontrak(${k.id}, '${k.nomor_kontrak}')" 
                    class="h-9 px-3.5 rounded-xl border border-blue-200 dark:border-blue-500/30 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-500/10 font-bold text-xs flex items-center gap-1.5 transition cursor-pointer">
                <i class="fa-solid fa-rotate-left text-xs"></i>
                <span>Pulihkan ke Status Aktif</span>
            </button>
        `;

        // Render Rigs List
        const rigsHtml = (k.rigs || []).map(r => `
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider flex items-center justify-between text-xs font-mono">
                <div>
                    <strong class="text-slate-900 dark:text-white">${r.kode_rig}</strong>
                    <span class="text-slate-500 dark:text-slate-400 block text-[11px]">${r.nama_rig}</span>
                </div>
                <div class="text-right">
                    <span class="text-emerald-600 dark:text-emerald-400 font-bold tabular-nums">Rp ${new Intl.NumberFormat('id-ID').format(r.odr)}</span>
                    <span class="text-[10px] text-slate-400 block font-normal">ODR Terakhir</span>
                </div>
            </div>
        `).join('') || '<div class="text-xs text-slate-400 p-3 italic">Tidak ada armada rig terhubung saat aktif.</div>';

        // Render History Logs
        const historyRows = (k.history || []).map(h => `
            <tr class="border-b mk-divider text-[11px] font-mono hover:bg-slate-50 dark:hover:bg-white/[0.02]">
                <td class="py-2.5 px-3 text-slate-500 dark:text-slate-400 whitespace-nowrap">${h.created_at}</td>
                <td class="py-2.5 px-3 whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded text-[9.5px] font-bold font-mono bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                        ${h.tipe_perubahan}
                    </span>
                </td>
                <td class="py-2.5 px-3 text-emerald-600 dark:text-emerald-400 font-semibold tabular-nums whitespace-nowrap">${h.nilai_baru || '-'}</td>
                <td class="py-2.5 px-3 text-slate-700 dark:text-slate-300 max-w-xs truncate" title="${h.keterangan || h.judul}">${h.keterangan || h.judul}</td>
                <td class="py-2.5 px-3 text-slate-500 text-[10px] whitespace-nowrap">${h.operator_nama || h.username || 'Sistem'}</td>
            </tr>
        `).join('') || '<tr><td colspan="5" class="p-4 text-center text-xs text-slate-400 font-mono italic">Belum ada riwayat aktivitas tercatat.</td></tr>';

        body.innerHTML = `
            <!-- Banner Status Pengarsipan -->
            <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/20 border border-amber-200/80 dark:border-amber-500/30 text-amber-900 dark:text-amber-200 space-y-2">
                <div class="flex items-center justify-between text-xs font-mono font-bold">
                    <span class="flex items-center gap-2">
                        <i class="fa-solid fa-box-archive text-amber-500"></i>
                        <span>CATATAN PENGARSIPAN RESMI</span>
                    </span>
                    <span class="text-[11px] text-amber-700 dark:text-amber-300 font-normal">
                        Tanggal: <strong>${k.archived_at || '-'}</strong>
                    </span>
                </div>
                <div class="text-xs bg-white/70 dark:bg-slate-900/60 p-2.5 rounded-lg border border-amber-200/50 dark:border-amber-500/20">
                    <span class="text-slate-500 dark:text-slate-400 block text-[10px] uppercase font-mono font-semibold">Alasan / Keterangan Arsip:</span>
                    <p class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5">${k.archive_reason || 'Masa berlaku kontrak telah berakhir (Auto-Archive)'}</p>
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5 font-mono">
                    <i class="fa-solid fa-user-shield text-[10px]"></i>
                    <span>Diarsipkan oleh: <strong>${k.archived_by_name || 'Sistem Auto-Archive'}</strong></span>
                </div>
            </div>

            <!-- Parameter Finansial & Operasional Kontrak -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs font-mono">
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider">
                    <span class="text-[10px] uppercase text-slate-400 block font-semibold">Nilai Kontrak (Pagu)</span>
                    <strong class="text-sm font-bold text-slate-900 dark:text-white tabular-nums">${k.nilai_kontrak_formatted}</strong>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider">
                    <span class="text-[10px] uppercase text-slate-400 block font-semibold">Klien / Operator</span>
                    <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 truncate block">${k.klien}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider">
                    <span class="text-[10px] uppercase text-slate-400 block font-semibold">Periode Berlaku</span>
                    <span class="text-[11px] text-slate-700 dark:text-slate-300 block font-semibold">${k.tanggal_mulai} s/d ${k.tanggal_selesai}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider">
                    <span class="text-[10px] uppercase text-slate-400 block font-semibold">Total Durasi</span>
                    <strong class="text-sm font-bold text-slate-900 dark:text-white tabular-nums">${k.durasi_total} Hari</strong>
                </div>
            </div>

            <!-- Daftar Rig Terakhir yang Pernah Beroperasi -->
            <div class="space-y-2">
                <h4 class="text-xs font-mono font-bold uppercase text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                    <i class="fa-solid fa-oil-well text-blue-500"></i>
                    <span>Armada Rig yang Terpasang (${(k.rigs || []).length} Unit):</span>
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    ${rigsHtml}
                </div>
            </div>

            <!-- Histori Lengkap Addendum & Perubahan Kontrak -->
            <div class="space-y-2 pt-2 border-t mk-divider">
                <h4 class="text-xs font-mono font-bold uppercase text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                    <i class="fa-solid fa-clock-rotate-left text-amber-500"></i>
                    <span>Rekam Jejak Kronologis Addendum &amp; Perubahan Kontrak Ini:</span>
                </h4>
                <div class="overflow-x-auto rounded-xl border mk-divider max-h-56 overflow-y-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-100/70 dark:bg-white/[0.04] text-slate-500 dark:text-slate-400 font-mono text-[10px] uppercase border-b mk-divider sticky top-0 bg-white dark:bg-[#0c1018]">
                            <tr>
                                <th class="py-2 px-3">Waktu</th>
                                <th class="py-2 px-3">Jenis Aksi</th>
                                <th class="py-2 px-3">Nilai Baru</th>
                                <th class="py-2 px-3">Keterangan</th>
                                <th class="py-2 px-3">Operator</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y mk-divider">
                            ${historyRows}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    } catch (e) {
        body.innerHTML = '<div class="text-center py-6 text-xs text-rose-500 font-mono">Gagal memproses snapshot data audit.</div>';
    }
}

function closeModalAuditDetail() {
    const modal = document.getElementById('modalAuditDetail');
    if (!modal) return;
    modal.classList.add('hidden');
    if (typeof unlockBackgroundScroll === 'function') unlockBackgroundScroll();
}
</script>
