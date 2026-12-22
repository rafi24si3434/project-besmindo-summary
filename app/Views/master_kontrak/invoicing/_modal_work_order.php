<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL WORK ORDER (SPK TAMBAHAN / CHILD CONTRACT)                      -->
<!-- ══════════════════════════════════════════════════════════════════════ -->
<?php
$woKontrakAktif = array_values(array_filter($kontrakList ?? [], fn($k) => empty($k['is_archived'])));
?>
<div id="modalWorkOrder" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalWorkOrder()">
    <div class="relative w-full max-w-2xl bg-white dark:bg-[#0c1018] rounded-2xl border border-slate-200 dark:border-white/[0.08] shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">

        <!-- Header -->
        <div class="px-4 sm:px-5 py-3 border-b border-slate-200 dark:border-white/[0.08] flex items-center justify-between gap-3 bg-slate-50 dark:bg-white/[0.02] shrink-0">
            <div class="min-w-0">
                <h3 id="modalWorkOrderTitle" class="text-sm font-extrabold text-slate-900 dark:text-white truncate">
                    Tambah Work Order (SPK Tambahan)
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">Child contract di bawah kontrak induk aktif</p>
            </div>
            <button type="button" onclick="closeModalWorkOrder()" aria-label="Tutup modal"
                class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/[0.06] flex items-center justify-center transition shrink-0">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Body: scroll container + fade penanda -->
        <div class="relative flex-1 min-h-0 flex flex-col">
            <form id="formWorkOrder" action="<?= base_url('master-kontrak/wo/simpan') ?>" method="POST" enctype="multipart/form-data"
                  class="flex-1 min-h-0 overflow-y-auto px-4 sm:px-5 py-4 space-y-5"
                  onsubmit="event.preventDefault(); submitWorkOrderForm();">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="woInputId" value="">

                <!-- Group 1: Kontrak Induk & Rig -->
                <div class="space-y-2.5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label for="woInputContractId" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                                Kontrak Induk <span class="text-rose-500">*</span>
                            </label>
                            <select name="contract_id" id="woInputContractId" required onchange="onContractChange(this.value)"
                                class="w-full h-10 px-3 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-semibold text-slate-900 dark:text-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">— Pilih Kontrak Induk —</option>
                                <?php foreach ($woKontrakAktif as $k): ?>
                                    <option value="<?= (int)$k['id'] ?>"><?= esc($k['nomor_kontrak']) ?> &middot; <?= esc($k['klien']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="woInputRigId" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                                Rig Terpasang <span class="text-rose-500">*</span>
                            </label>
                            <select name="rig_id" id="woInputRigId" required
                                class="w-full h-10 px-3 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-semibold text-slate-900 dark:text-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">— Pilih Kontrak Dahulu —</option>
                            </select>
                        </div>
                    </div>
                    <p id="woContractPeriodHint" class="text-xs text-slate-500 dark:text-slate-400 leading-snug">
                        Pilih kontrak untuk melihat masa berlaku &amp; pagu Prov. Sum.
                    </p>
                </div>

                <!-- Group 2: Identitas WO -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="woInputWoNumber" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                            Nomor WO / SPK <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="wo_number" id="woInputWoNumber" required placeholder="WO/BMS/2026/001"
                            class="w-full h-10 px-3 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-mono font-semibold text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="woInputItemName" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                            Nama Item / Alat <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="item_name" id="woInputItemName" required placeholder="Dozer D6, Lowbed, Bug Blower"
                            oninput="calcWoRealtime()"
                            class="w-full h-10 px-3 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-semibold text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Group 3: Periode & Tarif -->
                <div class="space-y-2.5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label for="woInputStartDate" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                                Tanggal Mulai <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="start_date" id="woInputStartDate" required onchange="calcWoRealtime()"
                                class="w-full h-10 px-3 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-semibold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="woInputEndDate" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                                Tanggal Selesai <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="end_date" id="woInputEndDate" required onchange="calcWoRealtime()"
                                class="w-full h-10 px-3 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-semibold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Skema Tarif: kartu dengan state terpilih jelas -->
                    <fieldset>
                        <legend class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Skema Tarif</legend>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <label class="wo-scheme is-selected flex items-start gap-2.5 px-3 py-2.5 rounded-lg border bg-white dark:bg-white/[0.02] cursor-pointer transition">
                                <input type="radio" name="charge_type" value="daily_lump_sum" checked onchange="onChargeTypeChange(this.value)"
                                    class="sr-only">
                                <span class="wo-scheme-dot w-4 h-4 rounded-full border-2 border-slate-300 dark:border-slate-600 flex items-center justify-center shrink-0 mt-0.5 transition"></span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-bold text-slate-900 dark:text-white">Daily Lump Sum</span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400 leading-snug">Durasi dihitung otomatis</span>
                                </span>
                            </label>
                            <label class="wo-scheme flex items-start gap-2.5 px-3 py-2.5 rounded-lg border bg-white dark:bg-white/[0.02] cursor-pointer transition">
                                <input type="radio" name="charge_type" value="actual_usage" onchange="onChargeTypeChange(this.value)"
                                    class="sr-only">
                                <span class="wo-scheme-dot w-4 h-4 rounded-full border-2 border-slate-300 dark:border-slate-600 flex items-center justify-center shrink-0 mt-0.5 transition"></span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-bold text-slate-900 dark:text-white">Actual Usage</span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400 leading-snug">Qty diinput manual</span>
                                </span>
                            </label>
                        </div>
                        <p id="woChargeTypeHelp" class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-snug"></p>
                    </fieldset>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label for="woInputQtyDays" id="woLabelQtyDays" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                                Durasi Hari (Auto)
                            </label>
                            <input type="number" name="qty_days" id="woInputQtyDays" step="0.5" min="0" readonly
                                class="w-full h-10 px-3 rounded-lg bg-slate-100 dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-mono font-bold tabular-nums text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="woInputUnitRate" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                                Tarif Unit (Rp) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="unit_rate" id="woInputUnitRate" required inputmode="numeric" placeholder="0"
                                oninput="formatCurrencyInput(this); calcWoRealtime();"
                                class="w-full h-10 px-3 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-mono font-bold tabular-nums text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Group 4: Anggaran (muncul setelah kontrak dipilih) -->
                <div id="woBudgetBlock" class="hidden p-3 rounded-xl bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-white/[0.06] space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-600 dark:text-purple-400">Total Nilai WO</span>
                        <span id="woCalcTotalDisplay" class="text-base font-black font-mono tabular-nums text-purple-600 dark:text-purple-300">Rp 0</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-2.5 border-t border-slate-200 dark:border-white/[0.06]">
                        <div class="min-w-0">
                            <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-0.5">Pagu Prov. Sum</span>
                            <span id="woPaguDisplay" class="block text-xs font-mono font-bold tabular-nums text-slate-700 dark:text-slate-200 truncate">Rp 0</span>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-0.5">Sisa Sebelum</span>
                            <span id="woRemainingBeforeDisplay" class="block text-xs font-mono font-bold tabular-nums text-slate-700 dark:text-slate-200 truncate">Rp 0</span>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-400 mb-0.5">Sisa Setelah</span>
                            <span id="woRemainingAfterDisplay" class="block text-xs font-mono font-bold tabular-nums text-purple-600 dark:text-purple-300 truncate">Rp 0</span>
                        </div>
                    </div>
                    <div id="woOverBudgetAlert" class="hidden p-2.5 rounded-lg bg-rose-500/10 border border-rose-500/30 text-xs text-rose-600 dark:text-rose-400 font-semibold leading-snug">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                        <span id="woOverBudgetMessage"></span>
                    </div>
                </div>

                <!-- Group 5: Status, Lampiran, Keterangan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label for="woInputStatus" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Status</label>
                        <select name="status" id="woInputStatus"
                            class="w-full h-10 px-3 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs font-semibold text-slate-900 dark:text-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="active">Aktif</option>
                            <option value="completed">Selesai (BAST)</option>
                        </select>
                    </div>
                    <div>
                        <label for="woAttachmentSpk" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Lampiran SPK</label>
                        <input type="file" name="attachment_spk" id="woAttachmentSpk" accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full text-xs file:mr-2 file:h-10 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-white/[0.06] file:text-slate-700 dark:file:text-slate-200 file:font-bold file:cursor-pointer text-slate-500 dark:text-slate-400">
                        <p id="woAttachmentCurrent" class="text-xs text-slate-500 dark:text-slate-400 mt-1 truncate"></p>
                    </div>
                </div>

                <div>
                    <label for="woInputNotes" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Keterangan</label>
                    <textarea name="notes" id="woInputNotes" rows="2" placeholder="Catatan singkat penggunaan alat / jasa…"
                        class="w-full px-3 py-2 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-xs text-slate-900 dark:text-white placeholder:text-slate-400 resize-y focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
            </form>

            <!-- Fade penanda masih ada isi di bawah -->
            <div id="woScrollFade" class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-white dark:from-[#0c1018] to-transparent transition-opacity duration-200"></div>
        </div>

        <!-- Footer -->
        <div class="px-4 sm:px-5 py-3 border-t border-slate-200 dark:border-white/[0.08] bg-slate-50 dark:bg-white/[0.02] flex items-center justify-end gap-2.5 shrink-0">
            <button type="button" onclick="closeModalWorkOrder()"
                class="h-10 px-4 rounded-lg text-xs font-bold border border-slate-200 dark:border-white/[0.08] text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/[0.06] transition">
                Batal
            </button>
            <button type="submit" id="btnSubmitWorkOrder" form="formWorkOrder"
                class="h-10 px-4 rounded-lg bg-purple-600 hover:bg-purple-500 text-white text-xs font-extrabold flex items-center gap-2 shadow-sm transition">
                <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                <span id="btnSubmitWorkOrderText">Simpan Work Order</span>
            </button>
        </div>
    </div>
</div>

<style>
/* Kartu skema tarif: state terpilih wajib terlihat (border + bg + dot) */
#modalWorkOrder .wo-scheme { border-color: rgb(226 232 240); }
html.dark #modalWorkOrder .wo-scheme,
html[data-theme="dark"] #modalWorkOrder .wo-scheme { border-color: rgba(255,255,255,.08); }
#modalWorkOrder .wo-scheme:hover { border-color: rgb(96 165 250); }
#modalWorkOrder .wo-scheme.is-selected {
    border-color: rgb(59 130 246);
    background-color: rgb(239 246 255);
    box-shadow: 0 0 0 1px rgb(59 130 246);
}
html.dark #modalWorkOrder .wo-scheme.is-selected,
html[data-theme="dark"] #modalWorkOrder .wo-scheme.is-selected {
    border-color: rgba(59,130,246,.7);
    background-color: rgba(59,130,246,.10);
    box-shadow: 0 0 0 1px rgba(59,130,246,.7);
}
#modalWorkOrder .wo-scheme.is-selected .wo-scheme-dot {
    border-color: rgb(59 130 246);
    background-color: rgb(59 130 246);
    box-shadow: inset 0 0 0 2.5px var(--card, #fff);
}
html[data-theme="dark"] #modalWorkOrder .wo-scheme.is-selected .wo-scheme-dot {
    box-shadow: inset 0 0 0 2.5px #0c1018;
}
#modalWorkOrder .wo-scheme:focus-within { outline: 2px solid rgb(59 130 246); outline-offset: 2px; }
</style>


