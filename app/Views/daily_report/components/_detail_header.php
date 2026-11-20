<?php
/**
 * View Component: _detail_header.php
 * SIMOR BMS - Detail Pekerjaan Sumur (Header & Navigasi Eksekutif)
 */
$stDetail = strtoupper(trim((string)($report['status_job'] ?? '')));
$isCompleted = ($stDetail === 'JOB COMPLETED');
$isYearly    = ($stDetail === 'YEARLY MAINTENANCE');
$isSuspend   = ($stDetail === 'JOB SUSPEND');

$statusBadgeClass = $isYearly 
    ? 'bg-purple-500/15 text-purple-600 dark:text-purple-400 border-purple-500/30'
    : ($isCompleted 
        ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/30'
        : ($isSuspend 
            ? 'bg-rose-500/15 text-rose-600 dark:text-rose-400 border-rose-500/30'
            : 'bg-amber-500/15 text-amber-600 dark:text-amber-400 border-amber-500/30'));

$statusLabel = $isYearly 
    ? '<i class="fa-solid fa-screwdriver-wrench mr-1.5 text-[10px]"></i>YEARLY MAINTENANCE'
    : ($isCompleted 
        ? '<i class="fa-solid fa-circle-check mr-1.5 text-[10px]"></i>SELESAI (COMPLETED)'
        : ($isSuspend 
            ? '<i class="fa-solid fa-pause mr-1.5 text-[10px]"></i>DITUNDA (SUSPEND)'
            : '<i class="fa-solid fa-spinner mr-1.5 text-[10px] animate-spin"></i>SEDANG BERJALAN (PROGRESS)'));

$tglMulaiFmt = !empty($report['tanggal_mulai']) ? date('d/m/Y', strtotime($report['tanggal_mulai'])) : '-';
$tglSelesaiFmt = !empty($report['tanggal_selesai']) ? date('d/m/Y', strtotime($report['tanggal_selesai'])) : '-';
?>

<!-- ═══ HEADER EKSEKUTIF PEKERJAAN SUMUR ═══════════════════════════════ -->
<div class="dr-surface-card p-5 sm:p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-md space-y-4">
    <!-- Breadcrumb & Tombol Kembali -->
    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-slate-800/80">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
            <a href="<?= esc($backUrl) ?>" class="hover:text-blue-500 transition flex items-center gap-1.5 font-bold text-slate-700 dark:text-slate-300">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Daily Report</span>
            </a>
            <span class="text-slate-400">/</span>
            <span class="text-slate-600 dark:text-slate-300 font-mono font-bold">Rig <?= esc($rig['kode']) ?></span>
            <span class="text-slate-400">/</span>
            <span class="text-blue-600 dark:text-blue-400 font-bold truncate max-w-xs sm:max-w-md">Well #<?= esc($report['no_well']) ?> — <?= esc($namaLokasi) ?></span>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?= esc($backUrl) ?>" 
               class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Kembali ke Ringkasan Rig</span>
            </a>
        </div>
    </div>

    <!-- Identitas Utama Well & Kontrak -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <!-- Badges Bar -->
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-1 rounded-lg bg-blue-600/15 text-blue-600 dark:text-blue-400 border border-blue-500/30 text-xs font-mono font-black">
                    WELL #<?= esc($report['no_well']) ?>
                </span>
                <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800/80 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 text-xs font-bold">
                    <i class="fa-solid fa-oil-well mr-1 text-amber-500"></i>Rig <?= esc($rig['kode']) ?> (<?= esc($rig['nama_rig']) ?>)
                </span>
                <?php if (!empty($kontrakSah)): ?>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 text-xs font-mono font-bold" title="Nomor Kontrak Aktif">
                        <i class="fa-solid fa-file-contract mr-1"></i><?= esc($kontrakSah['nomor_kontrak']) ?>
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-[11px] font-mono">
                        ODR: Rp <?= number_format($odr, 0, ',', '.') ?>/Hari
                    </span>
                <?php else: ?>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-400 text-xs">
                        - Tanpa Kontrak Khusus -
                    </span>
                <?php endif; ?>
                <?php if (!empty($activeWos)): ?>
                    <?php foreach ($activeWos as $wo): ?>
                        <span class="px-2.5 py-1 rounded-lg bg-purple-500/10 text-purple-600 dark:text-purple-400 border border-purple-500/30 text-xs font-mono font-bold shadow-2xs" title="<?= esc($wo['notes'] ?: $wo['item_name']) ?>">
                            <i class="fa-solid fa-truck-ramp-box mr-1 text-purple-500"></i>WO Aktif: <?= esc($wo['item_name']) ?> (s/d <?= date('d M', strtotime($wo['end_date'])) ?>)
                        </span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Nama Lokasi / Sumur -->
            <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                <?= esc($namaLokasi) ?>
                <?php if (!empty($report['job_well']) && $report['job_well'] !== $namaLokasi): ?>
                    <span class="text-sm sm:text-base font-normal text-slate-500 dark:text-slate-400">(<?= esc($report['job_well']) ?>)</span>
                <?php endif; ?>
            </h1>

            <!-- Meta Waktu & Jarak -->
            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 dark:text-slate-400 font-medium">
                <span class="flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-blue-500"></i>
                    <span>Periode Kerja: <strong class="text-slate-700 dark:text-slate-200"><?= $tglMulaiFmt ?></strong> s/d <strong class="text-slate-700 dark:text-slate-200"><?= $tglSelesaiFmt ?></strong></span>
                </span>
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-route text-sky-500"></i>
                    <span>Jarak Moving: <strong class="text-slate-700 dark:text-slate-200 font-mono"><?= $report['jarak'] > 0 ? number_format((float)$report['jarak'], 1) . ' KM' : '-' ?></strong></span>
                </span>
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-calendar-check text-emerald-500"></i>
                    <span>Log Tercatat: <strong class="text-slate-700 dark:text-slate-200 font-mono"><?= count($logs) ?> Hari</strong></span>
                </span>
            </div>
        </div>

        <!-- Status Badge & Action Buttons -->
        <div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-2.5 flex-shrink-0">
            <span class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase border shadow-sm <?= $statusBadgeClass ?>">
                <?= $statusLabel ?>
            </span>

            <div class="flex items-center gap-2">
                <a href="<?= esc($editMasterUrl) ?>"
                   class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-sm"
                   title="Edit Data Master Well Job">
                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                    <span>Edit Master</span>
                </a>
                <a href="<?= esc($logUrl) ?>"
                   class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-xs shadow-md shadow-blue-600/30 transition flex items-center gap-1.5"
                   title="Input atau kelola log harian 24 jam untuk sumur ini">
                    <i class="fa-solid fa-clipboard-check text-xs"></i>
                    <span>Input / Kelola Log</span>
                </a>
            </div>
        </div>
    </div>
</div>
