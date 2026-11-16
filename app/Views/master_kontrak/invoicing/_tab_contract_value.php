<!-- ─── TAB 1: CONTRACT VALUE STATUS & ESTIMASI HABIS BUDGET (EOC) ─── -->
<!-- Senior-Proof, Modern Card Grid, Zero Horizontal Scroll           -->
<div class="space-y-6">

    <!-- 01. EXECUTIVE KPI SUMMARY CARDS (PAGU, TERTAGIH, TERBAYAR, OUTSTANDING, SISA PAGU) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
        <!-- 1. Pagu Kontrak -->
        <div class="mk-surface-card p-4 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold">TOTAL PAGU KONTRAK</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_contract_value'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 truncate">Total seluruh kontrak aktif &amp; transisi</p>
            </div>
        </div>

        <!-- 2. Total Invoice Value -->
        <div class="mk-surface-card p-4 rounded-2xl border border-sky-200/80 dark:border-sky-500/25 bg-sky-50/40 dark:bg-sky-950/20 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-sky-700 dark:text-sky-400 font-bold">TOTAL INVOICE VALUE</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-sky-700 dark:text-sky-300 font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_invoice_value'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-sky-600/70 dark:text-slate-400 mt-0.5 truncate">Akumulasi tagihan terbit</p>
            </div>
        </div>

        <!-- 3. Total Terbayar -->
        <div class="mk-surface-card p-4 rounded-2xl border border-emerald-200/80 dark:border-emerald-500/25 bg-emerald-50/40 dark:bg-emerald-950/20 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-emerald-700 dark:text-emerald-400 font-bold">INVOICE PAYMENT (DIBAYAR)</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-emerald-700 dark:text-emerald-400 font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_invoice_paid'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-emerald-600/70 dark:text-slate-400 mt-0.5 truncate">Kas masuk resmi PHR</p>
            </div>
        </div>

        <!-- 4. Outstanding -->
        <div class="mk-surface-card p-4 rounded-2xl border border-amber-200/80 dark:border-amber-500/25 bg-amber-50/40 dark:bg-amber-950/20 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-amber-700 dark:text-amber-400 font-bold">OUTSTANDING INVOICE</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-amber-700 dark:text-amber-400 font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_outstanding'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-amber-600/70 dark:text-slate-400 mt-0.5 truncate">Tagihan dalam proses pencairan</p>
            </div>
        </div>

        <!-- 5. Sisa Pagu -->
        <div class="mk-surface-card p-4 rounded-2xl border border-purple-200/80 dark:border-purple-500/25 bg-purple-50/40 dark:bg-purple-950/20 shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-purple-700 dark:text-purple-400 font-bold">REMAINING BUDGET</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-purple-700 dark:text-purple-300 font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_remaining'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-purple-600/70 dark:text-slate-400 mt-0.5 truncate">Sisa alokasi pagu tersedia</p>
            </div>
        </div>
    </div>

    <!-- 02. TOOLBAR: PENCARIAN CEPAT, FILTER STATUS & TOMBOL EXPORT EXCEL -->
    <div class="mk-surface-card p-4 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] shadow-xs flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1 min-w-0">
            <!-- Search Box (Rig / Nomor Kontrak) -->
            <div class="relative flex-1 min-w-[220px] sm:min-w-[280px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="searchCvInput" oninput="filterContractCards()"
                       placeholder="Cari Rig (misal: BMS#10) atau No. Kontrak..."
                       class="mk-input w-full h-11 pl-9 pr-4 text-xs font-medium">
            </div>

            <!-- Filter Status Pills -->
            <?php
            $countTotal = count($contractValueList ?? []);
            $countAman = count(array_filter($contractValueList ?? [], fn($x) => !$x['is_overburn'] && $x['remaining_value'] > 0));
            $countOverburn = count(array_filter($contractValueList ?? [], fn($x) => $x['is_overburn']));
            $countHabis = count(array_filter($contractValueList ?? [], fn($x) => $x['remaining_value'] <= 0));
            ?>
            <div class="flex items-center gap-1.5 flex-wrap">
                <button type="button" onclick="setCvStatusFilter('all', this)"
                        class="cv-filter-btn is-active h-11 px-3.5 rounded-xl text-xs font-semibold font-mono bg-blue-600 text-white cursor-pointer transition">
                    Semua (<span id="cvTotalAll"><?= $countTotal ?></span>)
                </button>
                <button type="button" onclick="setCvStatusFilter('aman', this)"
                        class="cv-filter-btn h-11 px-3.5 rounded-xl text-xs font-semibold font-mono bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 cursor-pointer transition">
                    Aman (<?= $countAman ?>)
                </button>
                <button type="button" onclick="setCvStatusFilter('overburn', this)"
                        class="cv-filter-btn h-11 px-3.5 rounded-xl text-xs font-semibold font-mono bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 cursor-pointer transition">
                    Over-burn (<?= $countOverburn ?>)
                </button>
                <?php if ($countHabis > 0): ?>
                <button type="button" onclick="setCvStatusFilter('habis', this)"
                        class="cv-filter-btn h-11 px-3.5 rounded-xl text-xs font-semibold font-mono bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 cursor-pointer transition">
                    Pagu Habis (<?= $countHabis ?>)
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tombol Export Excel Invoicing (Kanan) -->
        <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
            <span class="text-xs font-mono text-slate-500 dark:text-slate-400">
                Menampilkan <strong id="cvVisibleCount" class="text-slate-800 dark:text-slate-200"><?= $countTotal ?></strong> Rig
            </span>
            <a href="<?= base_url('master-kontrak/export-invoicing?bulan=' . ($bulan ?? 9) . '&tahun=' . ($tahun ?? 2026)) ?>"
               class="h-11 px-4 sm:px-5 rounded-xl bg-emerald-600 hover:bg-emerald-500 active:scale-95 text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all shadow-md shadow-emerald-950/20 shrink-0 cursor-pointer border border-emerald-500/40"
               title="Download Excel Sesuai Format Baku Report Invoicing Period Sept 2026.xlsx">
                <i class="fa-solid fa-file-excel text-sm"></i>
                <span>Export Excel Invoicing</span>
            </a>
        </div>
    </div>

    <!-- 03. DAFTAR CARD MINIMALIS RIG & STATUS BUDGET (ZERO HORIZONTAL SCROLL) -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4" id="cvCardsContainer">
        <?php foreach ($contractValueList as $c): ?>
            <?php
            $pagu      = (float)$c['contract_value'];
            $invVal    = (float)$c['invoice_value'];
            $invPay    = (float)$c['invoice_payment'];
            $outVal    = (float)$c['outstanding'];
            $remVal    = (float)$c['remaining_value'];
            $odrVal    = (float)$c['odr'];
            $daysVal   = (float)$c['days'];
            $monthsVal = (float)$c['months'];

            // Persentase serapan pagu
            $pctUsed = $pagu > 0 ? min(100, max(0, round(($invVal / $pagu) * 100, 1))) : 0;
            $pctRemain = round(100 - $pctUsed, 1);

            // Status filter category
            if ($remVal <= 0) {
                $statusCat = 'habis';
            } elseif ($c['is_overburn']) {
                $statusCat = 'overburn';
            } else {
                $statusCat = 'aman';
            }
            ?>

            <!-- Card Kontrak & Budget Rig -->
            <div class="cv-card bg-white dark:bg-[#0c1018] rounded-2xl border border-slate-200/80 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/[0.18] p-4 sm:p-5 flex flex-col justify-between space-y-4 transition-all duration-200 shadow-xs hover:shadow-md <?= $c['is_overburn'] ? 'border-l-4 !border-l-rose-500' : '' ?>"
                 data-rig="<?= esc(strtoupper($c['rig_kode'])) ?>"
                 data-kontrak="<?= esc(strtoupper($c['nomor_kontrak'])) ?>"
                 data-nama="<?= esc(strtolower($c['nama_kontrak'] . ' ' . $c['nama_rig'])) ?>"
                 data-status="<?= $statusCat ?>">

                <!-- ── 1. BARIS ATAS: IDENTITAS & STATUS BUDGET / EOC ── -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-3 border-b border-slate-100 dark:border-white/[0.06]">
                    <!-- Kiri: Foto Logo Besmindo, Rig Code, Nomor Kontrak, Periode Kontrak -->
                    <div class="flex items-center gap-2 flex-wrap min-w-0">
                        <div class="w-7 h-7 rounded-lg bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 p-0.5 flex items-center justify-center shrink-0 shadow-2xs">
                            <img src="<?= base_url('assets/img/bms_emblem_transparent.png') ?>" alt="Logo Besmindo" class="w-full h-full object-contain">
                        </div>

                        <!-- Badge Rig -->
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-500/10 dark:bg-blue-500/15 border border-blue-500/25 text-blue-700 dark:text-blue-300 font-mono font-bold text-xs tracking-tight shrink-0">
                            <?= esc($c['rig_kode']) ?>
                        </span>

                        <!-- Nomor Kontrak -->
                        <span class="font-mono font-extrabold text-xs text-slate-900 dark:text-white tracking-tight" title="<?= esc($c['nama_kontrak']) ?>">
                            <?= esc($c['nomor_kontrak']) ?>
                        </span>

                        <!-- Periode Kontrak -->
                        <span class="inline-flex items-center gap-1 text-[11px] font-mono text-slate-500 dark:text-slate-400">
                            <i class="fa-regular fa-calendar text-[10px]"></i>
                            <?= date('d/m/Y', strtotime($c['tanggal_mulai'])) ?> – <?= date('d/m/Y', strtotime($c['tanggal_selesai'])) ?>
                        </span>

                        <!-- Remarks jika ada (misal: EOC, Kontrak Baru) -->
                        <?php if (!empty($c['remarks'])): ?>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                <?= esc($c['remarks']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Kanan: Status Budget & Tanggal EOC -->
                    <div class="shrink-0 flex items-center justify-between sm:justify-end gap-2.5">
                        <?php if ($remVal <= 0): ?>
                            <span class="px-2.5 py-1 rounded-lg text-[10.5px] font-mono font-extrabold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                                PAGU HABIS
                            </span>
                        <?php elseif ($c['is_overburn']): ?>
                            <div class="text-right">
                                <span class="block text-[11px] font-mono font-bold text-rose-600 dark:text-rose-400 leading-tight">
                                    Est. Habis: <?= date('d/m/Y', strtotime($c['est_finish_date'])) ?>
                                </span>
                                <span class="block text-[10px] font-mono text-slate-500 dark:text-slate-400 leading-tight">
                                    Tgl EOC: <?= date('d/m/Y', strtotime($c['eoc_date'])) ?>
                                </span>
                            </div>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-mono font-black bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 flex items-center gap-1 shrink-0"
                                  title="Budget diperkirakan habis <?= abs($c['diff_days_eoc']) ?> hari lebih cepat sebelum kontrak berakhir!">
                                <i class="fa-solid fa-fire text-rose-500 text-[10px]"></i>
                                OVER-BURN
                            </span>
                        <?php else: ?>
                            <div class="text-right">
                                <span class="block text-[11px] font-mono font-bold text-emerald-600 dark:text-emerald-400 leading-tight">
                                    Est. Habis: <?= date('d/m/Y', strtotime($c['est_finish_date'])) ?>
                                </span>
                                <span class="block text-[10px] font-mono text-slate-500 dark:text-slate-400 leading-tight">
                                    Tgl EOC: <?= date('d/m/Y', strtotime($c['eoc_date'])) ?>
                                </span>
                            </div>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-mono font-black bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30 flex items-center gap-1 shrink-0"
                                  title="Budget mencukupi hingga akhir periode kontrak resmi">
                                <i class="fa-solid fa-shield-check text-emerald-500 text-[10px]"></i>
                                AMAN
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ── 2. BARIS TENGAH: PROGRESS SERAPAN PAGU KONTRAK ── -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs font-mono">
                        <div>
                            <span class="text-[10.5px] uppercase tracking-wider text-slate-500 dark:text-slate-400 block font-semibold">PAGU KONTRAK</span>
                            <span class="font-extrabold text-slate-900 dark:text-white tabular-nums text-sm sm:text-base">
                                Rp <?= number_format($pagu, 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10.5px] uppercase tracking-wider text-slate-500 dark:text-slate-400 block font-semibold">SISA PAGU (REMAINING)</span>
                            <span class="font-extrabold <?= $remVal < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-purple-700 dark:text-purple-300' ?> tabular-nums text-sm sm:text-base">
                                Rp <?= number_format($remVal, 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>

                    <!-- Progress Bar Tipis -->
                    <div class="w-full bg-slate-100 dark:bg-slate-800/80 rounded-full h-2 overflow-hidden flex" title="<?= $pctUsed ?>% Pagu Terpakai">
                        <div class="h-2 rounded-full transition-all duration-300 <?= $c['is_overburn'] ? 'bg-gradient-to-r from-amber-500 to-rose-500' : 'bg-gradient-to-r from-blue-500 to-emerald-500' ?>"
                             style="width: <?= $pctUsed ?>%"></div>
                    </div>

                    <div class="flex items-center justify-between text-[10.5px] font-mono text-slate-500 dark:text-slate-400">
                        <span>Serapan: <strong class="text-slate-900 dark:text-slate-200"><?= $pctUsed ?>%</strong></span>
                        <span>Sisa Budget: <strong class="text-slate-900 dark:text-slate-200"><?= $pctRemain ?>%</strong></span>
                    </div>
                </div>

                <!-- ── 3. BARIS BAWAH: GRID 4 MINI-METRIK SEJAJAR & LEGA ── -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-3 border-t border-slate-100 dark:border-white/[0.06] bg-slate-50/60 dark:bg-white/[0.02] p-3 rounded-xl">
                    <!-- Metric 1: Invoice Value (Biru) -->
                    <div class="space-y-0.5">
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-sky-700 dark:text-sky-400 font-bold block">1. INVOICE VALUE</span>
                        <span class="text-xs sm:text-[13px] font-black text-sky-700 dark:text-sky-300 font-mono tabular-nums block truncate" title="Rp <?= number_format($invVal, 0, ',', '.') ?>">
                            Rp <?= number_format($invVal, 0, ',', '.') ?>
                        </span>
                        <span class="text-[9.5px] text-slate-500 dark:text-slate-400 block truncate">Total tertagih</span>
                    </div>

                    <!-- Metric 2: Invoice Payment (Hijau) -->
                    <div class="space-y-0.5">
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-emerald-700 dark:text-emerald-400 font-bold block">2. INVOICE PAYMENT</span>
                        <span class="text-xs sm:text-[13px] font-black text-emerald-700 dark:text-emerald-400 font-mono tabular-nums block truncate" title="Rp <?= number_format($invPay, 0, ',', '.') ?>">
                            Rp <?= number_format($invPay, 0, ',', '.') ?>
                        </span>
                        <span class="text-[9.5px] text-slate-500 dark:text-slate-400 block truncate">Kas masuk resmi</span>
                    </div>

                    <!-- Metric 3: Outstanding (Oranye / Netral) -->
                    <div class="space-y-0.5">
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-amber-700 dark:text-amber-400 font-bold block">3. OUTSTANDING</span>
                        <span class="text-xs sm:text-[13px] font-black <?= $outVal > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400' ?> font-mono tabular-nums block truncate" title="Rp <?= number_format($outVal, 0, ',', '.') ?>">
                            Rp <?= number_format($outVal, 0, ',', '.') ?>
                        </span>
                        <span class="text-[9.5px] text-slate-500 dark:text-slate-400 block truncate">
                            <?= $outVal > 0 ? 'Dalam proses' : 'Nihil' ?>
                        </span>
                    </div>

                    <!-- Metric 4: ODR & Sisa Durasi -->
                    <div class="space-y-0.5">
                        <span class="text-[9.5px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold block">4. ODR &amp; SISA DURASI</span>
                        <span class="text-xs sm:text-[13px] font-black text-slate-900 dark:text-slate-100 font-mono tabular-nums block truncate" title="Tarif ODR: Rp <?= number_format($odrVal, 0, ',', '.') ?> / hari">
                            Rp <?= number_format($odrVal, 0, ',', '.') ?><span class="text-[10px] font-normal text-slate-400">/hr</span>
                        </span>
                        <span class="text-[9.5px] font-mono font-semibold text-slate-600 dark:text-slate-300 block truncate" title="<?= number_format($daysVal, 1) ?> Hari / <?= number_format($monthsVal, 1) ?> Bulan">
                            <?= number_format($daysVal, 1) ?> Hari &bull; <?= number_format($monthsVal, 1) ?> Bln
                        </span>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty State jika hasil pencarian kosong -->
    <div id="cvEmptyState" class="hidden mk-surface-card p-12 text-center space-y-3 rounded-2xl border border-slate-200 dark:border-slate-800">
        <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center text-xl">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">Tidak Ada Data Rig yang Cocok</h4>
        <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto">
            Silakan sesuaikan kata kunci pencarian atau ubah filter status di atas.
        </p>
    </div>

</div>

<!-- ── 04. CLIENT-SIDE SEARCH & FILTER SCRIPT (VANILLA JS) ── -->
<script>
window.currentCvFilter = 'all';

function filterContractCards() {
    const q = (document.getElementById('searchCvInput')?.value || '').toLowerCase().trim();
    const status = window.currentCvFilter || 'all';
    const cards = document.querySelectorAll('.cv-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const rig = (card.getAttribute('data-rig') || '').toLowerCase();
        const kontrak = (card.getAttribute('data-kontrak') || '').toLowerCase();
        const nama = (card.getAttribute('data-nama') || '').toLowerCase();
        const cardStatus = card.getAttribute('data-status') || '';

        const matchesQuery = !q || rig.includes(q) || kontrak.includes(q) || nama.includes(q);
        const matchesStatus = (status === 'all') || (cardStatus === status);

        if (matchesQuery && matchesStatus) {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });

    const countEl = document.getElementById('cvVisibleCount');
    if (countEl) countEl.innerText = visibleCount;

    const emptyEl = document.getElementById('cvEmptyState');
    if (emptyEl) emptyEl.classList.toggle('hidden', visibleCount > 0);
}

function setCvStatusFilter(status, btn) {
    window.currentCvFilter = status;
    document.querySelectorAll('.cv-filter-btn').forEach(b => {
        b.classList.remove('is-active', 'bg-blue-600', 'text-white');
        b.classList.add('bg-slate-100', 'hover:bg-slate-200', 'dark:bg-slate-800', 'dark:hover:bg-slate-700', 'text-slate-600', 'dark:text-slate-300');
    });
    btn.classList.add('is-active', 'bg-blue-600', 'text-white');
    btn.classList.remove('bg-slate-100', 'hover:bg-slate-200', 'dark:bg-slate-800', 'dark:hover:bg-slate-700', 'text-slate-600', 'dark:text-slate-300');
    filterContractCards();
}
</script>
