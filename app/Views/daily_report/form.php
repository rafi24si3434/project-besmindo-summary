<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* Form registrasi well job — padat, satu layar, tanpa dekorasi berlebih. */
    :root {
        --wf-card-bg: #0d111a;
        --wf-card-border: rgba(255, 255, 255, 0.08);
        --wf-card-shadow: 0 1px 2px rgba(0, 0, 0, 0.4), 0 10px 24px -14px rgba(0, 0, 0, 0.6);
        --wf-sub-bg: #080b11;
        --wf-sub-border: rgba(255, 255, 255, 0.07);
        --wf-input-bg: #06080d;
        --wf-input-border: #2a3a52;
        --wf-input-text: #f8fafc;
        --wf-text-title: #f8fafc;
        --wf-text-sec: #cbd5e1;
        --wf-text-muted: #7c8ba1;
        --wf-divider: rgba(255, 255, 255, 0.08);
        --wf-chip-bg: #131b29;
        --wf-chip-border: #2a3a52;
        --wf-chip-text: #e2e8f0;
        --wf-dropdown-bg: #0f1522;
    }

    :root[data-theme="light"] {
        --wf-card-bg: #ffffff;
        --wf-card-border: #e2e8f0;
        --wf-card-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 10px 24px -16px rgba(15, 23, 42, 0.16);
        --wf-sub-bg: #f8fafc;
        --wf-sub-border: #e2e8f0;
        --wf-input-bg: #ffffff;
        --wf-input-border: #cbd5e1;
        --wf-input-text: #0f172a;
        --wf-text-title: #0f172a;
        --wf-text-sec: #334155;
        --wf-text-muted: #64748b;
        --wf-divider: #e2e8f0;
        --wf-chip-bg: #f1f5f9;
        --wf-chip-border: #cbd5e1;
        --wf-chip-text: #1e293b;
        --wf-dropdown-bg: #ffffff;
    }

    .wf-frame {
        background: var(--wf-card-bg);
        border: 1px solid var(--wf-card-border);
        border-radius: 12px;
        box-shadow: var(--wf-card-shadow);
        color: var(--wf-text-sec);
    }

    .wf-box {
        background: var(--wf-sub-bg);
        border: 1px solid var(--wf-sub-border);
        border-radius: 8px;
        color: var(--wf-text-sec);
    }

    .wf-title { color: var(--wf-text-title); }
    .wf-sec   { color: var(--wf-text-sec); }
    .wf-muted { color: var(--wf-text-muted); }
    .wf-div-b { border-bottom: 1px solid var(--wf-divider); }
    .wf-div-t { border-top: 1px solid var(--wf-divider); }

    .wf-label {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--wf-text-muted);
        margin-bottom: 5px;
        letter-spacing: 0.01em;
    }
    .wf-req { color: #f43f5e; font-weight: 700; }

    /* Judul kelompok field: kecil, satu baris, tidak memakan tinggi. */
    .wf-group-label {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: var(--wf-text-muted);
        padding-bottom: 8px;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--wf-divider);
    }
    .wf-group-label i { color: #38bdf8; font-size: 11px; }
    .wf-group-label .wf-group-tail {
        margin-left: auto;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: none;
        color: var(--wf-text-muted);
        opacity: 0.85;
    }

    .wf-input {
        width: 100%;
        height: 40px;
        padding: 0 11px;
        background: var(--wf-input-bg);
        border: 1.5px solid var(--wf-input-border);
        color: var(--wf-input-text);
        border-radius: 7px;
        font-size: 13.5px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .wf-input::placeholder { color: var(--wf-text-muted); opacity: 0.7; }
    .wf-input:focus, .wf-input:focus-within {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.18);
        outline: none;
    }
    .wf-input:disabled { opacity: 0.55; cursor: not-allowed; }

    select.wf-input {
        cursor: pointer;
        padding-right: 30px;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%237c8ba1'%3E%3Cpath d='M4.3 6.3a1 1 0 0 1 1.4 0L8 8.6l2.3-2.3a1 1 0 1 1 1.4 1.4l-3 3a1 1 0 0 1-1.4 0l-3-3a1 1 0 0 1 0-1.4Z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 9px center;
        background-size: 15px;
    }

    .wf-help {
        font-size: 11px;
        line-height: 1.45;
        color: var(--wf-text-muted);
        margin-top: 4px;
    }

    .wf-chip-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 34px;
        padding: 0 11px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        background: var(--wf-chip-bg);
        border: 1px solid var(--wf-chip-border);
        color: var(--wf-chip-text);
        cursor: pointer;
        transition: border-color 0.14s ease, color 0.14s ease, background-color 0.14s ease;
        text-decoration: none;
        white-space: nowrap;
    }
    .wf-chip-btn:hover { border-color: #0284c7; color: #38bdf8; }
    .wf-chip-btn.is-active {
        background: rgba(2, 132, 199, 0.15);
        border-color: #0284c7;
        color: #38bdf8;
    }
    :root[data-theme="light"] .wf-chip-btn.is-active {
        background: #e0f2fe;
        border-color: #0284c7;
        color: #0369a1;
    }

    .wf-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 16px;
        border-radius: 8px;
        background: #0284c7;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.32);
        cursor: pointer;
        transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.1s ease;
        white-space: nowrap;
    }
    .wf-btn-primary:hover { background: #0369a1; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.42); }
    .wf-btn-primary:active { transform: translateY(1px); }

    .wf-btn-ghost {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 40px;
        padding: 0 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--wf-text-muted);
        text-decoration: none;
        border-radius: 7px;
        transition: color 0.14s ease, background-color 0.14s ease;
    }
    .wf-btn-ghost:hover { color: var(--wf-text-title); background: var(--wf-chip-bg); }

    .wf-dropdown {
        background: var(--wf-dropdown-bg);
        border: 1.5px solid var(--wf-input-border);
        border-radius: 9px;
        box-shadow: 0 20px 40px -14px rgba(0, 0, 0, 0.55);
    }

    .wf-dropzone {
        display: flex;
        align-items: center;
        gap: 10px;
        height: 56px;
        padding: 0 12px;
        border: 1.5px dashed var(--wf-input-border);
        border-radius: 8px;
        background: var(--wf-input-bg);
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .wf-dropzone:hover { border-color: #0284c7; background: rgba(2, 132, 199, 0.06); }
    .wf-dropzone:focus-within {
        border-color: #0284c7;
        border-style: solid;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.18);
    }

    .wf-file-chip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 7px 10px;
        border-radius: 7px;
        background: rgba(16, 185, 129, 0.08);
        border: 1px solid rgba(16, 185, 129, 0.3);
        font-size: 11.5px;
    }

    /* Baris tawaran kontinuitas: satu baris, dua tombol kecil. */
    .wf-continuity {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px 10px;
        padding: 8px 11px;
        border-left: 2px solid #0284c7;
    }

    @media (prefers-reduced-motion: reduce) {
        .wf-input, .wf-chip-btn, .wf-btn-primary, .wf-dropzone, .wf-btn-ghost { transition: none; }
    }
