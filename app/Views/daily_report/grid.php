<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="ui-screen ui-screen--operations space-y-3.5 pb-8">

    <!-- ═══ 1. HEADER UTAMA (KOMPAK, RAPI & ELEGAN) ═════════════════════ -->
    <div class="bms-bezel-shell">
        <div class="bms-bezel-core px-4 py-3 sm:px-5 sm:py-3.5 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <!-- Rig Info & Title -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600/15 text-blue-400 border border-blue-500/30 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-bore-hole text-base"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-0.5">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-blue-400">
                            DAFTAR PEKERJAAN SUMUR (DAILY REPORT)
                        </span>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-mono font-bold bg-white/[0.06] text-slate-300 border border-white/[0.12]">
                            Periode: <?= [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'][$bulan] ?? '' ?> <?= $tahun ?>
                        </span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight flex flex-wrap items-center gap-2">
                        <span>Rig <?= esc($rig['kode']) ?></span>
                        <span class="text-slate-400 font-semibold text-sm">— <?= esc($rig['nama_rig']) ?></span>
                    </h1>
                </div>
            </div>

            <!-- Action Buttons (Kompak & Rapi) -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?= base_url("daily-report/tambah/{$rigId}/{$bulan}/{$tahun}") ?>" 
                   class="h-9 px-3.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs shadow-md shadow-blue-950/30 border border-blue-400/30 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-plus-circle text-xs"></i>
                    <span>+ Tambah Well Job Baru</span>
                </a>
                <a href="<?= base_url('npt/' . $rigId . '/' . $bulan . '/' . $tahun) ?>"
                   class="h-9 px-3 rounded-lg bg-white/[0.05] hover:bg-white/[0.1] text-slate-200 border border-white/[0.14] font-bold text-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-table-cells text-amber-400 text-xs"></i>
                    <span>Lihat Tabel NPT</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ═══ 2. 5 INTERACTIVE KPI DASHBOARD STAT CARDS ════════════════════════ -->
    <?php
        $fmtKm = static fn($v) => (float)$v > 0 ? rtrim(rtrim(number_format((float)$v, 2, '.', ''), '0'), '.') : '0';
        $completedCount = 0;
        $progressCount = 0;
        $totalDistance = 0;
        foreach ($reports as $r) {
            $stUpper = strtoupper(trim((string)($r['status_job'] ?? '')));
            if ($stUpper === 'JOB COMPLETED') $completedCount++;
            else $progressCount++;
            $totalDistance += (float)($r['jarak'] ?? 0);
        }
        $completionPct = $wellJobCount > 0 ? round(($completedCount / $wellJobCount) * 100) : 0;
        $totalHoursAll = (float)$totalJam > 0 ? (float)$totalJam : ((float)$totalOps + (float)$totalMiru + (float)$grandTotalDt);
        $opsShare = $totalHoursAll > 0 ? round(((float)$totalOps / $totalHoursAll) * 100) : 0;
        $miruShare = $totalHoursAll > 0 ? round(((float)$totalMiru / $totalHoursAll) * 100) : 0;
        $dtShare = $totalHoursAll > 0 ? round(((float)$grandTotalDt / $totalHoursAll) * 100) : 0;
    ?>
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-3">
        <!-- Card 1: Total Sumur & Progress (Kaidah SIMOR Besmindo) -->
        <div class="dr-surface-card p-3 sm:p-3.5 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Well Job</span>
                <div class="w-7 h-7 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-oil-well"></i>
                </div>
            </div>
            <div class="mt-1.5 flex items-baseline gap-1.5">
                <span class="text-xl sm:text-2xl font-extrabold font-num text-white"><?= $wellJobCount ?></span>
                <span class="text-[11px] text-slate-400 font-semibold">Job Terhitung</span>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-800/80">
                <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                    <span class="text-emerald-400"><?= $completedCount ?> Selesai</span>
                    <span class="text-amber-400" title="Sumur penutup bulan belum moving / berlanjut ke bulan depan"><?= $progressCount ?> Berjalan</span>
                </div>
                <div class="w-full bg-slate-950 rounded-full h-1.5 overflow-hidden flex border border-slate-800">
                    <div class="bg-emerald-500 h-full transition-all duration-500" style="width: <?= count($reports) > 0 ? round(($completedCount / count($reports)) * 100) : 100 ?>%"></div>
                    <div class="bg-amber-500 h-full transition-all duration-500" style="width: <?= count($reports) > 0 ? round(($progressCount / count($reports)) * 100) : 0 ?>%"></div>
                </div>
            </div>
        </div>

        <!-- Card 2: Jam Operasi (OPS) -->
        <div class="dr-surface-card p-3 sm:p-3.5 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jam Operasi (OPS)</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-gears"></i>
                </div>
            </div>
            <div class="mt-1.5 flex items-baseline gap-1.5">
                <span class="text-xl sm:text-2xl font-extrabold font-num text-white"><?= number_format($totalOps, 1) ?></span>
                <span class="text-[11px] text-slate-400 font-semibold">Jam</span>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                <span>Rata-rata: <strong class="text-slate-200 font-mono"><?= $wellJobCount > 0 ? number_format($totalOps / $wellJobCount, 1) : 0 ?>j</strong></span>
                <span class="font-mono text-emerald-400 font-bold px-1.5 py-0.2 rounded bg-emerald-500/10 border border-emerald-500/20"><?= $opsShare ?>%</span>
            </div>
        </div>

        <!-- Card 3: Jam Moving & MIRU -->
        <div class="dr-surface-card p-3 sm:p-3.5 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jam MIRU / Moving</span>
                <div class="w-7 h-7 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-truck-moving"></i>
                </div>
            </div>
            <div class="mt-1.5 flex items-baseline gap-1.5">
                <span class="text-xl sm:text-2xl font-extrabold font-num text-white"><?= number_format($totalMiru, 1) ?></span>
                <span class="text-[11px] text-slate-400 font-semibold">Jam</span>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                <span>Jarak: <strong class="text-slate-200 font-mono"><?= $fmtKm($totalDistance) ?> KM</strong></span>
                <span class="font-mono text-blue-400 font-bold px-1.5 py-0.2 rounded bg-blue-500/10 border border-blue-500/20"><?= $miruShare ?>%</span>
            </div>
        </div>

        <!-- Card 4: Total Downtime (Strict Rule: Hitam jika 0, Merah jika >0) -->
        <div class="dr-surface-card p-3 sm:p-3.5 rounded-xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Downtime</span>
                <div class="w-7 h-7 rounded-lg bg-rose-500/10 text-rose-400 border border-rose-500/20 flex items-center justify-center text-[11px]">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="mt-1.5 flex items-baseline gap-1.5">
                <span class="text-xl sm:text-2xl font-extrabold font-num <?= $grandTotalDt > 0 ? 'text-rose-400' : 'text-white' ?>"><?= number_format($grandTotalDt, 1) ?></span>
                <span class="text-[11px] text-slate-400 font-semibold">Jam</span>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                <span>Akumulasi NPT</span>
                <span class="font-mono <?= $grandTotalDt > 0 ? 'text-rose-400 bg-rose-500/10 border-rose-500/20' : 'text-slate-400 bg-slate-800 border-slate-700' ?> font-bold px-1.5 py-0.2 rounded border"><?= $dtShare ?>%</span>
            </div>
        </div>

        <!-- Card 5: Nilai Kontrak ODR -->
        <div class="dr-surface-card p-3 sm:p-3.5 rounded-xl flex flex-col justify-between col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tarif ODR Kontrak</span>
                <div class="flex items-center gap-1">
                    <button type="button" onclick="openEditOdrModal()" class="px-1.5 py-0.5 rounded-md bg-blue-500/15 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/30 flex items-center gap-1 text-[10px] font-bold transition cursor-pointer" title="Ubah Nilai Tarif ODR Armada">
                        <i class="fa-solid fa-pen-to-square text-[9px]"></i>
                        <span>Ubah</span>
                    </button>
                    <div class="w-7 h-7 rounded-lg bg-white/[0.05] text-slate-300 border border-slate-700 flex items-center justify-center text-[11px]">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>
            <div class="mt-1.5 flex items-baseline gap-1 cursor-pointer group" onclick="openEditOdrModal()" title="Klik untuk ubah Tarif ODR Armada">
                <span class="text-[11px] text-slate-400 font-bold group-hover:text-blue-400 transition">Rp</span>
                <span class="text-lg sm:text-xl font-extrabold font-num text-white group-hover:text-blue-400 transition"><?= number_format($odr, 0, ',', '.') ?></span>
                <i class="fa-solid fa-pencil text-[9px] text-slate-500 group-hover:text-blue-400 opacity-0 group-hover:opacity-100 transition ml-0.5"></i>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-400">
                <span>Operating Day Rate</span>
                <span class="text-[10px] font-mono font-bold px-1.5 py-0.2 rounded bg-white/[0.04] border border-slate-700 text-slate-300">24 Jam</span>
            </div>
        </div>
    </div>

    <!-- ═══ 3. PANEL FILTER & NAVIGASI PERIODE (ZERO HORIZONTAL SCROLL) ══════ -->
    <style>
        .font-num,
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        .dr-surface-card {
            background-color: var(--card);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }
        .dr-surface-card:hover {
            border-color: var(--border-strong);
        }
        .dr-toolbar-card {
            background-color: var(--card);
            border: 1px solid var(--border-strong);
            box-shadow: var(--shadow-sm);
        }
        .dr-senior-select,
        .dr-senior-input {
            width: 100%;
            height: 38px;
            padding: 0 11px;
            border-radius: 9px;
            background-color: var(--background);
            border: 1px solid var(--border-strong) !important;
            color: var(--foreground) !important;
            font-size: 13px;
            font-weight: 700;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }
        .dr-senior-select:hover,
        .dr-senior-input:hover {
            border-color: #3b82f6 !important;
        }
        .dr-senior-select:focus,
        .dr-senior-input:focus {
            outline: none;
            border-color: #2563eb !important;
            box-shadow: 0 0 0 2.5px rgba(37, 99, 235, 0.15) !important;
        }
        .dr-month-step-btn {
            height: 38px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border-radius: 9px;
            background-color: var(--background);
            border: 1px solid var(--border-strong);
            color: var(--foreground);
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
            transition: all 150ms ease;
            cursor: pointer;
            text-decoration: none;
        }
        .dr-month-step-btn:hover {
            border-color: #2563eb;
            background-color: rgba(37, 99, 235, 0.08);
            color: #2563eb;
        }
        /* Filter Chips */
        .dr-chip-btn {
            padding: 6px 12px;
            border-radius: 9px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: var(--background);
            border: 1px solid var(--border-strong);
            color: var(--muted-foreground);
            transition: all 150ms ease;
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }
        .dr-chip-btn:hover {
            color: var(--foreground);
            border-color: var(--muted-foreground);
        }
        .dr-chip-btn.active-all {
            background-color: var(--foreground) !important;
            color: var(--background) !important;
            border-color: var(--foreground) !important;
        }
        .dr-chip-btn.active-all span.chip-badge {
            background-color: rgba(128, 128, 128, 0.25) !important;
            color: var(--background) !important;
        }
        .dr-chip-btn.active-completed {
            background-color: #059669 !important;
            color: #ffffff !important;
            border-color: #047857 !important;
        }
        .dr-chip-btn.active-completed span.chip-badge {
            background-color: rgba(255, 255, 255, 0.25) !important;
            color: #ffffff !important;
        }
        .dr-chip-btn.active-progress {
            background-color: #d97706 !important;
            color: #ffffff !important;
            border-color: #b45309 !important;
        }
        .dr-chip-btn.active-progress span.chip-badge {
            background-color: rgba(255, 255, 255, 0.25) !important;
            color: #ffffff !important;
        }
        /* Export Button */
        .dr-export-action {
            height: 38px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            background-color: #059669;
            border: 1px solid #047857;
            color: #ffffff !important;
            transition: all 150ms ease;
        }
        .dr-export-action:hover {
            background-color: #047857;
        }
    </style>

    <div class="dr-toolbar-card p-3.5 sm:p-4 rounded-xl space-y-3">
        <?php
            $bulanList = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $prevBulan = $bulan > 1 ? $bulan - 1 : 12;
            $prevTahun = $bulan > 1 ? $tahun : $tahun - 1;
            $nextBulan = $bulan < 12 ? $bulan + 1 : 1;
            $nextTahun = $bulan < 12 ? $tahun : $tahun + 1;
        ?>

        <!-- BARIS 1: PILIH RIG, BULAN (DENGAN TOMBOL BULAN LALU/DEPAN), TAHUN & DOWNLOAD EXCEL -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 sm:gap-3 items-end">

            <!-- 1. Pilih Unit Rig (4 Kolom) -->
            <div class="md:col-span-4">
                <label for="selectRig" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-oil-well text-amber-500"></i>
                    <span>1. Pilih Unit Rig</span>
                </label>
                <select id="selectRig" onchange="navigateGrid()" class="dr-senior-select cursor-pointer">
                    <?php foreach ($allRigs as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= $r['id'] == $rigId ? 'selected' : '' ?>>
                            <?= esc($r['kode']) ?> — <?= esc($r['nama_rig']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 2. Pilih Bulan Operasi + Tombol Ganti Bulan Cepat (4 Kolom) -->
            <div class="md:col-span-4">
                <label for="selectBulan" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1 flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar-check text-blue-500"></i>
                    <span>2. Pilih Bulan Operasi</span>
                </label>
                <div class="flex items-center gap-1.5">
                    <a href="<?= base_url("daily-report/{$rigId}/{$prevBulan}/{$prevTahun}") ?>" 
                       class="dr-month-step-btn" title="Pindah ke Bulan <?= $bulanList[$prevBulan] ?? '' ?> <?= $prevTahun ?>">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        <span class="hidden sm:inline"><?= substr($bulanList[$prevBulan] ?? '', 0, 3) ?></span>
                    </a>
                    <select id="selectBulan" onchange="navigateGrid()" class="dr-senior-select cursor-pointer flex-1">
                        <?php foreach ($bulanList as $num => $nama): ?>
                            <option value="<?= $num ?>" <?= $bulan == $num ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                    <a href="<?= base_url("daily-report/{$rigId}/{$nextBulan}/{$nextTahun}") ?>" 
                       class="dr-month-step-btn" title="Pindah ke Bulan <?= $bulanList[$nextBulan] ?? '' ?> <?= $nextTahun ?>">
                        <span class="hidden sm:inline"><?= substr($bulanList[$nextBulan] ?? '', 0, 3) ?></span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- 3. Pilih Tahun (2 Kolom) -->
            <div class="md:col-span-2">
                <label for="selectTahun" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-calendar-days text-sky-500"></i>
                    <span>3. Tahun</span>
                </label>
                <select id="selectTahun" onchange="navigateGrid()" class="dr-senior-select cursor-pointer font-mono">
                    <?php for ($y = 2024; $y <= 2028; $y++): ?>
                        <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <!-- 4. Tombol Download Excel (2 Kolom) -->
            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                    <span>4. Unduh Laporan</span>
                </label>
                <button type="button" onclick="openExportModal()"
                   class="dr-export-action w-full px-3 text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer shadow-md" title="Buka Menu Pilihan Download Excel">
                    <i class="fa-solid fa-file-excel text-sm"></i>
                    <span>Download Excel</span>
                </button>
            </div>
        </div>

        <!-- BARIS 2: PENCARIAN SUMUR & FILTER STATUS (ZERO HORIZONTAL SCROLL) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pt-3 border-t border-slate-700/50">
            <!-- Pencarian Cepat -->
            <div class="relative flex-1 max-w-md">
                <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="searchWellInput" onkeyup="filterWellsTable()" 
                       placeholder="Cari nomor sumur atau nama lokasi (contoh: PH 155, 5T-52B)..." 
                       class="dr-senior-input pl-8 pr-7 !font-medium !text-xs">
                <button type="button" onclick="clearSearch()" id="btnClearSearch"
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-[11px] px-1.5 py-0.5 rounded-md hidden" title="Hapus pencarian (Esc)">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Status Quick Filter Chips -->
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" onclick="setStatusFilter('ALL')" id="btnFilter_ALL" class="dr-chip-btn active-all" title="Tampilkan Semua Sumur">
                    <span>Semua Sumur</span>
                    <span class="chip-badge px-2 py-0.5 rounded-full bg-black/25 text-xs font-mono font-black" id="badgeCount_ALL"><?= count($reports) ?></span>
                </button>
                <button type="button" onclick="setStatusFilter('COMPLETED')" id="btnFilter_COMPLETED" class="dr-chip-btn" title="Hanya Sumur yang Sudah Selesai">
                    <i class="fa-solid fa-circle-check text-xs text-emerald-500"></i>
                    <span>Selesai</span>
                    <span class="chip-badge px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-mono font-black"><?= $completedCount ?></span>
                </button>
                <button type="button" onclick="setStatusFilter('PROGRESS')" id="btnFilter_PROGRESS" class="dr-chip-btn" title="Sumur yang Sedang Dikerjakan">
                    <i class="fa-solid fa-spinner text-xs text-amber-500"></i>
                    <span>Berjalan</span>
                    <span class="chip-badge px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400 text-xs font-mono font-black"><?= $progressCount ?></span>
                </button>
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════════════════════ -->
    <!-- 4. DAFTAR PEKERJAAN SUMUR (WELL JOB) — CARD MINIMALIS & ZERO HORIZONTAL SCROLL -->
    <!-- ════════════════════════════════════════════════════════════════════════ -->
    <div id="wellCardsContainer" class="space-y-4">
        <?php if (!empty($reports)): ?>
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4" id="cardsGrid">
            <?php foreach ($reports as $rep): 
                $dt = $dtDetails[$rep['id']] ?? [];
                $logs = $dailyLogs[$rep['id']] ?? [];
                $stCardUpper = strtoupper(trim((string)($rep['status_job'] ?? '')));
                $isComp = ($stCardUpper === 'JOB COMPLETED');
                $isSuspendCard = ($stCardUpper === 'JOB SUSPEND');
                $isYearlyCard  = ($stCardUpper === 'YEARLY MAINTENANCE');
                $cardStatusKey = $isComp ? 'COMPLETED' : ($isYearlyCard ? 'YEARLY' : ($isSuspendCard ? 'SUSPEND' : 'PROGRESS'));

                $wOps = (float)($rep['ops_jam'] ?? 0);
                $wMiru = (float)($rep['miru_jam'] ?? 0);
                $wUnpaid = (float)($dt[1] ?? 0) + (float)($dt[2] ?? 0);
                $wSbwc = 0.0;
                foreach ($kategoriList as $k) {
                    if ($k['tipe'] === 'SBWC') {
                        $wSbwc += (float)($dt[$k['id']] ?? 0);
                    }
                }
                if (!empty($logs) && ($wSbwc + $wUnpaid) == 0) {
                    foreach ($logs as $lgRow) {
                        $wUnpaid += (float)($lgRow['dt_rig'] ?? 0) + (float)($lgRow['dt_tool'] ?? 0);
                        $wSbwc   += (float)($lgRow['dt_rain'] ?? 0) + (float)($lgRow['dt_dry_road'] ?? 0)
                                  + (float)($lgRow['dt_dry_pad'] ?? 0) + (float)($lgRow['dt_phr_op'] ?? 0)
                                  + (float)($lgRow['dt_trans'] ?? 0) + (float)($lgRow['dt_ce_pe'] ?? 0)
                                  + (float)($lgRow['dt_3rd_party'] ?? 0) + (float)($lgRow['dt_daylight'] ?? 0)
                                  + (float)($lgRow['dt_phr_well'] ?? 0) + (float)($lgRow['dt_foam'] ?? 0)
                                  + (float)($lgRow['dt_shutdown'] ?? 0);
                    }
                }
                $wDt = ($wSbwc + $wUnpaid) > 0 ? ($wSbwc + $wUnpaid) : (float)($rep['total_dt'] ?? 0);
                $wTotal = (float)($rep['total_jam'] ?? 0) > 0 ? (float)$rep['total_jam'] : ($wOps + $wMiru + $wDt);
                $wOpsPct = $wTotal > 0 ? round(($wOps / $wTotal) * 100) : 0;

                // RAU Efisiensi Operasional (Target >= 90%)
                $totalOperasional = $wOps + $wMiru;
                $rauPct = $wTotal > 0 ? round(($totalOperasional / $wTotal) * 100, 1) : 100.0;
                $rauPass = ($rauPct >= 90.0);

                // ─── DATA MODAL DETAIL: KALKULASI PER-WELL ───────────────────
                // Split SBWC-75% vs SBWC-65% dari dtDetails + kategoriList
                $sbwc75Jam = 0.0; $sbwc65Jam = 0.0;
                $shutdownJam = 0.0;
                foreach ($kategoriList as $k) {
                    $jamKat = (float)($dt[$k['id']] ?? 0);
                    if ($k['tipe'] === 'SBWC') {
                        if (in_array((int)$k['id'], [3, 4], true)
                            || stripos($k['nama'], 'rain') !== false
                            || stripos($k['nama'], 'dry road') !== false) {
                            $sbwc75Jam += $jamKat;
                        } else {
                            $sbwc65Jam += $jamKat;
                        }
                    }
                }
                // Fallback dari log rows jika dtDetails kosong untuk SBWC-split
                if (!empty($logs) && ($sbwc75Jam + $sbwc65Jam) == 0 && $wSbwc > 0) {
                    foreach ($logs as $lgRow) {
                        $sbwc75Jam += (float)($lgRow['dt_rain'] ?? 0) + (float)($lgRow['dt_dry_road'] ?? 0);
                        $sbwc65Jam += (float)($lgRow['dt_dry_pad'] ?? 0) + (float)($lgRow['dt_phr_op'] ?? 0)
                                    + (float)($lgRow['dt_trans'] ?? 0)   + (float)($lgRow['dt_ce_pe'] ?? 0)
                                    + (float)($lgRow['dt_3rd_party'] ?? 0) + (float)($lgRow['dt_daylight'] ?? 0)
                                    + (float)($lgRow['dt_phr_well'] ?? 0) + (float)($lgRow['dt_foam'] ?? 0);
                    }
                }
                // Shutdown jam dari log rows
                foreach ($logs as $lgRow) {
                    $shutdownJam += (float)($lgRow['dt_shutdown'] ?? 0);
                }
                // Rate per jam
                $mdlRateOps   = (float)($rateOps  ?? ($odr > 0 ? $odr / 24.0 : 0));
                $mdlRateMiru  = (float)($rateMiru ?? $mdlRateOps * 0.75);
                $mdlRateSbwc75 = $mdlRateOps * 0.75;
                $mdlRateSbwc65 = $mdlRateOps * 0.65;
                // Revenue per kategori
                $revOps    = $wOps     * $mdlRateOps;
                $revMiru   = $wMiru    * $mdlRateMiru;
                $revSbwc75 = $sbwc75Jam * $mdlRateSbwc75;
                $revSbwc65 = $sbwc65Jam * $mdlRateSbwc65;
                $revActual = (int)round($revOps + $revMiru + $revSbwc75 + $revSbwc65);
                // Incentive target per-well
                $cleanRigCode   = strtoupper(str_replace([' ', '-', '#'], '', (string)($rig['kode'] ?? '')));
                $mdlTarget94    = ['BMS10','BMS11','BMS15','BMS17','BMS18','BMS19','BMS20','BMS21'];
                $mdlTargetRatio = in_array($cleanRigCode, $mdlTarget94, true) ? 0.94 : 0.92;
                $revTarget = (int)round($odr * ($wTotal / 24.0) * $mdlTargetRatio);
                // RAU 3-pilar per-well (schedule_mtc pakai 0 — tidak tersedia di grid context)
                $wellRel  = $wTotal > 0 ? max(0.0, min(1.0, ($wTotal - $wUnpaid) / $wTotal)) : 1.0;
                $wellAvail= $wTotal > 0 ? max(0.0, min(1.0, ($wTotal - $wUnpaid) / $wTotal)) : 1.0; // mtc=0
                $wellUtil = $wTotal > 0 ? min(1.0, ($wOps + $wMiru) / $wTotal) : 0.0;
                // Timeline remarks
                $mdlTimeline = array_map(fn($lg) => [
                    'tanggal'          => $lg['tanggal'] ?? '',
                    'remark_npt'       => $lg['remark_npt'] ?? '',
                    'remark_unpaid'    => $lg['remark_unpaid'] ?? '',
                    'file_report'      => $lg['file_report'] ?? '',
                    'file_report_name' => $lg['file_report_name'] ?? '',
                    'miru_jam'         => (float)($lg['miru_jam'] ?? 0),
                    'ops_jam'          => (float)($lg['ops_jam'] ?? 0),
                    'total_dt'         => (float)($lg['total_dt'] ?? 0),
                    'log_id'           => (int)($lg['id'] ?? 0),
                ], $logs);
                // Encode ke JSON untuk JS
                $mdlData = [
                    'rep_id'         => (int)$rep['id'],
                    'no_well'        => $rep['no_well'],
                    'nama_lokasi'    => $rep['nama_lokasi'] ?? '',
                    'job_well'       => $rep['job_well'] ?? '',
                    'status_job'     => $rep['status_job'],
                    'tanggal_mulai'  => $rep['tanggal_mulai'] ? date('d/m/Y', strtotime($rep['tanggal_mulai'])) : '-',
                    'tanggal_selesai'=> $rep['tanggal_selesai'] ? date('d/m/Y', strtotime($rep['tanggal_selesai'])) : '-',
                    'jarak'          => (float)$rep['jarak'],
                    'ops_jam'        => $wOps,
                    'miru_jam'       => $wMiru,
                    'sbwc75_jam'     => $sbwc75Jam,
                    'sbwc65_jam'     => $sbwc65Jam,
                    'sbwc_jam'       => $wSbwc,
                    'unpaid_jam'     => $wUnpaid,
                    'shutdown_jam'   => $shutdownJam,
                    'total_jam'      => $wTotal,
                    'rau_pct'        => round($rauPct, 1),
                    'reliability'    => round($wellRel  * 100, 2),
                    'availability'   => round($wellAvail * 100, 2),
                    'utilization'    => round($wellUtil  * 100, 2),
                    'target_ratio'   => round($mdlTargetRatio * 100, 1),
                    'odr'            => $odr,
                    'rate_ops'       => $mdlRateOps,
                    'rate_miru'      => $mdlRateMiru,
                    'rate_sbwc75'    => $mdlRateSbwc75,
                    'rate_sbwc65'    => $mdlRateSbwc65,
                    'rev_ops'        => (int)round($revOps),
                    'rev_miru'       => (int)round($revMiru),
                    'rev_sbwc75'     => (int)round($revSbwc75),
                    'rev_sbwc65'     => (int)round($revSbwc65),
                    'rev_actual'     => $revActual,
                    'rev_target'     => $revTarget,
                    'remark'         => $rep['remark'] ?? '',
                    'timeline'       => $mdlTimeline,
                    'edit_url'       => base_url('daily-report/edit/' . $rep['id']),
                    'log_url'        => base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$rep['id']}"),
                ];
                $mdlJson = htmlspecialchars(json_encode($mdlData, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_TAG), ENT_QUOTES, 'UTF-8');
                // ──────────────────────────────────────────────────────────────

                $targetLogUrl = base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$rep['id']}");
            ?>
            <div class="dr-surface-card p-4 sm:p-5 rounded-2xl space-y-3.5 hover:border-blue-500/50 hover:shadow-lg transition-all duration-200 well-card-item cursor-pointer"
                 data-status="<?= $cardStatusKey ?>"
                 data-wellname="<?= strtolower(esc($rep['nama_lokasi'] ?? '')) ?> <?= strtolower(esc($rep['job_well'] ?? '')) ?>"
                 onclick="handleWellCardClick(event, '<?= $targetLogUrl ?>')">

                <!-- 1. BARIS ATAS CARD: IDENTITAS WELL, JADWAL & BADGE STATUS -->
                <div class="flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2 py-0.5 rounded-lg bg-blue-600/15 text-blue-500 dark:text-blue-400 text-xs font-mono font-extrabold border border-blue-500/30">
                                WELL #<?= $rep['no_well'] ?>
                            </span>
                            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium flex items-center gap-1">
                                <i class="fa-solid fa-route text-sky-500"></i>
                                <strong class="text-slate-700 dark:text-slate-300 font-mono"><?= $fmtKm($rep['jarak']) ?> KM</strong>
                            </span>
                            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium flex items-center gap-1">
                                <i class="fa-regular fa-calendar text-slate-400"></i>
                                <?= $rep['tanggal_mulai'] ? date('d/m/Y', strtotime($rep['tanggal_mulai'])) : '-' ?> – <?= $rep['tanggal_selesai'] ? date('d/m/Y', strtotime($rep['tanggal_selesai'])) : '-' ?>
                            </span>
                        </div>
                        <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white truncate" title="<?= esc($rep['nama_lokasi'] ?? 'Lokasi Sumur') ?>">
                            <?= esc($rep['nama_lokasi'] ?? 'Lokasi Sumur') ?>
                            <?php if (!empty($rep['job_well']) && $rep['job_well'] !== $rep['nama_lokasi']): ?>
                                <span class="text-xs font-normal text-slate-500 dark:text-slate-400">(<?= esc($rep['job_well']) ?>)</span>
                            <?php endif; ?>
                        </h3>
                    </div>

                    <div class="flex flex-col items-end gap-1.5 shrink-0">
                        <span class="px-2.5 py-1 rounded-full text-[10.5px] font-black uppercase <?= $isYearlyCard ? 'bg-purple-500/15 text-purple-500 dark:text-purple-400 border border-purple-500/30' : ($isComp ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30' : ($isSuspendCard ? 'bg-rose-500/15 text-rose-500 dark:text-rose-400 border border-rose-500/30' : 'bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30')) ?>">
                            <?= $isYearlyCard ? '<i class="fa-solid fa-screwdriver-wrench mr-1 text-[9px]"></i>YEARLY MTC' : ($isComp ? '<i class="fa-solid fa-circle-check mr-1 text-[9px]"></i>SELESAI' : ($isSuspendCard ? '<i class="fa-solid fa-pause mr-1 text-[9px]"></i>SUSPEND' : '<i class="fa-solid fa-spinner mr-1 text-[9px] animate-spin"></i>BERJALAN')) ?>
                        </span>
                        <div class="flex items-center gap-1.5">
                            <a href="<?= base_url('daily-report/edit/' . $rep['id']) ?>" 
                               onclick="event.stopPropagation()"
                               class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-slate-700 text-[11px] font-bold transition flex items-center gap-1"
                               title="Edit Data Master Sumur">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                <span>Edit</span>
                            </a>
                            <a href="<?= $targetLogUrl ?>" 
                               onclick="event.stopPropagation()"
                               class="px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-[11px] font-extrabold shadow-sm transition flex items-center gap-1.5"
                               title="Input atau kelola log harian 24 jam untuk sumur ini">
                                <i class="fa-solid fa-clipboard-check text-[11px]"></i>
                                <span>Input / Kelola Log</span>
                            </a>
                            <button type="button"
                                data-detail="<?= $mdlJson ?>"
                                onclick="event.stopPropagation(); openWellDetailModal(this.dataset.detail)"
                                class="px-2.5 py-1 rounded-lg bg-indigo-600/15 hover:bg-indigo-600 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-300 hover:text-white border border-indigo-500/30 text-[11px] font-bold transition flex items-center gap-1 shadow-sm"
                                title="Lihat Detail Kinerja RAU &amp; Revenue Sumur Ini">
                                <i class="fa-solid fa-chart-pie text-[10px]"></i>
                                <span>Detail</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2. BARIS TENGAH CARD: GRID 4 MINI-METRIK SEJAJAR (TABULAR-NUMS, LEGA & SENIOR-PROOF) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200 dark:border-slate-800/80">
                    <!-- 1. Jam OPS -->
                    <div class="p-2 rounded-lg bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex flex-col justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Jam OPS</span>
                        <div class="mt-1 flex items-baseline gap-1">
                            <span class="text-base sm:text-lg font-extrabold tabular-nums text-slate-900 dark:text-white"><?= number_format($wOps, 2) ?></span>
                            <span class="text-[10px] text-slate-400 font-semibold">Jam</span>
                        </div>
                        <span class="text-[9.5px] font-mono text-emerald-600 dark:text-emerald-400 font-bold mt-0.5"><?= $wOpsPct ?>% Porsi</span>
                    </div>

                    <!-- 2. Jam MIRU -->
                    <div class="p-2 rounded-lg bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex flex-col justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Jam MIRU</span>
                        <div class="mt-1 flex items-baseline gap-1">
                            <span class="text-base sm:text-lg font-extrabold tabular-nums text-slate-900 dark:text-white"><?= number_format($wMiru, 2) ?></span>
                            <span class="text-[10px] text-slate-400 font-semibold">Jam</span>
                        </div>
                        <span class="text-[9.5px] font-mono text-sky-600 dark:text-sky-400 font-bold mt-0.5"><?= $wTotal > 0 ? round(($wMiru / $wTotal)*100) : 0 ?>% Moving</span>
                    </div>

                    <!-- 3. Total Downtime (Strict Rule: Hitam jika 0, Merah jika >0) -->
                    <div class="p-2 rounded-lg bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex flex-col justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Downtime</span>
                        <div class="mt-1 flex items-baseline gap-1">
                            <span class="text-base sm:text-lg font-extrabold tabular-nums <?= $wDt > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-white' ?>"><?= number_format($wDt, 2) ?></span>
                            <span class="text-[10px] text-slate-400 font-semibold">Jam</span>
                        </div>
                        <span class="text-[9.5px] text-slate-500 dark:text-slate-400 truncate mt-0.5">
                            SBWC: <?= number_format($wSbwc, 1) ?>h · UNP: <?= number_format($wUnpaid, 1) ?>h
                        </span>
                    </div>

                    <!-- 4. Indeks RAU / Efisiensi (Strict Rule: Hijau jika >= Target, Merah jika < Target) -->
                    <div class="p-2 rounded-lg bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex flex-col justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Indeks RAU</span>
                        <div class="mt-1 flex items-baseline gap-1">
                            <span class="text-base sm:text-lg font-extrabold tabular-nums <?= $rauPass ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' ?>"><?= number_format($rauPct, 1) ?>%</span>
                        </div>
                        <span class="text-[9.5px] font-mono <?= $rauPass ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500' ?> font-bold mt-0.5">
                            Target ≥ 90% <?= $rauPass ? '✓' : '✗' ?>
                        </span>
                    </div>
                </div>

                <!-- 3. PROGRESS BAR TIPIS DISTRIBUSI JAM OPERASIONAL -->
                <div class="w-full bg-slate-200 dark:bg-slate-950 rounded-full h-1.5 overflow-hidden flex border border-slate-200 dark:border-slate-800">
                    <div class="bg-sky-500 h-full" style="width: <?= $wTotal > 0 ? round(($wMiru / $wTotal)*100) : 0 ?>%" title="MIRU: <?= number_format($wMiru, 2) ?>h"></div>
                    <div class="bg-emerald-500 h-full" style="width: <?= $wOpsPct ?>%" title="OPS: <?= number_format($wOps, 2) ?>h"></div>
                    <div class="bg-amber-500 h-full" style="width: <?= $wTotal > 0 ? round(($wSbwc / $wTotal)*100) : 0 ?>%" title="SBWC: <?= number_format($wSbwc, 2) ?>h"></div>
                    <div class="bg-rose-500 h-full" style="width: <?= $wTotal > 0 ? round(($wUnpaid / $wTotal)*100) : 0 ?>%" title="UNPAID: <?= number_format($wUnpaid, 2) ?>h"></div>
                </div>

                <!-- 4. BARIS BAWAH CARD: DERETAN PILL TANGGAL OPERASI & FILE REPORT -->
                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-2">
                    <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 font-bold">
                        <span class="flex items-center gap-1.5">
                            <i class="fa-solid fa-calendar-days text-sky-500"></i>
                            <span>Tanggal Operasi Tercatat (<?= count($logs) ?> Hari)</span>
                        </span>
                        <span class="text-[11px] text-slate-400 font-normal">Klik tanggal untuk edit log harian</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5" onclick="event.stopPropagation()">
                        <?php if (!empty($logs)): ?>
                            <?php foreach ($logs as $lg): 
                                $hasFile = !empty($lg['file_report']);
                                $totHrs = (float)($lg['ops_jam'] ?? 0) + (float)($lg['miru_jam'] ?? 0);
                                $dtHrs = (float)($lg['total_dt'] ?? 0);
                                $dStr = date('d M', strtotime($lg['tanggal']));
                                $isoDate = $lg['tanggal'];
                            ?>
                            <a href="<?= base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$rep['id']}&date={$isoDate}") ?>"
                               class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-blue-50 dark:bg-slate-800/80 dark:hover:bg-blue-900/30 border border-slate-200 dark:border-slate-700 hover:border-blue-400 text-slate-700 dark:text-slate-200 text-xs font-semibold transition group shadow-sm"
                               title="Tanggal <?= $isoDate ?> • Total Jam: <?= number_format($totHrs, 1) ?>h • Downtime: <?= number_format($dtHrs, 1) ?>h <?= $hasFile ? '• Dokumen Terlampir' : '• Belum Ada Dokumen' ?>">
                                <span class="font-mono text-[11px] font-bold"><?= $dStr ?></span>
                                <?php if ($hasFile): ?>
                                    <i class="fa-solid fa-file-circle-check text-emerald-500 text-[11px]" title="File laporan harian terunggah: <?= esc($lg['file_report_name'] ?? '') ?>"></i>
                                <?php else: ?>
                                    <i class="fa-regular fa-file text-slate-400 text-[10px]" title="Belum upload berkas laporan"></i>
                                <?php endif; ?>
                            </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <a href="<?= $targetLogUrl ?>"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-sky-50 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-800 text-sky-600 dark:text-sky-300 text-xs font-bold hover:bg-sky-100 transition">
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Mulai Catat Log Hari Pertama</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <!-- 5. PANEL RINGKASAN AKUMULASI BULAN BERJALAN (SENIOR-PROOF & EXECUTIVE) -->
        <!-- ═══════════════════════════════════════════════════════════════════ -->
        <?php
            // Hitung akumulasi bulanan dari data yang tersedia
            $mSbwc75 = 0.0;
            $mSbwc65 = 0.0;
            $mUnpaid = (float)($footerKatTotals[1] ?? 0) + (float)($footerKatTotals[2] ?? 0);
            $mShutdown = 0.0;

            foreach ($kategoriList as $k) {
                $jamKat = (float)($footerKatTotals[$k['id']] ?? 0);
                if ($k['tipe'] === 'SBWC') {
                    if (in_array((int)$k['id'], [3, 4], true)
                        || stripos($k['nama'], 'rain') !== false
                        || stripos($k['nama'], 'dry road') !== false) {
                        $mSbwc75 += $jamKat;
                    } else {
                        $mSbwc65 += $jamKat;
                    }
                }
            }

            // Fallback shutdown dari dailyLogs
            foreach ($dailyLogs as $wLogs) {
                foreach ($wLogs as $lg) {
                    $mShutdown += (float)($lg['dt_shutdown'] ?? 0);
                }
            }

            $mRateOps    = (float)($rateOps ?? ($odr > 0 ? $odr / 24.0 : 0));
            $mRateMiru   = (float)($rateMiru ?? $mRateOps * 0.75);
            $mRateSbwc75 = $mRateOps * 0.75;
            $mRateSbwc65 = $mRateOps * 0.65;

            $mRevOps    = (float)$totalOps * $mRateOps;
            $mRevMiru   = (float)$totalMiru * $mRateMiru;
            $mRevSbwc75 = $mSbwc75 * $mRateSbwc75;
            $mRevSbwc65 = $mSbwc65 * $mRateSbwc65;
            $mRevActual = (int)round($mRevOps + $mRevMiru + $mRevSbwc75 + $mRevSbwc65);

            $cleanRigCode = strtoupper(str_replace([' ', '-', '#'], '', (string)($rig['kode'] ?? '')));
            $mdlTarget94  = ['BMS10','BMS11','BMS15','BMS17','BMS18','BMS19','BMS20','BMS21'];
            $mTargetRatio = in_array($cleanRigCode, $mdlTarget94, true) ? 0.94 : 0.92;
            $mRevTarget   = (int)round($odr * ($totalHoursAll / 24.0) * $mTargetRatio);
            $mRevPct      = $mRevTarget > 0 ? round(($mRevActual / $mRevTarget) * 100, 1) : 0;
            $mRevPass     = ($mRevPct >= 100.0);

            // RAU 3-Pilar Bulanan
            $mRel  = $totalHoursAll > 0 ? max(0.0, min(1.0, ($totalHoursAll - $mUnpaid) / $totalHoursAll)) : 1.0;
            $mAvail= $totalHoursAll > 0 ? max(0.0, min(1.0, ($totalHoursAll - $mUnpaid) / $totalHoursAll)) : 1.0;
            $mUtil = $totalHoursAll > 0 ? min(1.0, ((float)$totalOps + (float)$totalMiru) / $totalHoursAll) : 0.0;
            $mRauPct = $totalHoursAll > 0 ? round((((float)$totalOps + (float)$totalMiru) / $totalHoursAll) * 100, 1) : 0.0;

            // Kumpulkan seluruh log sebulan untuk timeline akumulasi
            $allLogsMonth = [];
            foreach ($dailyLogs as $wLogs) {
                foreach ($wLogs as $lg) {
                    $allLogsMonth[] = [
                        'tanggal'          => $lg['tanggal'] ?? '',
                        'remark_npt'       => $lg['remark_npt'] ?? '',
                        'remark_unpaid'    => $lg['remark_unpaid'] ?? '',
                        'file_report'      => $lg['file_report'] ?? '',
                        'file_report_name' => $lg['file_report_name'] ?? '',
                        'miru_jam'         => (float)($lg['miru_jam'] ?? 0),
                        'ops_jam'          => (float)($lg['ops_jam'] ?? 0),
                        'total_dt'         => (float)($lg['total_dt'] ?? 0),
                        'log_id'           => (int)($lg['id'] ?? 0),
                    ];
                }
            }

            $monthlyModalData = [
                'rep_id'         => 0,
                'no_well'        => 'AKUMULASI BULAN',
                'nama_lokasi'    => 'Seluruh Armada Rig ' . ($rig['kode'] ?? '') . ' (' . $wellJobCount . ' Well Jobs)',
                'job_well'       => $completedCount . ' Selesai · ' . $progressCount . ' Berjalan',
                'status_job'     => 'MONTHLY SUMMARY',
                'tanggal_mulai'  => '01/' . sprintf('%02d', $bulan) . '/' . $tahun,
                'tanggal_selesai'=> date('t', strtotime("{$tahun}-{$bulan}-01")) . '/' . sprintf('%02d', $bulan) . '/' . $tahun,
                'jarak'          => (float)$totalDistance,
                'ops_jam'        => (float)$totalOps,
                'miru_jam'       => (float)$totalMiru,
                'sbwc75_jam'     => $mSbwc75,
                'sbwc65_jam'     => $mSbwc65,
                'sbwc_jam'       => (float)($grandTotalDt - $mUnpaid),
                'unpaid_jam'     => $mUnpaid,
                'shutdown_jam'   => $mShutdown,
                'total_jam'      => $totalHoursAll,
                'rau_pct'        => $mRauPct,
                'reliability'    => round($mRel * 100, 2),
                'availability'   => round($mAvail * 100, 2),
                'utilization'    => round($mUtil * 100, 2),
                'target_ratio'   => round($mTargetRatio * 100, 1),
                'odr'            => $odr,
                'rate_ops'       => $mRateOps,
                'rate_miru'      => $mRateMiru,
                'rate_sbwc75'    => $mRateSbwc75,
                'rate_sbwc65'    => $mRateSbwc65,
                'rev_ops'        => (int)round($mRevOps),
                'rev_miru'       => (int)round($mRevMiru),
                'rev_sbwc75'     => (int)round($mRevSbwc75),
                'rev_sbwc65'     => (int)round($mRevSbwc65),
                'rev_actual'     => $mRevActual,
                'rev_target'     => $mRevTarget,
                'remark'         => 'Akumulasi bulanan seluruh pekerjaan sumur Rig ' . ($rig['kode'] ?? ''),
                'timeline'       => $allLogsMonth,
                'edit_url'       => base_url('monthly-report'),
                'log_url'        => base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"),
            ];
            $monthlyJson = htmlspecialchars(json_encode($monthlyModalData, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_TAG), ENT_QUOTES, 'UTF-8');
        ?>

        <div class="dr-surface-card p-4 sm:p-5 rounded-2xl border border-slate-700/80 bg-gradient-to-br from-slate-900/90 via-slate-900 to-slate-950 shadow-xl space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3.5 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/15 text-indigo-400 border border-indigo-500/30 flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-indigo-400">
                                Ringkasan Akumulasi Bulan Berjalan
                            </span>
                            <span class="px-2 py-0.2 rounded text-[10px] font-mono font-bold bg-white/[0.06] text-slate-300 border border-white/10">
                                <?= $bulanList[$bulan] ?> <?= $tahun ?>
                            </span>
                        </div>
                        <h4 class="text-base sm:text-lg font-black text-white tracking-tight">
                            Total Kinerja & Revenue Rig <?= esc($rig['kode']) ?>
                        </h4>
                    </div>
                </div>

                <!-- Tombol Aksi Ringkasan -->
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button"
                            data-detail="<?= $monthlyJson ?>"
                            onclick="openWellDetailModal(this.dataset.detail)"
                            class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md shadow-indigo-950/40 border border-indigo-400/30 transition flex items-center gap-1.5 cursor-pointer"
                            title="Buka Modal Detail Kinerja & Revenue Seluruh Bulan">
                        <i class="fa-solid fa-chart-pie text-xs"></i>
                        <span>Lihat Detail Akumulasi Bulan</span>
                    </button>
                    <a href="<?= base_url('monthly-report') ?>"
                       class="px-3 py-2 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-slate-300 hover:text-white border border-white/10 font-bold text-xs transition flex items-center gap-1.5"
                       title="Buka Halaman Laporan Bulanan Resmi">
                        <i class="fa-solid fa-file-invoice text-xs text-sky-400"></i>
                        <span>Buka Monthly Report</span>
                    </a>
                </div>
            </div>

            <!-- Grid 4 Kolom Stat Ringkasan Akumulasi -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <!-- Stat 1: Total Jam Operasional -->
                <div class="p-3 rounded-xl bg-slate-950/60 border border-slate-800">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Jam Operasi (OPS+MIRU)</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-lg sm:text-xl font-extrabold tabular-nums text-white"><?= number_format((float)$totalOps + (float)$totalMiru, 1) ?></span>
                        <span class="text-xs text-slate-400">Jam</span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-mono mt-0.5 block">
                        OPS: <?= number_format($totalOps, 1) ?>j · MIRU: <?= number_format($totalMiru, 1) ?>j
                    </span>
                </div>

                <!-- Stat 2: Total Downtime -->
                <div class="p-3 rounded-xl bg-slate-950/60 border border-slate-800">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Downtime (NPT)</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-lg sm:text-xl font-extrabold tabular-nums <?= $grandTotalDt > 0 ? 'text-rose-400' : 'text-white' ?>"><?= number_format($grandTotalDt, 1) ?></span>
                        <span class="text-xs text-slate-400">Jam</span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-mono mt-0.5 block">
                        SBWC: <?= number_format($grandTotalDt - $mUnpaid, 1) ?>j · UNP: <?= number_format($mUnpaid, 1) ?>j
                    </span>
                </div>

                <!-- Stat 3: Indeks RAU Bulanan -->
                <div class="p-3 rounded-xl bg-slate-950/60 border border-slate-800">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Indeks RAU Bulan Ini</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-lg sm:text-xl font-extrabold tabular-nums <?= $mRauPct >= 90.0 ? 'text-emerald-400' : 'text-rose-400' ?>"><?= number_format($mRauPct, 1) ?>%</span>
                    </div>
                    <span class="text-[10px] font-mono <?= $mRauPct >= 90.0 ? 'text-emerald-400' : 'text-rose-400' ?> font-bold mt-0.5 block">
                        Target ≥ 90% <?= $mRauPct >= 90.0 ? '✓' : '✗' ?>
                    </span>
                </div>

                <!-- Stat 4: Revenue Aktual vs Target -->
                <div class="p-3 rounded-xl bg-slate-950/60 border border-slate-800">
                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Revenue vs Target Incentive</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-lg sm:text-xl font-extrabold tabular-nums <?= $mRevPass ? 'text-emerald-400' : 'text-rose-400' ?>"><?= number_format($mRevPct, 1) ?>%</span>
                        <span class="text-xs text-slate-400">Pencapaian</span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-mono mt-0.5 block truncate" title="Rp <?= number_format($mRevActual, 0, ',', '.') ?> / Rp <?= number_format($mRevTarget, 0, ',', '.') ?>">
                        Rp <?= number_format($mRevActual / 1000000, 1) ?>M / Rp <?= number_format($mRevTarget / 1000000, 1) ?>M
                    </span>
                </div>
            </div>
        </div>
        <?php else: ?>
        <!-- EMPTY STATE -->
        <div class="dr-surface-card p-10 rounded-2xl text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-blue-500/10 text-blue-500 border border-blue-500/20 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-oil-well"></i>
            </div>
            <h3 class="text-base font-extrabold text-slate-800 dark:text-white">
                Belum Ada Pekerjaan Sumur (Well Job) di Bulan <?= $bulanList[$bulan] ?? '' ?> <?= $tahun ?>
            </h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Silakan daftarkan pekerjaan sumur baru untuk Rig <?= esc($rig['kode']) ?> melalui tombol di bawah ini.
            </p>
            <a href="<?= base_url("daily-report/tambah/{$rigId}/{$bulan}/{$tahun}") ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs shadow-md transition">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Tambah Well Job Baru</span>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══ MODAL PILIHAN EXPORT EXCEL (SENIOR-FRIENDLY & INTUITIF) ══════ -->
