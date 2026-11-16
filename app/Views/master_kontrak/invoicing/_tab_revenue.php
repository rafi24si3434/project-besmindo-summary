<!-- ─── TAB 3: SUMMARY REVENUE BULANAN (PECAHAN PERIODE 1 S/D 6) ─── -->
<div class="space-y-6">
    <!-- Header Summary Card & Filter -->
    <div class="mk-card p-4 sm:p-5 rounded-2xl border border-slate-700/80 bg-slate-900/90 shadow-lg flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-[10px] font-mono uppercase tracking-wider text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 rounded">
                    ESTIMASI PENERIMAAN BULANAN
                </span>
                <span class="text-xs text-slate-400">Periode: <?= $bulan ?? 9 ?> / <?= $tahun ?? 2026 ?></span>
            </div>
            <h3 class="text-xl sm:text-2xl font-black text-white font-mono tracking-tight mt-1 tabular-nums">
                Total Est. Invoice: <span class="text-emerald-400">Rp <?= number_format($revenueGrandTotal, 0, ',', '.') ?></span>
            </h3>
            <p class="text-xs text-slate-400 mt-0.5">
                Akumulasi seluruh pecahan termin kerja operasi armada rig BMS dalam bulan berjalan
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="openModalTambahRevenue()"
                class="h-10 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-xs flex items-center gap-2 shadow-md transition cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Input Pecahan Periode</span>
            </button>
        </div>
    </div>

    <!-- Tabel Rincian Revenue per Pecahan Periode 1 s/d 6 -->
    <div class="mk-card rounded-2xl border border-slate-700/80 bg-slate-900/90 shadow-lg overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs font-mono border-collapse">
                <thead>
                    <tr class="bg-slate-950 text-slate-300 uppercase text-[10px] font-extrabold tracking-wider border-b border-slate-800">
                        <th class="py-3 px-3 text-center border-r border-slate-800">NO</th>
                        <th class="py-3 px-3 border-r border-slate-800">RIG</th>
                        <th class="py-3 px-3 border-r border-slate-800">NOMOR KONTRAK</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">PERIOD 1 (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">PERIOD 2 (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">PERIOD 3 (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">PERIOD 4 (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">PERIOD 5 (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">PERIOD 6 (RP)</th>
                        <th class="py-3 px-3 text-right text-emerald-400 font-black">TOTAL EST. INVOICE (RP)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-200">
                    <?php if (empty($revenueList)): ?>
                    <tr>
                        <td colspan="10" class="py-8 text-center text-slate-500 font-sans">
                            Belum ada catatan estimasi revenue pada bulan ini.
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($revenueList as $rv): ?>
                    <tr class="hover:bg-slate-800/60 transition">
                        <td class="py-2.5 px-3 text-center text-slate-500 border-r border-slate-800"><?= $no++ ?></td>
                        <td class="py-2.5 px-3 font-bold text-white border-r border-slate-800 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-blue-500/10 text-blue-400 border border-blue-500/30">
                                <?= esc($rv['rig_kode']) ?>
                            </span>
                        </td>
                        <td class="py-2.5 px-3 font-semibold text-slate-300 border-r border-slate-800 whitespace-nowrap">
                            <?= esc($rv['nomor_kontrak']) ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums border-r border-slate-800">
                            <?php if (!empty($rv['period_1_range'])): ?>
                                <span class="block text-[9.5px] text-slate-500"><?= esc($rv['period_1_range']) ?></span>
                            <?php endif; ?>
                            <span><?= number_format((float)$rv['period_1_amount'], 0, ',', '.') ?></span>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums border-r border-slate-800">
                            <?php if (!empty($rv['period_2_range'])): ?>
                                <span class="block text-[9.5px] text-slate-500"><?= esc($rv['period_2_range']) ?></span>
                            <?php endif; ?>
                            <span><?= number_format((float)$rv['period_2_amount'], 0, ',', '.') ?></span>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums border-r border-slate-800">
                            <?php if (!empty($rv['period_3_range'])): ?>
                                <span class="block text-[9.5px] text-slate-500"><?= esc($rv['period_3_range']) ?></span>
                            <?php endif; ?>
                            <span><?= number_format((float)$rv['period_3_amount'], 0, ',', '.') ?></span>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums border-r border-slate-800">
                            <?php if (!empty($rv['period_4_range'])): ?>
                                <span class="block text-[9.5px] text-slate-500"><?= esc($rv['period_4_range']) ?></span>
                            <?php endif; ?>
                            <span><?= number_format((float)$rv['period_4_amount'], 0, ',', '.') ?></span>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums border-r border-slate-800">
                            <?php if (!empty($rv['period_5_range'])): ?>
                                <span class="block text-[9.5px] text-slate-500"><?= esc($rv['period_5_range']) ?></span>
                            <?php endif; ?>
                            <span><?= number_format((float)$rv['period_5_amount'], 0, ',', '.') ?></span>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums border-r border-slate-800">
                            <?php if (!empty($rv['period_6_range'])): ?>
                                <span class="block text-[9.5px] text-slate-500"><?= esc($rv['period_6_range']) ?></span>
                            <?php endif; ?>
                            <span><?= number_format((float)$rv['period_6_amount'], 0, ',', '.') ?></span>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums font-black text-emerald-400">
                            Rp <?= number_format((float)$rv['total_est_invoice'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-slate-950 font-extrabold text-white border-t border-slate-700">
                    <tr>
                        <td colspan="9" class="py-3 px-3 text-right uppercase tracking-wider text-slate-400">GRAND TOTAL BULANAN:</td>
                        <td class="py-3 px-3 text-right font-black text-emerald-400 text-sm tabular-nums whitespace-nowrap">
                            Rp <?= number_format($revenueGrandTotal, 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
