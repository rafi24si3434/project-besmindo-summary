<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
/* ═══════════════════════════════════════════════════════════════════
   SIMOR BMS — DUAL-THEME EXECUTIVE SYSTEM FOR MASTER KONTRAK
   Senior-Proof, High-Contrast, Light & Dark Theme Resilient
   ═══════════════════════════════════════════════════════════════════ */
:root {
    /* DARK THEME (DEFAULT / HITAM) */
    --mk-page-bg: #090b10;
    --mk-card-bg: #0c1018;
    --mk-card-border: rgba(255, 255, 255, 0.08);
    --mk-card-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.55);
    --mk-sub-bg: #070a10;
    --mk-sub-border: rgba(255, 255, 255, 0.07);
    --mk-sub-hover-bg: #0e1422;
    --mk-input-bg: #06080e;
    --mk-input-border: #1e293b;
    --mk-input-text: #f8fafc;
    --mk-input-placeholder: #64748b;
    --mk-text-title: #f8fafc;
    --mk-text-sec: #cbd5e1;
    --mk-text-muted: #94a3b8;
    --mk-divider: rgba(255, 255, 255, 0.08);
    --mk-tab-bar-border: rgba(255, 255, 255, 0.08);
    --mk-tab-active-bg: #0c1018;
    --mk-tab-active-border: #f59e0b;
    --mk-tab-active-text: #fbbf24;
    --mk-tab-inactive-text: #94a3b8;
    --mk-tab-inactive-hover: #ffffff;
    --mk-pill-active-bg: rgba(245, 158, 11, 0.15);
    --mk-pill-active-text: #fbbf24;
    --mk-pill-active-border: rgba(245, 158, 11, 0.4);
    --mk-pill-inactive-bg: rgba(255, 255, 255, 0.03);
    --mk-pill-inactive-text: #94a3b8;
    --mk-pill-inactive-border: rgba(255, 255, 255, 0.08);
    --mk-rig-card-bg: #080c14;
    --mk-rig-card-border: rgba(255, 255, 255, 0.07);
    --mk-rig-card-hover: rgba(245, 158, 11, 0.4);
    --mk-modal-bg: #0c1018;
    --mk-modal-border: rgba(255, 255, 255, 0.12);
    --mk-btn-sec-bg: rgba(255, 255, 255, 0.04);
    --mk-btn-sec-border: rgba(255, 255, 255, 0.09);
    --mk-btn-sec-text: #cbd5e1;
    --mk-progress-track: #07090e;
    --mk-badge-blue-bg: rgba(59, 130, 246, 0.12);
    --mk-badge-blue-text: #38bdf8;
    --mk-badge-blue-border: rgba(59, 130, 246, 0.3);
    --mk-badge-emerald-bg: rgba(16, 185, 129, 0.12);
    --mk-badge-emerald-text: #34d399;
    --mk-badge-emerald-border: rgba(16, 185, 129, 0.3);
    --mk-badge-amber-bg: rgba(245, 158, 11, 0.12);
    --mk-badge-amber-text: #fbbf24;
    --mk-badge-amber-border: rgba(245, 158, 11, 0.3);
    --mk-badge-rose-bg: rgba(244, 63, 94, 0.12);
    --mk-badge-rose-text: #fb7185;
    --mk-badge-rose-border: rgba(244, 63, 94, 0.3);
}

:root[data-theme="light"],
html[data-theme="light"],
html:not(.dark) {
    /* LIGHT THEME (PUTIH / SWISS EDITORIAL) */
    --mk-page-bg: #f6f6f3;
    --mk-card-bg: #ffffff;
    --mk-card-border: #e2e8f0;
    --mk-card-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.05), 0 1px 2px -1px rgba(15, 23, 42, 0.05);
    --mk-sub-bg: #f8fafc;
    --mk-sub-border: #e2e8f0;
    --mk-sub-hover-bg: #f1f5f9;
    --mk-input-bg: #ffffff;
    --mk-input-border: #cbd5e1;
    --mk-input-text: #0f172a;
    --mk-input-placeholder: #94a3b8;
    --mk-text-title: #0f172a;
    --mk-text-sec: #334155;
    --mk-text-muted: #64748b;
    --mk-divider: #e2e8f0;
    --mk-tab-bar-border: #e2e8f0;
    --mk-tab-active-bg: #ffffff;
    --mk-tab-active-border: #d97706;
    --mk-tab-active-text: #b45309;
    --mk-tab-inactive-text: #64748b;
    --mk-tab-inactive-hover: #0f172a;
    --mk-pill-active-bg: #fffbeb;
    --mk-pill-active-text: #b45309;
    --mk-pill-active-border: #fcd34d;
    --mk-pill-inactive-bg: #f8fafc;
    --mk-pill-inactive-text: #64748b;
    --mk-pill-inactive-border: #cbd5e1;
    --mk-rig-card-bg: #ffffff;
    --mk-rig-card-border: #e2e8f0;
    --mk-rig-card-hover: #3b82f6;
    --mk-modal-bg: #ffffff;
    --mk-modal-border: #cbd5e1;
    --mk-btn-sec-bg: #f8fafc;
    --mk-btn-sec-border: #cbd5e1;
    --mk-btn-sec-text: #334155;
    --mk-progress-track: #e2e8f0;
    --mk-badge-blue-bg: #eff6ff;
    --mk-badge-blue-text: #1d4ed8;
    --mk-badge-blue-border: #bfdbfe;
    --mk-badge-emerald-bg: #ecfdf5;
    --mk-badge-emerald-text: #047857;
    --mk-badge-emerald-border: #a7f3d0;
    --mk-badge-amber-bg: #fffbeb;
    --mk-badge-amber-text: #b45309;
    --mk-badge-amber-border: #fde68a;
    --mk-badge-rose-bg: #fff1f2;
    --mk-badge-rose-text: #be123c;
    --mk-badge-rose-border: #fecdd3;
}

/* Explicit high-contrast classes */
.mk-surface-card {
    background-color: var(--mk-card-bg) !important;
    border: 1px solid var(--mk-card-border) !important;
    border-radius: 16px;
    box-shadow: var(--mk-card-shadow) !important;
    color: var(--mk-text-sec) !important;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.mk-sub-box {
    background-color: var(--mk-sub-bg) !important;
    border: 1px solid var(--mk-sub-border) !important;
    border-radius: 12px;
    color: var(--mk-text-sec) !important;
    transition: all 0.15s ease;
}
.mk-input {
    background-color: var(--mk-input-bg) !important;
    border: 1.5px solid var(--mk-input-border) !important;
    color: var(--mk-input-text) !important;
    border-radius: 12px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.mk-input::placeholder {
    color: var(--mk-input-placeholder) !important;
}
.mk-input:focus {
    outline: none !important;
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.18) !important;
}
.mk-title {
    color: var(--mk-text-title) !important;
}
.mk-sec {
    color: var(--mk-text-sec) !important;
}
.mk-muted {
    color: var(--mk-text-muted) !important;
}
.mk-divider {
    border-color: var(--mk-divider) !important;
}
.mk-rig-card {
    background-color: var(--mk-rig-card-bg) !important;
    border: 1px solid var(--mk-rig-card-border) !important;
    border-radius: 14px;
    color: var(--mk-text-sec) !important;
    transition: all 0.2s ease;
}
.mk-rig-card:hover {
    border-color: var(--mk-rig-card-hover) !important;
    box-shadow: 0 4px 14px -2px rgba(0, 0, 0, 0.08) !important;
}
.mk-modal-box {
    background-color: var(--mk-modal-bg) !important;
    border: 1px solid var(--mk-modal-border) !important;
    color: var(--mk-text-sec) !important;
}
.mk-btn-sec {
    background-color: var(--mk-btn-sec-bg) !important;
    border: 1px solid var(--mk-btn-sec-border) !important;
    color: var(--mk-btn-sec-text) !important;
    border-radius: 12px;
    transition: all 0.15s ease;
}
.mk-btn-sec:hover {
    border-color: #3b82f6 !important;
    color: var(--mk-text-title) !important;
}
.mk-progress-track {
    background-color: var(--mk-progress-track) !important;
}
.mk-badge-blue {
    background-color: var(--mk-badge-blue-bg) !important;
    color: var(--mk-badge-blue-text) !important;
    border: 1px solid var(--mk-badge-blue-border) !important;
}
.mk-badge-emerald {
    background-color: var(--mk-badge-emerald-bg) !important;
    color: var(--mk-badge-emerald-text) !important;
    border: 1px solid var(--mk-badge-emerald-border) !important;
}
.mk-badge-amber {
    background-color: var(--mk-badge-amber-bg) !important;
    color: var(--mk-badge-amber-text) !important;
    border: 1px solid var(--mk-badge-amber-border) !important;
}
.mk-badge-rose {
    background-color: var(--mk-badge-rose-bg) !important;
    color: var(--mk-badge-rose-text) !important;
    border: 1px solid var(--mk-badge-rose-border) !important;
}

/* Tabs */
.mk-tab-btn {
    color: var(--mk-tab-inactive-text) !important;
    border-top: 2px solid transparent !important;
    border-left: 1px solid transparent !important;
    border-right: 1px solid transparent !important;
    border-bottom: 2px solid transparent !important;
    background: transparent !important;
    transition: all 0.15s ease;
}
.mk-tab-btn:hover {
    color: var(--mk-tab-inactive-hover) !important;
}
.mk-tab-btn.is-active {
    background-color: var(--mk-tab-active-bg) !important;
    color: var(--mk-tab-active-text) !important;
    border-top: 2px solid var(--mk-tab-active-border) !important;
    border-left: 1px solid var(--mk-card-border) !important;
    border-right: 1px solid var(--mk-card-border) !important;
    border-bottom: 2px solid var(--mk-tab-active-bg) !important;
    box-shadow: 0 -2px 10px -2px rgba(0, 0, 0, 0.05) !important;
}

/* Filter pills */
.filter-pill {
    background-color: var(--mk-pill-inactive-bg) !important;
    color: var(--mk-pill-inactive-text) !important;
    border: 1px solid var(--mk-pill-inactive-border) !important;
    transition: all 0.15s ease;
}
.filter-pill:hover {
    color: var(--mk-text-title) !important;
    border-color: rgba(245, 158, 11, 0.4) !important;
}
.filter-pill.active {
    background-color: var(--mk-pill-active-bg) !important;
    color: var(--mk-pill-active-text) !important;
    border: 1px solid var(--mk-pill-active-border) !important;
    font-weight: 800 !important;
}

/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(148, 163, 184, 0.25);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(148, 163, 184, 0.45);
}
</style>

