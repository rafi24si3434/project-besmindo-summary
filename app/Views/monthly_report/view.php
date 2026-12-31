<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$bulanList = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$prevBulan = $bulan - 1;
$prevTahun = $tahun;
if ($prevBulan < 1) {
    $prevBulan = 12;
    $prevTahun--;
}

$nextBulan = $bulan + 1;
$nextTahun = $tahun;
if ($nextBulan > 12) {
    $nextBulan = 1;
    $nextTahun++;
}

// Capaian terhadap target = (Revenue ODR + Revenue WO) / Target. Bukan ODR saja.
// $revPct tidak di-cap 100% agar over-achievement terlihat apa adanya (mis. 521%).
$revPct = $totRevTarget > 0
    ? round(((($totRevGrandTotal ?? $totRevActual) / $totRevTarget) * 100), 1)
    : 0;
$productiveHoursAll = $totMiru + $totOps;
$productivePctAll   = $totJam > 0 ? round(($productiveHoursAll / $totJam) * 100, 1) : 0;
$dtHoursAll         = $totSbwc + $totUnpaid;
$dtPctAll           = $totJam > 0 ? round(($dtHoursAll / $totJam) * 100, 1) : 0;
$targetRau          = isset($rauSetting['target_percent']) ? (float)$rauSetting['target_percent'] : 95.00;
$targetReliability  = isset($rauSetting['target_reliability']) ? (float)$rauSetting['target_reliability'] : 99.00;
$targetAvailability = isset($rauSetting['target_availability']) ? (float)$rauSetting['target_availability'] : 98.00;
$targetUtilization  = isset($rauSetting['target_utilization']) ? (float)$rauSetting['target_utilization'] : 90.00;
$maxUnpaidHours     = isset($rauSetting['max_unpaid_hours']) ? (float)$rauSetting['max_unpaid_hours'] : 16.00;
$maxLvUnpaidHours   = isset($rauSetting['max_lv_unpaid_hours']) ? (float)$rauSetting['max_lv_unpaid_hours'] : 3.00;
$colorPass          = $rauSetting['color_pass'] ?? 'emerald';
$colorFail          = $rauSetting['color_fail'] ?? 'red';

$decodeRemarkDisplay = static function (?string $raw): string {
    $raw = trim((string)$raw);
    if ($raw === '') return '-';
    $dec = json_decode($raw, true);
    if (is_array($dec) && (isset($dec['notes']) || isset($dec['schedule_mtc']))) {
        $items = [];
        foreach (($dec['notes'] ?? []) as $ni) {
            $lbl = trim(($ni['lokasi'] ?? '') . ' ' . ($ni['tanggal'] ?? ''));
            $txt = trim(($ni['isi'] ?? '') . ' ' . ($ni['waktu'] ?? ''));
            if ($txt !== '') {
                $items[] = ($lbl !== '' ? "[{$lbl}] " : '') . $txt;
            }
        }
        return !empty($items) ? implode(' | ', $items) : '-';
    }
    return $raw;
};
?>

<style>
    .dr-filter-panel {
        background-color: var(--card);
        border: 1.5px solid var(--border-strong);
        border-radius: 16px;
        box-shadow: var(--shadow-sm);
    }
    .dr-stat-card {
        background-color: var(--card);
        border: 1.5px solid var(--border-strong);
        border-radius: 16px;
        box-shadow: var(--shadow-sm);
        transition: border-color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
    }
    .dr-stat-card:hover {
        border-color: #3b82f6;
        box-shadow: 0 8px 20px -6px rgba(37, 99, 235, 0.14);
    }
    .dr-filter-label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--muted-foreground);
        margin-bottom: 6px;
    }
    .dr-filter-select {
        display: block;
        width: 100%;
        height: 44px;
        padding: 0 14px;
        border-radius: 12px !important;
        background-color: var(--background) !important;
        border: 1.5px solid var(--border-strong) !important;
        color: var(--foreground) !important;
        font-size: 14px !important;
        font-weight: 800 !important;
        transition: border-color 150ms ease, box-shadow 150ms ease;
        cursor: pointer;
    }
    .dr-filter-select:hover {
        border-color: #3b82f6 !important;
    }
    .dr-filter-select:focus {
        outline: none !important;
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18) !important;
    }
    .dr-step-btn {
        height: 44px;
        padding: 0 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border-radius: 12px;
        background-color: var(--background);
        border: 1.5px solid var(--border-strong);
        color: var(--foreground);
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
        transition: all 150ms ease;
        cursor: pointer;
        text-decoration: none;
    }
    .dr-step-btn:hover {
        border-color: #2563eb;
        background-color: rgba(37, 99, 235, 0.08);
        color: #2563eb;
    }
    .dr-action-secondary {
        height: 42px;
        background-color: var(--background);
        border: 1.5px solid var(--border-strong);
        color: var(--foreground);
    }
    .dr-action-secondary:hover {
        border-color: #2563eb;
        background-color: rgba(37, 99, 235, 0.08);
    }
    .mr-segmented-group {
        background-color: var(--background);
        border: 1.5px solid var(--border-strong);
        padding: 4px;
        border-radius: 12px;
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px;
    }
    .mr-tab-pill {
        padding: 9px 15px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--muted-foreground);
        background: transparent;
        border: 1px solid transparent;
        transition: all 150ms ease;
        cursor: pointer;
        user-select: none;
        white-space: nowrap;
    }
    .mr-tab-pill:hover {
        color: var(--foreground);
        background-color: rgba(148, 163, 184, 0.12);
    }
    .mr-tab-pill.active {
        background-color: #2563eb !important;
        color: #ffffff !important;
        border-color: #1d4ed8 !important;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
    }
    .mr-tab-pill.active i {
        color: #ffffff !important;
    }
</style>

