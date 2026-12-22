<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$bulanList = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$prevBulan = $bulan - 1;
$prevTahun = $tahun;
if ($prevBulan < 1) { $prevBulan = 12; $prevTahun--; }

$nextBulan = $bulan + 1;
$nextTahun = $tahun;
if ($nextBulan > 12) { $nextBulan = 1; $nextTahun++; }

$exportExcelUrl = base_url("export/npt-all/{$bulan}/{$tahun}");
?>

<style>
/* ═══ Dual-Theme Surface & Typography Tokens for Clean /npt ═══ */
.npt-clean-card {
    background-color: var(--card) !important;
    border: 1px solid var(--border) !important;
    border-radius: 12px;
    box-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.04);
}
.npt-sub-panel {
    background-color: var(--background) !important;
    border: 1px solid var(--border) !important;
    border-radius: 8px;
}
.npt-control-box {
    background-color: var(--background) !important;
    border: 1px solid var(--border) !important;
    color: var(--foreground) !important;
    border-radius: 6px;
    transition: all 0.15s ease;
}
.npt-control-box:focus {
    border-color: #0284c7 !important;
    outline: none;
    box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.15);
}
.npt-tab-switch {
    background-color: var(--background) !important;
    border: 1px solid var(--border) !important;
    padding: 3px;
    border-radius: 10px;
    display: inline-flex;
    gap: 3px;
}
.npt-switch-btn {
    padding: 6px 14px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
    transition: all 0.15s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--muted-foreground);
    border: 1px solid transparent;
    text-decoration: none;
}
.npt-switch-btn:hover {
    color: var(--foreground);
}
.npt-switch-btn.is-active {
    background-color: var(--card) !important;
    color: var(--foreground) !important;
    border-color: var(--border) !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
}

/* Badge Styling */
.badge-unpaid {
    background-color: rgba(239, 68, 68, 0.12);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.25);
}
.badge-sbwc {
    background-color: rgba(14, 165, 233, 0.12);
    color: #0284c7;
    border: 1px solid rgba(14, 165, 233, 0.25);
}
:root[data-theme="dark"] .badge-sbwc {
    color: #38bdf8;
}
.badge-neutral {
    background-color: rgba(148, 163, 184, 0.12);
    color: var(--muted-foreground);
    border: 1px solid var(--border);
}

/* ═══ Ultra-Compact Table Architecture (Excel-Density Scaled Down) ═══ */
/* ═══ Calibrated Table Architecture (Slightly Larger & Ultra-Clear) ═══ */
.excel-table-container {
    overflow-x: auto;
    border-radius: 8px;
    border: 1px solid var(--border);
    background-color: var(--card);
    transition: all 0.15s ease;
    transform-origin: top left;
}

/* Base Table Rules */
.excel-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 9.5px;
    line-height: 1.3;
    font-variant-numeric: tabular-nums;
}
.excel-table th, .excel-table td {
    padding: 3px 5px !important;
    white-space: nowrap;
    border-bottom: 1px solid var(--border);
    border-right: 1px solid var(--border);
    height: 24px !important;
}
.excel-table th {
    background-color: var(--secondary);
    color: var(--foreground);
    font-weight: 800;
    text-align: center;
    font-size: 9px;
    letter-spacing: 0.01em;
    line-height: 1.15;
}
.excel-table th.th-unpaid {
    background-color: rgba(239, 68, 68, 0.12) !important;
    color: #dc2626 !important;
    font-size: 9px;
}
:root[data-theme="dark"] .excel-table th.th-unpaid {
    color: #f87171 !important;
}
.excel-table th.th-sbwc {
    background-color: rgba(2, 132, 199, 0.09) !important;
    color: #0369a1 !important;
    font-size: 9px;
}
:root[data-theme="dark"] .excel-table th.th-sbwc {
    color: #38bdf8 !important;
}
.excel-table th.th-total {
    background-color: rgba(245, 158, 11, 0.12) !important;
    color: #b45309 !important;
    font-size: 9.5px;
}
:root[data-theme="dark"] .excel-table th.th-total {
    color: #fbbf24 !important;
}

/* ═══ 3-Tier Header & 3RD PARTY Nama Besar Tokens ═══ */
.excel-table th.th-unpaid-header {
    background-color: rgba(239, 68, 68, 0.14) !important;
    color: #dc2626 !important;
    border-bottom: 2px solid #ef4444 !important;
    font-weight: 900;
    font-size: 9px;
    letter-spacing: 0.03em;
    padding: 2.5px 4px !important;
}
:root[data-theme="dark"] .excel-table th.th-unpaid-header {
    color: #f87171 !important;
}
.excel-table th.th-sbwc-header {
    background-color: rgba(2, 132, 199, 0.10) !important;
    color: #0369a1 !important;
    border-bottom: 2px solid #0284c7 !important;
    font-weight: 900;
    font-size: 9px;
    letter-spacing: 0.03em;
    padding: 2.5px 4px !important;
}
:root[data-theme="dark"] .excel-table th.th-sbwc-header {
    color: #38bdf8 !important;
}

/* 3RD PARTY NAMA BESAR */
.excel-table th.th-tp-nama-besar {
    background: linear-gradient(180deg, rgba(2, 132, 199, 0.16) 0%, rgba(2, 132, 199, 0.28) 100%) !important;
    color: #0369a1 !important;
    border-top: 1.5px solid #0284c7 !important;
    border-bottom: 1.5px solid #0284c7 !important;
    letter-spacing: 0.03em;
    font-weight: 900 !important;
    font-size: 9px !important;
    text-transform: uppercase;
    padding: 2px 5px !important;
}
:root[data-theme="dark"] .excel-table th.th-tp-nama-besar {
    background: linear-gradient(180deg, rgba(2, 132, 199, 0.25) 0%, rgba(2, 132, 199, 0.4) 100%) !important;
    color: #38bdf8 !important;
    border-color: #38bdf8 !important;
}
.excel-table th.th-tp-vendor {
    background-color: rgba(2, 132, 199, 0.06) !important;
    color: #0284c7 !important;
    font-weight: 800 !important;
    font-size: 8.5px !important;
    letter-spacing: 0;
    padding: 2px 3px !important;
    border-bottom: 1px solid var(--border) !important;
    min-width: 30px !important;
}
:root[data-theme="dark"] .excel-table th.th-tp-vendor {
    color: #7dd3fc !important;
}

/* ═══ Penanganan Tuntas Cell Overflow Remark ═══ */
.excel-table td.td-remark,
.excel-table th.th-remark {
    white-space: normal !important;
    word-break: break-word !important;
    overflow-wrap: anywhere !important;
    max-width: 190px;
    min-width: 125px;
    padding: 2px 4px !important;
}
.remark-bubble {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 1.5px 6px;
    border-radius: 4px;
    background-color: var(--secondary);
    border: 1px solid var(--border);
    cursor: pointer;
    transition: all 0.12s ease;
    text-align: left;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 185px;
    height: 20px;
    font-size: 9px;
}
.remark-bubble:hover {
    border-color: #0284c7;
    background-color: rgba(2, 132, 199, 0.08);
}
.excel-table tbody tr {
    transition: background-color 0.1s ease;
    height: 24px !important;
}
.excel-table tbody tr:hover {
    background-color: rgba(2, 132, 199, 0.06);
}
.excel-table td.col-sticky-1,
.excel-table th.col-sticky-1 {
    position: sticky;
    left: 0;
    z-index: 10;
    width: 28px;
    min-width: 28px;
    max-width: 28px;
    background-color: var(--card);
    text-align: center;
    padding: 2px 2px !important;
    font-size: 9px;
}
.excel-table th.col-sticky-1 {
    z-index: 25;
    background-color: var(--secondary);
}
.excel-table td.col-sticky-2,
.excel-table th.col-sticky-2 {
    position: sticky;
    left: 28px;
    z-index: 10;
    background-color: var(--card);
    font-weight: 800;
    width: 92px;
    min-width: 92px;
    max-width: 100px;
    padding: 2px 5px !important;
    font-size: 9px;
}
.excel-table th.col-sticky-2 {
    z-index: 25;
    background-color: var(--secondary);
}
.excel-table tr.total-row td {
    background-color: rgba(245, 158, 11, 0.12) !important;
    font-weight: 800;
    border-top: 1.5px solid #f59e0b;
    border-bottom: 1.5px solid #f59e0b;
    font-size: 9.5px;
}

/* ═══ Interactive Scale / Density Modes (Mini 88%, Kompak 100%, Normal 112%) ═══ */
.table-scale-mini {
    zoom: 0.88;
}
.table-scale-mini .excel-table {
    font-size: 8.5px !important;
}
.table-scale-mini .excel-table th, 
.table-scale-mini .excel-table td {
    padding: 2px 3px !important;
    height: 20px !important;
}

.table-scale-compact {
    zoom: 1.0;
}

.table-scale-normal {
    zoom: 1.12;
}
.table-scale-normal .excel-table {
    font-size: 10.5px !important;
}
.table-scale-normal .excel-table th, 
.table-scale-normal .excel-table td {
    padding: 3.5px 6px !important;
    height: 26px !important;
}

/* ═══ Modal Styling (Non-Scrollable & Focused Dead-Center) ═══ */
.npt-modal-backdrop {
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
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
    overflow-y: auto !important;
}
.npt-modal-backdrop.is-open {
    opacity: 1 !important;
    pointer-events: auto !important;
}
.npt-modal-box {
    margin: auto !important;
    max-height: 90vh !important;
}
.npt-modal-box {
    background-color: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
    max-width: 530px;
    width: 100%;
    transform: translateY(0);
    transition: transform 0.2s ease;
    overflow: hidden !important;
    margin: auto;
}

