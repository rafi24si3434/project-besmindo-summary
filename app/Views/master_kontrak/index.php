<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
/* ══════════════════════════════════════════════════════════════════════
   SIMOR BMS — DUAL-THEME EXECUTIVE SYSTEM FOR MASTER KONTRAK
   Senior-Proof, High-Contrast, Light & Dark Theme Resilient
   ══════════════════════════════════════════════════════════════════════ */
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
    --mk-tab-active-border: #3b82f6;
    --mk-tab-active-text: #60a5fa;
    --mk-tab-inactive-text: #94a3b8;
    --mk-tab-inactive-hover: #ffffff;
    --mk-pill-active-bg: rgba(59, 130, 246, 0.15);
    --mk-pill-active-text: #60a5fa;
    --mk-pill-active-border: rgba(59, 130, 246, 0.4);
    --mk-pill-inactive-bg: rgba(255, 255, 255, 0.03);
    --mk-pill-inactive-text: #94a3b8;
    --mk-pill-inactive-border: rgba(255, 255, 255, 0.08);
    --mk-rig-card-bg: #080c14;
    --mk-rig-card-border: rgba(255, 255, 255, 0.07);
    --mk-rig-card-hover: rgba(59, 130, 246, 0.4);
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

html[data-theme="light"] {
    --mk-page-bg: #f8fafc;
    --mk-card-bg: #ffffff;
    --mk-card-border: #e2e8f0;
    --mk-card-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.06);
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
    --mk-tab-active-border: #2563eb;
    --mk-tab-active-text: #1d4ed8;
    --mk-tab-inactive-text: #64748b;
    --mk-tab-inactive-hover: #0f172a;
    --mk-pill-active-bg: #eff6ff;
    --mk-pill-active-text: #1d4ed8;
    --mk-pill-active-border: #93c5fd;
    --mk-pill-inactive-bg: #f8fafc;
    --mk-pill-inactive-text: #64748b;
    --mk-pill-inactive-border: #e2e8f0;
    --mk-rig-card-bg: #ffffff;
    --mk-rig-card-border: #e2e8f0;
    --mk-rig-card-hover: #3b82f6;
    --mk-modal-bg: #ffffff;
    --mk-modal-border: #cbd5e1;
    --mk-btn-sec-bg: #f1f5f9;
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

