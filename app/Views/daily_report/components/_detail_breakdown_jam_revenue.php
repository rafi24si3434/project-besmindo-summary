<?php
/**
 * View Component: _detail_breakdown_jam_revenue.php
 * SIMOR BMS - Distribusi Porsi Jam Kerja & Rincian Revenue Komersial
 */

$pctFn = static fn($j) => $totalJam > 0 ? round(($j / $totalJam) * 100, 1) : 0.0;

$opsPct      = $pctFn($opsJam);
$miruPct     = $pctFn($miruJam);
$sbwc75Pct   = $pctFn($sbwc75Jam);
$sbwc65Pct   = $pctFn($sbwc65Jam);
$unpaidPct   = $pctFn($unpaidJam);
$shutdownPct = $pctFn($shutdownJam);
$yearlyJam   = (float)($yearlyJam ?? 0);
$yearlyPct   = $pctFn($yearlyJam);

// Aturan warna ketat: Hitam/Netral jika 0.00, Merah jika > 0.00 untuk Downtime & Unpaid
$sbwc75Color   = $sbwc75Jam > 0 ? 'text-rose-600 dark:text-rose-400 font-extrabold' : 'text-slate-700 dark:text-slate-300';
$sbwc65Color   = $sbwc65Jam > 0 ? 'text-rose-600 dark:text-rose-400 font-extrabold' : 'text-slate-700 dark:text-slate-300';
$unpaidColor   = $unpaidJam > 0 ? 'text-rose-600 dark:text-rose-400 font-extrabold' : 'text-slate-700 dark:text-slate-300';
$shutdownColor = $shutdownJam > 0 ? 'text-rose-600 dark:text-rose-400 font-extrabold' : 'text-slate-700 dark:text-slate-300';
$totalDtColor  = $totalDt > 0 ? 'text-rose-600 dark:text-rose-400 font-black' : 'text-slate-800 dark:text-slate-200';

$revPass = ($revPct >= 100.0);
$revColor = $revPass ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
$revBarColor = $revPass ? 'bg-emerald-500' : 'bg-rose-500';
?>