<div id="exportModal" class="simor-modal-backdrop hidden" onclick="if(event.target===this) closeExportModal()">
    <div class="simor-modal-dialog relative w-full max-w-xl rounded-3xl bg-slate-900 border-2 border-slate-700 shadow-2xl p-6 space-y-5" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="flex items-start justify-between border-b border-slate-800 pb-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 text-2xl flex-shrink-0">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-black text-white tracking-tight">Pilih Format Download Excel</h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Periode Aktif: <strong class="text-amber-400 font-semibold"><?= $bulanList[$bulan] ?> <?= $tahun ?></strong> — Rig Aktif: <strong class="text-cyan-400 font-semibold"><?= esc($rig['kode']) ?></strong>
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeExportModal()" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition" title="Tutup (Esc)">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Opsi Pilihan Download -->
        <div class="space-y-3">
            <!-- OPSI 1: Rig Ini Saja (Bulan Ini) -->
            <a href="<?= base_url("export/daily-report/{$rigId}/{$bulan}/{$tahun}") ?>" onclick="closeExportModal()"
               class="group flex items-center justify-between p-4 rounded-2xl bg-slate-850 hover:bg-slate-800 border-2 border-slate-700 hover:border-emerald-500 transition-all duration-200 shadow-sm active:scale-[0.99]">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-xl group-hover:bg-emerald-500 group-hover:text-white transition-all duration-200 flex-shrink-0">
                        <i class="fa-solid fa-oil-well"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-white group-hover:text-emerald-300 transition">Rig Ini Saja (<?= esc($rig['kode']) ?>)</span>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-500/15 border border-emerald-500/30 text-[10px] font-extrabold text-emerald-400 uppercase">Per Rig</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5 leading-relaxed">
                            Download ringkasan pekerjaan sumur khusus armada <strong class="text-slate-200"><?= esc($rig['kode']) ?></strong> untuk bulan <strong class="text-slate-200"><?= $bulanList[$bulan] ?> <?= $tahun ?></strong>.
                        </p>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-slate-800 group-hover:bg-emerald-500/20 text-slate-400 group-hover:text-emerald-400 flex items-center justify-center transition flex-shrink-0 ml-3">
                    <i class="fa-solid fa-download text-sm"></i>
                </div>
            </a>

            <!-- OPSI 2: Seluruh Rig Sekaligus (All Rigs Bulan Ini) -->
            <a href="<?= base_url("export/daily-report-all/{$bulan}/{$tahun}") ?>" onclick="closeExportModal()"
               class="group flex items-center justify-between p-4 rounded-2xl bg-slate-850 hover:bg-slate-800 border-2 border-slate-700 hover:border-cyan-500 transition-all duration-200 shadow-sm active:scale-[0.99]">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center text-xl group-hover:bg-cyan-500 group-hover:text-white transition-all duration-200 flex-shrink-0">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-white group-hover:text-cyan-300 transition">Seluruh Rig Sekaligus (All Rigs)</span>
                            <span class="px-2 py-0.5 rounded-md bg-cyan-500/15 border border-cyan-500/30 text-[10px] font-extrabold text-cyan-400 uppercase">Multi-Sheet</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5 leading-relaxed">
                            1 file Excel berisi sheet terpisah untuk setiap armada Rig + 1 lembar rekapitulasi semua sumur bulan <strong class="text-slate-200"><?= $bulanList[$bulan] ?> <?= $tahun ?></strong>.
                        </p>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-slate-800 group-hover:bg-cyan-500/20 text-slate-400 group-hover:text-cyan-400 flex items-center justify-center transition flex-shrink-0 ml-3">
                    <i class="fa-solid fa-download text-sm"></i>
                </div>
            </a>

            <!-- OPSI 3: Paket Lengkap Seluruh Laporan (All in One Bundle) -->
            <a href="<?= base_url("export/bundle-all/{$bulan}/{$tahun}") ?>" onclick="closeExportModal()"
               class="group flex items-center justify-between p-4 rounded-2xl bg-gradient-to-r from-amber-500/10 to-blue-500/10 hover:from-amber-500/20 hover:to-blue-500/20 border-2 border-amber-500/40 hover:border-amber-400 transition-all duration-200 shadow-sm active:scale-[0.99]">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/20 border border-amber-500/40 text-amber-300 flex items-center justify-center text-xl group-hover:bg-amber-500 group-hover:text-slate-950 transition-all duration-200 flex-shrink-0">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-amber-300 group-hover:text-amber-200 transition">Paket Lengkap Eksekutif (All-in-One)</span>
                            <span class="px-2 py-0.5 rounded-md bg-amber-500/25 border border-amber-500/40 text-[10px] font-extrabold text-amber-300 uppercase tracking-wider">Terlengkap</span>
                        </div>
                        <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">
                            Download sekaligus: <strong class="text-white">Summary RAU</strong> + <strong class="text-white">Rekap Downtime NPT</strong> + <strong class="text-white">Rekap Pekerjaan Seluruh Sumur</strong> dalam 1 file Excel utuh.
                        </p>
                    </div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-300 group-hover:bg-amber-500 group-hover:text-slate-950 flex items-center justify-center transition flex-shrink-0 ml-3">
                    <i class="fa-solid fa-download text-sm"></i>
                </div>
            </a>
        </div>

        <!-- Footer Modal -->
        <div class="flex items-center justify-between pt-2 border-t border-slate-800 text-xs text-slate-500">
            <span class="flex items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-emerald-400"></i>
                <span>Format Excel standar Besmindo (.xlsx)</span>
            </span>
            <button type="button" onclick="closeExportModal()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white font-bold transition">
                Tutup Jendela
            </button>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════════════════════ -->