<div class="space-y-6 pb-12">
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 01. HEADER & ACTION TOOLBAR -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b mk-divider pb-5">
        <div>
            <div class="flex items-center gap-2.5 text-xs font-mono mk-muted mb-1.5">
                <a href="<?= base_url('dashboard') ?>" class="hover:text-amber-500 transition-colors">SIMOR</a>
                <span>/</span>
                <a href="<?= base_url('master') ?>" class="hover:text-amber-500 transition-colors">Master Data</a>
                <span>/</span>
                <span class="text-amber-500 font-semibold">Manajemen Kontrak Rig &amp; Bobot ODR</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight mk-title flex items-center gap-3">
                <span class="p-2.5 rounded-xl mk-badge-amber shadow-inner">
                    <i class="fa-solid fa-file-contract text-lg"></i>
                </span>
                Manajemen Kontrak Payung, Tarif ODR &amp; Bobot Downtime
            </h1>
            <p class="text-xs sm:text-sm mk-sec mt-1 max-w-3xl leading-relaxed">
                Kelola masa berlaku kontrak armada, addendum perpanjangan, serta pengaturan bobot tarif SBWC (11 pos) dan NPT Unpaid (2 pos).
                <span class="text-emerald-500 font-semibold">Perubahan tarif ODR maupun bobot langsung otomatis dihitung ulang ke Dashboard, Daily Report, Monthly Report, dan Rekap Tahunan.</span>
            </p>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" onclick="openModalTambahKontrak()" 
                    class="h-11 px-5 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold text-xs sm:text-sm shadow-lg shadow-emerald-950/30 border border-emerald-400/30 flex items-center gap-2.5 transition-all transform active:scale-95 cursor-pointer">
                <i class="fa-solid fa-plus text-sm"></i>
                <span>Tambah Kontrak Baru</span>
            </button>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- FLASH ALERTS -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="p-4 rounded-xl mk-badge-emerald text-xs sm:text-sm flex items-start gap-3 shadow-sm">
            <i class="fa-solid fa-circle-check text-base mt-0.5 flex-shrink-0"></i>
            <div class="flex-1 font-semibold leading-relaxed">
                <?= session()->getFlashdata('success') ?>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="hover:opacity-75 text-xs">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="p-4 rounded-xl mk-badge-rose text-xs sm:text-sm flex items-start gap-3 shadow-sm">
            <i class="fa-solid fa-triangle-exclamation text-base mt-0.5 flex-shrink-0"></i>
            <div class="flex-1 font-semibold leading-relaxed">
                <?= session()->getFlashdata('error') ?>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="hover:opacity-75 text-xs">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 02. TOP NAVIGATION TABS (KONTRAK vs PENGATURAN BOBOT) -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="flex items-center gap-2 border-b mk-divider pb-0">
        <button type="button" onclick="switchMainTab('kontrak')" id="mainTabBtnKontrak"
                class="mk-tab-btn px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 cursor-pointer <?= ($activeTab !== 'bobot') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-file-contract"></i>
            <span>Daftar Kontrak Payung &amp; Armada Rig</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono mk-badge-amber">
                <?= count($kontrakList) ?>
            </span>
        </button>

        <button type="button" onclick="switchMainTab('bobot')" id="mainTabBtnBobot"
                class="mk-tab-btn px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 cursor-pointer <?= ($activeTab === 'bobot') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-sliders"></i>
            <span>Pengaturan Bobot SBWC (11 Pos) &amp; UNPAID (2 Pos)</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono mk-badge-emerald">
                Acuan Excel 2026
            </span>
        </button>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 1: DAFTAR KONTRAK PAYUNG & ARMADA -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabKontrak" class="space-y-6 <?= ($activeTab === 'bobot') ? 'hidden' : '' ?>">
        <!-- KPI SUMMARY CARDS -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
            <!-- 1. Total Kontrak -->
            <div class="mk-surface-card p-4 relative overflow-hidden group">
                <div class="absolute -right-3 -bottom-3 opacity-5 text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <p class="text-[11px] font-mono mk-muted uppercase tracking-wider font-semibold">Total Kontrak</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold mk-title font-mono"><?= (int)$kpiSummary['total_kontrak'] ?></span>
                    <span class="text-xs mk-muted font-medium">Paket</span>
                </div>
                <p class="text-[11px] mk-muted mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    Semua kontrak payung terdaftar
                </p>
            </div>

            <!-- 2. Kontrak Aktif -->
            <div class="mk-surface-card p-4 border-l-4 !border-l-emerald-500 relative overflow-hidden group">
                <div class="absolute -right-3 -bottom-3 text-emerald-500 opacity-10 text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <p class="text-[11px] font-mono text-emerald-500 uppercase tracking-wider font-semibold">Kontrak Aktif</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-emerald-500 font-mono"><?= (int)$kpiSummary['aktif'] ?></span>
                    <span class="text-xs text-emerald-500/80 font-medium">Berjalan</span>
                </div>
                <p class="text-[11px] text-emerald-500/80 mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Masa berlaku &gt; 60 hari
                </p>
            </div>

            <!-- 3. Akan Habis (< 60 Hari) -->
            <div class="mk-surface-card p-4 border-l-4 !border-l-amber-500 relative overflow-hidden group">
                <div class="absolute -right-3 -bottom-3 text-amber-500 opacity-10 text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-mono text-amber-500 uppercase tracking-wider font-semibold">Akan Habis</p>
                    <?php if ((int)$kpiSummary['akan_habis'] > 0): ?>
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500 text-slate-950 animate-pulse">PERLU ADDENDUM</span>
                    <?php endif; ?>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-amber-500 font-mono"><?= (int)$kpiSummary['akan_habis'] ?></span>
                    <span class="text-xs text-amber-500/80 font-medium">Paket</span>
                </div>
                <p class="text-[11px] text-amber-500/80 mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Sisa waktu &le; 60 hari
                </p>
            </div>

            <!-- 4. Kontrak Expired -->
            <div class="mk-surface-card p-4 border-l-4 !border-l-rose-500 relative overflow-hidden group">
                <div class="absolute -right-3 -bottom-3 text-rose-500 opacity-10 text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <p class="text-[11px] font-mono text-rose-500 uppercase tracking-wider font-semibold">Kedaluwarsa</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-rose-500 font-mono"><?= (int)$kpiSummary['expired'] ?></span>
                    <span class="text-xs text-rose-500/80 font-medium">Expired</span>
                </div>
                <p class="text-[11px] text-rose-500/80 mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    Masa kontrak telah habis
                </p>
            </div>

            <!-- 5. Rig Terkontrak Ratio -->
            <div class="mk-surface-card p-4 relative overflow-hidden group col-span-2 sm:col-span-2 lg:col-span-1">
                <div class="absolute -right-3 -bottom-3 text-cyan-500 opacity-10 text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-oil-well"></i>
                </div>
                <p class="text-[11px] font-mono text-cyan-500 uppercase tracking-wider font-semibold">Rig Terkontrak</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold mk-title font-mono"><?= (int)$kpiSummary['rig_terkontrak'] ?></span>
                    <span class="text-xs mk-muted font-medium">/ <?= (int)$kpiSummary['total_rig'] ?> Rig</span>
                    <span class="ml-auto text-xs font-mono font-bold text-cyan-500"><?= $kpiSummary['persen_terkontrak'] ?>%</span>
                </div>
                <div class="w-full h-1.5 mk-progress-track rounded-full mt-3 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full" style="width: <?= min(100, $kpiSummary['persen_terkontrak']) ?>%"></div>
                </div>
            </div>
        </div>

        <!-- FILTER & SEARCH TOOLBAR -->
        <div class="mk-surface-card p-3 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 flex-wrap">
                <button type="button" onclick="filterKontrak('all')" id="btnFilterAll"
                        class="filter-pill active px-3.5 py-2 rounded-xl text-xs font-semibold font-mono">
                    Semua Kontrak (<?= count($kontrakList) ?>)
                </button>
                <button type="button" onclick="filterKontrak('Aktif')" id="btnFilterAktif"
                        class="filter-pill px-3.5 py-2 rounded-xl text-xs font-semibold font-mono">
                    Aktif (<?= (int)$kpiSummary['aktif'] ?>)
                </button>
                <button type="button" onclick="filterKontrak('Akan Habis')" id="btnFilterAkanHabis"
                        class="filter-pill px-3.5 py-2 rounded-xl text-xs font-semibold font-mono">
                    Akan Habis (<?= (int)$kpiSummary['akan_habis'] ?>)
                </button>
                <button type="button" onclick="filterKontrak('Expired')" id="btnFilterExpired"
                        class="filter-pill px-3.5 py-2 rounded-xl text-xs font-semibold font-mono">
                    Expired (<?= (int)$kpiSummary['expired'] ?>)
                </button>
            </div>

            <div class="relative min-w-[260px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 mk-muted text-xs"></i>
                <input type="text" id="searchInputKontrak" onkeyup="searchKontrakLive()"
                       placeholder="Cari nomor, nama kontrak, atau klien..."
                       class="mk-input w-full h-10 pl-9 pr-4 text-xs font-medium">
            </div>
        </div>

        <!-- DAFTAR KONTRAK -->
        <?php if (empty($kontrakList)): ?>
            <div class="mk-surface-card p-12 text-center space-y-3">
                <div class="w-14 h-14 mx-auto rounded-2xl mk-badge-amber flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <h3 class="text-base font-bold mk-title">Belum Ada Kontrak Terdaftar</h3>
                <p class="text-xs mk-sec max-w-md mx-auto">
                    Silakan buat kontrak payung baru dan pasangkan armada rig untuk mengaktifkan pemantauan durasi dan sinkronisasi ODR.
                </p>
                <button type="button" onclick="openModalTambahKontrak()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs cursor-pointer">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Kontrak Sekarang
                </button>
            </div>
        <?php else: ?>
            <div class="space-y-4" id="kontrakContainer">
                <?php foreach ($kontrakList as $k): ?>
                    <?php
                    $sisaHari = (int)$k['sisa_hari'];
                    $badgeStyle = 'mk-badge-blue';
                    $badgeText  = 'Status: ' . $k['status_dinamis'];
                    $progressColor = 'from-emerald-500 to-teal-400';
                    $cardHighlight = '';

                    if ($k['status_dinamis'] === 'Aktif') {
                        $badgeStyle  = 'mk-badge-emerald';
                        $badgeText   = "Masa Aktif: Sisa {$sisaHari} Hari (Aman)";
                        $progressColor = 'from-emerald-500 to-teal-400';
                    } elseif ($k['status_dinamis'] === 'Akan Habis') {
                        $cardHighlight = '!border-amber-500/60 shadow-lg';
                        $badgeStyle  = 'mk-badge-amber animate-pulse';
                        $badgeText   = "PERHATIAN: Sisa {$sisaHari} Hari (Segera Berakhir)";
                        $progressColor = 'from-amber-500 to-orange-400';
                    } elseif ($k['status_dinamis'] === 'Expired') {
                        $cardHighlight = '!border-rose-500/50';
                        $badgeStyle  = 'mk-badge-rose';
                        $hariLewat   = abs($sisaHari);
                        $badgeText   = "KONTRAK BERAKHIR ({$hariLewat} hari lalu)";
                        $progressColor = 'from-rose-500 to-red-600';
                    }
                    ?>
                    <div class="kontrak-card mk-surface-card p-5 sm:p-6 transition-all space-y-5 <?= $cardHighlight ?>"
                         data-status="<?= $k['status_dinamis'] ?>"
                         data-search="<?= strtolower(esc($k['nomor_kontrak'] . ' ' . $k['nama_kontrak'] . ' ' . $k['klien'])) ?>">
                        
                        <!-- Top Bar -->
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b mk-divider pb-4">
                            <div class="flex items-start sm:items-center gap-3 flex-wrap">
                                <span class="px-3 py-1 rounded-xl mk-badge-amber font-mono text-xs font-bold flex items-center gap-2">
                                    <i class="fa-solid fa-file-signature text-amber-500"></i>
                                    <?= esc($k['nomor_kontrak']) ?>
                                </span>

                                <span class="px-2.5 py-1 rounded-lg mk-sub-box text-xs font-medium flex items-center gap-1.5">
                                    <i class="fa-solid fa-building mk-muted text-[10px]"></i>
                                    <?= esc($k['klien']) ?>
                                </span>

                                <span class="px-3 py-1 rounded-xl text-xs font-mono font-bold flex items-center gap-2 <?= $badgeStyle ?>">
                                    <i class="fa-solid <?= $k['status_dinamis'] === 'Aktif' ? 'fa-circle-check' : ($k['status_dinamis'] === 'Akan Habis' ? 'fa-triangle-exclamation' : 'fa-clock-rotate-left') ?>"></i>
                                    <?= $badgeText ?>
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2 flex-wrap ml-auto">
                                <button type="button" onclick="openModalPerpanjang(<?= htmlspecialchars(json_encode($k), ENT_QUOTES, 'UTF-8') ?>)"
                                        class="h-9 px-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs flex items-center gap-2 transition-all shadow-md shadow-blue-950/20 cursor-pointer">
                                    <i class="fa-solid fa-calendar-plus text-xs"></i>
                                    <span>Perpanjang (Addendum)</span>
                                </button>

                                <button type="button" onclick="openModalPasangRig(<?= (int)$k['id'] ?>, '<?= esc($k['nomor_kontrak'], 'js') ?>')"
                                        class="h-9 px-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs flex items-center gap-1.5 transition-all cursor-pointer">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                    <span>+ Pasang Rig</span>
                                </button>

                                <button type="button" onclick="openModalHistory(<?= (int)$k['id'] ?>, '<?= esc($k['nomor_kontrak'], 'js') ?>')"
                                        class="mk-btn-sec h-9 px-3 text-xs font-medium flex items-center gap-1.5 transition-all cursor-pointer">
                                    <i class="fa-solid fa-clock-rotate-left text-xs mk-muted"></i>
                                    <span>Riwayat</span>
                                </button>

                                <form action="<?= base_url('master-kontrak/hapus/' . $k['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kontrak <?= esc($k['nomor_kontrak']) ?>? Seluruh relasi rig pada kontrak ini akan dilepas.')" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" title="Hapus Kontrak" class="h-9 w-9 rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white text-xs border border-rose-500/20 flex items-center justify-center transition-all cursor-pointer">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Title & Description -->
                        <div>
                            <h2 class="text-base sm:text-lg font-bold mk-title leading-snug">
                                <?= esc($k['nama_kontrak']) ?>
                            </h2>
                            <?php if (!empty($k['keterangan'])): ?>
                                <p class="text-xs mk-sec mt-1 leading-relaxed">
                                    <?= esc($k['keterangan']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Timeline (Clean Sub-Box) -->
                        <div class="mk-sub-box p-3.5 sm:p-4 space-y-2.5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs mk-sec gap-1.5 font-mono">
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-calendar-days text-amber-500"></i>
                                    <span>Mulai: <strong class="mk-title"><?= date('d M Y', strtotime($k['tanggal_mulai'])) ?></strong></span>
                                    <span class="mk-muted">&rarr;</span>
                                    <span>Selesai: <strong class="mk-title"><?= date('d M Y', strtotime($k['tanggal_selesai'])) ?></strong></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span>Total Durasi: <strong class="mk-title"><?= number_format($k['durasi_total'], 0, ',', '.') ?> Hari</strong></span>
                                    <span class="mk-muted">|</span>
                                    <span>Berjalan: <strong class="text-amber-500 font-bold"><?= $k['persen_berjalan'] ?>%</strong></span>
                                </div>
                            </div>
                            <div class="w-full h-2.5 mk-progress-track rounded-full overflow-hidden p-0.5 border mk-divider">
                                <div class="h-full rounded-full bg-gradient-to-r <?= $progressColor ?> transition-all duration-500"
                                     style="width: <?= min(100, $k['persen_berjalan']) ?>%"></div>
                            </div>
                        </div>

                        <!-- Rigs Grid -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-mono font-semibold mk-muted uppercase tracking-wider flex items-center gap-2">
                                    <i class="fa-solid fa-oil-well text-amber-500"></i>
                                    Armada Rig Terpasang (<?= count($k['rigs']) ?> Rig)
                                </p>
                                <p class="text-xs font-mono mk-muted">
                                    Total ODR Harian: <strong class="text-emerald-500 text-sm font-bold">Rp <?= number_format($k['total_odr_harian'], 0, ',', '.') ?></strong> / hari
                                </p>
                            </div>

                            <?php if (empty($k['rigs'])): ?>
                                <div class="mk-sub-box p-4 border-dashed text-center text-xs mk-muted">
                                    Belum ada armada rig yang dipasangkan ke kontrak ini. Klik tombol <strong>"Pasang Rig"</strong> di kanan atas.
                                </div>
                            <?php else: ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                                    <?php foreach ($k['rigs'] as $rig): ?>
                                        <div class="mk-rig-card p-3.5 flex flex-col justify-between space-y-2.5 group">
                                            <div class="flex items-start justify-between gap-2">
                                                <div>
                                                    <span class="text-sm font-bold font-mono mk-title group-hover:text-amber-500 transition-colors">
                                                        <?= esc($rig['kode_rig']) ?>
                                                    </span>
                                                    <p class="text-[11px] mk-muted truncate max-w-[150px]">
                                                        <?= esc($rig['nama_rig']) ?>
                                                    </p>
                                                </div>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold mk-badge-emerald">
                                                    Aktif
                                                </span>
                                            </div>

                                            <div class="border-t mk-divider pt-2">
                                                <p class="text-[10px] font-mono mk-muted uppercase">Tarif ODR Kontrak</p>
                                                <p class="text-xs sm:text-sm font-extrabold font-mono text-emerald-500">
                                                    Rp <?= number_format((float)$rig['odr'], 0, ',', '.') ?>
                                                    <span class="text-[10px] mk-muted font-normal">/hr</span>
                                                </p>
                                            </div>

                                            <div class="flex items-center gap-1.5 pt-1">
                                                <button type="button" 
                                                        onclick="openModalUbahOdr(<?= (int)$k['id'] ?>, <?= (int)$rig['rig_id'] ?>, '<?= esc($rig['kode_rig'], 'js') ?>', <?= (float)$rig['odr'] ?>)"
                                                        class="flex-1 h-8 rounded-lg bg-amber-500/15 hover:bg-amber-500 text-amber-600 dark:text-amber-300 hover:text-white font-semibold text-[11px] border border-amber-500/30 flex items-center justify-center gap-1.5 transition-all cursor-pointer">
                                                    <i class="fa-solid fa-pen text-[10px]"></i>
                                                    <span>Ubah ODR</span>
                                                </button>

                                                <form action="<?= base_url('master-kontrak/lepas-rig') ?>" method="POST" onsubmit="return confirm('Lepaskan rig <?= esc($rig['kode_rig']) ?> dari kontrak <?= esc($k['nomor_kontrak']) ?>?')" class="inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="kontrak_id" value="<?= $k['id'] ?>">
                                                    <input type="hidden" name="rig_id" value="<?= $rig['rig_id'] ?>">
                                                    <button type="submit" title="Lepaskan Rig dari Kontrak" class="h-8 w-8 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white border border-rose-500/20 flex items-center justify-center text-xs transition-all cursor-pointer">
                                                        <i class="fa-solid fa-link-slash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 2: PENGATURAN BOBOT SBWC (11 POS) & UNPAID (2 POS) + SIMULATOR -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabBobot" class="space-y-6 <?= ($activeTab !== 'bobot') ? 'hidden' : '' ?>">
        
        <!-- BANNER REFERENSI PERHITUNGAN EXCEL -->
        <div class="mk-surface-card p-5 border-l-4 !border-l-blue-500 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b mk-divider pb-3">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl mk-badge-blue">
                        <i class="fa-solid fa-calculator text-lg"></i>
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold mk-title flex items-center gap-2">
                            <span>Formula Definitif Perhitungan Revenue Berdasarkan Acuan Excel Oktober 2026</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold mk-badge-blue">100% PRESISI</span>
                        </h2>
                        <p class="text-xs mk-sec">Kalkulasi akhir pendapatan (Actual Revenue) dihitung berdasarkan proporsi bobot dari tarif per jam penuh (ODR / 24.0 Jam)</p>
                    </div>
                </div>

                <form action="<?= base_url('master-kontrak/bobot/reset') ?>" method="POST" onsubmit="return confirm('Reset seluruh bobot ke standar acuan Excel Oktober 2026?')" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="mk-btn-sec h-10 px-4 text-xs font-semibold flex items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-rotate-left text-amber-500"></i>
                        <span>Reset ke Standar Excel</span>
                    </button>
                </form>
            </div>

            <!-- Formula Grid Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                <div class="mk-sub-box p-3">
                    <span class="text-[10px] font-mono text-emerald-500 font-bold uppercase block">01 // Operasi Penuh (OPS)</span>
                    <p class="text-sm font-bold mk-title font-mono mt-1">Tarif = (ODR / 24) &times; 100%</p>
                    <p class="text-[11px] mk-muted mt-0.5">Pendapatan produktif normal saat rig bekerja.</p>
                </div>
                <div class="mk-sub-box p-3">
                    <span class="text-[10px] font-mono text-sky-500 font-bold uppercase block">02 // Moving In &amp; Rig Up (MIRU)</span>
                    <p class="text-sm font-bold mk-title font-mono mt-1">Tarif = Rate OPS &times; 75%</p>
                    <p class="text-[11px] mk-muted mt-0.5">Mobilisasi rig up, rig down, dan moving out.</p>
                </div>
                <div class="mk-sub-box p-3">
                    <span class="text-[10px] font-mono text-amber-500 font-bold uppercase block">03 // SBWC (Cuaca 75% | Klien 65%)</span>
                    <p class="text-sm font-bold mk-title font-mono mt-1">Tarif = Rate OPS &times; Bobot Pos</p>
                    <p class="text-[11px] mk-muted mt-0.5">Standby hujan lebat (75%), well pad, 3rd party (65%).</p>
                </div>
                <div class="mk-sub-box p-3">
                    <span class="text-[10px] font-mono text-rose-500 font-bold uppercase block">04 // UNPAID NPT (Rig &amp; Tools)</span>
                    <p class="text-sm font-bold mk-title font-mono mt-1">Tarif = Rate OPS &times; 0% (Rp 0)</p>
                    <p class="text-[11px] mk-muted mt-0.5">Kerusakan internal alat rig atau kelalaian personel.</p>
                </div>
            </div>
        </div>

        <form action="<?= base_url('master-kontrak/bobot/update') ?>" method="POST" id="formPengaturanBobot">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- KOLOM KIRI (8 COL): FORM DAFTAR 11 POS SBWC & 2 POS UNPAID -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- 11 POS SBWC (STANDBY WITH CREW) -->
                    <div class="mk-surface-card p-5 sm:p-6 border-l-4 !border-l-amber-500 space-y-4">
                        <div class="flex items-center justify-between border-b mk-divider pb-3.5">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold mk-title flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg mk-badge-amber flex items-center justify-center text-xs font-mono font-black">11</span>
                                    <span>Pos SBWC (Standby With Crew) — Acuan Excel</span>
                                </h3>
                                <p class="text-xs mk-muted mt-0.5">Kategori waktu tunggu berbayar karena faktor cuaca, izin akses, dan operasional pihak klien/vendor</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-bold mk-badge-amber">
                                Billable
                            </span>
                        </div>

                        <div class="space-y-3">
                            <?php foreach ($detailedPos['sbwc'] as $idx => $pos): ?>
                                <div class="mk-sub-box p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-1 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-black mk-badge-slate">
                                                #<?= $idx + 1 ?>
                                            </span>
                                            <span class="text-xs sm:text-sm font-bold mk-title"><?= esc($pos['nama']) ?></span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-mono font-semibold mk-badge-blue">
                                                <?= esc($pos['pos_excel']) ?>
                                            </span>
                                        </div>
                                        <p class="text-[11px] mk-sec leading-relaxed"><?= esc($pos['deskripsi']) ?></p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0 sm:w-48 justify-end">
                                        <span class="text-xs font-mono mk-muted">Bobot:</span>
                                        <div class="relative w-28">
                                            <input type="number" step="0.01" min="0" max="100"
                                                   name="bobot[<?= $pos['kode'] ?>]" 
                                                   value="<?= number_format($pos['persentase'], 2, '.', '') ?>"
                                                   class="mk-input input-bobot w-full h-10 px-3 pr-7 text-xs font-mono font-bold text-amber-500 text-right"
                                                   data-default="<?= $pos['default'] ?>"
                                                   oninput="updateSimulatorLive()">
                                            <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-mono font-bold mk-muted">%</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2 POS UNPAID (KERUSAKAN RIG & BMS TOOLS) -->
                    <div class="mk-surface-card p-5 sm:p-6 border-l-4 !border-l-rose-500 space-y-4">
                        <div class="flex items-center justify-between border-b mk-divider pb-3.5">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold mk-title flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg mk-badge-rose flex items-center justify-center text-xs font-mono font-black">2</span>
                                    <span>Pos NPT UNPAID (Kerusakan Internal Rig &amp; Tools)</span>
                                </h3>
                                <p class="text-xs mk-muted mt-0.5">Downtime akibat kendala internal yang tidak dibayarkan (tarif jam = Rp 0)</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-bold mk-badge-rose">
                                Non-Billable (0%)
                            </span>
                        </div>

                        <div class="space-y-3">
                            <?php foreach ($detailedPos['unpaid'] as $idx => $pos): ?>
                                <div class="mk-sub-box p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-1 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-black mk-badge-slate">
                                                #<?= $idx + 1 ?>
                                            </span>
                                            <span class="text-xs sm:text-sm font-bold mk-title"><?= esc($pos['nama']) ?></span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-mono font-semibold mk-badge-rose">
                                                <?= esc($pos['pos_excel']) ?>
                                            </span>
                                        </div>
                                        <p class="text-[11px] mk-sec leading-relaxed"><?= esc($pos['deskripsi']) ?></p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0 sm:w-48 justify-end">
                                        <span class="text-xs font-mono mk-muted">Bobot:</span>
                                        <div class="relative w-28">
                                            <input type="number" step="0.01" min="0" max="100"
                                                   name="bobot[<?= $pos['kode'] ?>]" 
                                                   value="<?= number_format($pos['persentase'], 2, '.', '') ?>"
                                                   class="mk-input input-bobot w-full h-10 px-3 pr-7 text-xs font-mono font-bold text-rose-500 text-right"
                                                   data-default="<?= $pos['default'] ?>"
                                                   oninput="updateSimulatorLive()">
                                            <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-mono font-bold mk-muted">%</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- POS OPERASI UTAMA & TARGET RASIO -->
                    <div class="mk-surface-card p-5 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between border-b mk-divider pb-3">
                            <h3 class="text-sm sm:text-base font-bold mk-title flex items-center gap-2">
                                <i class="fa-solid fa-gauge text-cyan-500"></i>
                                <span>Pos Operasional Utama &amp; Target Rasio Revenue Bulanan</span>
                            </h3>
                            <span class="text-xs font-mono mk-muted">Parameter KPI</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <?php foreach ($detailedPos['operasi'] as $pos): ?>
                                <div class="mk-sub-box p-3.5 flex items-center justify-between gap-3">
                                    <div>
                                        <span class="text-xs font-bold mk-title block"><?= esc($pos['nama']) ?></span>
                                        <span class="text-[11px] mk-muted"><?= esc($pos['pos_excel']) ?></span>
                                    </div>
                                    <div class="relative w-24">
                                        <input type="number" step="0.01" min="0" max="100"
                                               name="bobot[<?= $pos['kode'] ?>]" 
                                               value="<?= number_format($pos['persentase'], 2, '.', '') ?>"
                                               class="mk-input input-bobot w-full h-9 px-2.5 pr-6 text-xs font-mono font-bold text-cyan-500 text-right"
                                               data-default="<?= $pos['default'] ?>"
                                               oninput="updateSimulatorLive()">
                                        <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-mono mk-muted">%</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <div class="mk-sub-box p-3.5 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-xs font-bold mk-title block">Target Revenue Reguler (92%)</span>
                                    <span class="text-[11px] mk-muted">Armada BMS 01 s/d 09, BMS 16</span>
                                </div>
                                <div class="relative w-24">
                                    <input type="number" step="0.01" min="0" max="100"
                                           name="bobot[target_revenue_standard]" 
                                           value="<?= number_format($bobotMap['target_revenue_standard'] ?? 92.0, 2, '.', '') ?>"
                                           class="mk-input w-full h-9 px-2.5 pr-6 text-xs font-mono font-bold text-emerald-500 text-right">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-mono mk-muted">%</span>
                                </div>
                            </div>

                            <div class="mk-sub-box p-3.5 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-xs font-bold mk-title block">Target Revenue Armada Utama (94%)</span>
                                    <span class="text-[11px] mk-muted">Armada BMS 10, 11, 15, 17 s/d 21</span>
                                </div>
                                <div class="relative w-24">
                                    <input type="number" step="0.01" min="0" max="100"
                                           name="bobot[target_revenue_high]" 
                                           value="<?= number_format($bobotMap['target_revenue_high'] ?? 94.0, 2, '.', '') ?>"
                                           class="mk-input w-full h-9 px-2.5 pr-6 text-xs font-mono font-bold text-emerald-500 text-right">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-mono mk-muted">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTON BAR -->
                    <div class="mk-surface-card p-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                        <p class="text-xs mk-sec flex items-center">
                            <i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2 shrink-0"></i>
                            Perubahan bobot akan langsung memicu rekalkulasi seluruh ringkasan KPI bulanan secara otomatis.
                        </p>
                        <button type="submit" 
                                class="h-12 px-6 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold text-xs sm:text-sm shadow-xl shadow-emerald-950/30 flex items-center justify-center gap-2.5 transition-all cursor-pointer shrink-0">
                            <i class="fa-solid fa-floppy-disk text-base"></i>
                            <span>Simpan Perubahan Bobot &amp; Hitung Ulang Semua Modul</span>
                        </button>
                    </div>
                </div>

                <!-- KOLOM KANAN (4 COL): LIVE BREAKDOWN SIMULATOR -->
                <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-4">
                    <div class="mk-surface-card p-5 sm:p-6 border-l-4 !border-l-cyan-500 space-y-4 shadow-xl">
                        <div class="flex items-center justify-between border-b mk-divider pb-3">
                            <div class="flex items-center gap-2">
                                <span class="p-2 rounded-lg mk-badge-blue">
                                    <i class="fa-solid fa-wand-magic-sparkles text-sm"></i>
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold mk-title">Live Simulator Breakdown</h3>
                                    <p class="text-[11px] mk-muted">Uji langsung akurasi formula dengan nilai ODR riil</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pilih Rig & ODR -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider">
                                Pilih Contoh Armada Rig:
                            </label>
                            <select id="simSelectRig" onchange="onSimRigChange()" 
                                    class="mk-input w-full h-10 px-3 text-xs font-bold cursor-pointer">
                                <?php foreach ($rigs as $r): ?>
                                    <option value="<?= $r['id'] ?>" data-odr="<?= $r['odr'] ?>" <?= ($r['kode'] === 'BMS#21' || $r['kode'] === 'BMS 21') ? 'selected' : '' ?>>
                                        <?= esc($r['kode']) ?> (ODR: Rp <?= number_format($r['odr'], 0, ',', '.') ?> / hr)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- ODR Display -->
                        <div class="mk-sub-box p-3.5 space-y-2">
                            <div class="flex items-center justify-between text-xs font-mono">
                                <span class="mk-muted">Tarif ODR / Hari:</span>
                                <strong class="text-emerald-500 text-sm font-bold" id="simOdrDisplay">Rp 86.200.000</strong>
                            </div>
                            <div class="flex items-center justify-between text-xs font-mono">
                                <span class="mk-muted">Tarif 1 Jam OPS (100%):</span>
                                <strong class="text-cyan-500" id="simRateOpsDisplay">Rp 3.591.667 / j</strong>
                            </div>
                            <div class="flex items-center justify-between text-xs font-mono">
                                <span class="mk-muted">Tarif 1 Jam MIRU (75%):</span>
                                <strong class="text-sky-500" id="simRateMiruDisplay">Rp 2.693.750 / j</strong>
                            </div>
                        </div>

                        <!-- Quick Hours Inputs -->
                        <div class="space-y-2.5">
                            <p class="text-[11px] font-mono font-bold mk-muted uppercase tracking-wider">Simulasi Jam Operasi:</p>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <span class="text-[10px] font-mono mk-muted">Jam OPS:</span>
                                    <input type="number" step="0.25" min="0" id="simJamOps" value="137.25" oninput="updateSimulatorLive()"
                                           class="mk-input w-full h-8 px-2 text-xs font-mono text-right">
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono mk-muted">Jam MIRU:</span>
                                    <input type="number" step="0.25" min="0" id="simJamMiru" value="90.25" oninput="updateSimulatorLive()"
                                           class="mk-input w-full h-8 px-2 text-xs font-mono text-right">
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono mk-muted">SBWC Hujan (75%):</span>
                                    <input type="number" step="0.25" min="0" id="simJamRain" value="3.50" oninput="updateSimulatorLive()"
                                           class="mk-input w-full h-8 px-2 text-xs font-mono text-right">
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono mk-muted">SBWC Jalan (75%):</span>
                                    <input type="number" step="0.25" min="0" id="simJamRoad" value="1.00" oninput="updateSimulatorLive()"
                                           class="mk-input w-full h-8 px-2 text-xs font-mono text-right">
                                </div>
                                <div class="col-span-2">
                                    <span class="text-[10px] font-mono mk-muted">SBWC Klien Lainnya (65%):</span>
                                    <input type="number" step="0.25" min="0" id="simJamOtherSbwc" value="1.50" oninput="updateSimulatorLive()"
                                           class="mk-input w-full h-8 px-2 text-xs font-mono text-right">
                                </div>
                            </div>
                        </div>

                        <!-- Breakdown Hasil Kalkulasi -->
                        <div class="mk-sub-box p-3.5 space-y-2">
                            <p class="text-[10px] font-mono font-bold mk-muted uppercase tracking-wider border-b mk-divider pb-1">
                                Breakdown Revenue Terhitung:
                            </p>
                            <div class="space-y-1.5 text-xs font-mono">
                                <div class="flex items-center justify-between mk-sec">
                                    <span>OPS (<span id="simOpsJamTxt">137.25</span>j):</span>
                                    <strong class="mk-title" id="simRevOpsTxt">Rp 492.956.250</strong>
                                </div>
                                <div class="flex items-center justify-between mk-sec">
                                    <span>MIRU (<span id="simMiruJamTxt">90.25</span>j):</span>
                                    <strong class="mk-title" id="simRevMiruTxt">Rp 243.110.938</strong>
                                </div>
                                <div class="flex items-center justify-between mk-sec">
                                    <span>SBWC 75% (<span id="simSbwc75JamTxt">4.50</span>j):</span>
                                    <strong class="mk-title" id="simRevSbwc75Txt">Rp 12.121.875</strong>
                                </div>
                                <div class="flex items-center justify-between mk-sec">
                                    <span>SBWC 65% (<span id="simSbwc65JamTxt">1.50</span>j):</span>
                                    <strong class="mk-title" id="simRevSbwc65Txt">Rp 3.501.875</strong>
                                </div>
                            </div>

                            <div class="border-t mk-divider pt-2 mt-2 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] font-mono mk-muted uppercase block">Total Pendapatan:</span>
                                    <span class="text-[11px] font-mono mk-sec" id="simTotalJamTxt">233.50 Jam</span>
                                </div>
                                <strong class="text-emerald-500 text-base font-extrabold font-mono" id="simTotalRevTxt">
                                    Rp 751.690.938
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════ -->
<!-- MODALS (TAMBAH KONTRAK, PERPANJANG, UBAH ODR, PASANG RIG, RIWAYAT) -->
<!-- ═══════════════════════════════════════════════════════════════════════ -->

<!-- MODAL 1: TAMBAH KONTRAK BARU -->
<div id="modalTambahKontrak" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm" onclick="closeModalTambahKontrak()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="mk-modal-box relative w-full max-w-3xl rounded-2xl shadow-2xl p-6 sm:p-7 space-y-6">
            <div class="flex items-center justify-between border-b mk-divider pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl mk-badge-emerald">
                        <i class="fa-solid fa-file-circle-plus text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold mk-title">Tambah Kontrak Payung Rig Baru</h3>
                        <p class="text-xs mk-muted">Daftarkan paket kontrak kerja sama dan alokasikan armada rig terkait</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalTambahKontrak()" class="mk-muted hover:mk-title p-2 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="<?= base_url('master-kontrak/simpan') ?>" method="POST" class="space-y-5">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                            Nomor Kontrak <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nomor_kontrak" required
                               placeholder="Contoh: CTR-BMS-PHR-2026-002"
                               class="mk-input w-full h-11 px-3.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                            Klien / Operator Minyak <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="klien" required value="PT. Pertamina Hulu Rokan (PHR)"
                               placeholder="Contoh: PT. Pertamina Hulu Rokan (PHR)"
                               class="mk-input w-full h-11 px-3.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                        Nama / Judul Pekerjaan Kontrak <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nama_kontrak" required
                           placeholder="Contoh: Kontrak Penyediaan Jasa Rig Pemboran & Kerja Ulang WK Rokan"
                           class="mk-input w-full h-11 px-3.5 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                            Tanggal Mulai Kontrak <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="tanggal_mulai" required value="<?= date('Y-01-01') ?>"
                               class="mk-input w-full h-11 px-3.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                            Tanggal Selesai (Masa Berakhir) <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="tanggal_selesai" required value="<?= date('Y-12-31') ?>"
                               class="mk-input w-full h-11 px-3.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                        Catatan &amp; Ruang Lingkup Kontrak
                    </label>
                    <textarea name="keterangan" rows="2"
                              placeholder="Deskripsi ruang lingkup, lokasi operasi, atau catatan khusus..."
                              class="mk-input w-full p-3 text-xs"></textarea>
                </div>

                <!-- Pasangkan Armada Rig ke Kontrak -->
                <div class="space-y-3 border-t mk-divider pt-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-mono font-semibold mk-title uppercase tracking-wider">
                                Pasangkan Satu atau Beberapa Rig ke Kontrak Ini
                            </p>
                            <p class="text-[11px] mk-muted">Centang rig yang ingin dimasukkan ke dalam kontrak ini dan tentukan nilai ODR-nya</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleSelectAllRigs(true)" class="text-[11px] font-mono text-emerald-500 hover:underline cursor-pointer">Pilih Semua</button>
                            <span class="mk-muted">|</span>
                            <button type="button" onclick="toggleSelectAllRigs(false)" class="text-[11px] font-mono mk-muted hover:underline cursor-pointer">Batal Semua</button>
                        </div>
                    </div>

                    <div class="max-h-60 overflow-y-auto space-y-2 pr-1 custom-scrollbar">
                        <?php foreach ($rigs as $r): ?>
                            <div class="mk-sub-box p-3 flex items-center justify-between gap-3 hover:border-amber-500/40 transition-colors">
                                <label class="flex items-center gap-3 cursor-pointer flex-1">
                                    <input type="checkbox" name="rig_ids[]" value="<?= $r['id'] ?>" class="rig-checkbox w-4 h-4 rounded text-emerald-500 accent-emerald-500">
                                    <div>
                                        <span class="text-xs font-bold font-mono mk-title"><?= esc($r['kode']) ?></span>
                                        <span class="text-[11px] mk-muted ml-1.5">(<?= esc($r['nama_rig']) ?>)</span>
                                    </div>
                                </label>

                                <div class="flex items-center gap-2 w-48">
                                    <span class="text-[10px] font-mono mk-muted">ODR (Rp):</span>
                                    <input type="text" name="odr_<?= $r['id'] ?>" value="<?= number_format((float)$r['odr'], 0, ',', '.') ?>"
                                           class="odr-input mk-input w-full h-8 px-2.5 text-xs font-mono text-emerald-500 font-bold text-right">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t mk-divider">
                    <button type="button" onclick="closeModalTambahKontrak()"
                            class="mk-btn-sec h-11 px-5 text-xs font-bold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-11 px-6 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold text-xs shadow-lg shadow-emerald-950/30 flex items-center gap-2 transition-all cursor-pointer">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan &amp; Aktifkan Kontrak</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 2: PERPANJANG KONTRAK (ADDENDUM / RENEWAL) -->
<div id="modalPerpanjang" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm" onclick="closeModalPerpanjang()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="mk-modal-box relative w-full max-w-2xl rounded-2xl shadow-2xl p-6 sm:p-7 space-y-6">
            <div class="flex items-center justify-between border-b mk-divider pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl mk-badge-blue">
                        <i class="fa-solid fa-calendar-plus text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold mk-title">Perpanjang Masa Kontrak (Addendum)</h3>
                        <p class="text-xs mk-muted" id="renNomorNamaKontrak">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalPerpanjang()" class="mk-muted hover:mk-title p-2 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="<?= base_url('master-kontrak/perpanjang') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="kontrak_id" id="renKontrakId">

                <div class="mk-sub-box p-3.5 flex items-center gap-3 text-xs font-mono">
                    <i class="fa-solid fa-circle-info text-blue-500 text-sm"></i>
                    <span class="mk-sec" id="renCurrentTglSelesai">Masa Berakhir Saat Ini: -</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                            Nomor Dokumen Addendum <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nomor_addendum" id="renNomorAddendum" required
                               placeholder="Contoh: ADD-01/CTR-BMS-PHR-2026-001"
                               class="mk-input w-full h-11 px-3.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                            Tanggal Selesai Baru (Perpanjangan) <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="tanggal_selesai_baru" id="renTglSelesaiBaru" required
                               class="mk-input w-full h-11 px-3.5 text-sm">
                    </div>
                </div>

                <div class="space-y-2.5 border-t mk-divider pt-4">
                    <p class="text-xs font-mono font-semibold mk-title uppercase tracking-wider">
                        Penyesuaian Tarif ODR Armada (Opsional pada Addendum)
                    </p>
                    <p class="text-[11px] mk-muted">
                        Jika addendum menyepakati perubahan tarif ODR, ubah nilai di bawah. Perubahan ini akan langsung otomatis menyinkronkan seluruh modul.
                    </p>
                    <div id="renRigsContainer" class="space-y-2 max-h-48 overflow-y-auto pr-1 custom-scrollbar"></div>
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                        Alasan / Catatan Perpanjangan Addendum
                    </label>
                    <textarea name="keterangan_addendum" rows="2"
                              placeholder="Alasan perpanjangan kontrak, persetujuan amandemen dari klien..."
                              class="mk-input w-full p-3 text-xs"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t mk-divider">
                    <button type="button" onclick="closeModalPerpanjang()"
                            class="mk-btn-sec h-11 px-5 text-xs font-bold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-11 px-6 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white font-bold text-xs shadow-lg shadow-blue-950/30 flex items-center gap-2 transition-all cursor-pointer">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>Simpan Perpanjangan Kontrak</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 3: UBAH ODR RIG & SINKRONISASI -->
<div id="modalUbahOdr" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm" onclick="closeModalUbahOdr()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="mk-modal-box relative w-full max-w-lg rounded-2xl shadow-2xl p-6 space-y-6">
            <div class="flex items-center justify-between border-b mk-divider pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl mk-badge-amber">
                        <i class="fa-solid fa-coins text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base font-bold mk-title">Ubah Tarif ODR Armada Rig</h3>
                        <p class="text-xs mk-muted">Operator Daily Rate (ODR) dalam mata uang Rupiah</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalUbahOdr()" class="mk-muted hover:mk-title p-2 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="<?= base_url('master-kontrak/update-odr') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="kontrak_id" id="odrKontrakId">
                <input type="hidden" name="rig_id" id="odrRigId">

                <div>
                    <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                        Armada Rig
                    </label>
                    <input type="text" id="odrRigKode" disabled
                           class="mk-input w-full h-11 px-3.5 text-sm font-bold font-mono opacity-80 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                        Tarif ODR Baru (Rp / Hari) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-mono font-bold mk-muted">Rp</span>
                        <input type="text" name="odr" id="odrValueInput" required
                               placeholder="Contoh: 108.000.000"
                               class="odr-input mk-input w-full h-11 pl-11 pr-4 text-sm font-bold font-mono text-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider mb-1.5">
                        Alasan / Keterangan Penyesuaian
                    </label>
                    <input type="text" name="alasan" placeholder="Contoh: Penyesuaian addendum kontrak tahun 2026/2027"
                           class="mk-input w-full h-10 px-3.5 text-xs">
                </div>

                <div class="p-3.5 rounded-xl mk-badge-amber text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-bolt text-amber-500 mt-0.5 flex-shrink-0"></i>
                    <p class="leading-relaxed">
                        <strong>Sinkronisasi Otomatis:</strong> Nilai ODR ini akan langsung diperbarui ke database rig, dan seluruh indikator target &amp; realisasi revenue di <strong>Dashboard</strong>, <strong>Daily Report</strong>, <strong>Monthly Report</strong>, serta <strong>Rekap Tahunan</strong> akan otomatis dihitung ulang seketika!
                    </p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t mk-divider">
                    <button type="button" onclick="closeModalUbahOdr()"
                            class="mk-btn-sec h-10 px-4 text-xs font-bold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-10 px-5 rounded-xl bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-white font-bold text-xs shadow-lg shadow-amber-950/30 flex items-center gap-2 transition-all cursor-pointer">
                        <i class="fa-solid fa-arrows-rotate"></i>
                        <span>Simpan &amp; Sinkronkan Semua Modul</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 4: PASANG RIG TAMBAHAN -->
<div id="modalPasangRig" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm" onclick="closeModalPasangRig()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="mk-modal-box relative w-full max-w-lg rounded-2xl shadow-2xl p-6 space-y-5">
            <div class="flex items-center justify-between border-b mk-divider pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl mk-badge-amber">
                        <i class="fa-solid fa-link text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base font-bold mk-title">Pasang Rig ke Kontrak</h3>
                        <p class="text-xs mk-muted" id="pasangKontrakTitle">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalPasangRig()" class="mk-muted hover:mk-title p-2 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="<?= base_url('master-kontrak/pasang-rig') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="kontrak_id" id="pasangKontrakId">

                <div class="space-y-2">
                    <label class="block text-xs font-mono font-semibold mk-sec uppercase tracking-wider">
                        Pilih Armada Rig yang Ingin Dipasangkan:
                    </label>
                    <div class="max-h-60 overflow-y-auto space-y-2 pr-1 custom-scrollbar">
                        <?php foreach ($rigs as $r): ?>
                            <div class="mk-sub-box p-3 flex items-center justify-between gap-3 hover:border-amber-500/40 transition-colors">
                                <label class="flex items-center gap-3 cursor-pointer flex-1">
                                    <input type="checkbox" name="rig_ids[]" value="<?= $r['id'] ?>" class="w-4 h-4 rounded text-amber-500 accent-amber-500">
                                    <div>
                                        <span class="text-xs font-bold font-mono mk-title"><?= esc($r['kode']) ?></span>
                                        <span class="text-[11px] mk-muted ml-1.5">(<?= esc($r['nama_rig']) ?>)</span>
                                    </div>
                                </label>

                                <div class="flex items-center gap-2 w-40">
                                    <span class="text-[10px] font-mono mk-muted">ODR:</span>
                                    <input type="text" name="odr_<?= $r['id'] ?>" value="<?= number_format((float)$r['odr'], 0, ',', '.') ?>"
                                           class="odr-input mk-input w-full h-8 px-2 text-xs font-mono text-emerald-500 font-bold text-right">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t mk-divider">
                    <button type="button" onclick="closeModalPasangRig()"
                            class="mk-btn-sec h-10 px-4 text-xs font-bold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-10 px-5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs shadow-lg shadow-amber-950/30 flex items-center gap-2 transition-all cursor-pointer">
                        <i class="fa-solid fa-link"></i>
                        <span>Pasangkan Rig Terpilih</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 5: RIWAYAT KONTRAK & ADDENDUM AUDIT -->
<div id="modalHistory" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm" onclick="closeModalHistory()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="mk-modal-box relative w-full max-w-2xl rounded-2xl shadow-2xl p-6 sm:p-7 space-y-5">
            <div class="flex items-center justify-between border-b mk-divider pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl mk-badge-blue">
                        <i class="fa-solid fa-clock-rotate-left text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold mk-title">Riwayat Perubahan &amp; Addendum Kontrak</h3>
                        <p class="text-xs mk-muted" id="histKontrakTitle">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalHistory()" class="mk-muted hover:mk-title p-2 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div id="histContentContainer" class="space-y-3 max-h-96 overflow-y-auto pr-1 custom-scrollbar">
                <!-- Loaded dynamically via JS -->
            </div>

            <div class="flex items-center justify-end pt-3 border-t mk-divider">
                <button type="button" onclick="closeModalHistory()"
                        class="mk-btn-sec h-10 px-5 text-xs font-bold cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// ═══════════════════════════════════════════════════════════════════
// SCRIPT CONTROLLER UNTUK MASTER KONTRAK & BOBOT SIMULATOR
// ═══════════════════════════════════════════════════════════════════

function switchMainTab(tab) {
    const secKontrak = document.getElementById('sectionTabKontrak');
    const secBobot   = document.getElementById('sectionTabBobot');
    const btnKontrak = document.getElementById('mainTabBtnKontrak');
    const btnBobot   = document.getElementById('mainTabBtnBobot');

    if (tab === 'bobot') {
        secKontrak.classList.add('hidden');
        secBobot.classList.remove('hidden');
        btnBobot.classList.add('is-active');
        btnKontrak.classList.remove('is-active');
        updateSimulatorLive();
    } else {
        secBobot.classList.add('hidden');
        secKontrak.classList.remove('hidden');
        btnKontrak.classList.add('is-active');
        btnBobot.classList.remove('is-active');
    }
}

// Live Simulator Handler
function onSimRigChange() {
    updateSimulatorLive();
}

function updateSimulatorLive() {
    const sel = document.getElementById('simSelectRig');
    if (!sel) return;

    const opt = sel.options[sel.selectedIndex];
    const dailyOdr = parseFloat(opt.dataset.odr) || 86200000;
    const hourlyOps = dailyOdr / 24.0;
    const hourlyMiru = hourlyOps * 0.75;

    // Tampilkan rate header
    document.getElementById('simOdrDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(dailyOdr));
    document.getElementById('simRateOpsDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(hourlyOps)) + ' / j';
    document.getElementById('simRateMiruDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(hourlyMiru)) + ' / j';

    // Ambil input bobot dinamis
    const rainPct  = parseFloat(document.querySelector('input[name="bobot[dt_hujan]"]')?.value) || 75.0;
    const roadPct  = parseFloat(document.querySelector('input[name="bobot[dt_akses_jalan]"]')?.value) || 75.0;
    const otherPct = parseFloat(document.querySelector('input[name="bobot[dt_lainnya]"]')?.value) || 65.0;

    const rateRain = hourlyOps * (rainPct / 100.0);
    const rateRoad = hourlyOps * (roadPct / 100.0);
    const rateOtherSbwc = hourlyOps * (otherPct / 100.0);

    // Ambil jam input
    const jOps   = parseFloat(document.getElementById('simJamOps')?.value) || 0;
    const jMiru  = parseFloat(document.getElementById('simJamMiru')?.value) || 0;
    const jRain  = parseFloat(document.getElementById('simJamRain')?.value) || 0;
    const jRoad  = parseFloat(document.getElementById('simJamRoad')?.value) || 0;
    const jOther = parseFloat(document.getElementById('simJamOtherSbwc')?.value) || 0;

    const revOps   = jOps * hourlyOps;
    const revMiru  = jMiru * hourlyMiru;
    const revRain  = jRain * rateRain;
    const revRoad  = jRoad * rateRoad;
    const revSbwc75 = revRain + revRoad;
    const revSbwc65 = jOther * rateOtherSbwc;

    const totalJam = jOps + jMiru + jRain + jRoad + jOther;
    const totalRev = revOps + revMiru + revSbwc75 + revSbwc65;

    const elOpsTxt = document.getElementById('simOpsJamTxt');
    const elRevOpsTxt = document.getElementById('simRevOpsTxt');
    if (elOpsTxt) elOpsTxt.textContent = jOps.toFixed(2);
    if (elRevOpsTxt) elRevOpsTxt.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(revOps));

    const elMiruTxt = document.getElementById('simMiruJamTxt');
    const elRevMiruTxt = document.getElementById('simRevMiruTxt');
    if (elMiruTxt) elMiruTxt.textContent = jMiru.toFixed(2);
    if (elRevMiruTxt) elRevMiruTxt.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(revMiru));

    const elSbwc75Txt = document.getElementById('simSbwc75JamTxt');
    const elRevSbwc75Txt = document.getElementById('simRevSbwc75Txt');
    if (elSbwc75Txt) elSbwc75Txt.textContent = (jRain + jRoad).toFixed(2);
    if (elRevSbwc75Txt) elRevSbwc75Txt.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(revSbwc75));

    const elSbwc65Txt = document.getElementById('simSbwc65JamTxt');
    const elRevSbwc65Txt = document.getElementById('simRevSbwc65Txt');
    if (elSbwc65Txt) elSbwc65Txt.textContent = jOther.toFixed(2);
    if (elRevSbwc65Txt) elRevSbwc65Txt.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(revSbwc65));

    const elTotalRevTxt = document.getElementById('simTotalRevTxt');
    const elTotalJamTxt = document.getElementById('simTotalJamTxt');
    if (elTotalRevTxt) elTotalRevTxt.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(totalRev));
    if (elTotalJamTxt) elTotalJamTxt.textContent = totalJam.toFixed(2) + ' Jam';
}