<div class="ui-screen ui-screen--report space-y-5">

    <!-- ═══ 1. PANEL KONTROL & FILTER PERIODE BULANAN (SERAGAM DENGAN DAILY REPORT) ═══ -->
    <div class="dr-filter-panel p-4 sm:p-5 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3 border-b" style="border-color: var(--border);">
            <div class="flex items-start sm:items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-500 text-base shrink-0 shadow-inner">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-0.5 rounded-md bg-amber-500/15 text-amber-500 border border-amber-500/30 text-[10px] font-mono font-extrabold uppercase tracking-wider">
                            MONTHLY SUMMARY RAU
                        </span>
                        <span class="text-[11px] font-semibold" style="color: var(--muted-foreground);">
                            <?= count($summaries) ?> armada rig
                        </span>
                    </div>
                    <h2 class="text-base sm:text-lg font-black tracking-tight mt-0.5" style="color: var(--foreground);">
                        Summary Report Operation RIG BMS — <span class="text-amber-500"><?= $bulanList[$bulan] ?> <?= $tahun ?></span>
                    </h2>
                </div>
            </div>

            <!-- Tombol Aksi Utama (Hitung Ulang & Export Excel) -->
            <div class="flex flex-wrap items-center gap-2">
                <form action="<?= base_url('monthly-report/hitung') ?>" method="POST" class="inline m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="bulan" value="<?= $bulan ?>">
                    <input type="hidden" name="tahun" value="<?= $tahun ?>">
                    <button type="submit"
                        class="dr-action-secondary !h-9 !px-3 rounded-lg text-[11.5px] font-bold flex items-center gap-1.5 transition cursor-pointer whitespace-nowrap">
                        <i class="fa-solid fa-arrows-rotate text-sky-500 text-[10px]"></i>
                        <span>Sinkron &amp; Hitung Ulang</span>
                    </button>
                </form>

                <button type="button" onclick="openModalKebijakanMutu()"
                    class="dr-action-secondary !h-9 !px-3 rounded-lg text-[11.5px] font-bold flex items-center gap-1.5 transition cursor-pointer border border-blue-500/40 text-blue-600 dark:text-blue-400 hover:border-blue-500 whitespace-nowrap"
                    title="Lihat Standar Kebijakan Mutu Resmi PT. BMS (Drilling & Workover)">
                    <i class="fa-solid fa-award text-amber-500 text-[10px]"></i>
                    <span>Kebijakan Mutu</span>
                </button>

                <button type="button" onclick="openModalTargetRau()"
                    class="dr-action-secondary !h-9 !px-3 rounded-lg text-[11.5px] font-bold flex items-center gap-1.5 transition cursor-pointer border border-amber-500/40 text-amber-600 dark:text-amber-400 hover:border-amber-500 whitespace-nowrap"
                    title="Konfigurasi Ambang Batas Target KPI Kebijakan Mutu (RAU 99/98/90% & Unpaid 16h)">
                    <i class="fa-solid fa-bullseye text-amber-500 text-[10px]"></i>
                    <span>Target: <strong class="tabular-nums font-mono"><?= number_format($targetReliability, 0) ?>/<?= number_format($targetAvailability, 0) ?>/<?= number_format($targetUtilization, 0) ?>%</strong></span>
                </button>

                <button type="button" onclick="openExportModal()"
                    class="!h-9 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[11.5px] font-bold flex items-center gap-1.5 shadow-sm transition cursor-pointer whitespace-nowrap">
                    <i class="fa-solid fa-file-excel text-[10px]"></i>
                    <span>Download Excel</span>
                    <i class="fa-solid fa-chevron-down text-[8px] opacity-80"></i>
                </button>
            </div>
        </div>

        <!-- Baris Pilih Bulan, Tahun, & Navigasi Cepat Bulan -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <!-- Pilih Bulan (4 Col) -->
            <div class="md:col-span-4">
                <label for="selectBulan" class="dr-filter-label">
                    <i class="fa-regular fa-calendar text-sky-500 mr-1"></i> Pilih Bulan Laporan
                </label>
                <select id="selectBulan" onchange="navigateReport()" class="dr-filter-select !h-10 !text-[13px] !px-2.5">
                    <?php foreach ($bulanList as $num => $nama): ?>
                        <option value="<?= $num ?>" <?= $bulan == $num ? 'selected' : '' ?>>
                            <?= sprintf('%02d', $num) ?> — <?= $nama ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Pilih Tahun (3 Col) -->
            <div class="md:col-span-3">
                <label for="selectTahun" class="dr-filter-label">
                    <i class="fa-solid fa-calendar-days text-amber-500 mr-1"></i> Pilih Tahun
                </label>
                <select id="selectTahun" onchange="navigateReport()" class="dr-filter-select !h-10 !text-[13px]">
                    <?php for ($y = 2024; $y <= 2028; $y++): ?>
                        <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>>Tahun <?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <!-- Navigasi Cepat Bulan Sebelumnya / Berikutnya (5 Col) -->
            <div class="md:col-span-5">
                <span class="dr-filter-label">
                    <i class="fa-solid fa-compass text-emerald-500 mr-1"></i> Navigasi Cepat Periode
                </span>
                <div class="flex items-center gap-1.5">
                    <a href="<?= base_url("monthly-report/{$prevBulan}/{$prevTahun}") ?>"
                       class="dr-step-btn flex-1 min-w-0 justify-center !h-10 !px-2">
                        <i class="fa-solid fa-chevron-left text-[10px] shrink-0"></i>
                        <span class="truncate"><?= substr($bulanList[$prevBulan], 0, 3) ?> <?= $prevTahun ?></span>
                    </a>
                    <button type="button" onclick="navigateReport()"
                        class="!h-10 px-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-[11.5px] font-bold flex items-center justify-center gap-1 shadow-sm transition cursor-pointer shrink-0">
                        <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                        <span class="hidden sm:inline">Tampilkan</span>
                    </button>
                    <a href="<?= base_url("monthly-report/{$nextBulan}/{$nextTahun}") ?>"
                       class="dr-step-btn flex-1 min-w-0 justify-center !h-10 !px-2">
                        <span class="truncate"><?= substr($bulanList[$nextBulan], 0, 3) ?> <?= $nextTahun ?></span>
                        <i class="fa-solid fa-chevron-right text-[10px] shrink-0"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ 2. EMPAT KARTU RINGKASAN EKSEKUTIF (COMPACT 3-BARIS) ═══ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3">

        <?php
        // Evaluasi status vs target sekali, dipakai semua card (tanpa query tambahan).
        $okRel = ($avgReliability * 100) >= $targetReliability;
        $okAvl = ($avgAvailability * 100) >= $targetAvailability;
        $okUtl = ($avgUtilization * 100) >= $targetUtilization;
        $okCol = 'text-emerald-600 dark:text-emerald-400';
        $badCol = 'text-red-600 dark:text-rose-400';
        ?>

        <!-- Card 1: Indeks RAU Rata-Rata Armada -->
        <div class="dr-stat-card px-4 py-3.5 flex flex-col h-full min-h-[138px]">
            <div class="flex items-center gap-1.5 mb-1">
                <i class="fa-solid fa-shield-halved text-[10px] text-emerald-500"></i>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-[var(--muted-foreground)]">
                    Indeks RAU Armada
                </span>
            </div>
            <div class="flex items-baseline gap-1.5">
                <span class="text-2xl font-bold tabular-nums <?= $okRel ? $okCol : $badCol ?>">
                    <?= number_format($avgReliability * 100, 1) ?>%
                </span>
                <span class="text-[11px] font-semibold text-[var(--muted-foreground)]">Reliability</span>
            </div>
            <div class="flex flex-wrap items-center content-start gap-x-1.5 gap-y-0.5 text-[11px] tabular-nums text-[var(--muted-foreground)] flex-wrap mt-auto pt-2 border-t border-[var(--border)]">
                <span>AVL: <strong class="<?= $okAvl ? $okCol : $badCol ?>"><?= number_format($avgAvailability * 100, 1) ?>%</strong> <span class="opacity-70">(&ge;<?= (int)$targetAvailability ?>%)</span></span>
                <span class="opacity-40">&bull;</span>
                <span>UTL: <strong class="<?= $okUtl ? $okCol : $badCol ?>"><?= number_format($avgUtilization * 100, 1) ?>%</strong> <span class="opacity-70">(&ge;<?= (int)$targetUtilization ?>%)</span></span>
            </div>
        </div>

        <!-- Card 2: Total Realisasi Revenue vs Target (ODR + WO) -->
        <div class="dr-stat-card px-4 py-3.5 flex flex-col h-full min-h-[138px]">
            <div class="flex items-center gap-1.5 mb-1">
                <i class="fa-solid fa-sack-dollar text-[10px] text-amber-500"></i>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-[var(--muted-foreground)]">
                    Estimasi Revenue (ODR + WO)
                </span>
            </div>
            <div class="flex items-baseline gap-1.5 min-w-0">
                <span class="text-2xl font-bold tabular-nums text-amber-500 truncate"
                      title="Total Estimasi: Rp <?= number_format($totRevGrandTotal ?? $totRevActual, 0, ',', '.') ?>">
                    Rp <?= number_format($totRevGrandTotal ?? $totRevActual, 0, ',', '.') ?>
                </span>
            </div>
            <div class="flex flex-wrap items-center content-start gap-x-1.5 gap-y-0.5 text-[11px] tabular-nums text-[var(--muted-foreground)] mt-auto pt-2 border-t border-[var(--border)]">
                <span>ODR: <strong class="text-[var(--foreground)]">Rp <?= number_format(($totRevOdr ?? $totRevActual) / 1_000_000_000, 2, ',', '.') ?>M</strong></span>
                <span class="opacity-40">&bull;</span>
                <span>WO: <strong class="text-purple-600 dark:text-purple-400">Rp <?= number_format(($totRevWo ?? 0) / 1_000_000_000, 2, ',', '.') ?>M</strong></span>
                <span class="opacity-40">&bull;</span>
                <span>Target: <strong>Rp <?= number_format($totRevTarget / 1_000_000_000, 2, ',', '.') ?>M</strong></span>
                <span class="opacity-40">&bull;</span>
                <span>Capaian: <strong class="<?= $revPct >= 100 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' ?>"><?= number_format($revPct, 1) ?>%</strong></span>
            </div>
        </div>

        <!-- Card 3: Total Sumur & Jam Produktif -->
        <div class="dr-stat-card px-4 py-3.5 flex flex-col h-full min-h-[138px]">
            <div class="flex items-center gap-1.5 mb-1">
                <i class="fa-solid fa-oil-well text-[10px] text-sky-500"></i>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-[var(--muted-foreground)]">
                    Total Sumur &amp; Jam Produktif
                </span>
            </div>
            <div class="flex items-baseline gap-1.5">
                <span class="text-2xl font-bold tabular-nums text-sky-500">
                    <?= number_format($totWell, 0, ',', '.') ?>
                </span>
                <span class="text-[11px] font-semibold text-[var(--muted-foreground)]">Sumur (Well Job)</span>
            </div>
            <div class="flex flex-wrap items-center content-start gap-x-1.5 gap-y-0.5 text-[11px] tabular-nums text-[var(--muted-foreground)] flex-wrap mt-auto pt-2 border-t border-[var(--border)]">
                <span>OPS: <strong class="text-emerald-600 dark:text-emerald-400"><?= number_format($totOps, 1) ?>j</strong></span>
                <span class="opacity-40">&bull;</span>
                <span>MIRU: <strong class="text-sky-500"><?= number_format($totMiru, 1) ?>j</strong> (<?= $productivePctAll ?>%)</span>
            </div>
        </div>

        <!-- Card 4: Total Downtime (SBWC & Unpaid) -->
        <div class="dr-stat-card px-4 py-3.5 flex flex-col h-full min-h-[138px]">
            <div class="flex items-center gap-1.5 mb-1">
                <i class="fa-solid fa-triangle-exclamation text-[10px] text-rose-500"></i>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-[var(--muted-foreground)]">
                    Total Downtime / NPT
                </span>
            </div>
            <div class="flex items-baseline gap-1.5">
                <span class="text-2xl font-bold tabular-nums <?= $dtHoursAll > 0.001 ? 'text-red-600 dark:text-rose-400' : 'text-slate-400 dark:text-slate-500' ?>">
                    <?= number_format($dtHoursAll, 2) ?>
                </span>
                <span class="text-[11px] font-semibold text-[var(--muted-foreground)]">Jam (<?= $dtPctAll ?>%)</span>
            </div>
            <div class="flex flex-wrap items-center content-start gap-x-1.5 gap-y-0.5 text-[11px] tabular-nums text-[var(--muted-foreground)] mt-auto pt-2 border-t border-[var(--border)]">
                <span>SBWC: <strong class="<?= $totSbwc > 0.001 ? 'text-red-600 dark:text-rose-400' : 'text-slate-400 dark:text-slate-500' ?>"><?= number_format($totSbwc, 2) ?>j</strong></span>
                <span class="opacity-40">&bull;</span>
                <span>UNPAID: <strong class="<?= $totUnpaid > 0.001 ? 'text-red-600 dark:text-rose-400' : 'text-slate-400 dark:text-slate-500' ?>"><?= number_format($totUnpaid, 2) ?>j</strong></span>
            </div>
        </div>

        <!-- Card 5: Total Jam Yearly MTC (Non-Billable) -->
        <div class="dr-stat-card px-4 py-3.5 flex flex-col h-full min-h-[138px] border-l-4 !border-l-purple-500">
            <div class="flex items-center gap-1.5 mb-1">
                <i class="fa-solid fa-screwdriver-wrench text-[10px] text-purple-500"></i>
                <span class="text-[11px] font-semibold uppercase tracking-wide text-purple-600 dark:text-purple-400">
                    Total Jam Yearly MTC
                </span>
            </div>
            <div class="flex items-baseline gap-1.5">
                <span class="text-2xl font-bold tabular-nums <?= ($totYearly ?? 0) > 0.001 ? 'text-purple-600 dark:text-purple-400' : 'text-slate-400 dark:text-slate-500' ?>">
                    <?= number_format($totYearly ?? 0, 2) ?>
                </span>
                <span class="text-[11px] font-semibold text-[var(--muted-foreground)]">Jam</span>
            </div>
            <div class="flex flex-wrap items-center content-start gap-x-1.5 gap-y-0.5 text-[11px] tabular-nums text-[var(--muted-foreground)] mt-auto pt-2 border-t border-[var(--border)]">
                <span class="text-purple-600 dark:text-purple-400 font-semibold">
                    <i class="fa-solid fa-circle-info text-[9px]"></i> Non-billable &middot; bukan UNPAID
                </span>
            </div>
        </div>
    </div>

    <!-- ═══ 3. BARIS TAB MODE TAMPILAN & PENCARIAN CEPAT RIG ═══ -->
    <div class="dr-filter-panel p-3.5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="mr-segmented-group">
            <button type="button" onclick="switchTab('summary')" id="tabBtn_summary"
                class="mr-tab-pill active">
                <i class="fa-solid fa-table text-amber-500"></i>
                <span>1. Summary Operation (Excel)</span>
            </button>
            <button type="button" onclick="switchTab('charts')" id="tabBtn_charts"
                class="mr-tab-pill">
                <i class="fa-solid fa-chart-column text-sky-500"></i>
                <span>2. Grafik Performa (5 Chart)</span>
            </button>
            <button type="button" onclick="switchTab('odrTable')" id="tabBtn_odrTable"
                class="mr-tab-pill">
                <i class="fa-solid fa-money-bill-1-wave text-emerald-500"></i>
                <span>3. Nilai Kontrak ODR &amp; Tarif</span>
            </button>
            <button type="button" onclick="switchTab('nptAll')" id="tabBtn_nptAll"
                class="mr-tab-pill">
                <i class="fa-solid fa-clock-rotate-left text-rose-500"></i>
                <span>4. Rincian NPT Semua Rig</span>
            </button>
        </div>

        <!-- Pencarian Cepat Kode Rig -->
        <div class="relative w-full lg:w-72">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs pointer-events-none" style="color: var(--muted-foreground);"></i>
            <input type="text" id="searchMonthlyRigInput" data-filter-debounce="filterMonthlyRigRows"
                placeholder="Cari kode rig (misal: BMS#15)..."
                class="dr-filter-select w-full !pl-9 !pr-8 !py-2 text-xs">
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 1: SUMMARY OPERATION — ZERO HORIZONTAL SCROLL INTERACTIVE CARD LIST   -->
    <!-- ════════════════════════════════════════════════════════════════════════ -->
    <?php
    $countAllRigs = count($summaries);
    $countActiveRigs = 0;
    $countBelowTarget = 0;
    $countHasDt = 0;

    foreach ($summaries as $s) {
        $rRel = (float)($s['reliability'] ?? 0) * 100;
        $rAva = (float)($s['availability'] ?? 0) * 100;
        $rUti = (float)($s['utilization'] ?? 0) * 100;
        $rJam = (float)($s['total_jam'] ?? 0);
        $rWell = (int)($s['total_well_job'] ?? 0);
        $rOps = (float)($s['total_ops'] ?? 0);
        $rMiru = (float)($s['total_miru'] ?? 0);
        $rSbwc = (float)($s['sbwc_jam'] ?? 0);
        $rUnpaid = (float)($s['unpaid_jam'] ?? 0);

        if ($rJam > 0 || $rWell > 0 || $rOps > 0 || $rMiru > 0) {
            $countActiveRigs++;
        }
        if ($rRel < $targetReliability || $rAva < $targetAvailability || $rUti < $targetUtilization) {
            $countBelowTarget++;
        }
        if ($rSbwc > 0.001 || $rUnpaid > 0.001) {
            $countHasDt++;
        }
    }
    ?>
    <div id="tabContent_summary" class="tab-content space-y-4">
        <!-- Header Bagian Tab 1: Ringkasan Operasi Armada -->
        <div class="rounded-2xl bg-[var(--card)] border border-[var(--border)] p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-list-check text-base"></i>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-[var(--foreground)] tracking-tight">
                        Summary Operation Armada Rig BMS &bull; <span class="text-blue-600 dark:text-blue-400"><?= $bulanList[$bulan] ?> <?= $tahun ?></span>
                    </h3>
                    <p class="text-xs text-[var(--muted-foreground)]">
                        Monitoring 3 Pilar RAU, Jam Produktif, Downtime (NPT), &amp; Realisasi Revenue per Rig
                    </p>
                </div>
            </div>
            <!-- Legend Baku Mutu Resmi BMS -->
            <div class="flex flex-wrap items-center gap-2 text-[11px] font-mono">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-500/20">
                    <i class="fa-solid fa-circle-check text-[10px]"></i> RAU &ge; Target (Hijau)
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-500/20">
                    <i class="fa-solid fa-circle-xmark text-[10px]"></i> RAU &lt; Target (Merah)
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                    <i class="fa-solid fa-triangle-exclamation text-[10px] text-amber-500"></i> UNPAID &ge; <?= (int)$maxUnpaidHours ?>h (Warning)
                </span>
            </div>
        </div>

        <!-- Quick Filter Pills Interaktif (Vanilla JS - Real Time) -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 p-3.5 rounded-2xl bg-[var(--card)] border border-[var(--border)] shadow-xs">
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" onclick="setRigQuickFilter('all')" data-filter="all"
                    class="filter-pill-btn px-3 py-1.5 rounded-xl text-xs font-black transition shadow-xs bg-blue-600 text-white border border-blue-600 cursor-pointer">
                    <i class="fa-solid fa-layer-group text-[11px] mr-1"></i>
                    <span>Semua Rig (<?= $countAllRigs ?>)</span>
                </button>
                <button type="button" onclick="setRigQuickFilter('active')" data-filter="active"
                    class="filter-pill-btn px-3 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 cursor-pointer">
                    <i class="fa-solid fa-circle-check text-[11px] text-emerald-500 mr-1"></i>
                    <span>Aktif / Ada Log (<?= $countActiveRigs ?>)</span>
                </button>
                <button type="button" onclick="setRigQuickFilter('below_target')" data-filter="below_target"
                    class="filter-pill-btn px-3 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 cursor-pointer">
                    <i class="fa-solid fa-triangle-exclamation text-[11px] text-amber-500 mr-1"></i>
                    <span>RAU &lt; Target (<?= $countBelowTarget ?>)</span>
                </button>
                <button type="button" onclick="setRigQuickFilter('has_dt')" data-filter="has_dt"
                    class="filter-pill-btn px-3 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 cursor-pointer">
                    <i class="fa-solid fa-clock-rotate-left text-[11px] text-rose-500 mr-1"></i>
                    <span>Ada Downtime (<?= $countHasDt ?>)</span>
                </button>
            </div>
            <div class="text-xs text-[var(--muted-foreground)] font-semibold flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span id="filteredRigCount" class="font-mono">Menampilkan <?= $countAllRigs ?> dari <?= $countAllRigs ?> Rig</span>
            </div>
        </div>

        <!-- Daftar Card Rig Interaktif (Zero Horizontal Scroll) -->
        <div class="space-y-3" id="monthlyRigCardsContainer">
            <?php foreach ($summaries as $s):
                $rel = (float)($s['reliability'] ?? 0) * 100;
                $ava = (float)($s['availability'] ?? 0) * 100;
                $uti = (float)($s['utilization'] ?? 0) * 100;
                $rJam = (float)($s['total_jam'] ?? 0);
                $rWell = (int)($s['total_well_job'] ?? 0);
                $rOps = (float)($s['total_ops'] ?? 0);
                $rMiru = (float)($s['total_miru'] ?? 0);
                $sbwc = (float)($s['sbwc_jam'] ?? 0);
                $unpVal = (float)($s['unpaid_jam'] ?? 0);
                $isUnpOver = $unpVal >= $maxUnpaidHours;
                $cleanRemark = $decodeRemarkDisplay($s['remark'] ?? '');
                $dailyUrl = base_url("daily-report/{$s['rig_id']}/{$bulan}/{$tahun}");
                $nptUrl = base_url("npt/{$s['rig_id']}/{$bulan}/{$tahun}");

                $revAct = (float)($s['revenue_actual'] ?? 0);
                $revTgt = (float)($s['revenue_target'] ?? 0);
                $rigRevPct = $revTgt > 0 ? min(100, round(($revAct / $revTgt) * 100)) : 0;
                $isRigActive = ($rJam > 0 || $rWell > 0 || $rOps > 0 || $rMiru > 0);
                $isBelowTgt = ($rel < $targetReliability || $ava < $targetAvailability || $uti < $targetUtilization);
                $hasDt = ($sbwc > 0.001 || $unpVal > 0.001);
            ?>
            <div class="monthly-rig-card rounded-2xl bg-[var(--card)] border border-[var(--border)] p-4 sm:p-5 hover:border-blue-400 hover:shadow-md transition-all duration-150 space-y-3.5"
                 data-rig="<?= strtolower(esc($s['kode'] . ' ' . ($s['nama_rig'] ?? '') . ' ' . ($s['nomor_kontrak'] ?? '') . ' ' . $cleanRemark)) ?>"
                 data-active="<?= $isRigActive ? '1' : '0' ?>"
                 data-below-target="<?= $isBelowTgt ? '1' : '0' ?>"
                 data-has-dt="<?= $hasDt ? '1' : '0' ?>">

                <!-- Grid Baris Konten: 5 Segmen Utama -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-12 gap-4 items-center">

                    <!-- Segmen 1: Identitas Rig & Kontrak (xl:col-span-3) -->
                    <div class="xl:col-span-3 flex items-start gap-3">
                        <img src="<?= base_url('assets/img/bms_emblem_transparent.png') ?>" alt="BMS Emblem"
                             class="w-11 h-11 object-contain rounded-xl bg-slate-100 dark:bg-slate-800 p-1 border border-slate-200 dark:border-slate-700 shrink-0 shadow-xs">
                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <a href="<?= $dailyUrl ?>" class="text-sm font-black text-[var(--foreground)] hover:text-blue-600 dark:hover:text-blue-400 flex items-center gap-1 transition" title="Buka Daily Report <?= esc($s['kode']) ?>">
                                    <span><?= esc($s['kode']) ?></span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-muted-foreground opacity-70"></i>
                                </a>
                                <span class="text-xs font-semibold text-[var(--muted-foreground)]">&mdash; <?= esc($s['nama_rig'] ?? $s['kode']) ?></span>
                                <?php if (!empty($s['has_yearly_mtc'])): ?>
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase font-mono bg-purple-500/15 text-purple-700 dark:text-purple-300 border border-purple-500/30 inline-flex items-center gap-1" title="Yearly Maintenance di Yard BMS">
                                        <i class="fa-solid fa-screwdriver-wrench text-[8px]"></i> MTC
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($s['has_kontrak']) && !empty($s['nomor_kontrak']) && $s['nomor_kontrak'] !== '- Belum Ada Kontrak Aktif -'): ?>
                                <div class="space-y-0.5">
                                    <a href="<?= base_url('master-kontrak') ?>" class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10.5px] font-mono font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:bg-blue-100 dark:hover:bg-blue-900/60 transition truncate max-w-full" title="Buka Detail Master Kontrak (<?= esc($s['nomor_kontrak']) ?>)">
                                        <i class="fa-solid fa-file-contract text-[9px] text-blue-500 shrink-0"></i>
                                        <span class="truncate"><?= esc($s['nomor_kontrak']) ?></span>
                                    </a>
                                    <div class="text-[10px] font-mono text-[var(--muted-foreground)] flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                        <span>Pagu: <strong class="tabular-nums text-[var(--foreground)] font-bold">Rp <?= number_format((float)($s['nilai_kontrak'] ?? 0), 0, ',', '.') ?></strong></span>
                                        <span>&bull;</span>
                                        <span>ODR: <strong class="tabular-nums text-emerald-600 dark:text-emerald-400 font-bold">Rp <?= number_format((float)($s['odr'] ?? 0), 0, ',', '.') ?>/hr</strong></span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="text-[10px] font-mono text-[var(--muted-foreground)] flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-amber-500 text-[10px]"></i>
                                    <span>- Belum Ada Kontrak Aktif -</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Segmen 2: Blok RAU Index (3 Pilar Sejajar) (xl:col-span-3) -->
                    <div class="xl:col-span-3">
                        <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/60 grid grid-cols-3 gap-1.5 text-center shadow-xs">
                            <!-- REL -->
                            <div class="flex flex-col">
                                <span class="text-[9.5px] font-black text-[var(--muted-foreground)] uppercase tracking-wider">REL</span>
                                <span class="text-sm font-black tabular-nums <?= $rel >= $targetReliability ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-rose-400' ?>" title="Reliability: <?= number_format($rel, 2) ?>% (Target: &ge;<?= (int)$targetReliability ?>%)">
                                    <?= number_format($rel, 1) ?>%
                                </span>
                                <span class="text-[8.5px] font-mono text-[var(--muted-foreground)]">&ge;<?= (int)$targetReliability ?>%</span>
                            </div>
                            <!-- AVL -->
                            <div class="flex flex-col border-x border-slate-200 dark:border-slate-700/60 px-1">
                                <span class="text-[9.5px] font-black text-[var(--muted-foreground)] uppercase tracking-wider">AVL</span>
                                <span class="text-sm font-black tabular-nums <?= $ava >= $targetAvailability ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-rose-400' ?>" title="Availability: <?= number_format($ava, 2) ?>% (Target: &ge;<?= (int)$targetAvailability ?>%)">
                                    <?= number_format($ava, 1) ?>%
                                </span>
                                <span class="text-[8.5px] font-mono text-[var(--muted-foreground)]">&ge;<?= (int)$targetAvailability ?>%</span>
                            </div>
                            <!-- UTL -->
                            <div class="flex flex-col">
                                <span class="text-[9.5px] font-black text-[var(--muted-foreground)] uppercase tracking-wider">UTL</span>
                                <span class="text-sm font-black tabular-nums <?= $uti >= $targetUtilization ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-rose-400' ?>" title="Utilization: <?= number_format($uti, 2) ?>% (Target: &ge;<?= (int)$targetUtilization ?>%)">
                                    <?= number_format($uti, 1) ?>%
                                </span>
                                <span class="text-[8.5px] font-mono text-[var(--muted-foreground)]">&ge;<?= (int)$targetUtilization ?>%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Segmen 3: Jam Produktif & Well Job (xl:col-span-2) -->
                    <div class="xl:col-span-2 space-y-1 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[var(--muted-foreground)] text-[11px] font-semibold">Well Job:</span>
                            <span class="font-bold text-[var(--foreground)] tabular-nums"><?= (int)($s['total_well_job'] ?? 0) ?> Sumur</span>
                        </div>
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-[var(--muted-foreground)]">OPS / MIRU:</span>
                            <span class="font-mono tabular-nums text-[var(--foreground)]">
                                <span class="text-emerald-600 dark:text-emerald-400 font-bold"><?= number_format((float)($s['total_ops'] ?? 0), 1) ?>j</span> / 
                                <span class="text-sky-600 dark:text-sky-400 font-bold"><?= number_format((float)($s['total_miru'] ?? 0), 1) ?>j</span>
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-[10.5px] text-[var(--muted-foreground)]">
                            <span>Total Jam:</span>
                            <span class="font-mono tabular-nums"><?= number_format((float)($s['total_jam'] ?? 0), 1) ?> Jam</span>
                        </div>
                    </div>

                    <!-- Segmen 4: Downtime / NPT (xl:col-span-2) -->
                    <div class="xl:col-span-2 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/60 space-y-1 text-xs shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[var(--muted-foreground)] text-[11px] font-semibold">SBWC:</span>
                            <button type="button" onclick="switchTab('nptAll')" class="font-bold tabular-nums <?= $sbwc > 0.001 ? 'text-red-600 dark:text-rose-400 font-extrabold' : 'text-slate-900 dark:text-slate-200 font-medium' ?> hover:underline cursor-pointer" title="Lihat Rincian SBWC di Tab NPT">
                                <?= number_format($sbwc, 1) ?> Jam
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[var(--muted-foreground)] text-[11px] font-semibold">UNPAID:</span>
                            <div class="flex items-center gap-1">
                                <?php if ($isUnpOver): ?>
                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300 border border-red-300 dark:border-red-800 animate-pulse" title="PERINGATAN: Melebihi batasan mutu (&lt; <?= (int)$maxUnpaidHours ?> Jam/bulan)">
                                        &ge;<?= (int)$maxUnpaidHours ?>h
                                    </span>
                                <?php endif; ?>
                                <button type="button" onclick="switchTab('nptAll')" class="font-bold tabular-nums <?= $unpVal > 0.001 ? 'text-red-600 dark:text-rose-400 font-extrabold' : 'text-slate-900 dark:text-slate-200 font-medium' ?> hover:underline cursor-pointer" title="Lihat Rincian Unpaid di Tab NPT">
                                    <?= number_format($unpVal, 1) ?> Jam
                                </button>
                            </div>
                        </div>
                        <?php $yrVal = (float)($s['yearly_jam'] ?? 0); ?>
                        <div class="flex items-center justify-between">
                            <span class="text-purple-600 dark:text-purple-400 text-[11px] font-semibold">YEARLY MTC:</span>
                            <span class="font-bold tabular-nums <?= $yrVal > 0.001 ? 'text-purple-600 dark:text-purple-400 font-extrabold' : 'text-slate-400 font-medium' ?>" title="Jam Yearly Maintenance — non-billable, bukan UNPAID">
                                <?= $yrVal > 0.001 ? number_format($yrVal, 1) . ' Jam' : '—' ?>
                            </span>
                        </div>
                    </div>

                    <!-- Segmen 5: Revenue (Actual vs Target: ODR Utama + WO Tambahan) (xl:col-span-2) -->
                    <?php
                    $rigRevOdr   = (float)($s['revenue_odr'] ?? $revAct);
                    $rigRevWo    = (float)($s['revenue_wo'] ?? 0);
                    $rigRevTotal = (float)($s['revenue_total_est'] ?? ($rigRevOdr + $rigRevWo));
                    ?>
                    <div class="xl:col-span-2 space-y-1 text-xs">
                        <div class="flex items-baseline justify-between gap-1">
                            <span class="text-[10px] uppercase font-bold text-[var(--muted-foreground)]">Total Est:</span>
                            <span class="text-xs font-black text-amber-500 tabular-nums truncate" title="Total Est: Rp <?= number_format($rigRevTotal, 0, ',', '.') ?> (ODR: Rp <?= number_format($rigRevOdr, 0, ',', '.') ?> + WO: Rp <?= number_format($rigRevWo, 0, ',', '.') ?>)">
                                Rp <?= number_format($rigRevTotal / 1_000_000, 1, ',', '.') ?>M
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-[9.5px] font-mono text-[var(--muted-foreground)]">
                            <span>ODR: <?= number_format($rigRevOdr / 1_000_000, 1) ?>M</span>
                            <span class="<?= $rigRevWo > 0 ? 'text-purple-400 font-bold' : '' ?>">+ WO: <?= number_format($rigRevWo / 1_000_000, 1) ?>M</span>
                        </div>
                        <div class="space-y-0.5 pt-0.5">
                            <div class="w-full bg-slate-200 dark:bg-slate-700 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-blue-600 dark:bg-blue-500 h-full rounded-full transition-all duration-300" style="width: <?= $rigRevPct ?>%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[9px] font-mono text-[var(--muted-foreground)]">
                                <span>Tgt: <?= number_format($revTgt / 1_000_000, 1) ?>M</span>
                                <span><?= $rigRevPct ?>% tercapai</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Segmen Bawah: Remark & Tombol Aksi Cepat -->
                <div class="flex flex-wrap items-center justify-between gap-2 pt-2.5 border-t border-[var(--border)]/60">
                    <div class="flex items-center gap-2 min-w-0 flex-1">
                        <?php if ($cleanRemark !== '-'): ?>
                            <span class="text-[11px] text-[var(--muted-foreground)] truncate max-w-[320px] sm:max-w-[500px]" title="<?= esc($cleanRemark) ?>">
                                <i class="fa-regular fa-note-sticky text-amber-500 mr-1"></i><?= esc($cleanRemark) ?>
                            </span>
                        <?php else: ?>
                            <span class="text-[11px] text-[var(--muted-foreground)]/60 italic">Tidak ada catatan operasional</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" onclick="toggleRigDetail('detail_<?= $s['rig_id'] ?>')"
                            class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold flex items-center gap-1.5 transition cursor-pointer shadow-2xs">
                            <span id="btnText_detail_<?= $s['rig_id'] ?>">Detail</span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" id="chevron_detail_<?= $s['rig_id'] ?>"></i>
                        </button>
                        <a href="<?= $dailyUrl ?>"
                            class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-extrabold flex items-center gap-1.5 shadow-sm transition">
                            <i class="fa-solid fa-table-list text-[10px]"></i>
                            <span>Rekap Sumur</span>
                        </a>
                    </div>
                </div>

                <!-- Expandable Detail Drawer (Avg MIRU, Avg Cycle Time, Remark) -->
                <div id="detail_<?= $s['rig_id'] ?>" class="hidden pt-3 border-t border-[var(--border)] text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-850/80 border border-slate-200 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <span class="text-[10px] font-bold text-[var(--muted-foreground)] uppercase tracking-wide block">Avg MIRU (Jam)</span>
                            <span class="text-sm font-black text-[var(--foreground)] font-mono tabular-nums"><?= number_format((float)($s['avg_miru'] ?? 0), 2) ?> Jam</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-[var(--muted-foreground)] uppercase tracking-wide block">Avg Cycle Time (Jam)</span>
                            <span class="text-sm font-black text-[var(--foreground)] font-mono tabular-nums"><?= number_format((float)($s['avg_cycle_time'] ?? 0), 2) ?> Jam</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-[var(--muted-foreground)] uppercase tracking-wide block">Total Jam Kerja Rig</span>
                            <span class="text-sm font-black text-[var(--foreground)] font-mono tabular-nums"><?= number_format((float)($s['total_jam'] ?? 0), 2) ?> Jam</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-[var(--muted-foreground)] uppercase tracking-wide block">Akses Cepat</span>
                            <a href="<?= $dailyUrl ?>" class="text-blue-600 dark:text-blue-400 font-bold hover:underline inline-flex items-center gap-1 mt-0.5">
                                <span>Buka Daily Report Lengkap</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                    <?php if ($cleanRemark !== '-'): ?>
                        <div class="mt-2.5 p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-slate-800 dark:text-slate-200 text-xs leading-relaxed">
                            <strong class="text-amber-600 dark:text-amber-400 font-extrabold uppercase text-[10px] block mb-0.5">Catatan Operasi / Remark:</strong>
                            <?= nl2br(esc($cleanRemark)) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Grand Total & Executive Average Bar (Pengganti Baris Kuning Excel) -->
        <div class="rounded-2xl bg-slate-900 dark:bg-slate-950 text-white border border-slate-800 p-5 shadow-xl space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-slate-200">
                            Grand Total Akumulasi &amp; Rata-Rata Armada (Fleet Executive Summary)
                        </h4>
                        <p class="text-[11px] text-slate-400">
                            Total <?= count($summaries) ?> Rig Terdaftar &bull; <?= $countActiveRigs ?> Rig Aktif Beroperasi
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-xs font-mono font-bold text-amber-400">
                        Periode: <?= $bulanList[$bulan] ?> <?= $tahun ?>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3.5 text-xs font-num">
                <!-- Rata-Rata RAU -->
                <div class="p-3 rounded-xl bg-slate-850/80 border border-slate-800 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Avg RAU Armada</span>
                    <div class="flex items-baseline gap-1.5 flex-wrap">
                        <span class="font-extrabold text-sm <?= ($avgReliability * 100) >= $targetReliability ? 'text-emerald-400' : 'text-rose-400' ?>"><?= number_format($avgReliability * 100, 1) ?>%</span>
                        <span class="text-[10px] text-slate-500">/</span>
                        <span class="font-bold text-xs <?= ($avgAvailability * 100) >= $targetAvailability ? 'text-emerald-400' : 'text-rose-400' ?>"><?= number_format($avgAvailability * 100, 1) ?>%</span>
                        <span class="text-[10px] text-slate-500">/</span>
                        <span class="font-bold text-xs <?= ($avgUtilization * 100) >= $targetUtilization ? 'text-emerald-400' : 'text-rose-400' ?>"><?= number_format($avgUtilization * 100, 1) ?>%</span>
                    </div>
                    <span class="text-[9.5px] font-mono text-slate-500 block">REL / AVL / UTL</span>
                </div>

                <!-- Total Sumur -->
                <div class="p-3 rounded-xl bg-slate-850/80 border border-slate-800 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Total Well Job</span>
                    <span class="text-base font-black text-sky-400 tabular-nums block"><?= $totWell ?> Sumur</span>
                    <span class="text-[9.5px] text-slate-400 block">Avg MIRU: <strong class="text-slate-300 font-mono"><?= number_format($avgMiruAll, 1) ?>j</strong></span>
                </div>

                <!-- Jam Produktif (OPS & MIRU) -->
                <div class="p-3 rounded-xl bg-slate-850/80 border border-slate-800 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Jam Produktif</span>
                    <span class="text-sm font-extrabold text-emerald-400 tabular-nums block">OPS: <?= number_format($totOps, 1) ?>j</span>
                    <span class="text-[10px] text-sky-400 tabular-nums block">MIRU: <?= number_format($totMiru, 1) ?>j</span>
                </div>

                <!-- Total Downtime -->
                <div class="p-3 rounded-xl bg-slate-850/80 border border-slate-800 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Total Downtime</span>
                    <span class="text-sm font-extrabold <?= $totSbwc > 0.001 ? 'text-rose-400' : 'text-slate-400' ?> tabular-nums block">SBWC: <?= number_format($totSbwc, 1) ?>j</span>
                    <span class="text-[10px] <?= $totUnpaid > 0.001 ? 'text-rose-400 font-bold' : 'text-slate-400' ?> tabular-nums block">UNPAID: <?= number_format($totUnpaid, 1) ?>j</span>
                    <span class="text-[10px] <?= $totYearly > 0.001 ? 'text-purple-400 font-bold' : 'text-slate-400' ?> tabular-nums block">YEARLY MTC: <?= number_format($totYearly ?? 0, 1) ?>j</span>
                </div>

                <!-- Target Revenue -->
                <div class="p-3 rounded-xl bg-slate-850/80 border border-slate-800 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Target Revenue</span>
                    <span class="text-sm font-bold text-slate-300 tabular-nums block truncate" title="Rp <?= number_format($totRevTarget, 0, ',', '.') ?>">
                        Rp <?= number_format($totRevTarget / 1_000_000_000, 2, ',', '.') ?>M
                    </span>
                    <span class="text-[9.5px] text-slate-500 block">Total Target Armada</span>
                </div>

                <!-- Realisasi Revenue (ODR Utama + WO Tambahan) -->
                <div class="p-3 rounded-xl bg-slate-850/80 border border-slate-800 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Total Est. Revenue</span>
                    <span class="text-sm font-black text-amber-400 tabular-nums block truncate" title="Total Est: Rp <?= number_format($totRevGrandTotal ?? $totRevActual, 0, ',', '.') ?> (ODR: Rp <?= number_format($totRevOdr ?? $totRevActual, 0, ',', '.') ?> + WO: Rp <?= number_format($totRevWo ?? 0, 0, ',', '.') ?>)">
                        Rp <?= number_format(($totRevGrandTotal ?? $totRevActual) / 1_000_000_000, 2, ',', '.') ?>M
                    </span>
                    <span class="text-[9px] text-slate-400 block font-mono">ODR: <?= number_format(($totRevOdr ?? $totRevActual) / 1_000_000_000, 2, ',', '.') ?>M &bull; <strong class="text-purple-400">WO: <?= number_format(($totRevWo ?? 0) / 1_000_000_000, 2, ',', '.') ?>M</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 3: DAFTAR NILAI KONTRAK ODR & MATRIKS TARIF PER JAM                  -->
    <!-- ════════════════════════════════════════════════════════════════════════ -->
    <div id="tabContent_odrTable" class="tab-content hidden space-y-4">
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
            <!-- Kiri (4 Col): Tabel ODR Warna Asli Excel -->
            <div class="xl:col-span-4 rounded-2xl bg-slate-900 border border-slate-700 shadow-2xl overflow-hidden">
                <div class="bg-blue-600 text-white py-3 px-4 font-black text-xs sm:text-sm uppercase tracking-wider flex items-center justify-between">
                    <span>TABEL ODR (EXCEL ASLI)</span>
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <table class="w-full text-left border-collapse border border-slate-700 text-xs font-num">
                    <tbody class="divide-y divide-slate-700">
                        <?php
                        $odrColors = [
                            'BMS#01'  => 'bg-slate-850 text-white',
                            'BMS#02'  => 'bg-sky-200 text-slate-900',
                            'BMS#17'  => 'bg-amber-100 text-slate-900',
                            'BMS#03'  => 'bg-sky-300 text-slate-900',
                            'BMS#08'  => 'bg-sky-300 text-slate-900',
                            'BMS#03A' => 'bg-sky-400 text-slate-900',
                            'BMS#05'  => 'bg-sky-400 text-slate-900',
                            'BMS#06'  => 'bg-sky-400 text-slate-900',
                            'BMS#11'  => 'bg-sky-400 text-slate-900',
                            'BMS#07'  => 'bg-yellow-300 text-slate-900',
                            'BMS#15'  => 'bg-yellow-300 text-slate-900',
                            'BMS#18'  => 'bg-yellow-300 text-slate-900',
                            'BMS#09'  => 'bg-lime-400 text-slate-900',
                            'BMS#10'  => 'bg-lime-400 text-slate-900',
                            'BMS#16'  => 'bg-lime-400 text-slate-900',
                            'BMS#19'  => 'bg-yellow-300 text-slate-900',
                            'BMS#20'  => 'bg-yellow-300 text-slate-900',
                            'BMS#21'  => 'bg-yellow-300 text-slate-900',
                        ];
                        foreach ($summaries as $s):
                            $kd = $s['kode'];
                            $rowStyle = $odrColors[$kd] ?? 'bg-slate-800 text-white';
                        ?>
                        <tr class="border-b border-slate-700 font-extrabold monthly-rig-row" data-rig="<?= strtolower(esc($kd)) ?>">
                            <td class="py-2.5 px-4 border-r border-slate-700 <?= $rowStyle ?> font-sans w-32">
                                <?= esc($kd) ?>
                            </td>
                            <td class="py-2.5 px-4 text-right <?= $rowStyle ?>">
                                Rp <?= number_format((float)($s['odr'] ?? 0), 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Kanan (8 Col): Matriks Lengkap Tarif Per Jam (OPS 100%, MIRU 75%, SBWC 65%) -->
            <div class="xl:col-span-8 rounded-2xl bg-slate-900 border border-slate-700 shadow-2xl overflow-hidden">
                <div class="bg-slate-950 text-white py-3 px-5 border-b border-slate-700 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-amber-400">
                            Matriks Rincian Tarif Kontrak Per Jam (ODR Breakdown)
                        </h4>
                        <p class="text-[11px] text-slate-400">
                            Acuan perhitungan otomatis baris tarif merah (`Rp`) pada laporan Summary Report Per Well
                        </p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs font-num">
                        <thead class="bg-[#0B1E4A] text-white uppercase text-[11px] font-extrabold text-center">
                            <tr>
                                <th class="py-2.5 px-3 border border-slate-700">Kode Rig</th>
                                <th class="py-2.5 px-3 border border-slate-700 text-right">ODR Harian (24 Jam)</th>
                                <th class="py-2.5 px-3 border border-slate-700 text-right text-emerald-300">Tarif OPS / Jam (100%)</th>
                                <th class="py-2.5 px-3 border border-slate-700 text-right text-sky-300">Tarif MIRU / Jam (75%)</th>
                                <th class="py-2.5 px-3 border border-slate-700 text-right text-amber-300">Tarif SBWC / Jam (65%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 text-slate-200">
                            <?php foreach ($summaries as $s):
                                $rOdr  = (float)($s['odr'] ?? 0);
                                $rOps  = round($rOdr / 24);
                                $rMiru = round(($rOdr / 24) * 0.75);
                                $rSbwc = round(($rOdr / 24) * 0.65);
                            ?>
                            <tr class="hover:bg-slate-800/70 transition monthly-rig-row" data-rig="<?= strtolower(esc($s['kode'])) ?>">
                                <td class="py-2.5 px-3 font-extrabold text-white border border-slate-800 font-sans text-center"><?= esc($s['kode']) ?></td>
                                <td class="py-2.5 px-3 text-right font-bold text-white border border-slate-800">Rp <?= number_format($rOdr, 0, ',', '.') ?></td>
                                <td class="py-2.5 px-3 text-right font-semibold text-emerald-400 border border-slate-800">Rp <?= number_format($rOps, 0, ',', '.') ?></td>
                                <td class="py-2.5 px-3 text-right font-semibold text-sky-400 border border-slate-800">Rp <?= number_format($rMiru, 0, ',', '.') ?></td>
                                <td class="py-2.5 px-3 text-right font-semibold text-amber-400 border border-slate-800">Rp <?= number_format($rSbwc, 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 4: NPT ALL RIG (MATRIKS RINCIAN 18 KATEGORI DOWNTIME)                 -->
    <!-- ════════════════════════════════════════════════════════════════════════ -->
    <div id="tabContent_nptAll" class="tab-content hidden space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3 p-3.5 rounded-2xl bg-[var(--card)] border border-[var(--border)]">
            <div>
                <h3 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-[var(--foreground)]">
                    Rekapitulasi NPT Seluruh Armada Rig BMS
                </h3>
                <p class="text-[11px] text-[var(--muted-foreground)]">
                    Tabel matriks downtime 18 kategori terpadu dengan buku kerja operasional resmi.
                </p>
            </div>
            <a href="<?= base_url("npt/2/{$bulan}/{$tahun}?view=summary") ?>"
                class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-file-excel"></i>
                <span>Buka Informasi NPT Persis Excel</span>
                <i class="fa-solid fa-arrow-right text-[10px] ml-0.5"></i>
            </a>
        </div>
        <div class="rounded-2xl bg-slate-900 border border-slate-700 shadow-2xl overflow-hidden">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse border border-slate-700">
                    <thead class="bg-[#0B1E4A] text-white font-extrabold uppercase text-[10px] border-b-2 border-slate-700 tracking-wider text-center select-none">
                        <tr>
                            <th class="py-2.5 px-2.5 w-10 border border-slate-700 sticky left-0 bg-[#0B1E4A]">NO</th>
                            <th class="py-2.5 px-3 border border-slate-700 min-w-[95px] sticky left-10 bg-[#0B1E4A]">NAME RIG</th>
                            <?php foreach ($kategoriList as $kat): ?>
                                <th class="py-2 px-2 min-w-[78px] border border-slate-700" title="<?= esc($kat['nama']) ?>">
                                    <span class="block truncate <?= $kat['tipe'] == 'UNPAID' ? 'text-rose-400' : 'text-yellow-300' ?>"><?= esc($kat['nama']) ?></span>
                                    <span class="text-[8px] font-mono opacity-70"><?= $kat['tipe'] ?></span>
                                </th>
                            <?php endforeach; ?>
                            <th class="py-2.5 px-3 text-right min-w-[85px] bg-[#0E2A66] font-bold text-yellow-300 border border-slate-700">TOTAL (HRS)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 text-slate-200 font-num">
                        <?php
                        $no = 1;
                        $grandTotalDT = 0;
                        $colTotals = [];
                        foreach ($summaries as $s):
                            $rigTotalDT = 0;
                        ?>
                        <tr class="hover:bg-slate-800 transition monthly-rig-row" data-rig="<?= strtolower(esc($s['kode'])) ?>">
                            <td class="py-2 px-2.5 text-center text-xs text-slate-400 border border-slate-800 sticky left-0 bg-slate-900"><?= $no++ ?></td>
                            <td class="py-2 px-3 font-bold text-white text-xs border border-slate-800 sticky left-10 bg-slate-900 font-sans">
                                <?= esc($s['kode']) ?>
                                <?php if (!empty($s['has_yearly_mtc'])): ?>
                                    <span class="ml-1.5 px-1.5 py-0.5 rounded text-[9px] font-extrabold font-mono bg-purple-500/20 text-purple-300 border border-purple-500/40 inline-flex items-center gap-0.5" title="Yearly Maintenance di Yard BMS"><i class="fa-solid fa-screwdriver-wrench text-[8px]"></i> MTC</span>
                                <?php endif; ?>
                            </td>
                            <?php foreach ($kategoriList as $kat):
                                $val = (float)($summaryAllRig[$s['rig_id']][$kat['id']] ?? 0);
                                $rigTotalDT += $val;
                                $colTotals[$kat['id']] = ($colTotals[$kat['id']] ?? 0) + $val;
                            ?>
                                <td class="py-2 px-1.5 text-center border border-slate-800 text-[13px] tabular-nums <?= $val > 0.001 ? 'text-rose-400 font-bold' : 'text-slate-500 font-normal' ?>">
                                    <?= $val > 0 ? number_format($val, 2) : '-' ?>
                                </td>
                            <?php endforeach; ?>
                            <td class="py-2 px-3 text-right text-[13.5px] tabular-nums bg-[#0E2A66]/40 border border-slate-800 <?= $rigTotalDT > 0.001 ? 'text-rose-400 font-extrabold' : 'text-slate-400 font-normal' ?>">
                                <?= number_format($rigTotalDT, 2) ?>
                            </td>
                        </tr>
                        <?php
                            $grandTotalDT += $rigTotalDT;
                        endforeach;
                        ?>
                    </tbody>
                    <tfoot class="bg-[#0B1E4A] font-extrabold text-white border-t-2 border-slate-600 text-xs font-num">
                        <tr>
                            <td colspan="2" class="py-2.5 px-3 text-center border border-slate-700 sticky left-0 bg-[#0B1E4A] font-sans">TOTAL DOWNTIME</td>
                            <?php foreach ($kategoriList as $kat): ?>
                                <td class="py-2.5 px-1.5 text-center border border-slate-700 tabular-nums <?= ((float)($colTotals[$kat['id']] ?? 0)) > 0.001 ? 'text-rose-400 font-bold' : 'text-slate-400 font-normal' ?>">
                                    <?= number_format($colTotals[$kat['id']] ?? 0, 2) ?>
                                </td>
                            <?php endforeach; ?>
                            <td class="py-2.5 px-3 text-right text-[14px] tabular-nums bg-[#0E2A66] border border-slate-700 <?= $grandTotalDT > 0.001 ? 'text-rose-400 font-extrabold' : 'text-slate-400 font-normal' ?>">
                                <?= number_format($grandTotalDT, 2) ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: GRAFIK ANALISIS RESMI (NPT ALL RIG, RAU ALL RIG, AVERAGE MIRU, AVERAGE CYCLE TIME, TOTAL WELL JOB) -->
    <div id="tabContent_charts" class="tab-content hidden space-y-6">

        <!-- Executive Header & Quick Jump Navigation Bar -->
        <div class="rounded-2xl border border-[var(--border)] bg-[var(--card)] p-4 sm:p-5 shadow-sm space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary border border-primary/20 flex items-center justify-center flex-shrink-0 text-xl shadow-xs">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="text-base sm:text-lg font-black text-[var(--foreground)] tracking-tight">GRAFIK PERFORMA OPERASI RIG BMS</h4>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-primary/10 text-primary border border-primary/20">
                                <i class="fa-solid fa-chart-line text-[9px]"></i> Executive KPI Analytics
                            </span>
                        </div>
                        <p class="text-xs text-[var(--muted-foreground)] mt-0.5">
                            Visualisasi 5 Indikator Kinerja Utama Periode: <strong class="text-[var(--foreground)] font-mono font-bold"><?= $bulanList[$bulan] ?> <?= $tahun ?></strong>
                        </p>
                    </div>
                </div>

                <!-- Rig View Filter Toggle (Semua Rig vs Hanya Rig Aktif) -->
                <div class="flex items-center gap-1.5 p-1 rounded-xl bg-[var(--secondary)] border border-[var(--border)] self-start lg:self-auto">
                    <button type="button" onclick="setChartFilter('all')" id="btnFilterChartAll"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-xs bg-[var(--card)] text-[var(--foreground)] border border-[var(--border)]">
                        <i class="fa-solid fa-layer-group mr-1 text-primary"></i> Semua Rig (<?= count($summaries) ?>)
                    </button>
                    <button type="button" onclick="setChartFilter('active')" id="btnFilterChartActive"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition-all">
                        <i class="fa-solid fa-bolt mr-1 text-amber-500"></i> Hanya Rig Aktif
                    </button>
                </div>
            </div>

            <!-- Quick Jump Anchors -->
            <div class="pt-3 border-t border-[var(--border)] flex flex-wrap items-center gap-2 text-xs">
                <span class="text-[11px] font-bold text-[var(--muted-foreground)] uppercase tracking-wider mr-1">Lompat Ke:</span>
                <a href="#cardChartNpt" class="px-3 py-1.5 rounded-xl border border-[var(--border)] bg-[var(--card-elevated)] text-[var(--foreground)] hover:border-rose-500 hover:text-rose-500 transition font-medium flex items-center gap-1.5 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>1. NPT All Rig</span>
                </a>
                <a href="#cardChartRau" class="px-3 py-1.5 rounded-xl border border-[var(--border)] bg-[var(--card-elevated)] text-[var(--foreground)] hover:border-emerald-500 hover:text-emerald-500 transition font-medium flex items-center gap-1.5 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>2. RAU All Rig</span>
                </a>
                <a href="#cardChartMiru" class="px-3 py-1.5 rounded-xl border border-[var(--border)] bg-[var(--card-elevated)] text-[var(--foreground)] hover:border-blue-500 hover:text-blue-500 transition font-medium flex items-center gap-1.5 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span>3. Avg MIRU</span>
                </a>
                <a href="#cardChartCt" class="px-3 py-1.5 rounded-xl border border-[var(--border)] bg-[var(--card-elevated)] text-[var(--foreground)] hover:border-teal-500 hover:text-teal-500 transition font-medium flex items-center gap-1.5 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    <span>4. Avg Cycle Time</span>
                </a>
                <a href="#cardChartWell" class="px-3 py-1.5 rounded-xl border border-[var(--border)] bg-[var(--card-elevated)] text-[var(--foreground)] hover:border-indigo-500 hover:text-indigo-500 transition font-medium flex items-center gap-1.5 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                    <span>5. Total Well</span>
                </a>
            </div>
        </div>

        <!-- Executive KPI Summary Ribbon (5 Ringkasan Indikator Cepat) -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5">
            <!-- 1. Reliability -->
            <div class="p-3.5 rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-xs flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs text-[var(--muted-foreground)] mb-1">
                    <span class="font-bold uppercase tracking-wider text-[10px]">Fleet Reliability</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-xl font-black tabular-nums <?= ($avgReliability * 100) >= $targetRau ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-rose-400' ?> font-mono tracking-tight">
                    <?= number_format($avgReliability * 100, 2) ?>%
                </div>
                <span class="text-[10px] text-[var(--muted-foreground)] mt-1">Rata-rata Keandalan Rig</span>
            </div>

            <!-- 2. Availability -->
            <div class="p-3.5 rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-xs flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs text-[var(--muted-foreground)] mb-1">
                    <span class="font-bold uppercase tracking-wider text-[10px]">Fleet Availability</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                </div>
                <div class="text-xl font-black tabular-nums <?= ($avgAvailability * 100) >= $targetRau ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-rose-400' ?> font-mono tracking-tight">
                    <?= number_format($avgAvailability * 100, 2) ?>%
                </div>
                <span class="text-[10px] text-[var(--muted-foreground)] mt-1">Rata-rata Kesiapan Kerja</span>
            </div>

            <!-- 3. Utilization -->
            <div class="p-3.5 rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-xs flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs text-[var(--muted-foreground)] mb-1">
                    <span class="font-bold uppercase tracking-wider text-[10px]">Fleet Utilization</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                </div>
                <div class="text-xl font-black tabular-nums <?= ($avgUtilization * 100) >= $targetRau ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-rose-400' ?> font-mono tracking-tight">
                    <?= number_format($avgUtilization * 100, 2) ?>%
                </div>
                <span class="text-[10px] text-[var(--muted-foreground)] mt-1">Tingkat Utilisasi Operasi</span>
            </div>

            <!-- 4. Total NPT -->
            <div class="p-3.5 rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-xs flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs text-[var(--muted-foreground)] mb-1">
                    <span class="font-bold uppercase tracking-wider text-[10px]">Total NPT (Downtime)</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                </div>
                <div class="text-xl font-black text-rose-600 dark:text-rose-400 font-mono tracking-tight">
                    <?= number_format($totSbwc + $totUnpaid, 2) ?> <span class="text-xs font-semibold">Jam</span>
                </div>
                <div class="flex items-center gap-1.5 text-[10px] text-[var(--muted-foreground)] mt-1">
                    <span class="text-rose-500 font-semibold font-mono">Unpaid: <?= number_format($totUnpaid, 1) ?>h</span>
                    <span>&bull;</span>
                    <span class="text-amber-500 font-semibold font-mono">SBWC: <?= number_format($totSbwc, 1) ?>h</span>
                </div>
            </div>

            <!-- 5. Total Well Job -->
            <div class="p-3.5 rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-xs flex flex-col justify-between col-span-2 sm:col-span-1">
                <div class="flex items-center justify-between text-xs text-[var(--muted-foreground)] mb-1">
                    <span class="font-bold uppercase tracking-wider text-[10px]">Total Well Job</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                </div>
                <div class="text-xl font-black text-purple-600 dark:text-purple-400 font-mono tracking-tight">
                    <?= number_format($totWell, 0, ',', '.') ?> <span class="text-xs font-semibold">Sumur</span>
                </div>
                <span class="text-[10px] text-[var(--muted-foreground)] mt-1">Total Sumur Selesai</span>
            </div>
        </div>

        <!-- GRAFIK 1: NPT ALL RIG (SBWC & UNPAID DOWNTIME PER RIG) -->
        <div id="cardChartNpt" class="rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-sm overflow-hidden scroll-mt-6">
            <div class="p-4 sm:p-5 border-b border-[var(--border)] bg-[var(--card-elevated)]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-clock-rotate-left text-base"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h5 class="text-sm sm:text-base font-extrabold text-[var(--foreground)] tracking-tight">NPT ALL RIG BMS — PERIODE <?= strtoupper($bulanList[$bulan]) ?> <?= $tahun ?></h5>
                            <?php if (($totSbwc + $totUnpaid) == 0): ?>
                                <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                    <i class="fa-solid fa-circle-check"></i> Zero Downtime
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs text-[var(--muted-foreground)]">Total Downtime Jam SBWC (Stand By With Crew) &amp; UNPAID per Armada Rig</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Segmented Mode Toggle: Kombinasi / Batang / Garis -->
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-[var(--secondary)] border border-[var(--border)] text-xs">
                        <button type="button" onclick="setChartDisplayMode('npt', 'combo')" id="btnMode_npt_combo" class="px-2 py-0.5 rounded font-bold bg-[var(--card)] text-primary shadow-2xs border border-[var(--border)]">Kombinasi</button>
                        <button type="button" onclick="setChartDisplayMode('npt', 'bar')" id="btnMode_npt_bar" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Batang</button>
                        <button type="button" onclick="setChartDisplayMode('npt', 'line')" id="btnMode_npt_line" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Garis</button>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20 text-xs font-mono font-bold">
                        Unpaid: <?= number_format($totUnpaid, 2) ?> Jam
                    </span>
                    <span class="px-2.5 py-1 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 text-xs font-mono font-bold">
                        SBWC: <?= number_format($totSbwc, 2) ?> Jam
                    </span>
                    <span class="px-2.5 py-1 rounded-xl bg-[var(--secondary)] text-[var(--foreground)] border border-[var(--border)] text-xs font-mono font-black">
                        Total: <?= number_format($totSbwc + $totUnpaid, 2) ?> Jam
                    </span>
                </div>
            </div>
            <div class="p-4 sm:p-6 bg-[var(--card)]">
                <?php if (($totSbwc + $totUnpaid) == 0): ?>
                    <div class="mb-4 p-3 rounded-xl bg-emerald-500/5 border border-emerald-500/20 flex items-center justify-between text-xs text-emerald-700 dark:text-emerald-300">
                        <span class="flex items-center gap-2 font-medium">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Tidak ada catatan downtime (NPT) pada periode ini. Seluruh armada beroperasi optimal tanpa kehilangan waktu kerja.
                        </span>
                        <span class="font-mono font-bold">NPT: 0.00 Jam</span>
                    </div>
                <?php endif; ?>
                <div class="h-80 sm:h-96 w-full relative">
                    <canvas id="chartNptAllRig"></canvas>
                </div>
            </div>
        </div>

        <!-- GRAFIK 2: RAU ALL RIG (RELIABILITY & AVAILABILITY DENGAN UTILIZATION) -->
        <div id="cardChartRau" class="rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-sm overflow-hidden scroll-mt-6">
            <div class="p-4 sm:p-5 border-b border-[var(--border)] bg-[var(--card-elevated)]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-gauge-high text-base"></i>
                    </div>
                    <div>
                        <h5 class="text-sm sm:text-base font-extrabold text-[var(--foreground)] tracking-tight">RAU ALL RIG BMS — PERIODE <?= strtoupper($bulanList[$bulan]) ?> <?= $tahun ?></h5>
                        <p class="text-xs text-[var(--muted-foreground)]">Indikator Reliabilitas (%), Availability (%), &amp; Utilitas (%) Seluruh Rig</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Segmented Mode Toggle: Kombinasi / Batang / Garis -->
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-[var(--secondary)] border border-[var(--border)] text-xs">
                        <button type="button" onclick="setChartDisplayMode('rau', 'combo')" id="btnMode_rau_combo" class="px-2 py-0.5 rounded font-bold bg-[var(--card)] text-primary shadow-2xs border border-[var(--border)]">Kombinasi</button>
                        <button type="button" onclick="setChartDisplayMode('rau', 'bar')" id="btnMode_rau_bar" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Batang</button>
                        <button type="button" onclick="setChartDisplayMode('rau', 'line')" id="btnMode_rau_line" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Garis</button>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl <?= ($avgReliability * 100) >= $targetReliability ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20' ?> text-xs font-mono font-bold tabular-nums" title="Target Kebijakan Mutu: &ge; <?= number_format($targetReliability, 0) ?>%">
                        Avg Rel: <?= number_format($avgReliability * 100, 2) ?>% (&ge;<?= number_format($targetReliability, 0) ?>%)
                    </span>
                    <span class="px-2.5 py-1 rounded-xl <?= ($avgAvailability * 100) >= $targetAvailability ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20' ?> text-xs font-mono font-bold tabular-nums" title="Target Kebijakan Mutu: &ge; <?= number_format($targetAvailability, 0) ?>%">
                        Avg Avail: <?= number_format($avgAvailability * 100, 2) ?>% (&ge;<?= number_format($targetAvailability, 0) ?>%)
                    </span>
                    <span class="px-2.5 py-1 rounded-xl <?= ($avgUtilization * 100) >= $targetUtilization ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20' ?> text-xs font-mono font-bold tabular-nums" title="Target Kebijakan Mutu: &ge; <?= number_format($targetUtilization, 0) ?>%">
                        Avg Util: <?= number_format($avgUtilization * 100, 2) ?>% (&ge;<?= number_format($targetUtilization, 0) ?>%)
                    </span>
                </div>
            </div>
            <div class="p-4 sm:p-6 bg-[var(--card)]">
                <div class="h-80 sm:h-96 w-full relative">
                    <canvas id="chartRauAllRig"></canvas>
                </div>
            </div>
        </div>

        <!-- GRID 2 KOLOM: AVERAGE MIRU & AVERAGE CYCLE TIME -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- GRAFIK 3: AVERAGE MIRU (HRS) -->
            <div id="cardChartMiru" class="rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-sm overflow-hidden scroll-mt-6">
                <div class="p-4 sm:p-5 border-b border-[var(--border)] bg-[var(--card-elevated)]/60 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-truck-moving text-base"></i>
                        </div>
                        <div>
                            <h5 class="text-sm sm:text-base font-extrabold text-[var(--foreground)] tracking-tight">AVERAGE MIRU RIG BMS</h5>
                            <p class="text-xs text-[var(--muted-foreground)]">Durasi Moving In Rig Up (Jam/Sumur) Periode <?= $bulanList[$bulan] ?> <?= $tahun ?></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="inline-flex items-center p-0.5 rounded-lg bg-[var(--secondary)] border border-[var(--border)] text-xs">
                            <button type="button" onclick="setChartDisplayMode('miru', 'combo')" id="btnMode_miru_combo" class="px-2 py-0.5 rounded font-bold bg-[var(--card)] text-primary shadow-2xs border border-[var(--border)]">Kombinasi</button>
                            <button type="button" onclick="setChartDisplayMode('miru', 'bar')" id="btnMode_miru_bar" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Batang</button>
                            <button type="button" onclick="setChartDisplayMode('miru', 'line')" id="btnMode_miru_line" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Garis</button>
                        </div>
                        <span class="px-2.5 py-1 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20 text-xs font-mono font-black">
                            Avg: <?= number_format($avgMiruAll, 2) ?> Jam
                        </span>
                    </div>
                </div>
                <div class="p-4 sm:p-6 bg-[var(--card)]">
                    <div class="h-72 sm:h-80 w-full relative">
                        <canvas id="chartAvgMiru"></canvas>
                    </div>
                </div>
            </div>

            <!-- GRAFIK 4: AVERAGE CYCLE TIME (HRS) -->
            <div id="cardChartCt" class="rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-sm overflow-hidden scroll-mt-6">
                <div class="p-4 sm:p-5 border-b border-[var(--border)] bg-[var(--card-elevated)]/60 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-500/10 text-teal-600 dark:text-teal-400 border border-teal-500/20 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-arrows-spin text-base"></i>
                        </div>
                        <div>
                            <h5 class="text-sm sm:text-base font-extrabold text-[var(--foreground)] tracking-tight">AVERAGE CYCLE TIME RIG BMS</h5>
                            <p class="text-xs text-[var(--muted-foreground)]">Durasi Rata-rata Operasi / Turnaround (Jam/Sumur)</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="inline-flex items-center p-0.5 rounded-lg bg-[var(--secondary)] border border-[var(--border)] text-xs">
                            <button type="button" onclick="setChartDisplayMode('ct', 'combo')" id="btnMode_ct_combo" class="px-2 py-0.5 rounded font-bold bg-[var(--card)] text-primary shadow-2xs border border-[var(--border)]">Kombinasi</button>
                            <button type="button" onclick="setChartDisplayMode('ct', 'bar')" id="btnMode_ct_bar" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Batang</button>
                            <button type="button" onclick="setChartDisplayMode('ct', 'line')" id="btnMode_ct_line" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Garis</button>
                        </div>
                        <span class="px-2.5 py-1 rounded-xl bg-teal-500/10 text-teal-600 dark:text-teal-400 border border-teal-500/20 text-xs font-mono font-black">
                            Avg: <?= number_format($avgCycleTimeAll, 2) ?> Jam
                        </span>
                    </div>
                </div>
                <div class="p-4 sm:p-6 bg-[var(--card)]">
                    <div class="h-72 sm:h-80 w-full relative">
                        <canvas id="chartAvgCycleTime"></canvas>
                    </div>
                </div>
            </div>

        </div>

        <!-- GRAFIK 5: TOTAL WELL JOB (SUMUR PER RIG) -->
        <div id="cardChartWell" class="rounded-2xl border border-[var(--border)] bg-[var(--card)] shadow-sm overflow-hidden scroll-mt-6">
            <div class="p-4 sm:p-5 border-b border-[var(--border)] bg-[var(--card-elevated)]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400 border border-purple-500/20 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-oil-well text-base"></i>
                    </div>
                    <div>
                        <h5 class="text-sm sm:text-base font-extrabold text-[var(--foreground)] tracking-tight">TOTAL WELL JOB RIG BMS — PERIODE <?= strtoupper($bulanList[$bulan]) ?> <?= $tahun ?></h5>
                        <p class="text-xs text-[var(--muted-foreground)]">Jumlah Sumur yang Diselesaikan per Rig Periode <?= $bulanList[$bulan] ?> <?= $tahun ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="inline-flex items-center p-0.5 rounded-lg bg-[var(--secondary)] border border-[var(--border)] text-xs">
                        <button type="button" onclick="setChartDisplayMode('well', 'combo')" id="btnMode_well_combo" class="px-2 py-0.5 rounded font-bold bg-[var(--card)] text-primary shadow-2xs border border-[var(--border)]">Kombinasi</button>
                        <button type="button" onclick="setChartDisplayMode('well', 'bar')" id="btnMode_well_bar" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Batang</button>
                        <button type="button" onclick="setChartDisplayMode('well', 'line')" id="btnMode_well_line" class="px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition">Garis</button>
                    </div>
                    <span class="px-3 py-1.5 rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400 border border-purple-500/20 text-xs font-mono font-black">
                        Grand Total: <?= number_format($totWell, 0, ',', '.') ?> Sumur
                    </span>
                </div>
            </div>
            <div class="p-4 sm:p-6 bg-[var(--card)]">
                <div class="h-80 sm:h-96 w-full relative">
                    <canvas id="chartTotalWellJob"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>


<!-- ═══ MODAL PILIHAN EXPORT EXCEL (MONTHLY REPORT & BUNDLE) ══════ -->
<div id="exportModal" class="simor-modal-backdrop hidden" onclick="if(event.target===this) closeExportModal()">
    <div class="simor-modal-dialog relative w-full max-w-xl rounded-3xl bg-slate-900 border-2 border-slate-700 shadow-2xl p-6 space-y-5" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="flex items-start justify-between border-b border-slate-800 pb-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 text-2xl flex-shrink-0">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-black text-white tracking-tight">Pilih Format Download Excel</h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Periode Laporan: <strong class="text-amber-400 font-semibold"><?= $bulanList[$bulan] ?> <?= $tahun ?></strong> (Semua Armada Rig BMS)
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeExportModal()" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition" title="Tutup (Esc)">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Opsi Pilihan Download -->
        <div class="space-y-3">
            <!-- OPSI 1: Monthly Report RAU (Matriks Bulanan Standar SYS) -->
            <a href="<?= base_url("export/monthly-report/{$bulan}/{$tahun}") ?>" onclick="closeExportModal()"
               class="group flex items-center justify-between p-4 rounded-2xl bg-slate-850 hover:bg-slate-800 border-2 border-slate-700 hover:border-emerald-500 transition-all duration-200 shadow-sm active:scale-[0.99]">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-xl group-hover:bg-emerald-500 group-hover:text-white transition-all duration-200 flex-shrink-0">
                        <i class="fa-solid fa-table"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-white group-hover:text-emerald-300 transition">Monthly Report RAU (Tabel Utama)</span>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-500/15 border border-emerald-500/30 text-[10px] font-extrabold text-emerald-400 uppercase">Standar SYS</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5 leading-relaxed">
                            Format Excel resmi: Sheet Summary Operation (Reliability, Availability, Utilization, ODR, Revenue) + NPT All Rig + Total Well.
                        </p>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-slate-800 group-hover:bg-emerald-500/20 text-slate-400 group-hover:text-emerald-400 flex items-center justify-center transition flex-shrink-0 ml-3">
                    <i class="fa-solid fa-download text-sm"></i>
                </div>
            </a>

            <!-- OPSI 2: Seluruh Pekerjaan Sumur Seluruh Rig (Daily Report All) -->
            <a href="<?= base_url("export/daily-report-all/{$bulan}/{$tahun}") ?>" onclick="closeExportModal()"
               class="group flex items-center justify-between p-4 rounded-2xl bg-slate-850 hover:bg-slate-800 border-2 border-slate-700 hover:border-cyan-500 transition-all duration-200 shadow-sm active:scale-[0.99]">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center text-xl group-hover:bg-cyan-500 group-hover:text-white transition-all duration-200 flex-shrink-0">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-white group-hover:text-cyan-300 transition">Pekerjaan Sumur Seluruh Rig (Daily Report All)</span>
                            <span class="px-2 py-0.5 rounded-md bg-cyan-500/15 border border-cyan-500/30 text-[10px] font-extrabold text-cyan-400 uppercase">Multi-Sheet</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5 leading-relaxed">
                            Rincian detail per sumur untuk setiap armada rig bulan <strong class="text-slate-200"><?= $bulanList[$bulan] ?> <?= $tahun ?></strong> (Sheet per rig).
                        </p>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-slate-800 group-hover:bg-cyan-500/20 text-slate-400 group-hover:text-cyan-400 flex items-center justify-center transition flex-shrink-0 ml-3">
                    <i class="fa-solid fa-download text-sm"></i>
                </div>
            </a>

            <!-- OPSI 3: Paket Lengkap Seluruh Laporan (All in One Bundle) -->
            <a href="<?= base_url("export/bundle-all/{$bulan}/{$tahun}") ?>" onclick="closeExportModal()"
               class="group flex items-center justify-between p-4 rounded-2xl bg-gradient-to-r from-amber-500/10 to-blue-500/10 hover:from-amber-500/20 hover:to-blue-500/20 border-2 border-amber-500/40 hover:border-amber-400 transition-all duration-200 shadow-sm active:scale-[0.99]">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/20 border border-amber-500/40 text-amber-300 flex items-center justify-center text-xl group-hover:bg-amber-500 group-hover:text-slate-950 transition-all duration-200 flex-shrink-0">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-amber-300 group-hover:text-amber-200 transition">Paket Lengkap Eksekutif (All-in-One)</span>
                            <span class="px-2 py-0.5 rounded-md bg-amber-500/25 border border-amber-500/40 text-[10px] font-extrabold text-amber-300 uppercase tracking-wider">Terlengkap</span>
                        </div>
                        <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">
                            Download sekaligus: <strong class="text-white">Summary RAU</strong> + <strong class="text-white">Rekap Downtime NPT</strong> + <strong class="text-white">Rekap Pekerjaan Seluruh Sumur</strong> dalam 1 file Excel utuh.
                        </p>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-300 group-hover:bg-amber-500 group-hover:text-slate-950 flex items-center justify-center transition flex-shrink-0 ml-3">
                    <i class="fa-solid fa-download text-sm"></i>
                </div>
            </a>
        </div>

        <!-- Footer Modal -->
        <div class="flex items-center justify-between pt-2 border-t border-slate-800 text-xs text-slate-500">
            <span class="flex items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                <span>Format Excel standar Besmindo (.xlsx)</span>
            </span>
            <button type="button" onclick="closeExportModal()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white font-bold transition">
                Tutup Jendela
            </button>
        </div>
    </div>
</div>
<!-- ═══ MODAL PENGATURAN TARGET RAU DINAMIS (SINGLE SOURCE OF TRUTH) ══════ -->
<div id="modalTargetRau" class="simor-modal-backdrop hidden" onclick="if(event.target===this) closeModalTargetRau()">
    <div class="simor-modal-dialog relative w-full max-w-lg rounded-3xl bg-slate-900 border-2 border-slate-700 shadow-2xl p-6 sm:p-7 space-y-6" onclick="event.stopPropagation()">
        <!-- Header Modal -->
        <div class="flex items-start justify-between border-b border-slate-800 pb-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400 text-2xl flex-shrink-0">
                    <i class="fa-solid fa-bullseye"></i>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-black text-white tracking-tight">Atur Target &amp; Evaluasi RAU</h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Single Source of Truth untuk Evaluasi Kinerja Seluruh Rig
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeModalTargetRau()" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition" title="Tutup (Esc)">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form action="<?= base_url('monthly-report/update-rau-setting') ?>" method="POST" class="space-y-5">
            <?= csrf_field() ?>
            <input type="hidden" name="bulan" value="<?= $bulan ?>">
            <input type="hidden" name="tahun" value="<?= $tahun ?>">

            <!-- Field Grid Target Kebijakan Mutu BMS -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-200 flex items-center gap-2">
                        <i class="fa-solid fa-award text-amber-500"></i>
                        <span>Target Standar Kebijakan Mutu BMS</span>
                    </span>
                    <span class="text-[10px] font-mono font-bold text-sky-400 bg-sky-500/10 px-2 py-0.5 rounded border border-sky-500/20">
                        Official Quality Policy
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- Reliability -->
                    <div class="p-3 rounded-xl bg-slate-950 border border-slate-700/80">
                        <label for="inputTargetReliability" class="block text-[11px] font-bold text-emerald-400 uppercase tracking-wide mb-1">
                            Reliability (%) <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" id="inputTargetReliability" name="target_reliability"
                                   step="0.1" min="1" max="100" required
                                   value="<?= number_format($targetReliability, 2, '.', '') ?>"
                                   class="w-full h-10 px-3 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono font-black text-base focus:border-emerald-500 focus:outline-none tabular-nums">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500 pointer-events-none">%</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Baku mutu: &ge; 99.00%</span>
                    </div>

                    <!-- Availability -->
                    <div class="p-3 rounded-xl bg-slate-950 border border-slate-700/80">
                        <label for="inputTargetAvailability" class="block text-[11px] font-bold text-sky-400 uppercase tracking-wide mb-1">
                            Availability (%) <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" id="inputTargetAvailability" name="target_availability"
                                   step="0.1" min="1" max="100" required
                                   value="<?= number_format($targetAvailability, 2, '.', '') ?>"
                                   class="w-full h-10 px-3 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono font-black text-base focus:border-sky-500 focus:outline-none tabular-nums">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500 pointer-events-none">%</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Baku mutu: &ge; 98.00%</span>
                    </div>

                    <!-- Utilization -->
                    <div class="p-3 rounded-xl bg-slate-950 border border-slate-700/80">
                        <label for="inputTargetUtilization" class="block text-[11px] font-bold text-amber-400 uppercase tracking-wide mb-1">
                            Utilization (%) <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" id="inputTargetUtilization" name="target_utilization"
                                   step="0.1" min="1" max="100" required
                                   value="<?= number_format($targetUtilization, 2, '.', '') ?>"
                                   class="w-full h-10 px-3 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono font-black text-base focus:border-amber-500 focus:outline-none tabular-nums">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500 pointer-events-none">%</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Baku mutu: &ge; 90.00%</span>
                    </div>
                </div>

                <!-- Batasan Unpaid NPT -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div class="p-3 rounded-xl bg-slate-950 border border-slate-700/80">
                        <label for="inputMaxUnpaid" class="block text-[11px] font-bold text-rose-400 uppercase tracking-wide mb-1">
                            Max Unpaid Drilling &amp; WO (Jam) <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" id="inputMaxUnpaid" name="max_unpaid_hours"
                                   step="0.5" min="0" max="720" required
                                   value="<?= number_format($maxUnpaidHours, 1, '.', '') ?>"
                                   class="w-full h-10 px-3 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono font-black text-base focus:border-rose-500 focus:outline-none tabular-nums">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500 pointer-events-none">Jam/Bulan</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Baku mutu: &lt; 16 Jam per rig</span>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-950 border border-slate-700/80">
                        <label for="inputMaxLvUnpaid" class="block text-[11px] font-bold text-purple-400 uppercase tracking-wide mb-1">
                            Max Unpaid LV Rental (Jam) <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" id="inputMaxLvUnpaid" name="max_lv_unpaid_hours"
                                   step="0.5" min="0" max="720" required
                                   value="<?= number_format($maxLvUnpaidHours, 1, '.', '') ?>"
                                   class="w-full h-10 px-3 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono font-black text-base focus:border-purple-500 focus:outline-none tabular-nums">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500 pointer-events-none">Jam/Bulan</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Baku mutu: &le; 3 Jam per unit</span>
                    </div>
                </div>

                <!-- Input Hidden / Fallback Target RAU Overall -->
                <input type="hidden" name="target_percent" value="<?= number_format($targetRau, 2, '.', '') ?>">
            </div>

            <!-- Standar Warna Indikator (Preview & Konfigurasi) -->
            <div class="p-4 rounded-2xl bg-slate-850/80 border border-slate-800 space-y-3">
                <span class="block text-xs font-extrabold uppercase tracking-wider text-slate-300">
                    Standarisasi Indikator Warna RAU
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <!-- Status Lulus / Tercapai -->
                    <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-check text-emerald-400 text-sm mt-0.5"></i>
                        <div>
                            <div class="font-extrabold text-emerald-400 uppercase tracking-wide text-[11px]">
                                Tercapai (&ge; Target)
                            </div>
                            <div class="text-slate-300 text-[11.5px] mt-0.5 font-medium">
                                Teks <strong class="text-emerald-400 font-bold">Hijau Tegas</strong>
                            </div>
                            <input type="hidden" name="color_pass" value="emerald">
                        </div>
                    </div>

                    <!-- Status Tidak Tercapai -->
                    <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-xmark text-rose-400 text-sm mt-0.5"></i>
                        <div>
                            <div class="font-extrabold text-rose-400 uppercase tracking-wide text-[11px]">
                                Di Bawah (&lt; Target)
                            </div>
                            <div class="text-slate-300 text-[11.5px] mt-0.5 font-medium">
                                Teks <strong class="text-rose-400 font-bold">Merah Tegas</strong>
                            </div>
                            <input type="hidden" name="color_fail" value="red">
                        </div>
                    </div>
                </div>

                <div class="text-[11px] text-slate-400 flex items-center gap-1.5 pt-1">
                    <i class="fa-solid fa-info-circle text-sky-400 text-xs"></i>
                    <span>Warna otomatis diterapkan ke seluruh tabel matriks, kartu ringkasan, dan garis target grafik KPI.</span>
                </div>
            </div>

            <!-- Footer Modal Buttons -->
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeModalTargetRau()"
                    class="h-11 px-5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white font-bold text-xs sm:text-sm transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="h-11 px-6 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-xs sm:text-sm flex items-center gap-2 shadow-lg transition cursor-pointer">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan &amp; Terapkan Target</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->include('layout/partials/_modal_kebijakan_mutu') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function openExportModal() {
        const modal = document.getElementById('exportModal');
        if (modal) { modal.classList.remove('hidden'); lockModalScroll(); }
    }

    function openModalTargetRau() {
        const modal = document.getElementById('modalTargetRau');
        if (modal) {
            modal.classList.remove('hidden');
            lockModalScroll();
            setTimeout(() => {
                const inp = document.getElementById('inputTargetPercent');
                if (inp) { inp.focus(); inp.select(); }
            }, 50);
        }
    }

    function closeModalTargetRau() {
        const modal = document.getElementById('modalTargetRau');
        if (modal) {
            modal.classList.add('hidden');
            unlockModalScroll();
        }
    }

    function closeExportModal() {
        const modal = document.getElementById('exportModal');
        if (modal) { modal.classList.add('hidden'); unlockModalScroll(); }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeExportModal();
            closeModalTargetRau();
        }
    });
    function navigateReport() {
        const bulan = document.getElementById('selectBulan').value;
        const tahun = document.getElementById('selectTahun').value;
        window.location.href = `<?= base_url('monthly-report') ?>/${bulan}/${tahun}`;
    }

    let currentRigQuickFilter = 'all';

    function setRigQuickFilter(mode) {
        currentRigQuickFilter = mode;
        document.querySelectorAll('.filter-pill-btn').forEach(btn => {
            if (btn.getAttribute('data-filter') === mode) {
                btn.className = 'filter-pill-btn px-3 py-1.5 rounded-xl text-xs font-black transition shadow-xs bg-blue-600 text-white border border-blue-600 cursor-pointer';
            } else {
                btn.className = 'filter-pill-btn px-3 py-1.5 rounded-xl text-xs font-bold transition bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 cursor-pointer';
            }
        });
        filterMonthlyRigRows();
    }

    function toggleRigDetail(detailId) {
        const drawer = document.getElementById(detailId);
        const chevron = document.getElementById('chevron_' + detailId);
        const btnText = document.getElementById('btnText_' + detailId);
        if (!drawer) return;

        if (drawer.classList.contains('hidden')) {
            drawer.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
            if (btnText) btnText.textContent = 'Tutup';
        } else {
            drawer.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
            if (btnText) btnText.textContent = 'Detail';
        }
    }

    function filterMonthlyRigRows() {
        const q = (document.getElementById('searchMonthlyRigInput')?.value || '').toLowerCase().trim();
        let visibleCount = 0;
        let totalCount = 0;

        document.querySelectorAll('.monthly-rig-card').forEach(card => {
            totalCount++;
            const hay = (card.getAttribute('data-rig') || '').toLowerCase();
            const isActive = card.getAttribute('data-active') === '1';
            const isBelow = card.getAttribute('data-below-target') === '1';
            const hasDt = card.getAttribute('data-has-dt') === '1';

            const matchQuery = !q || hay.includes(q);
            let matchFilter = true;
            if (currentRigQuickFilter === 'active') matchFilter = isActive;
            else if (currentRigQuickFilter === 'below_target') matchFilter = isBelow;
            else if (currentRigQuickFilter === 'has_dt') matchFilter = hasDt;

            if (matchQuery && matchFilter) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const countEl = document.getElementById('filteredRigCount');
        if (countEl) {
            countEl.textContent = `Menampilkan ${visibleCount} dari ${totalCount} Rig`;
        }

        document.querySelectorAll('.monthly-rig-row').forEach(tr => {
            const hay = (tr.getAttribute('data-rig') || '').toLowerCase();
            tr.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
    }

    let chartsInitialized = false;

    function switchTab(tabKey) {
        // Hide all tab content
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        // Remove active from all tabs (works for mr-tab-pill, ui-tab, and legacy tab-btn)
        document.querySelectorAll('.mr-tab-pill, .ui-tab, .tab-btn').forEach(btn => {
            btn.classList.remove('active', 'border-yellow-400', 'text-yellow-300', 'bg-slate-800');
            btn.classList.add('border-transparent');
        });

        // Show selected tab content
        const content = document.getElementById(`tabContent_${tabKey}`);
        if (content) content.classList.remove('hidden');

        // Activate selected tab button
        const activeBtn = document.getElementById(`tabBtn_${tabKey}`);
        if (activeBtn) {
            activeBtn.classList.add('active');
            activeBtn.classList.remove('border-transparent');
        }

        if (tabKey === 'charts' && !chartsInitialized) {
            initMonthlyCharts();
            chartsInitialized = true;
        }
    }

    // Ekstraksi Data dari PHP
    <?php
    $labelsArray = [];
    $relArray    = [];
    $avaArray    = [];
    $utiArray    = [];
    $miruArray   = [];
    $ctArray     = [];
    $wellArray   = [];
    $sbwcArray   = [];
    $unpaidArray = [];
    $activeFlags = [];

    foreach ($summaries as $s) {
        $labelsArray[] = $s['kode'];
        $rRel          = round((float)($s['reliability'] ?? 0) * 100, 2);
        $rAva          = round((float)($s['availability'] ?? 0) * 100, 2);
        $rUti          = round((float)($s['utilization'] ?? 0) * 100, 2);
        $rMiru         = round((float)($s['avg_miru'] ?? 0), 2);
        $rCt           = round((float)($s['avg_cycle_time'] ?? 0), 2);
        $rWell         = (int)($s['total_well_job'] ?? 0);
        $rSbwc         = round((float)($s['sbwc_jam'] ?? 0), 2);
        $rUnpaid       = round((float)($s['unpaid_jam'] ?? 0), 2);
        $rOps          = (float)($s['total_ops'] ?? 0);

        $relArray[]    = $rRel;
        $avaArray[]    = $rAva;
        $utiArray[]    = $rUti;
        $miruArray[]   = $rMiru;
        $ctArray[]     = $rCt;
        $wellArray[]   = $rWell;
        $sbwcArray[]   = $rSbwc;
        $unpaidArray[] = $rUnpaid;

        // Rig dianggap aktif jika menyelesaikan sumur, memiliki jam operasi, atau mengalami downtime
        $activeFlags[] = ($rWell > 0 || $rOps > 0 || ($rSbwc + $rUnpaid) > 0);
    }
    ?>

    const fullChartData = {
        labels: <?= json_encode($labelsArray) ?>,
        rel:    <?= json_encode($relArray) ?>,
        ava:    <?= json_encode($avaArray) ?>,
        uti:    <?= json_encode($utiArray) ?>,
        miru:   <?= json_encode($miruArray) ?>,
        ct:     <?= json_encode($ctArray) ?>,
        well:   <?= json_encode($wellArray) ?>,
        sbwc:   <?= json_encode($sbwcArray) ?>,
        unpaid: <?= json_encode($unpaidArray) ?>,
        active: <?= json_encode($activeFlags) ?>
    };

    let currentChartFilter = 'all'; // 'all' or 'active'
    let chartInstances = {};

    function getChartThemeColors() {
        const isDark = document.documentElement.classList.contains('dark') ||
                       document.documentElement.getAttribute('data-theme') === 'dark';
        return {
            isDark:         isDark,
            grid:           isDark ? 'rgba(255, 255, 255, 0.07)' : 'rgba(15, 23, 42, 0.06)',
            ticks:          isDark ? '#94a3b8' : '#475569',
            legend:         isDark ? '#f1f5f9' : '#0f172a',
            tooltipBg:      isDark ? '#090d16' : '#0f172a',
            tooltipBorder:  isDark ? 'rgba(255, 255, 255, 0.15)' : 'rgba(255, 255, 255, 0.10)',
            tooltipTitle:   '#ffffff',
            tooltipBody:    '#e2e8f0',
            fontSans:       "'Geist', -apple-system, BlinkMacSystemFont, sans-serif",
            fontMono:       "'JetBrains Mono', monospace"
        };
    }

    function getFilteredData() {
        if (currentChartFilter === 'all') {
            return fullChartData;
        }
        const activeIndices = [];
        fullChartData.active.forEach((isActive, idx) => {
            if (isActive) activeIndices.push(idx);
        });

        // Jika tidak ada rig aktif sama sekali pada periode ini, fallback tampilkan semua
        if (activeIndices.length === 0) {
            return fullChartData;
        }

        return {
            labels: activeIndices.map(i => fullChartData.labels[i]),
            rel:    activeIndices.map(i => fullChartData.rel[i]),
            ava:    activeIndices.map(i => fullChartData.ava[i]),
            uti:    activeIndices.map(i => fullChartData.uti[i]),
            miru:   activeIndices.map(i => fullChartData.miru[i]),
            ct:     activeIndices.map(i => fullChartData.ct[i]),
            well:   activeIndices.map(i => fullChartData.well[i]),
            sbwc:   activeIndices.map(i => fullChartData.sbwc[i]),
            unpaid: activeIndices.map(i => fullChartData.unpaid[i]),
            active: activeIndices.map(i => fullChartData.active[i])
        };
    }

    function setChartFilter(mode) {
        currentChartFilter = mode;
        const btnAll    = document.getElementById('btnFilterChartAll');
        const btnActive = document.getElementById('btnFilterChartActive');

        if (btnAll && btnActive) {
            if (mode === 'all') {
                btnAll.className    = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-xs bg-[var(--card)] text-[var(--foreground)] border border-[var(--border)]';
                btnActive.className = 'px-3 py-1.5 rounded-lg text-xs font-medium text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition-all';
            } else {
                btnActive.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-xs bg-[var(--card)] text-[var(--foreground)] border border-[var(--border)]';
                btnAll.className    = 'px-3 py-1.5 rounded-lg text-xs font-medium text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition-all';
            }
        }

        updateAllChartsData();
    }

    function computeChartLines(d) {
        const totalNpt = d.unpaid.map((u, i) => Number(((u || 0) + (d.sbwc[i] || 0)).toFixed(2)));
        const sumNpt = totalNpt.reduce((a, b) => a + b, 0);
        const avgNpt = totalNpt.length ? Number((sumNpt / totalNpt.length).toFixed(2)) : 0;

        const sumMiru = d.miru.reduce((a, b) => a + b, 0);
        const avgMiru = d.miru.length ? Number((sumMiru / d.miru.length).toFixed(2)) : 0;

        const sumCt = d.ct.reduce((a, b) => a + b, 0);
        const avgCt = d.ct.length ? Number((sumCt / d.ct.length).toFixed(2)) : 0;

        const sumWell = d.well.reduce((a, b) => a + b, 0);
        const avgWell = d.well.length ? Number((sumWell / d.well.length).toFixed(1)) : 0;

        return {
            totalNpt,
            avgNpt,
            avgNptLine: Array(d.labels.length).fill(avgNpt),
            avgMiru,
            avgMiruLine: Array(d.labels.length).fill(avgMiru),
            avgCt,
            avgCtLine: Array(d.labels.length).fill(avgCt),
            avgWell,
            avgWellLine: Array(d.labels.length).fill(avgWell),
            targetKpiLine: Array(d.labels.length).fill(<?= (float)$targetRau ?>)
        };
    }

    let chartDisplayModes = {
        npt: 'combo',
        rau: 'combo',
        miru: 'combo',
        ct: 'combo',
        well: 'combo'
    };

    function setChartDisplayMode(chartKey, mode) {
        chartDisplayModes[chartKey] = mode;
        const chart = chartInstances[chartKey];

        ['combo', 'bar', 'line'].forEach(m => {
            const btn = document.getElementById(`btnMode_${chartKey}_${m}`);
            if (btn) {
                if (m === mode) {
                    btn.className = 'px-2 py-0.5 rounded font-bold bg-[var(--card)] text-primary shadow-2xs border border-[var(--border)]';
                } else {
                    btn.className = 'px-2 py-0.5 rounded text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition';
                }
            }
        });

        if (!chart) return;

        chart.data.datasets.forEach(ds => {
            const isLine = ds.type === 'line';
            if (mode === 'combo') {
                ds.hidden = false;
            } else if (mode === 'bar') {
                ds.hidden = isLine;
            } else if (mode === 'line') {
                ds.hidden = !isLine;
            }
        });
        chart.update();
    }

    function updateAllChartsData() {
        if (!chartsInitialized) return;
        const d = getFilteredData();
        const lines = computeChartLines(d);

        if (chartInstances.npt) {
            chartInstances.npt.data.labels = d.labels;
            chartInstances.npt.data.datasets[0].data = d.unpaid;
            chartInstances.npt.data.datasets[1].data = d.sbwc;
            chartInstances.npt.data.datasets[2].data = lines.totalNpt;
            chartInstances.npt.data.datasets[3].data = lines.avgNptLine;
            chartInstances.npt.data.datasets[3].label = `Rata-rata Armada (${lines.avgNpt} Jam)`;
            chartInstances.npt.update();
            setChartDisplayMode('npt', chartDisplayModes.npt);
        }

        if (chartInstances.rau) {
            chartInstances.rau.data.labels = d.labels;
            chartInstances.rau.data.datasets[0].data = d.rel;
            chartInstances.rau.data.datasets[1].data = d.ava;
            chartInstances.rau.data.datasets[2].data = d.uti;
            chartInstances.rau.data.datasets[3].data = d.uti;
            chartInstances.rau.data.datasets[4].data = lines.targetKpiLine;
            chartInstances.rau.update();
            setChartDisplayMode('rau', chartDisplayModes.rau);
        }

        if (chartInstances.miru) {
            chartInstances.miru.data.labels = d.labels;
            chartInstances.miru.data.datasets[0].data = d.miru;
            chartInstances.miru.data.datasets[1].data = d.miru;
            chartInstances.miru.data.datasets[2].data = lines.avgMiruLine;
            chartInstances.miru.data.datasets[2].label = `Rata-rata Armada (${lines.avgMiru} Jam)`;
            chartInstances.miru.update();
            setChartDisplayMode('miru', chartDisplayModes.miru);
        }

        if (chartInstances.ct) {
            chartInstances.ct.data.labels = d.labels;
            chartInstances.ct.data.datasets[0].data = d.ct;
            chartInstances.ct.data.datasets[1].data = d.ct;
            chartInstances.ct.data.datasets[2].data = lines.avgCtLine;
            chartInstances.ct.data.datasets[2].label = `Rata-rata Armada (${lines.avgCt} Jam)`;
            chartInstances.ct.update();
            setChartDisplayMode('ct', chartDisplayModes.ct);
        }

        if (chartInstances.well) {
            chartInstances.well.data.labels = d.labels;
            chartInstances.well.data.datasets[0].data = d.well;
            chartInstances.well.data.datasets[1].data = d.well;
            chartInstances.well.data.datasets[2].data = lines.avgWellLine;
            chartInstances.well.data.datasets[2].label = `Rata-rata Armada (${lines.avgWell} Sumur)`;
            chartInstances.well.update();
            setChartDisplayMode('well', chartDisplayModes.well);
        }
    }

    function initMonthlyCharts() {
        const tc = getChartThemeColors();
        const d  = getFilteredData();
        const lines = computeChartLines(d);

        const commonTooltipConfig = {
            backgroundColor: tc.tooltipBg,
            titleColor:      tc.tooltipTitle,
            bodyColor:       tc.tooltipBody,
            borderColor:     tc.tooltipBorder,
            borderWidth:     1,
            padding:         12,
            cornerRadius:    10,
            boxPadding:      6,
            usePointStyle:   true,
            titleFont:       { family: tc.fontSans, size: 12, weight: 'bold' },
            bodyFont:        { family: tc.fontMono, size: 12 },
            footerFont:      { family: tc.fontMono, size: 11, weight: 'bold' }
        };

        const commonScaleTicks = {
            color: tc.ticks,
            font:  { size: 11, family: tc.fontMono }
        };

        const commonGrid = {
            color: tc.grid
        };

        // ══════════════════════════════════════════════════════════════════════
        // 1. CHART NPT ALL RIG (Combo Stacked Bar + Trendline & Fleet Average Line)
        // ══════════════════════════════════════════════════════════════════════
        const ctxNpt = document.getElementById('chartNptAllRig');
        if (ctxNpt) {
            chartInstances.npt = new Chart(ctxNpt, {
                data: {
                    labels: d.labels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'UNPAID (Jam)',
                            data: d.unpaid,
                            backgroundColor: 'rgba(244, 63, 94, 0.90)', // Crimson Rose
                            borderColor: '#e11d48',
                            borderWidth: 1.5,
                            borderRadius: 6,
                            stack: 'Stack 0',
                            order: 2
                        },
                        {
                            type: 'bar',
                            label: 'SBWC (Jam)',
                            data: d.sbwc,
                            backgroundColor: 'rgba(245, 158, 11, 0.90)', // Warm Amber Honey
                            borderColor: '#d97706',
                            borderWidth: 1.5,
                            borderRadius: 6,
                            stack: 'Stack 0',
                            order: 2
                        },
                        {
                            type: 'line',
                            label: 'Garis Tren Total NPT (Jam)',
                            data: lines.totalNpt,
                            borderColor: '#e11d48',
                            backgroundColor: 'rgba(225, 29, 72, 0.08)',
                            borderWidth: 2.5,
                            pointRadius: 4.5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#e11d48',
                            pointBorderWidth: 2,
                            tension: 0.35,
                            fill: false,
                            order: 0
                        },
                        {
                            type: 'line',
                            label: `Rata-rata Armada (${lines.avgNpt} Jam)`,
                            data: lines.avgNptLine,
                            borderColor: '#fb7185',
                            borderWidth: 1.8,
                            borderDash: [5, 4],
                            pointRadius: 0,
                            fill: false,
                            order: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: tc.legend,
                                font: { size: 12, weight: 'bold', family: tc.fontSans },
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                padding: 16
                            }
                        },
                        tooltip: {
                            ...commonTooltipConfig,
                            callbacks: {
                                footer: function(items) {
                                    const nptItem = items.find(it => it.dataset.type === 'line' && it.dataset.label.includes('Tren'));
                                    if (nptItem) {
                                        return `Total NPT: ${Number(nptItem.raw).toFixed(2)} Jam`;
                                    }
                                    let sum = 0;
                                    items.filter(it => it.dataset.type === 'bar').forEach(it => sum += it.parsed.y);
                                    return 'Total NPT: ' + sum.toFixed(2) + ' Jam';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: commonScaleTicks
                        },
                        y: {
                            stacked: false,
                            beginAtZero: true,
                            suggestedMax: 10,
                            grid: commonGrid,
                            ticks: {
                                ...commonScaleTicks,
                                precision: 0,
                                callback: function(val) { return val + ' Jam'; }
                            }
                        }
                    }
                }
            });
        }

        // ══════════════════════════════════════════════════════════════════════
        // 2. CHART RAU ALL RIG (Combo Bar: Rel, Ava + Line: Utilisasi & Target 95%)
        // ══════════════════════════════════════════════════════════════════════
        const ctxRau = document.getElementById('chartRauAllRig');
        if (ctxRau) {
            chartInstances.rau = new Chart(ctxRau, {
                data: {
                    labels: d.labels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'RELIABILITY (%)',
                            data: d.rel,
                            backgroundColor: 'rgba(16, 185, 129, 0.90)', // Vibrant Emerald
                            borderColor: '#059669',
                            borderWidth: 1,
                            borderRadius: { topLeft: 5, topRight: 5, bottomLeft: 0, bottomRight: 0 },
                            barPercentage: 0.85,
                            categoryPercentage: 0.82,
                            order: 2
                        },
                        {
                            type: 'bar',
                            label: 'AVAILABILITY (%)',
                            data: d.ava,
                            backgroundColor: 'rgba(14, 165, 233, 0.90)', // Radiant Sky Blue
                            borderColor: '#0284c7',
                            borderWidth: 1,
                            borderRadius: { topLeft: 5, topRight: 5, bottomLeft: 0, bottomRight: 0 },
                            barPercentage: 0.85,
                            categoryPercentage: 0.82,
                            order: 2
                        },
                        {
                            type: 'bar',
                            label: 'UTILIZATION (%)',
                            data: d.uti,
                            backgroundColor: 'rgba(99, 102, 241, 0.80)', // Royal Indigo
                            borderColor: '#4f46e5',
                            borderWidth: 1,
                            borderRadius: { topLeft: 5, topRight: 5, bottomLeft: 0, bottomRight: 0 },
                            barPercentage: 0.85,
                            categoryPercentage: 0.82,
                            order: 2
                        },
                        {
                            type: 'line',
                            label: 'Garis Tren Utilisasi (%)',
                            data: d.uti,
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79, 70, 229, 0.10)',
                            borderWidth: 2.5,
                            pointRadius: 4.5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#4f46e5',
                            pointBorderWidth: 2,
                            tension: 0.35,
                            fill: false,
                            order: 0
                        },
                        {
                            type: 'line',
                            label: 'Target KPI (<?= number_format($targetRau, 1) ?>%)',
                            data: lines.targetKpiLine,
                            borderColor: '#10b981',
                            borderWidth: 2,
                            borderDash: [6, 4],
                            pointRadius: 0,
                            fill: false,
                            order: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: tc.legend,
                                font: { size: 12, weight: 'bold', family: tc.fontSans },
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                padding: 16
                            }
                        },
                        tooltip: {
                            ...commonTooltipConfig,
                            callbacks: {
                                label: function(c) {
                                    return ` ${c.dataset.label}: ${Number(c.raw).toFixed(1)}%`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: commonScaleTicks
                        },
                        y: {
                            beginAtZero: true,
                            min: 0,
                            max: 105,
                            grid: commonGrid,
                            ticks: {
                                ...commonScaleTicks,
                                callback: function(val) { return val + '%'; }
                            }
                        }
                    }
                }
            });
        }

        // ══════════════════════════════════════════════════════════════════════
        // 3. CHART AVERAGE MIRU (Combo Bar + Line Trend & Fleet Average)
        // ══════════════════════════════════════════════════════════════════════
        const ctxMiru = document.getElementById('chartAvgMiru');
        if (ctxMiru) {
            chartInstances.miru = new Chart(ctxMiru, {
                data: {
                    labels: d.labels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'AVERAGE MIRU (HRS)',
                            data: d.miru,
                            backgroundColor: 'rgba(37, 99, 235, 0.88)', // Cobalt Azure
                            borderColor: '#1d4ed8',
                            borderWidth: 1.5,
                            borderRadius: { topLeft: 6, topRight: 6, bottomLeft: 0, bottomRight: 0 },
                            order: 2
                        },
                        {
                            type: 'line',
                            label: 'Garis Tren MIRU',
                            data: d.miru,
                            borderColor: '#1d4ed8',
                            borderWidth: 2.5,
                            pointRadius: 4.5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#1d4ed8',
                            pointBorderWidth: 2,
                            tension: 0.35,
                            fill: false,
                            order: 0
                        },
                        {
                            type: 'line',
                            label: `Rata-rata Armada (${lines.avgMiru} Jam)`,
                            data: lines.avgMiruLine,
                            borderColor: '#60a5fa',
                            borderWidth: 1.8,
                            borderDash: [5, 4],
                            pointRadius: 0,
                            fill: false,
                            order: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: tc.legend,
                                font: { size: 12, weight: 'bold', family: tc.fontSans },
                                usePointStyle: true,
                                pointStyle: 'rectRounded'
                            }
                        },
                        tooltip: {
                            ...commonTooltipConfig,
                            callbacks: {
                                label: function(c) {
                                    return ` ${c.dataset.label}: ${Number(c.raw).toFixed(2)} Jam/Sumur`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: commonScaleTicks
                        },
                        y: {
                            beginAtZero: true,
                            suggestedMax: 10,
                            grid: commonGrid,
                            ticks: {
                                ...commonScaleTicks,
                                precision: 0,
                                callback: function(val) { return val + ' Jam'; }
                            }
                        }
                    }
                }
            });
        }

        // ══════════════════════════════════════════════════════════════════════
        // 4. CHART AVERAGE CYCLE TIME (Combo Bar + Line Trend & Fleet Average)
        // ══════════════════════════════════════════════════════════════════════
        const ctxCt = document.getElementById('chartAvgCycleTime');
        if (ctxCt) {
            chartInstances.ct = new Chart(ctxCt, {
                data: {
                    labels: d.labels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'AVERAGE CYCLE TIME (HRS)',
                            data: d.ct,
                            backgroundColor: 'rgba(13, 148, 136, 0.88)', // Forest Teal
                            borderColor: '#0f766e',
                            borderWidth: 1.5,
                            borderRadius: { topLeft: 6, topRight: 6, bottomLeft: 0, bottomRight: 0 },
                            order: 2
                        },
                        {
                            type: 'line',
                            label: 'Garis Tren Cycle Time',
                            data: d.ct,
                            borderColor: '#0f766e',
                            borderWidth: 2.5,
                            pointRadius: 4.5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#0f766e',
                            pointBorderWidth: 2,
                            tension: 0.35,
                            fill: false,
                            order: 0
                        },
                        {
                            type: 'line',
                            label: `Rata-rata Armada (${lines.avgCt} Jam)`,
                            data: lines.avgCtLine,
                            borderColor: '#2dd4bf',
                            borderWidth: 1.8,
                            borderDash: [5, 4],
                            pointRadius: 0,
                            fill: false,
                            order: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: tc.legend,
                                font: { size: 12, weight: 'bold', family: tc.fontSans },
                                usePointStyle: true,
                                pointStyle: 'rectRounded'
                            }
                        },
                        tooltip: {
                            ...commonTooltipConfig,
                            callbacks: {
                                label: function(c) {
                                    return ` ${c.dataset.label}: ${Number(c.raw).toFixed(2)} Jam/Sumur`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: commonScaleTicks
                        },
                        y: {
                            beginAtZero: true,
                            suggestedMax: 24,
                            grid: commonGrid,
                            ticks: {
                                ...commonScaleTicks,
                                precision: 0,
                                callback: function(val) { return val + ' Jam'; }
                            }
                        }
                    }
                }
            });
        }

        // ══════════════════════════════════════════════════════════════════════
        // 5. CHART TOTAL WELL JOB (Combo Bar + Line Trend & Fleet Average)
        // ══════════════════════════════════════════════════════════════════════
        const ctxWell = document.getElementById('chartTotalWellJob');
        if (ctxWell) {
            chartInstances.well = new Chart(ctxWell, {
                data: {
                    labels: d.labels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'TOTAL WELL JOB',
                            data: d.well,
                            backgroundColor: 'rgba(124, 58, 237, 0.88)', // Royal Purple
                            borderColor: '#6d28d9',
                            borderWidth: 1.5,
                            borderRadius: { topLeft: 6, topRight: 6, bottomLeft: 0, bottomRight: 0 },
                            order: 2
                        },
                        {
                            type: 'line',
                            label: 'Garis Tren Sumur',
                            data: d.well,
                            borderColor: '#6d28d9',
                            borderWidth: 2.5,
                            pointRadius: 4.5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#6d28d9',
                            pointBorderWidth: 2,
                            tension: 0.35,
                            fill: false,
                            order: 0
                        },
                        {
                            type: 'line',
                            label: `Rata-rata Armada (${lines.avgWell} Sumur)`,
                            data: lines.avgWellLine,
                            borderColor: '#a78bfa',
                            borderWidth: 1.8,
                            borderDash: [5, 4],
                            pointRadius: 0,
                            fill: false,
                            order: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: tc.legend,
                                font: { size: 12, weight: 'bold', family: tc.fontSans },
                                usePointStyle: true,
                                pointStyle: 'rectRounded'
                            }
                        },
                        tooltip: {
                            ...commonTooltipConfig,
                            callbacks: {
                                label: function(c) {
                                    return ` ${c.dataset.label}: ${c.raw} Sumur`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: commonScaleTicks
                        },
                        y: {
                            beginAtZero: true,
                            suggestedMax: 5,
                            grid: commonGrid,
                            ticks: {
                                ...commonScaleTicks,
                                precision: 0,
                                stepSize: 1,
                                callback: function(val) { return val + ' Sumur'; }
                            }
                        }
                    }
                }
            });
        }
    }

    // Sinkronisasi otomatis Chart.js saat user mengganti tema Light / Dark
    const chartThemeObserver = new MutationObserver(() => {
        if (!chartsInitialized) return;
        const tc = getChartThemeColors();

        Object.values(chartInstances).forEach(chart => {
            if (!chart || !chart.options) return;

            if (chart.options.scales) {
                Object.values(chart.options.scales).forEach(scale => {
                    if (scale.ticks) scale.ticks.color = tc.ticks;
                    if (scale.grid)  scale.grid.color  = tc.grid;
                });
            }

            if (chart.options.plugins?.legend?.labels) {
                chart.options.plugins.legend.labels.color = tc.legend;
            }

            if (chart.options.plugins?.tooltip) {
                chart.options.plugins.tooltip.backgroundColor = tc.tooltipBg;
                chart.options.plugins.tooltip.borderColor     = tc.tooltipBorder;
                chart.options.plugins.tooltip.titleColor       = tc.tooltipTitle;
                chart.options.plugins.tooltip.bodyColor        = tc.tooltipBody;
            }

            chart.update('none');
        });
    });

    chartThemeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme', 'class']
    });

    // Auto buka tab grafik jika ada hash #tabContent_charts atau query parameter ?tab=charts
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        if (window.location.hash.includes('charts') || urlParams.get('tab') === 'charts') {
            switchTab('charts');
        }
    });
</script>
<?= $this->endSection() ?>
