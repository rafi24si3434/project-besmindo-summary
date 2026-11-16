<!-- ─── TAB 1: CONTRACT VALUE STATUS & ESTIMASI HABIS BUDGET ─── -->
<div class="space-y-6">
    <!-- Executive KPI Banner: Pagu, Tertagih, Terbayar, Outstanding, Sisa Pagu -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
        <!-- Pagu Kontrak -->
        <div class="mk-card p-4 rounded-xl border border-slate-700/80 bg-slate-900/90 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-slate-400 font-bold">TOTAL PAGU KONTRAK</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-white font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_contract_value'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 mt-0.5 truncate">Total seluruh kontrak aktif &amp; transisi</p>
            </div>
        </div>

        <!-- Total Invoice Value -->
        <div class="mk-card p-4 rounded-xl border border-sky-500/30 bg-sky-950/20 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-sky-400 font-bold">TOTAL INVOICE VALUE</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-sky-300 font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_invoice_value'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 mt-0.5 truncate">Akumulasi tagihan terbit</p>
            </div>
        </div>

        <!-- Total Terbayar -->
        <div class="mk-card p-4 rounded-xl border border-emerald-500/30 bg-emerald-950/20 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-emerald-400 font-bold">INVOICE PAYMENT (DIBAYAR)</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-emerald-400 font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_invoice_paid'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 mt-0.5 truncate">Kas masuk resmi PHR</p>
            </div>
        </div>

        <!-- Outstanding -->
        <div class="mk-card p-4 rounded-xl border border-amber-500/30 bg-amber-950/20 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-amber-400 font-bold">OUTSTANDING INVOICE</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-amber-400 font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_outstanding'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 mt-0.5 truncate">Tagihan dalam proses pencairan</p>
            </div>
        </div>

        <!-- Sisa Pagu -->
        <div class="mk-card p-4 rounded-xl border border-purple-500/30 bg-purple-950/20 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-purple-400 font-bold">REMAINING CONTRACT VALUE</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-purple-300 font-mono tabular-nums">
                    Rp <?= number_format($executiveTotals['total_remaining'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 mt-0.5 truncate">Sisa budget tersedia</p>
            </div>
        </div>
    </div>

    <!-- Tabel Matriks Contract Value Status -->
    <div class="mk-card rounded-2xl border border-slate-700/80 bg-slate-900/90 shadow-lg overflow-hidden">
        <!-- Toolbar Tabel -->
        <div class="p-4 sm:p-5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-950/60">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-white uppercase tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice-dollar text-emerald-400"></i>
                    <span>Tabel Status Nilai Kontrak &amp; Estimasi Habis Budget (EOC)</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Monitoring pagu, realisasi invoice, outstanding, tarif ODR, dan proyeksi tanggal habis budget per rig
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?= base_url('master-kontrak/export-invoicing?bulan=' . ($bulan ?? 9) . '&tahun=' . ($tahun ?? 2026)) ?>"
                    class="h-10 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs flex items-center gap-2 shadow-md transition cursor-pointer" title="Download Excel Sesuai Format Baku Report Invoicing Period Sept 2026.xlsx">
                    <i class="fa-solid fa-file-excel"></i>
                    <span>Export Excel Invoicing</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs font-mono border-collapse">
                <thead>
                    <tr class="bg-slate-950 text-slate-300 uppercase text-[10px] font-extrabold tracking-wider border-b border-slate-800">
                        <th class="py-3 px-3 text-center border-r border-slate-800">NO</th>
                        <th class="py-3 px-3 border-r border-slate-800">RIG</th>
                        <th class="py-3 px-3 border-r border-slate-800">NOMOR KONTRAK</th>
                        <th class="py-3 px-3 text-center border-r border-slate-800">PERIODE KONTRAK</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800 text-purple-300">PAGU KONTRAK (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800 text-sky-300">INVOICE VALUE (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800 text-emerald-300">INVOICE PAYMENT (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800 text-amber-300">OUTSTANDING (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800 text-purple-300">SISA PAGU (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800 text-slate-300">ODR/HARI (RP)</th>
                        <th class="py-3 px-2 text-center border-r border-slate-800">SISA HARI</th>
                        <th class="py-3 px-2 text-center border-r border-slate-800">SISA BLN</th>
                        <th class="py-3 px-3 text-center border-r border-slate-800 text-amber-400">EST. HABIS BUDGET</th>
                        <th class="py-3 px-3 text-center border-r border-slate-800">TGL EOC</th>
                        <th class="py-3 px-3 text-center border-r border-slate-800">STATUS BUDGET</th>
                        <th class="py-3 px-3 text-left">REMARKS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-200">
                    <?php $no = 1; foreach ($contractValueList as $c): ?>
                    <tr class="hover:bg-slate-800/60 transition <?= $c['is_overburn'] ? 'bg-rose-950/10' : '' ?>">
                        <td class="py-2.5 px-3 text-center text-slate-500 border-r border-slate-800"><?= $no++ ?></td>
                        <td class="py-2.5 px-3 font-bold text-white border-r border-slate-800 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-blue-500/10 text-blue-400 border border-blue-500/30">
                                <?= esc($c['rig_kode']) ?>
                            </span>
                        </td>
                        <td class="py-2.5 px-3 font-semibold text-slate-300 border-r border-slate-800 whitespace-nowrap" title="<?= esc($c['nama_kontrak']) ?>">
                            <?= esc($c['nomor_kontrak']) ?>
                        </td>
                        <td class="py-2.5 px-3 text-center text-slate-400 border-r border-slate-800 whitespace-nowrap text-[11px]">
                            <?= date('d/m/Y', strtotime($c['tanggal_mulai'])) ?> - <?= date('d/m/Y', strtotime($c['tanggal_selesai'])) ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums font-bold text-white border-r border-slate-800">
                            <?= number_format($c['contract_value'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums text-sky-400 border-r border-slate-800">
                            <?= number_format($c['invoice_value'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums text-emerald-400 font-semibold border-r border-slate-800">
                            <?= number_format($c['invoice_payment'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums font-bold <?= $c['outstanding'] > 0 ? 'text-amber-400' : 'text-slate-500' ?> border-r border-slate-800">
                            <?= number_format($c['outstanding'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums font-bold <?= $c['remaining_value'] < 0 ? 'text-rose-400' : 'text-purple-300' ?> border-r border-slate-800">
                            <?= number_format($c['remaining_value'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums text-slate-400 border-r border-slate-800">
                            <?= number_format($c['odr'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-2 text-center tabular-nums font-bold text-slate-300 border-r border-slate-800">
                            <?= number_format($c['days'], 1) ?>
                        </td>
                        <td class="py-2.5 px-2 text-center tabular-nums text-slate-400 border-r border-slate-800">
                            <?= number_format($c['months'], 1) ?>
                        </td>
                        <td class="py-2.5 px-3 text-center tabular-nums border-r border-slate-800 whitespace-nowrap font-bold <?= $c['is_overburn'] ? 'text-rose-400' : 'text-emerald-400' ?>">
                            <?= date('d/m/Y', strtotime($c['est_finish_date'])) ?>
                        </td>
                        <td class="py-2.5 px-3 text-center tabular-nums text-slate-400 border-r border-slate-800 whitespace-nowrap">
                            <?= date('d/m/Y', strtotime($c['eoc_date'])) ?>
                        </td>
                        <td class="py-2.5 px-3 text-center border-r border-slate-800 whitespace-nowrap">
                            <?php if ($c['remaining_value'] <= 0): ?>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-400 border border-slate-700">PAGU HABIS</span>
                            <?php elseif ($c['is_overburn']): ?>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40 inline-flex items-center gap-1" title="Budget habis <?= abs($c['diff_days_eoc']) ?> hari lebih cepat sebelum masa kontrak berakhir!">
                                    <i class="fa-solid fa-fire text-rose-400 text-[9px]"></i> OVER-BURN
                                </span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 inline-flex items-center gap-1">
                                    <i class="fa-solid fa-shield-check text-emerald-400 text-[9px]"></i> AMAN
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2.5 px-3 text-slate-400 whitespace-nowrap font-sans text-[11px]">
                            <?= esc($c['remarks'] ?: '-') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