<!-- MODAL CEPAT UBAH TARIF ODR KONTRAK                                       -->
<!-- ════════════════════════════════════════════════════════════════════════ -->
<div id="modalEditOdr" class="simor-modal-backdrop hidden" onclick="if(event.target===this) closeEditOdrModal()">
    <div class="simor-modal-dialog relative w-full max-w-md rounded-2xl bg-slate-900 border border-slate-700 shadow-2xl p-6 space-y-5 text-white" onclick="event.stopPropagation()">
        <!-- Header Modal -->
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/15 text-blue-400 border border-blue-500/30 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-white">Ubah Tarif ODR Kontrak</h3>
                    <p class="text-xs text-slate-400">Armada <strong class="text-white"><?= esc($rig['kode']) ?></strong> (<?= esc($rig['nama_rig']) ?>)</p>
                </div>
            </div>
            <button type="button" onclick="closeEditOdrModal()" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Form Ubah ODR -->
        <form method="POST" action="<?= base_url('daily-report/update-odr') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="rig_id" value="<?= $rigId ?>">
            <input type="hidden" name="bulan" value="<?= $bulan ?>">
            <input type="hidden" name="tahun" value="<?= $tahun ?>">

            <div class="p-3 rounded-xl bg-blue-500/10 border border-blue-500/20 text-xs text-blue-300 space-y-1">
                <div class="flex items-center gap-1.5 font-bold">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Sinkronisasi Otomatis Seluruh Laporan</span>
                </div>
                <p class="text-[11px] leading-relaxed text-slate-300">
                    Nilai ODR ini akan otomatis memperbarui baris tarif di lembar laporan harian, rekapitulasi revenue target, aktual, dan <strong>Laporan Bulanan (Monthly Report)</strong>.
                </p>
            </div>

            <div>
                <label for="inpEditOdrModal" class="block text-xs font-bold text-slate-300 mb-1.5">
                    Tarif Operator Daily Rate Baru (Rp / 24 Jam)
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">Rp</span>
                    <input type="text"
                           name="odr"
                           id="inpEditOdrModal"
                           required
                           value="<?= number_format($odr, 0, ',', '.') ?>"
                           oninput="formatOdrInput(this)"
                           class="w-full h-11 pl-11 pr-4 rounded-xl bg-slate-800/90 border border-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 text-white font-mono font-bold text-base transition outline-none"
                           placeholder="Contoh: 86.197.000">
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Tarif saat ini: <strong class="text-slate-200">Rp <?= number_format($odr, 0, ',', '.') ?></strong></p>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeEditOdrModal()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-xs shadow-lg shadow-blue-600/30 transition flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan & Terapkan ODR</span>
                </button>
            </div>
        </form>
    </div>