</style>

<?php
$bulanNames = [
    1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
    5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
    9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
];
$bBulan = (int)($report['bulan'] ?? $bulan);
$bTahun = (int)($report['tahun'] ?? $tahun);
$bRigId = (int)($report['rig_id'] ?? $rigId);
$maxDaysPeriod = cal_days_in_month(CAL_GREGORIAN, $bBulan, $bTahun);
$minDatePeriod = sprintf('%04d-%02d-01', $bTahun, $bBulan);
$maxDatePeriod = sprintf('%04d-%02d-%02d', $bTahun, $bBulan, $maxDaysPeriod);

$defaultStart = $smartStartDate ?? $minDatePeriod;
$valMulai     = old('tanggal_mulai', $report['tanggal_mulai'] ?? $defaultStart);
$targetWellNo = (int)old('no_well', $report['no_well'] ?? $nextNoWell);

$logHarianUrl = base_url("daily-report/log-harian/{$bRigId}/{$bBulan}/{$bTahun}");
$rekapGridUrl = base_url("daily-report/{$bRigId}/{$bBulan}/{$bTahun}");
$isEditMode   = isset($report);
?>

<div class="max-w-[1180px] mx-auto space-y-3">

    <!-- HEADER: satu baris -->
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-8 h-8 rounded-md bg-sky-500/12 border border-sky-500/30 text-sky-400 flex items-center justify-center shrink-0 font-mono font-black text-xs">
                #<?= $isEditMode ? (int)$report['no_well'] : $targetWellNo ?>
            </span>
            <h1 class="text-[15px] font-bold wf-title tracking-tight truncate">
                <?= $isEditMode ? 'Edit Well Job' : 'Well Job Baru' ?>
            </h1>
            <span class="hidden sm:inline-flex items-center gap-1.5 text-[11.5px] wf-muted shrink-0">
                <span aria-hidden="true">·</span>
                <span class="font-mono font-bold text-sky-400"><?= esc($rig['kode']) ?></span>
                <span aria-hidden="true">·</span>
                <span><?= $bulanNames[$bBulan] ?> <?= $bTahun ?></span>
            </span>
        </div>

        <a href="<?= $logHarianUrl ?>" class="wf-chip-btn">
            <i class="fa-solid fa-arrow-left text-sky-400"></i>
            <span>Log Harian</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-start">

        <!-- KOLOM FORM -->
        <div class="lg:col-span-8">
            <form action="<?= $isEditMode ? base_url('daily-report/update/' . $report['id']) : base_url('daily-report/simpan') ?>"
                  method="POST" enctype="multipart/form-data" class="wf-frame p-4 sm:p-5 space-y-4"
                  data-draft="well_form_<?= $bRigId ?>_<?= $isEditMode ? 'edit_' . (int)$report['id'] : 'new' ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="rig_id" value="<?= $bRigId ?>">
                <input type="hidden" name="bulan" value="<?= $bBulan ?>">
                <input type="hidden" name="tahun" value="<?= $bTahun ?>">
                <input type="hidden" name="redirect_action" id="redirect_action" value="log_harian">

                <?php if (!$isEditMode && !empty($lastWell)): ?>
                <div class="wf-box wf-continuity">
                    <div class="flex items-start gap-2 text-[11.5px] wf-sec min-w-0 leading-snug">
                        <i class="fa-solid fa-wand-magic-sparkles text-sky-400 mt-0.5 shrink-0"></i>
                        <?php if (!empty($sameDayOption)): ?>
                            <span class="truncate">
                                Lanjut <strong class="wf-title">#<?= esc($lastWell['no_well']) ?> <?= esc($lastWell['nama_lokasi']) ?></strong>
                                · <?= date('d M', strtotime($sameDayOption['date'])) ?> sisa
                                <strong class="text-emerald-400"><?= number_format((float)$sameDayOption['sisa_hrs'], 2) ?> jam</strong>
                            </span>
                        <?php else: ?>
                            <span class="truncate">
                                Lanjut setelah <strong class="wf-title">#<?= esc($lastWell['no_well']) ?> <?= esc($lastWell['nama_lokasi']) ?></strong>
                                (<?= date('d M Y', strtotime($lastWell['tanggal_selesai'] ?? $lastWell['tanggal_mulai'])) ?>)
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($sameDayOption) && !empty($nextDayOption)): ?>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" id="btnOptSameDay" onclick="setWellStartDateOption('<?= $sameDayOption['date'] ?>', 'same')"
                            class="wf-chip-btn !h-7 !px-2 !text-[11px] is-active">
                            <i class="fa-solid fa-bolt text-amber-400"></i>
                            <span>Hari ini</span>
                        </button>
                        <button type="button" id="btnOptNextDay" onclick="setWellStartDateOption('<?= $nextDayOption ?>', 'next')"
                            class="wf-chip-btn !h-7 !px-2 !text-[11px]">
                            <i class="fa-regular fa-calendar text-sky-400"></i>
                            <span>Besok</span>
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- ── IDENTITAS SUMUR ── -->
                <section>
                    <div class="wf-group-label">
                        <i class="fa-solid fa-oil-well"></i>
                        <span>Identitas sumur</span>
                        <span class="wf-group-tail">Status awal ON PROGRESS</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-x-3 gap-y-3">
                        <div class="sm:col-span-2">
                            <label for="inputNoWell" class="wf-label">No. Well <span class="wf-req">*</span></label>
                            <div class="relative">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[11px] font-mono font-bold wf-muted pointer-events-none">#</span>
                                <input type="number" id="inputNoWell" name="no_well"
                                    value="<?= $targetWellNo ?>" required min="1"
                                    class="wf-input !pl-6 font-mono font-bold tabular-nums">
                            </div>
                        </div>

                        <div class="sm:col-span-7">
                            <?php
                                $selectedLokId = old('lokasi_id', $report['lokasi_id'] ?? '');
                                $selectedLokNama = '';
                                foreach ($lokasiList as $lok) {
                                    if ($lok['id'] == $selectedLokId) {
                                        $selectedLokNama = $lok['nama_lokasi'];
                                        break;
                                    }
                                }
                            ?>
                            <div class="flex items-baseline justify-between gap-2">
                                <label for="lokasiSearchInput" class="wf-label">Nama sumur / lokasi <span class="wf-req">*</span></label>
                                <span id="lokasiStatusHint" class="text-[10.5px] font-semibold text-sky-400 mb-1">Ketik atau pilih</span>
                            </div>

                            <input type="hidden" name="lokasi_id" id="lokasi_id" value="<?= esc($selectedLokId) ?>">

                            <div class="relative" id="lokasiComboboxWrapper">
                                <div class="wf-input flex items-center gap-2 !px-2.5">
                                    <i class="fa-solid fa-location-dot text-sky-400 text-[11px] shrink-0"></i>
                                    <input type="text" name="nama_lokasi_input" id="lokasiSearchInput" required
                                        placeholder="Ketik nama sumur, mis. KB 387"
                                        value="<?= esc(old('nama_lokasi_input', $selectedLokNama)) ?>"
                                        data-selected-name="<?= esc($selectedLokNama) ?>"
                                        autocomplete="off"
                                        class="flex-1 min-w-0 bg-transparent border-0 p-0 text-[13.5px] font-semibold wf-title uppercase focus:outline-none placeholder:normal-case placeholder:font-normal">

                                    <button type="button" id="btnClearLokasi" onclick="clearLokasiSelection()"
                                        class="wf-muted hover:text-rose-400 p-0.5 rounded transition <?= empty($selectedLokId) && empty($selectedLokNama) ? 'hidden' : '' ?>"
                                        title="Bersihkan pilihan" aria-label="Bersihkan pilihan lokasi">
                                        <i class="fa-solid fa-xmark text-[11px]"></i>
                                    </button>

                                    <button type="button" id="btnToggleLokasiDropdown" onclick="toggleLokasiDropdown()"
                                        class="wf-muted hover:text-sky-400 p-0.5 rounded transition"
                                        title="Lihat daftar lokasi" aria-label="Lihat daftar lokasi">
                                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" id="lokasiChevronIcon"></i>
                                    </button>
                                </div>

                                <div id="lokasiDropdownMenu" class="hidden wf-dropdown absolute left-0 right-0 top-full mt-1 z-50 overflow-hidden max-h-60 flex flex-col">
                                    <div id="lokasiCreateNewItem" onclick="useNewLokasiName()"
                                         class="hidden px-3 py-2 bg-emerald-500/12 hover:bg-emerald-500/20 border-b border-emerald-500/30 cursor-pointer transition flex items-center justify-between gap-2 text-[11.5px] font-semibold text-emerald-400">
                                        <span class="flex items-center gap-2 min-w-0">
                                            <i class="fa-solid fa-plus-circle shrink-0"></i>
                                            <span class="truncate">Simpan lokasi baru: <strong id="newLokasiPreviewText" class="uppercase"></strong></span>
                                        </span>
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-500/20 text-[10px] font-mono shrink-0">Baru</span>
                                    </div>

                                    <div class="px-3 py-1.5 wf-box !rounded-none !border-x-0 !border-t-0 border-b wf-div-b flex items-center justify-between text-[10.5px] font-semibold wf-muted">
                                        <span>Daftar lokasi</span>
                                        <span id="lokasiMatchCount" class="font-mono text-sky-400"><?= count($lokasiList) ?> lokasi</span>
                                    </div>

                                    <div class="overflow-y-auto divide-y" style="border-color: var(--wf-divider);" id="lokasiOptionsList">
                                        <?php foreach ($lokasiList as $lok):
                                            $isSel = ($selectedLokId == $lok['id']);
                                        ?>
                                        <div class="lokasi-option-item px-3 py-2 hover:bg-sky-500/10 cursor-pointer transition flex items-center justify-between gap-2 text-[11.5px] wf-title <?= $isSel ? 'bg-sky-500/12 font-bold text-sky-400' : '' ?>"
                                             data-id="<?= $lok['id'] ?>"
                                             data-nama="<?= esc($lok['nama_lokasi']) ?>"
                                             onclick="selectLokasi(<?= $lok['id'] ?>, '<?= esc($lok['nama_lokasi'], 'js') ?>')">
                                            <span class="flex items-center gap-2 min-w-0">
                                                <i class="fa-solid fa-location-dot text-[9px] text-sky-400 shrink-0"></i>
                                                <span class="font-medium truncate"><?= esc($lok['nama_lokasi']) ?></span>
                                            </span>
                                            <?php if ($isSel): ?>
                                            <i class="fa-solid fa-check text-[9px] text-sky-400 shrink-0"></i>
                                            <?php endif; ?>
                                        </div>
                                        <?php endforeach; ?>
                                        <div id="lokasiEmptyState" class="hidden px-3 py-3 text-center text-[11px] wf-muted leading-relaxed">
                                            Lokasi baru. Tekan <strong class="wf-sec">Simpan</strong> dan lokasi otomatis terdaftar di Master.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="inputCostCenter" class="wf-label">Cost center</label>
                            <input type="text" id="inputCostCenter" name="cost_center" maxlength="100"
                                value="<?= esc(old('cost_center', $report['cost_center'] ?? '')) ?>"
                                placeholder="Kode CC"
                                class="wf-input font-mono font-semibold uppercase">
                        </div>

                        <div class="sm:col-span-3">
                            <label for="inputJarakWell" class="wf-label">Distance (km)</label>
                            <input type="text" id="inputJarakWell" inputmode="decimal" name="jarak"
                                value="<?= str_replace('.', ',', (string)old('jarak', $report['jarak'] ?? '0')) ?>"
                                placeholder="0"
                                class="wf-input font-mono font-semibold tabular-nums">
                        </div>

                        <?php $curStatus = strtoupper(trim((string)($report['status_job'] ?? 'JOB PROGRESS'))); ?>
                        <div class="sm:col-span-4">
                            <label for="selectStatusWell" class="wf-label">Status pekerjaan</label>
                            <select id="selectStatusWell" name="status_job" class="wf-input font-semibold">
                                <option value="JOB PROGRESS" <?= ($curStatus !== 'JOB COMPLETED' && $curStatus !== 'JOB SUSPEND' && $curStatus !== 'YEARLY MAINTENANCE') ? 'selected' : '' ?>>ON PROGRESS</option>
                                <option value="YEARLY MAINTENANCE" <?= ($curStatus === 'YEARLY MAINTENANCE') ? 'selected' : '' ?>>YEARLY MAINTENANCE</option>
                                <?php if ($curStatus === 'JOB COMPLETED'): ?>
                                <option value="JOB COMPLETED" selected>JOB COMPLETED (final)</option>
                                <?php endif; ?>
                                <option value="JOB SUSPEND" <?= ($curStatus === 'JOB SUSPEND') ? 'selected' : '' ?>>JOB SUSPEND</option>
                            </select>
                        </div>

                        <div class="sm:col-span-5 flex items-end">
                            <p class="flex items-start gap-1.5 text-[10.5px] leading-snug wf-muted pb-1">
                                <i class="fa-solid fa-circle-info text-emerald-400 mt-px shrink-0"></i>
                                <span><strong class="wf-sec">JOB COMPLETED</strong> hanya lewat tombol Complete Job di Log Harian.</span>
                            </p>
                        </div>
                    </div>

                    <!-- Panel YEARLY MAINTENANCE -->
                    <div id="panelYearlyMaintenance" class="<?= ($curStatus === 'YEARLY MAINTENANCE') ? '' : 'hidden' ?> wf-box mt-3 p-3 border-l-2 border-l-purple-500">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                            <span class="flex items-center gap-1.5 text-[11.5px] font-bold text-purple-300">
                                <i class="fa-solid fa-screwdriver-wrench text-[11px]"></i>
                                <span>Jadwal yearly maintenance</span>
                            </span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-purple-500/15 text-purple-300 border border-purple-500/30">
                                YARD BMS
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-x-3 gap-y-3">
                            <div class="sm:col-span-4">
                                <label for="inputTargetHariYearly" class="wf-label">Target kuota hari <span class="wf-req">*</span></label>
                                <div class="relative">
                                    <input type="number" id="inputTargetHariYearly" name="target_hari_yearly" min="1" max="90"
                                        value="<?= (int)old('target_hari_yearly', $report['target_hari_yearly'] ?? 7) ?>"
                                        oninput="calcYearlyEndDate()"
                                        class="wf-input !pr-12 font-mono font-bold tabular-nums">
                                    <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-mono wf-muted pointer-events-none">hari</span>
                                </div>
                            </div>

                            <div class="sm:col-span-8">
                                <span class="wf-label">Batas akhir jadwal</span>
                                <div class="wf-input flex items-center gap-2 !border-amber-500/30 !bg-amber-500/8 text-amber-300 font-mono font-semibold text-[12.5px]">
                                    <i class="fa-solid fa-calendar-check text-[11px] text-amber-400 shrink-0"></i>
                                    <span id="labelYearlyEndDate" class="truncate">-</span>
                                </div>
                            </div>
                        </div>

                        <p class="mt-2 text-[10.5px] leading-snug text-rose-300/90 flex items-start gap-1.5">
                            <i class="fa-solid fa-circle-exclamation text-rose-400 mt-px shrink-0"></i>
                            <span>Lewat dari target hari, jam operasi hari berikutnya tercatat <strong>UNPAID (0%)</strong>.</span>
                        </p>
                    </div>
                </section>

                <!-- ── JADWAL MULAI (satu baris) ── -->
                <section class="pt-4 wf-div-t">
                    <div class="wf-group-label !mb-3">
                        <i class="fa-solid fa-stopwatch"></i>
                        <span>Jadwal mulai</span>
                        <span class="wf-group-tail">Waktu selesai diisi lewat Complete Job</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-x-3 gap-y-3 items-end">
                        <div class="sm:col-span-4">
                            <label for="inputTglMulai" class="wf-label">Tanggal mulai <span class="wf-req">*</span></label>
                            <input type="date" name="tanggal_mulai" id="inputTglMulai" required
                                value="<?= esc($valMulai) ?>"
                                min="<?= esc($minDatePeriod) ?>"
                                max="<?= esc($maxDatePeriod) ?>"
                                oninput="syncWellStartDate()"
                                class="wf-input font-mono font-semibold">
                        </div>

                        <div class="sm:col-span-3">
                            <label for="inputJamMulai" class="wf-label">Jam mulai <span class="wf-req">*</span></label>
                            <input type="time" name="jam_mulai" id="inputJamMulai" required
                                value="<?= esc(old('jam_mulai', !empty($report['jam_mulai']) ? substr($report['jam_mulai'], 0, 5)
                                    : (!empty($report['start_datetime']) ? substr($report['start_datetime'], 11, 5) : ''))) ?>"
                                oninput="syncWellDuration()"
                                class="wf-input font-mono font-semibold">
                        </div>

                        <div class="sm:col-span-5">
                            <span class="wf-label">Waktu mulai (WIB)</span>
                            <div class="wf-input flex items-center gap-2 !bg-transparent font-mono font-semibold text-[12.5px] wf-sec">
                                <i class="fa-solid fa-clock text-[11px] text-sky-400 shrink-0"></i>
                                <span id="wellDurationBadge" class="truncate">Belum diisi</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- ── DOKUMEN (sejajar) ── -->
                <section class="pt-4 wf-div-t">
                    <div class="wf-group-label !mb-3">
                        <i class="fa-solid fa-paperclip"></i>
                        <span>Dokumen pendukung</span>
                        <span class="wf-group-tail">Optional · maks 10 MB</span>
                    </div>

                    <?php if (!empty($report['file_report'])): ?>
                        <div class="wf-file-chip mb-2.5">
                            <div class="flex items-center gap-2 min-w-0">
                                <i class="fa-solid fa-file-check text-emerald-400 shrink-0"></i>
                                <span class="font-semibold text-emerald-300 truncate" title="<?= esc($report['file_report_name'] ?? $report['file_report']) ?>">
                                    <?= esc($report['file_report_name'] ?? $report['file_report']) ?>
                                </span>
                                <?php if (!empty($report['file_report_size'])): ?>
                                    <span class="text-[10px] font-mono wf-muted shrink-0">(<?= number_format($report['file_report_size'] / 1024, 1) ?> KB)</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <a href="<?= base_url('daily-report/download-lampiran/' . $report['id']) ?>" target="_blank"
                                   class="px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-[10.5px] transition"
                                   title="Unduh dokumen">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                <button type="button" onclick="confirmHapusLampiran(<?= $report['id'] ?>)"
                                   class="px-2 py-1 rounded bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 font-semibold text-[10.5px] transition"
                                   title="Hapus dokumen">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-x-3 gap-y-3 items-stretch">
                        <div class="sm:col-span-7">
                            <label for="inputFileReport" class="wf-dropzone">
                                <span class="w-8 h-8 rounded-md bg-sky-500/12 border border-sky-500/25 text-sky-400 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-cloud-arrow-up text-[12px]"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[12px] font-semibold wf-title">Pilih berkas laporan</span>
                                    <span class="block text-[10.5px] wf-muted truncate" id="fileUploadPlaceholder">Belum ada berkas · PDF, Excel, Word, gambar</span>
                                    <span class="hidden items-center gap-1.5 text-[11px] text-sky-300 font-mono" id="fileSelectedPreview">
                                        <i class="fa-solid fa-file-arrow-up shrink-0" id="previewFileIcon"></i>
                                        <span class="truncate font-semibold" id="previewFileName"></span>
                                        <span class="text-[10px] wf-muted shrink-0" id="previewFileSize"></span>
                                        <button type="button" onclick="event.preventDefault(); event.stopPropagation(); clearSelectedReportFile();"
                                            class="text-rose-400 hover:text-rose-300 px-1 shrink-0" title="Batal pilih berkas" aria-label="Batal pilih berkas">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </span>
                                </span>
                                <input type="file" name="file_report" id="inputFileReport"
                                       accept=".pdf,.xls,.xlsx,.doc,.docx,.jpg,.jpeg,.png"
                                       onchange="handleReportFileSelected(this)"
                                       class="sr-only">
                            </label>
                        </div>

                        <div class="sm:col-span-5">
                            <label class="flex items-start gap-2 h-full p-2.5 rounded-lg wf-box cursor-pointer select-none">
                                <input type="checkbox" name="is_report_required" value="1" <?= (!empty($report['is_report_required'])) ? 'checked' : '' ?>
                                       class="mt-0.5 w-3.5 h-3.5 rounded accent-amber-500 cursor-pointer shrink-0">
                                <span class="min-w-0">
                                    <span class="block text-[11.5px] font-semibold wf-title leading-snug">Wajibkan laporan saat tutup well</span>
                                    <span class="block text-[10.5px] wf-muted leading-snug mt-0.5">Complete Job ditolak sampai berkas diunggah.</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div id="reportFileStatusContainer" class="sr-only" aria-hidden="true"></div>
                </section>

                <!-- ACTION BAR -->
                <div class="pt-4 wf-div-t flex flex-wrap items-center justify-between gap-2.5">
                    <a href="<?= $logHarianUrl ?>" class="wf-btn-ghost">
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                        <span>Batal</span>
                    </a>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="submit" onclick="document.getElementById('redirect_action').value='grid'" class="wf-chip-btn !h-10 !px-3.5 !text-[12.5px]">
                            <i class="fa-solid fa-table-list"></i>
                            <span><?= $isEditMode ? 'Simpan perubahan' : 'Simpan' ?></span>
                        </button>

                        <?php if (!$isEditMode): ?>
                        <button type="submit" onclick="document.getElementById('redirect_action').value='log_harian'" class="wf-btn-primary">
                            <i class="fa-solid fa-check"></i>
                            <span>Simpan &amp; isi log harian</span>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- KOLOM RINGKASAN -->
        <aside class="lg:col-span-4 wf-frame p-4" style="background: var(--wf-sub-bg);">
            <div class="flex items-center justify-between gap-2 pb-2.5 wf-div-b mb-2.5">
                <h2 class="text-[12px] font-bold wf-title flex items-center gap-1.5">
                    <i class="fa-solid fa-timeline text-sky-400 text-[11px]"></i>
                    <span>Urutan sumur</span>
                </h2>
                <span class="px-1.5 py-0.5 rounded bg-sky-500/12 text-sky-400 text-[10px] font-mono font-bold">
                    <?= count($existingWells ?? []) ?> well
                </span>
            </div>

            <div class="space-y-1.5 max-h-[300px] overflow-y-auto pr-0.5">
                <?php if (!empty($existingWells)): ?>
                    <?php foreach ($existingWells as $ew): ?>
                    <?php
                        $ewStart = $ew['tanggal_mulai'] ?? '';
                        $ewEnd   = $ew['tanggal_selesai'] ?? $ewStart;
                    ?>
                    <div class="px-2.5 py-2 rounded-md border flex items-center justify-between gap-2"
                         style="background: var(--wf-card-bg); border-color: var(--wf-card-border);">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <span class="px-1 py-0.5 rounded bg-sky-500/12 text-sky-400 font-mono text-[10px] font-bold shrink-0">
                                    #<?= esc($ew['no_well']) ?>
                                </span>
                                <span class="text-[11.5px] font-semibold wf-title truncate"><?= esc($ew['nama_lokasi']) ?></span>
                            </div>
                            <div class="text-[10px] font-mono wf-muted mt-0.5 tabular-nums">
                                <?= $ewStart ? date('d/m', strtotime($ewStart)) : '-' ?> &ndash; <?= $ewEnd ? date('d/m/Y', strtotime($ewEnd)) : '-' ?>
                                &middot; <span class="wf-sec font-semibold"><?= number_format((float)($ew['total_jam'] ?? 0), 2) ?> jam</span>
                            </div>
                        </div>
                        <?php if (!empty($ew['file_report'])): ?>
                            <a href="<?= base_url('daily-report/download-lampiran/' . $ew['id']) ?>" target="_blank"
                               class="px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25 text-[9.5px] font-semibold flex items-center gap-1 transition shrink-0"
                               title="Unduh laporan: <?= esc($ew['file_report_name'] ?? 'Dokumen') ?>">
                                <i class="fa-solid fa-file-check"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!$isEditMode): ?>
                <div class="px-2.5 py-2.5 rounded-md border-2 border-dashed border-sky-500/40 bg-sky-500/5 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="px-1 py-0.5 rounded bg-sky-600 text-white font-mono text-[10px] font-bold shrink-0">#<?= $targetWellNo ?></span>
                            <span id="previewWellNameCard" class="text-[11.5px] font-bold wf-title truncate">SUMUR BARU</span>
                        </div>
                        <div id="previewWellDateCard" class="text-[10px] font-mono text-sky-400 font-semibold mt-0.5">-</div>
                    </div>
                    <span class="px-1.5 py-0.5 rounded text-[9.5px] font-bold bg-sky-500/15 text-sky-300 shrink-0">Baru</span>
                </div>
                <?php endif; ?>
            </div>

            <p class="pt-2.5 mt-2.5 wf-div-t text-[10.5px] leading-snug wf-muted">
                <i class="fa-solid fa-lightbulb text-amber-400 mr-1"></i>
                Pilih <strong class="wf-sec">Simpan &amp; isi log harian</strong> untuk langsung mengisi jam MIRU dan operasi well ini.
            </p>
        </aside>

    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const periodMinDate = '<?= esc($minDatePeriod) ?>';
    const periodMaxDate = '<?= esc($maxDatePeriod) ?>';

    function calcYearlyEndDate() {
        const startEl = document.getElementById('inputTglMulai');
        const targetEl = document.getElementById('inputTargetHariYearly');
        const labelEl = document.getElementById('labelYearlyEndDate');
        if (!startEl || !targetEl || !labelEl) return;
        const startVal = startEl.value;
        const days = parseInt(targetEl.value, 10) || 7;
        if (!startVal) {
            labelEl.textContent = '-';
            return;
        }
        const d = new Date(startVal + 'T00:00:00');
        d.setDate(d.getDate() + (days - 1));
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        const fmt = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        labelEl.textContent = `${dd}/${mm}/${yyyy} (${fmt}) · kuota ${days} hari`;
    }

    function syncWellStartDate() {
        const startEl  = document.getElementById('inputTglMulai');
        const prevDate = document.getElementById('previewWellDateCard');
        if (!startEl) return;
        if (startEl.value && prevDate) {
            const d1 = new Date(startEl.value + 'T00:00:00');
            const fmt = (d) => d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            prevDate.textContent = `Mulai: ${fmt(d1)}`;
        }
        calcYearlyEndDate();
        syncWellDuration();
    }

    function syncWellDateRange() {
        syncWellStartDate();
    }

    // Readout waktu mulai — tidak mengklaim durasi karena tanggal selesai belum ada.
    function syncWellDuration() {
        const tglMulaiEl = document.getElementById('inputTglMulai');
        const jmEl = document.getElementById('inputJamMulai');
        const badge = document.getElementById('wellDurationBadge');
        if (!badge) return;

        const startDate = tglMulaiEl?.value || '';
        const startTime = jmEl?.value || '';

        if (!startDate || !startTime) {
            badge.textContent = 'Belum diisi';
            return;
        }

        const [y, m, d] = startDate.split('-');
        badge.textContent = `${d}/${m}/${y} · ${startTime} WIB`;
    }

    function setWellStartDateOption(dateStr, mode) {
        const startEl = document.getElementById('inputTglMulai');
        const btnSame = document.getElementById('btnOptSameDay');
        const btnNext = document.getElementById('btnOptNextDay');
        if (!startEl) return;

        startEl.value = dateStr;
        if (btnSame && btnNext) {
            btnSame.classList.toggle('is-active', mode === 'same');
            btnNext.classList.toggle('is-active', mode === 'next');
        }
        syncWellStartDate();
    }

    function toggleLokasiDropdown() {
        const menu = document.getElementById('lokasiDropdownMenu');
        if (menu.classList.contains('hidden')) {
            openLokasiDropdown();
        } else {
            closeLokasiDropdown();
        }
    }

    function openLokasiDropdown() {
        const menu = document.getElementById('lokasiDropdownMenu');
        const icon = document.getElementById('lokasiChevronIcon');
        menu.classList.remove('hidden');
        if (icon) icon.classList.add('rotate-180');
        filterLokasiList();
    }

    function closeLokasiDropdown() {
        const menu = document.getElementById('lokasiDropdownMenu');
        const icon = document.getElementById('lokasiChevronIcon');
        menu.classList.add('hidden');
        if (icon) icon.classList.remove('rotate-180');
    }

    function filterLokasiList() {
        const input = document.getElementById('lokasiSearchInput');
        const rawVal = input.value.trim();
        const q = rawVal.toLowerCase();
        const items = document.querySelectorAll('#lokasiOptionsList .lokasi-option-item');
        const emptyState = document.getElementById('lokasiEmptyState');
        const countEl = document.getElementById('lokasiMatchCount');
        const createNewEl = document.getElementById('lokasiCreateNewItem');
        const previewEl = document.getElementById('newLokasiPreviewText');
        const hintEl = document.getElementById('lokasiStatusHint');
        const cardNameEl = document.getElementById('previewWellNameCard');

        if (cardNameEl) {
            cardNameEl.textContent = rawVal ? rawVal.toUpperCase() : 'SUMUR BARU';
        }

        let matches = 0;
        let exactMatchId = null;

        items.forEach(item => {
            const name = (item.getAttribute('data-nama') || '');
            const nameLower = name.toLowerCase().trim();
            if (q !== '' && nameLower === q) {
                exactMatchId = item.getAttribute('data-id');
            }
            if (q === '' || nameLower.includes(q)) {
                item.style.display = '';
                matches++;
            } else {
                item.style.display = 'none';
            }
        });

        if (exactMatchId) {
            document.getElementById('lokasi_id').value = exactMatchId;
            if (createNewEl) createNewEl.classList.add('hidden');
            if (hintEl) {
                hintEl.textContent = 'Terdaftar';
                hintEl.className = 'text-[10.5px] text-emerald-400 font-semibold mb-1';
            }
        } else if (q !== '') {
            document.getElementById('lokasi_id').value = '';
            if (previewEl) previewEl.textContent = rawVal.toUpperCase();
            if (createNewEl) createNewEl.classList.remove('hidden');
            if (hintEl) {
                hintEl.textContent = 'Lokasi baru';
                hintEl.className = 'text-[10.5px] text-sky-400 font-semibold mb-1';
            }
        } else {
            document.getElementById('lokasi_id').value = '';
            if (createNewEl) createNewEl.classList.add('hidden');
            if (hintEl) {
                hintEl.textContent = 'Ketik atau pilih';
                hintEl.className = 'text-[10.5px] text-sky-400 font-semibold mb-1';
            }
        }

        if (countEl) countEl.textContent = `${matches} lokasi`;
        if (emptyState) emptyState.classList.toggle('hidden', matches > 0);
    }

    function selectLokasi(id, nama) {
        const input = document.getElementById('lokasiSearchInput');
        const hiddenId = document.getElementById('lokasi_id');
        const clearBtn = document.getElementById('btnClearLokasi');
        const hintEl = document.getElementById('lokasiStatusHint');
        const cardNameEl = document.getElementById('previewWellNameCard');

        hiddenId.value = id;
        input.value = nama;
        input.setAttribute('data-selected-name', nama);
        if (clearBtn) clearBtn.classList.remove('hidden');
        if (cardNameEl) cardNameEl.textContent = nama.toUpperCase();
        if (hintEl) {
            hintEl.textContent = 'Terdaftar';
            hintEl.className = 'text-[10.5px] text-emerald-400 font-semibold mb-1';
        }
        closeLokasiDropdown();
    }

    function useNewLokasiName() {
        const input = document.getElementById('lokasiSearchInput');
        const hiddenId = document.getElementById('lokasi_id');
        const clearBtn = document.getElementById('btnClearLokasi');
        hiddenId.value = '';
        input.value = input.value.trim().toUpperCase();
        if (clearBtn && input.value !== '') clearBtn.classList.remove('hidden');
        closeLokasiDropdown();
    }

    function clearLokasiSelection() {
        const input = document.getElementById('lokasiSearchInput');
        const hiddenId = document.getElementById('lokasi_id');
        const clearBtn = document.getElementById('btnClearLokasi');
        hiddenId.value = '';
        input.value = '';
        input.setAttribute('data-selected-name', '');
        if (clearBtn) clearBtn.classList.add('hidden');
        openLokasiDropdown();
        input.focus();
    }

    document.addEventListener('DOMContentLoaded', () => {
        syncWellDateRange();
        const input = document.getElementById('lokasiSearchInput');
        const wrapper = document.getElementById('lokasiComboboxWrapper');
        const clearBtn = document.getElementById('btnClearLokasi');

        if (input) {
            input.addEventListener('click', () => openLokasiDropdown());
            input.addEventListener('input', () => {
                if (clearBtn) clearBtn.classList.toggle('hidden', input.value.trim() === '');
                openLokasiDropdown();
            });
        }

        document.addEventListener('click', (e) => {
            if (wrapper && !wrapper.contains(e.target)) {
                closeLokasiDropdown();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeLokasiDropdown();
        });

        const statusEl = document.getElementById('selectStatusWell');
        if (statusEl) {
            statusEl.addEventListener('change', () => {
                const isYearly = statusEl.value === 'YEARLY MAINTENANCE';
                const panelYearly = document.getElementById('panelYearlyMaintenance');
                const inputJarak = document.getElementById('inputJarakWell');
                if (panelYearly) panelYearly.classList.toggle('hidden', !isYearly);
                if (isYearly) {
                    selectLokasi(1333, 'YARD BMS');
                    if (inputJarak) inputJarak.value = '0';
                    calcYearlyEndDate();
                }
            });
        }

        calcYearlyEndDate();
    });

    function handleReportFileSelected(input) {
        const file = input.files && input.files[0];
        const previewBox = document.getElementById('fileSelectedPreview');
        const placeholder = document.getElementById('fileUploadPlaceholder');
        const nameEl = document.getElementById('previewFileName');
        const sizeEl = document.getElementById('previewFileSize');
        const iconEl = document.getElementById('previewFileIcon');

        if (!file) {
            if (previewBox) { previewBox.classList.add('hidden'); previewBox.classList.remove('flex'); }
            if (placeholder) placeholder.classList.remove('hidden');
            return;
        }

        if (placeholder) placeholder.classList.add('hidden');
        if (previewBox) { previewBox.classList.remove('hidden'); previewBox.classList.add('flex'); }

        if (nameEl) nameEl.textContent = file.name;
        const kb = (file.size / 1024).toFixed(1);
        const mb = (file.size / (1024 * 1024)).toFixed(2);
        if (sizeEl) sizeEl.textContent = file.size > 1048576 ? `(${mb} MB)` : `(${kb} KB)`;

        const ext = file.name.split('.').pop().toLowerCase();
        if (iconEl) {
            if (ext === 'pdf') {
                iconEl.className = 'fa-solid fa-file-pdf text-rose-400 shrink-0';
            } else if (['xls', 'xlsx'].includes(ext)) {
                iconEl.className = 'fa-solid fa-file-excel text-emerald-400 shrink-0';
            } else if (['doc', 'docx'].includes(ext)) {
                iconEl.className = 'fa-solid fa-file-word text-sky-400 shrink-0';
            } else if (['jpg', 'jpeg', 'png'].includes(ext)) {
                iconEl.className = 'fa-solid fa-file-image text-purple-400 shrink-0';
            } else {
                iconEl.className = 'fa-solid fa-file text-sky-400 shrink-0';
            }
        }
    }

    function clearSelectedReportFile() {
        const input = document.getElementById('inputFileReport');
        if (input) input.value = '';
        const previewBox = document.getElementById('fileSelectedPreview');
        const placeholder = document.getElementById('fileUploadPlaceholder');
        if (previewBox) { previewBox.classList.add('hidden'); previewBox.classList.remove('flex'); }
        if (placeholder) placeholder.classList.remove('hidden');
    }

    function confirmHapusLampiran(wellId) {
        if (!confirm('Hapus lampiran dokumen laporan sumur ini?')) {
            return;
        }
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= base_url('daily-report/hapus-lampiran') ?>/' + wellId;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '<?= csrf_token() ?>';
        csrf.value = '<?= csrf_hash() ?>';
        form.appendChild(csrf);

        document.body.appendChild(form);
        form.submit();
    }
</script>
<?= $this->endSection() ?>
