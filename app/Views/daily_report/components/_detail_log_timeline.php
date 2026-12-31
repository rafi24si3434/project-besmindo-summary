<?php
/**
 * View Component: _detail_log_timeline.php
 * SIMOR BMS - Kronologi Log Harian, Remarks & Dokumen Lampiran
 */
?>

<div class="space-y-3.5">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-2">
                <i class="fa-solid fa-timeline text-violet-500"></i>
                <span>3. Kronologi Log Harian Operasi &amp; Catatan Lapangan</span>
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">
                Tercatat sebanyak <strong class="text-slate-700 dark:text-slate-200"><?= count($logs) ?> hari kerja</strong> pada sumur ini
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?= esc($logUrl) ?>"
               class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition flex items-center gap-1.5">
                <i class="fa-solid fa-plus-circle text-xs"></i>
                <span>Tambah / Kelola Log</span>
            </a>
        </div>
    </div>

    <!-- Timeline List Cards -->
    <?php if (!empty($logs)): ?>
        <div class="space-y-3">
            <?php foreach ($logs as $idx => $lg): 
                $lgTgl = $lg['tanggal'];
                $tglFmt = date('d F Y', strtotime($lgTgl));
                $hariKe = $idx + 1;
                $lgOps = (float)($lg['ops_jam'] ?? 0);
                $lgMiru = (float)($lg['miru_jam'] ?? 0);
                $lgDt = (float)($lg['total_dt'] ?? 0);
                $lgYearly = (float)($lg['yearly_jam'] ?? 0);
                $lgTotalHrs = (float)($lg['total_hrs'] ?? ($lgOps + $lgMiru + $lgDt + $lgYearly));
                $hasFile = !empty($lg['file_report']);
                $fileName = $lg['file_report_name'] ?? $lg['file_report'];
                $fileUrl = base_url("daily-report/view-lampiran-log/{$lg['id']}");
                $editLogTglUrl = base_url("daily-report/log-harian/{$rig['id']}/{$report['bulan']}/{$report['tahun']}?well_id={$report['id']}&date={$lgTgl}");
                $remarkNpt = trim((string)($lg['remark_npt'] ?? ''));
                $remarkUnpaid = trim((string)($lg['remark_unpaid'] ?? ''));
            ?>
            <div class="dr-surface-card p-4 sm:p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-3 hover:border-blue-500/40 transition">
                <!-- Baris Atas Log: Tanggal, Hari Ke-N, dan Jam Operasional -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-2.5 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-mono font-black text-xs flex items-center justify-center border border-slate-300 dark:border-slate-700">
                            #<?= $hariKe ?>
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white"><?= $tglFmt ?></h3>
                                <span class="text-[11px] font-mono text-slate-400">(<?= $lgTgl ?>)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Jam Mini Badges -->
                    <div class="flex flex-wrap items-center gap-2 text-xs tabular-nums">
                        <span class="px-2 py-0.5 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold border border-emerald-500/20" title="Jam Operasi (OPS)">
                            OPS: <?= number_format($lgOps, 2) ?>j
                        </span>
                        <span class="px-2 py-0.5 rounded-lg bg-sky-500/10 text-sky-600 dark:text-sky-400 font-bold border border-sky-500/20" title="Jam Moving & MIRU">
                            MIRU: <?= number_format($lgMiru, 2) ?>j
                        </span>
                        <span class="px-2 py-0.5 rounded-lg font-bold border <?= $lgDt > 0 ? 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700' ?>" title="Total Downtime (NPT)">
                            DT: <?= number_format($lgDt, 2) ?>j
                        </span>
                        <?php if ($lgYearly > 0): ?>
                        <span class="px-2 py-0.5 rounded-lg bg-purple-500/10 text-purple-600 dark:text-purple-400 font-bold border border-purple-500/30" title="Yearly Maintenance (MTC) — non-billable, bukan UNPAID">
                            <i class="fa-solid fa-screwdriver-wrench text-[9px] mr-0.5"></i>MTC: <?= number_format($lgYearly, 2) ?>j
                        </span>
                        <?php endif; ?>
                        <span class="px-2 py-0.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-extrabold border border-slate-200 dark:border-slate-700">
                            Total: <?= number_format($lgTotalHrs, 2) ?>j
                        </span>
                    </div>
                </div>

                <!-- Baris Tengah: Remarks / Catatan Lapangan -->
                <div class="space-y-2 text-xs">
                    <?php if (!empty($remarkNpt)): ?>
                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-1">
                            <span class="text-[10.5px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 flex items-center gap-1.5">
                                <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                                <span>Catatan Aktivitas / NPT Harian:</span>
                            </span>
                            <p class="text-slate-700 dark:text-slate-200 leading-relaxed font-normal whitespace-pre-line">
                                <?= esc($remarkNpt) ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($remarkUnpaid)): ?>
                        <div class="p-3 rounded-xl bg-rose-50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-800/60 space-y-1">
                            <span class="text-[10.5px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400 flex items-center gap-1.5">
                                <i class="fa-solid fa-ban text-xs"></i>
                                <span>Catatan Unpaid NPT (Klaim/Teguran):</span>
                            </span>
                            <p class="text-rose-700 dark:text-rose-300 leading-relaxed font-medium whitespace-pre-line">
                                <?= esc($remarkUnpaid) ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($remarkNpt) && empty($remarkUnpaid)): ?>
                        <p class="text-slate-400 italic text-[11px]">Tidak ada catatan NPT khusus pada tanggal ini (Operasi berjalan normal).</p>
                    <?php endif; ?>
                </div>

                <!-- Baris Bawah: Dokumen Lampiran & Tombol Aksi -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 text-xs">
                    <div>
                        <?php if ($hasFile): ?>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 text-xs font-bold">
                                    <i class="fa-solid fa-file-circle-check text-xs"></i>
                                    <span class="truncate max-w-xs"><?= esc($fileName) ?></span>
                                </span>
                                <button type="button" 
                                        onclick="openDocPreviewModal('<?= esc($fileUrl) ?>', '<?= esc($fileName) ?>')"
                                        class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs transition flex items-center gap-1 shadow-sm cursor-pointer"
                                        title="Buka pratinjau berkas dokumen laporan harian">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                    <span>Preview File</span>
                                </button>
                                <a href="<?= esc($fileUrl) ?>" target="_blank"
                                   class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-slate-700 text-xs transition"
                                   title="Buka di tab baru">
                                    <i class="fa-solid fa-up-right-from-square text-[10px]"></i>
                                </a>
                            </div>
                        <?php else: ?>
                            <span class="text-slate-400 text-[11px] flex items-center gap-1">
                                <i class="fa-regular fa-file text-slate-400 text-xs"></i>
                                <span>Belum ada dokumen lampiran untuk tanggal ini</span>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="<?= esc($editLogTglUrl) ?>"
                           class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-50 dark:bg-slate-800 dark:hover:bg-blue-950/40 text-slate-700 dark:text-slate-200 hover:text-blue-600 border border-slate-300 dark:border-slate-700 hover:border-blue-400 text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-pen text-[10px]"></i>
                            <span>Edit Tanggal Ini</span>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- EMPTY STATE LOG -->
        <div class="dr-surface-card p-10 rounded-2xl text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-blue-500/10 text-blue-500 border border-blue-500/20 flex items-center justify-center mx-auto text-xl">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
            <h3 class="text-base font-extrabold text-slate-800 dark:text-white">
                Belum Ada Catatan Log Harian untuk Sumur Ini
            </h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Silakan mulai input log aktivitas harian 24 jam untuk sumur ini melalui tombol di bawah.
            </p>
            <a href="<?= esc($logUrl) ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs shadow-md transition">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Mulai Catat Log Hari Pertama</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- ═══ MODAL PREVIEW DOKUMEN LAMPIRAN HARIAN ═════════════════════════ -->