<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- VANILLA JS: LOGIKA FILTER, REAL-TIME CALC, & SWEETALERT2 ACTIONS       -->
<!-- ══════════════════════════════════════════════════════════════════════ -->
<script>
let woStatusFilter = 'all';
let currentContractData = null;
let currentBudgetImpact = null;

// Filter Search & Rig
function applyWoFilters() {
    const q = (document.getElementById('searchWoInput')?.value || '').toLowerCase().trim();
    const r = document.getElementById('filterWoRigSelect')?.value || 'all';
    const cards = document.querySelectorAll('.wo-card');

    cards.forEach(card => {
        const cStatus = card.getAttribute('data-status');
        const cRig    = card.getAttribute('data-rig');
        const cSearch = card.getAttribute('data-search') || '';

        const matchStatus = (woStatusFilter === 'all' || cStatus === woStatusFilter);
        const matchRig    = (r === 'all' || cRig === r);
        const matchSearch = (!q || cSearch.includes(q));

        if (matchStatus && matchRig && matchSearch) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}

function setWoStatusFilter(status) {
    woStatusFilter = status;
    document.querySelectorAll('[id^="btnFilterWo"]').forEach(btn => btn.classList.remove('is-active'));
    if (status === 'all') document.getElementById('btnFilterWoAll')?.classList.add('is-active');
    if (status === 'active') document.getElementById('btnFilterWoActive')?.classList.add('is-active');
    if (status === 'completed') document.getElementById('btnFilterWoCompleted')?.classList.add('is-active');
    applyWoFilters();
}

// Buka Modal Tambah Work Order Baru
function openModalTambahWorkOrder(preselectedContractId = null, preselectedRigId = null) {
    if (typeof ensureModalsOnBody === 'function') ensureModalsOnBody();
    const modal = document.getElementById('modalWorkOrder');
    const form  = document.getElementById('formWorkOrder');
    if (!modal || !form) return;

    form.reset();
    form.scrollTop = 0;
    document.getElementById('woInputId').value = '';
    document.getElementById('modalWorkOrderTitle').textContent = 'Tambah Work Order (SPK Tambahan)';
    document.getElementById('btnSubmitWorkOrderText').textContent = 'Simpan Work Order';
    document.getElementById('woAttachmentCurrent').textContent = '';
    document.getElementById('woOverBudgetAlert').classList.add('hidden');
    document.getElementById('woBudgetBlock').classList.add('hidden');
    document.getElementById('woInputRigId').innerHTML = '<option value="">— Pilih Kontrak Dahulu —</option>';

    // Default dates (Hari ini s/d 14 hari ke depan)
    const today = new Date();
    const future = new Date();
    future.setDate(today.getDate() + 14);

    document.getElementById('woInputStartDate').value = today.toISOString().split('T')[0];
    document.getElementById('woInputEndDate').value   = future.toISOString().split('T')[0];
    onChargeTypeChange('daily_lump_sum');

    modal.classList.remove('hidden');
    if (typeof lockBackgroundScroll === 'function') lockBackgroundScroll();
    updateWoScrollFade();

    if (preselectedContractId) {
        const cSelect = document.getElementById('woInputContractId');
        if (cSelect) {
            cSelect.value = preselectedContractId;
            onContractChange(preselectedContractId, preselectedRigId);
        }
    }
    calcWoRealtime();
}

// Buka Modal Edit Work Order
async function openModalEditWorkOrder(id) {
    if (typeof ensureModalsOnBody === 'function') ensureModalsOnBody();
    const modal = document.getElementById('modalWorkOrder');
    if (!modal) return;

    try {
        const res = await fetch(`<?= base_url('master-kontrak/wo/detail') ?>/${id}`);
        const json = await res.json();
        if (json.status !== 'success') {
            Swal.fire({ icon: 'error', title: 'Gagal', text: json.message || 'Work Order tidak ditemukan.' });
            return;
        }

        const wo = json.data;
        if (!wo.can_edit) {
            Swal.fire({ icon: 'warning', title: 'Audit Lock Aktif', text: wo.lock_reason });
            return;
        }

        document.getElementById('woInputId').value = wo.id;
        document.getElementById('modalWorkOrderTitle').textContent = `Edit Work Order #${wo.wo_number}`;
        document.getElementById('btnSubmitWorkOrderText').textContent = 'Simpan Perubahan';

        document.getElementById('woInputWoNumber').value = wo.wo_number;
        document.getElementById('woInputItemName').value = wo.item_name;
        document.getElementById('woInputStartDate').value = wo.start_date;
        document.getElementById('woInputEndDate').value = wo.end_date;
        document.getElementById('woInputStatus').value = wo.status;
        document.getElementById('woInputNotes').value = wo.notes || '';
        document.getElementById('woInputUnitRate').value = new Intl.NumberFormat('id-ID').format(wo.unit_rate);
        document.getElementById('woInputQtyDays').value = wo.qty_days;

        // Set radio charge type
        const radioType = document.querySelector(`input[name="charge_type"][value="${wo.charge_type}"]`);
        if (radioType) radioType.checked = true;
        onChargeTypeChange(wo.charge_type);

        if (wo.attachment_spk) {
            document.getElementById('woAttachmentCurrent').textContent = `Berkas tersimpan: ${wo.attachment_spk}`;
        } else {
            document.getElementById('woAttachmentCurrent').textContent = '';
        }

        // Set contract and rig
        const cSelect = document.getElementById('woInputContractId');
        if (cSelect) {
            cSelect.value = wo.contract_id;
            await onContractChange(wo.contract_id, wo.rig_id);
        }

        modal.classList.remove('hidden');
        if (typeof lockBackgroundScroll === 'function') lockBackgroundScroll();
        calcWoRealtime();
        updateWoScrollFade();

    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Kesalahan Sistem', text: 'Gagal mengambil rincian data Work Order.' });
    }
}

function closeModalWorkOrder() {
    const modal = document.getElementById('modalWorkOrder');
    if (!modal) return;
    modal.classList.add('hidden');
    if (typeof unlockBackgroundScroll === 'function') unlockBackgroundScroll();
}

// Fade penanda scroll: tampil hanya bila masih ada isi di bawah
function updateWoScrollFade() {
    const form = document.getElementById('formWorkOrder');
    const fade = document.getElementById('woScrollFade');
    if (!form || !fade) return;
    const remaining = form.scrollHeight - form.scrollTop - form.clientHeight;
    fade.style.opacity = remaining > 8 ? '1' : '0';
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formWorkOrder');
    if (!form) return;
    form.addEventListener('scroll', updateWoScrollFade, { passive: true });
    form.addEventListener('input', updateWoScrollFade);
    window.addEventListener('resize', updateWoScrollFade);
    updateWoScrollFade();
});

// Preset Cepat Nama Item
function setWoItemPreset(name) {
    const input = document.getElementById('woInputItemName');
    if (input) {
        input.value = name;
        calcWoRealtime();
    }
}

// Switch Skema Tarif (Daily Lump Sum vs Actual Usage)
function onChargeTypeChange(type) {
    const qtyInput = document.getElementById('woInputQtyDays');
    const label    = document.getElementById('woLabelQtyDays');
    const help     = document.getElementById('woChargeTypeHelp');

    // Sinkronkan state visual kartu skema tarif
    document.querySelectorAll('#modalWorkOrder .wo-scheme').forEach(card => {
        const radio = card.querySelector('input[name="charge_type"]');
        card.classList.toggle('is-selected', !!radio && radio.value === type);
    });

    if (type === 'daily_lump_sum') {
        qtyInput.readOnly = true;
        qtyInput.classList.add('bg-slate-100', 'dark:bg-white/[0.04]');
        label.textContent = 'Durasi Hari (Auto)';
        help.innerHTML = '* Skema <strong>Daily Lump Sum</strong>: Durasi hari dihitung otomatis dari selisih tanggal (inklusif).';
    } else {
        qtyInput.readOnly = false;
        qtyInput.classList.remove('bg-slate-100', 'dark:bg-white/[0.04]');
        label.textContent = 'Durasi / Qty Aktual';
        help.innerHTML = '* Skema <strong>Actual Usage</strong>: Durasi hari/kuantitas pemakaian aktual diinput secara manual.';
    }
    calcWoRealtime();
}

// Handler saat Kontrak Induk dipilih
async function onContractChange(contractId, preselectedRigId = null) {
    const rigSelect = document.getElementById('woInputRigId');
    const hint = document.getElementById('woContractPeriodHint');
    const budgetBlock = document.getElementById('woBudgetBlock');

    // Blok pagu hanya relevan setelah kontrak dipilih
    if (budgetBlock) budgetBlock.classList.toggle('hidden', !contractId);

    if (!contractId) {
        rigSelect.innerHTML = '<option value="">-- Pilih Rig (Pilih Kontrak Dahulu) --</option>';
        hint.textContent = 'Pilih kontrak untuk melihat masa berlaku & pagu Prov. Sum.';
        calcWoRealtime();
        return;
    }

    try {
        const res = await fetch(`<?= base_url('master-kontrak/contract-rigs') ?>/${contractId}`);
        const json = await res.json();
        if (json.status !== 'success') return;

        currentContractData = json.kontrak;

        if (currentContractData) {
            const dStart = new Date(currentContractData.tanggal_mulai).toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'});
            const dEnd   = new Date(currentContractData.tanggal_selesai).toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'});
            const paguFmt = new Intl.NumberFormat('id-ID').format(currentContractData.prov_sum_value || 0);
            hint.innerHTML = `Masa berlaku: <strong>${dStart} s/d ${dEnd}</strong> &bull; Pagu Prov. Sum: <strong>Rp ${paguFmt}</strong>`;
        }

        const rigs = json.rigs || [];
        if (rigs.length === 0) {
            rigSelect.innerHTML = '<option value="">-- Tidak ada rig terdaftar pada kontrak ini --</option>';
        } else {
            rigSelect.innerHTML = rigs.map(r => `
                <option value="${r.rig_id}" ${preselectedRigId == r.rig_id ? 'selected' : ''}>
                    ${r.kode_rig} &bull; ${r.nama_rig}
                </option>
            `).join('');
        }
    } catch (e) {
        console.error(e);
    }
    calcWoRealtime();
    updateWoScrollFade();
}

// Format Ribuan Otomatis pada Input Tarif
function formatCurrencyInput(el) {
    let val = el.value.replace(/[^0-9]/g, '');
    if (!val) {
        el.value = '';
        return;
    }
    el.value = new Intl.NumberFormat('id-ID').format(parseInt(val, 10));
}

// Real-Time Calculation & Pagu Impact Preview
function calcWoRealtime() {
    const cType     = document.querySelector('input[name="charge_type"]:checked')?.value || 'daily_lump_sum';
    const sDateVal  = document.getElementById('woInputStartDate')?.value;
    const eDateVal  = document.getElementById('woInputEndDate')?.value;
    const qtyInput  = document.getElementById('woInputQtyDays');
    const rawRate   = (document.getElementById('woInputUnitRate')?.value || '').replace(/[^0-9]/g, '');
    const unitRate  = parseFloat(rawRate) || 0;

    let qtyDays = 0;
    if (cType === 'daily_lump_sum') {
        if (sDateVal && eDateVal) {
            const t1 = new Date(sDateVal);
            const t2 = new Date(eDateVal);
            if (t2 >= t1) {
                const diffTime = Math.abs(t2 - t1);
                qtyDays = Math.round(diffTime / (1000 * 60 * 60 * 24)) + 1; // Inklusif
            } else {
                qtyDays = 1;
            }
        } else {
            qtyDays = 1;
        }
        if (qtyInput) qtyInput.value = qtyDays;
    } else {
        qtyDays = parseFloat(qtyInput?.value) || 0;
    }

    const totalVal = Math.round(qtyDays * unitRate);

    // Update Total
    const totalEl   = document.getElementById('woCalcTotalDisplay');
    if (totalEl) {
        totalEl.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(totalVal)}`;
    }

    // Check Budget Impact Real-time
    checkBudgetImpactLive(totalVal);
}

// Real-time AJAX Check Pagu Prov. Sum
let debounceBudgetTimer = null;
function checkBudgetImpactLive(totalVal) {
    clearTimeout(debounceBudgetTimer);
    debounceBudgetTimer = setTimeout(async () => {
        const cId = document.getElementById('woInputContractId')?.value;
        const woId = document.getElementById('woInputId')?.value || 0;
        if (!cId) return;

        try {
            const formData = new FormData();
            formData.append('contract_id', cId);
            formData.append('wo_id', woId);
            formData.append('unit_rate', document.getElementById('woInputUnitRate')?.value || '0');
            formData.append('charge_type', document.querySelector('input[name="charge_type"]:checked')?.value || 'daily_lump_sum');
            formData.append('start_date', document.getElementById('woInputStartDate')?.value || '');
            formData.append('end_date', document.getElementById('woInputEndDate')?.value || '');
            formData.append('qty_days', document.getElementById('woInputQtyDays')?.value || '0');
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            const res = await fetch(`<?= base_url('master-kontrak/wo/check-budget') ?>`, {
                method: 'POST',
                body: formData
            });
            const json = await res.json();
            if (json.status !== 'success') return;

            const impact = json.impact;
            currentBudgetImpact = impact;

            const paguEl     = document.getElementById('woPaguDisplay');
            const remBefEl   = document.getElementById('woRemainingBeforeDisplay');
            const remAftEl   = document.getElementById('woRemainingAfterDisplay');
            const alertBox   = document.getElementById('woOverBudgetAlert');
            const alertMsg   = document.getElementById('woOverBudgetMessage');

            if (paguEl)   paguEl.textContent   = `Rp ${new Intl.NumberFormat('id-ID').format(impact.pagu_prov_sum)}`;
            if (remBefEl) remBefEl.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(impact.remaining_before)}`;
            if (remAftEl) {
                remAftEl.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(impact.remaining_after)}`;
                remAftEl.className   = impact.remaining_after < 0 ? 'text-rose-600 dark:text-rose-400 font-bold tabular-nums' : 'text-purple-600 dark:text-purple-300 font-bold tabular-nums';
            }

            if (impact.is_over_budget) {
                alertBox.classList.remove('hidden');
                alertMsg.textContent = `Total nilai WO melebihi sisa pagu Prov. Sum sebesar Rp ${new Intl.NumberFormat('id-ID').format(impact.over_amount)}! Konfirmasi popup akan muncul sebelum menyimpan.`;
            } else {
                alertBox.classList.add('hidden');
            }

        } catch (e) {
            console.error(e);
        }
    }, 250);
}

// Submit Work Order Form (With SweetAlert2 Over-Budget Confirmation)
async function submitWorkOrderForm() {
    const form = document.getElementById('formWorkOrder');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    // Cek Over-Budget Alert
    if (currentBudgetImpact && currentBudgetImpact.is_over_budget) {
        const overFmt = new Intl.NumberFormat('id-ID').format(currentBudgetImpact.over_amount);
        const remFmt  = new Intl.NumberFormat('id-ID').format(currentBudgetImpact.remaining_before);
        const woValFmt= new Intl.NumberFormat('id-ID').format(currentBudgetImpact.wo_total_value);

        const confirm = await Swal.fire({
            title: 'Peringatan Over-Budget!',
            html: `
                <div class="text-left text-xs space-y-2">
                    <p>Total nilai Work Order ini (<strong>Rp ${woValFmt}</strong>) melebihi sisa pagu Provisional Sum Kontrak Induk (<strong>Rp ${remFmt}</strong>).</p>
                    <div class="p-2.5 rounded bg-rose-500/10 border border-rose-500/30 text-rose-500 font-bold">
                        Defisit Anggaran: Rp ${overFmt}
                    </div>
                    <p class="text-slate-400">Apakah Anda yakin tetap ingin menerbitkan Child Contract ini?</p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tetap Simpan WO',
            cancelButtonText: 'Periksa Kembali',
            confirmButtonColor: '#9333ea',
            cancelButtonColor: '#64748b',
        });

        if (!confirm.isConfirmed) return;
    }

    const btn = document.getElementById('btnSubmitWorkOrder');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

    const formData = new FormData(form);

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const json = await res.json();

        if (json.status === 'success') {
            closeModalWorkOrder();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: json.message,
                timer: 1800,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '<?= base_url('master-kontrak?tab=provsum') ?>';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan WO',
                text: json.message || 'Terjadi kesalahan saat memproses data Work Order.'
            });
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Work Order';
        }
    } catch (e) {
        form.submit();
    }
}