/* ═══ Mini Bar Chart Harian (Tgl 01–31) ═══ */
/* Track punya tinggi PASTI (px) supaya segmen ber-% tidak kolaps. */
.npt-chart-shell {
    display: flex;
    gap: 6px;
    align-items: flex-start;
}
.npt-chart-axiscol {
    position: relative;
    height: 168px;
    margin-top: 16px;
    font-size: 8.5px;
    line-height: 1;
    font-family: ui-monospace, monospace;
    font-weight: 700;
    color: var(--muted-foreground);
    text-align: right;
    flex: 0 0 26px;
}
/* Label sumbu Y menempel pada posisi gridline-nya (top dihitung dari skala). */
.npt-chart-axiscol span {
    position: absolute;
    right: 0;
    transform: translateY(-50%);
    white-space: nowrap;
}
.npt-chart-body { flex: 1 1 auto; min-width: 0; }
.npt-chart-plot {
    position: relative;
    height: 184px;            /* 168px trek + 16px ruang label angka */
    padding-top: 16px;
}
.npt-chart-glyphs {
    position: relative;
    height: 168px;
    display: flex;
    align-items: flex-end;
    gap: 2px;
}
.npt-gridline {
    position: absolute;
    left: 0;
    right: 0;
    border-top: 1px dashed var(--border);
    pointer-events: none;
    z-index: 0;
}
.npt-gridline.is-base { border-top-style: solid; }
.npt-chart-grid {
    display: flex;
    align-items: flex-end;
    gap: 2px;
    height: 168px;
    width: 100%;
    position: relative;
    z-index: 1;
}
.npt-chart-col {
    flex: 1 1 0;
    min-width: 0;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    gap: 2px;
    cursor: pointer;
    background: none;
    border: 0;
    padding: 0;
    position: relative;
    border-radius: 3px;
    transition: background-color 0.12s ease;
}
.npt-chart-col:hover { background-color: rgba(2, 132, 199, 0.08); }
.npt-chart-col:focus-visible { outline: 2px solid #0284c7; outline-offset: 1px; }
.npt-chart-val {
    font-size: 9px;
    line-height: 1;
    font-family: ui-monospace, monospace;
    font-weight: 700;
    color: var(--foreground);
    opacity: 0.75;
    white-space: nowrap;
    flex-shrink: 0;
}
.npt-chart-bar {
    width: 100%;
    max-width: 22px;
    border-radius: 2px;
    background: #e11d48;
    min-height: 1px;
    transition: opacity 0.12s ease, filter 0.12s ease;
}
.npt-chart-bar.is-zero { background: var(--border); }
/* Stacked: segmen bawah = UNPAID (rose), atas = SBWC (sky). */
.npt-chart-stack {
    width: 100%;
    max-width: 22px;
    display: flex;
    flex-direction: column-reverse;
    align-items: stretch;
    justify-content: flex-start;
    flex-shrink: 0;
}
.npt-chart-stack .npt-chart-bar { max-width: none; }
.npt-chart-bar.seg-unpaid { background: #e11d48; border-radius: 0; }
.npt-chart-bar.seg-sbwc   { background: #0284c7; border-radius: 0; }
.npt-chart-bar.seg-top    { border-radius: 2px 2px 0 0; }
.npt-chart-bar.seg-bottom { border-bottom-left-radius: 2px; border-bottom-right-radius: 2px; }
.npt-chart-col.is-selected .npt-chart-bar { filter: brightness(1.25); }
.npt-chart-col.is-selected { background-color: rgba(225, 29, 72, 0.14); }
.npt-chart-col.is-dimmed .npt-chart-bar { opacity: 0.28; }
.npt-chart-days {
    display: flex;
    gap: 2px;
    margin-top: 4px;
}
.npt-chart-dayslot {
    flex: 1 1 0;
    min-width: 0;
    text-align: center;
}
.npt-chart-day {
    font-size: 9px;
    line-height: 1;
    font-family: ui-monospace, monospace;
    color: var(--muted-foreground);
    font-weight: 700;
    letter-spacing: -0.02em;
}
.npt-chart-dayslot.has-npt .npt-chart-day { color: var(--foreground); }
.npt-chart-dayslot.is-selected .npt-chart-day { color: #e11d48; }
@media (max-width: 640px) {
    .npt-chart-day { font-size: 7.5px; }
    .npt-chart-days, .npt-chart-grid, .npt-chart-glyphs { gap: 1px; }
}
.npt-chart-axis {
    display: flex;
    align-items: flex-end;
    border-top: 1px solid var(--border);
    margin-top: -1px;
}
.npt-chart-tip {
    position: absolute;
    bottom: calc(100% + 6px);
    left: 50%;
    transform: translateX(-50%);
    background-color: var(--card);
    border: 1px solid var(--border);
    border-radius: 6px;
    box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.35);
    padding: 5px 8px;
    font-size: 10px;
    line-height: 1.45;
    white-space: nowrap;
    z-index: 40;
    pointer-events: none;
    color: var(--foreground);
}
.npt-chart-tip strong { font-family: ui-monospace, monospace; }

/* ═══ Tabel Kejadian NPT (scannable) ═══ */
.npt-ev-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 11.5px; }
.npt-ev-table thead th {
    background-color: var(--secondary);
    color: var(--muted-foreground);
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    text-align: left;
    padding: 6px 8px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.npt-ev-table tbody td {
    padding: 7px 8px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
    color: var(--foreground);
}
.npt-ev-table tbody tr:hover { background-color: rgba(2, 132, 199, 0.05); }
.npt-ev-table tbody tr.is-selected { background-color: rgba(225, 29, 72, 0.09); }
.npt-ev-table tbody tr.is-zero { opacity: 0.45; }
.npt-dur-track {
    height: 3px;
    border-radius: 2px;
    background-color: var(--border);
    overflow: hidden;
    margin-top: 3px;
    width: 100%;
    max-width: 64px;
}
.npt-dur-fill { height: 100%; background: #e11d48; border-radius: 2px; }
.npt-pill {
    display: inline-block;
    padding: 1.5px 6px;
    border-radius: 4px;
    font-size: 9.5px;
    font-weight: 700;
    line-height: 1.4;
    white-space: nowrap;
    background-color: rgba(225, 29, 72, 0.1);
    color: #be123c;
    border: 1px solid rgba(225, 29, 72, 0.22);
}
:root[data-theme="dark"] .npt-pill { color: #fb7185; }
.npt-pill.is-sbwc {
    background-color: rgba(2, 132, 199, 0.1);
    color: #0369a1;
    border-color: rgba(2, 132, 199, 0.22);
}
:root[data-theme="dark"] .npt-pill.is-sbwc { color: #38bdf8; }
.npt-toggle-wrap {
    display: inline-flex;
    background-color: var(--background);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 2px;
    gap: 2px;
}
.npt-toggle-btn {
    padding: 6px 12px;
    min-height: 30px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    color: var(--muted-foreground);
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.14s ease;
    white-space: nowrap;
    background: none;
}
.npt-toggle-btn:hover { color: var(--foreground); }
.npt-toggle-btn.is-active {
    background-color: var(--card) !important;
    color: var(--foreground) !important;
    border-color: var(--border) !important;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}
.npt-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 30px 16px;
    text-align: center;
}
.npt-empty-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.28);
    color: #10b981;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}
.npt-excel-collapse > summary {
    cursor: pointer;
    list-style: none;
    padding: 7px 10px;
    border-radius: 7px;
    background-color: var(--background);
    border: 1px solid var(--border);
    font-size: 10.5px;
    font-weight: 700;
    color: var(--muted-foreground);
    display: flex;
    align-items: center;
    gap: 7px;
}
.npt-excel-collapse > summary:hover { color: var(--foreground); border-color: #0284c7; }
.npt-excel-collapse > summary::-webkit-details-marker { display: none; }
.npt-excel-collapse[open] > summary { margin-bottom: 8px; }
</style>

<div class="space-y-3 pb-8">
    <!-- ══════════════════════════════════════════════════════════════ -->
    <!-- HEADER RESMI: TITLE, PERIODE, EXPORT, & MODAL BUTTON -->
    <!-- ══════════════════════════════════════════════════════════════ -->
    <div class="npt-clean-card p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 mb-0.5">
                <span class="w-7 h-7 rounded-lg bg-sky-500/15 text-sky-500 flex items-center justify-center font-black text-xs">
                    <i class="fa-solid fa-file-excel"></i>
                </span>
                <div>
                    <h1 class="text-base sm:text-lg font-black tracking-tight text-[var(--foreground)]">
                        Informasi NPT Bulanan Rig BMS
                    </h1>
                    <p class="text-[11px] text-[var(--muted-foreground)]">
                        Format Buku Kerja Operasional Resmi (Rekap Seluruh Rig &amp; Lembar Per Rig)
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Navigasi Periode Bulan & Tahun -->
            <div class="inline-flex items-center gap-1 npt-sub-panel px-2 py-1">
                <a href="<?= base_url("npt/{$rigId}/{$prevBulan}/{$prevTahun}?view={$activeView}") ?>"
                    class="w-6 h-6 rounded flex items-center justify-center text-[11px] font-bold text-[var(--muted-foreground)] hover:text-[var(--foreground)] hover:bg-[var(--secondary)] transition"
                    title="Bulan Sebelumnya">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>

                <form method="GET" action="" class="flex items-center gap-1 m-0" id="periodFilterForm">
                    <input type="hidden" name="view" value="<?= esc($activeView) ?>">
                    <select name="bulan" onchange="submitPeriodChange(this.value, document.getElementById('periodTahun').value)"
                        id="periodBulan" class="npt-control-box px-2 py-0.5 text-xs font-bold cursor-pointer">
                        <?php foreach ($bulanList as $k => $namaBulan): ?>
                        <option value="<?= $k ?>" <?= $k == $bulan ? 'selected' : '' ?>>
                            <?= $namaBulan ?>
                        </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="tahun" onchange="submitPeriodChange(document.getElementById('periodBulan').value, this.value)"
                        id="periodTahun" class="npt-control-box px-2 py-0.5 text-xs font-bold font-mono cursor-pointer">
                        <?php for ($y = 2024; $y <= 2028; $y++): ?>
                        <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>>
                            <?= $y ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </form>

                <a href="<?= base_url("npt/{$rigId}/{$nextBulan}/{$nextTahun}?view={$activeView}") ?>"
                    class="w-6 h-6 rounded flex items-center justify-center text-[11px] font-bold text-[var(--muted-foreground)] hover:text-[var(--foreground)] hover:bg-[var(--secondary)] transition"
                    title="Bulan Berikutnya">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>

            <!-- Tombol Catat NPT Cepat -->
            <button type="button" onclick="openNptEventModal(<?= $rigId ?>)"
                class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-plus text-[10px]"></i>
                <span>Catat NPT</span>
            </button>

            <!-- Tombol Export Excel Resmi -->
            <a href="<?= $exportExcelUrl ?>"
                class="px-3 py-1.5 rounded-lg text-xs font-bold bg-sky-600 hover:bg-sky-500 text-white shadow-xs transition flex items-center gap-1.5"
                title="Unduh Workbook Excel Lengkap persis NPT SEPTEMBER 2026.xlsx">
                <i class="fa-solid fa-file-excel text-[10px]"></i>
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════ -->
    <!-- SWITCHER TAMPILAN ELEGAN: SUMMARY ALL RIG VS RINCIAN PER RIG -->
    <!-- ══════════════════════════════════════════════════════════════ -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div class="npt-tab-switch">
            <button type="button" onclick="switchMainView('summary')" id="tabBtnSummary"
                class="npt-switch-btn <?= $activeView === 'summary' ? 'is-active' : '' ?>">
                <i class="fa-solid fa-table-cells text-sky-500 text-[11px]"></i>
                <span>SUMMARY MONTH ALL RIG</span>
            </button>
            <button type="button" onclick="switchMainView('rig')" id="tabBtnRig"
                class="npt-switch-btn <?= $activeView === 'rig' ? 'is-active' : '' ?>">
                <i class="fa-solid fa-oil-well text-amber-500 text-[11px]"></i>
                <span>RINCIAN PER RIG (BMS 02 - 21)</span>
            </button>
        </div>

        <div class="text-[11px] text-[var(--muted-foreground)] flex items-center gap-1.5">
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            <span>Sinkronisasi otomatis dengan Daily Report &amp; Rekap Performa Bulanan</span>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════ -->
    <!-- VIEW 1: SUMMARY MONTH ALL RIG (PERSIS EXCEL) -->
    <!-- ══════════════════════════════════════════════════════════════ -->
    <div id="viewSummaryAllRig" class="space-y-3 <?= $activeView === 'summary' ? '' : 'hidden' ?>">
        <!-- 4 KPI Badges Rekapitulasi Armada (Compact) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
            <div class="npt-clean-card p-2.5 sm:p-3">
                <span class="text-[9px] font-extrabold uppercase tracking-wider text-[var(--muted-foreground)] block mb-0.5">
                    Total Downtime Armada
                </span>
                <div class="flex items-baseline gap-1">
                    <span class="text-lg sm:text-xl font-black font-mono text-[var(--foreground)]">
                        <?= number_format($fleetTotalHrs, 2) ?>
                    </span>
                    <span class="text-[10px] font-bold text-[var(--muted-foreground)]">Jam</span>
                </div>
                <span class="text-[9.5px] text-[var(--muted-foreground)] mt-0.5 block">
                    Seluruh 18 Armada Rig BMS
                </span>
            </div>

            <div class="npt-clean-card p-2.5 sm:p-3 border-l-4 !border-l-rose-500">
                <span class="text-[9px] font-extrabold uppercase tracking-wider text-rose-500 block mb-0.5">
                    Unpaid (Tanggung Jawab Rig)
                </span>
                <div class="flex items-baseline gap-1">
                    <span class="text-lg sm:text-xl font-black font-mono text-rose-500">
                        <?= number_format($fleetTotalUnpaid, 2) ?>
                    </span>
                    <span class="text-[10px] font-bold text-rose-500">Jam</span>
                </div>
                <span class="text-[9.5px] text-[var(--muted-foreground)] mt-0.5 block">
                    <?= $fleetTotalHrs > 0 ? number_format(($fleetTotalUnpaid / $fleetTotalHrs) * 100, 1) : 0 ?>% dari total downtime
                </span>
            </div>

            <div class="npt-clean-card p-2.5 sm:p-3 border-l-4 !border-l-sky-500">
                <span class="text-[9px] font-extrabold uppercase tracking-wider text-sky-500 block mb-0.5">
                    SBWC (Standby with Crew)
                </span>
                <div class="flex items-baseline gap-1">
                    <span class="text-lg sm:text-xl font-black font-mono text-sky-500">
                        <?= number_format($fleetTotalSbwc, 2) ?>
                    </span>
                    <span class="text-[10px] font-bold text-sky-500">Jam</span>
                </div>
                <span class="text-[9.5px] text-[var(--muted-foreground)] mt-0.5 block">
                    Tanggung Jawab Client &amp; Vendor
                </span>
            </div>

            <div class="npt-clean-card p-2.5 sm:p-3 border-l-4 !border-l-amber-500">
                <span class="text-[9px] font-extrabold uppercase tracking-wider text-amber-500 block mb-0.5">
                    Downtime Tertinggi Bulan Ini
                </span>
                <div class="flex items-baseline gap-1">
                    <span class="text-base sm:text-lg font-black text-amber-500 truncate">
                        <?= esc($topRigName) ?>
                    </span>
                    <span class="text-[11px] font-bold font-mono text-amber-500">
                        (<?= number_format($topRigHrs, 2) ?>j)
                    </span>
                </div>
                <span class="text-[9.5px] text-[var(--muted-foreground)] mt-0.5 block">
                    Klik baris rig untuk rincian
                </span>
            </div>
        </div>

        <!-- Tabel Rekapitulasi 18 Rig Persis Sheet SUMMARY MONTH ALL RIG -->
        <div class="npt-clean-card p-2.5 sm:p-3 space-y-2">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-1.5 border-b border-[var(--border)]">
                <div>
                    <h2 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-[var(--foreground)]">
                        <?= esc($monthData['title'] ?? "DOWN TIME RIG BMS PERIOD " . strtoupper($bulanList[$bulan] ?? '') . " {$tahun}") ?>
                    </h2>
                    <p class="text-[10px] text-[var(--muted-foreground)]">
                        Klik pada baris rig mana pun untuk membuka lembar kerja rincian rig tersebut.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    <!-- Zoom / Scale Controller Langsung di Toolbar -->
                    <div class="inline-flex items-center gap-0.5 bg-[var(--secondary)] p-0.5 rounded-lg border border-[var(--border)]">
                        <span class="text-[8.5px] uppercase px-1 text-[var(--muted-foreground)] font-extrabold flex items-center gap-1">
                            <i class="fa-solid fa-compress text-[7.5px]"></i>Skala:
                        </span>
                        <button type="button" onclick="setNptTableScale('mini')" id="btnScaleMiniSummary"
                            class="scale-btn-mini px-1.5 py-0.5 rounded text-[9px] font-bold text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition cursor-pointer"
                            title="Mode Skala Mini (88% Zoom)">
                            Mini
                        </button>
                        <button type="button" onclick="setNptTableScale('compact')" id="btnScaleCompactSummary"
                            class="scale-btn-compact px-1.5 py-0.5 rounded text-[9px] font-bold bg-[var(--card)] text-sky-500 shadow-xs border border-[var(--border)] transition cursor-pointer"
                            title="Mode Skala Kompak Standar (100% Zoom)">
                            Kompak
                        </button>
                        <button type="button" onclick="setNptTableScale('normal')" id="btnScaleNormalSummary"
                            class="scale-btn-normal px-1.5 py-0.5 rounded text-[9px] font-bold text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition cursor-pointer"
                            title="Mode Skala Diperbesar (112% Zoom)">
                            Normal
                        </button>
                    </div>

                    <input type="text" id="filterRigSummaryInput" placeholder="Cari nama rig..." data-filter-debounce="filterSummaryRowsFromInput"
                        class="npt-control-box px-2 py-0.5 text-[11px] w-28 sm:w-36 font-bold">
                    <button type="button" onclick="toggleZeroSummaryRows()" id="btnToggleZeroRows"
                        class="px-2 py-0.5 rounded-lg text-[10px] font-bold border border-[var(--border)] hover:bg-[var(--secondary)] transition cursor-pointer">
                        Semua (18)
                    </button>
                </div>
            </div>

            <!-- Tabel Excel 34 Kolom Persis Excel (Calibrated & Clean) -->
            <div class="excel-table-container">
                <table class="excel-table" id="tableSummaryMonth">
                    <thead>
                        <!-- Baris Header 1: Parent Macro Groups -->
                        <tr>
                            <th rowspan="3" class="col-sticky-1">NO</th>
                            <th rowspan="3" class="col-sticky-2">NAME RIG</th>
                            <th colspan="2" class="th-unpaid-header">UNPAID</th>
                            <th colspan="27" class="th-sbwc-header">STAND BY WITH CREW ( SBWC )</th>
                            <th rowspan="3" class="th-total min-w-[46px]">TOTAL<br>(HRS)</th>
                            <th rowspan="3" class="th-remark min-w-[125px] max-w-[190px] text-left">REMARK UNPAID</th>
                        </tr>
                        <!-- Baris Header 2: Sub-Groups & 3RD PARTY NAMA BESAR -->
                        <tr>
                            <!-- UNPAID (Cols 2, 3) -->
                            <th rowspan="2" class="th-unpaid min-w-[36px]">Repair<br>Rig</th>
                            <th rowspan="2" class="th-unpaid min-w-[34px]">Perso-<br>nel</th>

                            <!-- SBWC Langsung (Cols 4..11) -->
                            <th rowspan="2" class="th-sbwc min-w-[32px]">SWA<br>Rain</th>
                            <th rowspan="2" class="th-sbwc min-w-[32px]">Dry<br>Road</th>
                            <th rowspan="2" class="th-sbwc min-w-[30px]">Dry<br>Pad</th>
                            <th rowspan="2" class="th-sbwc min-w-[34px]">Day-<br>light</th>
                            <th rowspan="2" class="th-sbwc min-w-[32px]">CHAST</th>
                            <th rowspan="2" class="th-sbwc min-w-[32px]">CE/PE</th>
                            <th rowspan="2" class="th-sbwc min-w-[32px]">PHR<br>Well</th>
                            <th rowspan="2" class="th-sbwc min-w-[28px]">ESP</th>

                            <!-- 3RD PARTY NAMA BESAR (Cols 12..21 = Colspan 10) -->
                            <th colspan="10" class="th-tp-nama-besar">
                                <div class="inline-flex items-center justify-center gap-1">
                                    <i class="fa-solid fa-handshake text-sky-500 text-[8.5px]"></i>
                                    <span>3RD PARTY</span>
                                    <span class="text-[7.5px] px-1 py-0 rounded bg-sky-500/15 text-sky-600 font-mono font-bold">(10 VENDOR)</span>
                                </div>
                            </th>

                            <!-- SBWC Operasional Lainnya (Cols 22..31) -->
                            <th rowspan="2" class="th-sbwc min-w-[32px]">UNISAT</th>
                            <th rowspan="2" class="th-sbwc min-w-[30px]">TRANS</th>
                            <th rowspan="2" class="th-sbwc min-w-[30px]">FOAM</th>
                            <th rowspan="2" class="th-sbwc min-w-[32px]">Dec<br>LSC</th>
                            <th rowspan="2" class="th-sbwc min-w-[32px]">PEMILU</th>
                            <th rowspan="2" class="th-sbwc min-w-[28px]">OMS</th>
                            <th rowspan="2" class="th-sbwc min-w-[28px]">PCM</th>
                            <th rowspan="2" class="th-sbwc min-w-[28px]">COSL</th>
                            <th rowspan="2" class="th-sbwc min-w-[32px]">SAFARI</th>
                            <th rowspan="2" class="th-sbwc min-w-[34px]">IDUL<br>FITRI</th>
                        </tr>
                        <!-- Baris Header 3: 10 Sub-Kolom Vendor Eksklusif di Bawah 3RD PARTY -->
                        <tr>
                            <th class="th-tp-vendor min-w-[29px]">BHI</th>
                            <th class="th-tp-vendor min-w-[29px]">HLS</th>
                            <th class="th-tp-vendor min-w-[27px]">WI</th>
                            <th class="th-tp-vendor min-w-[32px]">HALCO</th>
                            <th class="th-tp-vendor min-w-[29px]">EJP</th>
                            <th class="th-tp-vendor min-w-[32px]">SCHL</th>
                            <th class="th-tp-vendor min-w-[29px]">MGA</th>
                            <th class="th-tp-vendor min-w-[29px]">SGN</th>
                            <th class="th-tp-vendor min-w-[33px]">BUKAKA</th>
                            <th class="th-tp-vendor min-w-[29px]">PESI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($monthData['rows'])): ?>
                        <?php foreach ($monthData['rows'] as $idx => $r): ?>
                        <?php
                            $rowVals = $r['vals'] ?? [];
                            $rRigCode = trim($r['rig'] ?? '');
                            $rTot = (float)($rowVals[32] ?? 0);
                            $rUnp = (float)($rowVals[2] ?? 0) + (float)($rowVals[3] ?? 0);
                            $rRem = $rowVals[33] ?? '-';
                            // Temukan rig ID yang cocok untuk link navigasi
                            $matchingRigId = $rigId;
                            foreach ($allRigs as $ar) {
                                if (trim(str_replace('#', ' ', $ar['kode'])) === $rRigCode || trim($ar['kode']) === $rRigCode) {
                                    $matchingRigId = $ar['id'];
                                    break;
                                }
                            }
                        ?>
                        <tr class="summary-rig-row cursor-pointer" onclick="selectRigView(<?= $matchingRigId ?>)"
                            data-rig-name="<?= esc(strtolower($rRigCode)) ?>" data-has-dt="<?= $rTot > 0 ? '1' : '0' ?>">
                            <td class="col-sticky-1 text-center font-mono text-[var(--muted-foreground)]">
                                <?= $r['no'] ?? ($idx + 1) ?>
                            </td>
                            <td class="col-sticky-2 text-sky-500 hover:text-sky-400 font-bold">
                                <div class="flex items-center justify-between w-full leading-none">
                                    <span><?= esc($rRigCode) ?></span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[7px] opacity-60 ml-0.5"></i>
                                </div>
                            </td>

                            <!-- UNPAID (Cols 2, 3) -->
                            <?php for ($c = 2; $c <= 3; $c++): ?>
                            <?php $val = (float)($rowVals[$c] ?? 0); ?>
                            <td class="text-right font-mono <?= $val > 0 ? 'text-rose-500 font-black bg-rose-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $val > 0 ? number_format($val, 2) : '-' ?>
                            </td>
                            <?php endfor; ?>

                            <!-- SBWC (Cols 4..31) -->
                            <?php for ($c = 4; $c <= 31; $c++): ?>
                            <?php $val = (float)($rowVals[$c] ?? 0); ?>
                            <td class="text-right font-mono <?= $val > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $val > 0 ? number_format($val, 2) : '-' ?>
                            </td>
                            <?php endfor; ?>

                            <!-- TOTAL (HRS) (Col 32) -->
                            <td class="text-right font-mono font-black text-amber-500 bg-amber-500/5">
                                <?= $rTot > 0 ? number_format($rTot, 2) : '-' ?>
                            </td>

                            <!-- REMARK UNPAID (Col 33) -->
                            <td class="text-left td-remark">
                                <?php if ($rRem && $rRem !== '-'): ?>
                                <div class="remark-bubble" onclick="openRemarkModal('<?= esc(addslashes($rRigCode)) ?>', '<?= esc($bulanList[$bulan] ?? '') ?> <?= $tahun ?>', '<?= esc(addslashes($rRem)) ?>', '<?= number_format($rTot, 2) ?> Jam (Downtime Total)')" title="Klik untuk membaca catatan lengkap">
                                    <?php if ($rUnp > 0): ?>
                                    <span class="badge-unpaid text-[7px] px-0.5 py-0 rounded font-mono font-bold shrink-0">UNPAID</span>
                                    <?php else: ?>
                                    <span class="badge-sbwc text-[7px] px-0.5 py-0 rounded font-mono font-bold shrink-0">SBWC</span>
                                    <?php endif; ?>
                                    <span class="text-[8px] text-[var(--foreground)] truncate font-medium"><?= esc($rRem) ?></span>
                                </div>
                                <?php else: ?>
                                <span class="opacity-25 font-mono text-[8px] pl-0.5">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <!-- Baris Total Persis Excel -->
                        <?php $totals = $monthData['totals'] ?? []; ?>
                        <tr class="total-row">
                            <td class="col-sticky-1 text-center font-black">TOTAL</td>
                            <td class="col-sticky-2 text-center font-black">ALL RIG</td>

                            <!-- UNPAID Totals (Cols 2, 3) -->
                            <?php for ($c = 2; $c <= 3; $c++): ?>
                            <?php $val = (float)($totals[$c] ?? 0); ?>
                            <td class="text-right font-mono font-black text-rose-500">
                                <?= number_format($val, 2) ?>
                            </td>
                            <?php endfor; ?>

                            <!-- SBWC Totals (Cols 4..31) -->
                            <?php for ($c = 4; $c <= 31; $c++): ?>
                            <?php $val = (float)($totals[$c] ?? 0); ?>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= $val > 0 ? number_format($val, 2) : '-' ?>
                            </td>
                            <?php endfor; ?>

                            <!-- GRAND TOTAL (Col 32) -->
                            <td class="text-right font-mono font-black text-amber-500">
                                <?= number_format((float)($totals[32] ?? 0), 2) ?>
                            </td>

                            <td class="text-left font-bold td-remark text-[var(--muted-foreground)] text-[8px]">
                                Total Rekapitulasi Armada
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════ -->
    <!-- VIEW 2: RINCIAN PER RIG (LEMBAR RIG PERSIS EXCEL) -->
    <!-- ══════════════════════════════════════════════════════════════ -->
    <div id="viewRigDetailSheet" class="space-y-3 <?= $activeView === 'rig' ? '' : 'hidden' ?>">
        <!-- Rig Selector (dropdown sederhana, tanpa card) -->
        <div class="flex flex-wrap items-center gap-2">
            <label for="nptRigPicker" class="text-[9px] font-extrabold uppercase tracking-wider text-[var(--muted-foreground)]">
                Pilih Lembar Rig
            </label>
            <select id="nptRigPicker"
                class="npt-control-box px-2.5 py-1.5 text-xs font-bold cursor-pointer min-w-[180px] max-w-full"
                onchange="if (this.value) location.href = this.value;">
                <?php foreach ($rigBadges as $rb): ?>
                <option value="<?= base_url("npt/{$rb['id']}/{$bulan}/{$tahun}?view=rig") ?>"
                    <?= $rb['id'] == $rigId ? 'selected' : '' ?>>
                    <?= esc($rb['clean_code']) ?> &mdash; <?= number_format($rb['total_hrs'], 1) ?> jam
                </option>
                <?php endforeach; ?>
            </select>
            <span class="ml-auto text-[10px] text-[var(--muted-foreground)] font-mono">
                Total: <strong class="text-sky-500"><?= count($rigBadges) ?> Rig</strong>
            </span>
        </div>

        <!-- Rig Sheet Header Banner & Mini Stats (Compact) -->
        <div class="npt-clean-card p-2.5 sm:p-3 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-sky-500/15 text-sky-500 flex items-center justify-center font-black text-sm">
                    <i class="fa-solid fa-oil-well"></i>
                </span>
                <div>
                    <h2 class="text-sm sm:text-base font-black text-[var(--foreground)]" id="activeRigTitle">
                        DOWN TIME RIG <?= esc(str_replace('#', ' ', $rig['kode'])) ?> PERIODE <?= strtoupper($bulanList[$bulan] ?? '') ?> <?= $tahun ?>
                    </h2>
                    <p class="text-[11px] text-[var(--muted-foreground)]">
                        Lembar Kerja Downtime Operasional &amp; Catatan Kejadian Harian
                    </p>
                </div>
            </div>

            <!-- Mini Summary Rig Ini -->
            <div class="flex flex-wrap items-center gap-1.5">
                <div class="npt-sub-panel px-3 py-1.5 text-center min-w-[62px]">
                    <span class="text-[9px] uppercase font-bold text-[var(--muted-foreground)] block leading-tight">Total NPT</span>
                    <span class="text-[13px] font-black font-mono text-amber-500 leading-tight" id="statRigTotalHrs">
                        <?= number_format($selectedRigTotalHrs, 2) ?>j
                    </span>
                </div>
                <div class="npt-sub-panel px-3 py-1.5 text-center min-w-[62px]">
                    <span class="text-[9px] uppercase font-bold text-rose-500 block leading-tight">Unpaid</span>
                    <span class="text-[13px] font-black font-mono text-rose-500 leading-tight" id="statRigUnpaidHrs">
                        <?= number_format($selectedRigUnpaid, 2) ?>j
                    </span>
                </div>
                <div class="npt-sub-panel px-3 py-1.5 text-center min-w-[62px]">
                    <span class="text-[9px] uppercase font-bold text-sky-500 block leading-tight">SBWC</span>
                    <span class="text-[13px] font-black font-mono text-sky-500 leading-tight" id="statRigSbwcHrs">
                        <?= number_format($selectedRigSbwc, 2) ?>j
                    </span>
                </div>
                <div class="npt-sub-panel px-3 py-1.5 text-center min-w-[62px]">
                    <span class="text-[9px] uppercase font-bold text-[var(--muted-foreground)] block leading-tight">Kejadian</span>
                    <span class="text-[13px] font-black font-mono text-[var(--foreground)] leading-tight" id="statRigEventsCount">
                        <?= (int)$selectedRigEventsCount ?> Hari
                    </span>
                </div>

                <button type="button" onclick="openNptEventModal(<?= $rigId ?>)"
                    class="px-3 py-2 rounded-lg text-[11.5px] font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-xs transition flex items-center gap-1.5 cursor-pointer ml-1 min-h-[34px]">
                    <i class="fa-solid fa-plus text-[9px]"></i>
                    <span>Catat NPT</span>
                </button>
            </div>
        </div>

        <!-- ═══ MINI BAR CHART HARIAN + TABEL KEJADIAN (scannable) ═══ -->
        <?php
        // Peta per tanggal: total jam + jumlah kejadian + label kategori.
        // Sumber sama dengan tabel Excel di bawah (tidak ada perhitungan baru).
        $evByDay = [];
        foreach ($rigSheetEvents as $ev) {
            $evByDay[(int)date('j', strtotime($ev['tanggal']))] = $ev;
        }
        $maxDayHrs = 0.0;
        foreach ($evByDay as $ev) {
            $maxDayHrs = max($maxDayHrs, (float)$ev['total_hrs']);
        }
        $logHarianBase = base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}");
        $labelKategori = static function (array $ev): array {
            // Ambil label kategori unik dari entries_raw; fallback ke pembagian UNPAID/SBWC.
            $labels = [];
            foreach (($ev['entries_raw'] ?? []) as $raw) {
                $nama = trim((string)($raw['nama_kategori'] ?? ''));
                if ($nama === '' && !empty($raw['third_party_id'])) {
                    $nama = trim((string)($raw['nama_tp'] ?? '')) ?: '3rd Party';
                }
                $isUnpaid = in_array((int)($raw['kategori_id'] ?? 0), [1, 2], true);
                if ($nama !== '') {
                    $labels[$nama . '|' . ($isUnpaid ? 'u' : 's')] = [$nama, $isUnpaid];
                }
            }
            if (empty($labels)) {
                if ((float)$ev['total_unpaid'] > 0) { $labels['UNPAID|u'] = ['UNPAID', true]; }
                if ((float)$ev['total_sbwc'] > 0)   { $labels['SBWC|s']  = ['SBWC', false]; }
            }
            return array_values($labels);
        };
        ?>

        <div class="npt-clean-card p-3 sm:p-3.5 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-xs font-extrabold uppercase tracking-wide text-[var(--foreground)]">
                        Peta Downtime Harian
                    </span>
                    <span class="text-[10px] text-[var(--muted-foreground)] font-mono">
                        <?= count($evByDay) ?> hari kejadian · maks <?= number_format($maxDayHrs, 1) ?> jam
                    </span>
                </div>
                <button type="button" id="btnNptFilterReset" onclick="nptResetDayFilter()"
                    class="hidden px-2.5 py-1 rounded-lg text-[10.5px] font-bold bg-rose-500/10 text-rose-500 border border-rose-500/30 hover:bg-rose-500/20 transition cursor-pointer">
                    <i class="fa-solid fa-xmark mr-1"></i>Reset Filter
                </button>
            </div>

            <!-- Bar chart 1..31: tinggi px eksplisit, skala Y tetap, anti-collapse -->
            <?php
            $trackPx = 168;                              // tinggi trek batang
            $yScale  = max(24.0, $maxDayHrs);            // skala Y minimal 24 jam
            $yTicks  = [24, 18, 12, 6, 0];               // label sumbu Y
            ?>
            <div class="relative" id="nptChartWrap">
                <div class="npt-chart-shell">
                    <!-- Sumbu Y -->
                    <div class="npt-chart-axiscol" aria-hidden="true">
                        <?php foreach ($yTicks as $tk): ?>
                            <?php if ($tk > $yScale) continue; ?>
                            <span style="top: <?= number_format(($trackPx - ($tk / $yScale) * $trackPx), 2, '.', '') ?>px;"><?= $tk ?>j</span>
                        <?php endforeach; ?>
                    </div>

                    <div class="npt-chart-body">
                        <div class="npt-chart-plot">
                            <!-- Gridline horizontal + label skala -->
                            <?php foreach ($yTicks as $tk): ?>
                                <?php if ($tk > $yScale) continue; ?>
                                <div class="npt-gridline <?= $tk === 0 ? 'is-base' : '' ?>"
                                     style="top: calc(16px + <?= number_format(($trackPx - ($tk / $yScale) * $trackPx), 2, '.', '') ?>px);"></div>
                            <?php endforeach; ?>

                            <div class="npt-chart-grid" role="group" aria-label="Grafik downtime harian">
                                <?php for ($d = 1; $d <= $daysInMonth; $d++):
                                    $ev  = $evByDay[$d] ?? null;
                                    $hrs = $ev ? (float)$ev['total_hrs'] : 0.0;
                                    $unp = $ev ? (float)$ev['total_unpaid'] : 0.0;
                                    $sbw = $ev ? (float)$ev['total_sbwc'] : 0.0;
                                    $cnt = $ev ? count($ev['entries_raw'] ?? []) : 0;
                                    if ($cnt === 0 && $ev && $hrs > 0) { $cnt = 1; }

                                    // Tinggi px langsung dari rasio jam → trek. Tidak bergantung % parent.
                                    $unpPx = $unp > 0.0001 ? max(2.0, ($unp / $yScale) * $trackPx) : 0.0;
                                    $sbwPx = $sbw > 0.0001 ? max(2.0, ($sbw / $yScale) * $trackPx) : 0.0;
                                    $hasUnp = $unpPx > 0;
                                    $hasSbw = $sbwPx > 0;

                                    $tipTxt = $ev
                                        ? sprintf('Tanggal %02d · total %s jam · UNPAID %s jam · SBWC %s jam', $d, number_format($hrs, 2), number_format($unp, 2), number_format($sbw, 2))
                                        : sprintf('Tanggal %02d · tidak ada NPT', $d);
                                ?>
                                <button type="button"
                                    class="npt-chart-col <?= $hrs > 0 ? 'has-npt' : 'is-empty' ?>"
                                    data-day="<?= $d ?>"
                                    data-hrs="<?= number_format($hrs, 2, '.', '') ?>"
                                    data-unpaid="<?= number_format($unp, 2, '.', '') ?>"
                                    data-sbwc="<?= number_format($sbw, 2, '.', '') ?>"
                                    data-cnt="<?= $cnt ?>"
                                    onclick="nptFilterDay(<?= $d ?>)"
                                    aria-label="<?= esc($tipTxt) ?>"
                                    aria-pressed="false">
                                    <?php if ($hrs > 0): ?>
                                    <span class="npt-chart-tip hidden" data-tip>
                                        <strong>Tanggal <?= sprintf('%02d', $d) ?></strong><br>
                                        Total: <strong><?= number_format($hrs, 2) ?></strong> jam<br>
                                        <span style="color:#e11d48">&#9632;</span> UNPAID: <strong><?= number_format($unp, 2) ?></strong> jam<br>
                                        <span style="color:#0284c7">&#9632;</span> SBWC: <strong><?= number_format($sbw, 2) ?></strong> jam
                                    </span>
                                    <span class="npt-chart-val"><?= $hrs >= 10 ? number_format($hrs, 0) : number_format($hrs, 1) ?></span>
                                    <?php endif; ?>
                                    <?php if (!$hasUnp && !$hasSbw): ?>
                                    <span class="npt-chart-bar is-zero" style="height: 2px;"></span>
                                    <?php else: ?>
                                        <!-- column-reverse: anak PERTAMA = paling bawah → UNPAID dulu, SBWC di atasnya -->
                                        <span class="npt-chart-stack">
                                            <?php if ($hasUnp): ?>
                                            <span class="npt-chart-bar seg-unpaid <?= $hasSbw ? 'seg-bottom' : 'seg-top seg-bottom' ?>"
                                                  style="height: <?= number_format($unpPx, 2, '.', '') ?>px;"></span>
                                            <?php endif; ?>
                                            <?php if ($hasSbw): ?>
                                            <span class="npt-chart-bar seg-sbwc <?= $hasUnp ? 'seg-top' : 'seg-top seg-bottom' ?>"
                                                  style="height: <?= number_format($sbwPx, 2, '.', '') ?>px;"></span>
                                            <?php endif; ?>
                                        </span>
                                    <?php endif; ?>
                                </button>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <!-- Label tanggal, sejajar kolom -->
                        <div class="npt-chart-days" aria-hidden="true">
                            <?php for ($d = 1; $d <= $daysInMonth; $d++):
                                $hasNpt = isset($evByDay[$d]) && (float)$evByDay[$d]['total_hrs'] > 0;
                            ?>
                            <span class="npt-chart-dayslot <?= $hasNpt ? 'has-npt' : '' ?>" data-day-label="<?= $d ?>">
                                <span class="npt-chart-day"><?= sprintf('%02d', $d) ?></span>
                            </span>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[9.5px] text-[var(--muted-foreground)] pt-1.5 border-t border-[var(--border)]">
                <span class="flex items-center gap-1.5">
                    <span class="inline-block w-2.5 h-2.5 rounded-sm" style="background:#e11d48"></span>
                    UNPAID
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="inline-block w-2.5 h-2.5 rounded-sm" style="background:#0284c7"></span>
                    SBWC
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="inline-block w-2.5 h-2.5 rounded-sm" style="background:var(--border)"></span>
                    Operasi normal (0 jam)
                </span>
                <span class="ml-auto">Klik batang tanggal untuk menyorot baris tabel</span>
            </div>
        </div>

        <!-- ═══ TABEL KEJADIAN NPT ═══ -->
        <div class="npt-clean-card p-3 sm:p-3.5 space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-xs font-extrabold uppercase tracking-wide text-[var(--foreground)]">
                        Kejadian NPT
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-[9.5px] font-mono bg-rose-500/10 text-rose-500 font-bold" id="badgeKejadianCount">
                        <?= count($rigSheetEvents) ?> hari
                    </span>
                </div>

                <div class="npt-toggle-wrap" role="group" aria-label="Filter hari">
                    <button type="button" id="btnNptOnlyActive" onclick="nptSetDayMode('active')"
                        class="npt-toggle-btn is-active" aria-pressed="true">Hanya Ada NPT</button>
                    <button type="button" id="btnNptAllDays" onclick="nptSetDayMode('all')"
                        class="npt-toggle-btn" aria-pressed="false">Semua Hari (1–<?= $daysInMonth ?>)</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="npt-ev-table" id="tableNptEvents">
                    <thead>
                        <tr>
                            <th style="width:56px">Tanggal</th>
                            <th class="hidden sm:table-cell">Lokasi / Well</th>
                            <th style="width:112px">Durasi</th>
                            <th>Kategori</th>
                            <th class="hidden md:table-cell text-right" style="width:74px">Unpaid</th>
                            <th class="hidden md:table-cell text-right" style="width:74px">SBWC</th>
                            <th style="width:88px" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="nptEventsBody">
                        <?php
                        // Hari tanpa kejadian, dipakai tombol "Semua Hari" (dirender di server, JS hanya toggle).
                        $emptyDayRow = static function (int $d) use ($bulan, $tahun, $logHarianBase): string {
                            $label = date('d-M-Y', strtotime(sprintf('%04d-%02d-%02d', $tahun, $bulan, $d)));
                            return '<tr class="npt-row-empty is-zero" data-day="' . $d . '" data-empty="1" hidden>'
                                . '<td class="font-mono font-bold">' . $label . '</td>'
                                . '<td class="hidden sm:table-cell text-[var(--muted-foreground)]">—</td>'
                                . '<td class="font-mono text-[var(--muted-foreground)]">0,00</td>'
                                . '<td><span class="text-[var(--muted-foreground)] text-[10.5px]">Operasi normal</span></td>'
                                . '<td class="hidden md:table-cell text-right font-mono text-[var(--muted-foreground)]">—</td>'
                                . '<td class="hidden md:table-cell text-right font-mono text-[var(--muted-foreground)]">—</td>'
                                . '<td class="text-right"><a href="' . esc($logHarianBase) . '?tanggal=' . sprintf('%04d-%02d-%02d', $tahun, $bulan, $d) . '" class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[10px] font-bold bg-[var(--secondary)] text-[var(--muted-foreground)] hover:text-[var(--foreground)] border border-[var(--border)] transition">Buka Log <i class="fa-solid fa-arrow-right text-[8px]"></i></a></td>'
                                . '</tr>';
                        };
                        ?>

                        <?php if (!empty($rigSheetEvents)): ?>
                            <?php foreach ($rigSheetEvents as $ev):
                                $dNum    = (int)date('j', strtotime($ev['tanggal']));
                                $hrs     = (float)$ev['total_hrs'];
                                $cnt     = count($ev['entries_raw'] ?? []);
                                $pct     = max(0, min(100, ($hrs / 24) * 100));
                                $tags    = $labelKategori($ev);
                                $isUnpaid= (float)$ev['total_unpaid'] > 0;
                            ?>
                            <tr data-day="<?= $dNum ?>" data-empty="0">
                                <td class="font-mono font-bold whitespace-nowrap"><?= esc($ev['tanggal_formatted']) ?></td>
                                <td class="hidden sm:table-cell max-w-[190px] truncate" title="<?= esc($ev['nama_lokasi']) ?>">
                                    <?= esc($ev['nama_lokasi']) ?>
                                </td>
                                <td>
                                    <span class="font-mono font-black <?= $isUnpaid ? 'text-rose-500' : 'text-sky-500' ?>"><?= number_format($hrs, 2) ?></span>
                                    <span class="text-[9.5px] text-[var(--muted-foreground)] font-mono ml-0.5">j</span>
                                    <div class="npt-dur-track">
                                        <div class="npt-dur-fill" style="width: <?= number_format($pct, 1, '.', '') ?>%"></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-1">
                                        <?php if (!empty($tags)): ?>
                                            <?php foreach (array_slice($tags, 0, 3) as $tp): ?>
                                            <span class="npt-pill <?= $tp[1] ? '' : 'is-sbwc' ?>"><?= esc($tp[0]) ?></span>
                                            <?php endforeach; ?>
                                            <?php if (count($tags) > 3): ?>
                                            <span class="text-[9.5px] text-[var(--muted-foreground)] font-mono">+<?= count($tags) - 3 ?></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="npt-pill <?= $isUnpaid ? '' : 'is-sbwc' ?>"><?= $isUnpaid ? 'UNPAID' : 'SBWC' ?></span>
                                        <?php endif; ?>
                                        <?php if ($cnt > 1): ?>
                                        <span class="text-[9.5px] text-[var(--muted-foreground)] font-mono">×<?= $cnt ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="hidden md:table-cell text-right font-mono <?= (float)$ev['total_unpaid'] > 0 ? 'text-rose-500 font-bold' : 'text-[var(--muted-foreground)]' ?>">
                                    <?= (float)$ev['total_unpaid'] > 0 ? number_format((float)$ev['total_unpaid'], 2) : '—' ?>
                                </td>
                                <td class="hidden md:table-cell text-right font-mono <?= (float)$ev['total_sbwc'] > 0 ? 'text-sky-500 font-bold' : 'text-[var(--muted-foreground)]' ?>">
                                    <?= (float)$ev['total_sbwc'] > 0 ? number_format((float)$ev['total_sbwc'], 2) : '—' ?>
                                </td>
                                <td class="text-right">
                                    <a href="<?= esc($logHarianBase) ?>?tanggal=<?= esc($ev['tanggal']) ?>"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10.5px] font-bold bg-sky-600 hover:bg-sky-500 text-white transition">
                                        Buka Log <i class="fa-solid fa-arrow-right text-[8px]"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr id="nptEventsEmpty">
                                <td colspan="7" class="!p-0">
                                    <div class="npt-empty-state">
                                        <span class="npt-empty-icon"><i class="fa-solid fa-check"></i></span>
                                        <p class="text-[12.5px] font-bold text-[var(--foreground)]">Operasi Lancar — Tidak ada kejadian NPT tercatat pada bulan ini</p>
                                        <p class="text-[10.5px] text-[var(--muted-foreground)] max-w-sm">Seluruh armada rig beroperasi penuh. Downtime tercatat 0 jam untuk periode ini.</p>
                                        <button type="button" onclick="openNptEventModal(<?= $rigId ?>)"
                                            class="mt-1 px-3 py-1.5 rounded-lg text-[11px] font-bold bg-emerald-600 hover:bg-emerald-500 text-white transition">
                                            <i class="fa-solid fa-plus text-[9px] mr-1"></i>Catat NPT untuk Rig Ini
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php if (!empty($rigSheetEvents)): ?>
                            <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
                                <?= isset($evByDay[$d]) ? '' : $emptyDayRow($d) ?>
                            <?php endfor; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Lembar Individual Rig Persis Sheet BMS 02..BMS 21 di Excel -->
        <details class="npt-excel-collapse npt-clean-card p-2.5 sm:p-3">
            <summary>
                <i class="fa-solid fa-table-list"></i>
                <span>Lembar Kerja Excel Lengkap (18 Kolom)</span>
                <span class="ml-auto text-[9.5px] font-mono font-normal"><?= count($rigSheetEvents) ?> baris</span>
                <i class="fa-solid fa-chevron-down text-[9px]"></i>
            </summary>
        <div class="space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-1.5 border-b border-[var(--border)]">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-extrabold uppercase text-[var(--foreground)]">
                        Rincian Downtime Per Hari Operasi
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-[9.5px] font-mono bg-sky-500/10 text-sky-500 font-bold" id="badgeEventsCount">
                        <?= count($rigSheetEvents) ?> Baris Kejadian
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <!-- Zoom / Scale Controller Langsung di Toolbar Rig -->
                    <div class="inline-flex items-center gap-0.5 bg-[var(--secondary)] p-0.5 rounded-lg border border-[var(--border)]">
                        <span class="text-[8.5px] uppercase px-1 text-[var(--muted-foreground)] font-extrabold flex items-center gap-1">
                            <i class="fa-solid fa-compress text-[7.5px]"></i>Skala:
                        </span>
                        <button type="button" onclick="setNptTableScale('mini')" id="btnScaleMiniRig"
                            class="scale-btn-mini px-1.5 py-0.5 rounded text-[9px] font-bold text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition cursor-pointer"
                            title="Mode Skala Mini (88% Zoom)">
                            Mini
                        </button>
                        <button type="button" onclick="setNptTableScale('compact')" id="btnScaleCompactRig"
                            class="scale-btn-compact px-1.5 py-0.5 rounded text-[9px] font-bold bg-[var(--card)] text-sky-500 shadow-xs border border-[var(--border)] transition cursor-pointer"
                            title="Mode Skala Kompak Standar (100% Zoom)">
                            Kompak
                        </button>
                        <button type="button" onclick="setNptTableScale('normal')" id="btnScaleNormalRig"
                            class="scale-btn-normal px-1.5 py-0.5 rounded text-[9px] font-bold text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition cursor-pointer"
                            title="Mode Skala Diperbesar (112% Zoom)">
                            Normal
                        </button>
                    </div>

                    <span class="text-[10px] text-[var(--muted-foreground)] hidden sm:inline">
                        Format sheet persis Excel: No, Lokasi/Well, Tanggal, Unpaid, SBWC, Total &amp; Remark
                    </span>
                </div>
            </div>

            <div class="excel-table-container">
                <table class="excel-table" id="tableRigDetail">
                    <thead>
                        <!-- Baris Header 1 -->
                        <tr>
                            <th rowspan="2" class="col-sticky-1">NO</th>
                            <th rowspan="2" class="col-sticky-2 text-left">NAME LOCATION</th>
                            <th rowspan="2" class="min-w-[52px] text-center">DATE</th>
                            <th colspan="1" class="th-unpaid-header min-w-[36px]">UNPAID</th>
                            <th colspan="11" class="th-sbwc-header">STAND BY WITH CREW ( SBWC )</th>
                            <th rowspan="2" class="th-total min-w-[46px]">TOTAL<br>(HRS)</th>
                            <th rowspan="2" class="th-remark min-w-[125px] max-w-[190px] text-left">REMARK</th>
                            <th rowspan="2" class="w-6 min-w-[26px] text-center">AKSI</th>
                        </tr>
                        <!-- Baris Header 2 -->
                        <tr>
                            <th class="th-unpaid text-[8.5px]">Rep/Pers</th>
                            <th class="th-sbwc min-w-[32px]">SWA<br>Rain</th>
                            <th class="th-sbwc min-w-[32px]">Dry<br>Road</th>
                            <th class="th-sbwc min-w-[30px]">Dry<br>Pad</th>
                            <th class="th-sbwc min-w-[34px]">Day-<br>light</th>
                            <th class="th-sbwc min-w-[32px]">Perfo</th>
                            <th class="th-sbwc min-w-[32px]">PHR<br>Well</th>
                            <th class="th-tp-nama-besar !py-0.5 text-[8.5px] min-w-[46px]">
                                <i class="fa-solid fa-handshake mr-0.5"></i>3RD
                            </th>
                            <th class="th-sbwc min-w-[30px]">TRANS</th>
                            <th class="th-sbwc min-w-[30px]">FOAM</th>
                            <th class="th-sbwc min-w-[32px]">CE/PE</th>
                            <th class="th-sbwc min-w-[34px]">Idul<br>Fitri</th>
                        </tr>
                    </thead>
                    <tbody id="rigSheetBody">
                        <?php if (!empty($rigSheetEvents)): ?>
                        <?php foreach ($rigSheetEvents as $ev): ?>
                        <tr>
                            <td class="col-sticky-1 text-center font-mono text-[var(--muted-foreground)]">
                                <?= $ev['no'] ?>
                            </td>
                            <td class="col-sticky-2 font-bold text-[var(--foreground)] truncate max-w-[65px]" title="<?= esc($ev['nama_lokasi']) ?>">
                                <?= esc($ev['nama_lokasi']) ?>
                            </td>
                            <td class="text-center font-mono text-[var(--foreground)]">
                                <?= esc($ev['tanggal_formatted']) ?>
                            </td>
                            <!-- UNPAID -->
                            <td class="text-right font-mono <?= $ev['total_unpaid'] > 0 ? 'text-rose-500 font-black bg-rose-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['total_unpaid'] > 0 ? number_format($ev['total_unpaid'], 2) : '-' ?>
                            </td>
                            <!-- SBWC Breakdowns -->
                            <td class="text-right font-mono <?= $ev['sbwc_rain'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_rain'] > 0 ? number_format($ev['sbwc_rain'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_road'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_road'] > 0 ? number_format($ev['sbwc_road'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_pad'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_pad'] > 0 ? number_format($ev['sbwc_pad'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_daylight'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_daylight'] > 0 ? number_format($ev['sbwc_daylight'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_perfo'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_perfo'] > 0 ? number_format($ev['sbwc_perfo'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_phr'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_phr'] > 0 ? number_format($ev['sbwc_phr'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_tp_sum'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_tp_sum'] > 0 ? number_format($ev['sbwc_tp_sum'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_trans'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_trans'] > 0 ? number_format($ev['sbwc_trans'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_foam'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_foam'] > 0 ? number_format($ev['sbwc_foam'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_cepe'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_cepe'] > 0 ? number_format($ev['sbwc_cepe'], 2) : '-' ?>
                            </td>
                            <td class="text-right font-mono <?= $ev['sbwc_idul'] > 0 ? 'text-sky-500 font-bold bg-sky-500/5' : 'text-[var(--muted-foreground)] opacity-35' ?>">
                                <?= $ev['sbwc_idul'] > 0 ? number_format($ev['sbwc_idul'], 2) : '-' ?>
                            </td>
                            <!-- TOTAL (HRS) -->
                            <td class="text-right font-mono font-black text-amber-500 bg-amber-500/5">
                                <?= number_format($ev['total_hrs'], 2) ?>
                            </td>
                            <!-- REMARK (ANTI KELUAR GARIS & COMPACT PILL) -->
                            <td class="text-left td-remark">
                                <?php if (!empty($ev['remark_str']) && $ev['remark_str'] !== '-'): ?>
                                <div class="remark-bubble" onclick="openRemarkModal('<?= esc(addslashes(str_replace('#', ' ', $rig['kode']))) ?>', '<?= esc($ev['tanggal_formatted']) ?>', '<?= esc(addslashes($ev['remark_str'])) ?>', '<?= number_format($ev['total_hrs'], 2) ?> Jam (<?= esc(addslashes($ev['nama_lokasi'])) ?>)')" title="Klik untuk membaca catatan lengkap">
                                    <?php if ($ev['total_unpaid'] > 0): ?>
                                    <span class="badge-unpaid text-[7px] px-0.5 py-0 rounded font-mono font-bold shrink-0">UNPAID</span>
                                    <?php else: ?>
                                    <span class="badge-sbwc text-[7px] px-0.5 py-0 rounded font-mono font-bold shrink-0">SBWC</span>
                                    <?php endif; ?>
                                    <span class="text-[8px] text-[var(--foreground)] truncate font-medium"><?= esc($ev['remark_str']) ?></span>
                                </div>
                                <?php else: ?>
                                <span class="opacity-25 font-mono text-[8px] pl-0.5">-</span>
                                <?php endif; ?>
                            </td>
                            <!-- AKSI -->
                            <td class="text-center">
                                <button type="button" onclick='populateEditNptModal(<?= json_encode($ev, JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= $rigId ?>)'
                                    class="w-4.5 h-4.5 rounded flex items-center justify-center text-sky-500 hover:bg-sky-500/10 transition cursor-pointer mx-auto"
                                    title="Edit kejadian tanggal ini">
                                    <i class="fa-solid fa-pen text-[8px]"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="18" class="text-center py-6 text-[var(--muted-foreground)]">
                                <div class="flex flex-col items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-shield-check text-xl text-emerald-500 opacity-80"></i>
                                    <p class="font-bold text-xs">Tidak ada catatan downtime pada periode ini</p>
                                    <p class="text-[10px] opacity-70">Operasi normal berjalan penuh atau downtime tercatat 0 jam.</p>
                                    <button type="button" onclick="openNptEventModal(<?= $rigId ?>)"
                                        class="mt-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-sky-600 text-white">
                                        + Catat NPT untuk Rig Ini
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="3" class="col-sticky-1 text-center font-black">
                                TOTAL DOWNTIME <?= esc(str_replace('#', ' ', $rig['kode'])) ?>
                            </td>
                            <td class="text-right font-mono font-black text-rose-500">
                                <?= number_format($selectedRigUnpaid, 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_rain')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_road')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_pad')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_daylight')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_perfo')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_phr')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_tp_sum')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_trans')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_foam')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_cepe')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-sky-500">
                                <?= number_format(array_sum(array_column($rigSheetEvents, 'sbwc_idul')), 2) ?>
                            </td>
                            <td class="text-right font-mono font-black text-amber-500">
                                <?= number_format($selectedRigTotalHrs, 2) ?>
                            </td>
                            <td colspan="2" class="text-left font-bold td-remark text-[var(--muted-foreground)] text-[8px]">
                                Total Jam Operasi Rig
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        </details>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>


