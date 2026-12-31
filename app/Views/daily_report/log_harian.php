<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* ═══ LOG HARIAN — ULTRA-MINIMALIST EXECUTIVE DUAL-THEME SYSTEM (SENIOR-PROOF) ═══ */
    :root {
        /* Dark Theme Default */
        --lh-card-bg: #0c1017;
        --lh-card-border: rgba(255, 255, 255, 0.08);
        --lh-card-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.5);
        --lh-sub-bg: #070a0f;
        --lh-sub-border: rgba(255, 255, 255, 0.06);
        --lh-input-bg: #05080d;
        --lh-input-border: #1e293b;
        --lh-input-text: #f8fafc;
        --lh-text-title: #f8fafc;
        --lh-text-sec: #cbd5e1;
        --lh-text-muted: #64748b;
        --lh-divider: rgba(255, 255, 255, 0.07);
        --lh-btn-bg: #111722;
        --lh-btn-border: #222f42;
        --lh-btn-text: #e2e8f0;
        --lh-btn-hover-bg: #1a2332;
        --lh-btn-hover-border: #38bdf8;
        --lh-table-head-bg: #070a10;
        --lh-table-head-text: #94a3b8;
        --lh-row-hover: rgba(56, 189, 248, 0.04);
        --lh-row-active: rgba(56, 189, 248, 0.12);
        --lh-ledger-row-bg: #090d14;
        --lh-ledger-row-hover: #0e1420;
        --lh-dt-active-amber-bg: rgba(245, 158, 11, 0.10);
        --lh-dt-active-amber-border: rgba(245, 158, 11, 0.45);
        --lh-dt-active-rose-bg: rgba(244, 63, 94, 0.10);
        --lh-dt-active-rose-border: rgba(244, 63, 94, 0.45);
    }

    :root[data-theme="light"] {
        /* Light Theme (Clean Minimalist Editorial) */
        --lh-card-bg: #ffffff;
        --lh-card-border: #e2e8f0;
        --lh-card-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.04);
        --lh-sub-bg: #f8fafc;
        --lh-sub-border: #e2e8f0;
        --lh-input-bg: #ffffff;
        --lh-input-border: #cbd5e1;
        --lh-input-text: #0f172a;
        --lh-text-title: #0f172a;
        --lh-text-sec: #334155;
        --lh-text-muted: #64748b;
        --lh-divider: #e2e8f0;
        --lh-btn-bg: #f8fafc;
        --lh-btn-border: #cbd5e1;
        --lh-btn-text: #1e293b;
        --lh-btn-hover-bg: #f0f9ff;
        --lh-btn-hover-border: #0284c7;
        --lh-table-head-bg: #f8fafc;
        --lh-table-head-text: #475569;
        --lh-row-hover: rgba(2, 132, 199, 0.04);
        --lh-row-active: rgba(2, 132, 199, 0.09);
        --lh-ledger-row-bg: #ffffff;
        --lh-ledger-row-hover: #f8fafc;
        --lh-dt-active-amber-bg: #fffbeb;
        --lh-dt-active-amber-border: #f59e0b;
        --lh-dt-active-rose-bg: #fff1f2;
        --lh-dt-active-rose-border: #f43f5e;
    }

    /* Tabular numbers for all precision figures */
    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }

    .lh-surface-card {
        background: var(--lh-card-bg);
        border: 1px solid var(--lh-card-border);
        border-radius: 16px;
        box-shadow: var(--lh-card-shadow);
        color: var(--lh-text-sec);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .lh-sub-panel {
        background: var(--lh-sub-bg);
        border: 1px solid var(--lh-sub-border);
        border-radius: 12px;
        color: var(--lh-text-sec);
    }

    .lh-text-title { color: var(--lh-text-title); }
    .lh-text-sec   { color: var(--lh-text-sec); }
    .lh-text-muted { color: var(--lh-text-muted); }
    .lh-divider-b  { border-bottom: 1px solid var(--lh-divider); }
    .lh-divider-t  { border-top: 1px solid var(--lh-divider); }

    .lh-control-box {
        background: var(--lh-input-bg);
        border: 1.5px solid var(--lh-input-border);
        color: var(--lh-input-text);
        border-radius: 10px;
        min-height: 40px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .lh-control-box:focus {
        border-color: #0ea5e9;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        outline: none;
    }
    .lh-control-box option {
        background: var(--lh-card-bg);
        color: var(--lh-text-title);
    }

    /* Searchable Select / Combobox Vendor 3rd Party (Senior-Proof) */
    .tp-combobox-wrapper {
        position: relative;
    }
    .tp-combobox-wrapper.is-open {
        z-index: 50;
    }
    .tp-combobox-trigger {
        user-select: none;
    }
    .tp-dropdown-menu {
        backdrop-filter: blur(12px);
    }
    .tp-opt-item {
        user-select: none;
    }
    .tp-opt-item:hover {
        background-color: rgba(14, 165, 233, 0.12);
    }
    .tp-opt-item.is-selected {
        background-color: rgba(14, 165, 233, 0.18);
        color: #38bdf8;
    }

    .lh-preset-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid var(--lh-btn-border);
        background: var(--lh-btn-bg);
        color: var(--lh-btn-text);
        transition: all 0.15s ease;
        cursor: pointer;
        text-decoration: none;
        min-height: 34px;
    }
    .lh-preset-btn:hover {
        border-color: var(--lh-btn-hover-border);
        background: var(--lh-btn-hover-bg);
        color: var(--lh-text-title);
    }
    .lh-preset-btn:active {
        transform: scale(0.98);
    }

    /* ═══ 13 POS DOWNTIME LEDGER TABLE ROWS ═══ */
    .lh-ledger-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 10px;
    }
    @media (min-width: 640px) {
        .lh-ledger-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .lh-ledger-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 14px;
        background: var(--lh-ledger-row-bg);
        border: 1px solid var(--lh-sub-border);
        border-radius: 12px;
        transition: all 0.15s ease;
    }
    .lh-ledger-item:hover {
        background: var(--lh-ledger-row-hover);
        border-color: var(--lh-input-border);
    }
    .lh-ledger-item.has-value {
        background: var(--lh-dt-active-amber-bg);
        border-color: var(--lh-dt-active-amber-border);
    }
    .lh-ledger-item.has-value-unpaid {
        background: var(--lh-dt-active-rose-bg);
        border-color: var(--lh-dt-active-rose-border);
    }
    .lh-ledger-yearly.has-value-yearly {
        background: rgba(168, 85, 247, 0.10);
        border-color: rgba(168, 85, 247, 0.45);
    }
    .lh-ledger-yearly.has-value-yearly .lh-num-badge,
    .lh-num-yearly {
        background: rgba(168, 85, 247, 0.2);
        border-color: rgba(168, 85, 247, 0.5);
        color: #a855f7;
    }
    .lh-sisa-yearly:hover {
        border-color: #a855f7;
        color: #a855f7;
        background: rgba(168, 85, 247, 0.08);
    }

    .lh-num-badge {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: var(--lh-btn-bg);
        border: 1px solid var(--lh-btn-border);
        color: var(--lh-text-muted);
    }
    .lh-ledger-item.has-value .lh-num-badge {
        background: rgba(245, 158, 11, 0.2);
        border-color: rgba(245, 158, 11, 0.5);
        color: #f59e0b;
    }
    .lh-ledger-item.has-value-unpaid .lh-num-badge {
        background: rgba(244, 63, 94, 0.2);
        border-color: rgba(244, 63, 94, 0.5);
        color: #f43f5e;
    }

    .lh-sisa-mini-btn {
        font-size: 11px;
        font-weight: 700;
        padding: 5px 9px;
        border-radius: 7px;
        background: var(--lh-btn-bg);
        border: 1px solid var(--lh-btn-border);
        color: var(--lh-text-sec);
        cursor: pointer;
        transition: all 0.12s ease;
        flex-shrink: 0;
        min-height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .lh-sisa-mini-btn:hover {
        border-color: #0ea5e9;
        color: #0ea5e9;
        background: rgba(14, 165, 233, 0.08);
    }
    .lh-sisa-mini-btn:active {
        transform: scale(0.96);
    }

    .lh-table-head {
        background: var(--lh-table-head-bg);
        color: var(--lh-table-head-text);
        border-bottom: 1px solid var(--lh-divider);
    }

    .lh-table-row {
        border-bottom: 1px solid var(--lh-divider);
        transition: background-color 0.12s ease;
    }
    .lh-table-row:hover {
        background: var(--lh-row-hover);
    }
    .lh-table-row.is-active-editing {
        background: var(--lh-row-active) !important;
        box-shadow: inset 3px 0 0 #0ea5e9;
    }

    .lh-pill-empty {
        background: var(--lh-input-bg);
        color: var(--lh-text-sec);
        border: 1px solid var(--lh-input-border);
    }
    .lh-pill-empty:hover {
        border-color: #0ea5e9;
        color: var(--lh-text-title);
    }

    /* Semantic Badges */
    .lh-badge-sky {
        background: rgba(14, 165, 233, 0.12);
        border: 1px solid rgba(14, 165, 233, 0.3);
        color: #38bdf8;
    }
    :root[data-theme="light"] .lh-badge-sky {
        background: #e0f2fe;
        border-color: #7dd3fc;
        color: #0369a1;
    }

    .lh-badge-emerald {
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #34d399;
    }
    :root[data-theme="light"] .lh-badge-emerald {
        background: #d1fae5;
        border-color: #6ee7b7;
        color: #047857;
    }

    .lh-badge-amber {
        background: rgba(245, 158, 11, 0.12);
        border: 1px solid rgba(245, 158, 11, 0.3);
        color: #fbbf24;
    }
    :root[data-theme="light"] .lh-badge-amber {
        background: #fef3c7;
        border-color: #fcd34d;
        color: #b45309;
    }

    .lh-badge-rose {
        background: rgba(244, 63, 94, 0.12);
        border: 1px solid rgba(244, 63, 94, 0.3);
        color: #fb7185;
    }
    :root[data-theme="light"] .lh-badge-rose {
        background: #ffe4e6;
        border-color: #fda4af;
        color: #be123c;
    }

    .lh-badge-yearly {
        background: rgba(168, 85, 247, 0.12);
        border: 1px solid rgba(168, 85, 247, 0.35);
        color: #c084fc;
    }
    :root[data-theme="light"] .lh-badge-yearly {
        background: #f3e8ff;
        border-color: #d8b4fe;
        color: #7e22ce;
    }

    /* ═══ PROMINENT TACTILE "+ SUMUR BARU" CTA BUTTON (SENIOR-PROOF) ═══ */
    .lh-btn-new-well {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 9px 16px;
        border-radius: 12px;
        background: #0284c7;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.2);
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
        text-decoration: none;
        min-height: 44px;
    }
    .lh-btn-new-well:hover {
        background: #0369a1;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.38);
    }
    .lh-btn-new-well:active {
        transform: scale(0.98);
    }
    .lh-btn-new-well-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    /* ═══ SMART CONTINUATION BANNER (SAAT SUMUR SELESAI / HARI TERAKHIR) ═══ */
    .lh-next-well-banner {
        background: rgba(16, 185, 129, 0.08);
        border: 1px solid rgba(16, 185, 129, 0.32);
        border-radius: 14px;
        padding: 12px 16px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    :root[data-theme="light"] .lh-next-well-banner {
        background: #ecfdf5;
        border-color: #6ee7b7;
    }

    /* ═══ TACTILE ACTION BUTTONS (STICKY SIDEBAR COMMAND SYSTEM) ═══ */
    .lh-btn-submit-main {
        width: 100%;
        min-height: 48px;
        padding: 12px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: #0284c7;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.32);
    }
    .lh-btn-submit-main * {
        color: #ffffff !important;
    }
    .lh-btn-submit-main:hover {
        background: #0369a1;
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.42);
    }
    .lh-btn-submit-main:active {
        transform: scale(0.98);
    }
    .lh-btn-submit-main:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        box-shadow: none;
    }
    .lh-btn-submit-main.is-error {
        background: #e11d48 !important;
        border-color: #be123c !important;
        box-shadow: 0 4px 14px rgba(225, 29, 72, 0.35) !important;
    }
    :root[data-theme="light"] .lh-btn-submit-main {
        background: #0284c7 !important;
        border-color: #0369a1 !important;
        color: #ffffff !important;
        box-shadow: 0 3px 10px rgba(2, 132, 199, 0.22);
    }
    :root[data-theme="light"] .lh-btn-submit-main * {
        color: #ffffff !important;
    }
    :root[data-theme="light"] .lh-btn-submit-main:hover {
        background: #0369a1 !important;
    }

    /* Tombol Lanjut Buat Sumur Baru */
    .lh-btn-save-next {
        width: 100%;
        min-height: 44px;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        background: rgba(16, 185, 129, 0.08);
        border: 1.5px solid rgba(16, 185, 129, 0.35);
        color: #34d399 !important;
    }
    .lh-btn-save-next * {
        color: #34d399 !important;
    }
    .lh-btn-save-next:hover {
        background: rgba(16, 185, 129, 0.16);
        border-color: rgba(16, 185, 129, 0.5);
        color: #6ee7b7 !important;
    }
    .lh-btn-save-next:hover * {
        color: #6ee7b7 !important;
    }
    .lh-btn-save-next:active {
        transform: scale(0.98);
    }
    .lh-btn-save-next:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    :root[data-theme="light"] .lh-btn-save-next {
        background: #f0fdf4 !important;
        border: 1.5px solid #86efac !important;
        color: #15803d !important;
    }
    :root[data-theme="light"] .lh-btn-save-next * {
        color: #15803d !important;
    }
    :root[data-theme="light"] .lh-btn-save-next:hover {
        background: #dcfce7 !important;
        border-color: #4ade80 !important;
        color: #166534 !important;
    }
    :root[data-theme="light"] .lh-btn-save-next:hover * {
        color: #166534 !important;
    }

    .lh-btn-save-next.is-highlighted {
        background: #059669 !important;
        border: 1px solid #047857 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(5, 150, 105, 0.35) !important;
    }
    .lh-btn-save-next.is-highlighted * {
        color: #ffffff !important;
    }
    .lh-btn-save-next.is-highlighted:hover {
        background: #047857 !important;
    }
    :root[data-theme="light"] .lh-btn-save-next.is-highlighted {
        background: #059669 !important;
        border: 1px solid #047857 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25) !important;
    }
    :root[data-theme="light"] .lh-btn-save-next.is-highlighted * {
        color: #ffffff !important;
    }

    /* Reset Button */
    .lh-btn-reset {
        width: 100%;
        min-height: 38px;
        padding: 8px 12px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        background: var(--lh-btn-bg);
        border: 1px solid var(--lh-btn-border);
        color: var(--lh-text-muted);
    }
    .lh-btn-reset:hover {
        background: var(--lh-btn-hover-bg);
        color: var(--lh-text-title);
        border-color: var(--lh-btn-hover-border);
    }
    .lh-btn-reset:active {
        transform: scale(0.98);
    }

    /* Contextual Sidebar Notice */
    .lh-sidebar-notice {
        padding: 12px 14px;
        border-radius: 12px;
        background: rgba(16, 185, 129, 0.08);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #34d399;
    }
    :root[data-theme="light"] .lh-sidebar-notice {
        background: #f0fdf4 !important;
        border: 1px solid #86efac !important;
        color: #15803d !important;
    }
    :root[data-theme="light"] .lh-sidebar-notice p {
        color: #334155 !important;
    }

    /* ═══ IN-PAGE SMART NEW WELL & CONFIRMATION MODALS ═══ */
    .lh-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9990;
        background: rgba(6, 10, 18, 0.72);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        overflow-y: auto;
    }
    .lh-modal-backdrop.is-open {
        opacity: 1;
        pointer-events: auto;
    }
    .lh-modal-dialog {
        width: 100%;
        max-width: 500px;
        background: var(--lh-card-bg);
        border: 1px solid var(--lh-card-border);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.05);
        transform: scale(0.96) translateY(8px);
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: hidden;
        max-height: calc(100vh - 2rem);
    }
    .lh-modal-backdrop.is-open .lh-modal-dialog {
        transform: scale(1) translateY(0);
    }
</style>

<?php
$bulanNames = [
    1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
    5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
];
$totalWellsCount = count($wells ?? []);
$tambahSumurUrl  = base_url("daily-report/tambah/{$rigId}/{$bulan}/{$tahun}");
$maxWellNo = 0;
foreach (($wells ?? []) as $wItem) {
    if ((int)($wItem['no_well'] ?? 0) > $maxWellNo) {
        $maxWellNo = (int)$wItem['no_well'];
    }
}
$nextNoWellAuto = $maxWellNo + 1;
?>

