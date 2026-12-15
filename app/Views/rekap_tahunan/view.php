<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$bulanShort = [
    1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
    5 => 'MEI', 6 => 'JUN', 7 => 'JUL', 8 => 'AGU',
    9 => 'SEP', 10 => 'OKT', 11 => 'NOV', 12 => 'DES'
];
$bulanFull = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

/* ─── Target RAU & Kebijakan Mutu BMS (Single Source of Truth) ─── */
$targetRel = (float)($rauSetting['target_reliability'] ?? 99.0);
$targetAva = (float)($rauSetting['target_availability'] ?? 98.0);
$targetUti = (float)($rauSetting['target_utilization'] ?? 90.0);

/* Helper warna RAU: HANYA 2 WARNA (Hijau >= Target, Merah < Target) */
$getRelClass = function(float $val) use ($targetRel): string {
    return $val >= $targetRel ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-red-600 dark:text-red-400 font-bold';
};
$getAvaClass = function(float $val) use ($targetAva): string {
    return $val >= $targetAva ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-red-600 dark:text-red-400 font-bold';
};
$getUtiClass = function(float $val) use ($targetUti): string {
    return $val >= $targetUti ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-red-600 dark:text-red-400 font-bold';
};

/* Helper warna Downtime: HANYA 2 WARNA (Hitam = 0, Merah > 0) */
$getDtClass = function(float $hours): string {
    return $hours > 0.00 ? 'text-red-600 dark:text-red-400 font-bold' : 'text-slate-900 dark:text-slate-100 font-semibold';
};

/* ─── Pre-compute Annual Data per Rig + Monthly Fleet Aggregates ─── */
$grandWellJob   = 0;
$grandRevTarget = 0;
$grandRevActual = 0;
$grandMiru      = 0;
$grandOps       = 0;
$grandSbwc      = 0;
$grandUnpaid    = 0;
$grandHoursAll  = 0;

$sumRelAll  = 0;
$sumAvaAll  = 0;
$sumUtilAll = 0;
$rigCount   = 0;

$monthlyFleetAgg = [];
for ($m = 1; $m <= 12; $m++) {
    $monthlyFleetAgg[$m] = [
        'well'       => 0,
        'rev_target' => 0,
        'rev_actual' => 0,
        'miru'       => 0,
        'ops'        => 0,
        'sbwc'       => 0,
        'unpaid'     => 0,
        'rel_sum'    => 0,
        'ava_sum'    => 0,
        'uti_sum'    => 0,
        'rig_cnt'    => 0,
    ];
}

$tableRows = [];
foreach ($annualData as $rigId => $item) {
    $r = $item['rig'];
    $monthsRaw = $item['months'] ?? [];
    $monthsByNum = [];
    foreach ($monthsRaw as $mRow) {
        $bNum = (int)($mRow['bulan'] ?? 0);
        if ($bNum >= 1 && $bNum <= 12) {
            $monthsByNum[$bNum] = $mRow;
        }
    }

    $sumWellJob   = 0;
    $sumRevTarget = 0;
    $sumRevActual = 0;
    $sumMiru      = 0;
    $sumOps       = 0;
    $sumSbwc      = 0;
    $sumUnpaid    = 0;
    $sumHours     = 0;
    $sumRel       = 0;
    $sumAva       = 0;
    $sumUtil      = 0;
    $mCount       = 0;

    for ($m = 1; $m <= 12; $m++) {
        $rowM = $monthsByNum[$m] ?? null;
        $w  = (int)($rowM['total_well_job'] ?? 0);
        $rt = (float)($rowM['revenue_target'] ?? 0);
        $ra = (float)($rowM['revenue_actual'] ?? 0);
        $mi = (float)($rowM['total_miru'] ?? 0);
        $op = (float)($rowM['total_ops'] ?? 0);
        $sb = (float)($rowM['sbwc_jam'] ?? 0);
        $un = (float)($rowM['unpaid_jam'] ?? 0);
        $tj = (float)($rowM['total_jam'] ?? (cal_days_in_month(CAL_GREGORIAN, $m, $tahun) * 24));
        $rl = (float)($rowM['reliability'] ?? 0);
        $av = (float)($rowM['availability'] ?? 0);
        $ut = (float)($rowM['utilization'] ?? 0);

        $sumWellJob   += $w;
        $sumRevTarget += $rt;
        $sumRevActual += $ra;
        $sumMiru      += $mi;
        $sumOps       += $op;
        $sumSbwc      += $sb;
        $sumUnpaid    += $un;
        $sumHours     += $tj;
        $sumRel       += $rl;
        $sumAva       += $av;
        $sumUtil      += $ut;
        $mCount++;

        $monthlyFleetAgg[$m]['well']       += $w;
        $monthlyFleetAgg[$m]['rev_target'] += $rt;
        $monthlyFleetAgg[$m]['rev_actual'] += $ra;
        $monthlyFleetAgg[$m]['miru']       += $mi;
        $monthlyFleetAgg[$m]['ops']        += $op;
        $monthlyFleetAgg[$m]['sbwc']       += $sb;
        $monthlyFleetAgg[$m]['unpaid']     += $un;
        $monthlyFleetAgg[$m]['rel_sum']    += $rl;
        $monthlyFleetAgg[$m]['ava_sum']    += $av;
        $monthlyFleetAgg[$m]['uti_sum']    += $ut;
        $monthlyFleetAgg[$m]['rig_cnt']++;
    }

    $avgRel       = $mCount > 0 ? ($sumRel / $mCount) * 100 : 0;
    $avgAva       = $mCount > 0 ? ($sumAva / $mCount) * 100 : 0;
    $avgUtil      = $mCount > 0 ? ($sumUtil / $mCount) * 100 : 0;
    $sumDt        = $sumSbwc + $sumUnpaid;
    $avgMiruWell  = $sumWellJob > 0 ? ($sumMiru / $sumWellJob) : 0;
    $avgCycleWell = $sumWellJob > 0 ? ($sumOps / $sumWellJob) : 0;
    $revPctRig    = $sumRevTarget > 0 ? round(($sumRevActual / $sumRevTarget) * 100, 1) : 0;

    $grandWellJob   += $sumWellJob;
    $grandRevTarget += $sumRevTarget;
    $grandRevActual += $sumRevActual;
    $grandMiru      += $sumMiru;
    $grandOps       += $sumOps;
    $grandSbwc      += $sumSbwc;
    $grandUnpaid    += $sumUnpaid;
    $grandHoursAll  += $sumHours;

    $sumRelAll  += ($avgRel / 100);
    $sumAvaAll  += ($avgAva / 100);
    $sumUtilAll += ($avgUtil / 100);
    $rigCount++;

    $tableRows[] = [
        'r'             => $r,
        'kontrakSah'    => $item['kontrakSah'] ?? null,
        'monthsByNum'   => $monthsByNum,
        'sumWellJob'    => $sumWellJob,
        'sumRevTarget'  => $sumRevTarget,
        'sumRevActual'  => $sumRevActual,
        'revPctRig'     => $revPctRig,
        'sumMiru'       => $sumMiru,
        'sumOps'        => $sumOps,
        'sumSbwc'       => $sumSbwc,
        'sumUnpaid'     => $sumUnpaid,
        'sumDt'         => $sumDt,
        'avgRel'        => $avgRel,
        'avgAva'        => $avgAva,
        'avgUtil'       => $avgUtil,
        'avgMiruWell'   => $avgMiruWell,
        'avgCycleWell'  => $avgCycleWell,
    ];
}

$avgReliability  = $rigCount > 0 ? ($sumRelAll / $rigCount) * 100 : 0;
$avgAvailability = $rigCount > 0 ? ($sumAvaAll / $rigCount) * 100 : 0;
$avgUtilization  = $rigCount > 0 ? ($sumUtilAll / $rigCount) * 100 : 0;
$grandDt         = $grandSbwc + $grandUnpaid;
$grandRevPct     = $grandRevTarget > 0 ? round(($grandRevActual / $grandRevTarget) * 100, 1) : 0;
$grandProdPct    = $grandHoursAll > 0 ? round((($grandOps + $grandMiru) / $grandHoursAll) * 100, 1) : 0;
$grandDtPct      = $grandHoursAll > 0 ? round(($grandDt / $grandHoursAll) * 100, 2) : 0;
$grandAvgMiru    = $grandWellJob > 0 ? ($grandMiru / $grandWellJob) : 0;
$grandAvgCycle   = $grandWellJob > 0 ? ($grandOps / $grandWellJob) : 0;

/* Top Performers for Leaderboard Strip */
$sortedByRev  = $tableRows;
usort($sortedByRev, fn($a, $b) => $b['sumRevActual'] <=> $a['sumRevActual']);
$topRevRig = $sortedByRev[0] ?? null;

$sortedByWell = $tableRows;
usort($sortedByWell, fn($a, $b) => $b['sumWellJob'] <=> $a['sumWellJob']);
$topWellRig = $sortedByWell[0] ?? null;

