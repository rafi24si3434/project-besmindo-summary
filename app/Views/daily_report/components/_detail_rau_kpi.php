<?php
/**
 * View Component: _detail_rau_kpi.php
 * SIMOR BMS - 3 Pilar RAU, Schedule Maintenance & Efisiensi Waktu
 */

// Aturan warna ketat: HANYA HIJAU jika >= Target, MERAH jika < Target
$relPass = ($reliability >= 99.0);
$avlPass = ($availability >= 98.0);
$utlPass = ($utilization >= 90.0);
$rauPass = ($rauIndex >= 90.0);

$relColor = $relPass ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
$avlColor = $avlPass ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
$utlColor = $utlPass ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
$rauColor = $rauPass ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';

$relBorder = $relPass ? 'border-emerald-500/30' : 'border-rose-500/30';
$avlBorder = $avlPass ? 'border-emerald-500/30' : 'border-rose-500/30';
$utlBorder = $utlPass ? 'border-emerald-500/30' : 'border-rose-500/30';
?>

<div class="space-y-3.5">
    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-2">
            <i class="fa-solid fa-gauge-high text-indigo-500"></i>
            <span>1. Kinerja RAU (3 Pilar) & Efisiensi Waktu Operasi</span>
        </h2>
        <span class="text-xs text-slate-400 font-medium">Berdasarkan data operasional sumur terpilih</span>
    </div>

    <!-- ═══ BARIS ATAS: 3 PILAR RAU + SCHEDULE MTC + INDEKS OPERASI ══════ -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <!-- 1. Reliability -->
        <div class="dr-surface-card p-4 rounded-2xl border <?= $relBorder ?> shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Reliability</span>
                <span class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-shield-halved"></i>
                </span>
            </div>
            <div class="my-2">
                <div class="text-2xl sm:text-3xl font-black tabular-nums <?= $relColor ?>">
                    <?= number_format($reliability, 2) ?>%
                </div>
            </div>
            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-[10.5px]">
                <span class="text-slate-400">Target ≥ 99.0%</span>
                <span class="font-bold <?= $relColor ?>"><?= $relPass ? '✓ Memenuhi' : '✗ Di Bawah Target' ?></span>
            </div>
        </div>

        <!-- 2. Availability -->
        <div class="dr-surface-card p-4 rounded-2xl border <?= $avlBorder ?> shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Availability</span>
                <span class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>
            </div>
            <div class="my-2">
                <div class="text-2xl sm:text-3xl font-black tabular-nums <?= $avlColor ?>">
                    <?= number_format($availability, 2) ?>%
                </div>
            </div>
            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-[10.5px]">
                <span class="text-slate-400">Target ≥ 98.0%</span>
                <span class="font-bold <?= $avlColor ?>"><?= $avlPass ? '✓ Memenuhi' : '✗ Di Bawah Target' ?></span>
            </div>
        </div>

        <!-- 3. Utilization -->
        <div class="dr-surface-card p-4 rounded-2xl border <?= $utlBorder ?> shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Utilization</span>
                <span class="w-6 h-6 rounded-lg bg-indigo-500/10 text-indigo-500 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-chart-pie"></i>
                </span>
            </div>
            <div class="my-2">
                <div class="text-2xl sm:text-3xl font-black tabular-nums <?= $utlColor ?>">
                    <?= number_format($utilization, 2) ?>%
                </div>
            </div>
            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-[10.5px]">
                <span class="text-slate-400">Target ≥ 90.0%</span>
                <span class="font-bold <?= $utlColor ?>"><?= $utlPass ? '✓ Memenuhi' : '✗ Di Bawah Target' ?></span>
            </div>
        </div>

        <!-- 4. Schedule MTC -->
        <div class="dr-surface-card p-4 rounded-2xl border border-purple-500/30 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Schedule MTC</span>
                <span class="w-6 h-6 rounded-lg bg-purple-500/10 text-purple-500 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </span>
            </div>
            <div class="my-2">
                <div class="text-2xl sm:text-3xl font-black tabular-nums text-purple-600 dark:text-purple-400">
                    <?= number_format($scheduleMtc, 1) ?><span class="text-base font-normal text-slate-400 ml-1">j</span>
                </div>
            </div>
            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 text-[10.5px] text-slate-400">
                <span>Perawatan Terjadwal</span>
            </div>
        </div>

        <!-- 5. Indeks Operasi RAU (OPS+MIRU / Total) -->
        <div class="dr-surface-card p-4 rounded-2xl border border-indigo-500/30 shadow-sm flex flex-col justify-between col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-500 dark:text-indigo-400">Indeks Operasi</span>
                <span class="w-6 h-6 rounded-lg bg-indigo-500/10 text-indigo-500 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-gears"></i>
                </span>
            </div>
            <div class="my-2">
                <div class="text-2xl sm:text-3xl font-black tabular-nums <?= $rauColor ?>">
                    <?= number_format($rauIndex, 1) ?>%
                </div>
            </div>
            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-[10.5px]">
                <span class="text-slate-400">Target ≥ 90%</span>
                <span class="font-bold <?= $rauColor ?>"><?= $rauPass ? '✓' : '✗' ?></span>
            </div>
        </div>
    </div>

    <!-- ═══ BARIS BAWAH: 4 MINI-STAT EFISIENSI WAKTU ═════════════════════ -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <!-- 1. Total Jam Tercatat -->
        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 block truncate">Total Jam Tercatat</span>
                <div class="text-base sm:text-lg font-extrabold tabular-nums text-slate-900 dark:text-white">
                    <?= number_format($totalJam, 2) ?> <span class="text-xs font-normal text-slate-400">Jam</span>
                </div>
            </div>
        </div>

        <!-- 2. Cycle Time -->
        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-blue-500/15 text-blue-600 dark:text-blue-400 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-arrows-spin"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 block truncate">Cycle Time Sumur</span>
                <div class="text-base sm:text-lg font-extrabold tabular-nums text-slate-900 dark:text-white">
                    <?= number_format($cycleTime, 1) ?> <span class="text-xs font-normal text-slate-400">Jam</span>
                </div>
            </div>
        </div>

        <!-- 3. Jam Moving / MIRU -->
        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-sky-500/15 text-sky-600 dark:text-sky-400 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-truck-moving"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 block truncate">Moving &amp; MIRU</span>
                <div class="text-base sm:text-lg font-extrabold tabular-nums text-slate-900 dark:text-white">
                    <?= number_format($avgMiru, 2) ?> <span class="text-xs font-normal text-slate-400">Jam</span>
                </div>
            </div>
        </div>

        <!-- 4. Jam Operasi Riil (OPS) -->
        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fa-solid fa-gears"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 block truncate">Jam Operasi (OPS)</span>
                <div class="text-base sm:text-lg font-extrabold tabular-nums text-slate-900 dark:text-white">
                    <?= number_format($opsJam, 2) ?> <span class="text-xs font-normal text-slate-400">Jam</span>
                </div>
            </div>
        </div>
    </div>
</div>