<div class="space-y-3.5 pb-12">

    <!-- ═══ 1. HEADER KOMANDO ATAS (COMPACT SINGLE-ROW) ═══ -->
    <div class="bms-bezel-shell">
        <div class="bms-bezel-core px-4 py-2.5 flex flex-wrap items-center justify-between gap-2.5">
            <div class="flex items-center gap-2.5">
                <a href="<?= base_url("daily-report/{$rigId}/{$bulan}/{$tahun}") ?>" 
                   class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 font-bold text-xs transition shadow-sm"
                   title="Kembali ke Daftar Pekerjaan Sumur (Daily Report)">
                    <i class="fa-solid fa-arrow-left text-xs text-sky-400"></i>
                    <span>Kembali ke Daftar Well</span>
                </a>
                <div class="h-5 w-px bg-slate-700 hidden sm:block"></div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-sm sm:text-base font-extrabold lh-text-title tracking-tight">
                        Log Harian Operasional (24 Jam)
                    </h2>
                    <span class="px-2 py-0.5 rounded-md lh-badge-sky text-[11px] font-mono font-bold">
                        <?= esc($rig['kode']) ?>
                    </span>
                    <span class="px-2 py-0.5 rounded-md lh-sub-panel text-[11px] font-semibold">
                        <?= $bulanNames[$bulan] ?> <?= $tahun ?>
                    </span>
                </div>
            </div>

            <!-- Filter Armada & Navigasi Cepat -->
            <div class="flex flex-wrap items-center gap-1.5">
                <select id="selectRig" onchange="navigateLog()"
                    class="lh-control-box px-2.5 py-1 text-xs font-bold cursor-pointer">
                    <?php foreach (($allRigs ?? $rigs ?? []) as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= $r['id'] == $rigId ? 'selected' : '' ?>>
                        <?= esc($r['kode']) ?> — <?= esc($r['nama_rig']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>

                <select id="selectBulan" onchange="navigateLog()"
                    class="lh-control-box px-2 py-1 text-xs font-semibold cursor-pointer">
                    <?php foreach ($bulanNames as $num => $name): ?>
                    <option value="<?= $num ?>" <?= $num == $bulan ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>

                <select id="selectTahun" onchange="navigateLog()"
                    class="lh-control-box px-2 py-1 text-xs font-mono font-bold cursor-pointer">
                    <?php for ($y = 2025; $y <= 2028; $y++): ?>
                    <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>

                <a href="<?= base_url("npt/{$rigId}/{$bulan}/{$tahun}") ?>" class="lh-preset-btn !py-1 !px-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                    <span>Grid NPT</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ═══ BANNER WELL AKTIF (FOKUS INPUT UNTUK SUMUR TERPILIH) ═══ -->
    <?php if (!empty($selectedWell)): 
        $stWell = strtoupper(trim((string)($selectedWell['status_job'] ?? '')));
        $isCompWell = ($stWell === 'JOB COMPLETED');
        $isYearlyWell = ($stWell === 'YEARLY MAINTENANCE');
        $isSuspendWell = ($stWell === 'JOB SUSPEND');
    ?>
    <div class="lh-surface-card p-3 sm:p-4 border-l-4 border-l-blue-500 flex flex-wrap items-center justify-between gap-3 shadow-md">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-blue-500/15 border border-blue-500/30 text-blue-400 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-oil-well"></i>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-blue-600/20 text-blue-400 text-[11px] font-mono font-bold border border-blue-500/30 shrink-0">
                        WELL #<?= $selectedWell['no_well'] ?>
                    </span>
                    <h3 class="text-sm sm:text-base font-extrabold lh-text-title truncate">
                        <?= esc($selectedWell['nama_lokasi'] ?? 'Lokasi') ?>
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-black uppercase shrink-0 <?= $isYearlyWell ? 'bg-purple-500/15 text-purple-400 border border-purple-500/30' : ($isCompWell ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : ($isSuspendWell ? 'bg-rose-500/15 text-rose-400 border border-rose-500/30' : 'bg-amber-500/15 text-amber-400 border border-amber-500/30')) ?>">
                        <?= $isYearlyWell ? 'YEARLY MTC' : ($isCompWell ? 'COMPLETED' : ($isSuspendWell ? 'JOB SUSPEND' : 'ON PROGRESS')) ?>
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs lh-text-muted mt-1 tabular-nums">
                    <span><i class="fa-solid fa-route text-sky-400 mr-1"></i><?= (float)($selectedWell['jarak'] ?? 0) ?> KM</span>
                    <span class="text-slate-600">•</span>
                    <span><i class="fa-regular fa-calendar text-slate-400 mr-1"></i><?= $selectedWell['tanggal_mulai'] ? date('d M Y', strtotime($selectedWell['tanggal_mulai'])) : '-' ?> s/d <?= $selectedWell['tanggal_selesai'] ? date('d M Y', strtotime($selectedWell['tanggal_selesai'])) : '-' ?></span>
                    <span class="text-slate-600">•</span>
                    <span>Total OPS: <strong class="lh-text-title font-mono"><?= number_format((float)($selectedWell['ops_jam'] ?? 0), 2) ?>h</strong></span>
                    <span class="text-slate-600">•</span>
                    <span>Total MIRU: <strong class="lh-text-title font-mono"><?= number_format((float)($selectedWell['miru_jam'] ?? 0), 2) ?>h</strong></span>
                    <span class="text-slate-600">•</span>
                    <span>Total DT: <strong class="<?= ((float)($selectedWell['total_dt'] ?? 0) > 0) ? 'text-rose-400 font-extrabold' : 'lh-text-title' ?> font-mono"><?= number_format((float)($selectedWell['total_dt'] ?? 0), 2) ?>h</strong></span>
                    <?php
                        $swStart = $selectedWell['start_datetime'] ?? null;
                        $swEnd   = $selectedWell['end_datetime'] ?? null;
                        if ($swStart):
                            $swDur = $swEnd ? round((strtotime($swEnd) - strtotime($swStart)) / 3600, 2) : null;
                    ?>
                    <span class="text-slate-600">•</span>
                    <span title="Waktu mulai pekerjaan"><i class="fa-solid fa-flag text-sky-400 mr-1"></i>Start: <strong class="lh-text-title font-mono"><?= date('d/m/Y H:i', strtotime($swStart)) ?></strong></span>
                    <span class="text-slate-600">•</span>
                    <span title="Waktu selesai &amp; durasi aktual">
                        <i class="fa-solid fa-flag-checkered <?= $swEnd ? 'text-emerald-400' : 'text-slate-500' ?> mr-1"></i>
                        <?php if ($swEnd): ?>
                            End: <strong class="lh-text-title font-mono"><?= date('d/m/Y H:i', strtotime($swEnd)) ?></strong>
                            <span class="px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-400 text-[10px] font-mono font-bold ml-1"><?= number_format($swDur, 2) ?>j</span>
                        <?php else: ?>
                            <span class="font-mono">Belum selesai</span>
                        <?php endif; ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <?php if ($isYearlyWell): ?>
            <button type="button" onclick="fillRemainingToField('yearly_jam')"
                class="px-3 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold shadow-md shadow-purple-600/30 transition flex items-center gap-1.5"
                title="Isi sisa jam hari ini ke Yearly MTC">
                <i class="fa-solid fa-screwdriver-wrench text-[10px]"></i>
                <span>+ Yearly</span>
            </button>
            <?php endif; ?>
            <a href="<?= base_url("daily-report/{$rigId}/{$bulan}/{$tahun}") ?>" class="lh-preset-btn text-xs font-bold" title="Kembali ke Daftar Sumur">
                <i class="fa-solid fa-list-check text-sky-400"></i>
                <span>Ganti Well</span>
            </a>
            <a href="<?= base_url("daily-report/edit/" . $selectedWell['id']) ?>" class="lh-preset-btn text-xs font-bold" title="Edit Data Master Sumur">
                <i class="fa-solid fa-pen-to-square text-amber-400"></i>
                <span>Edit Sumur</span>
            </a>
        </div>
    </div>
    <?php endif; ?>
    </div>

    <!-- ═══ PERINGATAN BELUM ADA SUMUR (JIKA MASIH KOSONG) ═══ -->
    <?php if (empty($wells)): ?>
    <div id="emptyWellsAlertBanner" class="lh-surface-card p-4 border-l-4 border-l-amber-500 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl lh-badge-amber flex items-center justify-center shrink-0">
                <i class="fa-solid fa-bore-hole text-sm"></i>
            </div>
            <div>
                <h3 class="text-xs font-extrabold lh-text-title uppercase tracking-wide">
                    Belum Ada Pekerjaan Sumur (Well) di Bulan <?= $bulanNames[$bulan] ?> <?= $tahun ?>
                </h3>
                <p class="text-[11px] lh-text-muted">
                    Klik tombol di kanan untuk mendaftarkan <strong>Well #1</strong>, lalu kembali otomatis ke lembar kerja ini.
                </p>
            </div>
        </div>
        <a href="<?= $tambahSumurUrl ?>" class="lh-btn-new-well shrink-0">
            <span class="lh-btn-new-well-icon"><i class="fa-solid fa-plus"></i></span>
            <span class="text-xs sm:text-sm font-extrabold">Tambah Well Job Pertama (Well #1)</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
    <?php endif; ?>

    <!-- ═══ 2. WORKSPACE UTAMA: FORM DI KIRI (8 COL) + MONITOR 24 JAM & DAFTAR SUMUR DI KANAN (4 COL) ═══ -->
    <form method="POST" action="<?= base_url('daily-report/simpan-log') ?>" id="formDailyLog" enctype="multipart/form-data"
        data-draft="log_harian_<?= $rigId ?>_<?= $bulan ?>_<?= $tahun ?>"
        data-draft-key-from="selectWell,inputTanggal">
        <?= csrf_field() ?>
        <input type="hidden" name="rig_id" value="<?= $rigId ?>">
        <input type="hidden" name="bulan" value="<?= $bulan ?>">
        <input type="hidden" name="tahun" value="<?= $tahun ?>">
        <input type="hidden" name="after_save_action" id="inputAfterSaveAction" value="">
        <input type="hidden" name="status_job" id="inputStatusJob" value="JOB PROGRESS">

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4 items-start" id="formSection">

            <!-- ══════════════════════════════════════════════════════════════════
                 KOLOM KIRI (8 COL): FORMULIR INPUT BERSIH & TERSTRUKTUR
                 ══════════════════════════════════════════════════════════════════ -->
            <div class="xl:col-span-8 space-y-3.5">

                <!-- ─── PANEL UTAMA ATAS: 01. SUMUR & TANGGAL + 02. JAM PRODUKTIF (MIRU & OPERASI) LANGSUNG TERLIHAT TANPA SCROLL ─── -->
                <div class="lh-surface-card p-4 sm:p-5 space-y-3.5">

                    <!-- BARIS HEADER 01: SUMUR, JADWAL & WIDGET UPLOAD DOKUMEN LAPORAN HARIAN (KOMPAK & SENIOR-PROOF) -->
                    <div class="flex flex-wrap items-center justify-between gap-3 lh-divider-b pb-3.5">
                        <div class="flex flex-wrap items-center gap-2.5 min-w-0">
                            <span class="w-6 h-6 rounded-md lh-badge-sky font-mono text-xs font-black flex items-center justify-center shrink-0">01</span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-xs sm:text-[13px] font-extrabold uppercase tracking-wider lh-text-title">
                                        Sumur (Well), Tanggal Operasi &amp; Status Pekerjaan
                                    </h3>
                                    <span id="badgeYearlyMtc" class="hidden inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-black bg-purple-500/15 text-purple-400 border border-purple-500/30">
                                        <i class="fa-solid fa-screwdriver-wrench text-[10px]"></i>
                                        <span>YEARLY MAINTENANCE (YARD BMS)</span>
                                        <span id="badgeYearlyTargetText" class="text-[10px] font-mono font-bold text-purple-300"></span>
                                    </span>
                                    <span id="wellScheduleNotice" class="inline-flex items-center text-[11px] lh-text-muted"></span>
                                </div>
                                <p class="text-[11px] lh-text-muted mt-0.5">
                                    Lampiran berkas laporan harian: <span id="lblActiveDateFile" class="font-bold font-mono text-sky-400">-</span>
                                </p>
                            </div>
                        </div>

                        <!-- ─── COMPACT WIDGET: UPLOAD LAPORAN HARIAN PER TANGGAL (PENGGANTI TOMBOL TAMBAH WELL) ─── -->
                        <div id="sectionFileUpload" class="shrink-0 transition-all">
                            <!-- Input File Hidden (Mengikat form POST multipart) -->
                            <input type="file" name="file_report" id="inputFileReport"
                                   accept=".pdf,.png,.jpg,.jpeg,.doc,.docx,.xls,.xlsx"
                                   class="hidden" style="display: none !important;" onchange="onFileReportChange(this)">

                            <!-- State 1: Dropzone / Button Saat Belum Ada File (Ukuran Kompak h-9 / 36px) -->
                            <div id="dropzoneArea" onclick="document.getElementById('inputFileReport').click()"
                                class="h-9 px-3 py-1 rounded-xl border border-dashed border-sky-500/50 hover:border-sky-400 bg-sky-500/10 hover:bg-sky-500/20 text-sky-200 flex items-center gap-2.5 transition cursor-pointer select-none group shrink-0 shadow-sm"
                                title="Klik untuk memilih berkas dokumen laporan harian untuk tanggal operasi ini">
                                <div class="w-6 h-6 rounded-lg bg-sky-500/20 group-hover:bg-sky-500/30 text-sky-400 flex items-center justify-center text-xs shrink-0 transition">
                                    <i class="fa-solid fa-cloud-arrow-up text-[11px]"></i>
                                </div>
                                <div class="flex flex-col text-left leading-tight pr-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-white group-hover:text-sky-300 transition-colors">
                                            Upload Laporan Harian
                                        </span>
                                        <span id="badgeUploadRequired" class="px-1.5 py-0.2 rounded text-[8.5px] font-bold uppercase bg-slate-500/20 text-slate-400 border border-slate-500/30">
                                            Opsional
                                        </span>
                                    </div>
                                    <span class="text-[9.5px] text-slate-400 group-hover:text-slate-300">
                                        PDF, JPG, PNG, DOCX, XLSX (Maks 20MB)
                                    </span>
                                </div>
                            </div>

                            <!-- State 2: Preview File Lokal yang Baru Dipilih (Sebelum Simpan) -->
                            <div id="selectedFilePreview" class="hidden h-9 px-2.5 py-1 rounded-xl bg-sky-500/15 border border-sky-500/40 flex items-center justify-between gap-2 shrink-0 shadow-sm" style="display: none;">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-6 h-6 rounded-lg bg-sky-500/25 text-sky-300 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-file-arrow-up text-[11px]"></i>
                                    </div>
                                    <div class="min-w-0 leading-tight">
                                        <span id="selectedFileName" class="text-xs font-bold text-white truncate max-w-[130px] sm:max-w-[190px] block">file.pdf</span>
                                        <span id="selectedFileSize" class="text-[9.5px] font-mono text-sky-300/80 block">Siap diunggah</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <button type="button" onclick="previewLocalSelectedFile()"
                                        class="h-6 px-2 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 text-sky-300 text-[10.5px] font-bold flex items-center gap-1 cursor-pointer transition"
                                        title="Pratinjau berkas yang dipilih">
                                        <i class="fa-solid fa-eye text-[9px]"></i>
                                        <span class="hidden sm:inline">Preview</span>
                                    </button>
                                    <button type="button" onclick="cancelSelectedFile()"
                                        class="h-6 px-1.5 rounded-lg bg-slate-800 hover:bg-rose-500/20 text-slate-400 hover:text-rose-400 text-[10.5px] font-bold flex items-center gap-1 cursor-pointer transition"
                                        title="Batalkan pilihan">
                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- State 3: File yang Sudah Terlampir & Tersimpan di Database untuk Tanggal Ini -->
                            <div id="existingFileBox" class="hidden h-9 px-2.5 py-1 rounded-xl bg-emerald-950/40 border border-emerald-500/40 flex items-center justify-between gap-2 shrink-0 shadow-sm" style="display: none;">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-6 h-6 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-file-lines text-[11px]"></i>
                                    </div>
                                    <div class="min-w-0 leading-tight">
                                        <div class="flex items-center gap-1.5">
                                            <span id="existingFileName" class="text-xs font-bold text-white truncate max-w-[120px] sm:max-w-[180px] block">Laporan.pdf</span>
                                            <span class="px-1.5 py-0.2 rounded text-[8.5px] font-mono font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">TERLAMPIR</span>
                                        </div>
                                        <span id="existingFileSize" class="text-[9.5px] font-mono text-slate-400 block">-</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <!-- Tombol Overview / Preview Modal -->
                                    <button type="button" onclick="previewCurrentLogDocument()" id="btnPreviewExistingFile"
                                        class="h-6 px-2 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 text-sky-300 text-[10.5px] font-bold flex items-center gap-1 cursor-pointer transition"
                                        title="Lihat Pratinjau Dokumen">
                                        <i class="fa-solid fa-eye text-[9px]"></i>
                                        <span class="hidden sm:inline">Lihat</span>
                                    </button>

                                    <!-- Tombol Unduh Berkas Asli -->
                                    <a id="btnDownloadExistingFile" href="#" target="_blank"
                                        class="h-6 px-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[10.5px] font-bold flex items-center gap-1 transition"
                                        title="Unduh Berkas Laporan">
                                        <i class="fa-solid fa-download text-[9px]"></i>
                                    </a>

                                    <!-- Link view jika script membutuhkan elemen dengan ID ini -->
                                    <a id="btnViewExistingFile" href="#" target="_blank" class="hidden" style="display: none !important;"></a>

                                    <!-- Tombol Ganti Berkas -->
                                    <button type="button" onclick="triggerReplaceFile()"
                                        class="h-6 px-2 rounded-lg bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 text-[10.5px] font-bold flex items-center gap-1 cursor-pointer transition"
                                        title="Ganti Dokumen Tanggal Ini">
                                        <i class="fa-solid fa-arrow-up-from-bracket text-[9px]"></i>
                                        <span class="hidden sm:inline">Ganti</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Banner informasi format berkas (bukan paksaan upload) -->
                    <div id="fileUploadErrorBanner" class="hidden p-2.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-400 text-sm shrink-0"></i>
                        <div class="flex-1 min-w-0">
                            <strong class="font-bold text-rose-200">Berkas Tidak Valid:</strong>
                            <span id="fileUploadErrorMessage" class="text-[11px] ml-1">Format atau ukuran berkas tidak sesuai.</span>
                        </div>
                    </div>

                    <!-- BARIS KONTROL 1 BARIS (SUMUR + TANGGAL + JARAK + STATUS) -->
                    <?php
                        $requestedWellId = (int)($_GET['well_id'] ?? 0);
                        if ($requestedWellId <= 0 && !empty($wells)) {
                            $latestWell = end($wells);
                            $requestedWellId = (int)($latestWell['id'] ?? 0);
                            reset($wells);
                        }
                    ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-end">
                        <!-- Pilih Sumur (5 Col) -->
                        <div class="lg:col-span-5">
                            <label class="block text-[10px] font-extrabold lh-text-sec uppercase mb-1">
                                Pilih Pekerjaan Sumur (Well) <span class="text-rose-500">*</span>
                            </label>
                            <select name="daily_report_id" id="selectWell" required onchange="onWellSelectChange(true)"
                                class="lh-control-box w-full px-2.5 py-2 text-xs font-bold cursor-pointer">
                                <?php foreach ($wells as $w): ?>
                                <?php
                                    $wStart = $w['tanggal_mulai'] ?? sprintf('%04d-%02d-01', $tahun, $bulan);
                                    $wEnd   = $w['tanggal_selesai'] ?? $wStart;
                                    $isSelectedWell = ((int)$w['id'] === $requestedWellId);
                                ?>
                                <option value="<?= $w['id'] ?>"
                                    <?= $isSelectedWell ? 'selected' : '' ?>
                                    data-start="<?= esc($wStart) ?>"
                                    data-starttime="<?= esc(!empty($w['start_datetime']) ? substr($w['start_datetime'], 11, 5) : substr((string)($w['jam_mulai'] ?? ''), 0, 5)) ?>"
                                    data-endtime="<?= esc(!empty($w['end_datetime']) ? substr($w['end_datetime'], 11, 5) : '') ?>"
                                    data-end="<?= esc($wEnd) ?>"
                                    data-jarak="<?= (float)($w['jarak'] ?? 0) ?>"
                                    data-nowell="<?= esc($w['no_well']) ?>"
                                    data-lokasi="<?= esc($w['nama_lokasi']) ?>"
                                    data-status="<?= esc($w['status_job'] ?: 'JOB PROGRESS') ?>"
                                    data-file="<?= !empty($w['file_report']) ? '1' : '0' ?>"
                                    data-filename="<?= esc($w['file_report_name'] ?? '') ?>">
                                    Well #<?= $w['no_well'] ?> — <?= esc($w['nama_lokasi']) ?>
                                    (<?= date('d/m', strtotime($wStart)) ?> - <?= date('d/m/Y', strtotime($wEnd)) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Tanggal Operasi (3 Col) -->
                        <div class="lg:col-span-3">
                            <label class="block text-[10px] font-extrabold lh-text-sec uppercase mb-1 flex items-center justify-between">
                                <span>Tanggal <span class="text-rose-500">*</span></span>
                                <span id="dateRangeLockLabel" class="text-[10px] font-mono text-amber-500 font-semibold"></span>
                            </label>
                            <input type="date" name="tanggal" id="inputTanggal" required
                                value="<?= sprintf('%04d-%02d-%02d', $tahun, $bulan, min((int)date('d'), cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun))) ?>"
                                min="<?= sprintf('%04d-%02d-01', $tahun, $bulan) ?>"
                                max="<?= sprintf('%04d-%02d-%02d', $tahun, $bulan, cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun)) ?>"
                                onchange="onTanggalInputChange()"
                                class="lh-control-box w-full px-2.5 py-2 text-xs font-mono font-bold">
                        </div>

                        <!-- Distance / Jarak (2 Col) -->
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-extrabold lh-text-sec uppercase mb-1">
                                Distance / Jarak
                            </label>
                            <input type="text" inputmode="decimal" name="jarak" id="inputJarak" value="0" placeholder="0"
                                class="lh-control-box w-full px-2.5 py-2 text-xs font-mono font-bold text-right">
                        </div>

                        <!-- Status Pekerjaan (2 Col) -->
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-extrabold lh-text-sec uppercase mb-1">
                                Status Sumur
                            </label>
                            <select name="status_job" id="selectStatusJob"
                                class="lh-control-box w-full px-2 py-2 text-xs font-bold cursor-pointer">
                                <option value="JOB PROGRESS">JOB PROGRESS</option>
                                <option value="YEARLY MAINTENANCE">YEARLY MAINTENANCE (MTC)</option>
                                <option value="JOB SUSPEND">JOB SUSPEND</option>
                            </select>
                        </div>
                    </div>

                    <!-- Navigasi Cepat Pill Tanggal Sumur (Compact Inline Bar) -->
                    <div id="wellDatePillsWrapper" class="lh-sub-panel px-3 py-2 hidden">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-[11px] font-bold lh-text-sec flex items-center gap-1 mr-1">
                                    <i class="fa-regular fa-calendar-check text-sky-500"></i>
                                    <span>Jadwal Tanggal:</span>
                                </span>
                                <div id="wellDatePillsContainer" class="flex flex-wrap gap-1.5"></div>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                <span id="wellDateRangeSummary" class="text-[11px] lh-text-muted font-mono mr-1"></span>
                                <div class="flex items-center gap-1 bg-sky-500/10 dark:bg-sky-500/10 p-0.5 rounded-lg border border-sky-500/30">
                                    <button type="button" onclick="tambahHariAktif()" id="btnTambahHari"
                                        class="px-2.5 py-1 rounded-md text-[11px] font-black bg-sky-600 hover:bg-sky-500 text-white shadow-sm transition flex items-center gap-1 cursor-pointer"
                                        title="Tambah 1 hari kerja ke jadwal Well ini (+ Hari)">
                                        <i class="fa-solid fa-plus text-[10px]"></i>
                                        <span>+ Hari</span>
                                    </button>
                                    <button type="button" onclick="kurangHariAktif()" id="btnKurangHari"
                                        class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/40 transition flex items-center gap-1 cursor-pointer"
                                        title="Kurangi / hapus 1 hari dari akhir jadwal Well ini (- Hari)">
                                        <i class="fa-solid fa-minus text-[10px]"></i>
                                        <span>- Hari</span>
                                    </button>
                                </div>
                                <button type="button" onclick="jumpToNextUnfilledDate()"
                                    class="lh-sisa-mini-btn" title="Lompat ke tanggal kosong berikutnya pada sumur ini">
                                    <i class="fa-solid fa-forward-step mr-0.5"></i> Tgl Kosong
                                </button>
                                <button type="button" onclick="openModalCompleteJob()"
                                    class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/25 transition cursor-pointer flex items-center gap-1"
                                    title="Tandai pekerjaan sumur selesai: wajib isi tanggal + jam selesai">
                                    <i class="fa-solid fa-flag-checkered text-[10px]"></i> Complete Job
                                </button>
                                <a id="btnDownloadReportWell" href="#" target="_blank"
                                    class="hidden px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/25 transition cursor-pointer flex items-center gap-1.5"
                                    title="Unduh Dokumen Laporan Well">
                                    <i class="fa-solid fa-file-check text-emerald-400"></i>
                                    <span id="labelDownloadReportWell">Laporan</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ─── BAGIAN 2 (TERINTEGRASI LANGSUNG): JAM PRODUKTIF RIG (MIRU & OPERASI) ─── -->
                    <div class="pt-3 border-t lh-divider-t">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-md lh-badge-emerald font-mono text-[11px] font-black flex items-center justify-center">02</span>
                                <h3 class="text-xs font-extrabold uppercase tracking-wider lh-text-title">
                                    Jam Produktif Rig (MIRU &amp; Operasi)
                                </h3>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                <button type="button" onclick="setFullOpsDay()" class="lh-preset-btn !py-1 !px-2.5" title="Set 24 Jam (atau sisa jam hari ini) ke Operasi Normal">
                                    <i class="fa-solid fa-bolt text-emerald-500"></i>
                                    <span>Full Operasi 24j</span>
                                </button>
                                <button type="button" onclick="fillRemainingToField('inputOps')" class="lh-preset-btn !py-1 !px-2.5" title="Masukkan sisa jam hari ini ke Operasi">
                                    <span>+ Sisa ke OPS</span>
                                </button>
                                <button type="button" onclick="fillRemainingToField('inputMiru')" class="lh-preset-btn !py-1 !px-2.5" title="Masukkan sisa jam hari ini ke MIRU">
                                    <span>+ Sisa ke MIRU</span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                            <!-- MIRU -->
                            <div class="lh-sub-panel p-3.5 sm:p-4 flex items-center justify-between gap-3 border-l-4" style="border-left-color: #6366f1;">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border"
                                         style="background: rgba(99, 102, 241, 0.12); border-color: rgba(99, 102, 241, 0.28); color: #6366f1;">
                                        <i class="fa-solid fa-truck-moving text-sm"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <label for="inputMiru" class="text-sm sm:text-[15px] font-extrabold lh-text-title block cursor-pointer leading-tight">
                                            MIRU (Moving &amp; Rig Up)
                                        </label>
                                        <span class="text-[11px] lh-text-muted block mt-0.5">Pindah lokasi &amp; pasang menara</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button" onclick="fillRemainingToField('inputMiru')"
                                        class="lh-sisa-mini-btn !px-3 !py-2 !text-xs !rounded-lg" title="Isi sisa jam ke MIRU">+Sisa</button>
                                    <div class="relative w-36 sm:w-44">
                                        <input type="number" step="0.01" min="0" max="24" name="miru_jam" id="inputMiru" value="0"
                                            oninput="calcDailyTotal()"
                                            class="lh-control-box w-full px-3.5 py-2.5 font-mono tabular-nums text-xl sm:text-2xl font-black text-right pr-12 min-h-[48px]">
                                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-mono font-bold lh-text-muted pointer-events-none">jam</span>
                                    </div>
                                </div>
                            </div>

                            <!-- OPERASI -->
                            <div class="lh-sub-panel p-3.5 sm:p-4 flex items-center justify-between gap-3 border-l-4" style="border-left-color: #10b981;">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border"
                                         style="background: rgba(16, 185, 129, 0.12); border-color: rgba(16, 185, 129, 0.28); color: #10b981;">
                                        <i class="fa-solid fa-gears text-sm"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <label for="inputOps" class="text-sm sm:text-[15px] font-extrabold lh-text-title block cursor-pointer leading-tight">
                                            OPERASI (Wellwork)
                                        </label>
                                        <span class="text-[11px] lh-text-muted block mt-0.5">Jam kerja operasi sumur</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button" onclick="fillRemainingToField('inputOps')"
                                        class="lh-sisa-mini-btn !px-3 !py-2 !text-xs !rounded-lg" title="Isi sisa jam ke Operasi">+Sisa</button>
                                    <div class="relative w-36 sm:w-44">
                                        <input type="number" step="0.01" min="0" max="24" name="ops_jam" id="inputOps" value="0"
                                            oninput="calcDailyTotal()"
                                            class="lh-control-box w-full px-3.5 py-2.5 font-mono tabular-nums text-xl sm:text-2xl font-black text-right pr-12 min-h-[48px]">
                                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-mono font-bold lh-text-muted pointer-events-none">jam</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ─── BAGIAN 3: TABEL 13 POS DOWNTIME / NPT (SELALU TAMPIL RAPI & ENAK DI-INPUT) ─── -->
                <div class="lh-surface-card p-5 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 lh-divider-b pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-md lh-badge-amber font-mono text-xs font-black flex items-center justify-center">03</span>
                            <div>
                                <h3 class="text-xs font-extrabold uppercase tracking-wider lh-text-title">
                                    Tabel 13 Kategori Jam Downtime / NPT (SBWC &amp; Unpaid)
                                </h3>
                                <p class="text-[11px] lh-text-muted">
                                    Isi langsung pada baris kategori yang mengalami downtime, atau biarkan <strong>0</strong> jika operasi lancar.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-md lh-badge-amber text-[11px] font-mono font-bold">
                                Subtotal SBWC: <strong id="labelSbwcTotal" class="tabular-nums">0.00</strong>j
                            </span>
                            <span class="px-2.5 py-1 rounded-md lh-badge-rose text-[11px] font-mono font-bold">
                                Subtotal UNPAID: <strong id="labelUnpaidTotal" class="tabular-nums">0.00</strong>j
                            </span>
                        </div>
                    </div>

                    <!-- A. 11 POS SBWC (STANDBY WITH CREW) -->
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-500 flex items-center gap-1.5">
                                <i class="fa-solid fa-shield-halved"></i>
                                A. Kategori SBWC (11 Pos Standby / Cuaca / Eksternal — Tetap Dibayar)
                            </span>
                        </div>

                        <?php
                        $sbwcItems = [
                            ['no' => '01', 'name' => 'dt_rain',     'label' => 'Rain (Hujan)',             'sub' => 'Waiting on weather'],
                            ['no' => '02', 'name' => 'dt_dry_road', 'label' => 'Dry Road (Jalan Basah)',   'sub' => 'Waiting on dry road'],
                            ['no' => '03', 'name' => 'dt_dry_pad',  'label' => 'Dry Pad (Lokasi Becek)',   'sub' => 'Waiting on dry location'],
                            ['no' => '04', 'name' => 'dt_phr_op',   'label' => 'PHR Operation',            'sub' => 'Waiting on PHR operation'],
                            ['no' => '05', 'name' => 'dt_trans',    'label' => 'Transportation',           'sub' => 'Waiting on transportation'],
                            ['no' => '06', 'name' => 'dt_ce_pe',    'label' => 'CE / PE Engineer',         'sub' => 'Waiting on instruction'],
                            ['no' => '08', 'name' => 'dt_daylight', 'label' => 'Daylight Only',            'sub' => 'Standby malam (12 jam)'],
                            ['no' => '09', 'name' => 'dt_phr_well', 'label' => 'PHR Well Problem',         'sub' => 'Masalah teknis sumur PHR'],
                            ['no' => '10', 'name' => 'dt_foam',     'label' => 'Foam Unit',               'sub' => 'Waiting on foam unit'],
                            ['no' => '11', 'name' => 'dt_shutdown', 'label' => 'Shut Down Area',          'sub' => 'Safety / area stop'],
                        ];
                        ?>
                        <div class="lh-ledger-grid">
                            <?php foreach ($sbwcItems as $item): ?>
                            <div class="lh-ledger-item" id="card_<?= $item['name'] ?>">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="lh-num-badge"><?= $item['no'] ?></span>
                                    <div class="min-w-0">
                                        <label for="<?= $item['name'] ?>" class="text-xs font-bold lh-text-title block truncate cursor-pointer">
                                            <?= $item['label'] ?>
                                        </label>
                                        <span class="text-[10px] lh-text-muted block truncate"><?= $item['sub'] ?></span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="fillRemainingToField('<?= $item['name'] ?>')"
                                        class="lh-sisa-mini-btn" title="Isi sisa jam hari ini ke <?= $item['label'] ?>">
                                        +Sisa
                                    </button>
                                    <div class="relative w-24 sm:w-28">
                                        <input type="number" step="0.25" min="0" max="24"
                                            name="<?= $item['name'] ?>" id="<?= $item['name'] ?>" value="0"
                                            oninput="calcDailyTotal()"
                                            class="dt-input dt-sbwc lh-control-box w-full px-2.5 py-1.5 text-right font-mono tabular-nums text-xs sm:text-sm font-bold pr-7 min-h-[38px]">
                                        <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-mono font-semibold lh-text-muted pointer-events-none">j</span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pos 07: Waiting on 3rd Party (Bisa Tanpa Perusahaan atau Pilih Perusahaan) -->
                        <div class="lh-ledger-item flex-col !items-stretch gap-2.5" id="card_dt_3rd_party">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="lh-num-badge">07</span>
                                    <div>
                                        <span class="text-xs font-bold lh-text-title">
                                            Waiting on 3rd Party (Perusahaan Jasa / Umum)
                                        </span>
                                        <span class="text-[11px] lh-text-muted ml-1.5">
                                            Total: <strong id="label3rdTotal" class="font-mono tabular-nums text-amber-500">0.00</strong> Jam
                                        </span>
                                    </div>
                                </div>
                                <button type="button" onclick="addTpRow()"
                                    class="lh-preset-btn !py-1 !px-2.5 !text-[11px]">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                    <span>Tambah Baris 3rd Party</span>
                                </button>
                            </div>

                            <input type="hidden" name="dt_3rd_party" id="dt_3rd_party" value="0" class="dt-input dt-sbwc">
                            <div id="tpRowsList" class="space-y-2 pt-1">
                                <div class="tp-entry-row grid grid-cols-12 gap-2 items-center" id="tp_row_initial">
                                    <div class="col-span-7 sm:col-span-8">
                                        <div class="relative tp-combobox-wrapper">
                                            <input type="hidden" name="tp_company[]" class="tp-company-select" value="0" data-company-name="">
                                            
                                            <button type="button"
                                                onclick="toggleTpDropdown(this)"
                                                class="tp-combobox-trigger lh-control-box w-full px-3 py-2 text-xs font-semibold flex items-center justify-between text-left transition hover:border-sky-500 min-h-[38px] cursor-pointer">
                                                <span class="flex items-center gap-2 min-w-0 mr-1.5">
                                                    <i class="fa-solid fa-handshake text-amber-500 text-xs shrink-0"></i>
                                                    <span class="tp-selected-label truncate font-bold text-xs lh-text-title">— Tanpa Perusahaan (3rd Party Umum) —</span>
                                                </span>
                                                <i class="fa-solid fa-chevron-down text-[11px] lh-text-muted shrink-0 transition-transform duration-200 tp-chevron"></i>
                                            </button>

                                            <div class="tp-dropdown-menu hidden absolute left-0 right-0 top-full mt-1.5 z-[60] rounded-xl shadow-2xl border border-slate-700/60 overflow-hidden"
                                                 style="background: var(--lh-card-bg); box-shadow: 0 12px 28px -4px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.4);">
                                                
                                                <div class="p-2 border-b border-slate-700/50" style="background: var(--lh-input-bg);">
                                                    <div class="relative flex items-center">
                                                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-2.5 pointer-events-none"></i>
                                                        <input type="text"
                                                            placeholder="Cari nama vendor..."
                                                            autocomplete="off"
                                                            oninput="filterTpOptions(this)"
                                                            class="tp-search-input w-full pl-8 pr-7 py-1.5 text-xs rounded-lg font-medium outline-none border focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition"
                                                            style="background: var(--lh-card-bg); border-color: var(--lh-input-border); color: var(--lh-input-text);">
                                                        <button type="button"
                                                            onclick="clearTpSearch(this)"
                                                            class="tp-clear-search hidden absolute right-2 text-slate-400 hover:text-rose-500 text-xs p-1"
                                                            title="Hapus pencarian">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="tp-options-list max-h-52 overflow-y-auto p-1 divide-y divide-slate-800/40">
                                                    <div role="button" tabindex="0"
                                                        onclick="selectTpOption(this, 0, '— Tanpa Perusahaan (3rd Party Umum) —')"
                                                        data-id="0"
                                                        data-name="tanpa perusahaan umum 3rd party"
                                                        class="tp-opt-item w-full text-left px-3 py-2.5 rounded-lg text-xs font-semibold flex items-center justify-between hover:bg-sky-500/15 transition cursor-pointer is-selected bg-sky-500/10 text-sky-400">
                                                        <span class="flex items-center gap-2 truncate">
                                                            <i class="fa-solid fa-circle-notch text-[10px] text-amber-500/80"></i>
                                                            <span class="truncate font-bold">— Tanpa Perusahaan (3rd Party Umum) —</span>
                                                        </span>
                                                        <i class="fa-solid fa-check text-sky-500 text-xs tp-opt-check"></i>
                                                    </div>
                                                    <?php foreach ($thirdParties ?? [] as $tp): ?>
                                                    <div role="button" tabindex="0"
                                                        onclick="selectTpOption(this, <?= $tp['id'] ?>, '<?= esc($tp['nama'], 'js') ?>')"
                                                        data-id="<?= $tp['id'] ?>"
                                                        data-name="<?= esc(strtolower($tp['nama'])) ?>"
                                                        class="tp-opt-item w-full text-left px-3 py-2.5 rounded-lg text-xs font-semibold flex items-center justify-between hover:bg-sky-500/15 transition cursor-pointer lh-text-title">
                                                        <span class="flex items-center gap-2 truncate">
                                                            <i class="fa-solid fa-building text-[10px] text-sky-500/80"></i>
                                                            <span class="truncate font-bold"><?= esc($tp['nama']) ?></span>
                                                        </span>
                                                        <i class="fa-solid fa-check text-sky-500 text-xs tp-opt-check hidden"></i>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>

                                                <div class="tp-empty-state hidden px-4 py-3 text-center text-xs lh-text-muted">
                                                    <i class="fa-solid fa-circle-exclamation text-amber-500 mr-1"></i>
                                                    <span>Vendor tidak ditemukan di Master.</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-4 sm:col-span-3">
                                        <input type="number" step="0.25" min="0" max="24" name="tp_hours[]" value="0" oninput="calc3rdPartyTotal()"
                                            placeholder="0.00 Jam"
                                            class="dt-tp-input lh-control-box w-full px-2.5 py-1.5 text-right font-mono text-xs font-bold min-h-[38px]">
                                    </div>
                                    <div class="col-span-1 flex justify-end">
                                        <button type="button" onclick="removeTpRow(this)" title="Hapus / Reset Baris"
                                            class="lh-sisa-mini-btn w-8 h-8 flex items-center justify-center rounded-lg hover:border-rose-500 hover:text-rose-500">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- B. 2 POS UNPAID (NPT INTERNAL RIG) -->
                    <div class="space-y-2.5 pt-3 lh-divider-t">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-rose-500 flex items-center gap-1.5">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            B. Kategori UNPAID (2 Pos NPT Internal Rig — Mengurangi Revenue &amp; Reliability)
                        </span>

                        <div class="lh-ledger-grid">
                            <!-- Pos 12 (Unpaid 01): Repair / Waiting For Rig -->
                            <div class="lh-ledger-item" id="card_dt_rig">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="lh-num-badge">12</span>
                                    <div class="min-w-0">
                                        <label for="dt_rig" class="text-xs font-bold lh-text-title block truncate cursor-pointer">
                                            Repair / Waiting For Rig
                                        </label>
                                        <span class="text-[10px] lh-text-muted block truncate">Kerusakan mesin rig, drawwork, pompa</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="fillRemainingToField('dt_rig')"
                                        class="lh-sisa-mini-btn" title="Isi sisa jam ke Repair Rig">
                                        +Sisa
                                    </button>
                                    <div class="relative w-24 sm:w-28">
                                        <input type="number" step="0.25" min="0" max="24"
                                            name="dt_rig" id="dt_rig" value="0"
                                            oninput="calcDailyTotal()"
                                            class="dt-input dt-unpaid lh-control-box w-full px-2.5 py-1.5 text-right font-mono tabular-nums text-xs sm:text-sm font-bold pr-7 min-h-[38px]">
                                        <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-mono font-semibold lh-text-muted pointer-events-none">j</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Pos 13 (Unpaid 02): Waiting Tool & Personel -->
                            <div class="lh-ledger-item" id="card_dt_tool">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="lh-num-badge">13</span>
                                    <div class="min-w-0">
                                        <label for="dt_tool" class="text-xs font-bold lh-text-title block truncate cursor-pointer">
                                            Waiting Tool &amp; Personel
                                        </label>
                                        <span class="text-[10px] lh-text-muted block truncate">Kendala peralatan kerja atau kru rig</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="fillRemainingToField('dt_tool')"
                                        class="lh-sisa-mini-btn" title="Isi sisa jam ke Waiting Tool">
                                        +Sisa
                                    </button>
                                    <div class="relative w-24 sm:w-28">
                                        <input type="number" step="0.25" min="0" max="24"
                                            name="dt_tool" id="dt_tool" value="0"
                                            oninput="calcDailyTotal()"
                                            class="dt-input dt-unpaid lh-control-box w-full px-2.5 py-1.5 text-right font-mono tabular-nums text-xs sm:text-sm font-bold pr-7 min-h-[38px]">
                                        <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-mono font-semibold lh-text-muted pointer-events-none">j</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- C. POS YEARLY MAINTENANCE (MTC) — NON-BILLABLE, BUKAN UNPAID -->
                    <div class="space-y-2.5 pt-3 lh-divider-t">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-purple-500 flex items-center gap-1.5">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            C. Yearly Maintenance (MTC) — Non-Billable, Memakai Kuota 24 Jam
                        </span>

                        <div class="lh-ledger-item lh-ledger-yearly" id="card_yearly_jam">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="lh-num-badge lh-num-yearly">14</span>
                                <div class="min-w-0">
                                    <label for="yearly_jam" class="text-xs font-bold lh-text-title block truncate cursor-pointer">
                                        Yearly MTC
                                    </label>
                                    <span class="text-[10px] lh-text-muted block truncate">Perawatan tahunan — Rp 0, bukan UNPAID</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" onclick="fillRemainingToField('yearly_jam')"
                                    class="lh-sisa-mini-btn lh-sisa-yearly" title="Isi sisa jam hari ini ke Yearly MTC">
                                    +Sisa
                                </button>
                                <div class="relative w-24 sm:w-28">
                                    <input type="number" step="0.25" min="0" max="24"
                                        name="yearly_jam" id="yearly_jam" value="0"
                                        oninput="calcDailyTotal()"
                                        class="dt-input dt-yearly lh-control-box w-full px-2.5 py-1.5 text-right font-mono tabular-nums text-xs sm:text-sm font-bold pr-7 min-h-[38px]">
                                    <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-mono font-semibold lh-text-muted pointer-events-none">j</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ─── BAGIAN 4: REMARK / KETERANGAN HARIAN ─── -->
                <div class="lh-surface-card p-5 space-y-3.5">
                    <div class="flex flex-wrap items-center justify-between gap-2 lh-divider-b pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-md lh-badge-sky font-mono text-xs font-black flex items-center justify-center">04</span>
                            <div>
                                <h3 class="text-xs font-extrabold uppercase tracking-wider lh-text-title">
                                    Keterangan / Remark Operasional Harian
                                </h3>
                                <p class="text-[11px] lh-text-muted">
                                    Terisi otomatis sesuai jam Downtime/NPT (contoh: <span class="font-mono font-semibold">0,5 HR SWA Heavy Rain + Thunder. 5,5 HR WO Dry Road.</span>)
                                </p>
                            </div>
                        </div>
                        <button type="button" onclick="generateSmartRemark(true)"
                            class="lh-preset-btn text-[11px]">
                            <i class="fa-solid fa-wand-magic-sparkles text-sky-500"></i>
                            <span>Buat Remark Otomatis dari Jam</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold lh-text-sec uppercase mb-1.5">
                                Remark Kegiatan / NPT Umum
                            </label>
                            <textarea name="remark_npt" id="remarkNpt" rows="2"
                                oninput="onManualRemarkInput('npt')"
                                placeholder="Otomatis terisi saat jam diisi (Contoh: 0,5 HR SWA Heavy Rain + Thunder. 5,5 HR WO Dry Road.)"
                                class="lh-control-box w-full px-3 py-2 text-xs font-medium"></textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-rose-500 uppercase mb-1.5">
                                Remark Khusus Unpaid (Jika Ada Kerusakan Rig/Alat)
                            </label>
                            <textarea name="remark_unpaid" id="remarkUnpaid" rows="2"
                                oninput="onManualRemarkInput('unpaid')"
                                placeholder="Otomatis terisi jika ada jam Unpaid (Contoh: 1,5 HR Repair Rig.)"
                                class="lh-control-box w-full px-3 py-2 text-xs font-medium"></textarea>
                        </div>
                    </div>
                </div>


            </div>

            <!-- ══════════════════════════════════════════════════════════════════
                 KOLOM KANAN (4 COL): MONITOR 24 JAM & TOMBOL SIMPAN + DAFTAR SUMUR
                 (Berada di sisi kanan sehingga TIDAK menutupi form saat di-scroll!)
                 ══════════════════════════════════════════════════════════════════ -->
            <div class="xl:col-span-4 space-y-4 xl:sticky xl:top-4">

                <!-- KARTU 1: MONITOR KALKULATOR 24 JAM & TOMBOL SIMPAN -->
                <div class="lh-surface-card p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2 lh-divider-b pb-3">
                        <div>
                            <span class="text-[10px] font-mono uppercase tracking-widest lh-text-muted block">Status Kalkulasi</span>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider lh-text-title mt-0.5">
                                Monitor Neraca 24 Jam
                            </h3>
                        </div>
                        <span id="formModeBadge" class="px-2.5 py-1 rounded-md lh-badge-emerald text-[10px] font-extrabold uppercase tracking-wider">
                            Input Baru
                        </span>
                    </div>

                    <!-- Angka Utama Total Jam & Sleek 24H Gauge -->
                    <div class="lh-sub-panel p-4 sm:p-5 text-center border border-slate-200 dark:border-white/5">
                        <div class="text-[11px] font-mono font-bold uppercase tracking-wider lh-text-muted mb-1.5 tabular-nums" id="remainingHoursHint">
                            Sisa Hari Ini: 24.00 Jam
                        </div>
                        <div id="labelGrandTotal" class="font-mono font-black text-2xl sm:text-3xl tracking-tight text-sky-600 dark:text-sky-400 tabular-nums">
                            0.00 / 24.00 Jam
                        </div>

                        <!-- Sleek Capsule Progress Bar 24 Jam -->
                        <div class="w-full h-3 rounded-full bg-slate-200 dark:bg-slate-800/80 p-0.5 overflow-hidden flex border border-slate-300/70 dark:border-slate-700/60 shadow-inner mt-3">
                            <div id="barOtherWell" class="h-full bg-violet-500 rounded-full transition-all duration-300" style="width:0%" title="Jam Sumur Lain"></div>
                            <div id="barMiru" class="h-full bg-sky-500 rounded-full transition-all duration-300" style="width:0%" title="MIRU"></div>
                            <div id="barOps" class="h-full bg-emerald-500 rounded-full transition-all duration-300" style="width:0%" title="Operasi"></div>
                            <div id="barSbwc" class="h-full bg-amber-500 rounded-full transition-all duration-300" style="width:0%" title="SBWC"></div>
                            <div id="barYearly" class="h-full bg-purple-500 rounded-full transition-all duration-300" style="width:0%" title="Yearly MTC"></div>
                            <div id="barUnpaid" class="h-full bg-rose-500 rounded-full transition-all duration-300" style="width:0%" title="Unpaid"></div>
                        </div>

                        <div id="badgeValidation" class="text-[11px] font-mono font-bold lh-text-sec mt-2.5 tabular-nums">
                            ✓ Siap diisi (Maksimal 24.00 Jam/Hari)
                        </div>
                    </div>

                    <!-- Breakdown Rincian Jam (Senior-Proof Tabular) -->
                    <div class="grid grid-cols-2 gap-2 text-center">
                        <div class="lh-sub-panel p-3 border border-slate-200 dark:border-white/5">
                            <span class="text-[10px] font-bold uppercase lh-text-muted block">MIRU</span>
                            <strong id="recapMiru" class="font-mono tabular-nums text-sm sm:text-base font-black text-sky-500">0.00</strong>
                            <span class="text-[10px] font-mono lh-text-muted">j</span>
                        </div>
                        <div class="lh-sub-panel p-3 border border-slate-200 dark:border-white/5">
                            <span class="text-[10px] font-bold uppercase lh-text-muted block">Operasi</span>
                            <strong id="recapOps" class="font-mono tabular-nums text-sm sm:text-base font-black text-emerald-500">0.00</strong>
                            <span class="text-[10px] font-mono lh-text-muted">j</span>
                        </div>
                        <div class="lh-sub-panel p-3 border border-slate-200 dark:border-white/5">
                            <span class="text-[10px] font-bold uppercase lh-text-muted block">Downtime</span>
                            <strong id="recapDt" class="font-mono tabular-nums text-sm sm:text-base font-black text-amber-500">0.00</strong>
                            <span class="text-[10px] font-mono lh-text-muted">j</span>
                        </div>
                        <div class="lh-sub-panel p-3 border border-slate-200 dark:border-white/5">
                            <span class="text-[10px] font-bold uppercase lh-text-muted block" title="Downtime di luar Unpaid (dibayar sesuai bobot kontrak)">SBWC</span>
                            <strong id="recapSbwc" class="font-mono tabular-nums text-sm sm:text-base font-black text-violet-500">0.00</strong>
                            <span class="text-[10px] font-mono lh-text-muted">j</span>
                        </div>
                        <div class="lh-sub-panel p-3 border border-purple-500/30">
                            <span class="text-[10px] font-bold uppercase text-purple-500 block" title="Yearly MTC: non-billable, bukan UNPAID">Yearly MTC</span>
                            <strong id="recapYearly" class="font-mono tabular-nums text-sm sm:text-base font-black text-purple-500">0.00</strong>
                            <span class="text-[10px] font-mono lh-text-muted">j</span>
                        </div>
                    </div>

                    <!-- Tombol Simpan & Reset (Complete Job ada di bilah atas Well) -->
                    <div class="space-y-2 pt-1">
                        <div id="sidebarWellCompleteNotice" class="hidden lh-sidebar-notice space-y-1 transition-all">
                            <div class="flex items-center gap-2 text-xs font-black tracking-tight text-emerald-400">
                                <i class="fa-solid fa-flag-checkered"></i>
                                <span id="sidebarNoticeTitle">Jadwal Well Lengkap</span>
                            </div>
                            <p class="text-[11px] leading-snug" id="sidebarNoticeDesc">
                                Semua tanggal sudah tercatat. Simpan log hari ini, lalu klik <strong>Complete Job</strong> di bilah atas untuk mengisi tanggal &amp; jam selesai.
                            </p>
                        </div>

                        <button type="submit" id="btnSubmitDaily" <?= empty($wells) ? 'disabled' : '' ?>
                            onclick="document.getElementById('inputAfterSaveAction').value = '';"
                            class="lh-btn-submit-main">
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>SIMPAN DAILY REPORT</span>
                        </button>

                        <button type="button" onclick="resetFormToDefault()"
                            class="lh-btn-reset">
                            <i class="fa-solid fa-rotate-left text-[10px]"></i>
                            <span>Reset / Bersihkan Form</span>
                        </button>
                    </div>
                </div>

                <!-- KARTU 2: DAFTAR SUMUR BULAN INI -->
                <div class="lh-surface-card p-5">
                    <div class="flex items-center justify-between gap-2 mb-3 lh-divider-b pb-3">
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider lh-text-title flex items-center gap-1.5">
                                <i class="fa-solid fa-oil-well text-sky-500"></i>
                                <span>Daftar Sumur Bulan Ini (<span id="wellCountBadge"><?= count($wells) ?></span> Well)</span>
                            </h3>
                            <p class="text-[11px] lh-text-muted mt-0.5">
                                Klik sumur untuk memilih &amp; mengisi tanggalnya.
                            </p>
                        </div>
                        <a href="<?= $tambahSumurUrl ?>"
                            class="h-10 sm:h-11 px-4 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-extrabold shadow-md border border-sky-400/40 transition flex items-center gap-2 shrink-0">
                            <i class="fa-solid fa-plus text-xs"></i>
                            <span>Tambah Well Job #<?= $nextNoWellAuto ?></span>
                        </a>
                    </div>

                    <div id="wellCardsContainer" class="space-y-2 max-h-72 overflow-y-auto pr-1">
                        <?php if (!empty($wells)): ?>
                        <?php foreach ($wells as $w): ?>
                        <?php
                            $wStart = $w['tanggal_mulai'] ?? '';
                            $wEnd   = $w['tanggal_selesai'] ?? $wStart;
                            $stJob  = strtoupper($w['status_job'] ?: 'JOB PROGRESS');
                            $stBadge = 'lh-badge-amber';
                            if ($stJob === 'JOB COMPLETED') {
                                $stBadge = 'lh-badge-emerald';
                            } elseif ($stJob === 'YEARLY MAINTENANCE') {
                                $stBadge = 'lh-badge-yearly';
                            } elseif ($stJob === 'JOB SUSPEND') {
                                $stBadge = 'lh-badge-rose';
                            }
                        ?>
                        <button type="button"
                            onclick="selectWellFromCard('<?= $w['id'] ?>')"
                            id="wellCard_<?= $w['id'] ?>"
                            class="well-summary-card w-full lh-sub-panel p-2.5 text-left hover:border-sky-500 transition flex items-center justify-between gap-2 cursor-pointer">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-1.5 py-0.5 rounded lh-badge-sky font-mono text-[10px] font-black">
                                        #<?= esc($w['no_well']) ?>
                                    </span>
                                    <span class="text-xs font-extrabold lh-text-title truncate">
                                        <?= esc($w['nama_lokasi']) ?>
                                    </span>
                                </div>
                                <div class="text-[11px] lh-text-muted font-mono mt-0.5">
                                    <?= $wStart ? date('d/m', strtotime($wStart)) : '-' ?> s/d <?= $wEnd ? date('d/m/Y', strtotime($wEnd)) : '-' ?>
                                    · Total: <strong class="lh-text-title"><?= number_format((float)($w['total_jam'] ?? 0), 2) ?>j</strong>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase shrink-0 <?= $stBadge ?>">
                                <?= esc($stJob) ?>
                            </span>
                        </button>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div id="emptyWellsSidebarText" class="text-center py-5 text-xs lh-text-muted">
                            Belum ada sumur terdaftar di bulan ini. Klik <strong>Tambah Well Job #1</strong> di atas.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </form>

<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<!-- ═════════════════════════════════════════════════════════════════════ -->
<!-- MODAL OVERVIEW / PREVIEW DOKUMEN LAPORAN HARIAN                     -->
<!-- ═════════════════════════════════════════════════════════════════════ -->
<div id="modalPreviewDokumenLog" class="simor-modal-backdrop hidden" style="display: none !important;" onclick="if(event.target===this) closeModalPreviewDokumen()">
    <div class="simor-modal-dialog relative w-full max-w-5xl rounded-3xl bg-slate-900 border-2 border-slate-700 shadow-2xl p-5 sm:p-6 flex flex-col max-h-[92vh] overflow-hidden" onclick="event.stopPropagation()">
        <!-- Header Modal -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-800 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-sky-500/15 border border-sky-500/30 flex items-center justify-center text-sky-400 text-lg shrink-0">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h3 id="previewDocModalTitle" class="text-base font-extrabold text-white truncate max-w-sm sm:max-w-md">Dokumen Laporan</h3>
                        <span id="previewDocModalBadge" class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30">PDF</span>
                    </div>
                    <p id="previewDocModalSubtitle" class="text-xs text-slate-400 mt-0.5 truncate">Pratinjau berkas laporan harian operasi rig</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="btnDocModalDownload" href="#" target="_blank"
                    class="h-9 px-3.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs flex items-center gap-1.5 transition shadow">
                    <i class="fa-solid fa-download text-xs"></i>
                    <span>Unduh Asli</span>
                </a>
                <button type="button" onclick="closeModalPreviewDokumen()"
                    class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-rose-500/20 text-slate-400 hover:text-rose-400 flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Body Pratinjau Dokumen -->
        <div class="py-4 flex-1 overflow-auto min-h-[360px] sm:min-h-[480px] flex flex-col items-center justify-center bg-slate-950/60 rounded-2xl border border-slate-800/80 my-3 p-2 relative">
            <div id="previewDocLoader" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900/80 gap-3 z-10 transition-opacity" style="display: none;">
                <i class="fa-solid fa-circle-notch fa-spin text-3xl text-sky-400"></i>
                <span class="text-xs font-mono text-slate-300">Memuat pratinjau dokumen...</span>
            </div>

            <!-- Frame PDF / Dokumen Browser-Supported -->
            <iframe id="previewDocIframe" src="about:blank" class="w-full h-full min-h-[450px] rounded-xl border-0 hidden" style="display: none;"></iframe>

            <!-- Wrapper Gambar jika PNG/JPG -->
            <div id="previewDocImageWrapper" class="max-w-full max-h-[70vh] overflow-auto hidden flex items-center justify-center" style="display: none;">
                <img id="previewDocImage" alt="" class="max-w-full max-h-[68vh] rounded-xl object-contain shadow-lg border border-slate-700/50">
            </div>

            <!-- Fallback Dokumen Lain (Word / Excel / ZIP) -->
            <div id="previewDocFallback" class="hidden flex-col items-center justify-center text-center p-6 max-w-md" style="display: none;">
                <div class="w-16 h-16 rounded-3xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center text-2xl mb-3">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <h4 class="text-sm font-bold text-white mb-1">Dokumen Terlampir</h4>
                <p class="text-xs text-slate-400 leading-relaxed mb-4">
                    Format berkas ini (<span id="fallbackDocExt" class="font-mono text-amber-300 font-bold">DOC</span>) tidak dapat dirender langsung di dalam browser. Silakan unduh dokumen untuk membukanya di aplikasi terkait.
                </p>
                <a id="fallbackDocDownloadBtn" href="#" target="_blank"
                    class="h-10 px-4 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs inline-flex items-center gap-2 transition shadow">
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                    <span>Unduh Dokumen Sekarang</span>
                </a>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="flex items-center justify-between pt-3 border-t border-slate-800 text-xs text-slate-400 shrink-0 mt-auto font-mono">
            <span class="flex items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-emerald-400 text-[10px]"></i>
                Single Source of Truth Daily Report Attachment
            </span>
            <button type="button" onclick="closeModalPreviewDokumen()"
                class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs cursor-pointer transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- ═════════════════════════════════════════════════════════════════════ -->
<!-- MODAL UPLOAD LAPORAN HARIAN (OTOMATIS MUNCUL SETELAH SIMPAN LOG)     -->
<!-- ═════════════════════════════════════════════════════════════════════ -->
<div id="modalUploadLaporan" class="simor-modal-backdrop hidden" style="display: none !important;">
    <div class="simor-modal-dialog relative w-full max-w-lg rounded-3xl bg-slate-900 border-2 border-slate-700 shadow-2xl p-5 sm:p-6 flex flex-col max-h-[92vh] overflow-hidden">
        <!-- Header -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-800 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div id="uploadModalIcon" class="w-10 h-10 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 text-lg shrink-0 transition-colors">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>
                <div class="min-w-0">
                    <h3 id="uploadModalTitle" class="text-base font-extrabold text-white truncate">Upload Laporan Harian</h3>
                    <p id="uploadModalSubtitle" class="text-xs text-slate-400 mt-0.5 truncate">Daily Report tersimpan — lengkapi lampiran laporan</p>
                </div>
            </div>
            <button type="button" id="uploadModalCloseBtn" onclick="closeUploadLaporanModal()"
                class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-rose-500/20 text-slate-400 hover:text-rose-400 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Banner sukses simpan log -->
        <div class="mt-3 px-3.5 py-2.5 rounded-xl bg-sky-500/10 border border-sky-500/30 text-xs text-sky-200 flex items-start gap-2 shrink-0">
            <i class="fa-solid fa-circle-check text-sky-400 mt-0.5"></i>
            <span id="uploadModalSaveMsg" class="leading-snug">Log harian berhasil disimpan.</span>
        </div>

        <!-- Body -->
        <div class="py-4 flex-1 overflow-auto flex flex-col gap-3">
            <!-- Dropzone -->
            <div id="uploadDropzone"
                class="border-2 border-dashed border-slate-600 hover:border-sky-400 bg-slate-800/40 hover:bg-slate-800/70 rounded-2xl px-4 py-7 flex flex-col items-center justify-center gap-2 text-center cursor-pointer transition group">
                <div class="w-12 h-12 rounded-2xl bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center text-xl group-hover:scale-110 transition">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>
                <p class="text-sm font-bold text-white">Tarik &amp; lepas file laporan di sini</p>
                <p class="text-[11px] text-slate-400">atau <span class="text-sky-400 font-bold underline decoration-dotted">klik untuk memilih file</span></p>
                <p class="text-[10px] font-mono text-slate-500">PDF, DOCX, XLSX, JPG, PNG &middot; Maks 20MB</p>
            </div>
            <input type="file" id="uploadModalFileInput" accept=".pdf,.png,.jpg,.jpeg,.doc,.docx,.xls,.xlsx" class="hidden">

            <!-- Error banner -->
            <div id="uploadModalError" class="hidden px-3.5 py-2.5 rounded-xl bg-rose-500/10 border border-rose-500/40 text-xs text-rose-300 flex items-start gap-2">
                <i class="fa-solid fa-circle-exclamation text-rose-400 mt-0.5 shrink-0"></i>
                <span id="uploadModalErrorMsg" class="leading-snug"></span>
            </div>

            <!-- Kartu file terpilih + progress -->
            <div id="uploadModalFileCard" class="hidden rounded-2xl border border-slate-700 bg-slate-800/60 p-3.5 flex-col gap-3" style="display: none;">
                <div class="flex items-center gap-3">
                    <div id="uploadFileIcon" class="w-10 h-10 rounded-xl bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center text-base shrink-0 transition-colors">
                        <i class="fa-solid fa-file-arrow-up"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p id="uploadFileName" class="text-sm font-bold text-white truncate">file.pdf</p>
                        <p id="uploadFileSize" class="text-[11px] font-mono text-slate-400 mt-0.5">0 KB</p>
                    </div>
                    <span id="uploadFileStatusIcon" class="shrink-0"></span>
                </div>

                <!-- Progress bar -->
                <div id="uploadProgressWrap" class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <span id="uploadProgressLabel" class="text-[11px] font-bold text-slate-300">Mengunggah... 0%</span>
                        <span id="uploadProgressPct" class="text-[11px] font-mono font-bold text-slate-300">0%</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-slate-700/80 overflow-hidden">
                        <div id="uploadProgressBar" class="h-full w-0 rounded-full bg-sky-500 transition-all duration-200 ease-out"></div>
                    </div>
                </div>

                <!-- Status text -->
                <p id="uploadStatusText" class="hidden text-xs font-bold text-emerald-400 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-check"></i>
                    Laporan berhasil diupload
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="pt-3 border-t border-slate-800 shrink-0 flex items-center justify-between gap-2">
            <button type="button" id="uploadModalLaterBtn" onclick="closeUploadLaporanModal(true)"
                class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs cursor-pointer transition">
                Upload Nanti
            </button>
            <div class="flex items-center gap-2">
                <button type="button" id="uploadModalRetryBtn" onclick="retryUploadLaporan()" class="hidden px-4 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-400 text-white font-bold text-xs cursor-pointer transition">
                    <i class="fa-solid fa-rotate-right text-xs mr-1"></i>Coba Lagi
                </button>
                <button type="button" id="uploadModalUploadBtn" onclick="startUploadLaporan()" disabled
                    class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-extrabold text-xs cursor-pointer transition shadow-md disabled:opacity-40 disabled:cursor-not-allowed flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up text-xs"></i>
                    <span>Upload Sekarang</span>
                </button>
                <button type="button" id="uploadModalDoneBtn" onclick="finishUploadLaporan()" class="hidden px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-xs cursor-pointer transition shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Selesai</span>
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const periodMinDate = '<?= sprintf('%04d-%02d-01', $tahun, $bulan) ?>';
    const periodMaxDate = '<?= sprintf('%04d-%02d-%02d', $tahun, $bulan, cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun)) ?>';
    const existingLogsData = <?= json_encode($recentLogs ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    const logsByWellDateMap = {};
    existingLogsData.forEach(lg => {
        const key = `${lg.daily_report_id}_${lg.tanggal}`;
        logsByWellDateMap[key] = lg;
    });

    let localPreviewBlobUrl = null;

    function closeModalPreviewDokumen() {
        const modal = document.getElementById('modalPreviewDokumenLog');
        if (modal) {
            modal.style.setProperty('display', 'none', 'important');
            modal.classList.add('hidden');
        }
        const iframe = document.getElementById('previewDocIframe');
        if (iframe) {
            iframe.src = 'about:blank';
            iframe.style.display = 'none';
        }
        const imgEl = document.getElementById('previewDocImage');
        if (imgEl) imgEl.removeAttribute('src');
        const imgWrap = document.getElementById('previewDocImageWrapper');
        if (imgWrap) imgWrap.style.display = 'none';
        const fallback = document.getElementById('previewDocFallback');
        if (fallback) fallback.style.display = 'none';
        const loader = document.getElementById('previewDocLoader');
        if (loader) loader.style.display = 'none';
        if (typeof unlockModalScroll === 'function') unlockModalScroll();
    }

    function previewLogFileDirect(data) {
        if (!data || !data.file_report) return;
        const fileName = data.file_report_name || data.file_report;
        const fileExt = fileName.split('.').pop().toLowerCase();
        const fileUrl = `<?= base_url('daily-report/view-lampiran-log') ?>/${data.id}`;
        const downloadUrl = `<?= base_url('daily-report/download-lampiran-log') ?>/${data.id}`;
        displayFileInPreviewModal(fileName, fileExt, fileUrl, downloadUrl);
    }

    function previewCurrentLogDocument() {
        const sel = document.getElementById('selectWell');
        const tgl = document.getElementById('inputTanggal');
        if (!sel || !tgl) return;

        const wellKey = `${sel.value}_${tgl.value}`;
        const logData = logsByWellDateMap[wellKey];
        if (!logData || !logData.file_report) {
            simorAlert('Belum ada berkas dokumen laporan untuk tanggal ini.');
            return;
        }

        const fileName = logData.file_report_name || logData.file_report;
        const fileExt = fileName.split('.').pop().toLowerCase();
        const fileUrl = `<?= base_url('daily-report/view-lampiran-log') ?>/${logData.id}`;
        const downloadUrl = `<?= base_url('daily-report/download-lampiran-log') ?>/${logData.id}`;
        displayFileInPreviewModal(fileName, fileExt, fileUrl, downloadUrl);
    }

    function previewLocalSelectedFile() {
        const inp = document.getElementById('inputFileReport');
        if (!inp || !inp.files || !inp.files[0]) return;

        const file = inp.files[0];
        const fileName = file.name;
        const fileExt = fileName.split('.').pop().toLowerCase();

        if (localPreviewBlobUrl) URL.revokeObjectURL(localPreviewBlobUrl);
        localPreviewBlobUrl = URL.createObjectURL(file);

        displayFileInPreviewModal(fileName, fileExt, localPreviewBlobUrl, localPreviewBlobUrl);
    }

    function displayFileInPreviewModal(fileName, fileExt, viewUrl, downloadUrl) {
        const titleEl = document.getElementById('previewDocModalTitle');
        const badgeEl = document.getElementById('previewDocModalBadge');
        const dlBtn   = document.getElementById('btnDocModalDownload');

        if (titleEl) titleEl.textContent = fileName;
        if (badgeEl) badgeEl.textContent = fileExt.toUpperCase();
        if (dlBtn) dlBtn.href = downloadUrl;

        const loader   = document.getElementById('previewDocLoader');
        const iframe   = document.getElementById('previewDocIframe');
        const imgWrap  = document.getElementById('previewDocImageWrapper');
        const imgEl    = document.getElementById('previewDocImage');
        const fallback = document.getElementById('previewDocFallback');

        if (loader) {
            loader.style.setProperty('display', 'flex', 'important');
            loader.classList.remove('hidden');
        }
        if (iframe) {
            iframe.style.setProperty('display', 'none', 'important');
            iframe.classList.add('hidden');
        }
        if (imgWrap) {
            imgWrap.style.setProperty('display', 'none', 'important');
            imgWrap.classList.add('hidden');
        }
        if (fallback) {
            fallback.style.setProperty('display', 'none', 'important');
            fallback.classList.add('hidden');
        }

        const modal = document.getElementById('modalPreviewDokumenLog');
        if (modal) {
            modal.style.setProperty('display', 'flex', 'important');
            modal.classList.remove('hidden');
        }
        if (typeof lockModalScroll === 'function') lockModalScroll();

        const imageExtensions = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'bmp'];
        const isPdf = (fileExt === 'pdf');
        const isImage = imageExtensions.includes(fileExt);

        if (isPdf) {
            if (iframe) {
                iframe.src = viewUrl;
                iframe.onload = () => {
                    if (loader) {
                        loader.style.setProperty('display', 'none', 'important');
                        loader.classList.add('hidden');
                    }
                    iframe.style.setProperty('display', 'block', 'important');
                    iframe.classList.remove('hidden');
                };
            }
        } else if (isImage) {
            if (imgEl && imgWrap) {
                imgEl.src = viewUrl;
                imgEl.onload = () => {
                    if (loader) {
                        loader.style.setProperty('display', 'none', 'important');
                        loader.classList.add('hidden');
                    }
                    imgWrap.style.setProperty('display', 'flex', 'important');
                    imgWrap.classList.remove('hidden');
                };
            }
        } else {
            if (loader) {
                loader.style.setProperty('display', 'none', 'important');
                loader.classList.add('hidden');
            }
            const extEl = document.getElementById('fallbackDocExt');
            const fbDl  = document.getElementById('fallbackDocDownloadBtn');
            if (extEl) extEl.textContent = fileExt.toUpperCase();
            if (fbDl) fbDl.href = downloadUrl;
            if (fallback) {
                fallback.style.setProperty('display', 'flex', 'important');
                fallback.classList.remove('hidden');
            }
        }
    }

    function updateFileAttachmentUI(logData) {
        const curDate = document.getElementById('inputTanggal') ? document.getElementById('inputTanggal').value : '';
        const dateFormatted = formatShortIndoDate(curDate);

        const inputFile = document.getElementById('inputFileReport');
        if (inputFile) inputFile.value = '';

        const preview = document.getElementById('selectedFilePreview');
        if (preview) {
            preview.style.setProperty('display', 'none', 'important');
            preview.classList.add('hidden');
        }

        const errBanner = document.getElementById('fileUploadErrorBanner');
        if (errBanner) errBanner.classList.add('hidden');

        const sectionUpload = document.getElementById('sectionFileUpload');
        if (sectionUpload) sectionUpload.classList.remove('border-rose-500', 'bg-rose-500/10', 'ring-2', 'ring-rose-500/30');

        const lblDate = document.getElementById('lblActiveDateFile');
        if (lblDate) lblDate.textContent = dateFormatted;

        const existingBox = document.getElementById('existingFileBox');
        const dropzoneArea = document.getElementById('dropzoneArea');
        const badgeRequired = document.getElementById('badgeUploadRequired');

        const hasFile = Boolean(logData && logData.file_report);

        if (hasFile) {
            if (existingBox) {
                existingBox.style.setProperty('display', 'flex', 'important');
                existingBox.classList.remove('hidden');
            }
            if (dropzoneArea) {
                dropzoneArea.style.setProperty('display', 'none', 'important');
                dropzoneArea.classList.add('hidden');
            }
            if (badgeRequired) {
                badgeRequired.className = 'px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-emerald-500/20 text-emerald-400 border border-emerald-500/30';
                badgeRequired.innerHTML = '<i class="fa-solid fa-check mr-0.5"></i>Terlampir';
            }

            const nameEl = document.getElementById('existingFileName');
            if (nameEl) nameEl.textContent = logData.file_report_name || logData.file_report;

            const sizeEl = document.getElementById('existingFileSize');
            if (sizeEl) {
                const kb = logData.file_report_size ? (logData.file_report_size / 1024).toFixed(1) + ' KB' : '';
                sizeEl.textContent = kb ? `${kb} · ${dateFormatted}` : dateFormatted;
            }

            const btnView = document.getElementById('btnViewExistingFile');
            if (btnView) btnView.href = `<?= base_url('daily-report/view-lampiran-log') ?>/${logData.id}`;

            const btnDl = document.getElementById('btnDownloadExistingFile');
            if (btnDl) btnDl.href = `<?= base_url('daily-report/download-lampiran-log') ?>/${logData.id}`;

        } else {
            if (existingBox) {
                existingBox.style.setProperty('display', 'none', 'important');
                existingBox.classList.add('hidden');
            }
            if (dropzoneArea) {
                dropzoneArea.style.setProperty('display', 'flex', 'important');
                dropzoneArea.classList.remove('hidden');
            }
            if (badgeRequired) {
                badgeRequired.className = 'px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-slate-500/20 text-slate-400 border border-slate-500/30';
                badgeRequired.innerHTML = 'Belum Upload';
            }
        }
    }

    function triggerReplaceFile() {
        const dropzoneArea = document.getElementById('dropzoneArea');
        if (dropzoneArea) {
            dropzoneArea.classList.remove('hidden');
            const inp = document.getElementById('inputFileReport');
            if (inp) inp.click();
        }
    }

    function onFileReportChange(input) {
        const preview = document.getElementById('selectedFilePreview');
        const nameEl  = document.getElementById('selectedFileName');
        const sizeEl  = document.getElementById('selectedFileSize');
        const errBanner = document.getElementById('fileUploadErrorBanner');
        const errMsg = document.getElementById('fileUploadErrorMessage');
        if (errBanner) errBanner.classList.add('hidden');

        const sectionUpload = document.getElementById('sectionFileUpload');
        if (sectionUpload) sectionUpload.classList.remove('border-rose-500', 'bg-rose-500/10', 'ring-2', 'ring-rose-500/30');

        if (!input.files || !input.files[0]) {
            if (preview) preview.classList.add('hidden');
            return;
        }

        const file = input.files[0];
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const allowed = ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        const showErr = (msg) => {
            if (errBanner) errBanner.classList.remove('hidden');
            if (errMsg) errMsg.textContent = msg;
            input.value = '';
            if (preview) preview.classList.add('hidden');
        };

        if (!allowed.includes(ext)) {
            showErr('Format berkas tidak didukung. Gunakan PDF, XLS, XLSX, DOC, DOCX, JPG, atau PNG.');
            return;
        }
        if (file.size > 20 * 1024 * 1024) {
            showErr('Ukuran berkas melebihi 20MB. Pilih berkas yang lebih kecil.');
            return;
        }

        if (nameEl) nameEl.textContent = file.name;
        if (sizeEl) sizeEl.textContent = `Mengunggah... 0%`;
        if (preview) preview.classList.remove('hidden');

        uploadLaporanTanggal(file, input);
    }

    /**
     * Upload laporan LANGSUNG untuk sumur + tanggal yang sedang dipilih.
     * Tidak terikat tanggal hari ini, tidak wajib, dan tidak menyentuh angka log.
     */
    function uploadLaporanTanggal(file, input) {
        const sel = document.getElementById('selectWell');
        const tgl = document.getElementById('inputTanggal');
        const sizeEl = document.getElementById('selectedFileSize');
        const errBanner = document.getElementById('fileUploadErrorBanner');
        const errMsg = document.getElementById('fileUploadErrorMessage');

        if (!sel || !sel.value || !tgl || !tgl.value) {
            if (sizeEl) sizeEl.textContent = 'Pilih sumur & tanggal dulu';
            return;
        }

        const wellId  = sel.value;
        const tanggal = tgl.value;
        const csrfInput = document.querySelector('input[name="csrf_simor_token"]');
        const formData = new FormData();
        formData.append('daily_report_id', wellId);
        formData.append('tanggal', tanggal);
        formData.append('file_report', file);
        if (csrfInput) formData.append(csrfInput.name, csrfInput.value);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '<?= base_url('daily-report/upload-lampiran-tanggal') ?>', true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');

        xhr.upload.onprogress = (e) => {
            if (!e.lengthComputable || !sizeEl) return;
            sizeEl.textContent = `Mengunggah... ${Math.min(100, Math.round(e.loaded / e.total * 100))}%`;
        };

        xhr.onload = () => {
            let data = null;
            try { data = JSON.parse(xhr.responseText); } catch (e) {}
            if (data && data.csrf_hash) updateCsrfTokensOnPage(data.csrf_hash);

            if (xhr.status >= 200 && xhr.status < 300 && data && data.status === 'success') {
                if (input) input.value = ''; // sudah tersimpan; jangan dobel saat simpan log
                const key = `${wellId}_${tanggal}`;
                logsByWellDateMap[key] = Object.assign(logsByWellDateMap[key] || {}, {
                    daily_report_id: Number(wellId),
                    tanggal: tanggal,
                    id: data.log_id,
                    file_report: data.file_report,
                    file_report_name: data.file_report_name,
                    file_report_size: data.file_report_size,
                    total_hrs: (logsByWellDateMap[key] && logsByWellDateMap[key].total_hrs) || 0,
                });
                updateFileAttachmentUI(logsByWellDateMap[key]);
                showQuickWellToast('Laporan Terupload', `Tanggal ${formatShortIndoDate(tanggal)} — ${data.file_report_name}`);
            } else {
                if (errBanner) errBanner.classList.remove('hidden');
                if (errMsg) errMsg.textContent = (data && data.message) || 'Upload gagal. Periksa koneksi lalu pilih berkas kembali.';
                if (sizeEl) sizeEl.textContent = 'Gagal diunggah';
            }
        };

        xhr.onerror = () => {
            if (errBanner) errBanner.classList.remove('hidden');
            if (errMsg) errMsg.textContent = 'Koneksi terputus saat upload. Data log tetap aman — silakan pilih berkas kembali.';
            if (sizeEl) sizeEl.textContent = 'Gagal diunggah';
        };

        xhr.send(formData);
    }

    function cancelSelectedFile() {
        const input = document.getElementById('inputFileReport');
        if (input) input.value = '';
        const preview = document.getElementById('selectedFilePreview');
        if (preview) preview.classList.add('hidden');

        const sel = document.getElementById('selectWell');
        const tgl = document.getElementById('inputTanggal');
        const wellKey = (sel && tgl) ? `${sel.value}_${tgl.value}` : '';
        updateFileAttachmentUI(logsByWellDateMap[wellKey] || null);
    }

    function validateDailyLogForm() {
        const grandTotal = parseFloat(document.getElementById('grandTotalDaily')?.value || '0');
        const curDate = document.getElementById('inputTanggal')?.value || '';

        if (grandTotal > 24.001) {
            const excess = (grandTotal - 24.0).toFixed(2);
            const msg = `Total akumulasi jam harian pada tanggal ini (${grandTotal.toFixed(2)} Jam) MELEBIHI batas 24.00 jam per hari kalender (kelebihan ${excess} jam).

Sistem membatalkan pengiriman formulir.`;
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Melebihi Batas 24 Jam',
                    text: msg,
                    confirmButtonColor: '#ef4444'
                });
            } else {
                simorAlert(`⚠️ PERINGATAN:
${msg}`);
            }
            return false;
        }

        return true;
    }

    function getOtherWellsInfoOnDate(currentWellId, dateStr) {
        let otherHours = 0;
        const labels = [];
        existingLogsData.forEach(lg => {
            if (lg.tanggal === dateStr && String(lg.daily_report_id) !== String(currentWellId)) {
                const h = parseFloat(lg.total_hrs) || 0;
                otherHours += h;
                labels.push(`Well #${lg.no_well} (${lg.nama_lokasi || ''}: ${h.toFixed(2)}j)`);
            }
        });
        return {
            hours: otherHours,
            label: labels.join(', ')
        };
    }

    function getRemainingDayHoursExcluding(targetFieldId) {
        const curWellId = document.getElementById('selectWell')?.value || '';
        const curDateStr = document.getElementById('inputTanggal')?.value || '';
        const otherInfo = (curWellId && curDateStr) ? getOtherWellsInfoOnDate(curWellId, curDateStr) : { hours: 0 };
        const maxForThisWell = Math.max(0, 24.0 - otherInfo.hours);

        let usedOtherFields = 0;
        const allIds = [
            'inputMiru', 'inputOps',
            'dt_rain', 'dt_dry_road', 'dt_dry_pad', 'dt_phr_op', 'dt_trans',
            'dt_ce_pe', 'dt_3rd_party', 'dt_daylight', 'dt_phr_well', 'dt_foam',
            'dt_shutdown', 'dt_rig', 'dt_tool', 'yearly_jam'
        ];
        allIds.forEach(id => {
            if (id !== targetFieldId) {
                const el = document.getElementById(id);
                if (el) usedOtherFields += parseFloat(el.value) || 0;
            }
        });
        return Math.max(0, +(maxForThisWell - usedOtherFields).toFixed(2));
    }

    function fillRemainingToField(fieldId) {
        const el = document.getElementById(fieldId);
        if (!el) return;
        const sisa = getRemainingDayHoursExcluding(fieldId);
        el.value = sisa;
        calcDailyTotal();
    }

    function setFullOpsDay() {
        document.getElementById('inputMiru').value = '0';
        document.querySelectorAll('.dt-input').forEach(inp => inp.value = '0');
        const tpList = document.getElementById('tpRowsList');
        if (tpList) {
            tpList.innerHTML = '';
            addTpRow(0, 0);
        }
        const sisa = getRemainingDayHoursExcluding('inputOps');
        document.getElementById('inputOps').value = sisa;
        calcDailyTotal();
    }

    let isRemarkNptAuto = true;
    let isRemarkUnpaidAuto = true;
    let lastAutoRemarkNpt = '';
    let lastAutoRemarkUnpaid = '';

    function formatHrIndo(val) {
        const num = Math.round((parseFloat(val) || 0) * 100) / 100;
        return String(num).replace('.', ',');
    }

    function onManualRemarkInput(type) {
        const nptEl = document.getElementById('remarkNpt');
        const unpEl = document.getElementById('remarkUnpaid');
        if (type === 'npt') {
            const val = (nptEl?.value || '').trim();
            isRemarkNptAuto = (val === '' || val === lastAutoRemarkNpt);
            // Jika user mengetik remark custom di kolom utama sedangkan kolom Unpaid masih berisi template otomatis, sinkronkan
            if (!isRemarkNptAuto && isRemarkUnpaidAuto && unpEl) {
                const rigDt  = parseFloat(document.getElementById('dt_rig')?.value) || 0;
                const toolDt = parseFloat(document.getElementById('dt_tool')?.value) || 0;
                unpEl.value = (rigDt > 0 || toolDt > 0) ? val : '';
            }
        } else if (type === 'unpaid') {
            const val = (unpEl?.value || '').trim();
            isRemarkUnpaidAuto = (val === '' || val === lastAutoRemarkUnpaid);
            // Jika user mengetik remark custom di kolom Unpaid sedangkan kolom NPT utama masih template otomatis, sinkronkan
            if (!isRemarkUnpaidAuto && isRemarkNptAuto && nptEl) {
                const { nptText, unpaidText } = buildBesmindoAutoRemark();
                if (unpaidText && nptText.includes(unpaidText)) {
                    nptEl.value = nptText.replace(unpaidText, val);
                } else {
                    nptEl.value = val;
                }
            }
        }
    }

    function buildBesmindoAutoRemark() {
        const nptParts = [];
        const unpaidParts = [];

        const sbwcMap = [
            { id: 'dt_rain',     phrase: 'SWA Heavy Rain + Thunder' },
            { id: 'dt_dry_road', phrase: 'WO Dry Road' },
            { id: 'dt_dry_pad',  phrase: 'WO Dry Well Pad' },
            { id: 'dt_phr_op',   phrase: 'WO PHR Operator' },
            { id: 'dt_trans',    phrase: 'WO Trans Sharing' },
            { id: 'dt_ce_pe',    phrase: 'WO CE/PE' }
        ];

        sbwcMap.forEach(item => {
            const val = parseFloat(document.getElementById(item.id)?.value) || 0;
            if (val > 0) {
                nptParts.push(`${formatHrIndo(val)} HR ${item.phrase}.`);
            }
        });

        // Pos 07: 3rd Party (bisa rincian per perusahaan atau umum)
        let tpHandled = false;
        const tpRows = document.querySelectorAll('#tpRowsList .tp-entry-row');
        if (tpRows.length > 0) {
            tpRows.forEach(row => {
                const hrs = parseFloat(row.querySelector('.dt-tp-input')?.value) || 0;
                if (hrs > 0) {
                    tpHandled = true;
                    const sel = row.querySelector('.tp-company-select');
                    const compId = parseInt(sel?.value || '0', 10);
                    let compName = '';
                    if (compId > 0) {
                        compName = sel?.getAttribute('data-company-name') || (typeof getTpNameById === 'function' ? getTpNameById(compId) : '');
                        if (!compName && sel?.options && sel.selectedIndex >= 0) {
                            compName = (sel.options[sel.selectedIndex].text || '').replace(/^Perusahaan:\s*/i, '').trim();
                        }
                    }
                    if (compName) {
                        nptParts.push(`${formatHrIndo(hrs)} HR WO 3rd Party (${compName}).`);
                    } else {
                        nptParts.push(`${formatHrIndo(hrs)} HR WO 3rd Party.`);
                    }
                }
            });
        }
        if (!tpHandled) {
            const tpVal = parseFloat(document.getElementById('dt_3rd_party')?.value) || 0;
            if (tpVal > 0) {
                nptParts.push(`${formatHrIndo(tpVal)} HR WO 3rd Party.`);
            }
        }

        const sbwcMapTail = [
            { id: 'dt_daylight', phrase: 'WO Daylight' },
            { id: 'dt_phr_well', phrase: 'WO PHR Well & Accessories' },
            { id: 'dt_foam',     phrase: 'WO Foam Unit' },
            { id: 'dt_shutdown', phrase: 'SWA Shut Down' }
        ];

        sbwcMapTail.forEach(item => {
            const val = parseFloat(document.getElementById(item.id)?.value) || 0;
            if (val > 0) {
                nptParts.push(`${formatHrIndo(val)} HR ${item.phrase}.`);
            }
        });

        // Pos Unpaid (12 & 13)
        const rigDt  = parseFloat(document.getElementById('dt_rig')?.value) || 0;
        const toolDt = parseFloat(document.getElementById('dt_tool')?.value) || 0;
        if (rigDt > 0) {
            const p = `${formatHrIndo(rigDt)} HR Repair Rig.`;
            nptParts.push(p);
            unpaidParts.push(p);
        }
        if (toolDt > 0) {
            const p = `${formatHrIndo(toolDt)} HR WO BMS Tool.`;
            nptParts.push(p);
            unpaidParts.push(p);
        }

        // Pos Yearly MTC (non-billable, tidak pernah masuk Unpaid)
        const yearlyDt = parseFloat(document.getElementById('yearly_jam')?.value) || 0;
        if (yearlyDt > 0) {
            nptParts.push(`${formatHrIndo(yearlyDt)} HR Yearly Maintenance (MTC).`);
        }

        return {
            nptText: nptParts.join(' '),
            unpaidText: unpaidParts.join(' ')
        };
    }

    function generateSmartRemark(forceOverwrite = false) {
        const { nptText, unpaidText } = buildBesmindoAutoRemark();
        const remarkNptEl = document.getElementById('remarkNpt');
        const remarkUnpaidEl = document.getElementById('remarkUnpaid');

        if (forceOverwrite) {
            isRemarkNptAuto = true;
            isRemarkUnpaidAuto = true;
        }

        if (remarkNptEl && (forceOverwrite || isRemarkNptAuto)) {
            remarkNptEl.value = nptText;
            lastAutoRemarkNpt = nptText;
            isRemarkNptAuto = true;
        }

        if (remarkUnpaidEl && (forceOverwrite || isRemarkUnpaidAuto)) {
            remarkUnpaidEl.value = unpaidText;
            lastAutoRemarkUnpaid = unpaidText;
            isRemarkUnpaidAuto = true;
        }
    }

    function navigateLog() {
        const rigId = document.getElementById('selectRig').value;
        const bulan = document.getElementById('selectBulan').value;
        const tahun = document.getElementById('selectTahun').value;
        window.location.href = `<?= base_url('daily-report/log-harian') ?>/${rigId}/${bulan}/${tahun}`;
    }

    const masterThirdParties = [
        <?php foreach ($thirdParties ?? [] as $tp): ?>
        { id: <?= (int)$tp['id'] ?>, nama: <?= json_encode((string)$tp['nama']) ?> },
        <?php endforeach; ?>
    ];

    function getTpNameById(id) {
        id = parseInt(id, 10);
        if (id <= 0) return '';
        const found = masterThirdParties.find(tp => tp.id === id);
        return found ? found.nama : '';
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderTpOptionsHtml(selectedId = 0) {
        selectedId = parseInt(selectedId, 10) || 0;
        let html = `
            <div role="button" tabindex="0"
                onclick="selectTpOption(this, 0, '— Tanpa Perusahaan (3rd Party Umum) —')"
                data-id="0"
                data-name="tanpa perusahaan umum 3rd party"
                class="tp-opt-item w-full text-left px-3 py-2.5 rounded-lg text-xs font-semibold flex items-center justify-between hover:bg-sky-500/15 transition cursor-pointer ${selectedId === 0 ? 'is-selected bg-sky-500/10 text-sky-400' : 'lh-text-title'}">
                <span class="flex items-center gap-2 truncate">
                    <i class="fa-solid fa-circle-notch text-[10px] text-amber-500/80"></i>
                    <span class="truncate font-bold">— Tanpa Perusahaan (3rd Party Umum) —</span>
                </span>
                <i class="fa-solid fa-check text-sky-500 text-xs tp-opt-check ${selectedId === 0 ? '' : 'hidden'}"></i>
            </div>
        `;

        masterThirdParties.forEach(tp => {
            const isSel = (selectedId === tp.id);
            const escapedName = escapeHtml(tp.nama);
            html += `
                <div role="button" tabindex="0"
                    onclick="selectTpOption(this, ${tp.id}, '${escapedName.replace(/'/g, "\\'")}')"
                    data-id="${tp.id}"
                    data-name="${escapedName.toLowerCase()}"
                    class="tp-opt-item w-full text-left px-3 py-2.5 rounded-lg text-xs font-semibold flex items-center justify-between hover:bg-sky-500/15 transition cursor-pointer ${isSel ? 'is-selected bg-sky-500/10 text-sky-400' : 'lh-text-title'}">
                    <span class="flex items-center gap-2 truncate">
                        <i class="fa-solid fa-building text-[10px] text-sky-500/80"></i>
                        <span class="truncate font-bold">${escapedName}</span>
                    </span>
                    <i class="fa-solid fa-check text-sky-500 text-xs tp-opt-check ${isSel ? '' : 'hidden'}"></i>
                </div>
            `;
        });

        return html;
    }

    let tpRowSeq = 0;

    function addTpRow(companyId = 0, hours = 0) {
        companyId = parseInt(companyId, 10) || 0;
        tpRowSeq++;
        const rowId = `tp_row_${Date.now()}_${tpRowSeq}`;
        const compName = getTpNameById(companyId);
        const labelText = companyId > 0 ? compName : '— Tanpa Perusahaan (3rd Party Umum) —';

        const list = document.getElementById('tpRowsList');
        if (!list) return;

        const row = document.createElement('div');
        row.className = 'tp-entry-row grid grid-cols-12 gap-2 items-center';
        row.id = rowId;

        row.innerHTML = `
            <div class="col-span-7 sm:col-span-8">
                <div class="relative tp-combobox-wrapper">
                    <input type="hidden" name="tp_company[]" class="tp-company-select" value="${companyId}" data-company-name="${escapeHtml(compName)}">
                    
                    <button type="button"
                        onclick="toggleTpDropdown(this)"
                        class="tp-combobox-trigger lh-control-box w-full px-3 py-2 text-xs font-semibold flex items-center justify-between text-left transition hover:border-sky-500 min-h-[38px] cursor-pointer">
                        <span class="flex items-center gap-2 min-w-0 mr-1.5">
                            <i class="fa-solid fa-handshake text-amber-500 text-xs shrink-0"></i>
                            <span class="tp-selected-label truncate font-bold text-xs lh-text-title">${escapeHtml(labelText)}</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[11px] lh-text-muted shrink-0 transition-transform duration-200 tp-chevron"></i>
                    </button>

                    <div class="tp-dropdown-menu hidden absolute left-0 right-0 top-full mt-1.5 z-[60] rounded-xl shadow-2xl border border-slate-700/60 overflow-hidden"
                         style="background: var(--lh-card-bg); box-shadow: 0 12px 28px -4px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.4);">
                        
                        <div class="p-2 border-b border-slate-700/50" style="background: var(--lh-input-bg);">
                            <div class="relative flex items-center">
                                <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-2.5 pointer-events-none"></i>
                                <input type="text"
                                    placeholder="Ketik cari nama vendor..."
                                    autocomplete="off"
                                    oninput="filterTpOptions(this)"
                                    class="tp-search-input w-full pl-8 pr-7 py-1.5 text-xs rounded-lg font-medium outline-none border focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition"
                                    style="background: var(--lh-card-bg); border-color: var(--lh-input-border); color: var(--lh-input-text);">
                                <button type="button"
                                    onclick="clearTpSearch(this)"
                                    class="tp-clear-search hidden absolute right-2 text-slate-400 hover:text-rose-500 text-xs p-1"
                                    title="Hapus pencarian">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>

                        <div class="tp-options-list max-h-52 overflow-y-auto p-1 divide-y divide-slate-800/40">
                            ${renderTpOptionsHtml(companyId)}
                        </div>

                        <div class="tp-empty-state hidden px-4 py-3 text-center text-xs lh-text-muted">
                            <i class="fa-solid fa-circle-exclamation text-amber-500 mr-1"></i>
                            <span>Vendor tidak ditemukan di Master.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-4 sm:col-span-3">
                <input type="number" step="0.25" min="0" max="24" name="tp_hours[]" value="${hours}" oninput="calc3rdPartyTotal()"
                    placeholder="0.00 Jam"
                    class="dt-tp-input lh-control-box w-full px-2.5 py-1.5 text-right font-mono text-xs font-bold min-h-[38px]">
            </div>

            <div class="col-span-1 flex justify-end">
                <button type="button" onclick="removeTpRow(this)" title="Hapus / Reset Baris"
                    class="lh-sisa-mini-btn w-8 h-8 flex items-center justify-center rounded-lg hover:border-rose-500 hover:text-rose-500">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                </button>
            </div>
        `;

        list.appendChild(row);
        calc3rdPartyTotal();
    }

    function toggleTpDropdown(triggerBtn) {
        const wrapper = triggerBtn.closest('.tp-combobox-wrapper');
        if (!wrapper) return;
        const menu = wrapper.querySelector('.tp-dropdown-menu');
        const chevron = wrapper.querySelector('.tp-chevron');
        const searchInput = wrapper.querySelector('.tp-search-input');
        const isHidden = menu.classList.contains('hidden');

        closeAllTpDropdowns();

        if (isHidden) {
            wrapper.classList.add('is-open', 'z-50');
            menu.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
            if (searchInput) {
                searchInput.value = '';
                filterTpOptions(searchInput);
                setTimeout(() => searchInput.focus(), 40);
            }
        }
    }

    function closeAllTpDropdowns() {
        document.querySelectorAll('.tp-dropdown-menu').forEach(menu => {
            menu.classList.add('hidden');
        });
        document.querySelectorAll('.tp-chevron').forEach(chev => {
            chev.classList.remove('rotate-180');
        });
        document.querySelectorAll('.tp-combobox-wrapper').forEach(w => {
            w.classList.remove('is-open', 'z-50');
        });
    }

    function filterTpOptions(searchInput) {
        const wrapper = searchInput.closest('.tp-combobox-wrapper');
        if (!wrapper) return;
        const query = (searchInput.value || '').toLowerCase().trim();
        const clearBtn = wrapper.querySelector('.tp-clear-search');
        if (clearBtn) {
            clearBtn.classList.toggle('hidden', query === '');
        }

        const items = wrapper.querySelectorAll('.tp-opt-item');
        const emptyState = wrapper.querySelector('.tp-empty-state');
        let visibleCount = 0;

        items.forEach(item => {
            const name = (item.getAttribute('data-name') || '').toLowerCase();
            if (query === '' || name.includes(query)) {
                item.classList.remove('hidden');
                visibleCount++;
            } else {
                item.classList.add('hidden');
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function clearTpSearch(clearBtn) {
        const wrapper = clearBtn.closest('.tp-combobox-wrapper');
        if (!wrapper) return;
        const searchInput = wrapper.querySelector('.tp-search-input');
        if (searchInput) {
            searchInput.value = '';
            filterTpOptions(searchInput);
            searchInput.focus();
        }
    }

    function selectTpOption(optElement, id, name) {
        const wrapper = optElement.closest('.tp-combobox-wrapper');
        if (!wrapper) return;
        id = parseInt(id, 10) || 0;

        const hidden = wrapper.querySelector('.tp-company-select');
        const label  = wrapper.querySelector('.tp-selected-label');
        const menu   = wrapper.querySelector('.tp-dropdown-menu');
        const chevron = wrapper.querySelector('.tp-chevron');

        if (hidden) {
            hidden.value = String(id);
            hidden.setAttribute('data-company-name', id > 0 ? name : '');
        }
        if (label) {
            label.textContent = (id > 0) ? name : '— Tanpa Perusahaan (3rd Party Umum) —';
        }

        // Update active checkmarks
        wrapper.querySelectorAll('.tp-opt-item').forEach(item => {
            const isMatch = (parseInt(item.getAttribute('data-id'), 10) === id);
            item.classList.toggle('is-selected', isMatch);
            item.classList.toggle('bg-sky-500/10', isMatch);
            item.classList.toggle('text-sky-400', isMatch);
            item.classList.toggle('lh-text-title', !isMatch);
            const check = item.querySelector('.tp-opt-check');
            if (check) check.classList.toggle('hidden', !isMatch);
        });

        // Close dropdown
        if (menu) menu.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
        wrapper.classList.remove('is-open', 'z-50');

        calc3rdPartyTotal();
    }

    function removeTpRow(btn) {
        const list = document.getElementById('tpRowsList');
        const rows = list.querySelectorAll('.tp-entry-row');
        const currentRow = btn.closest('.tp-entry-row');
        if (rows.length > 1) {
            currentRow.remove();
        } else {
            // Reset single row back to 0 (Tanpa Perusahaan)
            const wrapper = currentRow.querySelector('.tp-combobox-wrapper');
            if (wrapper) {
                const hidden = wrapper.querySelector('.tp-company-select');
                const label  = wrapper.querySelector('.tp-selected-label');
                if (hidden) {
                    hidden.value = '0';
                    hidden.setAttribute('data-company-name', '');
                }
                if (label) {
                    label.textContent = '— Tanpa Perusahaan (3rd Party Umum) —';
                }
                wrapper.querySelectorAll('.tp-opt-item').forEach(opt => {
                    const isZero = (opt.getAttribute('data-id') === '0');
                    opt.classList.toggle('is-selected', isZero);
                    opt.classList.toggle('bg-sky-500/10', isZero);
                    opt.classList.toggle('text-sky-400', isZero);
                    opt.classList.toggle('lh-text-title', !isZero);
                    const check = opt.querySelector('.tp-opt-check');
                    if (check) check.classList.toggle('hidden', !isZero);
                });
            }
            const hourInput = currentRow.querySelector('.dt-tp-input');
            if (hourInput) hourInput.value = '0';
        }
        calc3rdPartyTotal();
    }

    function calc3rdPartyTotal() {
        let tpSum = 0;
        document.querySelectorAll('.dt-tp-input').forEach(inp => {
            tpSum += parseFloat(inp.value) || 0;
        });
        document.getElementById('label3rdTotal').textContent = tpSum.toFixed(2);
        document.getElementById('dt_3rd_party').value = tpSum;
        calcDailyTotal();
    }

    function calcDailyTotal() {
        const miru = parseFloat(document.getElementById('inputMiru')?.value) || 0;
        const ops  = parseFloat(document.getElementById('inputOps')?.value) || 0;

        let sbwcSum = 0;
        document.querySelectorAll('.dt-sbwc').forEach(inp => {
            const v = parseFloat(inp.value) || 0;
            sbwcSum += v;
            const card = document.getElementById('card_' + inp.id);
            if (card) {
                card.classList.toggle('has-value', v > 0);
            }
        });

        let unpaidSum = 0;
        document.querySelectorAll('.dt-unpaid').forEach(inp => {
            const v = parseFloat(inp.value) || 0;
            unpaidSum += v;
            const card = document.getElementById('card_' + inp.id);
            if (card) {
                card.classList.toggle('has-value-unpaid', v > 0);
            }
        });

        const totalDt = sbwcSum + unpaidSum;
        const yearlySum = parseFloat(document.getElementById('yearly_jam')?.value) || 0;
        const grandTotal = miru + ops + totalDt + yearlySum;

        document.getElementById('labelSbwcTotal').textContent = sbwcSum.toFixed(2);
        document.getElementById('labelUnpaidTotal').textContent = unpaidSum.toFixed(2);
        const yearlyCard = document.getElementById('card_yearly_jam');
        if (yearlyCard) yearlyCard.classList.toggle('has-value-yearly', yearlySum > 0);
        const recapYearlyEl = document.getElementById('recapYearly');
        if (recapYearlyEl) recapYearlyEl.textContent = yearlySum.toFixed(2);

        document.getElementById('recapMiru').textContent = miru.toFixed(2);
        document.getElementById('recapOps').textContent = ops.toFixed(2);
        document.getElementById('recapDt').textContent = totalDt.toFixed(2);
        const sbwcEl = document.getElementById('recapSbwc');
        if (sbwcEl) sbwcEl.textContent = sbwcSum.toFixed(2);

        const grandEl = document.getElementById('labelGrandTotal');
        const badgeEl = document.getElementById('badgeValidation');
        const remHint = document.getElementById('remainingHoursHint');
        const btnSubmit = document.getElementById('btnSubmitDaily');

        const curWellId = document.getElementById('selectWell')?.value || '';
        const curDateStr = document.getElementById('inputTanggal')?.value || '';
        const otherInfo = (curWellId && curDateStr) ? getOtherWellsInfoOnDate(curWellId, curDateStr) : { hours: 0, label: '' };
        const otherHrs = otherInfo.hours;
        const maxAllowedForThisWell = Math.max(0, 24.0 - otherHrs);
        const combinedDayTotal = grandTotal + otherHrs;
        const sisaJam = Math.max(0, 24.0 - combinedDayTotal);

        const pct = (val) => Math.min(100, Math.max(0, (val / 24.0) * 100)).toFixed(2) + '%';
        document.getElementById('barOtherWell').style.width = pct(otherHrs);
        document.getElementById('barMiru').style.width = pct(miru);
        document.getElementById('barOps').style.width = pct(ops);
        document.getElementById('barSbwc').style.width = pct(sbwcSum);
        const barYearly = document.getElementById('barYearly');
        if (barYearly) barYearly.style.width = pct(yearlySum);
        document.getElementById('barUnpaid').style.width = pct(unpaidSum);

        grandEl.textContent = `${grandTotal.toFixed(2)} / ${maxAllowedForThisWell.toFixed(2)} Jam`;
        if (remHint) {
            remHint.textContent = otherHrs > 0
                ? `Sumur Lain: ${otherHrs.toFixed(2)}j · Sisa: ${sisaJam.toFixed(2)}j`
                : `Sisa Hari Ini: ${sisaJam.toFixed(2)} Jam`;
        }

        if (combinedDayTotal > 24.001) {
            const lebih = (combinedDayTotal - 24.0).toFixed(2);
            grandEl.className = 'font-mono font-black text-2xl tracking-tight text-rose-500 animate-pulse';
            badgeEl.className = 'text-[11px] font-mono font-bold text-rose-500 mt-2.5';
            badgeEl.textContent = otherHrs > 0
                ? `⚠️ Lewat 24j Gabungan! (${otherInfo.label} + Sumur Ini ${grandTotal.toFixed(2)}j)`
                : `⚠️ Melebihi batas 24 Jam (+${lebih} Jam)`;

            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('is-error');
                btnSubmit.innerHTML = `<i class="fa-solid fa-lock text-xs"></i> <span>MELEBIHI BATAS (${maxAllowedForThisWell.toFixed(2)}j)</span>`;
            }
        } else if (Math.abs(combinedDayTotal - 24.0) <= 0.001) {
            grandEl.className = 'font-mono font-black text-2xl tracking-tight text-emerald-500';
            badgeEl.className = 'text-[11px] font-mono font-bold text-emerald-500 mt-2.5';
            badgeEl.textContent = otherHrs > 0
                ? `✓ Pas 24.00 Jam Gabungan (${otherInfo.label})`
                : '✓ Pas 24.00 Jam (Full Day Complete)';

            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('is-error');
                btnSubmit.innerHTML = `<i class="fa-solid fa-floppy-disk text-xs"></i> <span>SIMPAN DAILY REPORT (${grandTotal.toFixed(2)}j)</span>`;
            }
        } else {
            grandEl.className = 'font-mono font-black text-2xl tracking-tight text-sky-500';
            badgeEl.className = 'text-[11px] font-mono font-bold text-sky-500 mt-2.5';
            badgeEl.textContent = otherHrs > 0
                ? `✓ Transisi Multi-Sumur (${otherInfo.label})`
                : `✓ Terisi ${grandTotal.toFixed(2)} Jam (Sisa ${sisaJam.toFixed(2)} Jam)`;

            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('is-error');
                btnSubmit.innerHTML = `<i class="fa-solid fa-floppy-disk text-xs"></i> <span>SIMPAN DAILY REPORT (${grandTotal.toFixed(2)}j)</span>`;
            }
        }

        generateSmartRemark(false);
    }

    function resetFormToDefault() {
        document.getElementById('formDailyLog').reset();
        document.getElementById('inputMiru').value = '0';
        document.getElementById('inputOps').value = '0';
        document.getElementById('inputJarak').value = '0';
        document.querySelectorAll('.dt-input').forEach(inp => inp.value = '0');

        const tpList = document.getElementById('tpRowsList');
        tpList.innerHTML = '';
        addTpRow(0, 0);

        isRemarkNptAuto = true;
        isRemarkUnpaidAuto = true;

        onWellSelectChange(true);
        calcDailyTotal();
    }

    function clearOnlyHourFields() {
        document.getElementById('inputMiru').value = '0';
        document.getElementById('inputOps').value = '0';
        document.querySelectorAll('.dt-input').forEach(inp => inp.value = '0');
        const tpList = document.getElementById('tpRowsList');
        tpList.innerHTML = '';
        addTpRow(0, 0);
        document.getElementById('remarkNpt').value = '';
        document.getElementById('remarkUnpaid').value = '';
        isRemarkNptAuto = true;
        isRemarkUnpaidAuto = true;
        lastAutoRemarkNpt = '';
        lastAutoRemarkUnpaid = '';

        const badge = document.getElementById('formModeBadge');
        badge.className = 'px-2.5 py-1 rounded-md lh-badge-emerald text-[10px] font-extrabold uppercase tracking-wider';
        badge.textContent = `Input Baru (${document.getElementById('inputTanggal').value})`;

        updateFileAttachmentUI(null);
        calcDailyTotal();
    }

    function getDatesBetween(startDateStr, endDateStr) {
        const dates = [];
        if (!startDateStr) return dates;
        const start = new Date(startDateStr + 'T00:00:00');
        const end = new Date((endDateStr || startDateStr) + 'T00:00:00');
        let curr = new Date(start);
        let guard = 0;
        while (curr <= end && guard < 65) {
            const yyyy = curr.getFullYear();
            const mm = String(curr.getMonth() + 1).padStart(2, '0');
            const dd = String(curr.getDate()).padStart(2, '0');
            dates.push(`${yyyy}-${mm}-${dd}`);
            curr.setDate(curr.getDate() + 1);
            guard++;
        }
        return dates;
    }

    function formatShortIndoDate(dateStr) {
        if (!dateStr) return '-';
        const d = new Date(dateStr + 'T00:00:00');
        return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
    }

    function selectWellFromCard(wellId) {
        const sel = document.getElementById('selectWell');
        if (!sel) return;
        sel.value = String(wellId);
        onWellSelectChange(true);
    }

    function jumpToNextUnfilledDate() {
        const sel = document.getElementById('selectWell');
        if (!sel || !sel.value) return;
        const opt = sel.options[sel.selectedIndex];
        const wStart = opt.getAttribute('data-start') || periodMinDate;
        const wEnd   = opt.getAttribute('data-end') || wStart || periodMaxDate;
        const scheduleDates = getDatesBetween(wStart, wEnd);

        for (const dStr of scheduleDates) {
            if (!logsByWellDateMap[`${sel.value}_${dStr}`]) {
                selectWellDatePill(dStr);
                return;
            }
        }
        simorAlert('Semua tanggal pada jadwal sumur ini sudah terisi log harian!');
    }

    function onWellSelectChange(autoPickUnfilledDate = true) {
        const sel = document.getElementById('selectWell');
        const tglInput = document.getElementById('inputTanggal');
        const jarakInput = document.getElementById('inputJarak');
        const noticeEl = document.getElementById('wellScheduleNotice');
        const lockLabel = document.getElementById('dateRangeLockLabel');
        const pillsWrapper = document.getElementById('wellDatePillsWrapper');

        document.querySelectorAll('.well-summary-card').forEach(c => {
            c.classList.remove('ring-2', 'ring-sky-500');
        });
        if (sel && sel.value) {
            const activeCard = document.getElementById('wellCard_' + sel.value);
            if (activeCard) activeCard.classList.add('ring-2', 'ring-sky-500');
        }

        if (!sel || !sel.value) {
            tglInput.min = periodMinDate;
            tglInput.max = periodMaxDate;
            if (noticeEl) noticeEl.textContent = 'Pilih sumur untuk mengunci rentang tanggal';
            if (lockLabel) lockLabel.textContent = '';
            if (pillsWrapper) pillsWrapper.classList.add('hidden');
            return;
        }

        const opt = sel.options[sel.selectedIndex];
        const wStart = opt.getAttribute('data-start') || periodMinDate;
        const wEnd   = opt.getAttribute('data-end') || wStart || periodMaxDate;
        const wJarak = parseFloat(opt.getAttribute('data-jarak')) || 0;
        const wNo    = opt.getAttribute('data-nowell') || '';
        const wLok   = opt.getAttribute('data-lokasi') || '';

        const wStatus = (opt.getAttribute('data-status') || 'JOB PROGRESS').toUpperCase();
        const completeBtn = document.querySelector('[onclick="openModalCompleteJob()"]');
        if (completeBtn) {
            completeBtn.classList.toggle('hidden', wStatus === 'JOB COMPLETED');
            completeBtn.disabled = wStatus === 'JOB COMPLETED';
        }
        tglInput.min = wStart;
        // Jika sumur masih dalam proses (JOB PROGRESS), tanggal bebas berlanjut sampai akhir periode bulan
        tglInput.max = (wStatus === 'JOB COMPLETED') ? wEnd : periodMaxDate;

        if (noticeEl) {
            if (wStatus === 'JOB COMPLETED') {
                noticeEl.innerHTML = `<i class="fa-solid fa-circle-check text-[10px] mr-1 text-emerald-500"></i> Jadwal Selesai Well #${wNo} (${wLok}): <strong class="lh-text-title">${formatShortIndoDate(wStart)} s/d ${formatShortIndoDate(wEnd)}</strong>`;
            } else {
                noticeEl.innerHTML = `<i class="fa-solid fa-clock-rotate-left text-[10px] mr-1 text-sky-400"></i> Jadwal Berlanjut Well #${wNo} (${wLok}): Mulai <strong class="lh-text-title">${formatShortIndoDate(wStart)}</strong> (Berlanjut terus)`;
            }
        }
        if (lockLabel) {
            lockLabel.textContent = `${wStart.slice(8,10)}/${wStart.slice(5,7)} - ${wEnd ? (wEnd.slice(8,10)+'/'+wEnd.slice(5,7)) : 'Berlanjut'}`;
        }

        const hasReportFile = opt.getAttribute('data-file') === '1';
        const reportFileName = opt.getAttribute('data-filename') || 'Dokumen Laporan';
        const btnDl = document.getElementById('btnDownloadReportWell');
        if (btnDl) {
            if (hasReportFile) {
                btnDl.classList.remove('hidden');
                btnDl.href = '<?= base_url('daily-report/download-lampiran') ?>/' + sel.value;
                btnDl.title = `Unduh Laporan Well: ${reportFileName}`;
            } else {
                btnDl.classList.add('hidden');
            }
        }

        const scheduleDates = getDatesBetween(wStart, wEnd);

        if (autoPickUnfilledDate && scheduleDates.length > 0) {
            let targetDate = null;
            for (const dStr of scheduleDates) {
                const wellKey = `${sel.value}_${dStr}`;
                if (!logsByWellDateMap[wellKey]) {
                    targetDate = dStr;
                    break;
                }
            }
            if (!targetDate) {
                targetDate = (tglInput.value < wStart) ? scheduleDates[0] : tglInput.value;
            }

            tglInput.value = targetDate;

            const wellKey = `${sel.value}_${targetDate}`;
            if (logsByWellDateMap[wellKey]) {
                loadLogToForm(logsByWellDateMap[wellKey], false);
            } else {
                clearOnlyHourFields();
                if (targetDate === wStart && wJarak > 0) {
                    jarakInput.value = wJarak;
                }
            }
        } else {
            if (tglInput.value < wStart) tglInput.value = wStart;
        }

        syncWellStatusSelect(wStatus, tglInput.value, wEnd);
        renderWellDatePills(sel.value, scheduleDates, tglInput.value);
        calcDailyTotal();
    }

    function syncWellStatusSelect(wStatus, chosenDate, wEnd) {
        const statusSel = document.getElementById('selectStatusJob');
        if (!statusSel) return;
        if (wStatus === 'JOB SUSPEND') {
            statusSel.value = 'JOB SUSPEND';
        } else if (wStatus === 'YEARLY MAINTENANCE') {
            statusSel.value = 'YEARLY MAINTENANCE';
        } else if (wStatus === 'JOB COMPLETED') {
            statusSel.value = 'JOB COMPLETED';
        } else {
            // Pekerjaan berlanjut terus (JOB PROGRESS) sampai pengguna sendiri yang memilih selesai
            statusSel.value = 'JOB PROGRESS';
        }
    }

    function onTanggalInputChange() {
        const sel = document.getElementById('selectWell');
        const tglInput = document.getElementById('inputTanggal');
        const noticeEl = document.getElementById('selectedWellDateNotice');
        if (!sel || !sel.value) return;

        const opt = sel.options[sel.selectedIndex];
        const wStart = opt.getAttribute('data-start') || periodMinDate;
        const wEnd   = opt.getAttribute('data-end') || wStart || periodMaxDate;
        const wNo    = opt.getAttribute('data-nowell') || '';
        const wLok   = opt.getAttribute('data-lokasi') || '';
        const wStatus = (opt.getAttribute('data-status') || 'JOB PROGRESS').toUpperCase();

        if (tglInput.value < wStart) {
            simorAlert(`Tanggal operasi tidak boleh mendahului tanggal mulai Sumur #${wNo} (${formatShortIndoDate(wStart)})!`);
            tglInput.value = wStart;
        }

        // Jika tanggal log lebih besar dari wEnd yang tercatat saat sumur masih berjalan,
        // perpanjang wEnd secara otomatis pada atribut option agar tanggal berlanjut mulus!
        if (tglInput.value > wEnd && wStatus !== 'JOB COMPLETED') {
            opt.setAttribute('data-end', tglInput.value);
            if (noticeEl) {
                noticeEl.innerHTML = `<i class="fa-solid fa-clock-rotate-left text-[10px] mr-1 text-sky-400"></i> Jadwal Berlanjut Well #${wNo} (${wLok}): Mulai <strong class="lh-text-title">${formatShortIndoDate(wStart)}</strong> (Berlanjut s/d <strong class="text-sky-400">${formatShortIndoDate(tglInput.value)}</strong>)`;
            }
        }

        const chosenDate = tglInput.value;
        const currentEnd = opt.getAttribute('data-end') || chosenDate;
        const scheduleDates = getDatesBetween(wStart, currentEnd);
        const wellKey = `${sel.value}_${chosenDate}`;

        if (logsByWellDateMap[wellKey]) {
            loadLogToForm(logsByWellDateMap[wellKey], false);
        } else {
            clearOnlyHourFields();
        }

        syncWellStatusSelect(wStatus, chosenDate, currentEnd);
        renderWellDatePills(sel.value, scheduleDates, chosenDate);
        calcDailyTotal();
    }

    function selectWellDatePill(dateStr) {
        const tglInput = document.getElementById('inputTanggal');
        tglInput.value = dateStr;
        onTanggalInputChange();
    }

    function renderWellDatePills(wellId, scheduleDates, activeDateStr) {
        const wrapper   = document.getElementById('wellDatePillsWrapper');
        const container = document.getElementById('wellDatePillsContainer');
        const summaryEl = document.getElementById('wellDateRangeSummary');
        if (!wrapper || !container) return;

        if (!scheduleDates || scheduleDates.length === 0) {
            wrapper.classList.add('hidden');
            return;
        }

        wrapper.classList.remove('hidden');
        container.innerHTML = '';

        let filledCount = 0;
        scheduleDates.forEach(dStr => {
            const wellKey = `${wellId}_${dStr}`;
            const existingLog = logsByWellDateMap[wellKey];
            const otherInfo = getOtherWellsInfoOnDate(wellId, dStr);
            const isFilled = Boolean(existingLog);
            if (isFilled) filledCount++;

            const isActive = (dStr === activeDateStr);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.onclick = () => selectWellDatePill(dStr);

            const dayLabel = formatShortIndoDate(dStr);
            if (isFilled) {
                const hrs = parseFloat(existingLog.total_hrs || 0).toFixed(2);
                const yrHrs = parseFloat(existingLog.yearly_jam || 0);
                const isYearlyLog = yrHrs > 0;
                btn.className = `px-2.5 py-1.5 rounded-lg text-[11px] font-mono tabular-nums font-bold min-h-[34px] transition flex items-center gap-1.5 cursor-pointer ${
                    isActive
                        ? (isYearlyLog ? 'bg-purple-600 text-white ring-2 ring-purple-400/50 shadow-sm' : 'bg-emerald-600 text-white ring-2 ring-emerald-400/50 shadow-sm')
                        : (isYearlyLog ? 'lh-badge-yearly' : 'lh-badge-emerald')
                }`;
                btn.innerHTML = isYearlyLog
                    ? `<i class="fa-solid fa-screwdriver-wrench text-[10px]"></i> <span>${dayLabel}</span> <span class="text-[10px] opacity-90">(${hrs}j · MTC ${yrHrs.toFixed(2)}j)</span>`
                    : `<i class="fa-solid fa-circle-check text-[10px]"></i> <span>${dayLabel}</span> <span class="text-[10px] opacity-90">(${hrs}j)</span>`;
                btn.title = isYearlyLog
                    ? `Yearly Maintenance (MTC) ${yrHrs.toFixed(2)} jam — non-billable, bukan UNPAID`
                    : `Log harian tersimpan (${hrs} jam)`;
            } else {
                const sisaJam = Math.max(0, 24.0 - otherInfo.hours).toFixed(0);
                const subText = otherInfo.hours > 0 ? `Sisa ${sisaJam}j` : 'Kosong';
                btn.className = `px-2.5 py-1.5 rounded-lg text-[11px] font-mono tabular-nums font-bold min-h-[34px] transition flex items-center gap-1.5 cursor-pointer ${
                    isActive
                        ? 'bg-sky-600 text-white ring-2 ring-sky-400/50 shadow-sm'
                        : 'lh-pill-empty'
                }`;
                btn.innerHTML = `<i class="fa-regular fa-calendar text-[10px] text-amber-500"></i> <span>${dayLabel}</span> <span class="text-[10px] text-amber-500">(${subText})</span>`;
            }
            container.appendChild(btn);
        });

        if (summaryEl) {
            if (filledCount >= scheduleDates.length && scheduleDates.length > 0) {
                summaryEl.innerHTML = `<span class="px-2 py-0.5 rounded bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 font-bold text-[10px]"><i class="fa-solid fa-check mr-1"></i>Selesai (${filledCount}/${scheduleDates.length}H)</span>`;
            } else {
                summaryEl.innerHTML = `Terisi: <strong class="text-emerald-500">${filledCount}/${scheduleDates.length}</strong> hari`;
            }
        }

        updateCompletionNextBanner(wellId, scheduleDates, filledCount, activeDateStr);
    }

    function addDaysToIsoDate(dateStr, daysToAdd) {
        if (!dateStr) return periodMinDate;
        const d = new Date(dateStr + 'T00:00:00');
        d.setDate(d.getDate() + daysToAdd);
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        const res = `${yyyy}-${mm}-${dd}`;
        if (res < periodMinDate) return periodMinDate;
        if (res > periodMaxDate) return periodMaxDate;
        return res;
    }

    function getTotalLoggedHoursOnDate(dateStr) {
        let total = 0;
        const details = [];
        existingLogsData.forEach(lg => {
            if (lg.tanggal === dateStr) {
                const h = parseFloat(lg.total_hrs) || 0;
                total += h;
                details.push(`Well #${lg.no_well} (${h.toFixed(2)}j)`);
            }
        });
        return { total, details: details.join(', ') };
    }

    function computeSmartNextWellParams() {
        const sel = document.getElementById('selectWell');
        let maxWellNo = 0;
        let latestEndDate = '';
        let latestWellLabel = '';

        if (sel && sel.options.length > 0) {
            Array.from(sel.options).forEach(opt => {
                const nw = parseInt(opt.getAttribute('data-nowell') || '0', 10);
                const wEnd = opt.getAttribute('data-end') || '';
                const wLok = opt.getAttribute('data-lokasi') || '';
                if (nw > maxWellNo) {
                    maxWellNo = nw;
                }
                if (!latestEndDate || wEnd >= latestEndDate) {
                    latestEndDate = wEnd;
                    latestWellLabel = `Well #${nw} (${wLok})`;
                }
            });
        }

        const nextNo = maxWellNo + 1;
        let suggestedStart = periodMinDate;
        let sameDayOption = null;
        let nextDayOption = null;
        let explanation = '';

        if (latestEndDate) {
            const onEndDay = getTotalLoggedHoursOnDate(latestEndDate);
            const nextDay = addDaysToIsoDate(latestEndDate, 1);
            nextDayOption = nextDay;

            if (onEndDay.total > 0 && onEndDay.total < 23.99) {
                // Ada sisa jam di tanggal selesai sumur sebelumnya (Transisi Pindah Sumur di Hari yang Sama)
                const sisaJam = Math.max(0, 24.0 - onEndDay.total);
                suggestedStart = latestEndDate;
                sameDayOption = {
                    date: latestEndDate,
                    sisaJam: sisaJam,
                    usedLabel: onEndDay.details
                };
                explanation = `Pada akhir jadwal <strong>${latestWellLabel}</strong> (${formatShortIndoDate(latestEndDate)}), baru terpakai <strong>${onEndDay.total.toFixed(2)} Jam</strong>. Tersedia <strong>Sisa ${sisaJam.toFixed(2)} Jam</strong> di tanggal ${formatShortIndoDate(latestEndDate)} untuk transisi pindah sumur (MIRU), atau mulai besoknya (${formatShortIndoDate(nextDay)}).`;
            } else {
                suggestedStart = nextDay;
                explanation = `Melanjutkan otomatis setelah <strong>${latestWellLabel}</strong> (selesai ${formatShortIndoDate(latestEndDate)}) → Tanggal mulai disetel ke <strong>${formatShortIndoDate(suggestedStart)}</strong>.`;
            }
        } else {
            explanation = `Ini adalah pekerjaan sumur pertama pada periode ini. Tanggal mulai disetel ke awal bulan (${formatShortIndoDate(suggestedStart)}).`;
        }

        const suggestedEnd = addDaysToIsoDate(suggestedStart, 3);
        return {
            nextNo,
            suggestedStart,
            suggestedEnd,
            sameDayOption,
            nextDayOption,
            latestWellLabel,
            explanation
        };
    }

    function updateNextWellNumberBadges(nextNo) {
        document.querySelectorAll('.js-next-well-num').forEach(el => {
            el.textContent = String(nextNo);
        });
        const badge = document.getElementById('modalQuickWellBadge');
        if (badge) badge.textContent = '#' + nextNo;
    }

    function updateCompletionNextBanner(wellId, scheduleDates, filledCount, activeDateStr) {
        const banner = document.getElementById('wellCompleteNextBanner');
        const titleEl = document.getElementById('nextWellBannerTitle');
        const descEl  = document.getElementById('nextWellBannerDesc');
        const sel     = document.getElementById('selectWell');
        const sidebarNotice = document.getElementById('sidebarWellCompleteNotice');
        const sidebarTitle  = document.getElementById('sidebarNoticeTitle');
        const sidebarDesc   = document.getElementById('sidebarNoticeDesc');

        if (!sel || !sel.value) return;

        const opt = sel.options[sel.selectedIndex];
        const wNo  = opt.getAttribute('data-nowell') || '';
        const wLok = opt.getAttribute('data-lokasi') || '';
        const wEnd = opt.getAttribute('data-end') || '';
        const params = computeSmartNextWellParams();
        updateNextWellNumberBadges(params.nextNo);

        const isAllDatesFilled = (scheduleDates.length > 0 && filledCount >= scheduleDates.length);
        const isOnFinalDate    = Boolean(wEnd && activeDateStr >= wEnd);
        const urlParams        = new URLSearchParams(window.location.search);
        const promptFlag       = urlParams.get('well_completed_prompt') === '1';

        const shouldShowTransition = Boolean(isAllDatesFilled || isOnFinalDate || promptFlag);

        if (shouldShowTransition) {
            if (banner) {
                banner.classList.remove('hidden');
                if (titleEl && descEl) {
                    if (isAllDatesFilled) {
                        titleEl.innerHTML = `Jadwal Well #${wNo} (${wLok}) Lengkap (${filledCount}/${scheduleDates.length} Hari) — Siap Di-Complete?`;
                        descEl.innerHTML  = `Seluruh log harian pada jadwal sumur ini telah tercatat. Simpan catatan hari ini, lalu klik <strong>Complete Job</strong> untuk mengisi tanggal &amp; jam selesai.`;
                    } else {
                        titleEl.innerHTML = `Hari Terakhir Jadwal Well #${wNo} (${wLok}: ${formatShortIndoDate(wEnd)})`;
                        descEl.innerHTML  = `Setelah menyimpan log hari ini, klik <strong>Complete Job</strong> untuk menetapkan waktu selesai aktual.`;
                    }
                }
            }

            if (sidebarNotice) {
                sidebarNotice.classList.remove('hidden');
                if (sidebarTitle) {
                    sidebarTitle.textContent = isAllDatesFilled ? `Jadwal Well #${wNo} Lengkap` : `Hari Terakhir Well #${wNo}`;
                }
                if (sidebarDesc) {
                    sidebarDesc.textContent = isAllDatesFilled
                        ? `Seluruh hari kerja tercatat. Simpan log hari ini, lalu klik Complete Job di bilah atas.`
                        : `Selesai input hari ini? Simpan log, lalu klik Complete Job untuk mengisi waktu selesai.`;
                }
            }
        } else {
            if (banner) {
                banner.classList.add('hidden');
            }
            if (sidebarNotice) {
                sidebarNotice.classList.add('hidden');
            }
        }
    }

    function openQuickWellModal() {
        const modal = document.getElementById('modalQuickNewWell');
        const errBox = document.getElementById('quickWellErrorBox');
        const noInput = document.getElementById('quickNoWell');
        const lokInput = document.getElementById('quickNamaLokasiInput');
        const jarakInput = document.getElementById('quickJarakInput');
        const startInput = document.getElementById('quickTglMulai');
        const endInput   = document.getElementById('quickTglSelesai');
        const contText   = document.getElementById('quickWellContinuityText');
        const switchRow  = document.getElementById('quickStartDateSwitchRow');

        if (errBox) {
            errBox.classList.add('hidden');
            errBox.textContent = '';
        }

        const params = computeSmartNextWellParams();
        updateNextWellNumberBadges(params.nextNo);

        if (noInput) noInput.value = params.nextNo;
        if (lokInput) lokInput.value = '';
        if (jarakInput) jarakInput.value = '0';
        if (startInput) startInput.value = params.suggestedStart;
        if (endInput) endInput.value = params.suggestedEnd;
        if (contText) contText.innerHTML = params.explanation;

        if (switchRow) {
            if (params.sameDayOption && params.nextDayOption) {
                switchRow.classList.remove('hidden');
                switchRow.classList.add('flex');
                switchRow.innerHTML = `
                    <span class="text-[10px] font-bold uppercase lh-text-muted mr-1">Opsi Mulai:</span>
                    <button type="button" onclick="setQuickStartDate('${params.sameDayOption.date}')"
                        class="lh-sisa-mini-btn !px-2.5 !py-1 !border-sky-500/50 !text-sky-400">
                        ⚡ Mulai ${formatShortIndoDate(params.sameDayOption.date)} (Sisa ${params.sameDayOption.sisaJam.toFixed(1)}j)
                    </button>
                    <button type="button" onclick="setQuickStartDate('${params.nextDayOption}')"
                        class="lh-sisa-mini-btn !px-2.5 !py-1">
                        📅 Mulai Besoknya (${formatShortIndoDate(params.nextDayOption)})
                    </button>
                `;
            } else {
                switchRow.classList.add('hidden');
                switchRow.classList.remove('flex');
                switchRow.innerHTML = '';
            }
        }

        if (modal) {
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                if (lokInput) lokInput.focus();
            }, 80);
        }
    }

    function closeQuickWellModal() {
        const modal = document.getElementById('modalQuickNewWell');
        if (modal) {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        }
    }

    async function openModalCompleteJob() {
        const sel = document.getElementById('selectWell');
        if (!sel || !sel.value) {
            if (window.Swal) {
                Swal.fire({ icon: 'warning', title: 'Pilih Sumur', text: 'Silakan pilih pekerjaan sumur terlebih dahulu.', confirmButtonColor: '#059669' });
            } else {
                simorAlert('Silakan pilih pekerjaan sumur terlebih dahulu.');
            }
            return;
        }
        const opt = sel.options[sel.selectedIndex];
        const wellId = sel.value;
        const wellNo = opt.getAttribute('data-nowell') || '';
        const wellLok = opt.getAttribute('data-lokasi') || '';
        const wStart = opt.getAttribute('data-start') || '';
        const wStartTime = opt.getAttribute('data-starttime') || '';
        const startRef = wStart ? `${formatShortIndoDate(wStart)}${wStartTime ? ' ' + wStartTime : ''}` : 'belum diisi';
        const today = new Date().toISOString().slice(0, 10);
        const now = new Date().toTimeString().slice(0, 5);

        let payload = { tanggal_selesai: today, jam_selesai: now };
        if (window.Swal) {
            const res = await Swal.fire({
                icon: 'question',
                title: `Complete Well #${wellNo}?`,
                html: `
                    <div style="text-align:left;font-size:13px;line-height:1.6;padding:4px 6px;">
                        <div style="display:grid;grid-template-columns:110px 1fr;gap:6px;padding:10px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:10px;margin-bottom:12px;font-size:12px;">
                            <span style="opacity:.7;">Lokasi:</span><span style="font-weight:700;">${wellLok || 'Tanpa Lokasi'}</span>
                            <span style="opacity:.7;">Waktu Mulai:</span><span style="font-weight:700;">${startRef}</span>
                        </div>
                        <label style="display:block;font-size:11px;font-weight:700;margin-bottom:4px;">Tanggal Selesai</label>
                        <input id="swalEndDate" type="date" value="${today}" style="width:100%;padding:8px;border-radius:8px;border:1px solid #475569;background:#0f172a;color:#e2e8f0;margin-bottom:10px;font-family:monospace;">
                        <label style="display:block;font-size:11px;font-weight:700;margin-bottom:4px;">Jam Selesai (24 Jam)</label>
                        <input id="swalEndTime" type="time" value="${now}" style="width:100%;padding:8px;border-radius:8px;border:1px solid #475569;background:#0f172a;color:#e2e8f0;font-family:monospace;">
                        <div id="swalDurationOut" style="margin-top:8px;font-size:11.5px;font-family:monospace;font-weight:600;color:#94a3b8;"></div>
                        <div style="margin-top:10px;font-size:11px;opacity:.85;padding:8px 12px;background:rgba(16,185,129,.1);border-radius:8px;border:1px solid rgba(16,185,129,.25);">
                            <i class="fa-solid fa-circle-info" style="color:#10b981;margin-right:4px;"></i>
                            Waktu selesai tidak boleh lebih awal dari waktu mulai.
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="fa-solid fa-flag-checkered"></i> Complete Job',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#059669',
                cancelButtonColor: '#475569',
                reverseButtons: true,
                focusConfirm: false,
                didOpen: () => {
                    const dEl = document.getElementById('swalEndDate');
                    const tEl = document.getElementById('swalEndTime');
                    const out = document.getElementById('swalDurationOut');
                    const calc = () => {
                        if (!wStart || !wStartTime || !dEl.value || !tEl.value) { out.textContent = ''; return; }
                        const s = new Date(`${wStart}T${wStartTime}:00`);
                        const e = new Date(`${dEl.value}T${tEl.value}:00`);
                        const mins = Math.round((e - s) / 60000);
                        if (!isFinite(mins) || mins < 0) {
                            out.textContent = 'Waktu selesai lebih awal dari waktu mulai.';
                            out.style.color = '#f43f5e';
                            return;
                        }
                        const h = Math.floor(mins / 60), m = mins % 60;
                        out.textContent = `Durasi aktual: ${h}j ${m}m`;
                        out.style.color = '#10b981';
                    };
                    [dEl, tEl].forEach(el => { el.addEventListener('input', calc); el.addEventListener('change', calc); });
                    calc();
                },
                preConfirm: () => {
                    const d = document.getElementById('swalEndDate').value;
                    const t = document.getElementById('swalEndTime').value;
                    if (!d || !t) { Swal.showValidationMessage('Tanggal dan jam selesai wajib diisi.'); return false; }
                    if (wStart && wStartTime) {
                        const s = new Date(`${wStart}T${wStartTime}:00`);
                        const e = new Date(`${d}T${t}:00`);
                        if (e < s) { Swal.showValidationMessage(`Waktu selesai tidak boleh sebelum mulai (${startRef}).`); return false; }
                    }
                    return { tanggal_selesai: d, jam_selesai: t };
                }
            });
            if (!res.isConfirmed) return;
            payload = res.value;
        } else if (!confirm(`Complete Well #${wellNo} (${wellLok})? Waktu selesai: hari ini ${now}.`)) {
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= base_url('daily-report/complete') ?>/' + wellId;
        const add = (name, value) => {
            const i = document.createElement('input');
            i.type = 'hidden'; i.name = name; i.value = value; form.appendChild(i);
        };
        add('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        add('tanggal_selesai', payload.tanggal_selesai);
        add('jam_selesai', payload.jam_selesai);
        document.body.appendChild(form);
        form.submit();
    }

    async function tambahHariAktif() {
        const sel = document.getElementById('selectWell');
        if (!sel || !sel.value) {
            simorAlert('Silakan pilih sumur terlebih dahulu.');
            return;
        }

        const opt = sel.options[sel.selectedIndex];
        const wellId = sel.value;
        const wNo = opt.getAttribute('data-nowell') || '';
        const wStart = opt.getAttribute('data-start') || periodMinDate;
        const wEnd = opt.getAttribute('data-end') || wStart;

        if (wEnd >= periodMaxDate) {
            simorAlert(`Jadwal Well #${wNo} sudah mencapai batas akhir bulan (${formatShortIndoDate(periodMaxDate)}). Tidak dapat ditambah hari lagi di bulan ini.`);
            return;
        }

        const btn = document.getElementById('btnTambahHari');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin text-[10px]"></i> <span>+ Hari...</span>`;
        }

        try {
            const csrfTokenInput = document.querySelector('input[name="csrf_simor_token"]');
            const csrfHash = csrfTokenInput ? csrfTokenInput.value : '';

            const formData = new FormData();
            formData.append('csrf_simor_token', csrfHash);

            const res = await fetch('<?= base_url('daily-report/tambah-hari') ?>/' + wellId, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            });

            const data = await res.json();
            if (data.csrf_hash) {
                updateCsrfTokensOnPage(data.csrf_hash);
            }

            if (data.status === 'success') {
                // Update atribut data-end pada option sumur
                opt.setAttribute('data-end', data.tanggal_selesai);

                // Update text pada option sumur
                const wLok = opt.getAttribute('data-lokasi') || '';
                const d1 = formatShortIndoDate(data.tanggal_mulai);
                const d2 = formatShortIndoDate(data.tanggal_selesai);
                opt.textContent = `Well #${wNo} — ${wLok} (${d1} - ${d2})`;

                // Render ulang pills tanggal kerja sumur
                const scheduleDates = getDatesBetween(data.tanggal_mulai, data.tanggal_selesai);
                renderWellDatePills(wellId, scheduleDates, data.added_date);

                // Otomatis pilih pill tanggal baru yang ditambahkan
                const tglInput = document.getElementById('inputTanggal');
                if (tglInput) {
                    tglInput.value = data.added_date;
                    tglInput.max = (opt.getAttribute('data-status') === 'JOB COMPLETED') ? data.tanggal_selesai : periodMaxDate;
                    onTanggalInputChange();
                }

                showQuickWellToast('Jadwal Ditambah (+1 Hari)', data.message);
            } else {
                simorAlert(data.message || 'Gagal menambah hari pada jadwal sumur.');
            }
        } catch (err) {
            console.error('Error tambah hari:', err);
            simorAlert('Terjadi kesalahan jaringan saat menambah hari sumur.');
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-plus text-[10px]"></i> <span>+ Hari</span>`;
            }
        }
    }

    async function kurangHariAktif() {
        const sel = document.getElementById('selectWell');
        if (!sel || !sel.value) {
            simorAlert('Silakan pilih sumur terlebih dahulu.');
            return;
        }

        const opt = sel.options[sel.selectedIndex];
        const wellId = sel.value;
        const wNo = opt.getAttribute('data-nowell') || '';
        const wStart = opt.getAttribute('data-start') || periodMinDate;
        const wEnd = opt.getAttribute('data-end') || wStart;

        if (wEnd <= wStart) {
            simorAlert(`Jadwal Well #${wNo} sudah mencapai batas minimum (1 hari: ${formatShortIndoDate(wStart)}). Tidak dapat dikurangi lagi.`);
            return;
        }

        // Cek apakah tanggal terakhir memiliki catatan log harian
        const wellKey = `${wellId}_${wEnd}`;
        const hasLog = Boolean(logsByWellDateMap[wellKey]);

        let confirmMsg = '';
        if (hasLog) {
            const hrs = logsByWellDateMap[wellKey].total_hrs || 0;
            confirmMsg = `PERINGATAN: Tanggal terakhir (${formatShortIndoDate(wEnd)}) memiliki catatan log harian (${hrs} jam).\n\n` +
                         `Mengurangi hari akan MENGHAPUS seluruh catatan log pada tanggal tersebut dan menyinkronkan rekap bulanan secara otomatis.\n\n` +
                         `Apakah Anda yakin ingin mengurangi 1 hari dari Well #${wNo}?`;
        } else {
            confirmMsg = `Kurangi 1 hari dari jadwal Well #${wNo}? Tanggal ${formatShortIndoDate(wEnd)} akan dihapus dari rentang kerja sumur ini.`;
        }

        if (!confirm(confirmMsg)) {
            return;
        }

        const btn = document.getElementById('btnKurangHari');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin text-[10px]"></i> <span>- Hari...</span>`;
        }

        try {
            const csrfTokenInput = document.querySelector('input[name="csrf_simor_token"]');
            const csrfHash = csrfTokenInput ? csrfTokenInput.value : '';

            const formData = new FormData();
            formData.append('csrf_simor_token', csrfHash);

            const res = await fetch('<?= base_url('daily-report/kurang-hari') ?>/' + wellId, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            });

            const data = await res.json();
            if (data.csrf_hash) {
                updateCsrfTokensOnPage(data.csrf_hash);
            }

            if (data.status === 'success') {
                // Bersihkan log dari cache lokal jika ada log yang dihapus
                if (data.had_log) {
                    delete logsByWellDateMap[wellKey];
                    const idx = existingLogsData.findIndex(l => String(l.daily_report_id) === String(wellId) && l.tanggal === data.removed_date);
                    if (idx !== -1) existingLogsData.splice(idx, 1);
                }

                // Update atribut data-end pada option sumur
                opt.setAttribute('data-end', data.tanggal_selesai);

                // Update text pada option sumur
                const wLok = opt.getAttribute('data-lokasi') || '';
                const d1 = formatShortIndoDate(data.tanggal_mulai);
                const d2 = formatShortIndoDate(data.tanggal_selesai);
                opt.textContent = `Well #${wNo} — ${wLok} (${d1} - ${d2})`;

                // Render ulang pills tanggal kerja sumur
                const scheduleDates = getDatesBetween(data.tanggal_mulai, data.tanggal_selesai);

                const tglInput = document.getElementById('inputTanggal');
                let targetDate = tglInput ? tglInput.value : data.tanggal_selesai;
                if (targetDate === data.removed_date || targetDate > data.tanggal_selesai) {
                    targetDate = data.tanggal_selesai;
                    if (tglInput) tglInput.value = targetDate;
                }

                renderWellDatePills(wellId, scheduleDates, targetDate);

                if (tglInput) {
                    tglInput.max = (opt.getAttribute('data-status') === 'JOB COMPLETED') ? data.tanggal_selesai : periodMaxDate;
                    onTanggalInputChange();
                }

                showQuickWellToast('Jadwal Dikurangi (-1 Hari)', data.message);
            } else {
                simorAlert(data.message || 'Gagal mengurangi hari pada jadwal sumur.');
            }
        } catch (err) {
            console.error('Error kurang hari:', err);
            simorAlert('Terjadi kesalahan jaringan saat mengurangi hari sumur.');
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-minus text-[10px]"></i> <span>- Hari</span>`;
            }
        }
    }

    function lanjutHariBerikutnya() {
        const sel = document.getElementById('selectWell');
        if (!sel || !sel.value) return;
        const opt = sel.options[sel.selectedIndex];
        const wEnd = opt.getAttribute('data-end') || '';
        const tglInput = document.getElementById('inputTanggal');
        const currDate = tglInput.value || wEnd || periodMinDate;
        
        if (currDate >= periodMaxDate) {
            simorAlert('Tanggal sudah mencapai akhir bulan (' + formatShortIndoDate(periodMaxDate) + '). Silakan beralih ke bulan berikutnya jika operasi berlanjut ke bulan depan.');
            return;
        }

        const nextDate = addDaysToIsoDate(currDate, 1);
        tglInput.value = nextDate;
        onTanggalInputChange();

        const summaryEl = document.getElementById('wellDateRangeSummary');
        if (summaryEl) {
            const oldHtml = summaryEl.innerHTML;
            summaryEl.innerHTML = `<span class="text-sky-400 font-bold"><i class="fa-solid fa-arrow-right mr-1"></i>Lanjut: ${formatShortIndoDate(nextDate)}</span>`;
            setTimeout(() => { if (summaryEl) summaryEl.innerHTML = oldHtml; }, 3000);
        }
    }

    function setQuickStartDate(dateStr) {
        const startInput = document.getElementById('quickTglMulai');
        const endInput   = document.getElementById('quickTglSelesai');
        if (!startInput || !endInput) return;
        startInput.value = dateStr;
        if (endInput.value < dateStr) {
            endInput.value = addDaysToIsoDate(dateStr, 3);
        }
    }

    function onQuickTglMulaiChange() {
        const startInput = document.getElementById('quickTglMulai');
        const endInput   = document.getElementById('quickTglSelesai');
        if (!startInput || !endInput) return;
        if (endInput.value < startInput.value) {
            endInput.value = startInput.value;
        }
    }

    function setQuickWellDuration(daysCount) {
        const startInput = document.getElementById('quickTglMulai');
        const endInput   = document.getElementById('quickTglSelesai');
        if (!startInput || !endInput) return;
        const baseDate = startInput.value || periodMinDate;
        if (daysCount >= 90) {
            endInput.value = periodMaxDate;
        } else {
            endInput.value = addDaysToIsoDate(baseDate, Math.max(0, daysCount - 1));
        }
    }

    function updateCsrfTokensOnPage(newHash) {
        if (!newHash) return;
        document.querySelectorAll('input[name="csrf_simor_token"]').forEach(inp => {
            inp.value = newHash;
        });
    }

    function showQuickWellToast(title, body) {
        const toast = document.getElementById('quickWellToast');
        const tEl   = document.getElementById('quickWellToastTitle');
        const bEl   = document.getElementById('quickWellToastBody');
        if (!toast) return;
        if (tEl) tEl.textContent = title;
        if (bEl) bEl.textContent = body;
        toast.classList.remove('opacity-0', 'translate-y-3');
        toast.classList.add('opacity-100', 'translate-y-0');
        setTimeout(() => {
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', 'translate-y-3');
        }, 4200);
    }

    async function submitQuickNewWell(e) {
        if (e) e.preventDefault();

        const noWell    = parseInt(document.getElementById('quickNoWell')?.value || '0', 10);
        const namaLok   = (document.getElementById('quickNamaLokasiInput')?.value || '').trim().toUpperCase();
        const jarak     = (document.getElementById('quickJarakInput')?.value || '0').trim();
        const tglMulai  = document.getElementById('quickTglMulai')?.value || periodMinDate;
        const tglSelesai= document.getElementById('quickTglSelesai')?.value || tglMulai;
        const errBox    = document.getElementById('quickWellErrorBox');
        const btnSubmit = document.getElementById('btnSubmitQuickWell');
        const txtSubmit = document.getElementById('textSubmitQuickWell');
        const icnSubmit = document.getElementById('iconSubmitQuickWell');

        if (!noWell || !namaLok) {
            if (errBox) {
                errBox.textContent = 'Mohon isi Nomor Well dan Nama Sumur / Lokasi terlebih dahulu.';
                errBox.classList.remove('hidden');
            }
            return false;
        }

        if (btnSubmit) btnSubmit.disabled = true;
        if (txtSubmit) txtSubmit.textContent = 'Mendaftarkan Sumur Baru...';
        if (icnSubmit) icnSubmit.className = 'fa-solid fa-circle-notch fa-spin text-xs';

        const csrfInput = document.querySelector('input[name="csrf_simor_token"]');
        const formData = new FormData();
        formData.append('rig_id', '<?= $rigId ?>');
        formData.append('bulan', '<?= $bulan ?>');
        formData.append('tahun', '<?= $tahun ?>');
        formData.append('no_well', String(noWell));
        formData.append('nama_lokasi_input', namaLok);
        formData.append('jarak', jarak);
        formData.append('tanggal_mulai', tglMulai);
        formData.append('tanggal_selesai', tglSelesai);
        if (csrfInput) {
            formData.append(csrfInput.name, csrfInput.value);
        }

        try {
            const resp = await fetch('<?= base_url('daily-report/simpan-sumur-cepat') ?>', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const res = await resp.json();

            if (res.csrf_hash) {
                updateCsrfTokensOnPage(res.csrf_hash);
            }

            if (res.status !== 'success') {
                throw new Error(res.message || 'Gagal menyimpan data sumur baru.');
            }

            // 1. Tambahkan option baru ke #selectWell & langsung pilih
            const sel = document.getElementById('selectWell');
            if (sel) {
                const fmtStart = `${res.tanggal_mulai.slice(8,10)}/${res.tanggal_mulai.slice(5,7)}`;
                const fmtEnd   = `${res.tanggal_selesai.slice(8,10)}/${res.tanggal_selesai.slice(5,7)}/${res.tanggal_selesai.slice(0,4)}`;
                const opt = document.createElement('option');
                opt.value = String(res.id);
                opt.setAttribute('data-start', res.tanggal_mulai);
                opt.setAttribute('data-end', res.tanggal_selesai);
                opt.setAttribute('data-jarak', String(res.jarak || 0));
                opt.setAttribute('data-nowell', String(res.no_well));
                opt.setAttribute('data-lokasi', res.nama_lokasi);
                opt.setAttribute('data-status', 'JOB PROGRESS');
                opt.textContent = `Well #${res.no_well} — ${res.nama_lokasi} (${fmtStart} - ${fmtEnd})`;
                sel.appendChild(opt);
                sel.value = String(res.id);
            }

            // 2. Tambahkan kartu sumur baru ke Daftar Sumur di Sidebar Kanan
            const cardsContainer = document.getElementById('wellCardsContainer');
            const emptyText = document.getElementById('emptyWellsSidebarText');
            if (emptyText) emptyText.remove();

            if (cardsContainer) {
                const fmtStart = `${res.tanggal_mulai.slice(8,10)}/${res.tanggal_mulai.slice(5,7)}`;
                const fmtEnd   = `${res.tanggal_selesai.slice(8,10)}/${res.tanggal_selesai.slice(5,7)}/${res.tanggal_selesai.slice(0,4)}`;
                const cardBtn = document.createElement('button');
                cardBtn.type = 'button';
                cardBtn.id = `wellCard_${res.id}`;
                cardBtn.className = 'well-summary-card w-full lh-sub-panel p-2.5 text-left hover:border-sky-500 transition flex items-center justify-between gap-2 cursor-pointer';
                cardBtn.onclick = () => selectWellFromCard(String(res.id));
                cardBtn.innerHTML = `
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="px-1.5 py-0.5 rounded lh-badge-sky font-mono text-[10px] font-black">#${res.no_well}</span>
                            <span class="text-xs font-extrabold lh-text-title truncate">${res.nama_lokasi}</span>
                        </div>
                        <div class="text-[11px] lh-text-muted font-mono mt-0.5">
                            ${fmtStart} s/d ${fmtEnd} · Total: <strong class="lh-text-title">0.00j</strong>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase shrink-0 lh-badge-amber">JOB PROGRESS</span>
                `;
                cardsContainer.appendChild(cardBtn);
            }

            // 3. Update counter sumur & sembunyikan alert kosong
            const countBadge = document.getElementById('wellCountBadge');
            if (countBadge && sel) {
                countBadge.textContent = String(sel.options.length);
            }
            const emptyBanner = document.getElementById('emptyWellsAlertBanner');
            if (emptyBanner) emptyBanner.classList.add('hidden');

            const btnSubmitDaily = document.getElementById('btnSubmitDaily');
            if (btnSubmitDaily) btnSubmitDaily.disabled = false;

            // 4. Pilih sumur baru, kunci jadwal tanggalnya, tutup modal & fokus ke MIRU
            onWellSelectChange(true);
            closeQuickWellModal();

            showQuickWellToast(
                `Well #${res.no_well} (${res.nama_lokasi}) Siap Diisi!`,
                `Jadwal ${formatShortIndoDate(res.tanggal_mulai)} s/d ${formatShortIndoDate(res.tanggal_selesai)} telah dipilih otomatis. Silakan isi jam MIRU & Operasi.`
            );

            setTimeout(() => {
                const miruEl = document.getElementById('inputMiru');
                if (miruEl) {
                    miruEl.focus();
                    miruEl.select();
                }
            }, 120);
        } catch (err) {
            if (errBox) {
                errBox.textContent = err.message || 'Terjadi kesalahan saat menyimpan sumur baru.';
                errBox.classList.remove('hidden');
            }
        } finally {
            if (btnSubmit) btnSubmit.disabled = false;
            if (txtSubmit) {
                const nextNoAfter = computeSmartNextWellParams().nextNo;
                txtSubmit.innerHTML = `Daftarkan &amp; Langsung Isi Log Well #<span class="js-next-well-num">${nextNoAfter}</span>`;
            }
            if (icnSubmit) icnSubmit.className = 'fa-solid fa-check-circle text-xs';
        }

        return false;
    }

    function loadLogToForm(data, shouldScroll = true) {
        const badge = document.getElementById('formModeBadge');
        badge.className = 'px-2.5 py-1 rounded-md lh-badge-amber text-[10px] font-extrabold uppercase tracking-wider';
        badge.textContent = `Edit: ${data.tanggal}`;

        document.getElementById('selectWell').value = data.daily_report_id;
        onWellSelectChange(false);
        document.getElementById('inputTanggal').value = data.tanggal;
        document.getElementById('inputJarak').value = parseFloat(data.jarak) || 0;
        document.getElementById('inputMiru').value = parseFloat(data.miru_jam) || 0;
        document.getElementById('inputOps').value = parseFloat(data.ops_jam) || 0;

        const dtFields = [
            'dt_rain', 'dt_dry_road', 'dt_dry_pad', 'dt_phr_op', 'dt_trans',
            'dt_ce_pe', 'dt_daylight', 'dt_phr_well', 'dt_foam',
            'dt_shutdown', 'dt_rig', 'dt_tool', 'yearly_jam'
        ];

        dtFields.forEach(field => {
            const el = document.getElementById(field);
            if (el) {
                el.value = parseFloat(data[field]) || 0;
            }
        });

        const tpList = document.getElementById('tpRowsList');
        tpList.innerHTML = '';
        let addedRows = 0;

        if (data.tp_breakdown && Object.keys(data.tp_breakdown).length > 0) {
            for (const [tpId, jam] of Object.entries(data.tp_breakdown)) {
                const jamVal = parseFloat(jam) || 0;
                if (jamVal > 0) {
                    addTpRow(tpId, jamVal);
                    addedRows++;
                }
            }
        } else if ((parseFloat(data.dt_3rd_party) || 0) > 0) {
            addTpRow(0, parseFloat(data.dt_3rd_party));
            addedRows++;
        }

        if (addedRows === 0) {
            addTpRow(0, 0);
        }

        const loadedNpt = (data.remark_npt || '').trim();
        const loadedUnp = (data.remark_unpaid || '').trim();
        document.getElementById('remarkNpt').value = loadedNpt;
        document.getElementById('remarkUnpaid').value = loadedUnp;

        const { nptText, unpaidText } = buildBesmindoAutoRemark();
        lastAutoRemarkNpt = nptText;
        lastAutoRemarkUnpaid = unpaidText;

        // Hanya aktifkan mode otomatis jika field masih kosong atau persis sama dengan teks auto-remark
        isRemarkNptAuto = (loadedNpt === '' || loadedNpt === nptText);
        isRemarkUnpaidAuto = (loadedUnp === '' || loadedUnp === unpaidText);

        const sel = document.getElementById('selectWell');
        if (sel && sel.value) {
            const opt = sel.options[sel.selectedIndex];
            const wStart = opt.getAttribute('data-start') || periodMinDate;
            const wEnd   = opt.getAttribute('data-end') || wStart || periodMaxDate;
            renderWellDatePills(sel.value, getDatesBetween(wStart, wEnd), data.tanggal);
        }

        updateFileAttachmentUI(data);
        calcDailyTotal();

        if (shouldScroll) {
            const formSec = document.getElementById('formSection');
            formSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function confirmHapusLog(tanggal, wellLabel) {
        return confirm(`Hapus catatan log harian tanggal ${tanggal} (${wellLabel})?\n\nSubtotal sumur dan NPT akan dihitung ulang.`);
    }

    document.addEventListener('keydown', (ev) => {
        if (ev.altKey && (ev.key === 'n' || ev.key === 'N')) {
            ev.preventDefault();
            window.location.href = '<?= $tambahSumurUrl ?>';
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeQuickWellModal();
            closeAllTpDropdowns();
            closeModalPreviewDokumen();
        }
    });

    // Enter di field input tidak boleh memicu submit tak sengaja pada form panjang.
    // Tombol submit, textarea, dan checkbox tetap normal.
    document.getElementById('formDailyLog')?.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter' || e.shiftKey) return;
        const el = e.target;
        if (!(el instanceof HTMLInputElement)) return;
        if (['submit', 'button', 'checkbox', 'radio', 'file'].includes(el.type)) return;
        e.preventDefault();
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.tp-combobox-wrapper')) {
            closeAllTpDropdowns();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const qWellId = urlParams.get('well_id');
        const qTanggal = urlParams.get('date') || urlParams.get('tanggal');
        const sel = document.getElementById('selectWell');

        if (sel && qWellId) {
            const matchingOpt = Array.from(sel.options).find(opt => opt.value === String(qWellId));
            if (matchingOpt) {
                sel.value = String(qWellId);
            }
        }

        onWellSelectChange(true);

        if (sel && qTanggal && sel.selectedIndex >= 0) {
            const opt = sel.options[sel.selectedIndex];
            const wStart = opt.getAttribute('data-start') || periodMinDate;
            const wEnd   = opt.getAttribute('data-end') || wStart || periodMaxDate;
            if (qTanggal >= wStart && qTanggal <= wEnd) {
                selectWellDatePill(qTanggal);
            }
        }

        calcDailyTotal();

        // Wire validation to form submit with anti-freeze skeleton guard
        const formMain = document.getElementById('formDailyLog');
        if (formMain) {
            formMain.addEventListener('submit', function(e) {
                if (!validateDailyLogForm()) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    const btnSub = document.getElementById('btnSubmitDaily');
                    if (btnSub && !btnSub.classList.contains('is-error')) {
                        btnSub.disabled = false;
                    }
                    return false;
                }
                // ─── ALUR SIMPAN AJAX: data tersimpan dulu, lalu modal upload otomatis ───
                if (!submitDailyLogAjax(formMain)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                }
            });
        }
    });

    // ═══════════════════════════════════════════════════════════════════
    // SIMPAN LOG HARIAN VIA AJAX (XMLHttpRequest) — pasca sukses buka modal upload
    // ═══════════════════════════════════════════════════════════════════
    let uploadModalCtx = null; // konteks modal: {logId, tanggal, noWell, hasFile, fileName, fileSize, wellCompleted}

    function submitDailyLogAjax(form) {
        const btn = document.getElementById('btnSubmitDaily');
        const originalHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin text-xs"></i> <span>MENYIMPAN...</span>`;
        }

        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');

        xhr.onload = () => {
            if (btn) { btn.disabled = false; btn.innerHTML = originalHtml; }
            let data = null;
            try { data = JSON.parse(xhr.responseText); } catch (e) { /* redirect HTML — fallback */ }

            if (!data) {
                // Respons bukan JSON (mis. session habis / force redirect): kirim ulang sebagai POST klasik.
                simorAlert('Sesi berubah. Mengirim ulang formulir...');
                form.submit();
                return;
            }
            if (data.csrf_hash) updateCsrfTokensOnPage(data.csrf_hash);

            if (xhr.status >= 200 && xhr.status < 300 && data.status === 'success') {
                // Buang draf isian yang sudah tersimpan
                try {
                    const k = 'simor_draft_' + (form.dataset.draft || form.id) + '_' +
                        document.getElementById('selectWell').value + '_' + document.getElementById('inputTanggal').value;
                    localStorage.removeItem(k);
                } catch (e) {}
                if (window.SimorDraft) window.SimorDraft.dirty = false;

                uploadModalCtx = {
                    logId:     data.log_id,
                    tanggal:   data.tanggal,
                    noWell:    data.no_well,
                    hasFile:   Boolean(data.has_file),
                    fileName:  data.file_report_name || null,
                    fileSize:  data.file_report_size || null,
                    wellCompleted: Boolean(data.well_completed),
                    overSchedule:   Boolean(data.over_schedule),
                };
                openUploadLaporanModal(data.message);
            } else {
                if (window.Swal) {
                    Swal.fire({ icon: 'error', title: 'Gagal Menyimpan', text: data.message || 'Terjadi kesalahan saat menyimpan log harian.', confirmButtonColor: '#ef4444' });
                } else {
                    simorAlert(data.message || 'Gagal menyimpan log harian.');
                }
            }
        };

        xhr.onerror = () => {
            if (btn) { btn.disabled = false; btn.innerHTML = originalHtml; }
            simorAlert('Koneksi jaringan terputus saat menyimpan. Periksa koneksi lalu coba simpan kembali.');
        };

        xhr.send(new FormData(form));
        return false;
    }

    // ═══════════════════════════════════════════════════════════════════
    // MODAL UPLOAD LAPORAN HARIAN — dropzone, progress XHR asli, state hijau/merah
    // ═══════════════════════════════════════════════════════════════════
    const uploadModalFileInput = document.getElementById('uploadModalFileInput');
    const uploadDropzone = document.getElementById('uploadDropzone');
    let uploadModalSelectedFile = null;
    let uploadXhr = null;
    let uploadUploading = false;

    uploadDropzone.addEventListener('click', () => uploadModalFileInput.click());
    ['dragenter', 'dragover'].forEach(ev => uploadDropzone.addEventListener(ev, e => {
        e.preventDefault();
        uploadDropzone.classList.add('border-sky-400', 'bg-sky-500/10');
    }));
    ['dragleave', 'drop'].forEach(ev => uploadDropzone.addEventListener(ev, e => {
        e.preventDefault();
        uploadDropzone.classList.remove('border-sky-400', 'bg-sky-500/10');
    }));
    uploadDropzone.addEventListener('drop', e => {
        if (uploadUploading) return;
        const f = e.dataTransfer?.files?.[0];
        if (f) setUploadModalFile(f);
    });
    uploadModalFileInput.addEventListener('change', () => {
        if (uploadUploading) return;
        if (uploadModalFileInput.files && uploadModalFileInput.files[0]) {
            setUploadModalFile(uploadModalFileInput.files[0]);
        }
    });

    function formatBytes(bytes) {
        if (!bytes && bytes !== 0) return '';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function setUploadModalFile(file) {
        const errBox = document.getElementById('uploadModalError');
        const errMsg  = document.getElementById('uploadModalErrorMsg');
        errBox.classList.add('hidden');

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const allowed = ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        if (!allowed.includes(ext)) {
            showUploadError('Format file tidak didukung. Gunakan PDF, DOCX, XLSX, JPG, atau PNG.');
            return;
        }
        if (file.size > 20 * 1024 * 1024) {
            showUploadError('Ukuran file melebihi batas 20MB. Pilih file yang lebih kecil.');
            return;
        }

        uploadModalSelectedFile = file;

        document.getElementById('uploadFileName').textContent = file.name;
        document.getElementById('uploadFileSize').textContent = formatBytes(file.size);

        const card = document.getElementById('uploadModalFileCard');
        card.style.setProperty('display', 'flex', 'important');
        card.classList.remove('hidden');
        resetUploadCardNeutral();

        document.getElementById('uploadModalUploadBtn').classList.remove('hidden');
        document.getElementById('uploadModalUploadBtn').disabled = false;
        document.getElementById('uploadModalRetryBtn').classList.add('hidden');
    }

    function resetUploadCardNeutral() {
        const card = document.getElementById('uploadModalFileCard');
        const icon = document.getElementById('uploadFileIcon');
        card.className = 'rounded-2xl border border-slate-700 bg-slate-800/60 p-3.5 flex flex-col gap-3';
        icon.className = 'w-10 h-10 rounded-xl bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center text-base shrink-0 transition-colors';
        document.getElementById('uploadFileStatusIcon').innerHTML = '';
        document.getElementById('uploadProgressWrap').classList.remove('hidden');
        document.getElementById('uploadStatusText').classList.add('hidden');
        const bar = document.getElementById('uploadProgressBar');
        bar.className = 'h-full w-0 rounded-full bg-sky-500 transition-all duration-200 ease-out';
        bar.style.width = '0%';
        document.getElementById('uploadProgressLabel').textContent = 'Mengunggah... 0%';
        document.getElementById('uploadProgressLabel').className = 'text-[11px] font-bold text-slate-300';
        document.getElementById('uploadProgressPct').textContent = '0%';
        document.getElementById('uploadProgressPct').className = 'text-[11px] font-mono font-bold text-slate-300';
    }

    function showUploadError(msg) {
        const errBox = document.getElementById('uploadModalError');
        document.getElementById('uploadModalErrorMsg').textContent = msg;
        errBox.classList.remove('hidden');

        // Kartu file → aksen merah
        const card = document.getElementById('uploadModalFileCard');
        const icon = document.getElementById('uploadFileIcon');
        card.className = 'rounded-2xl border border-rose-500/50 bg-rose-500/10 p-3.5 flex flex-col gap-3';
        icon.className = 'w-10 h-10 rounded-xl bg-rose-500/20 border border-rose-500/40 text-rose-400 flex items-center justify-center text-base shrink-0';
        document.getElementById('uploadFileStatusIcon').innerHTML = '<i class="fa-solid fa-circle-xmark text-rose-400"></i>';

        const bar = document.getElementById('uploadProgressBar');
        bar.className = 'h-full rounded-full bg-rose-500 transition-all duration-200 ease-out';

        document.getElementById('uploadModalUploadBtn').classList.add('hidden');
        document.getElementById('uploadModalRetryBtn').classList.remove('hidden');
    }

    function openUploadLaporanModal(saveMsg) {
        const modal = document.getElementById('modalUploadLaporan');
        document.getElementById('uploadModalSaveMsg').textContent = saveMsg || 'Log harian berhasil disimpan.';

        // Konteks tanggal & sumur
        const ctx = uploadModalCtx || {};
        document.getElementById('uploadModalSubtitle').textContent =
            `Well #${ctx.noWell || '-'} · ${formatShortIndoDate(ctx.tanggal || '')} — lengkapi lampiran laporan`;

        // Reset state modal
        uploadModalSelectedFile = null;
        uploadModalFileInput.value = '';
        document.getElementById('uploadModalError').classList.add('hidden');
        document.getElementById('uploadModalFileCard').style.setProperty('display', 'none', 'important');
        document.getElementById('uploadModalFileCard').classList.add('hidden');
        document.getElementById('uploadModalUploadBtn').disabled = true;
        document.getElementById('uploadModalRetryBtn').classList.add('hidden');
        document.getElementById('uploadModalDoneBtn').classList.add('hidden');
        document.getElementById('uploadModalLaterBtn').classList.remove('hidden');

        // Sudah ada file (tersimpan saat simpan log) → langsung tampilkan state hijau
        if (ctx.hasFile && ctx.logId) {
            uploadModalSelectedFile = { name: ctx.fileName || 'laporan.pdf', size: ctx.fileSize || 0, __existing: true };
            document.getElementById('uploadFileName').textContent = ctx.fileName || 'laporan.pdf';
            document.getElementById('uploadFileSize').textContent = formatBytes(ctx.fileSize);
            const card = document.getElementById('uploadModalFileCard');
            card.style.setProperty('display', 'flex', 'important');
            card.classList.remove('hidden');
            markUploadSuccess();
        }

        modal.style.setProperty('display', 'flex', 'important');
        modal.classList.remove('hidden');
        if (typeof lockModalScroll === 'function') lockModalScroll();
    }

    function startUploadLaporan() {
        if (!uploadModalSelectedFile || uploadUploading) return;
        const ctx = uploadModalCtx || {};
        if (!ctx.logId) {
            showUploadError('Referensi log tidak ditemukan. Muat ulang halaman dan simpan ulang log.');
            return;
        }

        uploadUploading = true;
        document.getElementById('uploadModalError').classList.add('hidden');
        resetUploadCardNeutral();

        // Kunci aksi saat upload berjalan (anti double-submit & modal tertutup)
        ['uploadModalUploadBtn', 'uploadModalDoneBtn', 'uploadModalRetryBtn', 'uploadModalLaterBtn'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = true;
        });
        document.getElementById('uploadModalCloseBtn').style.pointerEvents = 'none';
        document.getElementById('uploadModalCloseBtn').style.opacity = '0.4';
        document.getElementById('modalUploadLaporan').onclick = (e) => { if (e.target === e.currentTarget) e.stopPropagation(); };

        const csrfInput = document.querySelector('input[name="csrf_simor_token"]');
        const formData = new FormData();
        formData.append('csrf_simor_token', csrfInput ? csrfInput.value : '');
        formData.append('file_report', uploadModalSelectedFile);

        const bar      = document.getElementById('uploadProgressBar');
        const label    = document.getElementById('uploadProgressLabel');
        const pctEl    = document.getElementById('uploadProgressPct');

        uploadXhr = new XMLHttpRequest();
        uploadXhr.open('POST', `<?= base_url('daily-report/upload-lampiran-log-ajax') ?>/${ctx.logId}`, true);
        uploadXhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        uploadXhr.setRequestHeader('Accept', 'application/json');

        // Progress upload ASLI dari event XHR (bukan simulasi)
        uploadXhr.upload.onprogress = (e) => {
            if (!e.lengthComputable) return;
            const pct = Math.min(100, Math.round((e.loaded / e.total) * 100));
            bar.style.width = pct + '%';
            label.textContent = `Mengunggah... ${pct}%`;
            pctEl.textContent = pct + '%';
        };

        uploadXhr.onload = () => {
            uploadUploading = false;
            unlockUploadModalActions();

            let data = null;
            try { data = JSON.parse(uploadXhr.responseText); } catch (err) {}
            if (data && data.csrf_hash) updateCsrfTokensOnPage(data.csrf_hash);

            const ok = uploadXhr.status >= 200 && uploadXhr.status < 300 && data && data.status === 'success';
            if (ok) {
                label.textContent = 'Mengunggah... 100%';
                pctEl.textContent = '100%';
                bar.style.width = '100%';
                markUploadSuccess();
            } else {
                showUploadError((data && data.message) || 'Upload gagal. Periksa koneksi jaringan lalu coba lagi.');
            }
        };

        uploadXhr.onerror = () => {
            uploadUploading = false;
            unlockUploadModalActions();
            showUploadError('Koneksi jaringan terputus saat upload. Data log Anda tetap tersimpan — klik Coba Lagi.');
        };

        uploadXhr.send(formData);
    }

    function markUploadSuccess() {
        const card = document.getElementById('uploadModalFileCard');
        const icon = document.getElementById('uploadFileIcon');
        const bar  = document.getElementById('uploadProgressBar');

        // Progress bar → hijau penuh
        bar.className = 'h-full w-full rounded-full bg-emerald-500 transition-all duration-300 ease-out';
        bar.style.width = '100%';
        document.getElementById('uploadProgressLabel').textContent = 'Selesai';
        document.getElementById('uploadProgressLabel').className = 'text-[11px] font-bold text-emerald-400';
        document.getElementById('uploadProgressPct').textContent = '100%';
        document.getElementById('uploadProgressPct').className = 'text-[11px] font-mono font-bold text-emerald-400';

        // Kartu file → aksen hijau lembut
        card.className = 'rounded-2xl border border-emerald-500/50 bg-emerald-500/10 p-3.5 flex flex-col gap-3';
        icon.className = 'w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 flex items-center justify-center text-base shrink-0';
        document.getElementById('uploadFileStatusIcon').innerHTML = '<i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>';

        const status = document.getElementById('uploadStatusText');
        status.classList.remove('hidden');
        status.classList.add('flex');

        // Tombol: Sembunyikan Upload, tampilkan Selesai (hijau)
        document.getElementById('uploadModalUploadBtn').classList.add('hidden');
        document.getElementById('uploadModalRetryBtn').classList.add('hidden');
        const doneBtn = document.getElementById('uploadModalDoneBtn');
        doneBtn.classList.remove('hidden');
        doneBtn.disabled = false;
        // Upload sudah dipenuhi → tidak perlu opsi "Upload Nanti"
        document.getElementById('uploadModalLaterBtn').classList.add('hidden');
    }

    function unlockUploadModalActions() {
        ['uploadModalUploadBtn', 'uploadModalDoneBtn', 'uploadModalRetryBtn', 'uploadModalLaterBtn'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = false;
        });
        const closeBtn = document.getElementById('uploadModalCloseBtn');
        closeBtn.style.pointerEvents = '';
        closeBtn.style.opacity = '';
        document.getElementById('modalUploadLaporan').onclick = null;
    }

    function retryUploadLaporan() {
        document.getElementById('uploadModalError').classList.add('hidden');
        document.getElementById('uploadModalRetryBtn').classList.add('hidden');
        document.getElementById('uploadModalUploadBtn').classList.remove('hidden');
        document.getElementById('uploadModalUploadBtn').disabled = false;
        resetUploadCardNeutral();
    }

    function closeUploadLaporanModal(isLater) {
        // Saat upload berjalan, modal tidak boleh tertutup tak sengaja.
        if (uploadUploading) return;
        // Lampiran bersifat opsional — menutup tanpa upload tidak memberi peringatan apa pun.
        const modal = document.getElementById('modalUploadLaporan');
        modal.style.setProperty('display', 'none', 'important');
        modal.classList.add('hidden');
        if (typeof unlockModalScroll === 'function') unlockModalScroll();
        uploadModalCtx = null;
    }

    function finishUploadLaporan() {
        closeUploadLaporanModal(false);
        // Refresh daftar log harian + state lampiran agar konsisten dengan server
        window.location.reload();
    }
</script>
<?= $this->endSection() ?>