$sortedByRel  = $tableRows;
usort($sortedByRel, fn($a, $b) => $b['avgRel'] <=> $a['avgRel']);
$topRelRig = $sortedByRel[0] ?? null;
?>

<style>
    .font-num {
        font-family: 'JetBrains Mono', monospace;
        font-variant-numeric: tabular-nums;
    }
    .custom-scrollbar::-webkit-scrollbar {
        height: 6px;
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.4);
        border-radius: 4px;
    }
</style>

<div class="space-y-6 pb-12">

    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <!-- 1. PANEL KONTROL & FILTER REKAP TAHUNAN                                 -->
    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 mb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-600 dark:text-blue-400 shrink-0 shadow-xs">
                    <i class="fa-solid fa-calendar-check text-xl"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-[11px] font-extrabold tracking-wider uppercase border border-blue-200 dark:border-blue-800">
                            ANNUAL FLEET INTELLIGENCE &bull; JANUARI – DESEMBER <?= $tahun ?>
                        </span>
                        <span class="px-2.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[11px] font-bold border border-slate-200 dark:border-slate-700">
                            <i class="fa-solid fa-oil-well mr-1 text-blue-500"></i><?= $rigCount ?> Unit Rig Aktif
                        </span>
                        <span class="px-2.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[11px] font-bold border border-slate-200 dark:border-slate-700">
                            <i class="fa-solid fa-clock mr-1 text-emerald-500"></i>12 Bulan Kalender
                        </span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white mt-1">
                        REKAPITULASI TAHUNAN OPERASI &amp; REVENUE ARMADA RIG &mdash; TAHUN <?= $tahun ?>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                        PT. BESMINDO MATERI SEWATAMA &bull; Standar Kebijakan Mutu: Reliability &ge; <?= $targetRel ?>% &bull; Availability &ge; <?= $targetAva ?>% &bull; Utilization &ge; <?= $targetUti ?>%
                    </p>
                </div>
            </div>

            <!-- Tombol Aksi Cepat -->
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="<?= base_url("rekap-tahunan/npt/{$tahun}") ?>"
                   class="h-10 px-4 rounded-xl text-xs font-bold inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 transition"
                   title="Lihat Matriks NPT Tahunan">
                    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
                    <span>Pusat NPT Tahunan</span>
                </a>
                <a href="<?= base_url("export/rekap-tahunan/{$tahun}") ?>"
                   class="h-10 px-4 rounded-xl text-xs font-bold inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition"
                   title="Download Excel Rekap Tahunan <?= $tahun ?>">
                    <i class="fa-solid fa-file-excel"></i>
                    <span>Download Excel <?= $tahun ?></span>
                </a>
            </div>
        </div>

        <!-- Baris Kontrol Filter Tahun, Filter Utilitas & Navigasi Cepat -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-end">
            <!-- Pilih Tahun -->
            <div class="md:col-span-3">
                <label for="selectTahun" class="block text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                    <i class="fa-solid fa-calendar mr-1 text-blue-500"></i>Pilih Tahun Kalender
                </label>
                <select id="selectTahun" onchange="navigateTahun()" class="w-full h-10 px-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold font-num focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <?php for ($y = 2024; $y <= 2028; $y++): ?>
                        <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>>Tahun Kalender <?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <!-- Filter Kategori Utilitas Armada -->
            <div class="md:col-span-4">
                <label for="filterUtilLevel" class="block text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                    <i class="fa-solid fa-filter mr-1 text-sky-500"></i>Filter Tingkat Utilitas Armada
                </label>
                <select id="filterUtilLevel" onchange="filterAnnualRigRows()" class="w-full h-10 px-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="all">Semua Armada Rig (<?= $rigCount ?> Unit)</option>
                    <option value="high">Utilitas Tinggi (&ge; 50%)</option>
                    <option value="mid">Utilitas Menengah (20% &ndash; 49%)</option>
                    <option value="low">Utilitas Rendah (&lt; 20%)</option>
                </select>
            </div>

            <!-- Navigasi Cepat Tahun -->
            <div class="md:col-span-5">
                <span class="block text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">
                    <i class="fa-solid fa-bolt mr-1 text-emerald-500"></i>Navigasi Cepat Periode Tahunan
                </span>
                <div class="flex items-center gap-2">
                    <a href="<?= base_url('rekap-tahunan/' . ($tahun - 1)) ?>" class="flex-1 h-10 px-3 rounded-xl bg-slate-50 hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold inline-flex items-center justify-center gap-1.5 transition">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        <span>Tahun <?= $tahun - 1 ?></span>
                    </a>
                    <a href="<?= base_url('rekap-tahunan/' . date('Y')) ?>" class="h-10 px-4 rounded-xl bg-slate-50 hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold inline-flex items-center justify-center gap-1.5 transition" title="Kembali ke Tahun Berjalan">
                        <i class="fa-solid fa-rotate-left text-blue-500"></i>
                        <span>Tahun Ini</span>
                    </a>
                    <a href="<?= base_url('rekap-tahunan/' . ($tahun + 1)) ?>" class="flex-1 h-10 px-3 rounded-xl bg-slate-50 hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold inline-flex items-center justify-center gap-1.5 transition">
                        <span>Tahun <?= $tahun + 1 ?></span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <!-- 2. EMPAT KARTU RINGKASAN KPI TAHUNAN (HARMONISASI WARNA EKSEKUTIF)      -->
    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
        <!-- Card 1: Rata-rata RAU Armada Tahunan -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                        Rata-Rata Reliability <?= $tahun ?>
                    </span>
                    <div class="text-2xl sm:text-3xl font-black mt-1 font-num <?= $getRelClass($avgReliability) ?>">
                        <?= number_format($avgReliability, 2) ?>%
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-num text-slate-500 dark:text-slate-400">
                <span>Availability: <strong class="<?= $getAvaClass($avgAvailability) ?>"><?= number_format($avgAvailability, 1) ?>%</strong></span>
                <span>Utilization: <strong class="<?= $getUtiClass($avgUtilization) ?>"><?= number_format($avgUtilization, 1) ?>%</strong></span>
            </div>
        </div>

        <!-- Card 2: Total Realisasi Revenue Tahunan vs Target -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                        Realisasi Revenue <?= $tahun ?>
                    </span>
                    <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white mt-1 font-num truncate" title="Rp <?= number_format($grandRevActual, 0, ',', '.') ?>">
                        Rp <?= number_format($grandRevActual / 1_000_000_000, 2, ',', '.') ?>M
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-600 dark:text-blue-400 shrink-0">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-num text-slate-500 dark:text-slate-400">
                <span class="truncate">Target: <strong>Rp <?= number_format($grandRevTarget / 1_000_000_000, 2, ',', '.') ?>M</strong></span>
                <span class="px-2 py-0.5 rounded font-bold font-mono text-[10px] bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300"><?= $grandRevPct ?>% Capai</span>
            </div>
        </div>

        <!-- Card 3: Total Sumur & Jam Produktif 1 Tahun -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                        Total Sumur &amp; Jam Produktif
                    </span>
                    <div class="flex items-baseline gap-2 mt-1 font-num">
                        <span class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">
                            <?= number_format($grandWellJob, 0, ',', '.') ?>
                        </span>
                        <span class="text-xs font-bold text-slate-500">Sumur (Well Job)</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-500/20 flex items-center justify-center text-sky-600 dark:text-sky-400 shrink-0">
                    <i class="fa-solid fa-oil-well"></i>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-num text-slate-500 dark:text-slate-400">
                <span>OPS: <strong class="text-slate-700 dark:text-slate-300"><?= number_format($grandOps, 0, ',', '.') ?>j</strong></span>
                <span>MIRU: <strong class="text-slate-700 dark:text-slate-300"><?= number_format($grandMiru, 0, ',', '.') ?>j</strong> (<?= $grandProdPct ?>%)</span>
            </div>
        </div>

        <!-- Card 4: Total Downtime Tahunan (SBWC & Unpaid) -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                        Total Downtime / NPT <?= $tahun ?>
                    </span>
                    <div class="flex items-baseline gap-2 mt-1 font-num">
                        <span class="text-2xl sm:text-3xl font-black <?= $getDtClass($grandDt) ?>">
                            <?= number_format($grandDt, 1) ?>
                        </span>
                        <span class="text-xs font-bold text-slate-500">Jam (<?= $grandDtPct ?>%)</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-600 dark:text-rose-400 shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-num text-slate-500 dark:text-slate-400">
                <span>SBWC: <strong class="<?= $getDtClass($grandSbwc) ?>"><?= number_format($grandSbwc, 1) ?>j</strong></span>
                <span>UNPAID: <strong class="<?= $getDtClass($grandUnpaid) ?>"><?= number_format($grandUnpaid, 1) ?>j</strong></span>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <!-- 3. NAVIGASI TAB REKAPITULASI (TAB 1 S.D. TAB 4)                         -->
    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-2.5 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0 custom-scrollbar">
                <button type="button" onclick="switchRekapTab('table')" id="rekapTabBtn_table"
                    class="rekap-tab-pill px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 border border-blue-200 dark:border-blue-800 transition">
                    <i class="fa-solid fa-file-contract text-blue-600"></i>
                    <span>1. Ringkasan Tahunan Per Rig</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-blue-100 dark:bg-blue-800 text-blue-800 dark:text-blue-200">
                        <?= $rigCount ?>
                    </span>
                </button>
                <button type="button" onclick="switchRekapTab('matrix')" id="rekapTabBtn_matrix"
                    class="rekap-tab-pill px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
                    <i class="fa-solid fa-calendar-days text-emerald-500"></i>
                    <span>2. Matriks 12 Bulan (Jan &ndash; Des)</span>
                </button>
                <button type="button" onclick="switchRekapTab('charts')" id="rekapTabBtn_charts"
                    class="rekap-tab-pill px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
                    <i class="fa-solid fa-chart-column text-sky-500"></i>
                    <span>3. Grafik Analisis Tahunan (5 Chart)</span>
                </button>
                <a href="<?= base_url("rekap-tahunan/npt/{$tahun}") ?>"
                    class="rekap-tab-pill px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
                    <i class="fa-solid fa-clock-rotate-left text-rose-500"></i>
                    <span>4. Rincian NPT Tahunan</span>
                </a>
            </div>

            <!-- Pencarian Cepat Kode / Nama Rig -->
            <div class="relative w-full sm:w-64 shrink-0">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400 pointer-events-none"></i>
                <input type="text" id="searchAnnualRigInput" data-filter-debounce="filterAnnualRigRows"
                    placeholder="Cari Rig (misal: BMS#02)..."
                    class="w-full h-9 pl-9 pr-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-semibold focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 1: RINGKASAN TAHUNAN PER RIG (CARD GRID & TABEL ZERO-SCROLL)        -->
    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <div id="rekapTab_table" class="space-y-4">

        <!-- Sorotan 3 Armada Terbaik Tahun Ini (Clean Corporate Styling) -->
        <?php if ($topRevRig && $topWellRig && $topRelRig): ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
            <!-- 1. Top Revenue -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-600 dark:text-blue-400 shrink-0 font-bold">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">Top Revenue</span>
                        <div class="text-sm font-black text-slate-900 dark:text-white truncate">
                            <?= esc($topRevRig['r']['kode']) ?> <span class="text-xs font-semibold text-slate-500">(<?= esc($topRevRig['r']['nama_rig']) ?>)</span>
                        </div>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-num font-extrabold text-xs shrink-0 border border-blue-200 dark:border-blue-800">
                    Rp <?= number_format($topRevRig['sumRevActual'] / 1_000_000, 1, ',', '.') ?> Jt
                </span>
            </div>

            <!-- 2. Top Well Job -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-500/20 flex items-center justify-center text-sky-600 dark:text-sky-400 shrink-0 font-bold">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">Top Well Job</span>
                        <div class="text-sm font-black text-slate-900 dark:text-white truncate">
                            <?= esc($topWellRig['r']['kode']) ?> <span class="text-xs font-semibold text-slate-500">(<?= esc($topWellRig['r']['nama_rig']) ?>)</span>
                        </div>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-sky-50 dark:bg-sky-900/30 text-sky-700 dark:text-sky-300 font-num font-extrabold text-xs shrink-0 border border-sky-200 dark:border-sky-800">
                    <?= $topWellRig['sumWellJob'] ?> Sumur
                </span>
            </div>

            <!-- 3. Top Reliability -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0 font-bold">
                        <i class="fa-solid fa-medal"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">Top Reliability</span>
                        <div class="text-sm font-black text-slate-900 dark:text-white truncate">
                            <?= esc($topRelRig['r']['kode']) ?> <span class="text-xs font-semibold text-slate-500">(<?= esc($topRelRig['r']['nama_rig']) ?>)</span>
                        </div>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 font-num font-extrabold text-xs shrink-0 border border-emerald-200 dark:border-emerald-800">
                    <?= number_format($topRelRig['avgRel'], 2) ?>%
                </span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Sub-Bar Header & Switcher Tampilan (Card Grid vs Tabel Modern) -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl px-5 py-3.5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-layer-group text-sm"></i>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-black tracking-wider uppercase text-slate-900 dark:text-white">
                        ANNUAL SUMMARY OPERATION &amp; REVENUE &mdash; PT. BESMINDO MATERI SEWATAMA (TAHUN <?= $tahun ?>)
                    </h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                        Tampilan 100% muat di lebar layar tanpa scroll horizontal (Zero Horizontal Scroll).
                    </p>
                </div>
            </div>

            <!-- View Switcher Toggle: Card Grid vs Modern Table -->
            <div class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 p-1 bg-slate-100 dark:bg-slate-800 shrink-0">
                <button type="button" onclick="setAnnualViewMode('card')" id="btnViewCard"
                    class="px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 bg-white dark:bg-slate-900 shadow-xs text-blue-600 dark:text-blue-400">
                    <i class="fa-solid fa-grip"></i>
                    <span>Card Grid (2 Kolom)</span>
                </button>
                <button type="button" onclick="setAnnualViewMode('table')" id="btnViewTable"
                    class="px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
                    <i class="fa-solid fa-table-list"></i>
                    <span>Tabel Modern (Stacked)</span>
                </button>
            </div>
        </div>

        <!-- ─────────────────────────────────────────────────────────────────── -->
        <!-- VIEW MODE A: CARD GRID 2 KOLOM (ZERO HORIZONTAL SCROLL)            -->
        <!-- ─────────────────────────────────────────────────────────────────── -->
        <div id="containerAnnualCards" class="grid grid-cols-1 xl:grid-cols-2 gap-4">
            <?php foreach ($tableRows as $row):
                $r = $row['r'];
                $utilCat = $row['avgUtil'] >= 50 ? 'high' : ($row['avgUtil'] >= 20 ? 'mid' : 'low');
            ?>
            <div class="annual-rig-item annual-rig-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs hover:border-blue-400 dark:hover:border-blue-500 transition-all flex flex-col justify-between gap-3.5"
                 data-rig="<?= esc(strtolower($r['kode'] . ' ' . $r['nama_rig'])) ?>"
                 data-util="<?= $utilCat ?>">

                <!-- Row 1: Header (Foto Logo Besmindo, Rig Code, Nama, Kontrak Sah, Tombol Aksi) -->
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3 min-w-0">
                        <!-- Foto / Logo Besmindo -->
                        <div class="w-11 h-11 rounded-xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 p-1.5 flex items-center justify-center shrink-0 shadow-2xs">
                            <img src="<?= base_url('assets/img/bms_emblem_transparent.png') ?>" alt="Logo Besmindo" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2 py-0.5 rounded-lg text-xs font-mono font-black bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 border border-blue-200 dark:border-blue-800 shrink-0">
                                    <?= esc($r['kode']) ?>
                                </span>
                                <h4 class="font-extrabold text-sm text-slate-900 dark:text-white truncate">
                                    <?= esc($r['nama_rig']) ?>
                                </h4>
                                <?php if (!empty($row['kontrakSah'])): ?>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200 dark:border-slate-700 shrink-0">
                                        <?= esc($row['kontrakSah']['nomor_kontrak']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono text-slate-400 bg-slate-100 dark:bg-slate-800 shrink-0">
                                        Non-Kontrak
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="text-[11px] font-mono tabular-nums text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                                <?php if (!empty($row['kontrakSah'])): ?>
                                    Pagu: <span class="font-semibold text-slate-700 dark:text-slate-300">Rp <?= number_format((float)$row['kontrakSah']['nilai_kontrak'] / 1_000_000_000, 2, ',', '.') ?>M</span>
                                    &bull; ODR: <span class="font-semibold text-slate-700 dark:text-slate-300">Rp <?= number_format((float)$row['kontrakSah']['odr'] / 1_000_000, 0, ',', '.') ?> Jt/hr</span>
                                <?php else: ?>
                                    - Belum Ada Kontrak Terpasang -
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Rincian 12 Bulan -->
                    <a href="<?= base_url("rekap-tahunan/rig/{$r['id']}/{$tahun}") ?>"
                       class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-600 text-slate-700 hover:text-white dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-blue-600 text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                       title="Lihat Rincian 12 Bulan <?= esc($r['kode']) ?>">
                        <span>Rincian 12B</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <!-- Row 2: 4 Grid Mini Panel Sejajar (RAU, Jam Produktif, Downtime, Revenue) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- Panel A: Kinerja RAU (Kebijakan Mutu BMS) -->
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center justify-between">
                            <span>Kinerja RAU (1 Tahun)</span>
                            <span class="text-[9px] font-normal text-slate-400">Target Mutu</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1.5 mt-2 pt-1 border-t border-slate-200/60 dark:border-slate-700/60 text-center font-mono tabular-nums">
                            <div>
                                <span class="text-[10px] block text-slate-500">REL</span>
                                <span class="text-xs sm:text-sm <?= $getRelClass($row['avgRel']) ?>"><?= number_format($row['avgRel'], 1) ?>%</span>
                                <span class="text-[9px] block text-slate-400">&ge;<?= $targetRel ?>%</span>
                            </div>
                            <div>
                                <span class="text-[10px] block text-slate-500">AVA</span>
                                <span class="text-xs sm:text-sm <?= $getAvaClass($row['avgAva']) ?>"><?= number_format($row['avgAva'], 1) ?>%</span>
                                <span class="text-[9px] block text-slate-400">&ge;<?= $targetAva ?>%</span>
                            </div>
                            <div>
                                <span class="text-[10px] block text-slate-500">UTI</span>
                                <span class="text-xs sm:text-sm <?= $getUtiClass($row['avgUtil']) ?>"><?= number_format($row['avgUtil'], 1) ?>%</span>
                                <span class="text-[9px] block text-slate-400">&ge;<?= $targetUti ?>%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Panel B: Jam Produktif & Well Job -->
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center justify-between">
                            <span>Jam Produktif &amp; Sumur</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-black font-mono bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300">
                                <?= $row['sumWellJob'] ?> Sumur
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 mt-2 pt-1 border-t border-slate-200/60 dark:border-slate-700/60 text-xs font-mono tabular-nums">
                            <div>
                                <span class="text-[10px] text-slate-500 block">Jam OPS:</span>
                                <span class="font-bold text-slate-900 dark:text-white"><?= number_format($row['sumOps'], 1) ?>j</span>
                                <span class="text-[9px] text-slate-500 block">Cycle: <?= number_format($row['avgCycleWell'], 1) ?>j</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 block">Jam MIRU:</span>
                                <span class="font-bold text-slate-900 dark:text-white"><?= number_format($row['sumMiru'], 1) ?>j</span>
                                <span class="text-[9px] text-slate-500 block">Avg: <?= number_format($row['avgMiruWell'], 1) ?>j</span>
                            </div>
                        </div>
                    </div>

                    <!-- Panel C: Akumulasi Downtime (SBWC & UNPAID) -->
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center justify-between">
                            <span>Akumulasi Downtime</span>
                            <span class="text-[10px] font-mono <?= $getDtClass($row['sumDt']) ?>">Total: <?= number_format($row['sumDt'], 1) ?>j</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 mt-2 pt-1 border-t border-slate-200/60 dark:border-slate-700/60 text-center font-mono tabular-nums">
                            <div class="bg-white dark:bg-slate-800 p-1.5 rounded-lg border border-slate-200/70 dark:border-slate-700">
                                <span class="text-[10px] text-slate-500 block">SBWC</span>
                                <span class="text-xs <?= $getDtClass($row['sumSbwc']) ?>"><?= number_format($row['sumSbwc'], 1) ?> Jam</span>
                            </div>
                            <div class="bg-white dark:bg-slate-800 p-1.5 rounded-lg border border-slate-200/70 dark:border-slate-700">
                                <span class="text-[10px] text-slate-500 block">UNPAID</span>
                                <span class="text-xs <?= $getDtClass($row['sumUnpaid']) ?>"><?= number_format($row['sumUnpaid'], 1) ?> Jam</span>
                            </div>
                        </div>
                    </div>

                    <!-- Panel D: Revenue (1 Tahun Kalender) -->
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center justify-between">
                            <span>Revenue (1 Tahun)</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-black font-mono bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                <?= $row['revPctRig'] ?>% Capai
                            </span>
                        </div>
                        <div class="mt-2 pt-1 border-t border-slate-200/60 dark:border-slate-700/60 space-y-1 font-mono tabular-nums">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-500 text-[10px]">Actual:</span>
                                <span class="font-black text-emerald-600 dark:text-emerald-400">Rp <?= number_format($row['sumRevActual'], 0, ',', '.') ?></span>
                            </div>
                            <div class="flex justify-between items-center text-[10.5px]">
                                <span class="text-slate-400 text-[10px]">Target:</span>
                                <span class="text-slate-600 dark:text-slate-400">Rp <?= number_format($row['sumRevTarget'], 0, ',', '.') ?></span>
                            </div>
                            <!-- Progress bar tipis -->
                            <div class="w-full bg-slate-200 dark:bg-slate-700 h-1.5 rounded-full overflow-hidden mt-1">
                                <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: <?= min(100, $row['revPctRig']) ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>
        </div>

        <!-- ─────────────────────────────────────────────────────────────────── -->
        <!-- VIEW MODE B: TABEL MODERN 6 KOLOM STACKED (ZERO HORIZONTAL SCROLL)  -->
        <!-- ─────────────────────────────────────────────────────────────────── -->
        <div id="containerAnnualTable" class="hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
            <table class="w-full text-left border-collapse table-fixed">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/80 border-b border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-[11px] font-black uppercase tracking-wider">
                        <th class="py-3 px-3 w-[22%]">1. Armada Rig &amp; Kontrak</th>
                        <th class="py-3 px-3 w-[18%]">2. Kinerja RAU (1 Thn)</th>
                        <th class="py-3 px-3 w-[20%]">3. Jam Produktif &amp; Well</th>
                        <th class="py-3 px-3 w-[15%]">4. Downtime (SBWC/Unp)</th>
                        <th class="py-3 px-3 w-[17%]">5. Revenue (1 Tahun)</th>
                        <th class="py-3 px-3 w-[8%] text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    <?php foreach ($tableRows as $row):
                        $r = $row['r'];
                        $utilCat = $row['avgUtil'] >= 50 ? 'high' : ($row['avgUtil'] >= 20 ? 'mid' : 'low');
                    ?>
                    <tr class="annual-rig-item annual-rig-tr hover:bg-slate-50 dark:hover:bg-slate-800/50 transition"
                        data-rig="<?= esc(strtolower($r['kode'] . ' ' . $r['nama_rig'])) ?>"
                        data-util="<?= $utilCat ?>">
                        <!-- 1. Armada Rig & Kontrak -->
                        <td class="py-3 px-3 align-top">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 p-1 flex items-center justify-center shrink-0 shadow-2xs">
                                    <img src="<?= base_url('assets/img/bms_emblem_transparent.png') ?>" alt="Logo Besmindo" class="w-full h-full object-contain">
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="px-1.5 py-0.5 rounded font-mono font-black text-xs bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 border border-blue-200 dark:border-blue-800 shrink-0">
                                            <?= esc($r['kode']) ?>
                                        </span>
                                        <span class="font-extrabold text-slate-900 dark:text-white truncate"><?= esc($r['nama_rig']) ?></span>
                                    </div>
                                    <?php if (!empty($row['kontrakSah'])): ?>
                                        <div class="text-[10px] font-mono text-blue-700 dark:text-blue-400 mt-0.5 truncate" title="Kontrak: <?= esc($row['kontrakSah']['nomor_kontrak']) ?>">
                                            <i class="fa-solid fa-file-contract mr-1"></i><?= esc($row['kontrakSah']['nomor_kontrak']) ?>
                                        </div>
                                        <div class="text-[10px] font-mono tabular-nums text-slate-500 dark:text-slate-400">
                                            Pagu: Rp <?= number_format((float)$row['kontrakSah']['nilai_kontrak'] / 1_000_000_000, 2, ',', '.') ?>M &bull; Rp <?= number_format((float)$row['kontrakSah']['odr'] / 1_000_000, 0, ',', '.') ?>Jt/hr
                                        </div>
                                    <?php else: ?>
                                        <div class="text-[10px] font-mono text-slate-400 mt-0.5">- Non Kontrak -</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>

                        <!-- 2. Kinerja RAU (1 Tahun) -->
                        <td class="py-3 px-3 align-top font-mono tabular-nums">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500 text-[10px]">REL:</span>
                                <span class="<?= $getRelClass($row['avgRel']) ?>"><?= number_format($row['avgRel'], 1) ?>%</span>
                            </div>
                            <div class="flex items-center justify-between text-xs mt-0.5">
                                <span class="text-slate-500 text-[10px]">AVA:</span>
                                <span class="<?= $getAvaClass($row['avgAva']) ?>"><?= number_format($row['avgAva'], 1) ?>%</span>
                            </div>
                            <div class="flex items-center justify-between text-xs mt-0.5">
                                <span class="text-slate-500 text-[10px]">UTI:</span>
                                <span class="<?= $getUtiClass($row['avgUtil']) ?>"><?= number_format($row['avgUtil'], 1) ?>%</span>
                            </div>
                        </td>

                        <!-- 3. Jam Produktif & Well -->
                        <td class="py-3 px-3 align-top font-mono tabular-nums">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] text-slate-500">Well Job:</span>
                                <span class="font-black px-1.5 py-0.2 rounded bg-sky-50 text-sky-700 dark:bg-sky-900/30 dark:text-sky-300 text-xs">
                                    <?= $row['sumWellJob'] ?> Sumur
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] mt-1">
                                <span class="text-slate-500 text-[10px]">OPS:</span>
                                <span class="font-bold text-slate-900 dark:text-white"><?= number_format($row['sumOps'], 1) ?>j <span class="text-[9px] text-slate-400 font-normal">(CT: <?= number_format($row['avgCycleWell'], 1) ?>j)</span></span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] mt-0.5">
                                <span class="text-slate-500 text-[10px]">MIRU:</span>
                                <span class="font-bold text-slate-900 dark:text-white"><?= number_format($row['sumMiru'], 1) ?>j <span class="text-[9px] text-slate-400 font-normal">(Avg: <?= number_format($row['avgMiruWell'], 1) ?>j)</span></span>
                            </div>
                        </td>

                        <!-- 4. Downtime (SBWC / Unpaid) -->
                        <td class="py-3 px-3 align-top font-mono tabular-nums">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500 text-[10px]">Total DT:</span>
                                <span class="<?= $getDtClass($row['sumDt']) ?>"><?= number_format($row['sumDt'], 1) ?>j</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] mt-0.5">
                                <span class="text-slate-500 text-[10px]">SBWC:</span>
                                <span class="<?= $getDtClass($row['sumSbwc']) ?>"><?= number_format($row['sumSbwc'], 1) ?>j</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] mt-0.5">
                                <span class="text-slate-500 text-[10px]">UNPAID:</span>
                                <span class="<?= $getDtClass($row['sumUnpaid']) ?>"><?= number_format($row['sumUnpaid'], 1) ?>j</span>
                            </div>
                        </td>

                        <!-- 5. Revenue (1 Tahun) -->
                        <td class="py-3 px-3 align-top font-mono tabular-nums">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500 text-[10px]">Actual:</span>
                                <span class="font-black text-emerald-600 dark:text-emerald-400">Rp <?= number_format($row['sumRevActual'] / 1_000_000, 1, ',', '.') ?>M</span>
                            </div>
                            <div class="flex items-center justify-between text-[10px] text-slate-500 mt-0.5">
                                <span>Target:</span>
                                <span>Rp <?= number_format($row['sumRevTarget'] / 1_000_000, 1, ',', '.') ?>M</span>
                            </div>
                            <div class="w-full bg-slate-200 dark:bg-slate-700 h-1.5 rounded-full overflow-hidden mt-1.5">
                                <div class="bg-emerald-500 h-full rounded-full" style="width: <?= min(100, $row['revPctRig']) ?>%"></div>
                            </div>
                            <div class="text-[9px] text-right text-slate-500 mt-0.5"><?= $row['revPctRig'] ?>%</div>
                        </td>

                        <!-- 6. Aksi -->
                        <td class="py-3 px-3 align-middle text-center">
                            <a href="<?= base_url("rekap-tahunan/rig/{$r['id']}/{$tahun}") ?>"
                               class="inline-flex items-center justify-center p-2 rounded-lg bg-slate-100 hover:bg-blue-600 text-slate-700 hover:text-white dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-blue-600 transition"
                               title="Lihat Rincian 12 Bulan <?= esc($r['kode']) ?>">
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <!-- Baris Rata-Rata Armada (Clean Slate Executive Styling) -->
                    <tr class="bg-slate-100 dark:bg-slate-800/90 text-slate-900 dark:text-slate-100 border-t-2 border-slate-300 dark:border-slate-700 font-bold text-xs font-mono tabular-nums">
                        <td class="py-3 px-3 font-sans font-black">
                            RATA-RATA ARMADA (<?= $rigCount ?> RIG)
                        </td>
                        <td class="py-3 px-3">
                            <div class="flex justify-between text-xs"><span>REL:</span><span class="<?= $getRelClass($avgReliability) ?>"><?= number_format($avgReliability, 1) ?>%</span></div>
                            <div class="flex justify-between text-xs"><span>AVA:</span><span class="<?= $getAvaClass($avgAvailability) ?>"><?= number_format($avgAvailability, 1) ?>%</span></div>
                            <div class="flex justify-between text-xs"><span>UTI:</span><span class="<?= $getUtiClass($avgUtilization) ?>"><?= number_format($avgUtilization, 1) ?>%</span></div>
                        </td>
                        <td class="py-3 px-3">
                            <div class="flex justify-between text-xs"><span>Avg Well:</span><span class="font-black text-sky-600 dark:text-sky-400"><?= $rigCount > 0 ? number_format($grandWellJob / $rigCount, 1) : 0 ?></span></div>
                            <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-400"><span>Avg OPS:</span><span><?= $rigCount > 0 ? number_format($grandOps / $rigCount, 1) : 0 ?>j</span></div>
                            <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-400"><span>Avg MIRU:</span><span><?= $rigCount > 0 ? number_format($grandMiru / $rigCount, 1) : 0 ?>j</span></div>
                        </td>
                        <td class="py-3 px-3">
                            <div class="flex justify-between text-xs"><span>Avg DT:</span><span class="<?= $getDtClass($grandDt / max(1, $rigCount)) ?>"><?= $rigCount > 0 ? number_format($grandDt / $rigCount, 1) : 0 ?>j</span></div>
                            <div class="flex justify-between text-[11px]"><span>SBWC:</span><span class="<?= $getDtClass($grandSbwc / max(1, $rigCount)) ?>"><?= $rigCount > 0 ? number_format($grandSbwc / $rigCount, 1) : 0 ?>j</span></div>
                            <div class="flex justify-between text-[11px]"><span>UNPAID:</span><span class="<?= $getDtClass($grandUnpaid / max(1, $rigCount)) ?>"><?= $rigCount > 0 ? number_format($grandUnpaid / $rigCount, 1) : 0 ?>j</span></div>
                        </td>
                        <td class="py-3 px-3">
                            <div class="flex justify-between text-xs font-black text-emerald-600 dark:text-emerald-400">
                                <span>Actual:</span>
                                <span>Rp <?= $rigCount > 0 ? number_format(($grandRevActual / $rigCount) / 1_000_000, 1, ',', '.') : 0 ?>M</span>
                            </div>
                            <div class="flex justify-between text-[10px] text-slate-500">
                                <span>Target:</span>
                                <span>Rp <?= $rigCount > 0 ? number_format(($grandRevTarget / $rigCount) / 1_000_000, 1, ',', '.') : 0 ?>M</span>
                            </div>
                        </td>
                        <td class="py-3 px-3 text-center text-[10px] font-sans font-bold text-slate-500">AVG</td>
                    </tr>

                    <!-- Baris Grand Total Akumulasi (Clean Corporate Dark Strip) -->
                    <tr class="bg-slate-900 text-white dark:bg-slate-950 dark:text-white border-t border-slate-700 font-black text-xs font-mono tabular-nums">
                        <td class="py-3.5 px-3 font-sans">
                            GRAND TOTAL AKUMULASI <?= $tahun ?>
                        </td>
                        <td class="py-3.5 px-3 font-sans text-[11px] text-slate-300">
                            12 BULAN KALENDER
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="flex justify-between text-xs">
                                <span>Total Well:</span>
                                <span class="text-sky-300"><?= number_format($grandWellJob, 0, ',', '.') ?> Sumur</span>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-300">
                                <span>Total OPS:</span>
                                <span><?= number_format($grandOps, 0, ',', '.') ?>j</span>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-300">
                                <span>Total MIRU:</span>
                                <span><?= number_format($grandMiru, 0, ',', '.') ?>j</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="flex justify-between text-xs">
                                <span>Total DT:</span>
                                <span class="<?= $grandDt > 0 ? 'text-red-400' : 'text-slate-100' ?>"><?= number_format($grandDt, 1) ?>j</span>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-300">
                                <span>SBWC:</span>
                                <span class="<?= $grandSbwc > 0 ? 'text-red-400' : 'text-slate-100' ?>"><?= number_format($grandSbwc, 1) ?>j</span>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-300">
                                <span>UNPAID:</span>
                                <span class="<?= $grandUnpaid > 0 ? 'text-red-400' : 'text-slate-100' ?>"><?= number_format($grandUnpaid, 1) ?>j</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="flex justify-between text-xs text-emerald-400">
                                <span>Actual:</span>
                                <span>Rp <?= number_format($grandRevActual / 1_000_000_000, 2, ',', '.') ?>M</span>
                            </div>
                            <div class="flex justify-between text-[10px] text-slate-400">
                                <span>Target:</span>
                                <span>Rp <?= number_format($grandRevTarget / 1_000_000_000, 2, ',', '.') ?>M</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 text-center text-emerald-400 font-sans text-xs">
                            <?= $grandRevPct ?>%
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- ─────────────────────────────────────────────────────────────────── -->
        <!-- EXECUTIVE SUMMARY CARDS (RATA-RATA & GRAND TOTAL)                   -->
        <!-- ─────────────────────────────────────────────────────────────────── -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-2">
            <!-- Summary 1: Rata-Rata Armada -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between pb-2.5 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-calculator text-xs"></i>
                        </div>
                        <h4 class="font-black text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">
                            RATA-RATA ARMADA (<?= $rigCount ?> RIG)
                        </h4>
                    </div>
                    <span class="text-[11px] font-mono font-bold text-slate-500">12 Bulan Kalender</span>
                </div>
                <div class="grid grid-cols-3 gap-2.5 text-center font-mono tabular-nums">
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                        <span class="text-[10px] text-slate-500 block">Avg Reliability</span>
                        <span class="text-base <?= $getRelClass($avgReliability) ?>"><?= number_format($avgReliability, 2) ?>%</span>
                        <span class="text-[9px] text-slate-400 block">&ge;<?= $targetRel ?>%</span>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                        <span class="text-[10px] text-slate-500 block">Avg Availability</span>
                        <span class="text-base <?= $getAvaClass($avgAvailability) ?>"><?= number_format($avgAvailability, 2) ?>%</span>
                        <span class="text-[9px] text-slate-400 block">&ge;<?= $targetAva ?>%</span>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                        <span class="text-[10px] text-slate-500 block">Avg Utilization</span>
                        <span class="text-base <?= $getUtiClass($avgUtilization) ?>"><?= number_format($avgUtilization, 2) ?>%</span>
                        <span class="text-[9px] text-slate-400 block">&ge;<?= $targetUti ?>%</span>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs font-mono tabular-nums pt-1 text-slate-600 dark:text-slate-400">
                    <div>Avg Well: <strong class="text-sky-600 dark:text-sky-400"><?= $rigCount > 0 ? number_format($grandWellJob / $rigCount, 1) : 0 ?></strong></div>
                    <div>Avg DT: <strong class="<?= $getDtClass($grandDt / max(1, $rigCount)) ?>"><?= $rigCount > 0 ? number_format($grandDt / $rigCount, 1) : 0 ?>j</strong></div>
                    <div class="text-right">Avg Rev: <strong class="text-emerald-600 dark:text-emerald-400">Rp <?= $rigCount > 0 ? number_format(($grandRevActual / $rigCount) / 1_000_000, 1, ',', '.') : 0 ?>M</strong></div>
                </div>
            </div>

            <!-- Summary 2: Grand Total Akumulasi -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between pb-2.5 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-sigma text-xs"></i>
                        </div>
                        <h4 class="font-black text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">
                            GRAND TOTAL AKUMULASI <?= $tahun ?>
                        </h4>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                        Capaian: <?= $grandRevPct ?>%
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2.5 text-center font-mono tabular-nums">
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                        <span class="text-[10px] text-slate-500 block">Total Well Job</span>
                        <span class="text-base font-black text-sky-600 dark:text-sky-400"><?= number_format($grandWellJob, 0, ',', '.') ?></span>
                        <span class="text-[9px] text-slate-400 block">Sumur Selesai</span>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                        <span class="text-[10px] text-slate-500 block">Jam OPS + MIRU</span>
                        <span class="text-base font-black text-slate-900 dark:text-white"><?= number_format(($grandOps + $grandMiru), 0, ',', '.') ?>j</span>
                        <span class="text-[9px] text-slate-400 block"><?= $grandProdPct ?>% Produktif</span>
                    </div>
                    <div class="bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800">
                        <span class="text-[10px] text-slate-500 block">Total Revenue</span>
                        <span class="text-base font-black text-emerald-600 dark:text-emerald-400">Rp <?= number_format($grandRevActual / 1_000_000_000, 2, ',', '.') ?>M</span>
                        <span class="text-[9px] text-slate-400 block">Target: Rp <?= number_format($grandRevTarget / 1_000_000_000, 2, ',', '.') ?>M</span>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs font-mono tabular-nums pt-1 text-slate-600 dark:text-slate-400">
                    <div>OPS: <strong class="text-slate-900 dark:text-white"><?= number_format($grandOps, 0, ',', '.') ?>j</strong></div>
                    <div>MIRU: <strong class="text-slate-900 dark:text-white"><?= number_format($grandMiru, 0, ',', '.') ?>j</strong></div>
                    <div class="text-right">Downtime: <strong class="<?= $getDtClass($grandDt) ?>"><?= number_format($grandDt, 1) ?>j</strong></div>
                </div>
            </div>
        </div>

    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 2: MATRIKS 12 BULAN (JANUARI – DESEMBER) PER RIG                     -->
    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <div id="rekapTab_matrix" class="hidden space-y-4">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-calendar-days text-emerald-500"></i>
                    <span>MATRIKS HISTORIS 12 BULAN (JANUARI &ndash; DESEMBER <?= $tahun ?>)</span>
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Pilih indikator metrik untuk membandingkan performa bulanan antar rig. Klik header JAN&ndash;DES untuk membuka Monthly Report.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <label for="matrixMetricSelect" class="text-xs font-extrabold uppercase text-slate-500 dark:text-slate-400">Metrik:</label>
                <select id="matrixMetricSelect" onchange="changeMatrixMetric(this.value)" class="h-10 px-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-bold focus:outline-none focus:border-blue-500">
                    <option value="well">Jumlah Well Job (Sumur)</option>
                    <option value="rev">Revenue Actual (Juta Rp)</option>
                    <option value="ops">Jam Operasi / OPS (Jam)</option>
                    <option value="util">Utilization Rate (%)</option>
                    <option value="dt">Total Downtime / NPT (Jam)</option>
                </select>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-3 bg-slate-50 dark:bg-slate-800/70 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <span class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white" id="matrixTitleBanner">
                    MATRIKS JUMLAH WELL JOB (SUMUR) BULANAN &mdash; TAHUN <?= $tahun ?>
                </span>
                <span class="text-[11px] text-blue-600 dark:text-blue-400 font-num">Klik header JAN&ndash;DES untuk buka laporan</span>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-xs text-left border-collapse font-num">
                    <thead>
                        <tr class="bg-slate-100 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-extrabold uppercase text-[11px]">
                            <th class="py-2.5 px-3 w-10 text-center">NO</th>
                            <th class="py-2.5 px-3 w-20 text-center">RIG</th>
                            <th class="py-2.5 px-3 text-left">NAMA ARMADA</th>
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <th class="py-2.5 px-2 text-right">
                                    <a href="<?= base_url("monthly-report/{$m}/{$tahun}") ?>"
                                       class="hover:underline text-blue-600 dark:text-blue-400 block"
                                       title="Buka Monthly Report <?= $bulanFull[$m] ?> <?= $tahun ?>">
                                        <?= $bulanShort[$m] ?>
                                    </a>
                                </th>
                            <?php endfor; ?>
                            <th class="py-2.5 px-3 text-right bg-slate-200/80 dark:bg-slate-700/80 text-slate-900 dark:text-white">TOTAL / AVG</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <?php $noM = 1; foreach ($tableRows as $row):
                            $r = $row['r'];
                            $utilCat = $row['avgUtil'] >= 50 ? 'high' : ($row['avgUtil'] >= 20 ? 'mid' : 'low');
                        ?>
                        <tr class="annual-rig-item annual-rig-matrix hover:bg-slate-50 dark:hover:bg-slate-800/50 transition"
                            data-rig="<?= esc(strtolower($r['kode'] . ' ' . $r['nama_rig'])) ?>"
                            data-util="<?= $utilCat ?>">
                            <td class="py-2 px-3 text-center text-slate-500 font-bold"><?= $noM++ ?></td>
                            <td class="py-2 px-3 text-center font-black text-blue-600 dark:text-blue-400 bg-slate-50/50 dark:bg-slate-800/30"><?= esc($r['kode']) ?></td>
                            <td class="py-2 px-3 font-semibold text-slate-800 dark:text-slate-200 truncate max-w-[150px]"><?= esc($r['nama_rig']) ?></td>
                            <?php for ($m = 1; $m <= 12; $m++):
                                $mRow = $row['monthsByNum'][$m] ?? null;
                                $valWell = (int)($mRow['total_well_job'] ?? 0);
                                $valRev  = round(((float)($mRow['revenue_actual'] ?? 0)) / 1000000, 1);
                                $valOps  = round((float)($mRow['total_ops'] ?? 0), 1);
                                $valUtil = round(((float)($mRow['utilization'] ?? 0)) * 100, 1);
                                $valDt   = round(((float)($mRow['sbwc_jam'] ?? 0)) + ((float)($mRow['unpaid_jam'] ?? 0)), 1);
                            ?>
                                <td class="py-2 px-2 text-right tabular-nums matrix-cell"
                                    data-well="<?= $valWell ?>"
                                    data-rev="<?= number_format($valRev, 1, ',', '.') ?>"
                                    data-ops="<?= number_format($valOps, 1, ',', '.') ?>"
                                    data-util="<?= number_format($valUtil, 1, ',', '.') ?>%"
                                    data-dt="<?= number_format($valDt, 1, ',', '.') ?>">
                                    <?= $valWell ?>
                                </td>
                            <?php endfor; ?>
                            <td class="py-2 px-3 text-right font-black bg-slate-50 dark:bg-slate-800/50 tabular-nums matrix-total-cell"
                                data-well="<?= $row['sumWellJob'] ?>"
                                data-rev="<?= number_format($row['sumRevActual'] / 1000000, 1, ',', '.') ?> Jt"
                                data-ops="<?= number_format($row['sumOps'], 1, ',', '.') ?>"
                                data-util="<?= number_format($row['avgUtil'], 1, ',', '.') ?>%"
                                data-dt="<?= number_format($row['sumDt'], 1, ',', '.') ?>">
                                <?= $row['sumWellJob'] ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-100 dark:bg-slate-800 font-bold border-t-2 border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-100">
                            <td colspan="3" class="py-2.5 px-3 text-center uppercase font-black">TOTAL ARMADA BULANAN</td>
                            <?php for ($m = 1; $m <= 12; $m++):
                                $fWell = $monthlyFleetAgg[$m]['well'];
                                $fRev  = round($monthlyFleetAgg[$m]['rev_actual'] / 1000000, 1);
                                $fOps  = round($monthlyFleetAgg[$m]['ops'], 1);
                                $fCnt  = $monthlyFleetAgg[$m]['rig_cnt'];
                                $fUtil = $fCnt > 0 ? round(($monthlyFleetAgg[$m]['uti_sum'] / $fCnt) * 100, 1) : 0;
                                $fDt   = round($monthlyFleetAgg[$m]['sbwc'] + $monthlyFleetAgg[$m]['unpaid'], 1);
                            ?>
                                <td class="py-2.5 px-2 text-right tabular-nums matrix-foot-cell"
                                    data-well="<?= $fWell ?>"
                                    data-rev="<?= number_format($fRev, 0, ',', '.') ?>"
                                    data-ops="<?= number_format($fOps, 0, ',', '.') ?>"
                                    data-util="<?= number_format($fUtil, 1, ',', '.') ?>%"
                                    data-dt="<?= number_format($fDt, 1, ',', '.') ?>">
                                    <?= $fWell ?>
                                </td>
                            <?php endfor; ?>
                            <td class="py-2.5 px-3 text-right font-black bg-slate-200 dark:bg-slate-700 tabular-nums matrix-grand-cell"
                                data-well="<?= $grandWellJob ?>"
                                data-rev="<?= number_format($grandRevActual / 1000000, 1, ',', '.') ?> Jt"
                                data-ops="<?= number_format($grandOps, 1, ',', '.') ?>"
                                data-util="<?= number_format($avgUtilization, 1, ',', '.') ?>%"
                                data-dt="<?= number_format($grandDt, 1, ',', '.') ?>">
                                <?= $grandWellJob ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 3: GRAFIK ANALISIS TAHUNAN (5 INTERACTIVE CHARTS)                    -->
    <!-- ═══════════════════════════════════════════════════════════════════════ -->
    <div id="rekapTab_charts" class="hidden space-y-5">

        <!-- CHART 1 (FULL WIDTH): Tren Kinerja Bulanan Armada (Januari – Desember) -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
            <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-chart-line text-sm"></i>
                    </span>
                    <div>
                        <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900 dark:text-white">
                            1. TREN KINERJA BULANAN ARMADA (JANUARI &ndash; DESEMBER <?= $tahun ?>)
                        </h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            Kombinasi Realisasi Revenue Bulanan (Juta Rp) dan Penyelesaian Sumur (Well Job) seluruh armada per bulan
                        </p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-num font-bold border border-blue-200 dark:border-blue-800">
                    Total <?= $tahun ?>: Rp <?= number_format($grandRevActual, 0, ',', '.') ?>
                </span>
            </div>
            <div class="p-4 sm:p-5">
                <div class="h-80 w-full">
                    <canvas id="chartMonthlyTrend"></canvas>
                </div>
            </div>
        </div>

        <!-- GRID 2 KOLOM: Well Job per Rig & Revenue per Rig -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- CHART 2: Total Well Job per Rig -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
                <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-oil-well text-sky-500"></i>
                        <h5 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white">
                            2. TOTAL WELL JOB (SUMUR) PER RIG &mdash; <?= $tahun ?>
                        </h5>
                    </div>
                    <span class="text-xs font-num font-bold text-sky-600 dark:text-sky-400">Total: <?= $grandWellJob ?> Sumur</span>
                </div>
                <div class="p-4">
                    <div class="h-72 w-full">
                        <canvas id="chartAnnualWell"></canvas>
                    </div>
                </div>
            </div>

            <!-- CHART 3: Revenue Actual vs Target per Rig -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
                <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-sack-dollar text-emerald-500"></i>
                        <h5 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white">
                            3. REALISASI VS TARGET REVENUE PER RIG (JUTA RP)
                        </h5>
                    </div>
                    <span class="text-xs font-num font-bold text-emerald-600 dark:text-emerald-400">Capaian: <?= $grandRevPct ?>%</span>
                </div>
                <div class="p-4">
                    <div class="h-72 w-full">
                        <canvas id="chartAnnualRevenue"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRID 2 KOLOM: Jam Produktif vs Downtime & RAU % per Rig -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- CHART 4: Jam Produktif (OPS + MIRU) vs Downtime -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
                <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-rose-500"></i>
                        <h5 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white">
                            4. JAM PRODUKTIF (OPS &amp; MIRU) VS DOWNTIME PER RIG
                        </h5>
                    </div>
                    <span class="text-xs font-num text-slate-500">Satuan: Jam</span>
                </div>
                <div class="p-4">
                    <div class="h-72 w-full">
                        <canvas id="chartAnnualOpsDt"></canvas>
                    </div>
                </div>
            </div>

            <!-- CHART 5: Rata-Rata RAU % per Rig -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
                <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-gauge-high text-blue-500"></i>
                        <h5 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white">
                            5. RATA-RATA RAU (RELIABILITY, AVAILABILITY, UTILIZATION)
                        </h5>
                    </div>
                    <span class="text-xs font-num text-blue-600 dark:text-blue-400 font-bold">Avg Rel: <?= number_format($avgReliability, 1) ?>%</span>
                </div>
                <div class="p-4">
                    <div class="h-72 w-full">
                        <canvas id="chartAnnualUtil"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function navigateTahun() {
        const tahun = document.getElementById('selectTahun').value;
        window.location.href = `<?= base_url('rekap-tahunan') ?>/${tahun}`;
    }

    /* ─── Switch View Mode: Card Grid vs Modern Table ─── */
    function setAnnualViewMode(mode) {
        const cardContainer  = document.getElementById('containerAnnualCards');
        const tableContainer = document.getElementById('containerAnnualTable');
        const btnCard        = document.getElementById('btnViewCard');
        const btnTable       = document.getElementById('btnViewTable');

        if (mode === 'table') {
            if (cardContainer)  cardContainer.classList.add('hidden');
            if (tableContainer) tableContainer.classList.remove('hidden');

            if (btnTable) {
                btnTable.className = 'px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 bg-white dark:bg-slate-900 shadow-xs text-blue-600 dark:text-blue-400';
            }
            if (btnCard) {
                btnCard.className = 'px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white';
            }
            localStorage.setItem('simor_annual_view_mode', 'table');
        } else {
            if (cardContainer)  cardContainer.classList.remove('hidden');
            if (tableContainer) tableContainer.classList.add('hidden');

            if (btnCard) {
                btnCard.className = 'px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 bg-white dark:bg-slate-900 shadow-xs text-blue-600 dark:text-blue-400';
            }
            if (btnTable) {
                btnTable.className = 'px-3 py-1.5 text-xs font-bold rounded-lg transition flex items-center gap-1.5 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white';
            }
            localStorage.setItem('simor_annual_view_mode', 'card');
        }
    }

    /* ─── Live Filter & Search ─── */
    function filterAnnualRigRows() {
        const q = (document.getElementById('searchAnnualRigInput')?.value || '').toLowerCase().trim();
        const utilFilter = document.getElementById('filterUtilLevel')?.value || 'all';

        // Filter cards and table rows simultaneously
        document.querySelectorAll('.annual-rig-item').forEach(el => {
            const hay = (el.getAttribute('data-rig') || '').toLowerCase();
            const utilCat = el.getAttribute('data-util') || '';
            const matchText = !q || hay.includes(q);
            const matchUtil = (utilFilter === 'all') || (utilCat === utilFilter);
            el.style.display = (matchText && matchUtil) ? '' : 'none';
        });
    }

    /* ─── Switch Tabs: 1. Ringkasan Rig | 2. Matriks | 3. Grafik ─── */
    let rekapChartsInited = false;

    function switchRekapTab(tabKey) {
        ['table', 'matrix', 'charts'].forEach(k => {
            const panel = document.getElementById('rekapTab_' + k);
            const btn   = document.getElementById('rekapTabBtn_' + k);
            if (panel) panel.classList.toggle('hidden', k !== tabKey);
            if (btn) {
                if (k === tabKey) {
                    btn.className = 'rekap-tab-pill px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 border border-blue-200 dark:border-blue-800 transition';
                } else {
                    btn.className = 'rekap-tab-pill px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition';
                }
            }
        });

        if (tabKey === 'charts' && !rekapChartsInited) {
            initAnnualCharts();
            rekapChartsInited = true;
        }
    }

    /* ─── Change Metric on Matrix Tab ─── */
    function changeMatrixMetric(metric) {
        const titles = {
            well: 'MATRIKS JUMLAH WELL JOB (SUMUR) BULANAN — TAHUN <?= $tahun ?>',
            rev:  'MATRIKS REALISASI REVENUE BULANAN (DALAM JUTA RP) — TAHUN <?= $tahun ?>',
            ops:  'MATRIKS JAM OPERASI (OPS) BULANAN — TAHUN <?= $tahun ?>',
            util: 'MATRIKS RATA-RATA UTILIZATION (%) BULANAN — TAHUN <?= $tahun ?>',
            dt:   'MATRIKS TOTAL DOWNTIME / NPT (JAM) BULANAN — TAHUN <?= $tahun ?>'
        };
        const banner = document.getElementById('matrixTitleBanner');
        if (banner && titles[metric]) banner.textContent = titles[metric];

        document.querySelectorAll('.matrix-cell').forEach(td => {
            td.textContent = td.getAttribute('data-' + metric) || '0';
        });
        document.querySelectorAll('.matrix-total-cell').forEach(td => {
            td.textContent = td.getAttribute('data-' + metric) || '0';
        });
        document.querySelectorAll('.matrix-foot-cell').forEach(td => {
            td.textContent = td.getAttribute('data-' + metric) || '0';
        });
        document.querySelectorAll('.matrix-grand-cell').forEach(td => {
            td.textContent = td.getAttribute('data-' + metric) || '0';
        });
    }

    <?php
    $rLabels    = [];
    $rWell      = [];
    $rRevActual = [];
    $rRevTarget = [];
    $rOps       = [];
    $rMiru      = [];
    $rDt        = [];
    $rRel       = [];
    $rAva       = [];
    $rUtil      = [];

    foreach ($tableRows as $row) {
        $rLabels[]    = $row['r']['kode'];
        $rWell[]      = (int)$row['sumWellJob'];
        $rRevActual[] = round($row['sumRevActual'] / 1000000, 2);
        $rRevTarget[] = round($row['sumRevTarget'] / 1000000, 2);
        $rOps[]       = round($row['sumOps'], 1);
        $rMiru[]      = round($row['sumMiru'], 1);
        $rDt[]        = round($row['sumDt'], 1);
        $rRel[]       = round($row['avgRel'], 1);
        $rAva[]       = round($row['avgAva'], 1);
        $rUtil[]      = round($row['avgUtil'], 1);
    }

    $mLabels = array_values($bulanShort);
    $mRevArr = [];
    $mWellArr = [];
    for ($m = 1; $m <= 12; $m++) {
        $mRevArr[]  = round($monthlyFleetAgg[$m]['rev_actual'] / 1000000, 2);
        $mWellArr[] = (int)$monthlyFleetAgg[$m]['well'];
    }
    ?>

    const annualLabels    = <?= json_encode($rLabels) ?>;
    const annualWell      = <?= json_encode($rWell) ?>;
    const annualRevActual = <?= json_encode($rRevActual) ?>;
    const annualRevTarget = <?= json_encode($rRevTarget) ?>;
    const annualOps       = <?= json_encode($rOps) ?>;
    const annualMiru      = <?= json_encode($rMiru) ?>;
    const annualDt        = <?= json_encode($rDt) ?>;
    const annualRel       = <?= json_encode($rRel) ?>;
    const annualAva       = <?= json_encode($rAva) ?>;
    const annualUtil      = <?= json_encode($rUtil) ?>;

    const monthLabels     = <?= json_encode($mLabels) ?>;
    const monthRevData    = <?= json_encode($mRevArr) ?>;
    const monthWellData   = <?= json_encode($mWellArr) ?>;

    function initAnnualCharts() {
        const isDark = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(15, 23, 42, 0.06)';
        const tickColor = isDark ? '#cbd5e1' : '#475569';
        const CH_GRID  = { color: gridColor };
        const CH_TICKS = { color: tickColor, font: { size: 11, family: "'JetBrains Mono', monospace", weight: '600' } };
        const CH_LEGEND = { labels: { color: tickColor, font: { size: 11, weight: 'bold' } } };

        // 1. Monthly Fleet Trend Chart (Combo Bar + Line)
        const ctxTrend = document.getElementById('chartMonthlyTrend');
        if (ctxTrend) {
            new Chart(ctxTrend, {
                type: 'bar',
                data: {
                    labels: monthLabels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Revenue Aktual Bulanan (Juta Rp)',
                            data: monthRevData,
                            backgroundColor: 'rgba(37, 99, 235, 0.85)',
                            borderColor: '#2563eb',
                            borderWidth: 1,
                            borderRadius: 6,
                            yAxisID: 'y'
                        },
                        {
                            type: 'line',
                            label: 'Total Well Job Bulanan (Sumur)',
                            data: monthWellData,
                            borderColor: '#0284c7',
                            backgroundColor: '#0284c7',
                            borderWidth: 3,
                            pointRadius: 4,
                            tension: 0.3,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: CH_LEGEND },
                    scales: {
                        x: { grid: { display: false }, ticks: CH_TICKS },
                        y: {
                            type: 'linear',
                            position: 'left',
                            beginAtZero: true,
                            grid: CH_GRID,
                            ticks: { ...CH_TICKS, callback: v => 'Rp ' + v.toLocaleString('id-ID') + ' Jt' }
                        },
                        y1: {
                            type: 'linear',
                            position: 'right',
                            beginAtZero: true,
                            grid: { drawOnChartArea: false },
                            ticks: { ...CH_TICKS, callback: v => v + ' Sumur' }
                        }
                    }
                }
            });
        }

        // 2. Chart Well Job per Rig
        const ctxWell = document.getElementById('chartAnnualWell');
        if (ctxWell) {
            new Chart(ctxWell, {
                type: 'bar',
                data: {
                    labels: annualLabels,
                    datasets: [{
                        label: 'Total Well Job (Sumur)',
                        data: annualWell,
                        backgroundColor: '#0284c7',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: CH_TICKS },
                        y: { beginAtZero: true, grid: CH_GRID, ticks: { ...CH_TICKS, precision: 0 } }
                    }
                }
            });
        }

        // 3. Chart Revenue Actual vs Target
        const ctxRev = document.getElementById('chartAnnualRevenue');
        if (ctxRev) {
            new Chart(ctxRev, {
                type: 'bar',
                data: {
                    labels: annualLabels,
                    datasets: [
                        {
                            label: 'Target Kontrak (Juta Rp)',
                            data: annualRevTarget,
                            backgroundColor: isDark ? 'rgba(148, 163, 184, 0.35)' : 'rgba(100, 116, 139, 0.25)',
                            borderRadius: 4
                        },
                        {
                            label: 'Realisasi Actual (Juta Rp)',
                            data: annualRevActual,
                            backgroundColor: '#10b981',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: CH_LEGEND,
                        tooltip: { callbacks: { label: c => ' ' + c.dataset.label + ': Rp ' + Number(c.raw).toLocaleString('id-ID') + ' Juta' } }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: CH_TICKS },
                        y: { beginAtZero: true, grid: CH_GRID, ticks: { ...CH_TICKS, callback: v => 'Rp ' + v + ' Jt' } }
                    }
                }
            });
        }

        // 4. Chart Jam OPS + MIRU vs Downtime
        const ctxOps = document.getElementById('chartAnnualOpsDt');
        if (ctxOps) {
            new Chart(ctxOps, {
                type: 'bar',
                data: {
                    labels: annualLabels,
                    datasets: [
                        { label: 'Jam OPS', data: annualOps, backgroundColor: '#0284c7', borderRadius: 4 },
                        { label: 'Jam MIRU', data: annualMiru, backgroundColor: '#38bdf8', borderRadius: 4 },
                        { label: 'Downtime (SBWC+Unpaid)', data: annualDt, backgroundColor: '#f43f5e', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: CH_LEGEND },
                    scales: {
                        x: { grid: { display: false }, ticks: CH_TICKS },
                        y: { beginAtZero: true, grid: CH_GRID, ticks: { ...CH_TICKS, callback: v => v + 'j' } }
                    }
                }
            });
        }

        // 5. Chart RAU % per Rig
        const ctxUtil = document.getElementById('chartAnnualUtil');
        if (ctxUtil) {
            new Chart(ctxUtil, {
                type: 'bar',
                data: {
                    labels: annualLabels,
                    datasets: [
                        { label: 'Reliability (%)', data: annualRel, backgroundColor: '#10b981', borderRadius: 3 },
                        { label: 'Availability (%)', data: annualAva, backgroundColor: '#0ea5e9', borderRadius: 3 },
                        { label: 'Utilization (%)', data: annualUtil, backgroundColor: '#6366f1', borderRadius: 3 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: CH_LEGEND,
                        tooltip: { callbacks: { label: c => ' ' + c.dataset.label + ': ' + c.raw + '%' } }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: CH_TICKS },
                        y: { beginAtZero: true, max: 100, grid: CH_GRID, ticks: { ...CH_TICKS, callback: v => v + '%' } }
                    }
                }
            });
        }
    }

    // Restore saved view mode preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('simor_annual_view_mode') || 'card';
        setAnnualViewMode(savedView);
    });
</script>
<?= $this->endSection() ?>
