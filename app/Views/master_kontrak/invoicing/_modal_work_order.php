<!-- ─── TAB 4: PROVISIONAL SUM (PROV. SUM) VALUE STATUS & WORK ORDERS ─── -->
<!-- Minimalis, Card-Based, Senior-Proof, dan Zero Horizontal Scroll       -->
<div class="space-y-6">
    <!-- Prov Sum & Work Order KPI Cards (3 Executive Metrics) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Pagu Prov Sum Kontrak Induk -->
        <div class="mk-surface-card p-4 sm:p-5 rounded-2xl border-l-4 !border-l-purple-500 flex flex-col justify-between shadow-sm">
            <span class="text-[10px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold">
                TOTAL PAGU PROV. SUM / WO
            </span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white font-mono tabular-nums">
                    Rp <?= number_format(($provSumKpi['total_pagu'] ?? 0) / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                    Alokasi pagu Prov. Sum dari Kontrak Induk aktif
                </p>
            </div>
        </div>

        <!-- Total Pemakaian Tertagih (Active & Completed WO) -->
        <div class="mk-surface-card p-4 sm:p-5 rounded-2xl border-l-4 !border-l-sky-500 flex flex-col justify-between shadow-sm">
            <span class="text-[10px] font-mono uppercase tracking-wider text-sky-600 dark:text-sky-400 font-bold">
                PROV. SUM INVOICE VALUE
            </span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-sky-600 dark:text-sky-400 font-mono tabular-nums">
                    Rp <?= number_format(($provSumKpi['total_invoice'] ?? 0) / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                    Total nilai WO terpakai (Aktif &amp; BAST)
                </p>
            </div>
        </div>

        <!-- Sisa Pagu Prov Sum (Pagu - Total WO) -->
        <div class="mk-surface-card p-4 sm:p-5 rounded-2xl border-l-4 <?= (($provSumKpi['total_remaining'] ?? 0) < 0) ? '!border-l-rose-500' : '!border-l-emerald-500' ?> flex flex-col justify-between shadow-sm">
            <span class="text-[10px] font-mono uppercase tracking-wider <?= (($provSumKpi['total_remaining'] ?? 0) < 0) ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' ?> font-bold">
                REMAINING PROV. SUM BUDGET
            </span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black <?= (($provSumKpi['total_remaining'] ?? 0) < 0) ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' ?> font-mono tabular-nums">
                    Rp <?= number_format(($provSumKpi['total_remaining'] ?? 0) / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                    <?= (int)($provSumKpi['active_count'] ?? 0) ?> WO Aktif &bull; <?= (int)($provSumKpi['completed_count'] ?? 0) ?> Selesai (BAST)
                </p>
            </div>
        </div>
    </div>

    <!-- Filter & Toolbar Work Orders (Zero Horizontal Scroll) -->
    <div class="mk-surface-card p-3.5 sm:p-4 rounded-2xl flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3 shadow-sm">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 min-w-0">
            <!-- Search Box -->
            <div class="relative flex-1 min-w-[200px] sm:min-w-[260px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="searchWoInput" oninput="applyWoFilters()"
                       placeholder="Cari nomor WO, nama item/alat, kontrak..."
                       class="mk-input w-full h-10 pl-9 pr-4 text-xs font-medium">
            </div>

            <!-- Filter Rig Dropdown -->
            <div class="relative min-w-[170px]">
                <select id="filterWoRigSelect" onchange="applyWoFilters()" class="mk-input w-full h-10 px-3 text-xs font-semibold cursor-pointer">
                    <option value="all">Semua Rig On-Site</option>
                    <?php foreach ($rigs as $r): ?>
                        <option value="<?= esc($r['kode']) ?>"><?= esc($r['kode']) ?> - <?= esc($r['nama_rig']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Filter Status Pills -->
            <div class="flex items-center gap-1.5 flex-wrap">
                <button type="button" onclick="setWoStatusFilter('all')" id="btnFilterWoAll"
                        class="mk-filter-pill is-active h-10 px-3 rounded-xl text-xs font-semibold font-mono cursor-pointer">
                    Semua (<?= count($workOrderList ?? []) ?>)
                </button>
                <button type="button" onclick="setWoStatusFilter('active')" id="btnFilterWoActive"
                        class="mk-filter-pill h-10 px-3 rounded-xl text-xs font-semibold font-mono cursor-pointer">
                    Aktif (<?= count(array_filter($workOrderList ?? [], fn($w) => $w['status'] === 'active')) ?>)
                </button>
                <button type="button" onclick="setWoStatusFilter('completed')" id="btnFilterWoCompleted"
                        class="mk-filter-pill h-10 px-3 rounded-xl text-xs font-semibold font-mono cursor-pointer">
                    BAST (<?= count(array_filter($workOrderList ?? [], fn($w) => $w['status'] === 'completed')) ?>)
                </button>
            </div>
        </div>

        <!-- Tombol Tambah Work Order -->
        <div class="flex items-center gap-2">
            <button type="button" onclick="openModalTambahWorkOrder()"
                    class="h-10 px-4 rounded-xl bg-purple-600 hover:bg-purple-500 active:scale-[0.98] text-white font-extrabold text-xs flex items-center justify-center gap-2 shadow-md shadow-purple-950/20 transition cursor-pointer shrink-0">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>+ Tambah Work Order</span>
            </button>
        </div>
    </div>

    <!-- ═══ COMPACT CARD LIST (MINIMALIST, ZERO HORIZONTAL SCROLL) ═══ -->
    <div id="woCardsContainer" class="space-y-3.5">
        <?php if (empty($workOrderList)): ?>
            <div class="mk-surface-card p-12 text-center space-y-3 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-purple-500/10 text-purple-500 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <h4 class="text-base font-bold text-slate-800 dark:text-slate-100">Belum Ada Work Order (SPK Tambahan) Terdaftar</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                    Seluruh permintaan sewa alat/jasa tambahan dari PHR (Dozer, Lowbed, Bug Blower, CCTV Camp, dll) dicatat sebagai Child Contract di bawah Kontrak Induk.
                </p>
                <button type="button" onclick="openModalTambahWorkOrder()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs cursor-pointer shadow-sm">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Work Order Pertama</span>
                </button>
            </div>
        <?php else: ?>
            <?php foreach ($workOrderList as $wo): ?>
                <?php
                $searchContent = strtolower("{$wo['wo_number']} {$wo['item_name']} {$wo['nomor_kontrak']} {$wo['rig_kode']} {$wo['nama_rig']} {$wo['charge_type']}");
                $isCompleted = ($wo['status'] === 'completed');
                $isLocked    = (bool)$wo['is_locked'];
                $hasSpkFile  = !empty($wo['attachment_spk']);
                ?>
                <!-- Minimalist WO Card -->
                <div class="wo-card mk-surface-card p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] hover:border-purple-300 dark:hover:border-purple-500/40 transition-all duration-200 shadow-sm space-y-3.5"
                     data-status="<?= esc($wo['status']) ?>"
                     data-rig="<?= esc($wo['rig_kode']) ?>"
                     data-search="<?= esc($searchContent) ?>">
                    
                    <!-- 1. Header Card: Nomor WO, Rig Badge, Status & Invoice Badge -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 border-b border-slate-100 dark:border-slate-800/80 pb-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            <!-- Rig Badge -->
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-xs font-mono font-bold bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/25">
                                <i class="fa-solid fa-oil-well text-[10px]"></i>
                                <?= esc($wo['rig_kode']) ?>
                            </span>

                            <!-- Nomor WO -->
                            <span class="font-mono text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white tracking-tight flex items-center gap-1.5" title="<?= esc($wo['wo_number']) ?>">
                                <i class="fa-solid fa-file-contract text-purple-500 text-xs"></i>
                                <?= esc($wo['wo_number']) ?>
                            </span>

                            <!-- Kontrak Induk Link -->
                            <span class="text-[11px] font-mono text-slate-400 hidden md:inline">
                                &bull; Induk: <strong class="text-slate-700 dark:text-slate-300"><?= esc($wo['nomor_kontrak']) ?></strong>
                            </span>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap shrink-0">
                            <!-- Status WO Badge -->
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10.5px] font-mono font-bold <?= $wo['status_badge'] ?>">
                                <span class="w-1.5 h-1.5 rounded-full <?= $isCompleted ? 'bg-blue-400' : 'bg-emerald-400' ?>"></span>
                                <?= esc($wo['status_label']) ?>
                            </span>

                            <!-- Invoice Status Badge -->
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-mono font-bold <?= $wo['invoice_badge'] ?>" title="Tahapan Penagihan Invoice">
                                <i class="fa-solid fa-file-invoice-dollar text-[9px]"></i>
                                <?= esc($wo['invoice_label']) ?>
                            </span>

                            <!-- Lock Indicator jika Audit Locked -->
                            <?php if ($isLocked): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-mono bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700" title="Audit Lock Aktif: WO telah BAST atau Kontrak diarsipkan (Read-Only)">
                                    <i class="fa-solid fa-lock text-[9px] text-amber-500"></i>
                                    <span>Lock</span>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 2. Konten Tengah: Nama Alat, Detail Tarif (Kalkulasi), Periode & Skema -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-center">
                        <!-- Kolom Kiri (Nama Item & Catatan) -->
                        <div class="lg:col-span-6 space-y-1">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white leading-snug">
                                <?= esc($wo['item_name']) ?>
                            </h3>
                            <div class="flex items-center gap-2 flex-wrap text-xs text-slate-500 dark:text-slate-400 font-mono">
                                <span>Periode: <strong class="text-slate-700 dark:text-slate-200"><?= esc($wo['periode_formatted']) ?></strong></span>
                                <span>&bull;</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-slate-600 dark:text-slate-300">
                                    <?= ($wo['charge_type'] === 'daily_lump_sum') ? 'Daily Lump Sum' : 'Actual Usage' ?>
                                </span>
                            </div>
                            <?php if (!empty($wo['notes'])): ?>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-1 italic pt-0.5" title="<?= esc($wo['notes']) ?>">
                                    <i class="fa-regular fa-comment-dots text-slate-400 mr-1"></i><?= esc($wo['notes']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Kolom Kanan (Rincian Tarif: Hari x Tarif = Total) -->
                        <div class="lg:col-span-6 p-3 rounded-xl bg-slate-50/90 dark:bg-white/[0.02] border border-slate-100 dark:border-white/[0.05] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider font-mono">
                                    Rincian Kalkulasi Tarif
                                </span>
                                <div class="text-xs sm:text-sm font-mono font-bold text-slate-800 dark:text-slate-200 tabular-nums mt-0.5">
                                    <?= esc($wo['qty_days_formatted']) ?> Hari &times; <?= esc($wo['unit_rate_formatted']) ?>
                                </div>
                            </div>
                            <div class="sm:text-right">
                                <span class="text-[10px] uppercase font-bold text-purple-600 dark:text-purple-400 block tracking-wider font-mono">
                                    Total Nilai WO
                                </span>
                                <div class="text-base sm:text-lg font-black font-mono text-purple-600 dark:text-purple-300 tabular-nums">
                                    <?= esc($wo['total_value_formatted']) ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Footer Aksi Minimalis (Clean Toolbar, Zero Horizontal Overflow) -->
                    <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <!-- Left Group: Lampiran SPK & Info -->
                        <div class="flex items-center gap-2">
                            <?php if ($hasSpkFile): ?>
                                <button type="button" onclick="openModalPreviewSpk(<?= (int)$wo['id'] ?>, '<?= esc($wo['wo_number'], 'js') ?>', '<?= esc($wo['attachment_spk'], 'js') ?>')"
                                        class="h-8 px-3 rounded-xl bg-purple-50 hover:bg-purple-100 dark:bg-purple-500/10 dark:hover:bg-purple-500/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/20 font-bold text-xs flex items-center gap-1.5 transition cursor-pointer">
                                    <i class="fa-solid fa-file-pdf text-purple-500 text-xs"></i>
                                    <span>Preview SPK</span>
                                </button>
                            <?php else: ?>
                                <span class="text-[11px] font-mono text-slate-400 italic">
                                    <i class="fa-regular fa-file text-[10px] mr-1"></i>Tanpa lampiran file
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Right Group: Pipeline, Selesaikan, Edit, Hapus -->
                        <div class="flex items-center gap-2 flex-wrap">
                            <!-- Tombol Kirim ke Pipeline Invoice (Hanya jika belum masuk pipeline) -->
                            <?php if ($wo['invoice_status'] === 'unbilled'): ?>
                                <button type="button" onclick="kirimWoKePipeline(<?= (int)$wo['id'] ?>, '<?= esc($wo['wo_number'], 'js') ?>')"
                                        class="h-8 px-3 rounded-xl bg-amber-50 hover:bg-amber-100 dark:bg-amber-500/10 dark:hover:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-500/30 font-bold text-xs flex items-center gap-1.5 transition cursor-pointer"
                                        title="Kirim WO ke Pipeline Tagihan (Tahap Prepare to CA)">
                                    <i class="fa-solid fa-diagram-project text-amber-500 text-xs"></i>
                                    <span>Kirim ke Pipeline</span>
                                </button>
                            <?php endif; ?>

                            <!-- Tombol Selesaikan (BAST) jika masih active -->
                            <?php if ($wo['status'] === 'active'): ?>
                                <button type="button" onclick="konfirmasiSelesaikanWo(<?= (int)$wo['id'] ?>, '<?= esc($wo['wo_number'], 'js') ?>')"
                                        class="h-8 px-3 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white dark:bg-blue-500/10 dark:hover:bg-blue-600 dark:text-blue-300 font-bold text-xs border border-blue-200 dark:border-blue-500/20 transition cursor-pointer"
                                        title="Selesaikan WO (BAST) & Aktifkan Audit Lock">
                                    <i class="fa-solid fa-circle-check text-xs"></i>
                                    <span>Selesaikan (BAST)</span>
                                </button>
                            <?php endif; ?>

                            <!-- Tombol Edit (Hanya jika belum audit locked) -->
                            <?php if (!$isLocked): ?>
                                <button type="button" onclick="openModalEditWorkOrder(<?= (int)$wo['id'] ?>)"
                                        class="h-8 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-white/[0.05] dark:hover:bg-white/[0.1] text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-white/[0.08] font-bold text-xs flex items-center gap-1.5 transition cursor-pointer">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    <span>Edit</span>
                                </button>
                            <?php endif; ?>

                            <!-- Tombol Hapus (Hanya jika belum audit locked) -->
                            <?php if (!$isLocked): ?>
                                <button type="button" onclick="konfirmasiHapusWo(<?= (int)$wo['id'] ?>, '<?= esc($wo['wo_number'], 'js') ?>')"
                                        class="h-8 w-8 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white dark:bg-rose-500/10 dark:hover:bg-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20 flex items-center justify-center transition cursor-pointer"
                                        title="Hapus Work Order">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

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
    document.getElementById('woInputId').value = '';
    document.getElementById('modalWorkOrderTitle').textContent = 'Tambah Work Order (SPK Tambahan)';
    document.getElementById('btnSubmitWorkOrderText').textContent = 'Simpan Work Order';
    document.getElementById('woAttachmentCurrent').textContent = '';
    document.getElementById('woOverBudgetAlert').classList.add('hidden');

    // Default dates (Hari ini s/d 14 hari ke depan)
    const today = new Date();
    const future = new Date();
    future.setDate(today.getDate() + 14);

    document.getElementById('woInputStartDate').value = today.toISOString().split('T')[0];
    document.getElementById('woInputEndDate').value   = future.toISOString().split('T')[0];
    onChargeTypeChange('daily_lump_sum');

    modal.classList.remove('hidden');
    if (typeof lockBackgroundScroll === 'function') lockBackgroundScroll();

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

    // Update Display Formula & Total
    const formulaEl = document.getElementById('woCalcFormula');
    const totalEl   = document.getElementById('woCalcTotalDisplay');
    if (formulaEl) {
        formulaEl.textContent = `${qtyDays} Hari × Rp ${new Intl.NumberFormat('id-ID').format(unitRate)}`;
    }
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