<div class="space-y-3.5">
    <!-- Header Section -->
    <div class="flex items-center justify-between">
        <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-2">
            <i class="fa-solid fa-sack-dollar text-emerald-500"></i>
            <span>2. Distribusi Porsi Jam Kerja &amp; Analisis Komersial (Revenue)</span>
        </h2>
        <span class="text-xs text-slate-400 font-medium">Tarif ODR Kontrak: <strong>Rp <?= number_format($odr, 0, ',', '.') ?></strong>/Hari</span>
    </div>

    <!-- Progress Bar Porsi Jam Kerja -->
    <div class="space-y-1.5">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400">
            <span>Visualisasi Distribusi Jam Operasional</span>
            <span class="font-mono text-[11px]"><?= number_format($totalJam, 2) ?> Jam Total</span>
        </div>
        <div class="w-full bg-slate-200 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden flex border border-slate-300 dark:border-slate-700">
            <div class="bg-sky-500 h-full transition-all" style="width: <?= $miruPct ?>%" title="MIRU: <?= number_format($miruJam, 2) ?>h (<?= $miruPct ?>%)"></div>
            <div class="bg-emerald-500 h-full transition-all" style="width: <?= $opsPct ?>%" title="OPS: <?= number_format($opsJam, 2) ?>h (<?= $opsPct ?>%)"></div>
            <div class="bg-amber-400 h-full transition-all" style="width: <?= $sbwc75Pct ?>%" title="SBWC 75%: <?= number_format($sbwc75Jam, 2) ?>h (<?= $sbwc75Pct ?>%)"></div>
            <div class="bg-orange-400 h-full transition-all" style="width: <?= $sbwc65Pct ?>%" title="SBWC 65%: <?= number_format($sbwc65Jam, 2) ?>h (<?= $sbwc65Pct ?>%)"></div>
            <div class="bg-rose-500 h-full transition-all" style="width: <?= $unpaidPct ?>%" title="UNPAID: <?= number_format($unpaidJam, 2) ?>h (<?= $unpaidPct ?>%)"></div>
            <div class="bg-purple-500 h-full transition-all" style="width: <?= $yearlyPct ?>%" title="YEARLY MTC: <?= number_format($yearlyJam, 2) ?>h (<?= $yearlyPct ?>%)"></div>
            <div class="bg-slate-500 h-full transition-all" style="width: <?= $shutdownPct ?>%" title="SHUTDOWN: <?= number_format($shutdownJam, 2) ?>h (<?= $shutdownPct ?>%)"></div>
        </div>
        <div class="flex flex-wrap items-center gap-3 text-[10.5px] text-slate-500 dark:text-slate-400 pt-0.5">
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-sky-500"></span>MIRU (<?= $miruPct ?>%)</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span>OPS (<?= $opsPct ?>%)</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-amber-400"></span>SBWC 75% (<?= $sbwc75Pct ?>%)</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-orange-400"></span>SBWC 65% (<?= $sbwc65Pct ?>%)</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-rose-500"></span>UNPAID (<?= $unpaidPct ?>%)</span>
            <?php if ($yearlyJam > 0): ?>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-purple-500"></span>YEARLY MTC (<?= $yearlyPct ?>%)</span>
            <?php endif; ?>
            <?php if ($shutdownJam > 0): ?>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-slate-500"></span>SHUTDOWN (<?= $shutdownPct ?>%)</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- ═══ GRID 2 KOLOM: BREAKDOWN JAM (KIRI) vs REVENUE & TARGET (KANAN) ═══ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

        <!-- KOLOM 1: DETAIL PORSI JAM (5 Kolom) -->
        <div class="lg:col-span-5 dr-surface-card p-4 sm:p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-200 dark:border-slate-800">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">Rincian Jam Kerja Sumur</span>
                <span class="text-xs font-mono text-slate-400">Jam &amp; Porsi (%)</span>
            </div>

            <div class="space-y-2.5 text-xs">
                <!-- OPS -->
                <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="font-bold text-slate-700 dark:text-slate-200">Operasi Riil (OPS)</span>
                    </div>
                    <div class="flex items-center gap-2 tabular-nums">
                        <span class="font-bold text-slate-900 dark:text-white"><?= number_format($opsJam, 2) ?>j</span>
                        <span class="text-[11px] font-mono text-emerald-600 dark:text-emerald-400 font-bold bg-emerald-500/10 px-1.5 py-0.5 rounded"><?= $opsPct ?>%</span>
                    </div>
                </div>

                <!-- MIRU -->
                <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                        <span class="font-bold text-slate-700 dark:text-slate-200">Moving &amp; MIRU</span>
                    </div>
                    <div class="flex items-center gap-2 tabular-nums">
                        <span class="font-bold text-slate-900 dark:text-white"><?= number_format($miruJam, 2) ?>j</span>
                        <span class="text-[11px] font-mono text-sky-600 dark:text-sky-400 font-bold bg-sky-500/10 px-1.5 py-0.5 rounded"><?= $miruPct ?>%</span>
                    </div>
                </div>

                <!-- SBWC 75% -->
                <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                        <span class="font-medium text-slate-600 dark:text-slate-300">SBWC 75% (Cuaca / Jalan)</span>
                    </div>
                    <div class="flex items-center gap-2 tabular-nums">
                        <span class="<?= $sbwc75Color ?>"><?= number_format($sbwc75Jam, 2) ?>j</span>
                        <span class="text-[11px] font-mono text-slate-400"><?= $sbwc75Pct ?>%</span>
                    </div>
                </div>

                <!-- SBWC 65% -->
                <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-400"></span>
                        <span class="font-medium text-slate-600 dark:text-slate-300">SBWC 65% (Pad/PHR/Lain)</span>
                    </div>
                    <div class="flex items-center gap-2 tabular-nums">
                        <span class="<?= $sbwc65Color ?>"><?= number_format($sbwc65Jam, 2) ?>j</span>
                        <span class="text-[11px] font-mono text-slate-400"><?= $sbwc65Pct ?>%</span>
                    </div>
                </div>

                <!-- UNPAID NPT -->
                <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        <span class="font-bold text-rose-600 dark:text-rose-400">UNPAID NPT (Rig/Tool)</span>
                    </div>
                    <div class="flex items-center gap-2 tabular-nums">
                        <span class="<?= $unpaidColor ?>"><?= number_format($unpaidJam, 2) ?>j</span>
                        <span class="text-[11px] font-mono text-rose-500 font-bold"><?= $unpaidPct ?>%</span>
                    </div>
                </div>

                <!-- YEARLY MTC (NON-BILLABLE) -->
                <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800/80 bg-purple-500/5 rounded px-1.5 -mx-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                        <span class="font-bold text-purple-600 dark:text-purple-400">Yearly MTC (Non-Billable)</span>
                    </div>
                    <div class="flex items-center gap-2 tabular-nums">
                        <span class="<?= $yearlyJam > 0 ? 'text-purple-600 dark:text-purple-400 font-extrabold' : 'text-slate-700 dark:text-slate-300' ?>"><?= number_format($yearlyJam, 2) ?>j</span>
                        <span class="text-[11px] font-mono text-purple-500 font-bold"><?= $yearlyPct ?>%</span>
                    </div>
                </div>

                <!-- SHUTDOWN -->
                <div class="flex items-center justify-between py-1.5 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>
                        <span class="font-medium text-slate-500 dark:text-slate-400">Shutdown / Standby</span>
                    </div>
                    <div class="flex items-center gap-2 tabular-nums">
                        <span class="<?= $shutdownColor ?>"><?= number_format($shutdownJam, 2) ?>j</span>
                        <span class="text-[11px] font-mono text-slate-400"><?= $shutdownPct ?>%</span>
                    </div>
                </div>

                <!-- Total DT Subtotal -->
                <div class="flex items-center justify-between pt-2 text-xs">
                    <span class="font-bold text-slate-500">Total Downtime (DT)</span>
                    <span class="tabular-nums font-bold <?= $totalDtColor ?>"><?= number_format($totalDt, 2) ?> Jam</span>
                </div>
            </div>
        </div>

        <!-- KOLOM 2: REVENUE KOMERSIAL vs TARGET INCENTIVE (7 Kolom) -->
        <div class="lg:col-span-7 space-y-3">
            <!-- Tabel Tarif & Revenue per Kategori -->
            <div class="dr-surface-card rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/90 text-slate-500 dark:text-slate-400">
                            <th class="py-2.5 px-4 font-bold uppercase tracking-wider text-[10.5px]">Kategori Pekerjaan</th>
                            <th class="py-2.5 px-3 font-bold uppercase tracking-wider text-[10.5px] text-right">Jam</th>
                            <th class="py-2.5 px-3 font-bold uppercase tracking-wider text-[10.5px] text-right">Tarif/Jam</th>
                            <th class="py-2.5 px-4 font-bold uppercase tracking-wider text-[10.5px] text-right">Subtotal Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60 tabular-nums">
                        <!-- OPS -->
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                            <td class="py-2 px-4 font-bold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Operasi Riil (OPS 100%)</span>
                            </td>
                            <td class="py-2 px-3 text-right text-slate-600 dark:text-slate-300"><?= number_format($opsJam, 2) ?>j</td>
                            <td class="py-2 px-3 text-right text-slate-500 dark:text-slate-400">Rp <?= number_format($rateOps, 0, ',', '.') ?></td>
                            <td class="py-2 px-4 text-right font-extrabold text-slate-900 dark:text-white">Rp <?= number_format($revOps, 0, ',', '.') ?></td>
                        </tr>
                        <!-- MIRU -->
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                            <td class="py-2 px-4 font-bold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                <span>Moving &amp; MIRU (75%)</span>
                            </td>
                            <td class="py-2 px-3 text-right text-slate-600 dark:text-slate-300"><?= number_format($miruJam, 2) ?>j</td>
                            <td class="py-2 px-3 text-right text-slate-500 dark:text-slate-400">Rp <?= number_format($rateMiru, 0, ',', '.') ?></td>
                            <td class="py-2 px-4 text-right font-extrabold text-slate-900 dark:text-white">Rp <?= number_format($revMiru, 0, ',', '.') ?></td>
                        </tr>
                        <!-- SBWC 75% -->
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                            <td class="py-2 px-4 text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                <span>SBWC 75% (Cuaca / Jalan)</span>
                            </td>
                            <td class="py-2 px-3 text-right <?= $sbwc75Color ?>"><?= number_format($sbwc75Jam, 2) ?>j</td>
                            <td class="py-2 px-3 text-right text-slate-500 dark:text-slate-400">Rp <?= number_format($rateSbwc75, 0, ',', '.') ?></td>
                            <td class="py-2 px-4 text-right font-bold text-slate-800 dark:text-slate-200">Rp <?= number_format($revSbwc75, 0, ',', '.') ?></td>
                        </tr>
                        <!-- SBWC 65% -->
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                            <td class="py-2 px-4 text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-orange-400"></span>
                                <span>SBWC 65% (Pad/PHR/Lain)</span>
                            </td>
                            <td class="py-2 px-3 text-right <?= $sbwc65Color ?>"><?= number_format($sbwc65Jam, 2) ?>j</td>
                            <td class="py-2 px-3 text-right text-slate-500 dark:text-slate-400">Rp <?= number_format($rateSbwc65, 0, ',', '.') ?></td>
                            <td class="py-2 px-4 text-right font-bold text-slate-800 dark:text-slate-200">Rp <?= number_format($revSbwc65, 0, ',', '.') ?></td>
                        </tr>
                        <!-- UNPAID NPT (Rp 0) -->
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                            <td class="py-2 px-4 font-bold text-rose-600 dark:text-rose-400 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                <span>UNPAID NPT (Rig/Tool)</span>
                            </td>
                            <td class="py-2 px-3 text-right <?= $unpaidColor ?>"><?= number_format($unpaidJam, 2) ?>j</td>
                            <td class="py-2 px-3 text-right text-slate-400 font-mono">Rp 0</td>
                            <td class="py-2 px-4 text-right font-bold text-slate-400 font-mono">Rp 0</td>
                        </tr>
                        <!-- SHUTDOWN (Rp 0) -->
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30">
                            <td class="py-2 px-4 text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                                <span>SHUTDOWN Standby</span>
                            </td>
                            <td class="py-2 px-3 text-right <?= $shutdownColor ?>"><?= number_format($shutdownJam, 2) ?>j</td>
                            <td class="py-2 px-3 text-right text-slate-400 font-mono">Rp 0</td>
                            <td class="py-2 px-4 text-right font-bold text-slate-400 font-mono">Rp 0</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Card Perbandingan Actual vs Target Incentive -->
            <div class="dr-surface-card p-4 sm:p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-3.5 bg-gradient-to-br from-white via-slate-50 to-slate-100/60 dark:from-slate-900 dark:via-slate-900/90 dark:to-slate-950">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total Revenue Aktual</span>
                        <div class="text-2xl sm:text-3xl font-black tabular-nums text-slate-900 dark:text-white">
                            Rp <?= number_format($revActual, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="sm:text-right">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">
                            Target Incentive (<?= $targetRatioPct ?>%)
                        </span>
                        <div class="text-lg sm:text-xl font-extrabold tabular-nums text-slate-600 dark:text-slate-300">
                            Rp <?= number_format($revTarget, 0, ',', '.') ?>
                        </div>
                    </div>
                </div>

                <!-- Progress Bar Pencapaian -->
                <div class="space-y-1.5 pt-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-500">Pencapaian Target Komersial:</span>
                        <span class="text-base font-black tabular-nums <?= $revColor ?>"><?= number_format($revPct, 1) ?>%</span>
                    </div>
                    <div class="w-full bg-slate-200 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden">
                        <div class="<?= $revBarColor ?> h-full rounded-full transition-all duration-700" style="width: <?= min(100, $revPct) ?>%"></div>
                    </div>
                </div>

                <!-- Status Banner -->
                <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between text-xs font-bold">
                    <span class="text-slate-500">Status Incentive:</span>
                    <?php if ($revPass): ?>
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-check text-xs"></i>
                            <span>TARGET INCENTIVE TERCAPAI</span>
                        </span>
                    <?php else: ?>
                        <span class="px-2.5 py-1 rounded-lg bg-rose-500/15 text-rose-600 dark:text-rose-400 border border-rose-500/30 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            <span>DI BAWAH TARGET INCENTIVE</span>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