</div>


<!-- ═══════════════════════════════════════════════════════════════════════
     MODAL WELL DETAIL LENGKAP — RAU + Revenue + Timeline Remarks
     ═══════════════════════════════════════════════════════════════════════ -->
<div id="wellDetailModal"
     class="hidden fixed inset-0 z-[9990] items-center justify-center bg-black/60 backdrop-blur-sm px-3 py-4"
     onclick="if(event.target===this) closeWellDetailModal()">
    <div class="relative w-full max-w-3xl max-h-[92vh] flex flex-col rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 shadow-2xl overflow-hidden">

        <!-- HEADER MODAL -->
        <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-slate-200 dark:border-slate-700/80 flex-shrink-0 bg-slate-50 dark:bg-slate-900/90">
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded-lg bg-blue-600/15 text-blue-500 dark:text-blue-400 text-xs font-mono font-extrabold border border-blue-500/30">
                        <i class="fa-solid fa-chart-pie mr-1 text-[10px]"></i>Detail Kinerja Sumur
                    </span>
                    <span id="mdlWellStatus" class="px-2.5 py-1 rounded-full text-[10.5px] font-black uppercase bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30">—</span>
                </div>
                <h2 id="mdlWellTitle" class="text-base sm:text-lg font-black text-slate-900 dark:text-white leading-tight truncate">—</h2>
                <div class="flex flex-wrap items-center gap-3 mt-1 text-[11px] text-slate-500 dark:text-slate-400">
                    <span><i class="fa-regular fa-calendar mr-1 text-slate-400"></i><span id="mdlWellPeriode">—</span></span>
                    <span><i class="fa-solid fa-route mr-1 text-sky-400"></i><span id="mdlWellJarak">—</span></span>
                </div>
            </div>
            <button onclick="closeWellDetailModal()" class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white flex items-center justify-center transition text-sm" title="Tutup (Esc)">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- BODY MODAL (SCROLLABLE) -->
        <div class="overflow-y-auto flex-1 px-5 py-4 space-y-5">

            <!-- ─── BLOK 1: RAU 3-PILAR, MAINTENANCE & INDEKS ─────────── -->
            <div>
                <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-gauge-high text-indigo-500"></i>
                    Blok 1 — Kinerja RAU (3 Pilar) & Schedule Maintenance
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                    <!-- 1. Reliability -->
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 flex flex-col gap-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Reliability</span>
                        <div id="mdlRel" class="text-lg sm:text-xl font-extrabold tabular-nums text-emerald-600 dark:text-emerald-400">—</div>
                        <span class="text-[9.5px] text-slate-400 font-mono">Target ≥ 99%</span>
                    </div>
                    <!-- 2. Availability -->
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 flex flex-col gap-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Availability</span>
                        <div id="mdlAvl" class="text-lg sm:text-xl font-extrabold tabular-nums text-emerald-600 dark:text-emerald-400">—</div>
                        <span class="text-[9.5px] text-slate-400 font-mono">Target ≥ 98%</span>
                    </div>
                    <!-- 3. Utilization -->
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 flex flex-col gap-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Utilization</span>
                        <div id="mdlUtl" class="text-lg sm:text-xl font-extrabold tabular-nums text-emerald-600 dark:text-emerald-400">—</div>
                        <span class="text-[9.5px] text-slate-400 font-mono">Target ≥ 90%</span>
                    </div>
                    <!-- 4. Schedule MTC -->
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 flex flex-col gap-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-400">Schedule MTC</span>
                        <div id="mdlScheduleMtc" class="text-lg sm:text-xl font-extrabold tabular-nums text-slate-800 dark:text-slate-100">0.0j</div>
                        <span class="text-[9.5px] text-slate-400 font-mono">Perawatan Terjadwal</span>
                    </div>
                    <!-- 5. Indeks RAU (Ops+Miru / Total) -->
                    <div class="p-3 rounded-xl bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-700/50 flex flex-col gap-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-400">Indeks Operasi</span>
                        <div id="mdlRauPct" class="text-lg sm:text-xl font-extrabold tabular-nums text-indigo-600 dark:text-indigo-400">—</div>
                        <span class="text-[9.5px] text-indigo-400 font-mono">Target ≥ 90%</span>
                    </div>
                </div>
            </div>

            <!-- ─── BLOK 2: EFISIENSI WAKTU & BREAKDOWN JAM ─────────────── -->
            <div>
                <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-clock-rotate-left text-sky-500"></i>
                    Blok 2 — Efisiensi Waktu & Distribusi Jam (%)
                </h3>
                <!-- 3 mini-stat cards -->
                <div class="grid grid-cols-3 gap-2 mb-3">
                    <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 text-center">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Avg MIRU</span>
                        <span id="mdlAvgMiru" class="text-sm font-extrabold tabular-nums text-sky-600 dark:text-sky-400">—</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 text-center">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Cycle Time</span>
                        <span id="mdlCycleTime" class="text-sm font-extrabold tabular-nums text-slate-800 dark:text-slate-100">—</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 text-center">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Jam</span>
                        <span id="mdlTotalJam" class="text-sm font-extrabold tabular-nums text-slate-800 dark:text-slate-100">—</span>
                    </div>
                </div>
                <!-- Breakdown bar list -->
                <div id="mdlBreakdown" class="bg-slate-50 dark:bg-slate-800/40 rounded-xl p-3 border border-slate-200 dark:border-slate-700/60"></div>
            </div>

            <!-- ─── BLOK 3: REVENUE vs INCENTIVE TARGET ──────────────────── -->
            <div>
                <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-sack-dollar text-emerald-500"></i>
                    Blok 3 — Revenue Aktual vs Target Incentive
                </h3>
                <div class="bg-slate-50 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-700/60 overflow-hidden mb-3">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800">
                                <th class="py-2 px-3 text-left text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Kategori</th>
                                <th class="py-2 px-3 text-right text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Jam</th>
                                <th class="py-2 px-3 text-right text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Tarif/Jam</th>
                                <th class="py-2 px-3 text-right text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Revenue</th>
                            </tr>
                        </thead>
                        <tbody id="mdlRevRows"></tbody>
                    </table>
                </div>
                <!-- Total Actual vs Target card -->
                <div class="p-4 rounded-xl bg-gradient-to-br from-slate-50 to-white dark:from-slate-800/60 dark:to-slate-900/60 border border-slate-200 dark:border-slate-700/70 space-y-3">
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Total Revenue Aktual</span>
                            <span id="mdlRevActual" class="text-base font-extrabold tabular-nums text-slate-800 dark:text-slate-100">—</span>
                        </div>
                        <div class="text-right">
                            <span id="mdlRevTargetLabel" class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Target Incentive 92%</span>
                            <span id="mdlRevTarget" class="text-sm tabular-nums text-slate-500 dark:text-slate-400">—</span>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] text-slate-400 font-bold">Pencapaian</span>
                            <div id="mdlRevPct" class="text-2xl font-extrabold tabular-nums text-emerald-600 dark:text-emerald-400">—</div>
                        </div>
                        <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2 overflow-hidden">
                            <div id="mdlRevBar" class="bg-emerald-500 h-full rounded-full" style="width:0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ─── BLOK 4: TIMELINE REMARK & LAMPIRAN ───────────────────── -->
            <div>
                <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-timeline text-violet-500"></i>
                    Blok 4 — Kronologi Remark & Lampiran Harian
                </h3>
                <div id="mdlTimeline" class="bg-slate-50 dark:bg-slate-800/40 rounded-xl p-3 border border-slate-200 dark:border-slate-700/60 max-h-72 overflow-y-auto space-y-0"></div>
            </div>

        </div><!-- /body -->

        <!-- FOOTER MODAL -->
        <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-t border-slate-200 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-900/90 flex-shrink-0">
            <div class="flex items-center gap-2">
                <a id="mdlBtnEdit" href="#"
                   class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-700 text-xs font-bold transition flex items-center gap-1.5">
                    <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                    <span>Edit Data Master</span>
                </a>
                <a id="mdlBtnLog" href="#"
                   class="px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-extrabold shadow-sm transition flex items-center gap-1.5">
                    <i class="fa-solid fa-clipboard-check text-[11px]"></i>
                    <span>Kelola Log Harian</span>
                </a>
            </div>
            <button onclick="closeWellDetailModal()"
                    class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-slate-700 text-xs font-bold transition flex items-center gap-1.5">
                <i class="fa-solid fa-xmark text-[11px]"></i>
                <span>Tutup</span>
            </button>
        </div>

    </div><!-- /dialog panel -->