<!-- ══════════════════════════════════════════════════════════════ -->
<!-- MODAL CATAT NPT CEPAT (MINIMALIS & EFEKTIF) -->
<!-- ══════════════════════════════════════════════════════════════ -->
<div id="modalNptEvent" class="npt-modal-backdrop" onclick="if(event.target===this) closeNptEventModal()">
    <div class="npt-modal-box p-5" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-[var(--border)] mb-4">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-sky-500/15 text-sky-500 font-black flex items-center justify-center text-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>
                <div>
                    <h3 class="text-sm font-black text-[var(--foreground)]" id="modalNptTitle">Catat Downtime NPT</h3>
                    <p class="text-[11px] text-[var(--muted-foreground)]">Input kejadian downtime harian rig</p>
                </div>
            </div>
            <button type="button" onclick="closeNptEventModal()" class="w-7 h-7 rounded-lg flex items-center justify-center text-xs text-[var(--muted-foreground)] hover:bg-[var(--secondary)] cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?= base_url('npt/simpan-event') ?>" id="formNptEvent">
            <?= csrf_field() ?>
            <input type="hidden" name="view" value="<?= esc($activeView) ?>">

            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-[var(--foreground)] mb-1">
                            Pilih Rig <span class="text-rose-500">*</span>
                        </label>
                        <select name="rig_id" id="nptRigSelect" required class="npt-control-box w-full px-2.5 py-2 text-xs font-bold cursor-pointer">
                            <?php foreach ($allRigs as $ar): ?>
                            <option value="<?= $ar['id'] ?>" <?= $ar['id'] == $rigId ? 'selected' : '' ?>>
                                <?= esc(str_replace('#', ' ', $ar['kode'])) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[var(--foreground)] mb-1">
                            Tanggal <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="tanggal" id="nptTanggalInput" required
                            value="<?= sprintf('%04d-%02d-%02d', $tahun, $bulan, min((int)date('d'), cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun))) ?>"
                            min="<?= sprintf('%04d-%02d-01', $tahun, $bulan) ?>"
                            max="<?= sprintf('%04d-%02d-%02d', $tahun, $bulan, cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun)) ?>"
                            class="npt-control-box w-full px-2.5 py-2 text-xs font-mono font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[var(--foreground)] mb-1">
                        Lokasi / Sumur
                    </label>
                    <select name="lokasi_id" id="nptLokasiSelect" class="npt-control-box w-full px-2.5 py-2 text-xs font-bold cursor-pointer">
                        <option value="">-- Lokasi Otomatis dari Daily Report --</option>
                        <?php if (!empty($lokasiList)): ?>
                        <?php foreach ($lokasiList as $lok): ?>
                        <option value="<?= $lok['id'] ?>"><?= esc($lok['nama_lokasi']) ?></option>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-[var(--foreground)] mb-1">
                            Kategori Downtime <span class="text-rose-500">*</span>
                        </label>
                        <select name="kategori_id" id="nptKategoriSelect" required onchange="onNptKategoriChange(this.value)"
                            class="npt-control-box w-full px-2.5 py-2 text-xs font-bold cursor-pointer">
                            <?php foreach ($kategoriList as $kat): ?>
                            <option value="<?= $kat['id'] ?>">
                                [<?= strtoupper($kat['tipe']) ?>] <?= esc($kat['nama']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[var(--foreground)] mb-1">
                            Durasi Jam <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" step="0.25" min="0" max="24" name="jam" id="nptJamInput" required value="1"
                            class="npt-control-box w-full px-2.5 py-2 text-xs font-mono font-bold text-right">
                    </div>
                </div>

                <div id="tpCompanyWrapper" class="hidden">
                    <label class="block text-xs font-bold text-sky-500 mb-1">
                        Vendor 3rd Party
                    </label>
                    <select name="third_party_id" id="nptThirdPartySelect" class="npt-control-box w-full px-2.5 py-2 text-xs font-bold cursor-pointer">
                        <option value="">-- Pilih Vendor Spesifik --</option>
                        <?php foreach ($thirdParties as $tp): ?>
                        <option value="<?= $tp['id'] ?>"><?= esc($tp['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[var(--foreground)] mb-1">
                        Keterangan / Remark
                    </label>
                    <textarea name="remark" id="nptRemarkInput" rows="2" placeholder="Catat penyebab downtime atau problem mesin..."
                        class="npt-control-box w-full p-2.5 text-xs"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-4 mt-4 border-t border-[var(--border)]">
                <button type="button" onclick="closeNptEventModal()" class="px-3.5 py-2 rounded-xl text-xs font-bold border border-[var(--border)] hover:bg-[var(--secondary)] transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-sky-600 hover:bg-sky-500 text-white shadow-sm transition flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Catatan NPT</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════ -->
<!-- MODAL DETAIL CATATAN / REMARK LENGKAP (ANTI KELUAR GARIS) -->
<!-- ══════════════════════════════════════════════════════════════ -->
<div id="modalRemarkDetail" class="npt-modal-backdrop" onclick="if(event.target===this) closeRemarkModal()">
    <div class="npt-modal-box p-5 max-w-lg" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-[var(--border)] mb-4">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-sky-500/15 text-sky-500 font-black flex items-center justify-center text-sm">
                    <i class="fa-solid fa-note-sticky"></i>
                </span>
                <div>
                    <h3 class="text-sm font-black text-[var(--foreground)]" id="modalRemarkRigTitle">Catatan Downtime Rig</h3>
                    <p class="text-[11px] text-[var(--muted-foreground)]" id="modalRemarkPeriodSubtitle">Periode / Tanggal</p>
                </div>
            </div>
            <button type="button" onclick="closeRemarkModal()" class="w-7 h-7 rounded-lg flex items-center justify-center text-xs text-[var(--muted-foreground)] hover:bg-[var(--secondary)] cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="space-y-3">
            <div class="npt-sub-panel p-3 flex items-center justify-between">
                <div>
                    <span class="text-[10px] uppercase font-bold text-[var(--muted-foreground)] block">Durasi Downtime</span>
                    <span class="text-xs font-black font-mono text-amber-500" id="modalRemarkDuration">-</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] uppercase font-bold text-[var(--muted-foreground)] block">Status Integritas</span>
                    <span class="text-xs font-bold text-emerald-500"><i class="fa-solid fa-circle-check mr-1 text-[10px]"></i>Tersinkronisasi Presisi</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[var(--foreground)] mb-1.5">
                    Isi Catatan / Narrative Lengkap:
                </label>
                <div id="modalRemarkContent" class="npt-control-box p-3.5 text-xs text-[var(--foreground)] leading-relaxed whitespace-pre-wrap break-words select-all font-sans bg-[var(--card)] border border-[var(--border)] rounded-lg">
                    -
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-4 mt-4 border-t border-[var(--border)]">
            <button type="button" onclick="copyRemarkText()" id="btnCopyRemark"
                class="px-3 py-1.5 rounded-xl text-xs font-bold border border-[var(--border)] hover:bg-[var(--secondary)] transition flex items-center gap-1.5 cursor-pointer">
                <i class="fa-regular fa-copy"></i>
                <span id="labelCopyRemark">Salin Teks</span>
            </button>
            <button type="button" onclick="closeRemarkModal()"
                class="px-4 py-2 rounded-xl text-xs font-bold bg-sky-600 hover:bg-sky-500 text-white shadow-sm transition cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const currentBulan = <?= $bulan ?>;
    const currentTahun = <?= $tahun ?>;
    let activeRigId    = <?= $rigId ?>;
    let currentView    = '<?= $activeView ?>';

    // ═══ Filter hari tabel kejadian NPT (murni tampilan, data dari server) ═══
    let nptDayMode = 'active';
    let nptDayFilter = null;

    function nptRows() {
        const body = document.getElementById('nptEventsBody');
        return body ? Array.from(body.querySelectorAll('tr[data-day]')) : [];
    }

    function nptApplyDayVisibility() {
        let visible = 0;
        nptRows().forEach(tr => {
            const day = parseInt(tr.dataset.day, 10);
            const isEmpty = tr.dataset.empty === '1';
            let show;
            if (nptDayFilter !== null) {
                show = day === nptDayFilter;
            } else if (nptDayMode === 'all') {
                show = true;
            } else {
                show = !isEmpty;
            }
            tr.hidden = !show;
            tr.classList.toggle('is-selected', show && nptDayFilter !== null);
            if (show) visible++;
        });

        const badge = document.getElementById('badgeKejadianCount');
        if (badge) badge.textContent = visible + ' hari';

        const reset = document.getElementById('btnNptFilterReset');
        if (reset) reset.classList.toggle('hidden', nptDayFilter === null);

        // Sorot / redupkan batang chart mengikuti pilihan
        document.querySelectorAll('.npt-chart-col').forEach(col => {
            const day = parseInt(col.dataset.day, 10);
            col.classList.toggle('is-selected', nptDayFilter === day);
            col.classList.toggle('is-dimmed', nptDayFilter !== null && nptDayFilter !== day);
            col.setAttribute('aria-pressed', nptDayFilter === day ? 'true' : 'false');
        });

        // Label tanggal ada di baris terpisah; samakan sorotannya.
        document.querySelectorAll('.npt-chart-dayslot').forEach(slot => {
            const day = parseInt(slot.dataset.dayLabel, 10);
            slot.classList.toggle('is-selected', nptDayFilter === day);
        });
    }

    function nptFilterDay(day) {
        nptDayFilter = (nptDayFilter === day) ? null : day;
        nptApplyDayVisibility();
    }

    function nptResetDayFilter() {
        nptDayFilter = null;
        nptApplyDayVisibility();
    }

    function nptSetDayMode(mode) {
        nptDayMode = mode;
        nptDayFilter = null;
        const btnActive = document.getElementById('btnNptOnlyActive');
        const btnAll    = document.getElementById('btnNptAllDays');
        if (btnActive) {
            btnActive.classList.toggle('is-active', mode === 'active');
            btnActive.setAttribute('aria-pressed', mode === 'active' ? 'true' : 'false');
        }
        if (btnAll) {
            btnAll.classList.toggle('is-active', mode === 'all');
            btnAll.setAttribute('aria-pressed', mode === 'all' ? 'true' : 'false');
        }
        nptApplyDayVisibility();
    }

    // Tooltip chart: tampil saat hover/focus pada batang yang punya NPT.
    (function initNptChartTooltip() {
        const wrap = document.getElementById('nptChartWrap');
        if (!wrap) return;

        const show = (col) => {
            wrap.querySelectorAll('[data-tip]').forEach(t => t.classList.add('hidden'));
            const tip = col.querySelector('[data-tip]');
            if (tip) tip.classList.remove('hidden');
        };
        const hide = () => wrap.querySelectorAll('[data-tip]').forEach(t => t.classList.add('hidden'));

        wrap.addEventListener('mouseover', (e) => {
            const col = e.target.closest('.npt-chart-col');
            if (col) show(col);
        });
        wrap.addEventListener('mouseout', (e) => {
            if (e.target.closest('.npt-chart-col')) hide();
        });
        wrap.addEventListener('focusin', (e) => {
            const col = e.target.closest('.npt-chart-col');
            if (col) show(col);
        });
        wrap.addEventListener('focusout', hide);
    })();

    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('nptEventsBody')) nptApplyDayVisibility();
    });

    function submitPeriodChange(b, y) {
        window.location.href = `<?= base_url('npt') ?>/${activeRigId}/${b}/${y}?view=${currentView}`;
    }

    function switchMainView(mode) {
        currentView = mode;
        const viewSummary = document.getElementById('viewSummaryAllRig');
        const viewRig     = document.getElementById('viewRigDetailSheet');
        const btnSummary  = document.getElementById('tabBtnSummary');
        const btnRig      = document.getElementById('tabBtnRig');

        if (mode === 'summary') {
            viewSummary.classList.remove('hidden');
            viewRig.classList.add('hidden');
            btnSummary.classList.add('is-active');
            btnRig.classList.remove('is-active');
        } else {
            viewSummary.classList.add('hidden');
            viewRig.classList.remove('hidden');
            btnSummary.classList.remove('is-active');
            btnRig.classList.add('is-active');
        }

        // Perbarui URL tanpa reload penuh
        const newUrl = `<?= base_url('npt') ?>/${activeRigId}/${currentBulan}/${currentTahun}?view=${mode}`;
        window.history.replaceState({ path: newUrl }, '', newUrl);
    }

    function selectRigView(rId) {
        window.location.href = `<?= base_url('npt') ?>/${rId}/${currentBulan}/${currentTahun}?view=rig`;
    }

    function filterSummaryRows(keyword) {
        keyword = (keyword || '').toLowerCase().trim();
        const rows = document.querySelectorAll('.summary-rig-row');
        rows.forEach(r => {
            const name = r.getAttribute('data-rig-name') || '';
            if (!keyword || name.includes(keyword)) {
                r.style.display = '';
            } else {
                r.style.display = 'none';
            }
        });
    }

    // Dipanggil simor-utils.js (data-filter-debounce) — ambil nilai dari input sendiri.
    function filterSummaryRowsFromInput() {
        filterSummaryRows(document.getElementById('filterRigSummaryInput')?.value || '');
    }

    let isOnlyPositiveDt = false;
    function toggleZeroSummaryRows() {
        isOnlyPositiveDt = !isOnlyPositiveDt;
        const btn = document.getElementById('btnToggleZeroRows');
        const rows = document.querySelectorAll('.summary-rig-row');
        if (isOnlyPositiveDt) {
            btn.textContent = 'Hanya Yang Mengalami NPT';
            btn.className = 'px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-500/15 border border-amber-500/30 text-amber-500 transition cursor-pointer';
            rows.forEach(r => {
                const hasDt = r.getAttribute('data-has-dt') === '1';
                r.style.display = hasDt ? '' : 'none';
            });
        } else {
            btn.textContent = 'Semua Rig (18)';
            btn.className = 'px-2.5 py-1 rounded-lg text-[11px] font-bold border border-[var(--border)] hover:bg-[var(--secondary)] transition cursor-pointer';
            rows.forEach(r => r.style.display = '');
        }
    }

    // ═══ Kunci Scroll Halaman Saat Modal Terbuka (Fokus Penuh di Tengah) ═══
    function lockPageScroll(locked) {
        if (locked) {
            document.documentElement.style.overflow = 'hidden';
            document.body.style.overflow = 'hidden';
            const mc = document.getElementById('main-content');
            if (mc) mc.style.overflow = 'hidden';
        } else {
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
            const mc = document.getElementById('main-content');
            if (mc) mc.style.overflow = '';
        }
    }

    function openNptEventModal(rigIdToSelect) {
        const modal = document.getElementById('modalNptEvent');
        if (rigIdToSelect) {
            const sel = document.getElementById('nptRigSelect');
            if (sel) sel.value = String(rigIdToSelect);
        }
        if (modal) {
            modal.classList.add('is-open');
            lockPageScroll(true);
        }
    }

    function closeNptEventModal() {
        const modal = document.getElementById('modalNptEvent');
        if (modal) {
            modal.classList.remove('is-open');
            lockPageScroll(false);
        }
    }

    function onNptKategoriChange(katId) {
        const wrapper = document.getElementById('tpCompanyWrapper');
        if (!wrapper) return;
        // Kategori ID 10 = 3rd Party
        if (parseInt(katId, 10) === 10) {
            wrapper.classList.remove('hidden');
        } else {
            wrapper.classList.add('hidden');
        }
    }

    function populateEditNptModal(ev, rigId) {
        openNptEventModal(rigId);
        document.getElementById('nptTanggalInput').value = ev.tanggal;
        document.getElementById('nptJamInput').value = ev.total_hrs;
        document.getElementById('nptRemarkInput').value = ev.remark_str !== '-' ? ev.remark_str : '';

        // Deteksi kategori dominan
        if (ev.total_unpaid > 0) {
            document.getElementById('nptKategoriSelect').value = '1';
        } else if (ev.sbwc_rain > 0) {
            document.getElementById('nptKategoriSelect').value = '3';
        } else if (ev.sbwc_daylight > 0) {
            document.getElementById('nptKategoriSelect').value = '6';
        } else if (ev.sbwc_tp_sum > 0) {
            document.getElementById('nptKategoriSelect').value = '10';
            onNptKategoriChange('10');
        }
    }

    function openRemarkModal(rigName, dateOrPeriod, fullText, durationInfo) {
        document.getElementById('modalRemarkRigTitle').textContent = `Catatan Downtime: ${rigName}`;
        document.getElementById('modalRemarkPeriodSubtitle').textContent = `Periode / Tanggal: ${dateOrPeriod}`;
        document.getElementById('modalRemarkDuration').textContent = durationInfo || '-';
        document.getElementById('modalRemarkContent').textContent = fullText && fullText !== '-' ? fullText : 'Tidak ada keterangan tambahan.';
        
        const btnCopy = document.getElementById('labelCopyRemark');
        if (btnCopy) btnCopy.textContent = 'Salin Teks';

        const modal = document.getElementById('modalRemarkDetail');
        if (modal) {
            modal.classList.add('is-open');
            lockPageScroll(true);
        }
    }

    function closeRemarkModal() {
        const modal = document.getElementById('modalRemarkDetail');
        if (modal) {
            modal.classList.remove('is-open');
            lockPageScroll(false);
        }
    }

    function copyRemarkText() {
        const text = document.getElementById('modalRemarkContent').textContent;
        if (text) {
            navigator.clipboard.writeText(text).then(() => {
                const label = document.getElementById('labelCopyRemark');
                if (label) {
                    label.textContent = 'Tersalin!';
                    setTimeout(() => { label.textContent = 'Salin Teks'; }, 2000);
                }
            });
        }
    }

    // ═══ Kontrol Skala & Kepadatan Tabel NPT Interaktif (Mini, Kompak, Normal) ═══
    function setNptTableScale(scale) {
        const containers = document.querySelectorAll('.excel-table-container');
        containers.forEach(c => {
            c.classList.remove('table-scale-mini', 'table-scale-compact', 'table-scale-normal');
            c.classList.add(`table-scale-${scale}`);
        });

        // Sinkronisasi status visual tombol skala di seluruh toolbar (Summary & Rig)
        const allModes = ['mini', 'compact', 'normal'];
        allModes.forEach(m => {
            const btns = document.querySelectorAll(`.scale-btn-${m}`);
            btns.forEach(b => {
                if (m === scale) {
                    b.className = `scale-btn-${m} px-1.5 py-0.5 rounded text-[9px] font-bold bg-[var(--card)] text-sky-500 shadow-xs border border-[var(--border)] transition cursor-pointer`;
                } else {
                    b.className = `scale-btn-${m} px-1.5 py-0.5 rounded text-[9px] font-bold text-[var(--muted-foreground)] hover:text-[var(--foreground)] transition cursor-pointer`;
                }
            });
        });

        try {
            localStorage.setItem('npt_table_scale_mode', scale);
        } catch (e) {}
    }

    // Auto inisialisasi saat DOM selesai termuat (Default: compact)
    document.addEventListener('DOMContentLoaded', () => {
        let savedScale = 'compact';
        try {
            savedScale = localStorage.getItem('npt_table_scale_mode') || 'compact';
        } catch (e) {}
        setNptTableScale(savedScale);

        // Proteksi mutlak agar scroll mouse wheel tidak menggeser halaman atau modal saat modal terbuka
        document.querySelectorAll('.npt-modal-backdrop').forEach(modal => {
            modal.addEventListener('wheel', (e) => {
                e.preventDefault();
            }, { passive: false });
            modal.addEventListener('touchmove', (e) => {
                e.preventDefault();
            }, { passive: false });
        });

        // Dukungan tombol Escape keyboard untuk menutup modal dengan cepat
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeNptEventModal();
                closeRemarkModal();
            }
        });
    });
</script>
<?= $this->endSection() ?>