// Konfirmasi Selesaikan Work Order (Status BAST & Kunci Audit Lock)
function konfirmasiSelesaikanWo(id, woNumber) {
    Swal.fire({
        title: 'Selesaikan Work Order (BAST)?',
        html: `
            <div class="text-left text-xs space-y-2">
                <p>Anda akan menandai Work Order <strong>#${woNumber}</strong> sebagai <strong>Selesai (BAST)</strong>.</p>
                <div class="p-2.5 rounded bg-amber-500/10 border border-amber-500/30 text-amber-500 font-semibold">
                    <i class="fa-solid fa-lock mr-1"></i>
                    <strong>Ketentuan Audit Lock:</strong> Setelah berstatus BAST, data WO ini otomatis menjadi <em>Read-Only</em> dan tidak dapat dihapus permanen.
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Selesaikan (BAST)',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#2563eb',
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const formData = new FormData();
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

                const res = await fetch(`<?= base_url('master-kontrak/wo/selesaikan') ?>/${id}`, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const json = await res.json();

                if (json.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Status BAST Diaktifkan',
                        text: json.message,
                        timer: 1800,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '<?= base_url('master-kontrak?tab=provsum') ?>';
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: json.message });
                }
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Gagal memperbarui status BAST.' });
            }
        }
    });
}

// Konfirmasi Hapus Work Order Permanen
function konfirmasiHapusWo(id, woNumber) {
    Swal.fire({
        title: 'Hapus Work Order?',
        text: `Apakah Anda yakin ingin menghapus Work Order #${woNumber}? Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus Permanen',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e11d48',
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const formData = new FormData();
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

                const res = await fetch(`<?= base_url('master-kontrak/wo/hapus') ?>/${id}`, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const json = await res.json();

                if (json.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus',
                        text: json.message,
                        timer: 1600,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '<?= base_url('master-kontrak?tab=provsum') ?>';
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Ditolak (Audit Lock)', text: json.message });
                }
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Gagal memproses penghapusan Work Order.' });
            }
        }
    });
}