<div id="previewDocModal" class="hidden fixed inset-0 z-[9999] items-center justify-center bg-black/70 backdrop-blur-sm p-3 sm:p-5" onclick="if(event.target===this) closeDocPreviewModal()">
    <div class="relative w-full max-w-4xl h-[90vh] flex flex-col rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden" onclick="event.stopPropagation()">
        <!-- Header Modal Preview -->
        <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/90 flex-shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-blue-500/15 text-blue-500 flex items-center justify-center text-sm flex-shrink-0">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div class="min-w-0">
                    <h3 id="docPreviewTitle" class="text-sm font-extrabold text-slate-900 dark:text-white truncate">Preview Lampiran Laporan</h3>
                    <p class="text-[11px] text-slate-400">Dokumen operasional lapangan resmi</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a id="docPreviewExternalLink" href="#" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-bold transition flex items-center gap-1.5">
                    <i class="fa-solid fa-up-right-from-square text-[10px]"></i>
                    <span class="hidden sm:inline">Buka Tab Baru</span>
                </a>
                <button type="button" onclick="closeDocPreviewModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-300 flex items-center justify-center transition text-sm cursor-pointer" title="Tutup (Esc)">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Frame Preview -->
        <div class="flex-1 bg-slate-100 dark:bg-slate-950 overflow-hidden relative">
            <iframe id="docPreviewFrame" src="" class="w-full h-full border-0"></iframe>
        </div>
    </div>
</div>

<script>
    function openDocPreviewModal(url, filename) {
        const modal = document.getElementById('previewDocModal');
        const frame = document.getElementById('docPreviewFrame');
        const title = document.getElementById('docPreviewTitle');
        const extLink = document.getElementById('docPreviewExternalLink');
        if (!modal || !frame) return;

        if (title) title.textContent = filename || 'Preview Dokumen';
        if (extLink) extLink.href = url;
        frame.src = url;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeDocPreviewModal() {
        const modal = document.getElementById('previewDocModal');
        const frame = document.getElementById('docPreviewFrame');
        if (!modal) return;
        if (frame) frame.src = '';
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeDocPreviewModal();
        }
    });
</script>
