<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- TAB 3: ARSIP & RIWAYAT KONTRAK (SIAP AUDIT, READ-ONLY & TERKUNCI)    -->
<!-- Menyajikan data kontrak yang selesai/diarsipkan & rekam jejak sistem -->
<!-- ══════════════════════════════════════════════════════════════════════ -->

<div class="space-y-5">
    
    <!-- Top Filter & Search Bar Tab 3 -->
    <div class="mk-surface-card p-4 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-500 border border-amber-500/20 flex items-center justify-center font-bold text-sm shrink-0">
                <i class="fa-solid fa-box-archive"></i>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Pusat Arsip Kontrak &amp; Audit Trail</h4>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                    Dokumen kontrak yang telah selesai atau diarsipkan. Read-only dan terkunci aman untuk audit.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <!-- Search Input Khusus Tab Arsip -->
            <div class="relative min-w-[240px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="searchArsipInput" oninput="filterArsipLive()"
                       placeholder="Cari nomor, rig, klien, atau tahun..."
                       class="mk-input w-full h-10 pl-9 pr-3 text-xs font-medium rounded-xl">
            </div>

            <!-- View Toggle: Arsip Kontrak vs Log Riwayat -->
            <div class="inline-flex rounded-xl p-1 bg-slate-100 dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08]">
                <button type="button" onclick="switchArsipSubView('contracts')" id="btnSubViewContracts"
                        class="px-3 py-1.5 rounded-lg text-xs font-mono font-bold transition-all bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm">
                    Kontrak Diarsipkan (<?= count($kontrakArchived ?? []) ?>)
                </button>
                <button type="button" onclick="switchArsipSubView('logs')" id="btnSubViewLogs"
                        class="px-3 py-1.5 rounded-lg text-xs font-mono font-semibold transition-all text-slate-500 hover:text-slate-900 dark:hover:text-white">
                    Audit Trail Log (<?= count($allHistory ?? []) ?>)
                </button>
            </div>
        </div>
    </div>

    <!-- ─── SUBVIEW 1: DAFTAR KONTRAK DIARSIPKAN ─── -->
    <div id="subViewArsipContracts" class="space-y-4">
        <div class="mk-surface-card rounded-2xl border border-slate-200/80 dark:border-white/[0.08] overflow-hidden shadow-sm">
            <div class="p-4 border-b mk-divider flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.02]">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                        Daftar Kontrak yang Diarsipkan / Telah Selesai (Read-Only)
                    </span>
                </div>
                <span class="text-[11px] font-mono text-slate-400">
                    Total: <strong class="text-slate-700 dark:text-slate-300"><?= count($kontrakArchived ?? []) ?></strong> Kontrak
                </span>
            </div>

            <?php if (empty($kontrakArchived)): ?>
                <div class="p-12 text-center text-xs text-slate-400 font-mono space-y-2">
                    <i class="fa-solid fa-box-open text-2xl text-slate-300 dark:text-slate-600 block"></i>
                    <p>Belum ada kontrak yang diarsipkan. Semua kontrak saat ini masih berstatus aktif.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse" id="tableArsipKontrak">
                        <thead class="bg-slate-100/70 dark:bg-white/[0.04] text-slate-500 dark:text-slate-400 font-mono text-[10.5px] uppercase border-b mk-divider">
                            <tr>
                                <th class="py-3 px-3 text-center w-10">NO</th>
                                <th class="py-3 px-3">NOMOR KONTRAK &amp; KLIEN</th>
                                <th class="py-3 px-3">NAMA KONTRAK</th>
                                <th class="py-3 px-3 text-right">PAGU KONTRAK</th>
                                <th class="py-3 px-3 text-center">PERIODE AKTIF</th>
                                <th class="py-3 px-3">ALASAN PENGARSIPAN</th>
                                <th class="py-3 px-3">RIG TERAKHIR</th>
                                <th class="py-3 px-3 text-center">AKSI AUDIT</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y mk-divider text-slate-700 dark:text-slate-200 font-mono">
                            <?php $no = 1; foreach ($kontrakArchived as $ka): ?>
                                <?php
                                $rigCodes = [];
                                foreach ($ka['rigs'] as $r) {
                                    $rigCodes[] = strtoupper($r['kode_rig']);
                                }
                                $rigStr = implode(' ', $rigCodes);
                                $searchArsip = strtolower($ka['nomor_kontrak'] . ' ' . $ka['nama_kontrak'] . ' ' . $ka['klien'] . ' ' . $rigStr . ' ' . ($ka['archive_reason'] ?? ''));
                                ?>
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-white/[0.02] transition row-arsip-kontrak"
                                    data-search="<?= esc($searchArsip) ?>">
                                    <td class="py-3 px-3 text-center text-slate-400 text-[11px]"><?= $no++ ?></td>
                                    
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <div class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                            <i class="fa-solid fa-file-contract text-slate-400 text-[11px]"></i>
                                            <span><?= esc($ka['nomor_kontrak']) ?></span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block font-sans truncate max-w-[170px]"><?= esc($ka['klien']) ?></span>
                                    </td>

                                    <td class="py-3 px-3 font-sans text-xs text-slate-800 dark:text-slate-200 max-w-xs truncate" title="<?= esc($ka['nama_kontrak']) ?>">
                                        <?= esc($ka['nama_kontrak']) ?>
                                    </td>

                                    <td class="py-3 px-3 text-right tabular-nums font-bold text-slate-900 dark:text-slate-100 whitespace-nowrap">
                                        <?= (float)($ka['nilai_kontrak'] ?? 0) > 0 ? 'Rp ' . number_format((float)$ka['nilai_kontrak'], 0, ',', '.') : '-' ?>
                                    </td>

                                    <td class="py-3 px-3 text-center text-[10.5px] whitespace-nowrap text-slate-500 dark:text-slate-400">
                                        <div><?= date('d/m/Y', strtotime($ka['tanggal_mulai'])) ?> &ndash; <?= date('d/m/Y', strtotime($ka['tanggal_selesai'])) ?></div>
                                        <span class="text-[9.5px] text-slate-400 font-sans block"><?= $ka['durasi_total'] ?> hari</span>
                                    </td>

                                    <td class="py-3 px-3 max-w-xs font-sans text-xs">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-mono bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-200/80 dark:border-amber-500/20">
                                            <i class="fa-solid fa-box-archive text-[9px]"></i>
                                            <?= esc($ka['archive_reason'] ?: 'Masa kontrak berakhir') ?>
                                        </span>
                                        <?php if (!empty($ka['archived_at'])): ?>
                                            <span class="block text-[9.5px] text-slate-400 font-mono mt-0.5"><?= date('d M Y H:i', strtotime($ka['archived_at'])) ?></span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <div class="flex items-center gap-1 flex-wrap max-w-[150px]">
                                            <?php if (empty($ka['rigs'])): ?>
                                                <span class="text-[10px] text-slate-400 italic font-sans">-</span>
                                            <?php else: ?>
                                                <?php foreach ($ka['rigs'] as $rg): ?>
                                                    <span class="px-1.5 py-0.2 rounded text-[10px] bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                                        <?= esc($rg['kode_rig']) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" 
                                                    onclick="openModalAuditDetail(<?= (int)$ka['id'] ?>)"
                                                    class="h-8 px-2.5 rounded-lg bg-amber-500/10 hover:bg-amber-500 text-amber-700 dark:text-amber-400 hover:text-white border border-amber-500/30 font-bold text-[11px] flex items-center gap-1.5 transition cursor-pointer"
                                                    title="Buka Snapshot Dokumen Audit">
                                                <i class="fa-solid fa-file-shield text-xs"></i>
                                                <span>Lihat Detail Audit</span>
                                            </button>

                                            <button type="button" 
                                                    onclick="konfirmasiPulihkanKontrak(<?= (int)$ka['id'] ?>, '<?= esc($ka['nomor_kontrak'], 'js') ?>')"
                                                    class="h-8 w-8 rounded-lg border border-slate-200 hover:border-blue-400 dark:border-slate-700 text-slate-500 hover:text-blue-500 hover:bg-blue-50/50 dark:hover:bg-blue-500/10 flex items-center justify-center text-xs transition cursor-pointer"
                                                    title="Pulihkan Kontrak ke Status Aktif">
                                                <i class="fa-solid fa-rotate-left"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ─── SUBVIEW 2: AUDIT TRAIL LOG AKTIVITAS SISTEM ─── -->
    <div id="subViewArsipLogs" class="space-y-4 hidden">
        <div class="mk-surface-card rounded-2xl border border-slate-200/80 dark:border-white/[0.08] overflow-hidden shadow-sm">
            <div class="p-4 border-b mk-divider flex items-center justify-between bg-slate-50/50 dark:bg-white/[0.02]">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                        Audit Trail &amp; Rekam Jejak Sistem (Perubahan ODR, Addendum &amp; Pengarsipan)
                    </span>
                </div>
                <span class="text-[11px] font-mono text-slate-400">
                    Total: <strong class="text-slate-700 dark:text-slate-300"><?= count($allHistory ?? []) ?></strong> Rekam Jejak
                </span>
            </div>

            <?php if (empty($allHistory)): ?>
                <div class="p-12 text-center text-xs text-slate-400 font-mono">
                    Belum ada riwayat aktivitas kontrak yang tercatat di sistem.
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs" id="historyTable">
                        <thead class="bg-slate-100/70 dark:bg-white/[0.04] text-slate-500 dark:text-slate-400 font-mono text-[10.5px] uppercase border-b mk-divider">
                            <tr>
                                <th class="py-3 px-3">WAKTU</th>
                                <th class="py-3 px-3">JENIS PERUBAHAN</th>
                                <th class="py-3 px-3">KONTRAK</th>
                                <th class="py-3 px-3">NILAI KONTRAK</th>
                                <th class="py-3 px-3">RIG</th>
                                <th class="py-3 px-3">NILAI LAMA &rarr; BARU</th>
                                <th class="py-3 px-3">KETERANGAN</th>
                                <th class="py-3 px-3">OPERATOR</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y mk-divider font-mono">
                            <?php foreach ($allHistory as $h): ?>
                                <?php
                                $tipeBadge = 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/30';
                                if ($h['tipe_perubahan'] === 'BUAT_KONTRAK') {
                                    $tipeBadge = 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30';
                                } elseif ($h['tipe_perubahan'] === 'ARSIP_KONTRAK') {
                                    $tipeBadge = 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/30';
                                } elseif ($h['tipe_perubahan'] === 'RESTORE_KONTRAK') {
                                    $tipeBadge = 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-500/10 dark:text-purple-400 dark:border-purple-500/30';
                                } elseif ($h['tipe_perubahan'] === 'UPDATE_ODR') {
                                    $tipeBadge = 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-500/10 dark:text-sky-400 dark:border-sky-500/30';
                                }
                                ?>
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-white/[0.02] transition row-history-log"
                                    data-search="<?= strtolower(esc($h['judul'] . ' ' . $h['nomor_kontrak'] . ' ' . $h['kode_rig'] . ' ' . $h['keterangan'] . ' ' . $h['tipe_perubahan'])) ?>">
                                    <td class="py-3 px-3 text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        <?= date('d/m/Y H:i', strtotime($h['created_at'])) ?>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border <?= $tipeBadge ?>">
                                            <?= esc($h['tipe_perubahan']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                        <?= esc($h['nomor_kontrak'] ?? '-') ?>
                                    </td>
                                    <td class="py-3 px-3 font-bold text-slate-900 dark:text-white tabular-nums whitespace-nowrap">
                                        <?= (float)($h['nilai_kontrak'] ?? $h['kontrak_nilai_kontrak'] ?? 0) > 0 ? 'Rp ' . number_format((float)($h['nilai_kontrak'] ?? $h['kontrak_nilai_kontrak']), 0, ',', '.') : '-' ?>
                                    </td>
                                    <td class="py-3 px-3 font-bold text-blue-600 dark:text-blue-400 whitespace-nowrap">
                                        <?= esc($h['kode_rig'] ?? '-') ?>
                                    </td>
                                    <td class="py-3 px-3 text-[11px] whitespace-nowrap">
                                        <span class="line-through text-slate-400"><?= esc($h['nilai_lama'] ?? '-') ?></span>
                                        <span class="text-slate-400 mx-1">&rarr;</span>
                                        <span class="text-emerald-600 dark:text-emerald-400 font-bold"><?= esc($h['nilai_baru'] ?? '-') ?></span>
                                    </td>
                                    <td class="py-3 px-3 font-sans text-xs text-slate-700 dark:text-slate-300 max-w-xs truncate" title="<?= esc($h['keterangan']) ?>">
                                        <?= esc($h['keterangan'] ?? $h['judul']) ?>
                                    </td>
                                    <td class="py-3 px-3 text-slate-400 whitespace-nowrap">
                                        <?= esc($h['operator_nama'] ?? $h['username'] ?? 'Sistem') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
// Switch Subview between Archived Contracts and Audit Logs
function switchArsipSubView(view) {
    const contractsDiv = document.getElementById('subViewArsipContracts');
    const logsDiv      = document.getElementById('subViewArsipLogs');
    const btnContracts = document.getElementById('btnSubViewContracts');
    const btnLogs      = document.getElementById('btnSubViewLogs');

    if (view === 'contracts') {
        contractsDiv.classList.remove('hidden');
        logsDiv.classList.add('hidden');
        btnContracts.className = 'px-3 py-1.5 rounded-lg text-xs font-mono font-bold transition-all bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm';
        btnLogs.className = 'px-3 py-1.5 rounded-lg text-xs font-mono font-semibold transition-all text-slate-500 hover:text-slate-900 dark:hover:text-white';
    } else {
        contractsDiv.classList.add('hidden');
        logsDiv.classList.remove('hidden');
        btnLogs.className = 'px-3 py-1.5 rounded-lg text-xs font-mono font-bold transition-all bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-sm';
        btnContracts.className = 'px-3 py-1.5 rounded-lg text-xs font-mono font-semibold transition-all text-slate-500 hover:text-slate-900 dark:hover:text-white';
    }
}

// Live Search Filter for Tab 3
function filterArsipLive() {
    const q = (document.getElementById('searchArsipInput').value || '').toLowerCase().trim();
    
    // Filter contract rows
    document.querySelectorAll('.row-arsip-kontrak').forEach(row => {
        const searchData = row.getAttribute('data-search') || '';
        row.style.display = (searchData.includes(q)) ? '' : 'none';
    });

    // Filter history rows
    document.querySelectorAll('.row-history-log').forEach(row => {
        const searchData = row.getAttribute('data-search') || '';
        row.style.display = (searchData.includes(q)) ? '' : 'none';
    });
}
</script>
