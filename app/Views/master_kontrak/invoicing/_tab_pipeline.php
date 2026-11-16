<!-- ─── TAB 2: PROSES INVOICE BERJALAN (7 TAHAPAN PENAGIHAN) ─── -->
<div class="space-y-6">
    <!-- Pipeline Stage Metrics -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5">
        <?php
        $stageColors = [
            'Prepare to CA'  => ['bg' => 'bg-slate-800/80',   'border' => 'border-slate-700',   'text' => 'text-slate-300'],
            'Verifikasi CA'  => ['bg' => 'bg-blue-950/40',    'border' => 'border-blue-500/30',  'text' => 'text-blue-400'],
            'BAST'           => ['bg' => 'bg-cyan-950/40',    'border' => 'border-cyan-500/30',  'text' => 'text-cyan-400'],
            'SAP'            => ['bg' => 'bg-indigo-950/40',  'border' => 'border-indigo-500/30','text' => 'text-indigo-400'],
            'SP3'            => ['bg' => 'bg-amber-950/40',   'border' => 'border-amber-500/30', 'text' => 'text-amber-400'],
            'Finance JKT'    => ['bg' => 'bg-purple-950/40',  'border' => 'border-purple-500/30','text' => 'text-purple-400'],
            'Sudah Dibayar'  => ['bg' => 'bg-emerald-950/40', 'border' => 'border-emerald-500/30','text' => 'text-emerald-400'],
        ];
        foreach (\App\Models\InvoicePipelineModel::TAHAP_LIST as $idx => $stg):
            $cnt = $pipelineStageSummary[$stg]['count'] ?? 0;
            $nom = $pipelineStageSummary[$stg]['nominal'] ?? 0.0;
            $sc  = $stageColors[$stg] ?? $stageColors['Prepare to CA'];
        ?>
        <div class="p-3 rounded-xl border <?= $sc['border'] ?> <?= $sc['bg'] ?> flex flex-col justify-between shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[9.5px] font-mono font-bold uppercase tracking-wider text-slate-400">0<?= $idx+1 ?> // <?= esc($stg) ?></span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold bg-white/10 text-white"><?= $cnt ?></span>
            </div>
            <div class="mt-2">
                <span class="text-xs sm:text-sm font-black font-mono <?= $sc['text'] ?> tabular-nums block truncate" title="Rp <?= number_format($nom, 0, ',', '.') ?>">
                    Rp <?= number_format($nom / 1_000_000, 1, ',', '.') ?>M
                </span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Tabel Daftar Pipeline Invoice -->
    <div class="mk-card rounded-2xl border border-slate-700/80 bg-slate-900/90 shadow-lg overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-950/60">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-white uppercase tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-timeline text-sky-400"></i>
                    <span>Pipeline Tracking Alur Penagihan Invoice (7 Tahap)</span>
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Lacak perkembangan dokumen tagihan, durasi hari kerja, serta pencairan dana resmi
                </p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="openModalTambahPipeline()"
                    class="h-10 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-xs flex items-center gap-2 shadow-md transition cursor-pointer">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Tagihan Pipeline</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs font-mono border-collapse">
                <thead>
                    <tr class="bg-slate-950 text-slate-300 uppercase text-[10px] font-extrabold tracking-wider border-b border-slate-800">
                        <th class="py-3 px-3 text-center border-r border-slate-800">NO</th>
                        <th class="py-3 px-3 border-r border-slate-800">RIG</th>
                        <th class="py-3 px-3 border-r border-slate-800">PERIODE TAGIHAN</th>
                        <th class="py-3 px-3 text-right border-r border-slate-800">NOMINAL (RP)</th>
                        <th class="py-3 px-3 text-center border-r border-slate-800">TAHAP PROSES SAAT INI</th>
                        <th class="py-3 px-2 text-center border-r border-slate-800">DURASI (HARI)</th>
                        <th class="py-3 px-3 text-center border-r border-slate-800">TGL DIBAYAR</th>
                        <th class="py-3 px-3 text-left border-r border-slate-800">REMARK / KETERANGAN</th>
                        <th class="py-3 px-3 text-center">AKSI PROGRES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-200">
                    <?php if (empty($pipelineList)): ?>
                    <tr>
                        <td colspan="9" class="py-8 text-center text-slate-500 font-sans">
                            Belum ada catatan pipeline invoice penagihan berjalan. Silakan klik tombol "Tambah Tagihan Pipeline".
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($pipelineList as $p): ?>
                    <tr class="hover:bg-slate-800/60 transition">
                        <td class="py-2.5 px-3 text-center text-slate-500 border-r border-slate-800"><?= $no++ ?></td>
                        <td class="py-2.5 px-3 font-bold text-white border-r border-slate-800 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded bg-blue-500/10 text-blue-400 border border-blue-500/30">
                                <?= esc($p['rig_kode']) ?>
                            </span>
                        </td>
                        <td class="py-2.5 px-3 font-semibold text-slate-300 border-r border-slate-800 whitespace-nowrap">
                            <?= esc($p['periode_label']) ?>
                            <span class="block text-[10px] text-slate-500 font-normal"><?= esc($p['item_type']) ?></span>
                        </td>
                        <td class="py-2.5 px-3 text-right tabular-nums font-bold text-white border-r border-slate-800">
                            Rp <?= number_format($p['nominal'], 0, ',', '.') ?>
                        </td>
                        <td class="py-2.5 px-3 text-center border-r border-slate-800 whitespace-nowrap">
                            <?php
                            $badgeCls = match($p['tahap']) {
                                'Sudah Dibayar' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                                'Finance JKT'   => 'bg-purple-500/20 text-purple-300 border-purple-500/40',
                                'SP3'           => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                                'SAP'           => 'bg-indigo-500/20 text-indigo-300 border-indigo-500/40',
                                'BAST'          => 'bg-cyan-500/20 text-cyan-300 border-cyan-500/40',
                                'Verifikasi CA' => 'bg-blue-500/20 text-blue-300 border-blue-500/40',
                                default         => 'bg-slate-800 text-slate-300 border-slate-700',
                            };
                            ?>
                            <span class="px-2.5 py-1 rounded-full text-[10.5px] font-extrabold border <?= $badgeCls ?>">
                                <?= esc($p['tahap']) ?>
                            </span>
                        </td>
                        <td class="py-2.5 px-2 text-center tabular-nums text-slate-300 border-r border-slate-800">
                            <?= (int)$p['durasi_hari_kerja'] ?> hari
                        </td>
                        <td class="py-2.5 px-3 text-center border-r border-slate-800 whitespace-nowrap text-emerald-400 font-semibold">
                            <?= !empty($p['tanggal_bayar']) ? date('d/m/Y', strtotime($p['tanggal_bayar'])) : '-' ?>
                        </td>
                        <td class="py-2.5 px-3 text-slate-400 font-sans text-[11px] border-r border-slate-800 max-w-xs truncate" title="<?= esc($p['remark']) ?>">
                            <?= esc($p['remark'] ?: '-') ?>
                        </td>
                        <td class="py-2.5 px-3 text-center whitespace-nowrap space-x-1.5">
                            <!-- Quick Advance Button -->
                            <?php if ($p['tahap'] !== 'Sudah Dibayar'): ?>
                            <button type="button" onclick="advancePipelineStage(<?= $p['id'] ?>, '<?= esc($p['tahap']) ?>')"
                                class="px-2 py-1 rounded bg-sky-600/20 hover:bg-sky-600 text-sky-300 hover:text-white border border-sky-500/40 text-[10.5px] font-sans font-bold transition cursor-pointer" title="Naikkan ke tahap penagihan berikutnya">
                                <i class="fa-solid fa-forward-step mr-1"></i> Majukan Tahap
                            </button>
                            <?php else: ?>
                            <span class="text-emerald-400 text-[11px] font-bold font-sans">
                                <i class="fa-solid fa-circle-check"></i> Selesai
                            </span>
                            <?php endif; ?>

                            <button type="button" onclick="hapusPipeline(<?= $p['id'] ?>)"
                                class="w-7 h-7 rounded bg-rose-500/10 hover:bg-rose-600 text-rose-400 hover:text-white transition inline-flex items-center justify-center cursor-pointer" title="Hapus catatan pipeline">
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