.mk-surface-card {
    background-color: var(--mk-card-bg);
    border: 1px solid var(--mk-card-border);
    border-radius: 1rem;
    box-shadow: var(--mk-card-shadow);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.mk-sub-box {
    background-color: var(--mk-sub-bg);
    border: 1px solid var(--mk-sub-border);
    border-radius: 0.75rem;
}

.mk-rig-card {
    background-color: var(--mk-rig-card-bg);
    border: 1px solid var(--mk-rig-card-border);
    border-radius: 0.75rem;
    transition: all 0.2s ease;
}
.mk-rig-card:hover {
    border-color: var(--mk-rig-card-hover);
    transform: translateY(-1px);
}

.mk-title { color: var(--mk-text-title); }
.mk-sec { color: var(--mk-text-sec); }
.mk-muted { color: var(--mk-text-muted); }
.mk-divider { border-color: var(--mk-divider); }

.mk-input {
    background-color: var(--mk-input-bg) !important;
    border: 1.5px solid var(--mk-input-border) !important;
    color: var(--mk-input-text) !important;
    border-radius: 0.75rem;
    font-size: 0.8125rem;
    font-weight: 600;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.mk-input:focus {
    outline: none;
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
}

.mk-badge-blue {
    background-color: var(--mk-badge-blue-bg);
    color: var(--mk-badge-blue-text);
    border: 1px solid var(--mk-badge-blue-border);
}
.mk-badge-emerald {
    background-color: var(--mk-badge-emerald-bg);
    color: var(--mk-badge-emerald-text);
    border: 1px solid var(--mk-badge-emerald-border);
}
.mk-badge-amber {
    background-color: var(--mk-badge-amber-bg);
    color: var(--mk-badge-amber-text);
    border: 1px solid var(--mk-badge-amber-border);
}
.mk-badge-rose {
    background-color: var(--mk-badge-rose-bg);
    color: var(--mk-badge-rose-text);
    border: 1px solid var(--mk-badge-rose-border);
}

.mk-tab-btn {
    color: var(--mk-tab-inactive-text) !important;
    background: transparent;
    border-bottom: 2px solid transparent;
    transition: all 0.15s ease;
    cursor: pointer;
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
}

.mk-filter-pill {
    background: var(--mk-pill-inactive-bg);
    color: var(--mk-pill-inactive-text);
    border: 1px solid var(--mk-pill-inactive-border);
    transition: all 0.15s ease;
    cursor: pointer;
}
.mk-filter-pill:hover {
    color: var(--mk-text-title);
    border-color: #3b82f6;
}
.mk-filter-pill.is-active {
    background: var(--mk-pill-active-bg);
    color: var(--mk-pill-active-text);
    border-color: var(--mk-pill-active-border);
    font-weight: 700;
}

.mk-modal-backdrop {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background: rgba(0, 0, 0, 0.72) !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    z-index: 9999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 1rem !important;
    overflow-y: auto !important;
}
.mk-modal-backdrop.hidden {
    display: none !important;
}
.mk-modal-dialog {
    background-color: var(--mk-modal-bg);
    border: 1px solid var(--mk-modal-border);
    border-radius: 1.25rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
    margin: auto !important;
}


.tabular-nums {
    font-variant-numeric: tabular-nums;
    font-feature-settings: "tnum";
}
</style>

<div class="space-y-6 pb-12">

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 01. RINGKASAN ATAS: 3 SUMMARY CARDS (KONTRAK AKTIF, AKAN HABIS, RIG BELUM BERKONTRAK) -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- 1. Kontrak Aktif -->
        <div class="mk-surface-card p-5 border-l-4 !border-l-emerald-500 relative overflow-hidden group">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono mk-muted uppercase tracking-wider font-semibold block">01 // Kontrak Aktif</span>
                    <div class="mt-1.5 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-emerald-500 font-mono tabular-nums"><?= (int)$kpiSummary['aktif'] ?></span>
                        <span class="text-xs mk-muted font-medium">Paket Berjalan</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl mk-badge-emerald flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
            </div>
            <div class="mt-3.5 pt-3 border-t mk-divider flex items-center justify-between text-xs font-mono">
                <span class="mk-sec font-semibold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <?= (int)$kpiSummary['rig_terkontrak'] ?> Rig Beroperasi
                </span>
                <span class="mk-muted text-[11px]"><?= $kpiSummary['persen_terkontrak'] ?>% Terpasang</span>
            </div>
        </div>

        <!-- 2. Kontrak Akan Habis (<= 30 Hari) -->
        <div class="mk-surface-card p-5 border-l-4 !border-l-amber-500 relative overflow-hidden group">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-amber-500 uppercase tracking-wider font-semibold block">02 // Akan Habis (<= 30 Hari)</span>
                    <div class="mt-1.5 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-amber-500 font-mono tabular-nums"><?= (int)$kpiSummary['akan_habis'] ?></span>
                        <span class="text-xs text-amber-500/80 font-medium">Paket Kritis</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl mk-badge-amber flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
            <div class="mt-3.5 pt-3 border-t mk-divider flex items-center justify-between text-xs font-mono">
                <span class="text-amber-500 font-medium flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Perlu Renewal Segera
                </span>
                <span class="mk-muted text-[11px]">Sisa <= 30 Hari</span>
            </div>
        </div>

        <!-- 3. Rig Belum Berkontrak / Berakhir -->
        <div class="mk-surface-card p-5 border-l-4 !border-l-rose-500 relative overflow-hidden group">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-rose-500 uppercase tracking-wider font-semibold block">03 // Rig Belum Berkontrak</span>
                    <div class="mt-1.5 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-rose-500 font-mono tabular-nums"><?= (int)$kpiSummary['rig_belum_berkontrak'] ?></span>
                        <span class="text-xs text-rose-500/80 font-medium">/ <?= (int)$kpiSummary['total_rig'] ?> Rig Aktif</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl mk-badge-rose flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="mt-3.5 pt-3 border-t mk-divider flex items-center gap-1.5 flex-wrap text-xs">
                <?php if (empty($kpiSummary['rig_belum_berkontrak_list'])): ?>
                    <span class="text-emerald-500 font-mono text-[11px] font-semibold flex items-center gap-1">
                        <i class="fa-solid fa-circle-check"></i> Seluruh armada rig telah terikat kontrak aktif!
                    </span>
                <?php else: ?>
                    <span class="mk-muted text-[11px] font-mono shrink-0">Rig Unassigned:</span>
                    <?php foreach (array_slice($kpiSummary['rig_belum_berkontrak_list'], 0, 4) as $ub): ?>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold mk-badge-rose">
                            <?= esc($ub['kode']) ?>
                        </span>
                    <?php endforeach; ?>
                    <?php if (count($kpiSummary['rig_belum_berkontrak_list']) > 4): ?>
                        <span class="text-[10px] font-mono mk-muted">+<?= count($kpiSummary['rig_belum_berkontrak_list']) - 4 ?> lainnya</span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 02. BAR FILTER & PENCARIAN SEDERHANA + TOMBOL TAMBAH KONTRAK -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="mk-surface-card p-3 sm:p-4 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 min-w-0">
            <!-- Search Box -->
            <div class="relative flex-1 min-w-[200px] sm:min-w-[260px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 mk-muted text-xs"></i>
                <input type="text" id="searchInputKontrak" oninput="applyFilters()"
                       placeholder="Cari nomor, nama kontrak, atau klien..."
                       class="mk-input w-full h-11 pl-9 pr-4 text-xs font-medium">
            </div>

            <!-- Dropdown Filter Rig (BMS 01 s/d BMS 21) -->
            <div class="relative min-w-[190px]">
                <select id="filterRigSelect" onchange="applyFilters()" class="mk-input w-full h-11 px-3 text-xs font-semibold cursor-pointer">
                    <option value="all">Semua Rig (BMS 01 s/d BMS 21)</option>
                    <?php foreach ($rigs as $r): ?>
                        <option value="<?= esc($r['kode']) ?>"><?= esc($r['kode']) ?> - <?= esc($r['nama_rig']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Status Filter Pills -->
            <div class="flex items-center gap-1.5 flex-wrap">
                <button type="button" onclick="setStatusFilter('all')" id="btnFilterAll"
                        class="mk-filter-pill is-active h-11 px-3.5 rounded-xl text-xs font-semibold font-mono">
                    Semua
                </button>
                <button type="button" onclick="setStatusFilter('Aktif')" id="btnFilterAktif"
                        class="mk-filter-pill h-11 px-3.5 rounded-xl text-xs font-semibold font-mono">
                    Aktif (<?= (int)$kpiSummary['aktif'] ?>)
                </button>
                <button type="button" onclick="setStatusFilter('Akan Habis')" id="btnFilterAkanHabis"
                        class="mk-filter-pill h-11 px-3.5 rounded-xl text-xs font-semibold font-mono">
                    Akan Habis (<?= (int)$kpiSummary['akan_habis'] ?>)
                </button>
                <button type="button" onclick="setStatusFilter('Expired')" id="btnFilterExpired"
                        class="mk-filter-pill h-11 px-3.5 rounded-xl text-xs font-semibold font-mono">
                    Habis (<?= (int)$kpiSummary['expired'] ?>)
                </button>
            </div>
        </div>

        <!-- Tombol Aksi Kanan: Export Excel & Tambah Kontrak Baru -->
        <div class="flex items-center gap-2.5">
            <?= $this->include('master_kontrak/invoicing/_export_button') ?>
            <button type="button" onclick="openModalTambahKontrak()" 
                    class="h-10 sm:h-11 px-4 sm:px-5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all shadow-md shadow-blue-950/20 shrink-0 cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>+ Tambah Kontrak Baru</span>
            </button>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 03. TOP NAVIGATION TAB BERSIH & MODUL INVOICING (ACUAN EXCEL 2026) -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="flex items-center gap-2 border-b mk-divider pb-0 overflow-x-auto">
        <!-- Tab 1 -->
        <button type="button" onclick="switchMainTab('kontrak')" id="mainTabBtnKontrak"
                class="mk-tab-btn px-4 sm:px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 <?= ($activeTab === 'kontrak' || empty($activeTab)) ? 'is-active' : '' ?>">
            <i class="fa-solid fa-file-contract"></i>
            <span>Daftar Kontrak</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono mk-badge-blue">
                <?= count($kontrakList) ?>
            </span>
        </button>

        <!-- Tab 2 -->
        <button type="button" onclick="switchMainTab('bobot')" id="mainTabBtnBobot"
                class="mk-tab-btn px-4 sm:px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 <?= ($activeTab === 'bobot') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-sliders"></i>
            <span>Setting Bobot</span>
        </button>

        <!-- Tab 3 -->
        <button type="button" onclick="switchMainTab('history')" id="mainTabBtnHistory"
                class="mk-tab-btn px-4 sm:px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 <?= ($activeTab === 'history') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Riwayat</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono mk-badge-amber">
                <?= count($allHistory ?? []) ?>
            </span>
        </button>

        <!-- Tab 4: Contract Value Status -->
        <button type="button" onclick="switchMainTab('contractValue')" id="mainTabBtnContractValue"
                class="mk-tab-btn px-4 sm:px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 <?= ($activeTab === 'contractValue' || $activeTab === 'contract-value') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-scale-balanced text-sky-400"></i>
            <span>Contract Value</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-sky-500/20 text-sky-300 border border-sky-500/30">
                <?= count($contractValueList ?? []) ?>
            </span>
        </button>

        <!-- Tab 5: Proses Invoice Berjalan -->
        <button type="button" onclick="switchMainTab('pipeline')" id="mainTabBtnPipeline"
                class="mk-tab-btn px-4 sm:px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 <?= ($activeTab === 'pipeline') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-diagram-project text-amber-400"></i>
            <span>Pipeline Invoice</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-amber-500/20 text-amber-300 border border-amber-500/30">
                <?= count($pipelineList ?? []) ?>
            </span>
        </button>

        <!-- Tab 6: Summary Revenue Bulanan -->
        <button type="button" onclick="switchMainTab('revenue')" id="mainTabBtnRevenue"
                class="mk-tab-btn px-4 sm:px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 <?= ($activeTab === 'revenue') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-chart-column text-emerald-400"></i>
            <span>Summary Revenue</span>
        </button>

        <!-- Tab 7: Provisional Sum Status -->
        <button type="button" onclick="switchMainTab('provSum')" id="mainTabBtnProvSum"
                class="mk-tab-btn px-4 sm:px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2 shrink-0 <?= ($activeTab === 'provSum' || $activeTab === 'provsum') ? 'is-active' : '' ?>">
            <i class="fa-solid fa-boxes-stacked text-purple-400"></i>
            <span>Prov. Sum</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-purple-500/20 text-purple-300 border border-purple-500/30">
                <?= count($provSumList ?? []) ?>
            </span>
        </button>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 1: DAFTAR KONTRAK & RIG (ATUR KONTRAK) -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabKontrak" class="space-y-4 <?= ($activeTab !== 'kontrak' && !empty($activeTab)) ? 'hidden' : '' ?>">

        <?php if (empty($kontrakList)): ?>
            <div class="mk-surface-card p-12 text-center space-y-3">
                <div class="w-14 h-14 mx-auto rounded-2xl mk-badge-blue flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <h3 class="text-base font-bold mk-title">Belum Ada Kontrak Payung Terdaftar</h3>
                <p class="text-xs mk-sec max-w-md mx-auto">
                    Silakan daftarkan kontrak payung baru dan pasangkan armada rig untuk mengaktifkan pemantauan durasi dan sinkronisasi tarif ODR dinamis.
                </p>
                <button type="button" onclick="openModalTambahKontrak()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs cursor-pointer shadow-sm">
                    <i class="fa-solid fa-plus"></i>
                    Buat Kontrak Sekarang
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
                        $badgeText   = "Aktif (Sisa {$sisaHari} Hari)";
                        $progressColor = 'from-emerald-500 to-teal-400';
                    } elseif ($k['status_dinamis'] === 'Akan Habis') {
                        $cardHighlight = '!border-amber-500/60 shadow-lg';
                        $badgeStyle  = 'mk-badge-amber animate-pulse';
                        $badgeText   = "Akan Habis (Sisa {$sisaHari} Hari)";
                        $progressColor = 'from-amber-500 to-orange-400';
                    } elseif ($k['status_dinamis'] === 'Expired') {
                        $cardHighlight = '!border-rose-500/50';
                        $badgeStyle  = 'mk-badge-rose';
                        $hariLewat   = abs($sisaHari);
                        $badgeText   = "Habis / Expired ({$hariLewat} Hari Lalu)";
                        $progressColor = 'from-rose-500 to-red-600';
                    }

                    // Kumpulkan kode rig untuk filter
                    $rigCodes = [];
                    foreach ($k['rigs'] as $r) {
                        $rigCodes[] = strtoupper($r['kode_rig']);
                    }
                    $rigSearchData = implode(' ', $rigCodes);
                    ?>
                    <div class="kontrak-card mk-surface-card p-5 sm:p-6 transition-all space-y-5 <?= $cardHighlight ?>"
                         data-status="<?= $k['status_dinamis'] ?>"
                         data-rigs="<?= esc($rigSearchData) ?>"
                         data-search="<?= strtolower(esc($k['nomor_kontrak'] . ' ' . $k['nama_kontrak'] . ' ' . $k['klien'] . ' ' . $rigSearchData)) ?>">
                        
                        <!-- Header Row: No Kontrak, Klien, Badge Status, & Actions -->
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b mk-divider pb-4">
                            <div class="flex items-start sm:items-center gap-2.5 flex-wrap">
                                <span class="px-3 py-1 rounded-xl mk-badge-blue font-mono text-xs font-bold flex items-center gap-2">
                                    <i class="fa-solid fa-file-signature text-blue-500"></i>
                                    <?= esc($k['nomor_kontrak']) ?>
                                </span>

                                <span class="px-2.5 py-1 rounded-lg mk-sub-box text-xs font-semibold flex items-center gap-1.5 mk-sec">
                                    <i class="fa-solid fa-building mk-muted text-[10px]"></i>
                                    <?= esc($k['klien']) ?>
                                </span>

                                <span class="px-3 py-1 rounded-xl text-xs font-mono font-bold flex items-center gap-1.5 <?= $badgeStyle ?>">
                                    <i class="fa-solid <?= $k['status_dinamis'] === 'Aktif' ? 'fa-circle-check' : ($k['status_dinamis'] === 'Akan Habis' ? 'fa-triangle-exclamation' : 'fa-clock-rotate-left') ?>"></i>
                                    <?= $badgeText ?>
                                </span>
                            </div>

                            <!-- Tombol Aksi Kontrak: Atur/Edit, Perpanjang, Detail, Hapus -->
                            <div class="flex items-center gap-2 flex-wrap ml-auto">
                                <button type="button" onclick="openModalEditKontrak(<?= (int)$k['id'] ?>)"
                                        class="h-9 px-3.5 rounded-xl bg-amber-500/15 hover:bg-amber-500 text-amber-600 dark:text-amber-400 hover:text-white border border-amber-500/30 font-bold text-xs flex items-center gap-1.5 transition-all cursor-pointer"
                                        title="Ubah data kontrak, tambah/lepas rig, atau sesuaikan tarif ODR">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    <span>Atur / Edit Kontrak</span>
                                </button>

                                <button type="button" onclick="openModalPerpanjang(<?= htmlspecialchars(json_encode($k), ENT_QUOTES, 'UTF-8') ?>)"
                                        class="h-9 px-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs flex items-center gap-1.5 transition-all shadow-sm cursor-pointer"
                                        title="Perpanjang masa aktif kontrak (Addendum)">
                                    <i class="fa-solid fa-calendar-plus text-xs"></i>
                                    <span>Perpanjang Kontrak</span>
                                </button>

                                <button type="button" onclick="openModalDetail(<?= (int)$k['id'] ?>)"
                                        class="mk-btn-sec h-9 px-3 text-xs font-semibold flex items-center gap-1.5 transition-all cursor-pointer"
                                        title="Lihat rincian lengkap kontrak dan riwayat perubahannya">
                                    <i class="fa-solid fa-circle-info text-xs mk-muted"></i>
                                    <span>Detail</span>
                                </button>

                                <form action="<?= base_url('master-kontrak/hapus/' . $k['id']) ?>" method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus Kontrak <?= esc($k['nomor_kontrak']) ?>? Seluruh alokasi rig akan dilepaskan secara aman.')" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" title="Hapus Kontrak" class="h-9 w-9 rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white text-xs border border-rose-500/20 flex items-center justify-center transition-all cursor-pointer">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Nama Kontrak, Nilai Kontrak & Ringkasan Bobot -->
                        <div class="flex flex-col md:flex-row md:items-start justify-between gap-3">
                            <div class="flex-1">
                                <h2 class="text-base sm:text-lg font-bold mk-title leading-snug">
                                    <?= esc($k['nama_kontrak']) ?>
                                </h2>
                                <?php if (!empty($k['keterangan'])): ?>
                                    <p class="text-xs mk-sec mt-1 leading-relaxed">
                                        <?= esc($k['keterangan']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <!-- Nilai Kontrak (Pagu Komersial) -->
                            <div class="mk-sub-box p-2.5 sm:px-3.5 sm:py-2 text-xs font-mono shrink-0 flex items-center gap-2.5 border-l-4 !border-l-blue-500">
                                <div class="w-7 h-7 rounded-lg mk-badge-blue flex items-center justify-center text-xs shrink-0">
                                    <i class="fa-solid fa-coins"></i>
                                </div>
                                <div>
                                    <span class="mk-muted block text-[10px] font-semibold uppercase">Nilai Kontrak (Pagu)</span>
                                    <span class="text-emerald-500 font-extrabold text-xs sm:text-sm tabular-nums">
                                        <?= (float)($k['nilai_kontrak'] ?? 0) > 0 ? 'Rp ' . number_format((float)$k['nilai_kontrak'], 0, ',', '.') : '<span class="text-slate-400 font-normal text-xs">- Tidak Ditetapkan -</span>' ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Bobot Summary Badge -->
                            <div class="mk-sub-box p-2.5 sm:px-3 sm:py-2 text-[11px] font-mono shrink-0 flex items-center gap-3">
                                <div>
                                    <span class="mk-muted block text-[10px]">STANDAR BOBOT:</span>
                                    <span class="mk-title font-bold">OPS 100% | MIRU 75%</span>
                                </div>
                                <div class="h-6 w-px mk-divider"></div>
                                <div>
                                    <span class="text-emerald-500 font-bold block">SBWC 75% / 65%</span>
                                    <span class="text-rose-500 font-bold">UNPAID 0%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline & Progress Sisa Hari -->
                        <div class="mk-sub-box p-3.5 sm:p-4 space-y-2.5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs mk-sec gap-1.5 font-mono">
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-calendar-days text-blue-500"></i>
                                    <span>Mulai: <strong class="mk-title tabular-nums"><?= date('d M Y', strtotime($k['tanggal_mulai'])) ?></strong></span>
                                    <span class="mk-muted">&rarr;</span>
                                    <span>Selesai: <strong class="mk-title tabular-nums"><?= date('d M Y', strtotime($k['tanggal_selesai'])) ?></strong></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span>Total Durasi: <strong class="mk-title tabular-nums"><?= number_format($k['durasi_total'], 0, ',', '.') ?> Hari</strong></span>
                                    <span class="mk-muted">|</span>
                                    <span>Berjalan: <strong class="text-blue-500 font-bold tabular-nums"><?= $k['persen_berjalan'] ?>%</strong></span>
                                </div>
                            </div>
                            <div class="w-full h-2.5 mk-progress-track rounded-full overflow-hidden p-0.5 border mk-divider">
                                <div class="h-full rounded-full bg-gradient-to-r <?= $progressColor ?> transition-all duration-500"
                                     style="width: <?= min(100, $k['persen_berjalan']) ?>%"></div>
                            </div>
                        </div>

                        <!-- Daftar Rig Terhubung (Pill Badges) & Total ODR -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-mono font-semibold mk-muted uppercase tracking-wider flex items-center gap-2">
                                    <i class="fa-solid fa-oil-well text-blue-500"></i>
                                    Daftar Rig Terhubung (<?= count($k['rigs']) ?> Rig)
                                </p>
                                <p class="text-xs font-mono mk-muted">
                                    Total Tarif ODR: <strong class="text-emerald-500 text-sm font-bold tabular-nums">Rp <?= number_format($k['total_odr_harian'], 0, ',', '.') ?></strong> / hari
                                </p>
                            </div>

                            <?php if (empty($k['rigs'])): ?>
                                <div class="mk-sub-box p-4 border-dashed text-center text-xs mk-muted">
                                    Belum ada armada rig yang terhubung ke kontrak ini. Klik tombol <strong>"Atur / Edit Kontrak"</strong> di kanan atas untuk memasangkan rig.
                                </div>
                            <?php else: ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                                    <?php foreach ($k['rigs'] as $rig): ?>
                                        <div class="mk-rig-card p-3.5 flex flex-col justify-between space-y-2.5 group">
                                            <div class="flex items-start justify-between gap-2">
                                                <div>
                                                    <span class="text-sm font-bold font-mono mk-title group-hover:text-blue-500 transition-colors">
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
                                                <p class="text-xs sm:text-sm font-extrabold font-mono text-emerald-500 tabular-nums">
                                                    Rp <?= number_format((float)$rig['odr'], 0, ',', '.') ?>
                                                    <span class="text-[10px] mk-muted font-normal">/hr</span>
                                                </p>
                                            </div>

                                            <div class="flex items-center gap-1.5 pt-1">
                                                <button type="button" 
                                                        onclick="openModalUbahOdr(<?= (int)$k['id'] ?>, <?= (int)$rig['rig_id'] ?>, '<?= esc($rig['kode_rig'], 'js') ?>', <?= (float)$rig['odr'] ?>)"
                                                        class="flex-1 h-8 rounded-lg bg-blue-500/10 hover:bg-blue-600 text-blue-600 dark:text-blue-400 hover:text-white font-semibold text-[11px] border border-blue-500/20 flex items-center justify-center gap-1.5 transition-all cursor-pointer">
                                                    <i class="fa-solid fa-pen text-[10px]"></i>
                                                    <span>Ubah ODR</span>
                                                </button>

                                                <form action="<?= base_url('master-kontrak/lepas-rig') ?>" method="POST" 
                                                      onsubmit="return confirm('Lepaskan rig <?= esc($rig['kode_rig']) ?> dari kontrak <?= esc($k['nomor_kontrak']) ?>?')" class="inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="kontrak_id" value="<?= (int)$k['id'] ?>">
                                                    <input type="hidden" name="rig_id" value="<?= (int)$rig['rig_id'] ?>">
                                                    <button type="submit" title="Lepaskan Rig dari Kontrak" 
                                                            class="h-8 px-2.5 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white text-xs border border-rose-500/20 flex items-center justify-center transition-all cursor-pointer">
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
    <!-- TAB 2: PENGATURAN BOBOT SBWC & NPT (RINCIAN & KALKULASI RUMUS) -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabBobot" class="space-y-6 <?= ($activeTab !== 'bobot') ? 'hidden' : '' ?>">

        <!-- KOTAK RUMUS KALKULASI ODR (TRANSPARAN) -->
        <div class="mk-surface-card p-5 sm:p-6 space-y-4 border-l-4 !border-l-blue-500">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl mk-badge-blue flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold mk-title">Transparansi Rumus &amp; Logika Kalkulasi ODR (Single Source of Truth)</h3>
                    <p class="text-xs mk-muted">Seluruh jam kerja operasi dan jam downtime dikonversi menjadi realisasi nilai ODR melalui formulasi standar industri:</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 font-mono text-xs">
                <!-- Rumus Ops -->
                <div class="mk-sub-box p-3.5 space-y-1.5">
                    <span class="text-[10px] text-blue-500 font-bold block uppercase tracking-wider">1. OPERASI NORMAL (OPS)</span>
                    <p class="text-sm font-bold mk-title tabular-nums">Rate = ODR / 24 Jam</p>
                    <p class="text-[11px] mk-muted">Bobot 100% penuh dari tarif kontrak per jam kerja produktif.</p>
                </div>

                <!-- Rumus MIRU -->
                <div class="mk-sub-box p-3.5 space-y-1.5">
                    <span class="text-[10px] text-teal-500 font-bold block uppercase tracking-wider">2. MOVING / MIRU</span>
                    <p class="text-sm font-bold mk-title tabular-nums">Rate = (ODR / 24) &times; 75%</p>
                    <p class="text-[11px] mk-muted">Bobot 75% saat mobilisasi rig in/out dan pasang menara.</p>
                </div>

                <!-- Rumus SBWC -->
                <div class="mk-sub-box p-3.5 space-y-1.5">
                    <span class="text-[10px] text-amber-500 font-bold block uppercase tracking-wider">3. SBWC (11 POS)</span>
                    <p class="text-sm font-bold mk-title tabular-nums">Rate = (ODR / 24) &times; Bobot%</p>
                    <p class="text-[11px] mk-muted">Cuaca/Akses Jalan = 75%, Kendala Klien/Vendor = 65%.</p>
                </div>

                <!-- Rumus Unpaid -->
                <div class="mk-sub-box p-3.5 space-y-1.5">
                    <span class="text-[10px] text-rose-500 font-bold block uppercase tracking-wider">4. UNPAID NPT (2 POS)</span>
                    <p class="text-sm font-bold text-rose-500 tabular-nums">Rate = (ODR / 24) &times; 0% = Rp 0</p>
                    <p class="text-[11px] mk-muted">Kerusakan internal rig & tools tidak dibayar (Zero Billable).</p>
                </div>
            </div>
        </div>

        <!-- FORM PENGATURAN BOBOT (DILENGKAPI KONFIRMASI POPUP - REVISI 8) -->
        <form id="formSettingBobot" action="<?= base_url('master-kontrak/bobot/update') ?>" method="POST" class="space-y-6">
            <?= csrf_field() ?>

            <!-- 1. Operasi & Moving -->
            <div class="mk-surface-card p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between border-b mk-divider pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg mk-badge-blue flex items-center justify-center font-bold text-xs font-mono">01</span>
                        <div>
                            <h4 class="text-sm font-bold mk-title">Pos Operasional Produktif (2 Pos Utama)</h4>
                            <p class="text-[11px] mk-muted">Acuan tarif jam kerja produktif rig.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($detailedPos['operasi'] as $p): ?>
                        <div class="mk-sub-box p-4 flex items-center justify-between gap-4">
                            <div class="space-y-1 min-w-0">
                                <span class="text-xs font-bold mk-title block truncate"><?= esc($p['nama']) ?></span>
                                <span class="text-[11px] mk-muted block"><?= esc($p['sub_title']) ?></span>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <input type="number" step="0.01" min="0" max="100" 
                                       name="bobot[<?= esc($p['kode']) ?>]" 
                                       value="<?= number_format((float)$p['persentase'], 2, '.', '') ?>"
                                       class="mk-input w-24 h-10 px-3 text-right font-mono font-bold tabular-nums">
                                <span class="text-xs font-mono mk-muted font-bold">%</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2. SBWC 11 Pos -->
            <div class="mk-surface-card p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between border-b mk-divider pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg mk-badge-amber flex items-center justify-center font-bold text-xs font-mono">02</span>
                        <div>
                            <h4 class="text-sm font-bold mk-title">Stand By With Crew / SBWC (11 Pos Downtime Berbayar)</h4>
                            <p class="text-[11px] mk-muted">Pos Standby akibat faktor cuaca (75%) atau kendala lapangan/pihak ketiga (65%).</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    <?php foreach ($detailedPos['sbwc'] as $p): ?>
                        <div class="mk-sub-box p-3.5 flex flex-col justify-between space-y-3">
                            <div class="space-y-1">
                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="text-[10px] font-mono font-bold px-1.5 py-0.5 rounded mk-badge-amber">
                                        <?= esc($p['tag']) ?>
                                    </span>
                                    <span class="text-[10px] font-mono mk-muted"><?= esc($p['pos_excel']) ?></span>
                                </div>
                                <span class="text-xs font-bold mk-title block leading-snug"><?= esc($p['nama']) ?></span>
                                <p class="text-[11px] mk-muted line-clamp-2"><?= esc($p['deskripsi']) ?></p>
                            </div>
                            <div class="pt-2 border-t mk-divider flex items-center justify-between">
                                <span class="text-[10px] font-mono mk-sec">Bobot Tarif:</span>
                                <div class="flex items-center gap-1.5">
                                    <input type="number" step="0.01" min="0" max="100" 
                                           name="bobot[<?= esc($p['kode']) ?>]" 
                                           value="<?= number_format((float)$p['persentase'], 2, '.', '') ?>"
                                           class="mk-input w-20 h-9 px-2 text-right font-mono font-bold tabular-nums">
                                    <span class="text-xs font-mono mk-muted font-bold">%</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 3. UNPAID NPT (2 Pos) -->
            <div class="mk-surface-card p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between border-b mk-divider pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg mk-badge-rose flex items-center justify-center font-bold text-xs font-mono">03</span>
                        <div>
                            <h4 class="text-sm font-bold mk-title">Non-Productive Time / Unpaid (2 Pos Kerusakan Internal)</h4>
                            <p class="text-[11px] mk-muted">Downtime akibat kegagalan internal mesin rig atau peralatan BMS (Standar Kontrak 0%).</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($detailedPos['unpaid'] as $p): ?>
                        <div class="mk-sub-box p-4 flex items-center justify-between gap-4">
                            <div class="space-y-1 min-w-0">
                                <span class="text-xs font-bold mk-title block truncate"><?= esc($p['nama']) ?></span>
                                <span class="text-[11px] text-rose-500 font-mono font-semibold block"><?= esc($p['badge']) ?> (Tidak Dibayar)</span>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <input type="number" step="0.01" min="0" max="100" 
                                       name="bobot[<?= esc($p['kode']) ?>]" 
                                       value="<?= number_format((float)$p['persentase'], 2, '.', '') ?>"
                                       class="mk-input w-24 h-10 px-3 text-right font-mono font-bold tabular-nums">
                                <span class="text-xs font-mono mk-muted font-bold">%</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Action Buttons for Bobot (SweetAlert2 Senior-Proof Confirmation) -->
            <div class="flex items-center justify-between gap-4 flex-wrap pt-2">
                <button type="button" onclick="confirmSaveBobot(event)" class="h-11 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm flex items-center gap-2 shadow-sm cursor-pointer transition">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Pengaturan Bobot</span>
                </button>

                <button type="button" onclick="confirmResetBobot(event)" class="mk-btn-sec h-11 px-5 text-xs font-semibold flex items-center gap-2 transition cursor-pointer">
                    <i class="fa-solid fa-rotate-left mk-muted"></i>
                    <span>Reset ke Standar Acuan Excel 2026</span>
                </button>
            </div>
        </form>

        <!-- LIVE INTERACTIVE REVENUE SIMULATOR -->
        <div class="mk-surface-card p-5 sm:p-6 space-y-5 border-t-4 !border-t-teal-500">
            <div class="flex items-center justify-between border-b mk-divider pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg mk-badge-blue flex items-center justify-center font-bold text-xs">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold mk-title">Simulasi Interaktif Kalkulasi Pendapatan Harian (Live Simulator)</h4>
                        <p class="text-[11px] mk-muted">Uji perhitungan ODR dan bobot secara transparan berdasarkan alokasi jam 24 jam.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Rig Selector / ODR Input -->
                <div class="space-y-1.5">
                    <label class="text-[11px] font-mono font-semibold mk-sec block">PILIH ARMADA RIG:</label>
                    <select id="simRigSelect" onchange="onSimRigChange()" class="mk-input w-full h-10 px-3 text-xs font-semibold">
                        <?php foreach ($rigs as $r): ?>
                            <option value="<?= (float)$r['odr'] ?>" data-kode="<?= esc($r['kode']) ?>">
                                <?= esc($r['kode']) ?> - Rp <?= number_format((float)$r['odr'], 0, ',', '.') ?>/hr
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-mono font-semibold mk-sec block">INPUT JAM OPS (100%):</label>
                    <input type="number" id="simJamOps" value="12" step="0.5" min="0" max="24" oninput="updateSimulatorLive()"
                           class="mk-input w-full h-10 px-3 font-mono font-bold text-right tabular-nums">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-mono font-semibold mk-sec block">INPUT JAM MIRU (75%):</label>
                    <input type="number" id="simJamMiru" value="4" step="0.5" min="0" max="24" oninput="updateSimulatorLive()"
                           class="mk-input w-full h-10 px-3 font-mono font-bold text-right tabular-nums">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-mono font-semibold mk-sec block">INPUT JAM SBWC CUACA (75%):</label>
                    <input type="number" id="simJamSbwc" value="8" step="0.5" min="0" max="24" oninput="updateSimulatorLive()"
                           class="mk-input w-full h-10 px-3 font-mono font-bold text-right tabular-nums">
                </div>
            </div>

            <!-- Hasil Perhitungan Live -->
            <div class="mk-sub-box p-4 grid grid-cols-1 sm:grid-cols-3 gap-4 font-mono">
                <div>
                    <span class="text-[10px] mk-muted uppercase block">TOTAL JAM TERHITUNG:</span>
                    <span id="simTotalJamLabel" class="text-xl font-bold mk-title tabular-nums">24.00 Jam</span>
                </div>
                <div>
                    <span class="text-[10px] mk-muted uppercase block">ESTIMASI REVENUE OPS + MIRU:</span>
                    <span id="simOpsMiruRevenueLabel" class="text-xl font-bold text-blue-500 tabular-nums">Rp 0</span>
                </div>
                <div>
                    <span class="text-[10px] mk-muted uppercase block">TOTAL REALISASI PENDAPATAN HARIAN:</span>
                    <span id="simTotalRevenueLabel" class="text-xl font-extrabold text-emerald-500 tabular-nums">Rp 0</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 3: RIWAYAT KONTRAK (HISTORI PERUBAHAN & ADDENDUM) -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabHistory" class="space-y-4 <?= ($activeTab !== 'history') ? 'hidden' : '' ?>">
        <div class="mk-surface-card p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b mk-divider pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg mk-badge-amber flex items-center justify-center font-bold text-xs">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold mk-title">Audit Trail &amp; Rekam Jejak Kontrak</h4>
                        <p class="text-[11px] mk-muted">Riwayat resmi penambahan kontrak, addendum masa berlaku, perubahan tarif ODR, dan pengalihan armada.</p>
                    </div>
                </div>

                <!-- History Live Search -->
                <div class="relative min-w-[220px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 mk-muted text-xs"></i>
                    <input type="text" id="searchHistoryInput" oninput="filterHistoryLive()" 
                           placeholder="Cari log riwayat..."
                           class="mk-input w-full h-9 pl-8 pr-3 text-xs">
                </div>
            </div>

            <?php if (empty($allHistory)): ?>
                <div class="p-8 text-center text-xs mk-muted font-mono">
                    Belum ada riwayat aktivitas kontrak yang tercatat.
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs" id="historyTable">
                        <thead class="border-b mk-divider text-slate-400 font-mono text-[11px] uppercase">
                            <tr>
                                <th class="py-3 px-3">Waktu</th>
                                <th class="py-3 px-3">Jenis Perubahan</th>
                                <th class="py-3 px-3">Kontrak</th>
                                <th class="py-3 px-3">Nilai Kontrak</th>
                                <th class="py-3 px-3">Rig</th>
                                <th class="py-3 px-3">Nilai Lama &rarr; Baru</th>
                                <th class="py-3 px-3">Keterangan</th>
                                <th class="py-3 px-3">Operator</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y mk-divider">
                            <?php foreach ($allHistory as $h): ?>
                                <?php
                                $tipeBadge = 'mk-badge-blue';
                                if ($h['tipe_perubahan'] === 'BUAT_KONTRAK') $tipeBadge = 'mk-badge-emerald';
                                elseif ($h['tipe_perubahan'] === 'ADDENDUM_PERPANJANGAN') $tipeBadge = 'mk-badge-blue';
                                elseif ($h['tipe_perubahan'] === 'UPDATE_ODR') $tipeBadge = 'mk-badge-amber';
                                elseif ($h['tipe_perubahan'] === 'PENGALIHAN_RIG') $tipeBadge = 'mk-badge-rose';
                                ?>
                                <tr class="hover:bg-slate-500/5 transition history-row"
                                    data-search="<?= strtolower(esc($h['judul'] . ' ' . $h['nomor_kontrak'] . ' ' . $h['kode_rig'] . ' ' . $h['keterangan'] . ' ' . $h['tipe_perubahan'])) ?>">
                                    <td class="py-3 px-3 font-mono text-slate-400 whitespace-nowrap">
                                        <?= date('d/m/Y H:i', strtotime($h['created_at'])) ?>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold <?= $tipeBadge ?>">
                                            <?= esc($h['tipe_perubahan']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-mono font-semibold mk-title whitespace-nowrap">
                                        <?= esc($h['nomor_kontrak'] ?? '-') ?>
                                    </td>
                                    <td class="py-3 px-3 font-mono font-bold text-emerald-500 tabular-nums whitespace-nowrap">
                                        <?= (float)($h['nilai_kontrak'] ?? $h['kontrak_nilai_kontrak'] ?? 0) > 0 ? 'Rp ' . number_format((float)($h['nilai_kontrak'] ?? $h['kontrak_nilai_kontrak']), 0, ',', '.') : '-' ?>
                                    </td>
                                    <td class="py-3 px-3 font-mono font-bold text-amber-500 whitespace-nowrap">
                                        <?= esc($h['kode_rig'] ?? '-') ?>
                                    </td>
                                    <td class="py-3 px-3 font-mono text-[11px] whitespace-nowrap">
                                        <span class="line-through text-slate-400"><?= esc($h['nilai_lama'] ?? '-') ?></span>
                                        <span class="text-slate-400 mx-1">&rarr;</span>
                                        <span class="text-emerald-500 font-bold"><?= esc($h['nilai_baru'] ?? '-') ?></span>
                                    </td>
                                    <td class="py-3 px-3 mk-sec max-w-xs truncate" title="<?= esc($h['keterangan']) ?>">
                                        <?= esc($h['keterangan'] ?? $h['judul']) ?>
                                    </td>
                                    <td class="py-3 px-3 mk-muted font-mono whitespace-nowrap">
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

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 4: CONTRACT VALUE STATUS (MONITORING PAGU & ESTIMASI BUDGET)    -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabContractValue" class="space-y-4 <?= ($activeTab !== 'contractValue' && $activeTab !== 'contract-value') ? 'hidden' : '' ?>">
        <?= $this->include('master_kontrak/invoicing/_tab_contract_value') ?>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 5: PROSES INVOICE BERJALAN (TRACKING PIPELINE 7 TAHAPAN)        -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabPipeline" class="space-y-4 <?= ($activeTab !== 'pipeline') ? 'hidden' : '' ?>">
        <?= $this->include('master_kontrak/invoicing/_tab_pipeline') ?>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 6: SUMMARY REVENUE BULANAN (BREAKDOWN PERIOD 1 S/D 6)          -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabRevenue" class="space-y-4 <?= ($activeTab !== 'revenue') ? 'hidden' : '' ?>">
        <?= $this->include('master_kontrak/invoicing/_tab_revenue') ?>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- TAB 7: PROVISIONAL SUM VALUE STATUS (ITEM WO NON-ODR)              -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div id="sectionTabProvSum" class="space-y-4 <?= ($activeTab !== 'provSum' && $activeTab !== 'provsum') ? 'hidden' : '' ?>">
        <?= $this->include('master_kontrak/invoicing/_tab_prov_sum') ?>
    </div>

</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>

<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODALS MODUL INVOICING & KOMERSIAL (COMPONENTS TERPISAH)             -->
<!-- ══════════════════════════════════════════════════════════════════════ -->
<?= $this->include('master_kontrak/invoicing/_modal_export_excel') ?>
<?= $this->include('master_kontrak/invoicing/_modal_pipeline') ?>
<?= $this->include('master_kontrak/invoicing/_modal_revenue') ?>
<?= $this->include('master_kontrak/invoicing/_modal_prov_sum') ?>


<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL 1: TAMBAH KONTRAK BARU -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="modalTambahKontrak" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalTambahKontrak()">
    <div class="mk-modal-dialog w-full max-w-3xl max-h-[90vh]  text-left flex flex-col overflow-hidden shadow-2xl relative" onclick="event.stopPropagation()">
        <div class="p-5 border-b mk-divider flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl mk-badge-blue flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold mk-title">Registrasi Kontrak Payung Baru</h3>
                    <p class="text-xs mk-muted">Input nomor kontrak, masa berlaku, dan alokasikan armada rig dengan validasi anti-bentrok.</p>
                </div>
            </div>
            <button type="button" onclick="closeModalTambahKontrak()" class="w-8 h-8 rounded-lg mk-btn-sec flex items-center justify-center text-xs mk-muted hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="<?= base_url('master-kontrak/simpan') ?>" method="POST" class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-4">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Nomor Kontrak *</label>
                    <input type="text" name="nomor_kontrak" required placeholder="Contoh: CTR-BMS-PHR-2027-001"
                           class="mk-input w-full h-11 px-3.5 font-mono">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Klien / Operator *</label>
                    <input type="text" name="klien" required value="PT. Pertamina Hulu Rokan (PHR)"
                           class="mk-input w-full h-11 px-3.5">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Nama Kontrak Payung *</label>
                    <input type="text" name="nama_kontrak" required placeholder="Contoh: Kontrak Penyediaan Armada Rig Drilling & Workover 2026-2028"
                           class="mk-input w-full h-11 px-3.5">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Nilai Kontrak (Total Contract Value) *</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-mono text-xs font-bold text-slate-400">Rp</span>
                        <input type="text" id="tambahNilaiKontrak" name="nilai_kontrak" required placeholder="15.000.000.000"
                               class="mk-input w-full h-11 pl-10 pr-3.5 font-mono tabular-nums font-bold text-emerald-500">
                    </div>
                    <p class="text-[10px] mk-muted">Pagu komersial resmi (otomatis terformat pemisah ribuan).</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Tanggal Mulai Kontrak *</label>
                    <input type="date" id="tambahTanggalMulai" name="tanggal_mulai" required value="<?= date('Y-m-d') ?>"
                           onchange="validateTambahRigSchedule()"
                           class="mk-input w-full h-11 px-3.5 font-mono">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Tanggal Selesai Kontrak *</label>
                    <input type="date" id="tambahTanggalSelesai" name="tanggal_selesai" required value="<?= date('Y-12-31') ?>"
                           onchange="validateTambahRigSchedule()"
                           class="mk-input w-full h-11 px-3.5 font-mono">
                </div>
            </div>

            <div id="tambahConflictAlert" class="hidden p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs font-mono text-rose-500">
                <i class="fa-solid fa-triangle-exclamation mr-1.5"></i>
                <span id="tambahConflictMsg">Peringatan: Terdapat armada rig yang bertabrakan jadwal (bentrok overlap).</span>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold mk-sec block">Keterangan / Ruang Lingkup</label>
                <textarea name="keterangan" rows="2" placeholder="Catatan addendum, spesifikasi pekerjaan, dsb..."
                          class="mk-input w-full p-3"></textarea>
            </div>

            <!-- Checklist Pilihan Rig (Anti-Bentrok) -->
            <div class="space-y-2 pt-2 border-t mk-divider">
                <div class="flex items-center justify-between">
                    <div>
                        <label class="text-xs font-bold mk-title block">Alokasi Armada Rig ke Kontrak Ini</label>
                        <p class="text-[11px] mk-muted">Centang armada yang akan diikat ke kontrak ini. Tarif ODR otomatis terisi dari master rig.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="toggleSelectAllRigs(true)" class="text-[11px] font-mono text-blue-500 hover:underline cursor-pointer">Centang Semua</button>
                        <span class="mk-muted text-[10px]">|</span>
                        <button type="button" onclick="toggleSelectAllRigs(false)" class="text-[11px] font-mono mk-muted hover:underline cursor-pointer">Hapus Pilihan</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 max-h-56 overflow-y-auto p-1">
                    <?php foreach ($rigs as $r): ?>
                        <?php 
                        $isOther = isset($assignedRigMap[(int)$r['id']]);
                        $otherCtr = $isOther ? $assignedRigMap[(int)$r['id']]['nomor_kontrak'] : '';
                        ?>
                        <label class="mk-sub-box p-3 flex items-start gap-3 cursor-pointer hover:border-blue-500/40 transition rig-subbox-tambah"
                               data-rig-id="<?= (int)$r['id'] ?>" data-rig-kode="<?= esc($r['kode']) ?>" data-rig-nama="<?= esc($r['nama_rig']) ?>" data-current-contract="<?= esc($otherCtr) ?>">
                            <input type="checkbox" name="rig_ids[]" value="<?= (int)$r['id'] ?>" class="rig-checkbox-tambah mt-1 cursor-pointer" onchange="validateTambahRigSchedule()">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-xs font-bold font-mono mk-title"><?= esc($r['kode']) ?></span>
                                    <span class="text-[10px] font-mono text-emerald-500 font-semibold tabular-nums">Rp <?= number_format((float)$r['odr'], 0, ',', '.') ?></span>
                                </div>
                                <p class="text-[10px] mk-muted truncate"><?= esc($r['nama_rig']) ?></p>
                                <div class="rig-status-badge-container">
                                    <?php if ($isOther): ?>
                                        <span class="mt-1 inline-block text-[9px] font-mono text-blue-500 bg-blue-500/10 px-1.5 py-0.2 rounded font-semibold">Aktif di <?= esc($otherCtr) ?></span>
                                    <?php else: ?>
                                        <span class="mt-1 inline-block text-[9px] font-mono text-slate-400 bg-slate-500/10 px-1.5 py-0.2 rounded">Belum Terkontrak</span>
                                    <?php endif; ?>
                                </div>
                                <div class="tambah-conflict-badge"></div>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="p-5 border-t mk-divider flex items-center justify-end gap-3 shrink-0 pt-4">
                <button type="button" onclick="closeModalTambahKontrak()" class="mk-btn-sec h-11 px-5 text-xs font-semibold rounded-xl cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-11 px-6 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs sm:text-sm shadow-sm cursor-pointer transition">
                    Simpan Kontrak &amp; Pasang Rig
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL 2: ATUR / EDIT KONTRAK (EDIT DATA & KELOLA ALOKASI RIG) -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="modalEditKontrak" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalEditKontrak()">
    <div class="mk-modal-dialog w-full max-w-3xl max-h-[90vh]  text-left flex flex-col overflow-hidden shadow-2xl relative" onclick="event.stopPropagation()">
        <div class="p-5 border-b mk-divider flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl mk-badge-amber flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold mk-title">Atur &amp; Edit Kontrak Payung</h3>
                    <p class="text-xs mk-muted">Perbarui rincian kontrak, tambah atau lepaskan rig, dan perbarui nilai tarif ODR.</p>
                </div>
            </div>
            <button type="button" onclick="closeModalEditKontrak()" class="w-8 h-8 rounded-lg mk-btn-sec flex items-center justify-center text-xs mk-muted hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="formEditKontrak" action="" method="POST" class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-4">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Nomor Kontrak *</label>
                    <input type="text" id="editNomorKontrak" name="nomor_kontrak" required class="mk-input w-full h-11 px-3.5 font-mono">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Klien / Operator *</label>
                    <input type="text" id="editKlien" name="klien" required class="mk-input w-full h-11 px-3.5">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Nama Kontrak Payung *</label>
                    <input type="text" id="editNamaKontrak" name="nama_kontrak" required class="mk-input w-full h-11 px-3.5">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Nilai Kontrak (Total Contract Value) *</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-mono text-xs font-bold text-slate-400">Rp</span>
                        <input type="text" id="editNilaiKontrak" name="nilai_kontrak" required placeholder="0"
                               class="mk-input w-full h-11 pl-10 pr-3.5 font-mono tabular-nums font-bold text-emerald-500">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Tanggal Mulai Kontrak *</label>
                    <input type="date" id="editTanggalMulai" name="tanggal_mulai" required onchange="validateEditRigSchedule()" class="mk-input w-full h-11 px-3.5 font-mono">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Tanggal Selesai Kontrak *</label>
                    <input type="date" id="editTanggalSelesai" name="tanggal_selesai" required onchange="validateEditRigSchedule()" class="mk-input w-full h-11 px-3.5 font-mono">
                </div>
            </div>

            <div id="editConflictAlert" class="hidden p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs font-mono text-rose-500">
                <i class="fa-solid fa-triangle-exclamation mr-1.5"></i>
                <span id="editConflictMsg">Peringatan: Terdapat armada rig yang bertabrakan jadwal (bentrok overlap).</span>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold mk-sec block">Keterangan / Ruang Lingkup</label>
                <textarea id="editKeterangan" name="keterangan" rows="2" class="mk-input w-full p-3"></textarea>
            </div>

            <!-- Checklist Pilihan Rig (Edit) -->
            <div class="space-y-2 pt-2 border-t mk-divider">
                <div class="flex items-center justify-between">
                    <div>
                        <label class="text-xs font-bold mk-title block">Alokasi Armada Rig</label>
                        <p class="text-[11px] mk-muted">Centang untuk memasangkan ke kontrak ini, hilangkan centang untuk melepaskan rig.</p>
                    </div>
                </div>

                <div id="editRigChecklistContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 max-h-56 overflow-y-auto p-1">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <div class="p-5 border-t mk-divider flex items-center justify-end gap-3 shrink-0 pt-4">
                <button type="button" onclick="closeModalEditKontrak()" class="mk-btn-sec h-11 px-5 text-xs font-semibold rounded-xl cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-11 px-6 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs sm:text-sm shadow-sm cursor-pointer transition">
                    Simpan Perubahan Kontrak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL 3: PERPANJANG KONTRAK (ADDENDUM RENEWAL) -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="modalPerpanjang" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalPerpanjang()">
    <div class="mk-modal-dialog w-full max-w-2xl max-h-[90vh]  text-left flex flex-col overflow-hidden shadow-2xl relative" onclick="event.stopPropagation()">
        <div class="p-5 border-b mk-divider flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl mk-badge-blue flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold mk-title">Perpanjangan Kontrak (Addendum)</h3>
                    <p class="text-xs mk-muted" id="perpanjangSubTitle">Perpanjang masa aktif kontrak tanpa menghilangkan riwayat terdahulu.</p>
                </div>
            </div>
            <button type="button" onclick="closeModalPerpanjang()" class="w-8 h-8 rounded-lg mk-btn-sec flex items-center justify-center text-xs mk-muted hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="<?= base_url('master-kontrak/perpanjang') ?>" method="POST" class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" id="perpanjangKontrakId" name="kontrak_id" value="">

            <div class="mk-sub-box p-3.5 space-y-1 font-mono text-xs">
                <p class="text-[10px] mk-muted uppercase">KONTRAK YANG DIPERPANJANG:</p>
                <p class="text-sm font-bold mk-title" id="perpanjangNamaKontrak">-</p>
                <p class="text-xs text-amber-500" id="perpanjangPeriodeLama">-</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Nomor Addendum Resmi *</label>
                    <input type="text" id="perpanjangNomorAddendum" name="nomor_addendum" required
                           placeholder="Contoh: ADD-01/CTR-PHR-2026"
                           class="mk-input w-full h-11 px-3.5 font-mono">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-semibold mk-sec block">Tanggal Selesai Baru *</label>
                    <input type="date" id="perpanjangTanggalBaru" name="tanggal_selesai_baru" required
                           class="mk-input w-full h-11 px-3.5 font-mono">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold mk-sec block">Nilai Kontrak Baru (Pagu Addendum)</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-mono text-xs font-bold text-slate-400">Rp</span>
                    <input type="text" id="perpanjangNilaiKontrak" name="nilai_kontrak_baru" placeholder="Kosongkan jika pagu tidak berubah"
                           class="mk-input w-full h-11 pl-10 pr-3.5 font-mono tabular-nums font-bold text-emerald-500">
                </div>
                <p class="text-[10px] mk-muted">Kosongkan jika nominal pagu kontrak tidak mengalami perubahan pada addendum ini.</p>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold mk-sec block">Catatan / Alasan Perpanjangan</label>
                <textarea name="keterangan_addendum" rows="2" placeholder="Alasan adendum masa kerja sumur, kebutuhan drilling klien, dsb..."
                          class="mk-input w-full p-3"></textarea>
            </div>

            <div class="p-5 border-t mk-divider flex items-center justify-end gap-3 shrink-0 pt-4">
                <button type="button" onclick="closeModalPerpanjang()" class="mk-btn-sec h-11 px-5 text-xs font-semibold rounded-xl cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-11 px-6 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs sm:text-sm shadow-sm cursor-pointer transition">
                    Simpan Perpanjangan Kontrak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL 4: DETAIL KONTRAK LENGKAP -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="modalDetailKontrak" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalDetail()">
    <div class="mk-modal-dialog w-full max-w-3xl max-h-[90vh]  text-left flex flex-col overflow-hidden shadow-2xl relative" onclick="event.stopPropagation()">
        <div class="p-5 border-b mk-divider flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl mk-badge-blue flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold mk-title" id="detailModalTitle">Detail Kontrak Payung</h3>
                    <p class="text-xs mk-muted" id="detailModalSubTitle">Informasi lengkap masa berlaku, armada terhubung, dan riwayat addendum.</p>
                </div>
            </div>
            <button type="button" onclick="closeModalDetail()" class="w-8 h-8 rounded-lg mk-btn-sec flex items-center justify-center text-xs mk-muted hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-5" id="detailModalBody">
            <div class="text-center py-8 text-xs mk-muted font-mono">Memuat detail kontrak...</div>
        </div>

        <div class="p-4 border-t mk-divider flex justify-end shrink-0">
            <button type="button" onclick="closeModalDetail()" class="mk-btn-sec h-10 px-5 text-xs font-semibold rounded-xl cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL 5: UBAH ODR RIG CEPAT -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="modalUbahOdr" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalUbahOdr()">
    <div class="mk-modal-dialog w-full max-w-md  text-left flex flex-col overflow-hidden shadow-2xl relative" onclick="event.stopPropagation()">
        <div class="p-5 border-b mk-divider flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl mk-badge-amber flex items-center justify-center text-xs font-bold">
                    <i class="fa-solid fa-dollar-sign"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold mk-title">Penyesuaian Tarif ODR</h3>
                    <p class="text-[11px] mk-muted" id="ubahOdrRigTitle">Armada Rig</p>
                </div>
            </div>
            <button type="button" onclick="closeModalUbahOdr()" class="w-8 h-8 rounded-lg mk-btn-sec flex items-center justify-center text-xs mk-muted hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="<?= base_url('master-kontrak/update-odr') ?>" method="POST" class="p-5 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" id="ubahOdrKontrakId" name="kontrak_id" value="">
            <input type="hidden" id="ubahOdrRigId" name="rig_id" value="">

            <div class="space-y-1.5">
                <label class="text-xs font-semibold mk-sec block">Nilai Tarif ODR Baru (Rp / Hari) *</label>
                <input type="text" id="ubahOdrInput" name="odr" required
                       class="mk-input w-full h-11 px-3.5 font-mono font-bold text-emerald-500 tabular-nums">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold mk-sec block">Alasan Penyesuaian Tarif *</label>
                <input type="text" name="alasan" required placeholder="Contoh: Addendum kenaikan tarif BBM / eskalasi kontrak"
                       class="mk-input w-full h-11 px-3.5">
            </div>

            <div class="mk-sub-box p-3 text-[11px] mk-muted leading-relaxed font-mono">
                <strong class="text-blue-500">Otomasi Rekalkulasi:</strong> Seluruh indikator pendapatan di Dashboard, Daily Report, Monthly Report, dan Rekap Tahunan akan langsung terhitung ulang secara presisi.
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModalUbahOdr()" class="mk-btn-sec h-10 px-4 text-xs font-semibold rounded-xl cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-10 px-5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs shadow-sm cursor-pointer transition">
                    Simpan &amp; Sinkronkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- JAVASCRIPT LOGIC ENGINE -->
<!-- ═══════════════════════════════════════════════════════════════════ -->

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- MODAL KONFIRMASI SIMPAN BOBOT SBWC & NPT (TUGAS REVISI 8)          -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div id="modalConfirmBobot" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalConfirmBobot()">
    <div class="mk-modal-dialog w-full max-w-lg  text-left p-6 space-y-5 shadow-2xl relative border-l-4 !border-l-blue-600" onclick="event.stopPropagation()">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl mk-badge-blue flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-shield-halved text-blue-500"></i>
            </div>
            <div class="space-y-1.5 flex-1 min-w-0">
                <h3 class="text-base font-bold mk-title">Konfirmasi Simpan Pengaturan Bobot</h3>
                <p class="text-xs mk-sec leading-relaxed">
                    Apakah Anda yakin ingin menyimpan perubahan bobot <strong>SBWC (11 Pos)</strong> dan <strong>UNPAID NPT (2 Pos)</strong> ini?
                </p>
                <div class="mt-3 p-3 rounded-xl bg-blue-500/10 border border-blue-500/20 text-[11px] font-mono text-blue-600 dark:text-blue-400 space-y-1">
                    <div class="flex items-center gap-1.5 font-bold">
                        <i class="fa-solid fa-lock text-xs"></i>
                        <span>Aturan Audit Migas &amp; Isolasi Historis (Revisi 7):</span>
                    </div>
                    <p class="text-[10.5px] leading-normal text-slate-300">
                        Perubahan persentase ini <strong>HANYA akan berlaku untuk perhitungan periode baru / berjalan</strong> sejak disimpan. Seluruh data laporan historis yang sudah berjalan tetap terkunci secara permanen.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t mk-divider">
            <button type="button" onclick="closeModalConfirmBobot()" 
                    class="mk-btn-sec h-11 px-5 rounded-xl text-xs font-semibold cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="submitBobotForm()" 
                    class="h-11 px-6 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs flex items-center gap-2 shadow-md shadow-blue-950/20 cursor-pointer">
                <i class="fa-solid fa-check"></i>
                <span>Ya, Simpan Perubahan</span>
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// State Management
let currentStatusFilter = 'all';

// 1. Tab Switching Functionality
function switchMainTab(tab) {
    if (tab === 'contract-value') tab = 'contractValue';
    if (tab === 'provsum') tab = 'provSum';

    const tabs = ['kontrak', 'bobot', 'history', 'contractValue', 'pipeline', 'revenue', 'provSum'];
    tabs.forEach(t => {
        const sec = document.getElementById('sectionTab' + t.charAt(0).toUpperCase() + t.slice(1));
        const btn = document.getElementById('mainTabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
        if (sec) sec.classList.toggle('hidden', t !== tab);
        if (btn) btn.classList.toggle('is-active', t === tab);
    });

    const url = new URL(window.location);
    url.searchParams.set('tab', tab);
    window.history.replaceState({}, '', url);

    if (tab === 'bobot') {
        updateSimulatorLive();
    }
}

// 2. Filter & Search Logic for Tab 1
function setStatusFilter(status) {
    currentStatusFilter = status;
    const btnMap = {
        'all': 'btnFilterAll',
        'Aktif': 'btnFilterAktif',
        'Akan Habis': 'btnFilterAkanHabis',
        'Expired': 'btnFilterExpired'
    };
    Object.keys(btnMap).forEach(key => {
        const btn = document.getElementById(btnMap[key]);
        if (btn) btn.classList.toggle('is-active', key === status);
    });
    applyFilters();
}

function applyFilters() {
    const searchVal = (document.getElementById('searchInputKontrak')?.value || '').toLowerCase().trim();
    const rigVal    = (document.getElementById('filterRigSelect')?.value || 'all').toUpperCase().trim();
    const cards     = document.querySelectorAll('.kontrak-card');

    cards.forEach(card => {
        const status   = card.getAttribute('data-status') || '';
        const search   = card.getAttribute('data-search') || '';
        const rigsData = card.getAttribute('data-rigs') || '';

        const matchStatus = (currentStatusFilter === 'all') || (status === currentStatusFilter);
        const matchSearch = (!searchVal) || (search.indexOf(searchVal) !== -1);
        const matchRig    = (rigVal === 'ALL') || (rigsData.indexOf(rigVal) !== -1);

        card.style.display = (matchStatus && matchSearch && matchRig) ? '' : 'none';
    });
}

// 3. Tab 3 History Search Filter
function filterHistoryLive() {
    const q = (document.getElementById('searchHistoryInput')?.value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('.history-row');
    rows.forEach(row => {
        const text = row.getAttribute('data-search') || '';
        row.style.display = (!q || text.indexOf(q) !== -1) ? '' : 'none';
    });
}

// 4. Checkbox helper for Tambah Kontrak
function toggleSelectAllRigs(check) {
    document.querySelectorAll('.rig-checkbox-tambah').forEach(cb => {
        cb.checked = check;
    });
}

// Master Rig Active Assignments Data from Backend (for Reactive Date Overlap Validation)
const ALL_ASSIGNMENTS = <?= json_encode($allRigAssignments ?? []) ?>;

// Helper: Format tanggal YYYY-MM-DD ke format Indonesia DD/MM/YYYY
function formatTglIndo(dateStr) {
    if (!dateStr) return '';
    const parts = dateStr.split('-');
    if (parts.length === 3) {
        return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }
    return dateStr;
}

// Helper: Cek bentrok overlap jadwal rig
// Formula: (start_baru <= end_eksisting) AND (end_baru >= start_eksisting)
function checkRigScheduleConflict(rigId, startStr, endStr, excludeKontrakId = null) {
    if (!startStr || !endStr) return null;
    const start = new Date(startStr + 'T00:00:00').getTime();
    const end   = new Date(endStr + 'T23:59:59').getTime();
    if (isNaN(start) || isNaN(end)) return null;

    for (const item of ALL_ASSIGNMENTS) {
        if (parseInt(item.rig_id) !== parseInt(rigId)) continue;
        if (excludeKontrakId && parseInt(item.kontrak_id) === parseInt(excludeKontrakId)) continue;

        const exStart = new Date(item.tanggal_mulai + 'T00:00:00').getTime();
        const exEnd   = new Date(item.tanggal_selesai + 'T23:59:59').getTime();
        if (isNaN(exStart) || isNaN(exEnd)) continue;

        if (start <= exEnd && end >= exStart) {
            return item;
        }
    }
    return null;
}

// Teleport modal ke <body> agar terbebas dari overflow/transform/keyframe parent
function ensureModalsOnBody() {
    document.querySelectorAll('.mk-modal-backdrop').forEach(modal => {
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
    });
}
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', ensureModalsOnBody);
} else {
    ensureModalsOnBody();
}

// Helper Lock / Unlock Background Scroll
function lockBackgroundScroll() {
    document.body.style.overflow = 'hidden';
    document.documentElement.style.overflow = 'hidden';
    const mainContent = document.getElementById('main-content');
    if (mainContent) {
        mainContent.style.overflow = 'hidden';
    }
}

function unlockBackgroundScroll() {
    const activeModals = document.querySelectorAll('.mk-modal-backdrop:not(.hidden)');
    if (activeModals.length === 0) {
        document.body.style.overflow = '';
        document.documentElement.style.overflow = '';
        const mainContent = document.getElementById('main-content');
        if (mainContent) {
            mainContent.style.overflow = '';
        }
    }
}

// 5. Modal Tambah Kontrak
function openModalTambahKontrak() {
    ensureModalsOnBody();
    const modal = document.getElementById('modalTambahKontrak');
    if (modal) {
        modal.classList.remove('hidden');
        lockBackgroundScroll();
        validateTambahRigSchedule();
    }
}
function closeModalTambahKontrak() {
    const modal = document.getElementById('modalTambahKontrak');
    if (modal) {
        modal.classList.add('hidden');
        unlockBackgroundScroll();
    }
}

// Evaluasi Reaktif Jadwal Rig di Modal Tambah Kontrak
function validateTambahRigSchedule() {
    const start = document.getElementById('tambahTanggalMulai')?.value;
    const end   = document.getElementById('tambahTanggalSelesai')?.value;
    const boxes = document.querySelectorAll('.rig-subbox-tambah');
    let hasConflict = false;

    boxes.forEach(box => {
        const rid = box.getAttribute('data-rig-id');
        const badgeCont = box.querySelector('.tambah-conflict-badge');
        const statusCont = box.querySelector('.rig-status-badge-container');
        const chk = box.querySelector('.rig-checkbox-tambah');

        const conflict = checkRigScheduleConflict(rid, start, end);
        if (conflict) {
            box.classList.add('!border-rose-500/50', 'bg-rose-500/5');
            if (statusCont) statusCont.classList.add('hidden');
            if (badgeCont) {
                badgeCont.innerHTML = `<span class="mt-1 block text-[9px] font-mono font-bold text-rose-500 bg-rose-500/15 border border-rose-500/30 px-1.5 py-0.5 rounded leading-tight">⚠️ BENTROK: Terikat ${conflict.nomor_kontrak} (${formatTglIndo(conflict.tanggal_mulai)} s/d ${formatTglIndo(conflict.tanggal_selesai)})</span>`;
            }
            if (chk) {
                chk.disabled = true;
                chk.checked = false;
            }
            hasConflict = true;
        } else {
            box.classList.remove('!border-rose-500/50', 'bg-rose-500/5');
            if (statusCont) statusCont.classList.remove('hidden');
            if (badgeCont) badgeCont.innerHTML = '';
            if (chk) chk.disabled = false;
        }
    });

    const alertBox = document.getElementById('tambahConflictAlert');
    if (alertBox) {
        alertBox.classList.toggle('hidden', !hasConflict);
    }
}

// 6. Modal Edit Kontrak
let currentEditingKontrakId = null;

async function openModalEditKontrak(kontrakId) {
    ensureModalsOnBody();
    currentEditingKontrakId = kontrakId;
    const modal = document.getElementById('modalEditKontrak');
    const form  = document.getElementById('formEditKontrak');
    form.action = `<?= base_url('master-kontrak/update') ?>/${kontrakId}`;

    modal.classList.remove('hidden');
    const container = document.getElementById('editRigChecklistContainer');
    container.innerHTML = '<div class="col-span-3 text-center py-4 text-xs mk-muted font-mono">Memuat data armada rig...</div>';

    try {
        const res = await fetch(`<?= base_url('master-kontrak/detail') ?>/${kontrakId}`);
        const json = await res.json();
        if (json.status !== 'success') {
            alert('Gagal mengambil detail kontrak: ' + (json.message || ''));
            return;
        }

        const data = json.data;
        document.getElementById('editNomorKontrak').value   = data.nomor_kontrak || '';
        document.getElementById('editNamaKontrak').value    = data.nama_kontrak || '';
        document.getElementById('editKlien').value          = data.klien || '';
        document.getElementById('editTanggalMulai').value   = data.tanggal_mulai || '';
        document.getElementById('editTanggalSelesai').value = data.tanggal_selesai || '';
        document.getElementById('editKeterangan').value     = data.keterangan || '';
        if (document.getElementById('editNilaiKontrak')) {
            const rawVal = parseFloat(data.nilai_kontrak) || 0;
            document.getElementById('editNilaiKontrak').value = rawVal > 0 ? new Intl.NumberFormat('id-ID').format(rawVal) : '';
        }

        // Pasang checklist rig
        const currentRigIds = (data.rigs || []).map(r => parseInt(r.rig_id));
        const currentOdrMap = {};
        (data.rigs || []).forEach(r => {
            currentOdrMap[parseInt(r.rig_id)] = r.odr;
        });

        const allRigs = json.all_rigs || [];
        const assignedOther = json.assigned_other || {};

        container.innerHTML = allRigs.map(r => {
            const rid = parseInt(r.id);
            const isChecked = currentRigIds.includes(rid);
            const odrVal = currentOdrMap[rid] || r.odr || 0;
            const otherCtr = assignedOther[rid];

            let badgeHtml = '';
            if (!isChecked && otherCtr) {
                badgeHtml = `<div class="edit-status-badge"><span class="mt-1 inline-block text-[9px] font-mono text-blue-500 bg-blue-500/10 px-1.5 py-0.2 rounded font-semibold">Aktif di ${otherCtr}</span></div>`;
            } else if (isChecked) {
                badgeHtml = `<div class="edit-status-badge"><span class="mt-1 inline-block text-[9px] font-mono text-emerald-500 bg-emerald-500/10 px-1.5 py-0.2 rounded font-semibold">Terpasang pada kontrak ini</span></div>`;
            } else {
                badgeHtml = `<div class="edit-status-badge"><span class="mt-1 inline-block text-[9px] font-mono text-slate-400 bg-slate-500/10 px-1.5 py-0.2 rounded">Belum Terkontrak</span></div>`;
            }

            return `
                <label class="mk-sub-box p-3 flex items-start gap-3 cursor-pointer hover:border-blue-500/40 transition rig-subbox-edit"
                       data-rig-id="${rid}" data-current-contract="${otherCtr || ''}">
                    <input type="checkbox" name="rig_ids[]" value="${rid}" ${isChecked ? 'checked' : ''} class="rig-checkbox-edit mt-1 cursor-pointer" onchange="validateEditRigSchedule()">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-xs font-bold font-mono mk-title">${r.kode}</span>
                            <span class="text-[10px] font-mono text-emerald-500 font-semibold tabular-nums">Rp ${new Intl.NumberFormat('id-ID').format(odrVal)}</span>
                        </div>
                        <p class="text-[10px] mk-muted truncate">${r.nama_rig}</p>
                        ${badgeHtml}
                        <div class="edit-conflict-badge"></div>
                    </div>
                </label>
            `;
        }).join('');

        validateEditRigSchedule();

    } catch (err) {
        container.innerHTML = '<div class="col-span-3 text-center py-4 text-xs text-rose-500 font-mono">Gagal memuat data kontrak.</div>';
    }
}

function closeModalEditKontrak() {
    document.getElementById('modalEditKontrak').classList.add('hidden');
    unlockBackgroundScroll();
    currentEditingKontrakId = null;
}

// Evaluasi Reaktif Jadwal Rig di Modal Edit Kontrak
function validateEditRigSchedule() {
    if (!currentEditingKontrakId) return;
    const start = document.getElementById('editTanggalMulai')?.value;
    const end   = document.getElementById('editTanggalSelesai')?.value;
    const boxes = document.querySelectorAll('.rig-subbox-edit');
    let hasConflict = false;

    boxes.forEach(box => {
        const rid = box.getAttribute('data-rig-id');
        const badgeCont = box.querySelector('.edit-conflict-badge');
        const statusCont = box.querySelector('.edit-status-badge');
        const chk = box.querySelector('.rig-checkbox-edit');

        const conflict = checkRigScheduleConflict(rid, start, end, currentEditingKontrakId);
        if (conflict) {
            box.classList.add('!border-rose-500/50', 'bg-rose-500/5');
            if (statusCont) statusCont.classList.add('hidden');
            if (badgeCont) {
                badgeCont.innerHTML = `<span class="mt-1 block text-[9px] font-mono font-bold text-rose-500 bg-rose-500/15 border border-rose-500/30 px-1.5 py-0.5 rounded leading-tight">⚠️ BENTROK: Terikat ${conflict.nomor_kontrak} (${formatTglIndo(conflict.tanggal_mulai)} s/d ${formatTglIndo(conflict.tanggal_selesai)})</span>`;
            }
            if (chk) {
                chk.disabled = true;
                chk.checked = false;
            }
            hasConflict = true;
        } else {
            box.classList.remove('!border-rose-500/50', 'bg-rose-500/5');
            if (statusCont) statusCont.classList.remove('hidden');
            if (badgeCont) badgeCont.innerHTML = '';
            if (chk) chk.disabled = false;
        }
    });

    const alertBox = document.getElementById('editConflictAlert');
    if (alertBox) {
        alertBox.classList.toggle('hidden', !hasConflict);
    }
}

// 7. Modal Perpanjang (Addendum)
function openModalPerpanjang(kontrak) {
    ensureModalsOnBody();
    document.getElementById('perpanjangKontrakId').value    = kontrak.id;
    document.getElementById('perpanjangNamaKontrak').textContent = `${kontrak.nomor_kontrak} — ${kontrak.nama_kontrak}`;
    document.getElementById('perpanjangPeriodeLama').textContent = `Masa Berlaku Saat Ini: ${formatTglIndo(kontrak.tanggal_mulai)} s/d ${formatTglIndo(kontrak.tanggal_selesai)} (Sisa ${kontrak.sisa_hari} Hari)`;

    const oldEnd = new Date(kontrak.tanggal_selesai);
    oldEnd.setFullYear(oldEnd.getFullYear() + 1);
    const y = oldEnd.getFullYear();
    const m = String(oldEnd.getMonth() + 1).padStart(2, '0');
    const d = String(oldEnd.getDate()).padStart(2, '0');
    document.getElementById('perpanjangTanggalBaru').value = `${y}-${m}-${d}`;
    document.getElementById('perpanjangNomorAddendum').value = `ADD-01/${kontrak.nomor_kontrak}`;

    if (document.getElementById('perpanjangNilaiKontrak')) {
        const rawNilai = parseFloat(kontrak.nilai_kontrak) || 0;
        document.getElementById('perpanjangNilaiKontrak').value = rawNilai > 0 ? new Intl.NumberFormat('id-ID').format(rawNilai) : '';
    }

    document.getElementById('modalPerpanjang').classList.remove('hidden');
}
function closeModalPerpanjang() {
    document.getElementById('modalPerpanjang').classList.add('hidden');
    unlockBackgroundScroll();
}

// 8. Modal Detail Kontrak
async function openModalDetail(kontrakId) {
    ensureModalsOnBody();
    const modal = document.getElementById('modalDetailKontrak');
    const body  = document.getElementById('detailModalBody');
    modal.classList.remove('hidden');
    body.innerHTML = '<div class="text-center py-8 text-xs mk-muted font-mono">Mengambil data detail kontrak...</div>';

    try {
        const res = await fetch(`<?= base_url('master-kontrak/detail') ?>/${kontrakId}`);
        const json = await res.json();
        if (json.status !== 'success') {
            body.innerHTML = '<div class="text-center py-4 text-xs text-rose-500 font-mono">Gagal memuat detail kontrak.</div>';
            return;
        }

        const k = json.data;
        document.getElementById('detailModalTitle').textContent = k.nomor_kontrak;
        document.getElementById('detailModalSubTitle').textContent = `${k.nama_kontrak} (${k.klien})`;

        const rigsHtml = (k.rigs || []).map(r => `
            <div class="mk-sub-box p-3 flex items-center justify-between text-xs font-mono">
                <div>
                    <strong class="mk-title">${r.kode_rig}</strong> - ${r.nama_rig}
                </div>
                <div class="text-right">
                    <span class="text-emerald-500 font-bold tabular-nums">Rp ${new Intl.NumberFormat('id-ID').format(r.odr)}</span> /hr
                </div>
            </div>
        `).join('') || '<div class="text-xs mk-muted p-2">Tidak ada rig terhubung.</div>';

        const historyHtml = (k.history || []).map(h => `
            <tr class="border-b mk-divider text-[11px] font-mono">
                <td class="py-2 px-2 text-slate-400 whitespace-nowrap">${h.created_at}</td>
                <td class="py-2 px-2"><span class="px-1.5 py-0.5 rounded text-[9px] mk-badge-blue">${h.tipe_perubahan}</span></td>
                <td class="py-2 px-2 text-emerald-500 font-semibold tabular-nums">${h.nilai_baru || '-'}</td>
                <td class="py-2 px-2 mk-sec max-w-xs truncate">${h.keterangan || h.judul}</td>
            </tr>
        `).join('') || '<tr><td colspan="4" class="p-4 text-center text-xs mk-muted font-mono">Belum ada riwayat tercatat untuk kontrak ini.</td></tr>';

        body.innerHTML = `
            <div class="mk-sub-box p-4 space-y-2 font-mono text-xs">
                <div class="flex justify-between border-b mk-divider pb-2">
                    <span class="mk-muted">Nomor Kontrak:</span>
                    <strong class="mk-title">${k.nomor_kontrak}</strong>
                </div>
                <div class="flex justify-between border-b mk-divider pb-2">
                    <span class="mk-muted">Klien:</span>
                    <span class="mk-sec">${k.klien}</span>
                </div>
                <div class="flex justify-between border-b mk-divider pb-2">
                    <span class="mk-muted">Nilai Kontrak (Pagu):</span>
                    <strong class="text-emerald-500 tabular-nums font-bold">${k.nilai_kontrak_formatted || '-'}</strong>
                </div>
                <div class="flex justify-between border-b mk-divider pb-2">
                    <span class="mk-muted">Periode Kontrak:</span>
                    <span class="mk-sec">${formatTglIndo(k.tanggal_mulai)} s/d ${formatTglIndo(k.tanggal_selesai)} (${k.durasi_total} Hari)</span>
                </div>
                <div class="flex justify-between">
                    <span class="mk-muted">Status:</span>
                    <span class="font-bold text-blue-500">${k.status_dinamis} (Sisa ${k.sisa_hari} Hari)</span>
                </div>
            </div>

            <div class="space-y-2">
                <h4 class="text-xs font-bold font-mono uppercase mk-muted">Armada Terpasang (${(k.rigs || []).length} Rig):</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto">
                    ${rigsHtml}
                </div>
            </div>

            <div class="space-y-2 pt-2 border-t mk-divider">
                <h4 class="text-xs font-bold font-mono uppercase mk-muted">Riwayat Addendum &amp; Perubahan Kontrak Ini:</h4>
                <div class="overflow-x-auto max-h-48 overflow-y-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] text-slate-400 font-mono uppercase border-b mk-divider">
                                <th class="py-1 px-2">Tanggal</th>
                                <th class="py-1 px-2">Aksi</th>
                                <th class="py-1 px-2">Nilai Baru</th>
                                <th class="py-1 px-2">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${historyHtml}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    } catch (e) {
        body.innerHTML = '<div class="text-center py-4 text-xs text-rose-500 font-mono">Gagal memproses data kontrak.</div>';
    }
}
function closeModalDetail() {
    document.getElementById('modalDetailKontrak').classList.add('hidden');
    unlockBackgroundScroll();
}

// 9. Modal Ubah ODR Cepat
function openModalUbahOdr(kontrakId, rigId, kodeRig, currentOdr) {
    ensureModalsOnBody();
    document.getElementById('ubahOdrKontrakId').value = kontrakId;
    document.getElementById('ubahOdrRigId').value     = rigId;
    document.getElementById('ubahOdrRigTitle').textContent = `Armada: ${kodeRig}`;
    document.getElementById('ubahOdrInput').value     = new Intl.NumberFormat('id-ID').format(currentOdr);
    document.getElementById('modalUbahOdr').classList.remove('hidden');
    lockBackgroundScroll();
}
function closeModalUbahOdr() {
    document.getElementById('modalUbahOdr').classList.add('hidden');
    unlockBackgroundScroll();
}

// 10. Live Simulator Calculator
function onSimRigChange() {
    updateSimulatorLive();
}

function updateSimulatorLive() {
    const sel = document.getElementById('simRigSelect');
    if (!sel) return;
    const odr = parseFloat(sel.value) || 108000000;
    const jOps = parseFloat(document.getElementById('simJamOps')?.value) || 0;
    const jMiru = parseFloat(document.getElementById('simJamMiru')?.value) || 0;
    const jSbwc = parseFloat(document.getElementById('simJamSbwc')?.value) || 0;

    const hourlyOps  = odr / 24.0;
    const hourlyMiru = hourlyOps * 0.75;
    const hourlySbwc = hourlyOps * 0.75;

    const revOps  = jOps * hourlyOps;
    const revMiru = jMiru * hourlyMiru;
    const revSbwc = jSbwc * hourlySbwc;

    const totalJam = jOps + jMiru + jSbwc;
    const totalRev = revOps + revMiru + revSbwc;

    const fmt = n => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(n));

    document.getElementById('simTotalJamLabel').textContent = totalJam.toFixed(2) + ' Jam';
    document.getElementById('simOpsMiruRevenueLabel').textContent = fmt(revOps + revMiru);
    document.getElementById('simTotalRevenueLabel').textContent = fmt(totalRev);
}

// 11. SweetAlert2 & Modal Konfirmasi Pengaturan Bobot (Task 10)
function confirmSaveBobot(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    if (window.Swal) {
        const todayStr = new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
        Swal.fire({
            title: 'Terapkan Penyesuaian Bobot SBWC & NPT?',
            html: `
                <div style="text-align: left; font-size: 13px; line-height: 1.6; padding: 4px;">
                    <div style="background: rgba(59,130,246,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: 12px; padding: 12px; margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 8px; color: #60a5fa; font-weight: 800; font-size: 13px; margin-bottom: 6px;">
                            <i class="fa-solid fa-shield-halved"></i>
                            HISTORICAL SNAPSHOT DIJAMIN AMAN
                        </div>
                        <div style="font-size: 12px; color: #cbd5e1;">
                            Perubahan persentase ini akan disimpan sebagai snapshot baru efektif per <strong style="color: #60a5fa;">${todayStr}</strong> untuk perhitungan periode baru / berjalan.
                        </div>
                    </div>
                    <div style="font-size: 12px; color: #94a3b8; line-height: 1.55;">
                        <i class="fa-solid fa-circle-check text-emerald-400 mr-1"></i>
                        Seluruh data laporan operasional dan komersial bulan-bulan sebelumnya <strong>TETAP TERKUNCI</strong> dan tidak terpengaruh sesuai kaidah audit migas.
                    </div>
                </div>
            `,
            icon: 'warning',
            iconColor: '#3b82f6',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-check mr-1.5"></i> Ya, Terapkan Sekarang',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#475569',
            reverseButtons: true,
            focusConfirm: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formSettingBobot').submit();
            }
        });
    } else {
        openModalConfirmBobot();
    }
}

function confirmResetBobot(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    if (window.Swal) {
        Swal.fire({
            title: 'Reset ke Standar Resmi Excel 2026?',
            html: `
                <div style="text-align: left; font-size: 13px; line-height: 1.6; padding: 4px;">
                    <p style="color: #cbd5e1; margin-bottom: 8px;">
                        Seluruh konfigurasi bobot akan dikembalikan ke parameter acuan resmi migas:
                    </p>
                    <ul style="color: #94a3b8; font-size: 12px; list-style-type: disc; padding-left: 20px; line-height: 1.7;">
                        <li><strong>SBWC Weather &amp; Road:</strong> 75.00%</li>
                        <li><strong>SBWC Pad, Trans, 3rd Party, dsb:</strong> 65.00%</li>
                        <li><strong>UNPAID Rig &amp; Tool:</strong> 0.00%</li>
                    </ul>
                </div>
            `,
            icon: 'question',
            iconColor: '#f59e0b',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-rotate-left mr-1.5"></i> Ya, Reset ke Standar',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d97706',
            cancelButtonColor: '#475569',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('formSettingBobot');
                form.action = '<?= base_url('master-kontrak/bobot/reset') ?>';
                form.submit();
            }
        });
    } else {
        if (confirm('Apakah Anda yakin ingin me-reset seluruh bobot ke standar resmi acuan Excel 2026 (75% / 65% / 0%)?')) {
            const form = document.getElementById('formSettingBobot');
            form.action = '<?= base_url('master-kontrak/bobot/reset') ?>';
            form.submit();
        }
    }
}

function openModalConfirmBobot() {
    ensureModalsOnBody();
    document.getElementById('modalConfirmBobot').classList.remove('hidden');
    lockBackgroundScroll();
}
function closeModalConfirmBobot() {
    document.getElementById('modalConfirmBobot').classList.add('hidden');
    unlockBackgroundScroll();
}
function submitBobotForm() {
    document.getElementById('formSettingBobot').submit();
}

// 12. Helper: Format Input Angka Ribuan (Senior-Proof)
function formatThousandInput(el) {
    let v = el.value.replace(/\D/g, '');
    el.value = v ? new Intl.NumberFormat('id-ID').format(parseInt(v, 10)) : '';
}

// Pasang live formatter pada seluruh input nominal
['tambahNilaiKontrak', 'editNilaiKontrak', 'perpanjangNilaiKontrak', 'ubahOdrInput'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
        el.addEventListener('input', function() { formatThousandInput(this); });
    }
});

// Inisialisasi saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', () => {
    updateSimulatorLive();
    validateTambahRigSchedule();
});
</script>

<?= $this->include('master_kontrak/invoicing/_scripts_invoicing') ?>

<?= $this->endSection() ?>
