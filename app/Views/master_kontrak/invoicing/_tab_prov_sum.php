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
