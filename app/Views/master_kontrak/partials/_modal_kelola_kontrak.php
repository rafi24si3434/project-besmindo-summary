<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL COMPONENT: KELOLA / DETAIL KONTRAK AKTIF (CLEAN & COMPLETE)    -->
<!-- Memusatkan rincian bobot, armada rig, ubah ODR, perpanjang, & edit    -->
<!-- ══════════════════════════════════════════════════════════════════════ -->

<div id="modalKelolaKontrak" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalKelolaKontrak()">
    <div class="mk-modal-dialog w-full max-w-3xl max-h-[90vh] text-left flex flex-col overflow-hidden shadow-2xl relative" onclick="event.stopPropagation()">
        
        <!-- Header Modal -->
        <div class="p-5 border-b mk-divider flex items-center justify-between shrink-0 bg-slate-50/50 dark:bg-white/[0.02]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-500 border border-blue-500/20 flex items-center justify-center text-lg font-bold shrink-0">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-base font-bold font-mono text-slate-900 dark:text-white" id="kelolaModalNomorKontrak">
                            CTR-...
                        </h3>
                        <span id="kelolaModalStatusBadge" class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold">
                            Aktif
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" id="kelolaModalKlien">
                        Klien: -
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeModalKelolaKontrak()" class="w-8 h-8 rounded-lg mk-btn-sec flex items-center justify-center text-xs mk-muted hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Body Modal (Scrollable) -->
        <div class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-5" id="kelolaModalBody">
            <div class="text-center py-12 text-xs font-mono text-slate-400">
                <i class="fa-solid fa-circle-notch fa-spin text-lg text-blue-500 block mb-2"></i>
                Memuat rincian kontrak...
            </div>
        </div>

        <!-- Footer Action Toolbar (Clean & Senior-Proof) -->
        <div class="p-4 border-t mk-divider flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 shrink-0 bg-slate-50/50 dark:bg-white/[0.02]" id="kelolaModalFooter">
            <!-- Left Actions: Arsip -->
            <div>
                <button type="button" id="btnKelolaArsipkan" 
                        class="h-9 px-3.5 rounded-xl border border-amber-300 dark:border-amber-500/30 text-amber-700 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/10 font-bold text-xs flex items-center justify-center gap-1.5 transition cursor-pointer">
                    <i class="fa-solid fa-box-archive text-xs"></i>
                    <span>Selesaikan &amp; Arsipkan</span>
                </button>
            </div>

            <!-- Right Actions: Edit, Perpanjang, Tutup -->
            <div class="flex items-center gap-2 flex-wrap justify-end">
                <button type="button" id="btnKelolaEdit" 
                        class="h-9 px-3.5 rounded-xl bg-amber-500/15 hover:bg-amber-500 text-amber-700 dark:text-amber-400 hover:text-white border border-amber-500/30 font-bold text-xs flex items-center gap-1.5 transition cursor-pointer">
                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                    <span>Atur / Edit Kontrak</span>
                </button>

                <button type="button" id="btnKelolaPerpanjang" 
                        class="h-9 px-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs flex items-center gap-1.5 transition shadow-sm cursor-pointer">
                    <i class="fa-solid fa-calendar-plus text-xs"></i>
                    <span>Perpanjang Kontrak</span>
                </button>

                <button type="button" onclick="closeModalKelolaKontrak()" class="mk-btn-sec h-9 px-4 text-xs font-semibold rounded-xl cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>

    </div>
</div>

<script>
let currentKelolaKontrakData = null;

