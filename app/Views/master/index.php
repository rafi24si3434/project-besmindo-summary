<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
/* ═══ Pre-compute Summary Statistics across all 4 Master Data Pillars ═══ */
$totalRigs      = count($rigs);
$activeRigs     = 0;
$totalDailyOdr  = 0;
foreach ($rigs as $r) {
    if (!empty($r['aktif'])) {
        $activeRigs++;
        $totalDailyOdr += (float)($r['odr'] ?? 0);
    }
}
$totalHourlyOdr = $totalDailyOdr / 24;

$totalKategori  = count($kategori);
$countSbwc      = 0;
$countUnpaid    = 0;
foreach ($kategori as $k) {
    if (($k['tipe'] ?? '') === 'UNPAID') {
        $countUnpaid++;
    } else {
        $countSbwc++;
    }
}

$totalTp        = count($thirdParties);
$activeTp       = 0;
foreach ($thirdParties as $tp) {
    if (!empty($tp['aktif'])) $activeTp++;
}

$totalLokasi    = count($lokasi);
$activeLokasi   = 0;
foreach ($lokasi as $l) {
    if (!empty($l['aktif'])) $activeLokasi++;
}
?>

<style>
    /* ═══ Surface & Card Styling (Clean Corporate Migas) ═══ */
    .master-surface-card {
        background-color: var(--card, #ffffff);
        border: 1px solid var(--border, #e2e8f0);
        border-radius: 1rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .master-stat-card {
        background-color: var(--card, #ffffff);
        border: 1.5px solid var(--border, #e2e8f0);
        border-radius: 1rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
    }
    .master-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px -4px rgba(0, 0, 0, 0.08);
        border-color: #94a3b8;
    }
    .master-stat-card.active-pillar {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2), 0 4px 12px -2px rgba(37, 99, 235, 0.12) !important;
    }

    .master-pill-btn {
        padding: 0.5rem 1rem;
        border-radius: 0.75rem;
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--muted-foreground, #64748b);
        background: transparent;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }
    .master-pill-btn:hover {
        color: var(--foreground, #0f172a);
        background-color: rgba(0, 0, 0, 0.04);
    }
    .master-pill-btn.active {
        background-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
    }

    .tabular-nums {
        font-variant-numeric: tabular-nums;
        font-feature-settings: "tnum";
    }

    .master-input {
        background-color: var(--background, #ffffff);
        border: 1.5px solid var(--border-strong, #cbd5e1);
        color: var(--foreground, #0f172a);
        border-radius: 0.75rem;
        font-size: 0.8125rem;
        font-weight: 600;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .master-input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
    }
</style>

<div class="space-y-6 pb-12">

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 01. HEADER BERSIH & TOMBOL AKSI UTAMA                              -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="master-surface-card p-4 sm:p-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 border border-blue-200/60 dark:border-blue-800/40 flex items-center justify-center text-lg shrink-0 shadow-xs">
                    <i class="fa-solid fa-database"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 text-[10.5px] font-mono font-bold tracking-wider uppercase border border-blue-200 dark:border-blue-800/40">
                            MASTER DATA CONTROL CENTER &bull; SIMOR BMS
                        </span>
                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 text-[10.5px] font-bold border border-emerald-200 dark:border-emerald-800/40">
                            <i class="fa-solid fa-circle-check mr-1 text-[9px]"></i>4 Pilar Referensi Operasional
                        </span>
                    </div>
                    <h2 class="text-base sm:text-lg font-black tracking-tight text-slate-900 dark:text-white mt-1">
                        PUSAT MASTER DATA TERPADU
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Kelola data referensi operasional: Armada Rig &amp; ODR, Kategori Downtime (SBWC &amp; Unpaid), Vendor Pihak ke-3, dan Titik Sumur.
                    </p>
                </div>
            </div>

            <!-- Tombol Tambah Data Dinamis Sesuai Tab Aktif -->
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="openMasterModalForCurrentTab()" id="primaryAddMasterBtn"
                        class="h-10 sm:h-11 px-4 sm:px-5 rounded-xl bg-blue-600 hover:bg-blue-500 active:scale-95 text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all shadow-sm shadow-blue-900/20 cursor-pointer">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span id="primaryAddMasterLabel">Tambah Armada Rig Baru</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 02. EMPAT KARTU PILAR MASTER DATA (SERAGAM, BERSIH, MINIMALIS)      -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
        <!-- 1. Master Armada Rig -->
        <div onclick="switchMasterTab('rig')" id="pillarCard_rig"
             class="master-stat-card p-4 sm:p-5 relative overflow-hidden <?= $activeTab === 'rig' ? 'active-pillar' : '' ?>">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[10.5px] font-mono font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                        01 // Master Armada Rig
                    </span>
                    <div class="flex items-baseline gap-2 mt-1 font-mono">
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums"><?= $activeRigs ?></span>
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">/ <?= $totalRigs ?> Unit Aktif</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-700 dark:text-slate-300 shrink-0">
                    <i class="fa-solid fa-tower-broadcast"></i>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-white/[0.06] flex items-center justify-between text-xs font-mono">
                <span class="text-slate-500 dark:text-slate-400">Total ODR/Hari:</span>
                <strong class="text-slate-900 dark:text-white font-bold tabular-nums">Rp <?= number_format($totalDailyOdr, 0, ',', '.') ?></strong>
            </div>
        </div>

        <!-- 2. Kategori Downtime -->
        <div onclick="switchMasterTab('kategori')" id="pillarCard_kategori"
             class="master-stat-card p-4 sm:p-5 relative overflow-hidden <?= $activeTab === 'kategori' ? 'active-pillar' : '' ?>">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[10.5px] font-mono font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                        02 // Kategori Downtime
                    </span>
                    <div class="flex items-baseline gap-2 mt-1 font-mono">
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums"><?= $totalKategori ?></span>
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pos Klasifikasi</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-700 dark:text-slate-300 shrink-0">
                    <i class="fa-solid fa-tags"></i>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-white/[0.06] flex items-center justify-between text-xs font-mono">
                <span class="text-slate-500 dark:text-slate-400">SBWC: <strong class="text-slate-800 dark:text-slate-200"><?= $countSbwc ?></strong></span>
                <span class="text-slate-500 dark:text-slate-400">UNPAID: <strong class="text-rose-600 dark:text-rose-400"><?= $countUnpaid ?></strong></span>
            </div>
        </div>

        <!-- 3. Vendor 3rd Party -->
        <div onclick="switchMasterTab('third_party')" id="pillarCard_third_party"
             class="master-stat-card p-4 sm:p-5 relative overflow-hidden <?= $activeTab === 'third_party' ? 'active-pillar' : '' ?>">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[10.5px] font-mono font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                        03 // Vendor 3rd Party
                    </span>
                    <div class="flex items-baseline gap-2 mt-1 font-mono">
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums"><?= $activeTp ?></span>
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">/ <?= $totalTp ?> Mitra</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-700 dark:text-slate-300 shrink-0">
                    <i class="fa-solid fa-handshake"></i>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-white/[0.06] flex items-center justify-between text-xs font-mono">
                <span class="text-slate-500 dark:text-slate-400">Mitra Operasi:</span>
                <strong class="text-slate-800 dark:text-slate-200">BHI, HLS, WI, dll</strong>
            </div>
        </div>

        <!-- 4. Lokasi / Titik Sumur -->
        <div onclick="switchMasterTab('lokasi')" id="pillarCard_lokasi"
             class="master-stat-card p-4 sm:p-5 relative overflow-hidden <?= $activeTab === 'lokasi' ? 'active-pillar' : '' ?>">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[10.5px] font-mono font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                        04 // Titik Sumur
                    </span>
                    <div class="flex items-baseline gap-2 mt-1 font-mono">
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums"><?= $activeLokasi ?></span>
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">/ <?= number_format($totalLokasi) ?> Sumur</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-700 dark:text-slate-300 shrink-0">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-white/[0.06] flex items-center justify-between text-xs font-mono">
                <span class="text-slate-500 dark:text-slate-400">Status Data:</span>
                <strong class="text-emerald-600 dark:text-emerald-400 font-semibold">Tersinkronisasi</strong>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 03. NAVIGATION TAB PILAR & FILTER PENCARIAN                        -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="master-surface-card p-3 sm:p-3.5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <!-- Segmented Tab Group -->
        <div class="inline-flex flex-wrap gap-1.5 p-1 bg-slate-100 dark:bg-slate-900/60 rounded-xl border border-slate-200/80 dark:border-white/[0.06]">
            <button type="button" onclick="switchMasterTab('rig')" id="masterTabBtn_rig"
                class="master-pill-btn <?= $activeTab === 'rig' ? 'active' : '' ?>">
                <i class="fa-solid fa-tower-broadcast text-xs"></i>
                <span>1. Armada Rig (<?= $totalRigs ?>)</span>
            </button>
            <button type="button" onclick="switchMasterTab('kategori')" id="masterTabBtn_kategori"
                class="master-pill-btn <?= $activeTab === 'kategori' ? 'active' : '' ?>">
                <i class="fa-solid fa-tags text-xs"></i>
                <span>2. Kategori Downtime (<?= $totalKategori ?>)</span>
            </button>
            <button type="button" onclick="switchMasterTab('third_party')" id="masterTabBtn_third_party"
                class="master-pill-btn <?= $activeTab === 'third_party' ? 'active' : '' ?>">
                <i class="fa-solid fa-handshake text-xs"></i>
                <span>3. Vendor 3rd Party (<?= $totalTp ?>)</span>
            </button>
            <button type="button" onclick="switchMasterTab('lokasi')" id="masterTabBtn_lokasi"
                class="master-pill-btn <?= $activeTab === 'lokasi' ? 'active' : '' ?>">
                <i class="fa-solid fa-location-dot text-xs"></i>
                <span>4. Titik Sumur (<?= number_format($totalLokasi) ?>)</span>
            </button>
        </div>

        <!-- Filter Status & Pencarian Cepat -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
            <select id="masterStatusFilter" onchange="filterMasterRows()" class="master-input h-10 px-3 sm:!w-36 text-xs cursor-pointer">
                <option value="all">Semua Status</option>
                <option value="1">Status: Aktif</option>
                <option value="0">Status: Nonaktif</option>
            </select>
            <div class="relative w-full sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400 pointer-events-none"></i>
                <input type="text" id="masterSearchInput" oninput="filterMasterRows()"
                    placeholder="Cari rig, kategori, vendor, sumur..."
                    class="master-input w-full h-10 pl-9 pr-3 text-xs font-medium">
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 1: MASTER ARMADA RIG (GRID CARD MINIMALIS & LEGA)               -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="masterPanel_rig" class="<?= $activeTab === 'rig' ? '' : 'hidden' ?> space-y-4">
        <!-- Grid Card Armada Rig -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="rigCardContainer">
            <?php foreach ($rigs as $r):
                $odrDay   = (float)($r['odr'] ?? 0);
                $odrHour  = $odrDay / 24;
                $odrMonth = $odrDay * 30;
                $isAktif  = !empty($r['aktif']) ? '1' : '0';
            ?>
            <div class="master-filter-card bg-white dark:bg-[#0c1018] rounded-2xl border border-slate-200/80 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/[0.18] p-4 sm:p-5 flex flex-col justify-between space-y-4 transition-all duration-200 shadow-xs hover:shadow-md"
                 data-search="<?= esc(strtolower($r['kode'] . ' ' . $r['nama_rig'])) ?>"
                 data-status="<?= $isAktif ?>">

                <!-- Header Card: Foto Logo Besmindo + Rig Code + Nama Rig + Badge Status -->
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-white/[0.06]">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 p-1 flex items-center justify-center shrink-0 shadow-2xs">
                            <img src="<?= base_url('assets/img/bms_emblem_transparent.png') ?>" alt="Logo Besmindo" class="w-full h-full object-contain">
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 font-mono font-bold text-xs shrink-0">
                            <?= esc($r['kode']) ?>
                        </span>
                        <h4 class="font-extrabold text-sm text-slate-900 dark:text-white truncate" title="<?= esc($r['nama_rig']) ?>">
                            <?= esc($r['nama_rig']) ?>
                        </h4>
                    </div>

                    <!-- Soft Status Badge -->
                    <div class="shrink-0">
                        <?php if ($isAktif === '1'): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30 text-[10.5px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Aktif
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700 text-[10.5px] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Nonaktif
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Isi Card: Tarif Kontrak ODR Utama -->
                <div class="space-y-1">
                    <span class="text-[10px] uppercase font-mono tracking-wider text-slate-500 dark:text-slate-400 font-bold block">
                        TARIF KONTRAK ODR / HARI (24 JAM)
                    </span>
                    <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white font-mono tabular-nums">
                        Rp <?= number_format($odrDay, 0, ',', '.') ?>
                    </div>
                </div>

                <!-- Mini Grid 2 Info Pendukung: Tarif Jam & 30 Hari -->
                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 dark:border-white/[0.06] bg-slate-50/60 dark:bg-white/[0.02] p-2.5 rounded-xl text-xs font-mono">
                    <div>
                        <span class="text-[9.5px] uppercase tracking-wider text-slate-500 dark:text-slate-400 block font-semibold">TARIF / JAM</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200 tabular-nums text-xs">
                            Rp <?= number_format($odrHour, 0, ',', '.') ?>
                        </span>
                    </div>
                    <div>
                        <span class="text-[9.5px] uppercase tracking-wider text-slate-500 dark:text-slate-400 block font-semibold">ESTIMASI 30 HARI</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200 tabular-nums text-xs">
                            Rp <?= number_format($odrMonth, 0, ',', '.') ?>
                        </span>
                    </div>
                </div>

                <!-- Footer Card: Tombol Aksi Minimalis (Edit & Hapus) -->
                <div class="pt-2 border-t border-slate-100 dark:border-white/[0.06] flex items-center justify-end gap-2">
                    <button type="button"
                        onclick='openRigModal(<?= json_encode([
                            "id"       => $r["id"],
                            "kode"     => $r["kode"],
                            "nama_rig" => $r["nama_rig"],
                            "odr"      => (int)$r["odr"],
                            "aktif"    => (int)$r["aktif"]
                        ]) ?>)'
                        class="h-8 px-3 rounded-lg border border-slate-200 hover:border-blue-400 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 font-semibold text-xs flex items-center gap-1.5 transition cursor-pointer">
                        <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                        <span>Edit</span>
                    </button>
                    <form action="<?= base_url('master/rig/hapus/' . $r['id']) ?>" method="POST"
                          onsubmit="return konfirmasiHapusMaster(this, 'Armada Rig <?= esc($r['kode']) ?>');" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit"
                            class="h-8 px-2.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10 text-xs transition cursor-pointer flex items-center justify-center"
                            title="Hapus Armada <?= esc($r['kode']) ?>">
                            <i class="fa-solid fa-trash-can text-[11px]"></i>
                        </button>
                    </form>
                </div>

            </div>
            <?php endforeach; ?>
        </div>

        <!-- Strip Ringkasan Total Kapasitas ODR -->
        <div class="master-surface-card p-4 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs font-mono">
            <span class="text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wide">
                Total Kapasitas ODR Armada Aktif (<?= $activeRigs ?> Unit):
            </span>
            <div class="flex items-center gap-4 flex-wrap">
                <div>
                    <span class="text-slate-500 dark:text-slate-400 text-[10.5px] block">Harian (24 Jam)</span>
                    <strong class="text-slate-900 dark:text-white tabular-nums text-sm font-black">
                        Rp <?= number_format($totalDailyOdr, 0, ',', '.') ?>
                    </strong>
                </div>
                <div class="h-6 w-px bg-slate-200 dark:bg-slate-700"></div>
                <div>
                    <span class="text-slate-500 dark:text-slate-400 text-[10.5px] block">Per Jam</span>
                    <strong class="text-slate-800 dark:text-slate-200 tabular-nums text-sm font-bold">
                        Rp <?= number_format($totalHourlyOdr, 0, ',', '.') ?>
                    </strong>
                </div>
                <div class="h-6 w-px bg-slate-200 dark:bg-slate-700"></div>
                <div>
                    <span class="text-slate-500 dark:text-slate-400 text-[10.5px] block">Estimasi 30 Hari</span>
                    <strong class="text-emerald-600 dark:text-emerald-400 tabular-nums text-sm font-bold">
                        Rp <?= number_format($totalDailyOdr * 30, 0, ',', '.') ?>
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 2: MASTER KATEGORI DOWNTIME (GRID CARD MINIMALIS)              -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="masterPanel_kategori" class="<?= $activeTab === 'kategori' ? '' : 'hidden' ?> space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3" id="kategoriCardContainer">
            <?php foreach ($kategori as $k):
                $isAktif = !empty($k['aktif']) ? '1' : '0';
                $isUnpaid = ($k['tipe'] === 'UNPAID');
            ?>
            <div class="master-filter-card bg-white dark:bg-[#0c1018] rounded-2xl border border-slate-200/80 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/[0.18] p-4 sm:p-5 flex flex-col justify-between space-y-3 transition-all duration-200 shadow-xs hover:shadow-md"
                 data-search="<?= esc(strtolower($k['nama'] . ' ' . $k['tipe'])) ?>"
                 data-status="<?= $isAktif ?>">

                <!-- Header: Urutan + Badge Klasifikasi SBWC / UNPAID -->
                <div class="flex items-center justify-between gap-2">
                    <span class="w-6 h-6 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-mono font-bold text-xs flex items-center justify-center shrink-0">
                        <?= (int)$k['urutan'] ?>
                    </span>
                    <div>
                        <?php if ($isUnpaid): ?>
                            <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/30 text-[10px] font-black tracking-wider uppercase">
                                UNPAID (0% ODR)
                            </span>
                        <?php else: ?>
                            <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/30 text-[10px] font-black tracking-wider uppercase">
                                SBWC (STANDBY)
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Nama Pos Downtime -->
                <div>
                    <h4 class="font-extrabold text-sm text-slate-900 dark:text-white line-clamp-2" title="<?= esc($k['nama']) ?>">
                        <?= esc($k['nama']) ?>
                    </h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 line-clamp-2">
                        <?= $isUnpaid ? 'Memotong jam produktif, Reliability, Availability & Revenue' : 'Standby Operasi dengan Charge / Cuaca / Lapangan' ?>
                    </p>
                </div>

                <!-- Footer Card: Status & Aksi -->
                <div class="pt-2.5 border-t border-slate-100 dark:border-white/[0.06] flex items-center justify-between">
                    <div>
                        <?php if ($isAktif === '1'): ?>
                            <span class="text-[11px] font-mono font-semibold text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        <?php else: ?>
                            <span class="text-[11px] font-mono font-semibold text-slate-400 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button"
                            onclick='openKategoriModal(<?= json_encode([
                                "id"     => $k["id"],
                                "nama"   => $k["nama"],
                                "tipe"   => $k["tipe"],
                                "urutan" => (int)$k["urutan"],
                                "aktif"  => (int)$k["aktif"]
                            ]) ?>)'
                            class="h-7 px-2.5 rounded-lg border border-slate-200 hover:border-blue-400 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 text-xs font-semibold flex items-center gap-1 transition cursor-pointer">
                            <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                        </button>
                        <form action="<?= base_url('master/kategori/hapus/' . $k['id']) ?>" method="POST"
                              onsubmit="return konfirmasiHapusMaster(this, 'Kategori <?= esc($k['nama']) ?>');" class="inline">
                            <?= csrf_field() ?>
                            <button type="submit"
                                class="h-7 w-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10 text-xs transition cursor-pointer flex items-center justify-center"
                                title="Hapus Kategori <?= esc($k['nama']) ?>">
                                <i class="fa-solid fa-trash-can text-[10.5px]"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 3: MASTER VENDOR 3RD PARTY (GRID CARD MINIMALIS)               -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="masterPanel_third_party" class="<?= $activeTab === 'third_party' ? '' : 'hidden' ?> space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3" id="tpCardContainer">
            <?php foreach ($thirdParties as $tp):
                $isAktif = !empty($tp['aktif']) ? '1' : '0';
            ?>
            <div class="master-filter-card bg-white dark:bg-[#0c1018] rounded-2xl border border-slate-200/80 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/[0.18] p-4 sm:p-5 flex flex-col justify-between space-y-3 transition-all duration-200 shadow-xs hover:shadow-md"
                 data-search="<?= esc(strtolower($tp['nama'])) ?>"
                 data-status="<?= $isAktif ?>">

                <!-- Header: Icon + Nama Vendor + Status -->
                <div class="flex items-start justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-white/[0.08] flex items-center justify-center text-slate-700 dark:text-slate-300 shrink-0 text-sm">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <h4 class="font-black text-sm text-slate-900 dark:text-white truncate" title="<?= esc($tp['nama']) ?>">
                            <?= esc($tp['nama']) ?>
                        </h4>
                    </div>

                    <!-- Status Pill -->
                    <div class="shrink-0">
                        <?php if ($isAktif === '1'): ?>
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30 text-[10.5px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700 text-[10.5px] font-semibold">
                                Nonaktif
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Deskripsi Fungsi Vendor -->
                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2">
                    Mitra layanan pendukung operasi sumur migas (Logging, Cementing, Wireline, Perforasi, dll).
                </p>

                <!-- Footer Card: Tombol Aksi Minimalis -->
                <div class="pt-2.5 border-t border-slate-100 dark:border-white/[0.06] flex items-center justify-end gap-1.5">
                    <button type="button"
                        onclick='openTpModal(<?= json_encode([
                            "id"    => $tp["id"],
                            "nama"  => $tp["nama"],
                            "aktif" => (int)$tp["aktif"]
                        ]) ?>)'
                        class="h-7 px-2.5 rounded-lg border border-slate-200 hover:border-blue-400 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 text-xs font-semibold flex items-center gap-1 transition cursor-pointer">
                        <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                    </button>
                    <form action="<?= base_url('master/third-party/hapus/' . $tp['id']) ?>" method="POST"
                          onsubmit="return konfirmasiHapusMaster(this, 'Vendor <?= esc($tp['nama']) ?>');" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit"
                            class="h-7 w-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10 text-xs transition cursor-pointer flex items-center justify-center"
                            title="Hapus Vendor <?= esc($tp['nama']) ?>">
                            <i class="fa-solid fa-trash-can text-[10.5px]"></i>
                        </button>
                    </form>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 4: MASTER LOKASI SUMUR (COMPACT CARD GRID + FAST PAGINATION)    -->
    <!-- Ringan, Responsif, Zero DOM Bloat untuk 1.611 Data                 -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="masterPanel_lokasi" class="<?= $activeTab === 'lokasi' ? '' : 'hidden' ?> space-y-4">

        <!-- Toolbar Info & Pencarian Khusus Lokasi -->
        <div class="master-surface-card p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-slate-600 dark:text-slate-300 font-mono">
                <i class="fa-solid fa-location-dot text-blue-600"></i>
                <span>Menampilkan <strong id="lokasiPageInfo" class="text-slate-900 dark:text-white">1 - 36</strong> dari <strong id="lokasiTotalFiltered" class="text-slate-900 dark:text-white"><?= number_format($totalLokasi) ?></strong> Titik Sumur</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[11px] text-slate-400 font-mono">Tampilkan per halaman:</span>
                <select id="lokasiPageSize" onchange="changeLokasiPageSize(this.value)" class="master-input h-8 px-2 text-xs">
                    <option value="24">24 Sumur</option>
                    <option value="36" selected>36 Sumur</option>
                    <option value="48">48 Sumur</option>
                    <option value="96">96 Sumur</option>
                </select>
            </div>
        </div>

        <!-- Compact Card Grid Container (Direncanakan Rendering Ringan via JS) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5" id="lokasiCardsContainer">
            <!-- Populated via JavaScript for maximum browser speed -->
        </div>

        <!-- Empty State jika pencarian sumur tidak ada -->
        <div id="lokasiEmptyState" class="hidden master-surface-card p-12 text-center space-y-2 rounded-2xl">
            <div class="w-10 h-10 mx-auto rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200">Tidak ada titik sumur yang cocok</h4>
            <p class="text-[11px] text-slate-500">Coba ubah kata kunci pencarian sumur Anda.</p>
        </div>

        <!-- Pagination Controls -->
        <div class="master-surface-card p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs" id="lokasiPaginationControls">
            <div class="text-slate-500 font-mono text-[11px]">
                Halaman <span id="lokasiCurrentPage" class="font-bold text-slate-800 dark:text-slate-200">1</span> dari <span id="lokasiTotalPages" class="font-bold text-slate-800 dark:text-slate-200">1</span>
            </div>
            <div class="flex items-center gap-1.5">
                <button type="button" onclick="changeLokasiPage(-1)" id="btnLokasiPrev"
                        class="h-8 px-3 rounded-lg border border-slate-200 hover:border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs flex items-center gap-1 transition disabled:opacity-40 disabled:cursor-not-allowed">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i> Sebelumnya
                </button>
                <div id="lokasiQuickPages" class="hidden sm:flex items-center gap-1 font-mono text-xs">
                    <!-- Dynamic page numbers -->
                </div>
                <button type="button" onclick="changeLokasiPage(1)" id="btnLokasiNext"
                        class="h-8 px-3 rounded-lg border border-slate-200 hover:border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold text-xs flex items-center gap-1 transition disabled:opacity-40 disabled:cursor-not-allowed">
                    Selanjutnya <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>
            </div>
        </div>

    </div>