// Kirim Work Order ke Pipeline Tagihan
function kirimWoKePipeline(id, woNumber) {
    Swal.fire({
        title: 'Kirim ke Pipeline Invoice?',
        html: `
            <div class="text-left text-xs space-y-2">
                <p>Work Order <strong>#${woNumber}</strong> akan didaftarkan ke <strong>Pipeline Invoice (Tahap 1: Prepare to CA)</strong>.</p>
                <p class="text-slate-400">Tim penagihan komersial dapat memantau alur berkas penagihan hingga pelunasan (Sudah Dibayar).</p>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Kirim ke Pipeline',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#f59e0b',
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const formData = new FormData();
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

                const res = await fetch(`<?= base_url('master-kontrak/wo/kirim-pipeline') ?>/${id}`, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const json = await res.json();

                if (json.status === 'success' || json.status === 'info') {
                    Swal.fire({
                        icon: json.status,
                        title: 'Pipeline Invoice',
                        text: json.message,
                        confirmButtonText: 'Buka Tab Pipeline',
                        showCancelButton: true,
                        cancelButtonText: 'Tetap di Sini'
                    }).then((nav) => {
                        if (nav.isConfirmed) {
                            window.location.href = '<?= base_url('master-kontrak?tab=pipeline') ?>';
                        } else {
                            window.location.href = '<?= base_url('master-kontrak?tab=provsum') ?>';
                        }
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: json.message });
                }
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Kesalahan', text: 'Gagal meneruskan ke Pipeline Invoice.' });
            }
        }
    });
}
</script>