async function openModalKelolaKontrak(kontrakId) {
    if (typeof ensureModalsOnBody === 'function') ensureModalsOnBody();
    const modal = document.getElementById('modalKelolaKontrak');
    const body  = document.getElementById('kelolaModalBody');
    if (!modal) return;

    modal.classList.remove('hidden');
    if (typeof lockBackgroundScroll === 'function') lockBackgroundScroll();
    body.innerHTML = `
        <div class="text-center py-12 text-xs font-mono text-slate-400">
            <i class="fa-solid fa-circle-notch fa-spin text-lg text-blue-500 block mb-2"></i>
            Mengambil data kontrak dan alokasi armada...
        </div>
    `;

    try {
        const res = await fetch(`<?= base_url('master-kontrak/detail') ?>/${kontrakId}`);
        const json = await res.json();
        if (json.status !== 'success') {
            body.innerHTML = '<div class="text-center py-6 text-xs text-rose-500 font-mono">Gagal memuat rincian kontrak.</div>';
            return;
        }

        const k = json.data;
        currentKelolaKontrakData = k;

        // Set Header
        document.getElementById('kelolaModalNomorKontrak').textContent = k.nomor_kontrak;
        document.getElementById('kelolaModalKlien').innerHTML = `<strong>${k.nama_kontrak}</strong> &bull; ${k.klien}`;

        const badgeEl = document.getElementById('kelolaModalStatusBadge');
        if (k.status_dinamis === 'Akan Habis') {
            badgeEl.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-amber-50 text-amber-700 border border-amber-300 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/30';
            badgeEl.textContent = `Akan Habis (${k.sisa_hari} Hari)`;
        } else {
            badgeEl.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-50 text-emerald-700 border border-emerald-300 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30';
            badgeEl.textContent = `Aktif (${k.sisa_hari} Hari)`;
        }

        // Bind Footer Buttons
        document.getElementById('btnKelolaEdit').onclick = () => {
            closeModalKelolaKontrak();
            if (typeof openModalEditKontrak === 'function') openModalEditKontrak(k.id);
        };
        document.getElementById('btnKelolaPerpanjang').onclick = () => {
            closeModalKelolaKontrak();
            if (typeof openModalPerpanjang === 'function') openModalPerpanjang(k);
        };
        document.getElementById('btnKelolaArsipkan').onclick = () => {
            closeModalKelolaKontrak();
            if (typeof konfirmasiArsipkanKontrak === 'function') konfirmasiArsipkanKontrak(k.id, k.nomor_kontrak);
        };

        // Render Rigs Table
        const rigs = k.rigs || [];
        let totalOdrKontrak = 0;
        let rigsHtml = '';

        if (rigs.length === 0) {
            rigsHtml = `
                <tr>
                    <td colspan="4" class="p-6 text-center text-xs text-slate-400 italic">
                        Belum ada armada rig yang terhubung ke kontrak ini.
                    </td>
                </tr>
            `;
        } else {
            rigsHtml = rigs.map(r => {
                totalOdrKontrak += parseFloat(r.odr || 0);
                return `
                    <tr class="hover:bg-slate-50 dark:hover:bg-white/[0.02] border-b mk-divider">
                        <td class="py-2.5 px-3 font-mono font-bold text-slate-900 dark:text-white whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20">
                                <i class="fa-solid fa-oil-well text-[10px]"></i>
                                ${r.kode_rig}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-xs text-slate-600 dark:text-slate-300">
                            ${r.nama_rig}
                        </td>
                        <td class="py-2.5 px-3 font-mono font-bold text-emerald-600 dark:text-emerald-400 text-right tabular-nums whitespace-nowrap">
                            Rp ${new Intl.NumberFormat('id-ID').format(r.odr)} <span class="text-[10px] font-normal text-slate-400">/hr</span>
                        </td>
                        <td class="py-2.5 px-3 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" 
                                        onclick="openModalUbahOdr(${k.id}, ${r.rig_id}, '${r.kode_rig}', ${r.odr})"
                                        class="h-7 px-2.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white dark:bg-blue-500/10 dark:hover:bg-blue-600 dark:text-blue-400 font-semibold text-[11px] border border-blue-200 dark:border-blue-500/20 transition cursor-pointer"
                                        title="Ubah tarif ODR harian rig">
                                    <i class="fa-solid fa-pen text-[9px] mr-1"></i>Ubah ODR
                                </button>
                                <form action="<?= base_url('master-kontrak/lepas-rig') ?>" method="POST" 
                                      onsubmit="return confirm('Lepaskan rig ${r.kode_rig} dari kontrak ${k.nomor_kontrak}?')" class="inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="kontrak_id" value="${k.id}">
                                    <input type="hidden" name="rig_id" value="${r.rig_id}">
                                    <button type="submit" title="Lepaskan Rig dari Kontrak" 
                                            class="h-7 px-2 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-500 hover:text-white dark:bg-rose-500/10 dark:hover:bg-rose-600 text-xs border border-rose-200 dark:border-rose-500/20 transition cursor-pointer">
                                        <i class="fa-solid fa-link-slash text-[10px]"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Render Work Orders List
        const wos = json.work_orders || [];
        const impact = json.budget_impact || {};
        const paguProvSum = parseFloat(k.prov_sum_value || 0);
        const usedProvSum = parseFloat(impact.current_used || 0);
        const remProvSum  = parseFloat(impact.remaining_before || (paguProvSum - usedProvSum));

        let wosHtml = '';
        if (wos.length === 0) {
            wosHtml = `
                <div class="p-5 text-center rounded-xl bg-slate-50 dark:bg-white/[0.02] border border-dashed border-slate-200 dark:border-slate-800 space-y-2">
                    <i class="fa-solid fa-boxes-stacked text-2xl text-purple-400"></i>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Belum ada Work Order (SPK Tambahan) pada kontrak ini.</p>
                    <button type="button" onclick="closeModalKelolaKontrak(); openModalTambahWorkOrder(${k.id})" 
                            class="px-3.5 py-1.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs inline-flex items-center gap-1.5 transition cursor-pointer">
                        <i class="fa-solid fa-plus"></i> + Tambah Work Order
                    </button>
                </div>
            `;
        } else {
            wosHtml = `
                <div class="space-y-2.5">
                    ${wos.map(w => `
                        <div class="p-3.5 rounded-xl bg-slate-50/90 dark:bg-white/[0.02] border border-slate-200/80 dark:border-white/[0.06] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="space-y-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                                        ${w.rig_kode}
                                    </span>
                                    <span class="font-mono font-extrabold text-slate-900 dark:text-white">
                                        ${w.wo_number}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[9.5px] font-mono font-bold ${w.status_badge}">
                                        ${w.status_label}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[9.5px] font-mono font-bold ${w.invoice_badge}">
                                        ${w.invoice_label}
                                    </span>
                                </div>
                                <h5 class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">${w.item_name}</h5>
                                <div class="text-[10.5px] font-mono text-slate-500 dark:text-slate-400">
                                    ${w.periode_formatted} &bull; <strong class="text-slate-700 dark:text-slate-300">${w.qty_days_formatted} Hari × ${w.unit_rate_formatted} = ${w.total_value_formatted}</strong>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                ${w.attachment_spk ? `
                                    <button type="button" onclick="closeModalKelolaKontrak(); openModalPreviewSpk(${w.id}, '${w.wo_number}', '${w.attachment_spk}')"
                                            class="h-7 px-2.5 rounded-lg bg-purple-50 hover:bg-purple-600 text-purple-700 hover:text-white dark:bg-purple-500/10 dark:hover:bg-purple-600 dark:text-purple-300 text-[11px] font-semibold border border-purple-200 dark:border-purple-500/20 transition cursor-pointer" title="Preview SPK">
                                        <i class="fa-solid fa-file-pdf mr-1"></i>SPK
                                    </button>
                                ` : ''}
                                ${!w.is_locked ? `
                                    <button type="button" onclick="closeModalKelolaKontrak(); openModalEditWorkOrder(${w.id})"
                                            class="h-7 px-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-white/[0.05] dark:hover:bg-white/[0.1] text-slate-700 dark:text-slate-200 text-[11px] font-semibold border border-slate-200 dark:border-white/[0.08] transition cursor-pointer" title="Edit WO">
                                        <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;
        }

        body.innerHTML = `
            <!-- Info Finansial & Parameter Kontrak -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider">
                    <span class="text-[10px] font-mono uppercase text-slate-400 block font-semibold">Pagu Kontrak</span>
                    <span class="text-sm font-bold font-mono text-slate-900 dark:text-white tabular-nums">
                        ${k.nilai_kontrak_formatted || '-'}
                    </span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider">
                    <span class="text-[10px] font-mono uppercase text-slate-400 block font-semibold">Total ODR / Hari</span>
                    <span class="text-sm font-bold font-mono text-emerald-600 dark:text-emerald-400 tabular-nums">
                        Rp ${new Intl.NumberFormat('id-ID').format(totalOdrKontrak)}
                    </span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider">
                    <span class="text-[10px] font-mono uppercase text-slate-400 block font-semibold">Total Durasi</span>
                    <span class="text-sm font-bold font-mono text-slate-900 dark:text-white tabular-nums">
                        ${k.durasi_total} Hari
                    </span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider">
                    <span class="text-[10px] font-mono uppercase text-slate-400 block font-semibold">Sisa Waktu Aktif</span>
                    <span class="text-sm font-bold font-mono text-blue-600 dark:text-blue-400 tabular-nums">
                        ${k.sisa_hari} Hari (${k.persen_berjalan}%)
                    </span>
                </div>
            </div>

            <!-- Standar Bobot BMS Box (Scannable) -->
            <div class="p-3.5 rounded-xl bg-slate-900 text-white dark:bg-slate-950 border border-slate-800 text-xs font-mono flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-amber-400"></i>
                    <span class="text-slate-300 font-bold">Standar Bobot SIMOR BMS:</span>
                </div>
                <div class="flex items-center gap-3 text-[11px] text-slate-200 flex-wrap">
                    <span>OPS: <strong class="text-white">100%</strong></span>
                    <span>MIRU: <strong class="text-white">75%</strong></span>
                    <span>SBWC: <strong class="text-emerald-400">75% / 65%</strong></span>
                    <span>UNPAID: <strong class="text-rose-400">0%</strong></span>
                </div>
            </div>

            <!-- Periode & Progres Durasi -->
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-white/[0.02] border mk-divider space-y-1.5 font-mono text-xs">
                <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                    <span>Mulai: <strong>${k.tanggal_mulai}</strong></span>
                    <span class="font-bold text-slate-900 dark:text-white">&rarr; Selesai: ${k.tanggal_selesai}</span>
                </div>
                <div class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full rounded-full bg-blue-600 transition-all duration-300" style="width: ${Math.min(100, k.persen_berjalan)}%"></div>
                </div>
            </div>

            <!-- Tabel Rig Terhubung & Aksi ODR -->
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-mono font-bold uppercase text-slate-700 dark:text-slate-300 flex items-center gap-2">
                        <i class="fa-solid fa-oil-well text-blue-500"></i>
                        <span>Armada Rig Terpasang (${rigs.length} Rig)</span>
                    </h4>
                </div>

                <div class="overflow-x-auto rounded-xl border mk-divider">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100/70 dark:bg-white/[0.04] text-slate-500 dark:text-slate-400 font-mono text-[10px] uppercase border-b mk-divider">
                            <tr>
                                <th class="py-2.5 px-3">Kode Rig</th>
                                <th class="py-2.5 px-3">Nama Rig</th>
                                <th class="py-2.5 px-3 text-right">Tarif ODR Kontrak</th>
                                <th class="py-2.5 px-3 text-center">Aksi Rig</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y mk-divider">
                            ${rigsHtml}
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Work Order (SPK Tambahan - Child Contract) Section -->
            <div class="space-y-3 pt-3 border-t mk-divider">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h4 class="text-xs font-mono font-bold uppercase text-slate-800 dark:text-slate-200 flex items-center gap-2">
                            <i class="fa-solid fa-boxes-stacked text-purple-500"></i>
                            <span>Work Order (SPK Tambahan / Child Contract) &bull; ${wos.length} Item</span>
                        </h4>
                        <p class="text-[10.5px] font-mono text-slate-500 dark:text-slate-400">
                            Pagu Prov. Sum: <strong>Rp ${new Intl.NumberFormat('id-ID').format(paguProvSum)}</strong> &bull; Sisa: <strong class="${remProvSum < 0 ? 'text-rose-500' : 'text-emerald-500'}">Rp ${new Intl.NumberFormat('id-ID').format(remProvSum)}</strong>
                        </p>
                    </div>
                    <button type="button" onclick="closeModalKelolaKontrak(); openModalTambahWorkOrder(${k.id})"
                            class="h-8 px-3 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-extrabold text-xs flex items-center justify-center gap-1.5 transition cursor-pointer shadow-sm self-start sm:self-auto">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>+ Tambah Work Order</span>
                    </button>
                </div>
                ${wosHtml}
            </div>
        `;
    } catch (e) {
        body.innerHTML = '<div class="text-center py-6 text-xs text-rose-500 font-mono">Gagal memproses data kontrak.</div>';
    }
}

function closeModalKelolaKontrak() {
    const modal = document.getElementById('modalKelolaKontrak');
    if (!modal) return;
    modal.classList.add('hidden');
    if (typeof unlockBackgroundScroll === 'function') unlockBackgroundScroll();
}
</script>
