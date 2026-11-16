<!-- ─── TAB 4: PROVISIONAL SUM (PROV. SUM) VALUE STATUS ─── -->
<div class="space-y-6">
    <!-- Prov Sum KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Pagu Prov Sum -->
        <div class="mk-card p-4 rounded-xl border border-slate-700/80 bg-slate-900/90 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-slate-400 font-bold">TOTAL PAGU PROV. SUM / WO</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-white font-mono tabular-nums">
                    Rp <?= number_format($provSumKpi['total_pagu'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 mt-0.5 truncate"><?= (int)$provSumKpi['total_items'] ?> item WO terdaftar</p>
            </div>
        </div>

        <!-- Total Tertagih -->
        <div class="mk-card p-4 rounded-xl border border-sky-500/30 bg-sky-950/20 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-sky-400 font-bold">PROV. SUM INVOICE VALUE</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-sky-400 font-mono tabular-nums">
                    Rp <?= number_format($provSumKpi['total_invoice'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 mt-0.5 truncate">Total pemakaian tertagih</p>
            </div>
        </div>

        <!-- Sisa Pagu Prov Sum -->
        <div class="mk-card p-4 rounded-xl border border-purple-500/30 bg-purple-950/20 shadow-sm flex flex-col justify-between">
            <span class="text-[10px] font-mono uppercase tracking-wider text-purple-400 font-bold">REMAINING PROV. SUM BUDGET</span>
            <div class="mt-2">
                <span class="text-xl sm:text-2xl font-black text-purple-300 font-mono tabular-nums">
                    Rp <?= number_format($provSumKpi['total_remaining'] / 1_000_000_000, 2, ',', '.') ?>M
                </span>
                <p class="text-[10px] text-slate-500 mt-0.5 truncate">Sisa alokasi work order</p>
            </div>
        </div>
    </div>

    <!-- Tabel Provisional Sum Items -->
    <div class="mk-card rounded-2xl border border-slate-700/80 bg-slate-900/90 shadow-lg overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-950/60">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-white uppercase tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked text-purple-400"></i>
                    <span>Tabel Rincian Provisional Sum &amp; Work Order Peralatan Pendukung</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Kelola pagu dan tagihan item tambahan di luar ODR (Bug Blower, CCTV Camp, Dozer, MGS, dll)
                </p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="openModalTambahProvSum()"
                    class="h-10 px-4 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-extrabold text-xs flex items-center gap-2 shadow-md transition cursor-pointer">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Item Prov. Sum</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs font-mono border-collapse">
                <thead>
                    <tr class="bg-slate-950 text-slate-300 uppercase text-[10px] font-extrabold tracking-wider border-b border-slate-800">
                        <th class="py-3 px-3 text-center border-r border-slate-800">NO</th>
                        <th class="py-3 px-3 border-r border-slate-800">RIG</th>
                        <th class="py-3 px-3 border-r border-slate-800">ITEM PROV. SUM / WO</th>
                        <th class="py-3 px-3 border-r border-slate-800">NOMOR KONTRAK</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">PAGU ITEM (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">INVOICE (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800 text-purple-300">SISA PAGU (RP)</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">TARIF (RP)</th>
                        <th class="py-3 px-3 text-center border-r border-slate-800">TIPE CHARGE</th>
                        <th class="py-3 px-2 text-center border-r border-slate-800">SISA HARI</th>
                        <th class="py-3 px-3 text-left border-r border-slate-800">CATATAN / NOTE</th>
                        <th class="py-3 px-2 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-200">
                    <?php if (empty($provSumList)): ?>
                    <tr>
                        <td colspan="12" class="py-8 text-center text-slate-500 font-sans">
                            Belum ada item Provisional Sum / Work Order yang terdaftar.
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($provSumList as $ps): ?>
                    <tr class="hover:bg-slate-800/60 transition">
                        <td class="py-2.5 px-3 text-center text-slate-500 border-r border-slate-800"><?= $no++ ?></td>
                        <td class="py-2.5 px-3 font-bold text-white border-r border-slate-800 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-blue-500/10 text-blue-400 border border-blue-500/30">
                                <?= esc($ps['rig_kode']) ?>
                            </span>
                        </td>
                        <td class="py-2.5 px-3 font-bold text-white border-r border-slate-800 whitespace-nowrap">
                            <?= esc($ps['item_wo']) ?>
                            <?php if (!empty($ps['periode_pemakaian'])): ?>
                                <span class="block text-[10px] text-slate-500 font-normal"><?= esc($ps['periode_pemakaian']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2.5 px-3 font-semibold text-slate-300 border-r border-slate-800 whitespace-nowrap">
                            <?= esc($ps['nomor_kontrak']) ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums font-bold text-white border-r border-slate-800">
                            <?= number_format($ps['pagu_item'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums text-sky-400 border-r border-slate-800">
                            <?= number_format($ps['invoice_value'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums font-bold <?= $ps['remaining_value'] < 0 ? 'text-rose-400' : 'text-purple-300' ?> border-r border-slate-800">
                            <?= number_format($ps['remaining_value'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums text-slate-400 border-r border-slate-800">
                            <?= number_format($ps['charge_rate'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-center border-r border-slate-800 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-300 border border-slate-700">
                                <?= esc($ps['charge_type']) ?>
                            </span>
                        </td>
                        <td class="py-2.5 px-2 text-center tabular-nums font-bold text-slate-300 border-r border-slate-800">
                            <?= number_format($ps['remaining_days'], 1) ?>
                        </td>
                        <td class="py-2.5 px-3 text-slate-400 font-sans text-[11px] border-r border-slate-800 max-w-xs truncate" title="<?= esc($ps['note']) ?>">
                            <?= esc($ps['note'] ?: '-') ?>
                        </td>
                        <td class="py-2.5 px-2 text-center whitespace-nowrap">
                            <button type="button" onclick="hapusProvSum(<?= $ps['id'] ?>)"
                                class="w-7 h-7 rounded bg-rose-500/10 hover:bg-rose-600 text-rose-400 hover:text-white transition inline-flex items-center justify-center cursor-pointer" title="Hapus item Prov Sum">
                                <i class="fa-solid fa-trash-can text-[11px]"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