// Filter status kontrak
function filterKontrak(status) {
    document.querySelectorAll('.filter-pill').forEach(btn => btn.classList.remove('active'));
    
    if (status === 'all') {
        document.getElementById('btnFilterAll')?.classList.add('active');
    } else if (status === 'Aktif') {
        document.getElementById('btnFilterAktif')?.classList.add('active');
    } else if (status === 'Akan Habis') {
        document.getElementById('btnFilterAkanHabis')?.classList.add('active');
    } else if (status === 'Expired') {
        document.getElementById('btnFilterExpired')?.classList.add('active');
    }

    const cards = document.querySelectorAll('.kontrak-card');
    cards.forEach(card => {
        if (status === 'all' || card.dataset.status === status) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}

// Search live
function searchKontrakLive() {
    const query = document.getElementById('searchInputKontrak').value.toLowerCase().trim();
    const cards = document.querySelectorAll('.kontrak-card');
    
    cards.forEach(card => {
        const searchData = card.dataset.search || '';
        if (query === '' || searchData.includes(query)) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}

// Select all rigs checkbox helper
function toggleSelectAllRigs(check) {
    document.querySelectorAll('.rig-checkbox').forEach(cb => cb.checked = check);
}

// Auto format Rupiah pada input ODR
document.addEventListener('input', function(e) {
    if (e.target && e.target.classList.contains('odr-input')) {
        let val = e.target.value.replace(/\D/g, '');
        if (val) {
            e.target.value = new Intl.NumberFormat('id-ID').format(parseInt(val, 10));
        }
    }
});

// Modal Tambah
function openModalTambahKontrak() {
    document.getElementById('modalTambahKontrak').classList.remove('hidden');
}
function closeModalTambahKontrak() {
    document.getElementById('modalTambahKontrak').classList.add('hidden');
}

// Modal Perpanjang
function openModalPerpanjang(kontrak) {
    document.getElementById('renKontrakId').value = kontrak.id;
    document.getElementById('renNomorNamaKontrak').textContent = `${kontrak.nomor_kontrak} - ${kontrak.nama_kontrak}`;
    document.getElementById('renCurrentTglSelesai').textContent = `Masa Berakhir Saat Ini: ${kontrak.tanggal_selesai} (Sisa ${kontrak.sisa_hari} hari)`;
    
    const curEnd = new Date(kontrak.tanggal_selesai);
    curEnd.setFullYear(curEnd.getFullYear() + 1);
    const yyyy = curEnd.getFullYear();
    const mm = String(curEnd.getMonth() + 1).padStart(2, '0');
    const dd = String(curEnd.getDate()).padStart(2, '0');
    document.getElementById('renTglSelesaiBaru').value = `${yyyy}-${mm}-${dd}`;
    document.getElementById('renTglSelesaiBaru').min = kontrak.tanggal_selesai;
    
    document.getElementById('renNomorAddendum').value = `ADD-01/${kontrak.nomor_kontrak}`;

    const rigsContainer = document.getElementById('renRigsContainer');
    rigsContainer.innerHTML = '';
    if (kontrak.rigs && kontrak.rigs.length > 0) {
        kontrak.rigs.forEach(r => {
            const formattedOdr = new Intl.NumberFormat('id-ID').format(r.odr);
            const row = document.createElement('div');
            row.className = 'mk-sub-box p-2.5 flex items-center justify-between gap-3';
            row.innerHTML = `
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold font-mono mk-title">${r.kode_rig}</span>
                    <span class="text-[11px] mk-muted">(${r.nama_rig})</span>
                </div>
                <div class="flex items-center gap-2 w-48">
                    <span class="text-[10px] font-mono mk-muted">Tarif ODR:</span>
                    <input type="text" name="rig_odr[${r.rig_id}]" value="${formattedOdr}"
                           class="odr-input mk-input w-full h-8 px-2 text-xs font-mono font-bold text-emerald-500 text-right">
                </div>
            `;
            rigsContainer.appendChild(row);
        });
    } else {
        rigsContainer.innerHTML = '<div class="text-xs mk-muted p-2">Tidak ada rig aktif terpasang pada kontrak ini.</div>';
    }

    document.getElementById('modalPerpanjang').classList.remove('hidden');
}
function closeModalPerpanjang() {
    document.getElementById('modalPerpanjang').classList.add('hidden');
}

// Modal Ubah ODR
function openModalUbahOdr(kontrakId, rigId, kodeRig, currentOdr) {
    document.getElementById('odrKontrakId').value = kontrakId;
    document.getElementById('odrRigId').value = rigId;
    document.getElementById('odrRigKode').value = kodeRig;
    document.getElementById('odrValueInput').value = new Intl.NumberFormat('id-ID').format(currentOdr);
    document.getElementById('modalUbahOdr').classList.remove('hidden');
}
function closeModalUbahOdr() {
    document.getElementById('modalUbahOdr').classList.add('hidden');
}

// Modal Pasang Rig
function openModalPasangRig(kontrakId, nomorKontrak) {
    document.getElementById('pasangKontrakId').value = kontrakId;
    document.getElementById('pasangKontrakTitle').textContent = `Kontrak: ${nomorKontrak}`;
    document.getElementById('modalPasangRig').classList.remove('hidden');
}
function closeModalPasangRig() {
    document.getElementById('modalPasangRig').classList.add('hidden');
}

// Modal History
function openModalHistory(kontrakId, nomorKontrak) {
    document.getElementById('histKontrakTitle').textContent = `Kontrak: ${nomorKontrak}`;
    const container = document.getElementById('histContentContainer');
    container.innerHTML = '<div class="p-6 text-center text-xs mk-muted"><i class="fa-solid fa-spinner fa-spin mr-2"></i>Memuat riwayat kontrak...</div>';
    document.getElementById('modalHistory').classList.remove('hidden');

    fetch(`<?= base_url('master-kontrak/detail') ?>/${kontrakId}`)
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success' && res.data.history) {
                const logs = res.data.history;
                if (logs.length === 0) {
                    container.innerHTML = '<div class="p-6 text-center text-xs mk-muted">Belum ada riwayat tercatat untuk kontrak ini.</div>';
                    return;
                }

                let html = '';
                logs.forEach(l => {
                    const tagStyle = l.tipe_perubahan === 'UPDATE_ODR' ? 'mk-badge-amber' : 
                                    (l.tipe_perubahan === 'ADDENDUM_PERPANJANGAN' ? 'mk-badge-blue' : 'mk-badge-emerald');
                    html += `
                        <div class="mk-sub-box p-3.5 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold ${tagStyle}">
                                    ${l.tipe_perubahan}
                                </span>
                                <span class="text-[11px] font-mono mk-muted">${l.created_at}</span>
                            </div>
                            <p class="font-bold mk-title">${l.judul}</p>
                            <p class="mk-sec leading-relaxed">${l.keterangan || '-'}</p>
                            <div class="flex items-center justify-between text-[11px] font-mono mk-muted pt-1 border-t mk-divider">
                                <span>Oleh: <strong class="mk-sec">${l.nama || l.username || 'Sistem'}</strong></span>
                                ${l.kode_rig ? `<span>Rig: <strong class="text-amber-500">${l.kode_rig}</strong></span>` : ''}
                            </div>
                        </div>
                    `;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="p-6 text-center text-xs text-rose-500">Gagal mengambil data riwayat.</div>';
            }
        })
        .catch(err => {
            container.innerHTML = `<div class="p-6 text-center text-xs text-rose-500">Terjadi kesalahan: ${err.message}</div>`;
        });
}
function closeModalHistory() {
    document.getElementById('modalHistory').classList.add('hidden');
}

// ESC Key listener
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModalTambahKontrak();
        closeModalPerpanjang();
        closeModalUbahOdr();
        closeModalPasangRig();
        closeModalHistory();
    }
});

// Init on load
document.addEventListener('DOMContentLoaded', function() {
    updateSimulatorLive();
});
</script>

<?= $this->endSection() ?>