</div><!-- /modal backdrop -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function navigateGrid() {
        const rigId = document.getElementById('selectRig').value;
        const bulan = document.getElementById('selectBulan').value;
        const tahun = document.getElementById('selectTahun').value;
        try {
            localStorage.setItem('dr_last_rig', rigId);
            localStorage.setItem('dr_last_bulan', bulan);
            localStorage.setItem('dr_last_tahun', tahun);
        } catch (e) {}
        window.location.href = `<?= base_url('daily-report') ?>/${rigId}/${bulan}/${tahun}`;
    }

    let activeStatusFilter = 'ALL';

    function setStatusFilter(status) {
        activeStatusFilter = status;
        try {
            sessionStorage.setItem('dr_status_filter', status);
        } catch (e) {}
        const allBtn = document.getElementById('btnFilter_ALL');
        const compBtn = document.getElementById('btnFilter_COMPLETED');
        const progBtn = document.getElementById('btnFilter_PROGRESS');

        if (allBtn) allBtn.classList.remove('active-all');
        if (compBtn) compBtn.classList.remove('active-completed');
        if (progBtn) progBtn.classList.remove('active-progress');

        if (status === 'ALL' && allBtn) {
            allBtn.classList.add('active-all');
        } else if (status === 'COMPLETED' && compBtn) {
            compBtn.classList.add('active-completed');
        } else if (status === 'PROGRESS' && progBtn) {
            progBtn.classList.add('active-progress');
        }

        filterWellsTable();
    }

    function clearSearch() {
        const input = document.getElementById('searchWellInput');
        if (input) input.value = '';
        const btnClear = document.getElementById('btnClearSearch');
        if (btnClear) btnClear.classList.add('hidden');
        try {
            sessionStorage.removeItem('dr_search_query');
        } catch (e) {}
        filterWellsTable();
    }

    function filterWellsTable() {
        const input = document.getElementById('searchWellInput');
        const filter = input ? input.value.toLowerCase().trim() : '';
        try {
            if (filter !== '') {
                sessionStorage.setItem('dr_search_query', input.value);
            } else {
                sessionStorage.removeItem('dr_search_query');
            }
        } catch (e) {}
        const btnClear = document.getElementById('btnClearSearch');
        if (btnClear) {
            if (filter !== '') btnClear.classList.remove('hidden');
            else btnClear.classList.add('hidden');
        }

        let visibleCount = 0;
        const cards = document.querySelectorAll('#cardsGrid .well-card-item');
        cards.forEach(card => {
            const wellName = card.getAttribute('data-wellname') || card.textContent.toLowerCase();
            const status = card.getAttribute('data-status') || '';
            const matchSearch = (filter === '' || wellName.includes(filter));
            const matchStatus = (activeStatusFilter === 'ALL' || status === activeStatusFilter);

            if (matchSearch && matchStatus) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const badgeAll = document.getElementById('badgeCount_ALL');
        if (badgeAll && filter !== '') {
            badgeAll.textContent = visibleCount;
        }
    }

    function handleWellCardClick(event, url) {
        // Jangan trigger jika klik terjadi di dalam elemen interaktif (tombol, link, input)
        if (event.target.closest('a, button, select, input')) {
            return;
        }
        window.location.href = url;
    }

    // Modal Export Excel Handlers
    function openExportModal() {
        const modal = document.getElementById('exportModal');
        if (modal) { 
            modal.classList.remove('hidden'); 
            lockModalScroll(); 
        }
    }

    function closeExportModal() {
        const modal = document.getElementById('exportModal');
        if (modal) { 
            modal.classList.add('hidden'); 
            unlockModalScroll(); 
        }
    }

    // Modal Ubah ODR Handlers
    function openEditOdrModal() {
        const modal = document.getElementById('modalEditOdr');
        if (!modal) return;
        modal.classList.remove('hidden');
        lockModalScroll();
        modal.classList.add('flex');
        const input = document.getElementById('inpEditOdrModal');
        if (input) {
            setTimeout(() => {
                input.focus();
                input.select();
            }, 50);
        }
    }

    function closeEditOdrModal() {
        const modal = document.getElementById('modalEditOdr');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        unlockModalScroll();
    }


    // ═══════════════════════════════════════════════════════════════
    // WELL DETAIL MODAL — openWellDetailModal(data)
    // ═══════════════════════════════════════════════════════════════
    function fmt(n, d = 2) {
        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d }).format(n);
    }
    function fmtRp(n) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
    }
    function rauColor(pct, target) {
        return pct >= target ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
    }
    function rauIcon(pct, target) {
        return pct >= target
            ? '<i class="fa-solid fa-circle-check text-emerald-500 mr-0.5"></i>'
            : '<i class="fa-solid fa-circle-xmark text-rose-500 mr-0.5"></i>';
    }
    function dtColor(jam) {
        return jam > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-700 dark:text-slate-200';
    }

    function openWellDetailModal(data) {
        const modal = document.getElementById('wellDetailModal');
        if (!modal) return;

        if (typeof data === 'string') {
            try {
                data = JSON.parse(data);
            } catch (e) {
                console.error('Error parsing modal data:', e);
                return;
            }
        }

        // Header
        document.getElementById('mdlWellTitle').textContent = 'WELL #' + data.no_well + (data.nama_lokasi ? ' — ' + data.nama_lokasi : '');
        const statusEl = document.getElementById('mdlWellStatus');
        const st = (data.status_job || '').toUpperCase();
        if (st === 'JOB COMPLETED') {
            statusEl.className = 'px-2.5 py-1 rounded-full text-[10.5px] font-black uppercase bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30';
            statusEl.innerHTML = '<i class="fa-solid fa-circle-check mr-1 text-[9px]"></i>SELESAI';
        } else if (st === 'YEARLY MAINTENANCE') {
            statusEl.className = 'px-2.5 py-1 rounded-full text-[10.5px] font-black uppercase bg-purple-500/15 text-purple-500 dark:text-purple-400 border border-purple-500/30';
            statusEl.innerHTML = '<i class="fa-solid fa-screwdriver-wrench mr-1 text-[9px]"></i>YEARLY MTC';
        } else if (st === 'JOB SUSPEND') {
            statusEl.className = 'px-2.5 py-1 rounded-full text-[10.5px] font-black uppercase bg-rose-500/15 text-rose-500 dark:text-rose-400 border border-rose-500/30';
            statusEl.innerHTML = '<i class="fa-solid fa-pause mr-1 text-[9px]"></i>SUSPEND';
        } else {
            statusEl.className = 'px-2.5 py-1 rounded-full text-[10.5px] font-black uppercase bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30';
            statusEl.innerHTML = '<i class="fa-solid fa-spinner mr-1 text-[9px] animate-spin"></i>BERJALAN';
        }
        document.getElementById('mdlWellPeriode').textContent = (data.tanggal_mulai || '-') + ' s/d ' + (data.tanggal_selesai || '-');
        document.getElementById('mdlWellJarak').textContent = data.jarak > 0 ? fmt(data.jarak, 1) + ' KM' : '-';

        // ── BLOK 1: RAU 3-Pilar ──────────────────────────────────────
        const relPct  = data.reliability;
        const avlPct  = data.availability;
        const utlPct  = data.utilization;
        const rauPct  = data.rau_pct;
        const tgtRatio = data.target_ratio || 92;

        const relTarget = 99, avlTarget = 98, utlTarget = 90;

        document.getElementById('mdlRel').innerHTML  = rauIcon(relPct, relTarget)  + fmt(relPct, 2) + '%';
        document.getElementById('mdlRel').className  = 'text-xl sm:text-2xl font-extrabold tabular-nums ' + rauColor(relPct, relTarget);
        document.getElementById('mdlAvl').innerHTML  = rauIcon(avlPct, avlTarget)  + fmt(avlPct, 2) + '%';
        document.getElementById('mdlAvl').className  = 'text-xl sm:text-2xl font-extrabold tabular-nums ' + rauColor(avlPct, avlTarget);
        document.getElementById('mdlUtl').innerHTML  = rauIcon(utlPct, utlTarget)  + fmt(utlPct, 2) + '%';
        document.getElementById('mdlUtl').className  = 'text-xl sm:text-2xl font-extrabold tabular-nums ' + rauColor(utlPct, utlTarget);
        document.getElementById('mdlRauPct').innerHTML = rauIcon(rauPct, 90) + fmt(rauPct, 1) + '%';
        document.getElementById('mdlRauPct').className = 'text-lg sm:text-xl font-extrabold tabular-nums ' + rauColor(rauPct, 90);
        const mtcJam = (data.schedule_mtc !== undefined && data.schedule_mtc !== null) ? Number(data.schedule_mtc) : 0.0;
        const mtcEl = document.getElementById('mdlScheduleMtc');
        if (mtcEl) mtcEl.textContent = fmt(mtcJam, 1) + 'j';

        // ── BLOK 2: Efisiensi & Breakdown Jam ────────────────────────
        const totalJam = data.total_jam || 0;
        const pct = (j) => totalJam > 0 ? fmt((j / totalJam) * 100, 1) : '0.0';

        document.getElementById('mdlTotalJam').textContent   = fmt(totalJam, 2) + ' Jam';
        document.getElementById('mdlCycleTime').textContent  = fmt(totalJam, 1) + ' Jam';
        document.getElementById('mdlAvgMiru').textContent    = fmt(data.miru_jam, 2) + ' Jam';

        // Breakdown rows
        const breakdown = [
            { label: 'OPS',          jam: data.ops_jam,      color: 'bg-emerald-500', isDt: false },
            { label: 'MIRU / Moving', jam: data.miru_jam,    color: 'bg-sky-500',     isDt: false },
            { label: 'SBWC 75%',     jam: data.sbwc75_jam,   color: 'bg-amber-400',   isDt: true  },
            { label: 'SBWC 65%',     jam: data.sbwc65_jam,   color: 'bg-orange-400',  isDt: true  },
            { label: 'UNPAID NPT',   jam: data.unpaid_jam,   color: 'bg-rose-500',    isDt: true  },
            { label: 'SHUTDOWN',     jam: data.shutdown_jam, color: 'bg-slate-500',   isDt: true  },
        ];
        const bkEl = document.getElementById('mdlBreakdown');
        bkEl.innerHTML = breakdown.map(b => {
            const p = pct(b.jam);
            const jamColor = b.isDt ? dtColor(b.jam) : 'text-slate-700 dark:text-slate-200';
            return `<div class="flex items-center gap-2 py-1.5 border-b border-slate-100 dark:border-slate-800 last:border-0">
                <div class="w-2.5 h-2.5 rounded-sm flex-shrink-0 ${b.color}"></div>
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 w-24 flex-shrink-0">${b.label}</span>
                <div class="flex-1 bg-slate-100 dark:bg-slate-800 rounded-full h-1.5 overflow-hidden">
                    <div class="${b.color} h-full rounded-full" style="width:${Math.min(100, parseFloat(p) || 0)}%"></div>
                </div>
                <span class="text-xs tabular-nums font-bold ${jamColor} w-14 text-right">${fmt(b.jam, 2)}j</span>
                <span class="text-[10px] tabular-nums text-slate-400 w-10 text-right font-mono">${p}%</span>
            </div>`;
        }).join('');

        // ── BLOK 3: Revenue (Termasuk Unpaid & Shutdown Rp 0) ─────────
        const revRows = [
            { label: 'OPS (100%)',          rev: data.rev_ops,    rate: data.rate_ops,    jam: data.ops_jam    },
            { label: 'MIRU (75%)',          rev: data.rev_miru,   rate: data.rate_miru,   jam: data.miru_jam   },
            { label: 'SBWC 75% (Cuaca/Jln)',rev: data.rev_sbwc75, rate: data.rate_sbwc75, jam: data.sbwc75_jam },
            { label: 'SBWC 65% (Lainnya)',  rev: data.rev_sbwc65, rate: data.rate_sbwc65, jam: data.sbwc65_jam },
            { label: 'UNPAID NPT',          rev: 0,               rate: 0,                jam: data.unpaid_jam },
            { label: 'SHUTDOWN',            rev: 0,               rate: 0,                jam: data.shutdown_jam || 0 },
        ];
        const revEl = document.getElementById('mdlRevRows');
        revEl.innerHTML = revRows.map(r => `
            <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                <td class="py-2 pr-3 text-xs font-bold text-slate-600 dark:text-slate-300">${r.label}</td>
                <td class="py-2 pr-3 text-[11px] tabular-nums text-slate-500 dark:text-slate-400 text-right">${fmt(r.jam, 2)}j</td>
                <td class="py-2 pr-3 text-[11px] tabular-nums text-slate-500 dark:text-slate-400 text-right">${fmtRp(r.rate)}/j</td>
                <td class="py-2 text-xs tabular-nums font-extrabold text-slate-800 dark:text-slate-100 text-right">${fmtRp(r.rev)}</td>
            </tr>
        `).join('');

        const revActual = data.rev_actual || 0;
        const revTarget = data.rev_target || 0;
        const revPct = revTarget > 0 ? Math.min(999, (revActual / revTarget) * 100) : 0;
        const revColor = revPct >= 100 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
        const revBarColor = revPct >= 100 ? 'bg-emerald-500' : 'bg-rose-500';
        document.getElementById('mdlRevActual').textContent  = fmtRp(revActual);
        document.getElementById('mdlRevTarget').textContent  = fmtRp(revTarget);
        document.getElementById('mdlRevPct').textContent     = fmt(revPct, 1) + '%';
        document.getElementById('mdlRevPct').className       = 'text-2xl font-extrabold tabular-nums ' + revColor;
        document.getElementById('mdlRevBar').style.width     = Math.min(100, revPct) + '%';
        document.getElementById('mdlRevBar').className       = revBarColor + ' h-full rounded-full transition-all duration-700';
        document.getElementById('mdlRevTargetLabel').textContent = 'Target Incentive ' + tgtRatio + '%';

        // ── BLOK 4: Timeline Remarks ──────────────────────────────────
        const timeline = (data.timeline || []).sort((a, b) => a.tanggal.localeCompare(b.tanggal));
        const tlEl = document.getElementById('mdlTimeline');
        if (timeline.length === 0) {
            tlEl.innerHTML = '<p class="text-xs text-slate-400 italic text-center py-4">Belum ada catatan remark atau log harian.</p>';
        } else {
            tlEl.innerHTML = timeline.map(t => {
                const hasRemark = t.remark_npt || t.remark_unpaid;
                const hasFile   = !!t.file_report;
                const tglFmt    = t.tanggal ? new Date(t.tanggal + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';
                const dtNum     = t.total_dt > 0 ? `<span class="text-rose-500 font-mono font-bold">DT ${fmt(t.total_dt, 1)}j</span>` : '';
                return `<div class="flex gap-3 py-2.5 border-b border-slate-100 dark:border-slate-800 last:border-0">
                    <div class="flex flex-col items-center flex-shrink-0">
                        <div class="w-7 h-7 rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 flex items-center justify-center text-[9px] font-extrabold text-slate-500 dark:text-slate-400">${new Date(t.tanggal + 'T00:00:00').getDate()}</div>
                        <div class="w-px flex-1 bg-slate-200 dark:bg-slate-700 mt-1"></div>
                    </div>
                    <div class="flex-1 min-w-0 pb-1">
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="text-[10.5px] font-extrabold text-slate-600 dark:text-slate-300">${tglFmt}</span>
                            <span class="text-[10px] text-slate-400 font-mono">OPS ${fmt(t.ops_jam,1)}j · MIRU ${fmt(t.miru_jam,1)}j</span>
                            ${dtNum}
                        </div>
                        ${t.remark_npt ? `<p class="text-[11px] text-slate-700 dark:text-slate-200 leading-relaxed mb-1"><span class="inline-block px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 text-[9px] font-bold mr-1">NPT</span>${t.remark_npt}</p>` : ''}
                        ${t.remark_unpaid ? `<p class="text-[11px] text-rose-600 dark:text-rose-400 leading-relaxed mb-1"><span class="inline-block px-1.5 py-0.5 rounded bg-rose-500/10 text-[9px] font-bold mr-1">UNPAID</span>${t.remark_unpaid}</p>` : ''}
                        ${!hasRemark ? `<p class="text-[10.5px] text-slate-400 italic">Tidak ada catatan remark.</p>` : ''}
                        ${hasFile ? `<a href="<?= base_url('daily-report/view-lampiran-log/') ?>${t.log_id}" target="_blank" class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-lg bg-sky-50 dark:bg-sky-950/40 border border-sky-300 dark:border-sky-700 text-sky-600 dark:text-sky-300 text-[10px] font-bold hover:bg-sky-100 transition"><i class="fa-solid fa-file-pdf text-[9px]"></i><span>Preview: ${t.file_report_name || 'Lampiran'}</span></a>` : ''}
                    </div>
                </div>`;
            }).join('');
        }

        // ── Footer buttons ──────────────────────────────────────────
        document.getElementById('mdlBtnEdit').href    = data.edit_url;
        document.getElementById('mdlBtnLog').href     = data.log_url;

        // ── Tampilkan modal ─────────────────────────────────────────
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        lockModalScroll();
    }

    function closeWellDetailModal() {
        const modal = document.getElementById('wellDetailModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        unlockModalScroll();
    }

    function formatOdrInput(el) {
        let val = el.value.replace(/[^\d]/g, '');
        if (val === '') {
            el.value = '';
            return;
        }
        el.value = new Intl.NumberFormat('id-ID').format(val);
    }

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeWellDetailModal();
            closeExportModal();
            closeEditOdrModal();
            const searchInput = document.getElementById('searchWellInput');
            if (searchInput && (document.activeElement === searchInput || searchInput.value !== '')) {
                clearSearch();
                searchInput.blur();
            }
        }
    });

    // Restore search and filter state on page load
    document.addEventListener('DOMContentLoaded', () => {
        try {
            const savedQuery = sessionStorage.getItem('dr_search_query');
            const savedStatus = sessionStorage.getItem('dr_status_filter');

            const searchInput = document.getElementById('searchWellInput');
            if (savedQuery && searchInput) {
                searchInput.value = savedQuery;
                const btnClear = document.getElementById('btnClearSearch');
                if (btnClear) btnClear.classList.remove('hidden');
            }

            if (savedStatus && ['ALL', 'COMPLETED', 'PROGRESS'].includes(savedStatus)) {
                setStatusFilter(savedStatus);
            } else if (savedQuery) {
                filterWellsTable();
            }
        } catch (e) {
            console.error(e);
        }
    });
</script>
<?= $this->endSection() ?>