</div>

<!-- ════════════════════════════════════════════════════════════════════════════ -->
<!-- MODAL QUICK-ADD / QUICK-EDIT MASTER DATA (SEMUA 4 PILAR)                     -->
<!-- ════════════════════════════════════════════════════════════════════════════ -->
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<div id="masterModalBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden items-center justify-center p-4 overflow-y-auto" onclick="if(event.target===this) closeMasterModal()">
    <div class="bg-white dark:bg-[#0c1018] rounded-2xl border border-slate-200 dark:border-slate-800 w-full max-w-lg overflow-hidden shadow-2xl transition-all" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="px-5 py-4 border-b border-slate-100 dark:border-white/[0.08] flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200/60 dark:border-blue-800/40 flex items-center justify-center text-blue-600 dark:text-blue-400">
                    <i id="masterModalIcon" class="fa-solid fa-database text-sm"></i>
                </div>
                <div>
                    <h4 id="masterModalTitle" class="text-sm font-extrabold uppercase tracking-tight text-slate-900 dark:text-white">
                        Tambah Data Master
                    </h4>
                    <p id="masterModalSubtitle" class="text-xs text-slate-500 dark:text-slate-400">
                        Lengkapi parameter di bawah lalu klik Simpan
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeMasterModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form id="masterModalForm" method="POST" action="" class="p-5 space-y-4">
            <?= csrf_field() ?>

            <!-- FIELD GROUP: RIG -->
            <div id="modalFields_rig" class="space-y-3.5 hidden">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kode Armada Rig *</label>
                    <input type="text" name="kode" id="inpRigKode" class="master-input w-full h-10 px-3 text-xs" placeholder="Contoh: BMS#01">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap Rig *</label>
                    <input type="text" name="nama_rig" id="inpRigNama" class="master-input w-full h-10 px-3 text-xs" placeholder="Contoh: RIG BMS 01">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Operator Daily Rate (ODR / Hari dalam Rp) *</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 font-mono">Rp</span>
                        <input type="text" name="odr" id="inpRigOdr" class="master-input w-full h-10 pl-10 pr-3 font-mono text-xs" placeholder="Contoh: 86.197.000">
                    </div>
                </div>
            </div>

            <!-- FIELD GROUP: KATEGORI DOWNTIME -->
            <div id="modalFields_kategori" class="space-y-3.5 hidden">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama Pos Kategori Downtime *</label>
                    <input type="text" name="nama" id="inpKatNama" class="master-input w-full h-10 px-3 text-xs" placeholder="Contoh: Waiting on Daylight / Weather">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Tipe Klasifikasi *</label>
                        <select name="tipe" id="inpKatTipe" class="master-input w-full h-10 px-3 text-xs cursor-pointer">
                            <option value="SBWC">SBWC (Standby)</option>
                            <option value="UNPAID">UNPAID (0% ODR)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor Urutan Kolom *</label>
                        <input type="number" name="urutan" id="inpKatUrutan" class="master-input w-full h-10 px-3 font-mono text-xs" min="1" value="<?= $totalKategori + 1 ?>">
                    </div>
                </div>
            </div>

            <!-- FIELD GROUP: VENDOR 3RD PARTY -->
            <div id="modalFields_tp" class="space-y-3.5 hidden">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kode / Nama Vendor Pihak Ketiga (3rd Party) *</label>
                    <input type="text" name="nama" id="inpTpNama" class="master-input w-full h-10 px-3 text-xs" placeholder="Contoh: BHI / HLS / WI / HALCO">
                </div>
            </div>

            <!-- FIELD GROUP: LOKASI SUMUR -->
            <div id="modalFields_lokasi" class="space-y-3.5 hidden">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Nama / Tag Identitas Lokasi Sumur *</label>
                    <input type="text" name="nama_lokasi" id="inpLokasiNama" class="master-input w-full h-10 px-3 text-xs" placeholder="Contoh: 5H-0310A / MINAS 4D-22">
                </div>
            </div>

            <!-- STATUS AKTIF (SHARED) -->
            <div class="pt-2 flex items-center gap-2.5">
                <input type="checkbox" name="aktif" id="inpSharedAktif" value="1" checked class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 accent-blue-600 cursor-pointer">
                <label for="inpSharedAktif" class="text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                    Status Aktif (Tampilkan pada pilihan laporan operasional)
                </label>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="pt-3 border-t border-slate-100 dark:border-white/[0.08] flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeMasterModal()" class="h-9 px-4 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-9 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs flex items-center gap-1.5 shadow-sm transition cursor-pointer">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let currentMasterTab = <?= json_encode($activeTab) ?>;

    const tabAddLabels = {
        rig:         'Tambah Armada Rig Baru',
        kategori:    'Tambah Kategori Downtime',
        third_party: 'Tambah Vendor 3rd Party',
        lokasi:      'Tambah Lokasi Sumur Baru'
    };

    // ═══ SWEETALERT2 DELETE CONFIRMATION ═══
    function konfirmasiHapusMaster(form, itemName) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Hapus Data Master?',
                html: `Apakah Anda yakin ingin menghapus <strong>"${itemName}"</strong> dari database? Tindakan ini tidak dapat dibatalkan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fa-solid fa-trash mr-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl font-bold px-4 py-2',
                    cancelButton: 'rounded-xl font-bold px-4 py-2'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }
        return confirm(`Hapus "${itemName}"?`);
    }

    // ═══ TAB SWITCHING ═══
    function switchMasterTab(tabKey) {
        currentMasterTab = tabKey;
        ['rig', 'kategori', 'third_party', 'lokasi'].forEach(k => {
            const panel = document.getElementById('masterPanel_' + k);
            const btn   = document.getElementById('masterTabBtn_' + k);
            const card  = document.getElementById('pillarCard_' + k);
            if (panel) panel.classList.toggle('hidden', k !== tabKey);
            if (btn) btn.classList.toggle('active', k === tabKey);
            if (card) card.classList.toggle('active-pillar', k === tabKey);
        });

        const addLbl = document.getElementById('primaryAddMasterLabel');
        if (addLbl && tabAddLabels[tabKey]) {
            addLbl.textContent = tabAddLabels[tabKey];
        }

        // Update URL query param without reloading
        if (window.history && window.history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tabKey);
            window.history.replaceState({}, '', url.toString());
        }

        if (tabKey === 'lokasi') {
            renderLokasiCards();
        } else {
            filterMasterRows();
        }
    }

    // ═══ FILTER CLIENT-SIDE FOR RIG, KATEGORI, VENDOR ═══
    function filterMasterRows() {
        const q = (document.getElementById('masterSearchInput')?.value || '').toLowerCase().trim();
        const st = document.getElementById('masterStatusFilter')?.value || 'all';

        if (currentMasterTab === 'lokasi') {
            lokasiCurrentPageNum = 1;
            renderLokasiCards();
            return;
        }

        const activePanel = document.getElementById('masterPanel_' + currentMasterTab);
        if (!activePanel) return;

        activePanel.querySelectorAll('.master-filter-card').forEach(card => {
            const hay = (card.getAttribute('data-search') || '').toLowerCase();
            const rowSt = card.getAttribute('data-status') || '1';
            const matchText = !q || hay.includes(q);
            const matchStatus = (st === 'all') || (rowSt === st);
            card.style.display = (matchText && matchStatus) ? '' : 'none';
        });
    }

    // ═══ HIGH-PERFORMANCE PAGINATION & SEARCH FOR LOKASI (1.611 DATA) ═══
    const allLokasiData = <?= json_encode(array_map(fn($l) => [
        'id'          => (int)$l['id'],
        'nama_lokasi' => (string)$l['nama_lokasi'],
        'aktif'       => (int)$l['aktif']
    ], $lokasi)) ?>;

    let lokasiPageSizeNum = 36;
    let lokasiCurrentPageNum = 1;

    function renderLokasiCards() {
        const container = document.getElementById('lokasiCardsContainer');
        const emptyState = document.getElementById('lokasiEmptyState');
        const pageInfo = document.getElementById('lokasiPageInfo');
        const totalFilteredEl = document.getElementById('lokasiTotalFiltered');
        const currPageEl = document.getElementById('lokasiCurrentPage');
        const totalPagesEl = document.getElementById('lokasiTotalPages');
        const btnPrev = document.getElementById('btnLokasiPrev');
        const btnNext = document.getElementById('btnLokasiNext');

        if (!container) return;

        const q = (document.getElementById('masterSearchInput')?.value || '').toLowerCase().trim();
        const st = document.getElementById('masterStatusFilter')?.value || 'all';

        // Filter data
        const filtered = allLokasiData.filter(item => {
            const matchQ = !q || item.nama_lokasi.toLowerCase().includes(q);
            const matchSt = (st === 'all') || (String(item.aktif) === st);
            return matchQ && matchSt;
        });

        const totalItems = filtered.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / lokasiPageSizeNum));

        if (lokasiCurrentPageNum > totalPages) lokasiCurrentPageNum = totalPages;
        if (lokasiCurrentPageNum < 1) lokasiCurrentPageNum = 1;

        const startIdx = (lokasiCurrentPageNum - 1) * lokasiPageSizeNum;
        const endIdx = Math.min(startIdx + lokasiPageSizeNum, totalItems);
        const pageItems = filtered.slice(startIdx, endIdx);

        // Update stats
        if (totalFilteredEl) totalFilteredEl.textContent = new Intl.NumberFormat('id-ID').format(totalItems);
        if (pageInfo) pageInfo.textContent = totalItems === 0 ? '0' : `${startIdx + 1} - ${endIdx}`;
        if (currPageEl) currPageEl.textContent = lokasiCurrentPageNum;
        if (totalPagesEl) totalPagesEl.textContent = totalPages;

        if (btnPrev) btnPrev.disabled = (lokasiCurrentPageNum <= 1);
        if (btnNext) btnNext.disabled = (lokasiCurrentPageNum >= totalPages);

        if (totalItems === 0) {
            container.innerHTML = '';
            if (emptyState) emptyState.classList.remove('hidden');
            return;
        }

        if (emptyState) emptyState.classList.add('hidden');

        // Render card elements
        let html = '';
        const csrfTokenName = '<?= csrf_token() ?>';
        const csrfHashVal   = '<?= csrf_hash() ?>';
        const hapusBaseUrl  = '<?= base_url('master/lokasi/hapus') ?>';

        pageItems.forEach(l => {
            const isAktif = (l.aktif == 1);
            const statusDot = isAktif
                ? '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block" title="Aktif"></span>'
                : '<span class="w-1.5 h-1.5 rounded-full bg-slate-300 inline-block" title="Nonaktif"></span>';

            html += `
            <div class="bg-white dark:bg-[#0c1018] rounded-xl border border-slate-200/80 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/[0.18] p-3 flex items-center justify-between gap-2.5 transition shadow-2xs hover:shadow-xs group">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-blue-500 text-xs shrink-0"><i class="fa-solid fa-location-dot"></i></span>
                    <span class="font-mono font-bold text-xs text-slate-800 dark:text-slate-100 truncate" title="${l.nama_lokasi}">
                        ${l.nama_lokasi}
                    </span>
                    ${statusDot}
                </div>
                <div class="flex items-center gap-1 shrink-0 opacity-80 group-hover:opacity-100 transition">
                    <button type="button"
                        onclick='openLokasiModal(${JSON.stringify(l)})'
                        class="w-6 h-6 rounded-md hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400 hover:text-blue-600 transition flex items-center justify-center text-[10px]"
                        title="Edit ${l.nama_lokasi}">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <form action="${hapusBaseUrl}/${l.id}" method="POST"
                          onsubmit="return konfirmasiHapusMaster(this, 'Lokasi Sumur ${l.nama_lokasi}');" class="inline">
                        <input type="hidden" name="${csrfTokenName}" value="${csrfHashVal}">
                        <button type="submit"
                            class="w-6 h-6 rounded-md hover:bg-rose-50 dark:hover:bg-rose-500/10 text-slate-400 hover:text-rose-600 transition flex items-center justify-center text-[10px]"
                            title="Hapus ${l.nama_lokasi}">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>`;
        });

        container.innerHTML = html;
        renderQuickPageNumbers(totalPages);
    }

    function renderQuickPageNumbers(totalPages) {
        const quickEl = document.getElementById('lokasiQuickPages');
        if (!quickEl) return;

        let pages = [];
        const cur = lokasiCurrentPageNum;
        if (totalPages <= 5) {
            for (let i = 1; i <= totalPages; i++) pages.push(i);
        } else {
            pages.push(1);
            if (cur > 3) pages.push('...');
            const start = Math.max(2, cur - 1);
            const end = Math.min(totalPages - 1, cur + 1);
            for (let i = start; i <= end; i++) {
                if (!pages.includes(i)) pages.push(i);
            }
            if (cur < totalPages - 2) pages.push('...');
            if (!pages.includes(totalPages)) pages.push(totalPages);
        }

        let html = '';
        pages.forEach(p => {
            if (p === '...') {
                html += '<span class="px-1 text-slate-400">...</span>';
            } else {
                const isCur = (p === cur);
                html += `<button type="button" onclick="goToLokasiPage(${p})" class="h-8 w-8 rounded-lg text-xs font-mono font-bold transition ${isCur ? 'bg-blue-600 text-white' : 'hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300'}">${p}</button>`;
            }
        });
        quickEl.innerHTML = html;
    }

    function changeLokasiPage(delta) {
        lokasiCurrentPageNum += delta;
        renderLokasiCards();
    }

    function goToLokasiPage(pageNum) {
        lokasiCurrentPageNum = pageNum;
        renderLokasiCards();
    }

    function changeLokasiPageSize(val) {
        lokasiPageSizeNum = parseInt(val, 10) || 36;
        lokasiCurrentPageNum = 1;
        renderLokasiCards();
    }

    // ═══ MODAL HANDLERS ═══
    function openMasterModalForCurrentTab() {
        if (currentMasterTab === 'rig') openRigModal();
        else if (currentMasterTab === 'kategori') openKategoriModal();
        else if (currentMasterTab === 'third_party') openTpModal();
        else if (currentMasterTab === 'lokasi') openLokasiModal();
    }

    function resetModalGroups(activeGroup) {
        ['rig', 'kategori', 'tp', 'lokasi'].forEach(g => {
            const el = document.getElementById('modalFields_' + g);
            if (!el) return;
            const isTarget = (g === activeGroup);
            el.classList.toggle('hidden', !isTarget);
            el.querySelectorAll('input, select').forEach(inp => {
                inp.disabled = !isTarget;
            });
        });
        const backdrop = document.getElementById('masterModalBackdrop');
        backdrop.classList.remove('hidden');
        backdrop.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeMasterModal() {
        const backdrop = document.getElementById('masterModalBackdrop');
        backdrop.classList.add('hidden');
        backdrop.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function openRigModal(data = null) {
        resetModalGroups('rig');
        const form = document.getElementById('masterModalForm');
        document.getElementById('masterModalTitle').textContent = data ? 'Edit Armada Rig: ' + data.kode : 'Registrasi Armada Rig Baru';
        document.getElementById('masterModalSubtitle').textContent = 'Atur kode rig, nama unit, dan nilai kontrak Operator Daily Rate (ODR)';
        form.action = data
            ? `<?= base_url('master/rig/update') ?>/${data.id}`
            : `<?= base_url('master/rig/simpan') ?>`;

        document.getElementById('inpRigKode').value = data ? data.kode : '';
        document.getElementById('inpRigNama').value = data ? data.nama_rig : '';
        document.getElementById('inpRigOdr').value  = data ? new Intl.NumberFormat('id-ID').format(data.odr) : '26.500.000';
        document.getElementById('inpSharedAktif').checked = data ? (data.aktif == 1) : true;
    }

    function openKategoriModal(data = null) {
        resetModalGroups('kategori');
        const form = document.getElementById('masterModalForm');
        document.getElementById('masterModalTitle').textContent = data ? 'Edit Kategori Downtime' : 'Tambah Kategori Downtime Baru';
        document.getElementById('masterModalSubtitle').textContent = 'Tentukan nama pos downtime, klasifikasi SBWC / UNPAID, dan urutan kolom';
        form.action = data
            ? `<?= base_url('master/kategori/update') ?>/${data.id}`
            : `<?= base_url('master/kategori/simpan') ?>`;

        document.getElementById('inpKatNama').value   = data ? data.nama : '';
        document.getElementById('inpKatTipe').value   = data ? data.tipe : 'SBWC';
        document.getElementById('inpKatUrutan').value = data ? data.urutan : <?= $totalKategori + 1 ?>;
        document.getElementById('inpSharedAktif').checked = data ? (data.aktif == 1) : true;
    }

    function openTpModal(data = null) {
        resetModalGroups('tp');
        const form = document.getElementById('masterModalForm');
        document.getElementById('masterModalTitle').textContent = data ? 'Edit Mitra Vendor 3rd Party' : 'Tambah Mitra Vendor 3rd Party';
        document.getElementById('masterModalSubtitle').textContent = 'Masukkan kode / nama mitra vendor pendukung operasi sumur';
        form.action = data
            ? `<?= base_url('master/third-party/update') ?>/${data.id}`
            : `<?= base_url('master/third-party/simpan') ?>`;

        document.getElementById('inpTpNama').value = data ? data.nama : '';
        document.getElementById('inpSharedAktif').checked = data ? (data.aktif == 1) : true;
    }

    function openLokasiModal(data = null) {
        resetModalGroups('lokasi');
        const form = document.getElementById('masterModalForm');
        document.getElementById('masterModalTitle').textContent = data ? 'Edit Lokasi / Titik Sumur' : 'Tambah Titik Lokasi Sumur Baru';
        document.getElementById('masterModalSubtitle').textContent = 'Masukkan kode atau nama lokasi sumur untuk pencatatan Daily Report';
        form.action = data
            ? `<?= base_url('master/lokasi/update') ?>/${data.id}`
            : `<?= base_url('master/lokasi/simpan') ?>`;

        document.getElementById('inpLokasiNama').value = data ? data.nama_lokasi : '';
        document.getElementById('inpSharedAktif').checked = data ? (data.aktif == 1) : true;
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', () => {
        const addLbl = document.getElementById('primaryAddMasterLabel');
        if (addLbl && tabAddLabels[currentMasterTab]) {
            addLbl.textContent = tabAddLabels[currentMasterTab];
        }
        if (currentMasterTab === 'lokasi') {
            renderLokasiCards();
        }
    });
</script>
<?= $this->endSection() ?>
