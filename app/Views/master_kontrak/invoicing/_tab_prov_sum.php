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
                <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-1 leading-snug">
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
                <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-1 leading-snug">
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
                <p class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-1 leading-snug">
                    <?= (int)($provSumKpi['active_count'] ?? 0) ?> WO Aktif &bull; <?= (int)($provSumKpi['completed_count'] ?? 0) ?> Selesai (BAST)
                </p>
            </div>
        </div>
    </div>

    <!-- Filter & Toolbar Work Orders (Zero Horizontal Scroll) -->
    <div class="mk-surface-card p-3.5 sm:p-4 rounded-2xl shadow-sm">
        <div class="flex flex-col xl:flex-row xl:items-center gap-2.5">
            <!-- Grup Filter: search + rig + pill status -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 flex-1 min-w-0">
                <!-- Search Box -->
                <div class="relative flex-1 min-w-0 sm:min-w-[200px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[11px] pointer-events-none"></i>
                    <input type="search" id="searchWoInput" oninput="applyWoFilters()"
                           placeholder="Cari nomor WO, nama item, kontrak…"
                           class="mk-input w-full h-10 pl-9 pr-3 text-xs font-medium">
                </div>

                <!-- Filter Rig Dropdown -->
                <div class="relative shrink-0 sm:w-40">
                    <select id="filterWoRigSelect" onchange="applyWoFilters()" aria-label="Filter rig work order"
                            class="mk-input w-full h-10 px-3 text-xs font-semibold cursor-pointer">
                        <option value="all">Semua Rig</option>
                        <?php foreach ($rigs as $r): ?>
                            <option value="<?= esc($r['kode']) ?>"><?= esc($r['kode']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filter Status Pills -->
                <div class="flex items-center gap-1.5 flex-wrap shrink-0">
                    <button type="button" onclick="setWoStatusFilter('all')" id="btnFilterWoAll"
                            class="mk-filter-pill is-active h-10 px-3 rounded-lg text-[11px] font-semibold font-mono cursor-pointer whitespace-nowrap">
                        Semua <span class="opacity-70"><?= count($workOrderList ?? []) ?></span>
                    </button>
                    <button type="button" onclick="setWoStatusFilter('active')" id="btnFilterWoActive"
                            class="mk-filter-pill h-10 px-3 rounded-lg text-[11px] font-semibold font-mono cursor-pointer whitespace-nowrap">
                        Aktif <span class="opacity-70"><?= count(array_filter($workOrderList ?? [], fn($w) => $w['status'] === 'active')) ?></span>
                    </button>
                    <button type="button" onclick="setWoStatusFilter('completed')" id="btnFilterWoCompleted"
                            class="mk-filter-pill h-10 px-3 rounded-lg text-[11px] font-semibold font-mono cursor-pointer whitespace-nowrap">
                        BAST <span class="opacity-70"><?= count(array_filter($workOrderList ?? [], fn($w) => $w['status'] === 'completed')) ?></span>
                    </button>
                </div>
            </div>

            <!-- Tombol Tambah Work Order -->
            <button type="button" onclick="openModalTambahWorkOrder()"
                    class="h-10 px-4 rounded-lg bg-purple-600 hover:bg-purple-500 active:scale-[0.98] text-white font-bold text-xs flex items-center justify-center gap-2 transition cursor-pointer shrink-0 whitespace-nowrap shadow-sm">
                <i class="fa-solid fa-plus text-[11px]"></i>
                <span>Tambah Work Order</span>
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
                <!-- WO Card: 3 bagian (kiri info · tengah kalkulasi · kanan nilai+aksi) -->
                <div class="wo-card mk-surface-card p-4 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] hover:border-purple-300 dark:hover:border-purple-500/40 transition-all duration-200 shadow-sm space-y-3"
                     data-status="<?= esc($wo['status']) ?>"
                     data-rig="<?= esc($wo['rig_kode']) ?>"
                     data-search="<?= esc($searchContent) ?>">

                    <!-- Header: Rig badge · No WO · Induk + status -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 dark:border-slate-800/80 pb-2.5">
                        <div class="flex items-center gap-2 flex-wrap min-w-0">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10.5px] font-mono font-bold bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/25 shrink-0">
                                <i class="fa-solid fa-oil-well text-[9px]"></i>
                                <?= esc($wo['rig_kode']) ?>
                            </span>
                            <span class="font-mono text-[11.5px] font-extrabold text-slate-900 dark:text-white truncate flex items-center gap-1.5 min-w-0" title="<?= esc($wo['wo_number']) ?>">
                                <i class="fa-solid fa-file-contract text-purple-500 text-[10px] shrink-0"></i>
                                <span class="truncate"><?= esc($wo['wo_number']) ?></span>
                            </span>
                            <span class="text-[10.5px] font-mono text-slate-400 hidden lg:inline truncate">
                                &bull; <?= esc($wo['nomor_kontrak']) ?>
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5 flex-wrap shrink-0">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-mono font-bold <?= $wo['status_badge'] ?>">
                                <span class="w-1.5 h-1.5 rounded-full <?= $isCompleted ? 'bg-blue-400' : 'bg-emerald-400' ?>"></span>
                                <?= esc($wo['status_label']) ?>
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-mono font-bold <?= $wo['invoice_badge'] ?>" title="Tahapan Penagihan Invoice">
                                <i class="fa-solid fa-file-invoice-dollar text-[9px]"></i>
                                <?= esc($wo['invoice_label']) ?>
                            </span>
                            <?php if ($isLocked): ?>
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[10px] font-mono bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700" title="Audit Lock Aktif: WO telah BAST atau Kontrak diarsipkan (Read-Only)">
                                    <i class="fa-solid fa-lock text-[9px] text-amber-500"></i>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Body: 3 kolom tegas (info · kalkulasi · nilai) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 lg:gap-3 items-stretch">

                        <!-- KIRI (5/12): item, periode, skema, catatan -->
                        <div class="lg:col-span-5 min-w-0 flex flex-col justify-center gap-1">
                            <h3 class="text-[13px] font-extrabold text-slate-900 dark:text-white leading-snug line-clamp-2" title="<?= esc($wo['item_name']) ?>">
                                <?= esc($wo['item_name']) ?>
                            </h3>
                            <div class="flex items-center gap-1.5 flex-wrap text-[10.5px] text-slate-500 dark:text-slate-400 font-mono">
                                <span class="truncate"><?= esc($wo['periode_formatted']) ?></span>
                                <span class="px-1.5 py-0.5 rounded text-[9.5px] font-bold bg-slate-100 dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    <?= ($wo['charge_type'] === 'daily_lump_sum') ? 'Daily Lump Sum' : 'Actual Usage' ?>
                                </span>
                            </div>
                            <?php if (!empty($wo['notes'])): ?>
                                <p class="text-[10.5px] text-slate-500 dark:text-slate-400 line-clamp-1 italic" title="<?= esc($wo['notes']) ?>">
                                    <i class="fa-regular fa-comment-dots text-slate-400 mr-1"></i><?= esc($wo['notes']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- TENGAH (4/12): rumus kalkulasi -->
                        <div class="lg:col-span-4 p-2.5 rounded-lg bg-slate-50/90 dark:bg-white/[0.02] border border-slate-100 dark:border-white/[0.05] flex flex-col justify-center gap-0.5 min-w-0">
                            <span class="text-[9.5px] uppercase font-bold text-slate-400 tracking-wider font-mono">Kalkulasi Tarif</span>
                            <div class="text-[11.5px] font-mono font-bold text-slate-800 dark:text-slate-200 tabular-nums truncate"
                                 title="<?= esc($wo['qty_days_formatted']) ?> Hari × <?= esc($wo['unit_rate_formatted']) ?>">
                                <?= esc($wo['qty_days_formatted']) ?> Hr &times; <?= esc($wo['unit_rate_formatted']) ?>
                            </div>
                        </div>

                        <!-- KANAN (3/12): total nilai -->
                        <div class="lg:col-span-3 p-2.5 rounded-lg bg-purple-50/60 dark:bg-purple-500/[0.06] border border-purple-200/60 dark:border-purple-500/20 flex flex-col justify-center gap-0.5 min-w-0 lg:text-right">
                            <span class="text-[9.5px] uppercase font-bold text-purple-600 dark:text-purple-400 tracking-wider font-mono">Total Nilai WO</span>
                            <div class="text-sm sm:text-base font-black font-mono text-purple-600 dark:text-purple-300 tabular-nums truncate"
                                 title="<?= esc($wo['total_value_formatted']) ?>">
                                <?= esc($wo['total_value_formatted']) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Footer: SPK kiri · aksi kanan (jarak lega) -->
                    <div class="pt-2.5 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <?php if ($hasSpkFile): ?>
                                <button type="button" onclick="openModalPreviewSpk(<?= (int)$wo['id'] ?>, '<?= esc($wo['wo_number'], 'js') ?>', '<?= esc($wo['attachment_spk'], 'js') ?>')"
                                        class="h-8 px-2.5 rounded-lg bg-purple-50 hover:bg-purple-100 dark:bg-purple-500/10 dark:hover:bg-purple-500/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/20 font-bold text-[11px] flex items-center gap-1.5 transition cursor-pointer whitespace-nowrap">
                                    <i class="fa-solid fa-file-pdf text-purple-500 text-[11px]"></i>
                                    <span>SPK</span>
                                </button>
                            <?php else: ?>
                                <span class="text-[10.5px] font-mono text-slate-400 italic truncate">
                                    <i class="fa-regular fa-file text-[10px] mr-1"></i>Tanpa lampiran
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center gap-1.5 flex-wrap">
                            <?php if ($wo['invoice_status'] === 'unbilled'): ?>
                                <button type="button" onclick="kirimWoKePipeline(<?= (int)$wo['id'] ?>, '<?= esc($wo['wo_number'], 'js') ?>')"
                                        class="h-8 px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 dark:bg-amber-500/10 dark:hover:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-500/30 font-bold text-[11px] flex items-center gap-1.5 transition cursor-pointer whitespace-nowrap"
                                        title="Kirim WO ke Pipeline Tagihan (Tahap Prepare to CA)">
                                    <i class="fa-solid fa-diagram-project text-amber-500 text-[11px]"></i>
                                    <span>Pipeline</span>
                                </button>
                            <?php endif; ?>

                            <?php if ($wo['status'] === 'active'): ?>
                                <button type="button" onclick="konfirmasiSelesaikanWo(<?= (int)$wo['id'] ?>, '<?= esc($wo['wo_number'], 'js') ?>')"
                                        class="h-8 px-2.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white dark:bg-blue-500/10 dark:hover:bg-blue-600 dark:text-blue-300 font-bold text-[11px] border border-blue-200 dark:border-blue-500/20 transition cursor-pointer whitespace-nowrap"
                                        title="Selesaikan WO (BAST) & Aktifkan Audit Lock">
                                    <i class="fa-solid fa-circle-check text-[11px] mr-1"></i>
                                    <span>BAST</span>
                                </button>
                            <?php endif; ?>

                            <?php if (!$isLocked): ?>
                                <button type="button" onclick="openModalEditWorkOrder(<?= (int)$wo['id'] ?>)"
                                        class="h-8 w-8 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-white/[0.05] dark:hover:bg-white/[0.1] text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-white/[0.08] flex items-center justify-center transition cursor-pointer"
                                        title="Edit Work Order">
                                    <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                                </button>
                                <button type="button" onclick="konfirmasiHapusWo(<?= (int)$wo['id'] ?>, '<?= esc($wo['wo_number'], 'js') ?>')"
                                        class="h-8 w-8 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white dark:bg-rose-500/10 dark:hover:bg-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20 flex items-center justify-center transition cursor-pointer"
                                        title="Hapus Work Order">
                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
