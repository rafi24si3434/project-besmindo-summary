<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$bulanFull = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$bulanShort = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];

/* Semantika warna angka:
   UNPAID  > 0 → merah (risiko tagihan), 0 → hitam.
   SBWC    > 0 → amber (downtime wajar/tercover), 0 → hitam.
   TOTAL/agregat → netral slate-900 (tidak boleh "berteriak"). */
$numClass = fn(float $v): string => $v > 0.004
    ? 'text-red-600 dark:text-red-400 font-semibold'
    : 'text-slate-900 dark:text-slate-100 font-semibold';
$sbwcClass = fn(float $v): string => $v > 0.004
    ? 'text-amber-600 dark:text-amber-400 font-semibold'
    : 'text-slate-900 dark:text-slate-100 font-semibold';
$totalClass = 'text-slate-900 dark:text-slate-100 font-semibold';
$fmt = function (float $v): string {
    if ($v <= 0.004 && $v >= -0.004) return '0';
    return rtrim(rtrim(number_format($v, 2, '.', ','), '0'), '.');
};
$rigName = function (int $id) use ($rigs): string {
    foreach ($rigs as $r) {
        if ((int)$r['id'] === $id) return str_replace('#', ' ', $r['kode']);
    }
    return 'Rig ' . $id;
};

$tabs = [
    'log'   => ['label' => 'Log NPT per Rig',  'icon' => 'fa-list-ul'],
    'rig'   => ['label' => 'Unpaid per Rig',   'icon' => 'fa-truck-monster'],
    'bulan' => ['label' => 'Unpaid per Bulan', 'icon' => 'fa-calendar-days'],
    'all'   => ['label' => 'Summary All Rig',  'icon' => 'fa-table-cells-large'],
];
$queryBase = fn(string $t): string => base_url("rekap-tahunan/npt/{$tahun}?tab={$t}&bulan={$bulan}&rig_id={$rigId}");

$grandUnpaid = array_sum(array_column($ringkasRig, 'unpaid'));
$grandSbwc   = array_sum(array_column($ringkasRig, 'sbwc'));
$grandTotal  = array_sum(array_column($ringkasRig, 'total'));
$bulanBerjalan = (int)date('n');
?>

<style>
.npt-num { font-variant-numeric: tabular-nums; font-feature-settings: "tnum"; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
.npt-noscroll { scrollbar-width: none; -ms-overflow-style: none; }
.npt-noscroll::-webkit-scrollbar { display: none; }
.npt-row { transition: background-color .12s ease; }
.npt-row:hover { background-color: rgb(255 251 235 / .55); }
html.dark .npt-row:hover, html[data-theme="dark"] .npt-row:hover { background-color: rgb(255 255 255 / .03); }
details.npt-details > summary { cursor: pointer; list-style: none; }
details.npt-details > summary::-webkit-details-marker { display: none; }
details.npt-details[open] > summary .npt-caret { transform: rotate(90deg); }
.npt-caret { transition: transform .15s ease; }
</style>

<div class="space-y-4 pb-10">

    <!-- ═══ HEADER IDENTITAS ═══ -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 border-l-4 !border-l-amber-400 shadow-sm p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <span class="w-11 h-11 rounded-xl bg-lime-100 dark:bg-lime-500/15 text-lime-700 dark:text-lime-400 ring-1 ring-lime-200 dark:ring-lime-500/25 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-file-invoice text-base"></i>
            </span>
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-black tracking-tight text-slate-900 dark:text-white leading-tight">
                    Rekap NPT Tahunan <span class="text-amber-600 dark:text-amber-400"><?= esc($tahun) ?></span>
                </h1>
                <p class="text-[11px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    UNPAID vs SBWC &middot; sumber <code class="font-mono text-slate-700 dark:text-slate-300">daily_report_log</code>
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="<?= base_url("rekap-tahunan/npt/{$tahun}") ?>" class="m-0">
                <input type="hidden" name="tab" value="<?= esc($tab) ?>">
                <select name="tahun" onchange="this.form.submit()" aria-label="Pilih tahun"
                    class="h-9 px-2.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-400 npt-num">
                    <?php for ($y = 2024; $y <= 2028; $y++): ?>
                        <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </form>

            <form method="POST" action="<?= base_url("rekap-tahunan/npt/{$tahun}/sinkron") ?>" class="m-0"
                onsubmit="this.querySelector('button').disabled = true; this.querySelector('button').innerHTML = '<i class=\'fa-solid fa-circle-notch fa-spin\'></i> Menyinkronkan…';">
                <?= csrf_field() ?>
                <button type="submit"
                    class="h-9 px-3.5 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-500 active:scale-[0.98] text-white transition flex items-center gap-1.5 cursor-pointer shadow-sm whitespace-nowrap">
                    <i class="fa-solid fa-rotate text-[10px]"></i>
                    <span>Sinkronkan Data NPT</span>
                </button>
            </form>

            <a href="<?= base_url("export/rekap-npt-tahunan/{$tahun}") ?>"
                class="h-9 px-3.5 rounded-lg text-xs font-bold bg-amber-400 hover:bg-amber-300 active:scale-[0.98] text-slate-900 transition flex items-center gap-1.5 shadow-sm whitespace-nowrap">
                <i class="fa-solid fa-file-arrow-down text-[10px]"></i>
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    <?php if (session('success')): ?>
        <div class="rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 px-4 py-2.5 text-xs font-semibold text-emerald-700 dark:text-emerald-300 flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i><?= esc(session('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (session('error')): ?>
        <div class="rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 px-4 py-2.5 text-xs font-semibold text-red-700 dark:text-red-300 flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation"></i><?= esc(session('error')) ?>
        </div>
    <?php endif; ?>

    <!-- ═══ KPI RINGKAS ═══ -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <?php
        $kpis = [
            ['UNPAID (tahun)', $grandUnpaid, 'fa-triangle-exclamation', 'red',   $numClass($grandUnpaid)],
            ['SBWC (tahun)',   $grandSbwc,   'fa-clock',                'amber', $sbwcClass($grandSbwc)],
            ['Total Downtime', $grandTotal,  'fa-hourglass-half',       'slate', $totalClass],
            ['Rig Aktif',      count($rigs), 'fa-truck-monster',        'lime',  'text-slate-900 dark:text-white'],
        ];
        foreach ($kpis as [$label, $val, $icon, $tone, $valClass]):
            $toneMap = [
                'red'   => 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400 ring-red-100 dark:ring-red-500/20',
                'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400 ring-amber-100 dark:ring-amber-500/20',
                'slate' => 'bg-slate-100 text-slate-600 dark:bg-white/[0.06] dark:text-slate-300 ring-slate-200 dark:ring-white/10',
                'lime'  => 'bg-lime-50 text-lime-700 dark:bg-lime-500/10 dark:text-lime-400 ring-lime-100 dark:ring-lime-500/20',
            ];
        ?>
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm p-4">
                <div class="flex items-center gap-2 mb-2 min-w-0">
                    <span class="w-7 h-7 rounded-lg ring-1 <?= $toneMap[$tone] ?> flex items-center justify-center shrink-0">
                        <i class="fa-solid <?= $icon ?> text-[10px]"></i>
                    </span>
                    <span class="text-[10px] uppercase tracking-wider font-bold text-slate-500 dark:text-slate-400 truncate"><?= esc($label) ?></span>
                </div>
                <div class="text-xl sm:text-2xl font-black npt-num leading-none <?= $valClass ?>">
                    <?= is_float($val) ? esc($fmt($val)) : (int)$val ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ═══ TAB SWITCHER ═══ -->
    <div class="flex gap-1.5 overflow-x-auto pb-1 npt-noscroll">
        <?php foreach ($tabs as $key => $meta): ?>
            <a href="<?= $queryBase($key) ?>"
               class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold border transition <?= $tab === $key
                    ? 'bg-amber-400 border-amber-500 text-slate-900 shadow-sm'
                    : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:border-amber-300 hover:text-slate-900 dark:hover:text-white' ?>">
                <i class="fa-solid <?= $meta['icon'] ?> text-[10px]"></i>
                <span><?= esc($meta['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($tab === 'log'): ?>
        <!-- ═══════════ TAB 1: LOG NPT PER RIG ═══════════ -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-3 sm:p-4">
            <form method="GET" action="<?= base_url("rekap-tahunan/npt/{$tahun}") ?>" class="m-0 grid grid-cols-2 lg:grid-cols-12 gap-2.5 items-end">
                <input type="hidden" name="tab" value="log">
                <input type="hidden" name="tahun" value="<?= esc($tahun) ?>">

                <label class="block lg:col-span-2 min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Rig</span>
                    <select name="rig_id" onchange="this.form.submit()"
                        class="w-full h-9 px-2.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-400">
                        <?php foreach ($rigs as $r): ?>
                            <option value="<?= (int)$r['id'] ?>" <?= (int)$r['id'] === $rigId ? 'selected' : '' ?>>
                                <?= esc(str_replace('#', ' ', $r['kode'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="block lg:col-span-2 min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Bulan</span>
                    <select name="bulan" onchange="this.form.submit()"
                        class="w-full h-9 px-2.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-400">
                        <?php foreach ($bulanFull as $n => $nm): ?>
                            <option value="<?= $n ?>" <?= $n === $bulan ? 'selected' : '' ?>><?= $nm ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="block lg:col-span-3 min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Lokasi / Sumur</span>
                    <select name="lokasi" onchange="this.form.submit()"
                        class="w-full h-9 px-2.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-400">
                        <option value="">Semua lokasi</option>
                        <?php foreach ($lokasiList as $nm): ?>
                            <option value="<?= esc($nm) ?>" <?= $nm === $lokasi ? 'selected' : '' ?>><?= esc($nm) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="block col-span-2 sm:col-span-1 lg:col-span-4 min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Cari remark</span>
                    <input type="search" name="q" value="<?= esc($keyword) ?>" placeholder="mis. SWA, fishing, repair…"
                        class="w-full h-9 px-2.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </label>

                <div class="lg:col-span-1">
                    <button type="submit"
                        class="w-full h-9 rounded-lg text-xs font-bold bg-slate-900 hover:bg-slate-800 dark:bg-amber-400 dark:hover:bg-amber-300 dark:text-slate-900 text-white transition flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap">
                        <i class="fa-solid fa-magnifying-glass text-[10px]"></i><span>Filter</span>
                    </button>
                </div>
            </form>
        </div>

        <?php
        $perTanggal = [];
        foreach ($events as $ev) {
            $perTanggal[$ev['tanggal']][] = $ev;
        }
        $totalJamRig = 0.0;
        foreach ($events as $ev) {
            foreach (\App\Models\NptRekapModel::UNPAID as $col => $l) $totalJamRig += (float)$ev[$col];
            foreach (\App\Models\NptRekapModel::SBWC as $col => $l)   $totalJamRig += (float)$ev[$col];
            $totalJamRig += (float)$ev['dt_3rd_party'];
        }
        ?>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-800 bg-amber-50/40 dark:bg-white/[0.02]">
                <div class="text-xs font-bold text-slate-900 dark:text-white min-w-0">
                    <?= esc($rigName($rigId)) ?> &middot; <?= $bulanFull[$bulan] ?> <?= esc($tahun) ?>
                    <span class="text-slate-500 dark:text-slate-400 font-semibold"> &middot; <?= count($perTanggal) ?> hari tercatat</span>
                </div>
                <div class="text-xs font-bold npt-num <?= $totalClass ?>">
                    Total <?= esc($fmt($totalJamRig)) ?> jam
                </div>
            </div>

            <?php if (empty($events)): ?>
                <div class="px-4 py-14 text-center">
                    <i class="fa-solid fa-inbox text-2xl text-slate-300 dark:text-slate-600"></i>
                    <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-slate-400">Tidak ada log NPT untuk filter ini.</p>
                </div>
            <?php else: ?>
                <!-- Header kolom (desktop) -->
                <div class="hidden md:grid grid-cols-12 gap-4 px-4 py-2 border-b border-slate-200 dark:border-slate-800 text-[9.5px] uppercase tracking-wider font-bold text-slate-400 dark:text-slate-500">
                    <div class="col-span-3">No &middot; Tanggal &middot; Rig</div>
                    <div class="col-span-3">Name Location</div>
                    <div class="col-span-4">Remark</div>
                    <div class="col-span-2 text-right">Total (Hrs)</div>
                </div>

                <div class="divide-y divide-slate-200 dark:divide-slate-800">
                    <?php $no = 0; foreach ($events as $ev):
                        $no++;
                        $pos = [];
                        foreach (\App\Models\NptRekapModel::UNPAID as $col => $l) {
                            $j = (float)$ev[$col];
                            if ($j > 0) $pos[] = ['UNPAID', $l, $j];
                        }
                        foreach (\App\Models\NptRekapModel::SBWC as $col => $l) {
                            $j = (float)$ev[$col];
                            if ($j > 0) $pos[] = ['SBWC', $l, $j];
                        }
                        if ((float)$ev['dt_3rd_party'] > 0) $pos[] = ['SBWC', '3rd Party', (float)$ev['dt_3rd_party']];
                        $remark = trim((string)($ev['remark_unpaid'] ?: $ev['remark_npt']));
                        $rowSum = array_sum(array_column($pos, 2));
                        $dateObj = new DateTime($ev['tanggal']);
                    ?>
                        <div class="npt-row grid grid-cols-1 md:grid-cols-12 gap-x-4 gap-y-2 px-4 py-3.5">

                            <!-- No · Tanggal · Rig -->
                            <div class="md:col-span-3 flex items-center gap-2.5 min-w-0">
                                <span class="w-6 text-[10px] font-bold text-slate-400 dark:text-slate-500 npt-num shrink-0"><?= $no ?></span>
                                <span class="text-xs font-black text-slate-900 dark:text-white whitespace-nowrap">
                                    <?= $dateObj->format('d M') ?>
                                </span>
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-white/[0.06] border border-slate-200 dark:border-white/10 text-[10px] font-bold font-mono text-slate-700 dark:text-slate-300 whitespace-nowrap shrink-0">
                                    <i class="fa-solid fa-oil-well text-[8px] text-amber-500"></i>
                                    <?= esc(str_replace('#', ' ', (string)($aktifRig['kode'] ?? ''))) ?>
                                </span>
                            </div>

                            <!-- Name Location -->
                            <div class="md:col-span-3 min-w-0">
                                <div class="text-xs font-bold text-slate-900 dark:text-white break-words">
                                    <?= esc($ev['nama_lokasi'] ?: '-') ?>
                                </div>
                                <?php if (!empty($ev['job_well'])): ?>
                                    <div class="text-[10px] font-mono text-slate-500 dark:text-slate-400 mt-0.5 break-words">
                                        <?= esc($ev['job_well']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Pos + Remark -->
                            <div class="md:col-span-4 min-w-0 space-y-1.5">
                                <?php if ($pos): ?>
                                    <div class="flex flex-wrap gap-1">
                                        <?php foreach ($pos as [$tipe, $label, $jam]): ?>
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded border
                                                <?= $tipe === 'UNPAID'
                                                    ? 'bg-red-50 border-red-200 text-red-700 dark:bg-red-500/10 dark:border-red-500/30 dark:text-red-300'
                                                    : 'bg-amber-50 border-amber-200 text-amber-800 dark:bg-amber-500/10 dark:border-amber-500/30 dark:text-amber-300' ?>">
                                                <?= esc($label) ?>
                                                <span class="npt-num"><?= esc($fmt($jam)) ?></span>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($remark !== ''): ?>
                                    <p class="text-[11px] leading-relaxed text-slate-600 dark:text-slate-400 break-words"><?= esc($remark) ?></p>
                                <?php else: ?>
                                    <p class="text-[11px] italic text-slate-400 dark:text-slate-500">Tanpa remark</p>
                                <?php endif; ?>
                            </div>

                            <!-- Total -->
                            <div class="md:col-span-2 flex md:justify-end items-center gap-1.5">
                                <span class="md:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Total</span>
                                <span class="text-sm font-black npt-num <?= $totalClass ?>"><?= esc($fmt($rowSum)) ?></span>
                                <span class="text-[10px] font-semibold text-slate-400">hrs</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ($tab === 'rig'): ?>
        <!-- ═══════════ TAB 2: UNPAID PER RIG (TAHUN) ═══════════ -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-800 bg-amber-50/40 dark:bg-white/[0.02] flex flex-wrap items-center justify-between gap-2">
                <div class="text-xs font-bold text-slate-900 dark:text-white">Akumulasi sepanjang <?= esc($tahun) ?></div>
                <div class="flex flex-wrap items-center gap-3 text-[10px] font-semibold text-slate-500 dark:text-slate-400">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-red-500"></span> &lt; 16 jam/bln</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> &ge; 16 jam/bln</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-slate-300 dark:bg-slate-600"></span> 0 jam</span>
                </div>
            </div>

            <div class="hidden lg:grid grid-cols-12 gap-4 px-4 py-2 border-b border-slate-200 dark:border-slate-800 text-[9.5px] uppercase tracking-wider font-bold text-slate-400 dark:text-slate-500">
                <div class="col-span-3">Rig</div>
                <div class="col-span-2 text-right">Unpaid</div>
                <div class="col-span-2 text-right">SBWC</div>
                <div class="col-span-2 text-right">Total</div>
                <div class="col-span-3">Pola 12 bulan</div>
            </div>

            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                <?php foreach ($rigs as $r):
                    $id = (int)$r['id'];
                    $rk = $ringkasRig[$id];
                    $polos = 0;
                ?>
                    <div class="npt-row grid grid-cols-2 lg:grid-cols-12 gap-x-4 gap-y-2 px-4 py-3.5 items-center">
                        <div class="col-span-2 lg:col-span-3 min-w-0">
                            <div class="text-xs font-black text-slate-900 dark:text-white">
                                <?= esc(str_replace('#', ' ', $r['kode'])) ?>
                            </div>
                            <div class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 mt-0.5">
                                Rata² <span class="npt-num text-slate-700 dark:text-slate-300"><?= esc($fmt(round($rk['total'] / 12, 2))) ?></span> jam/bln
                            </div>
                        </div>

                        <div class="text-right lg:col-span-2">
                            <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Unpaid</span>
                            <span class="text-xs font-bold npt-num <?= $numClass($rk['unpaid']) ?>"><?= esc($fmt($rk['unpaid'])) ?></span>
                        </div>

                        <div class="text-right lg:col-span-2">
                            <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">SBWC</span>
                            <span class="text-xs font-bold npt-num <?= $sbwcClass($rk['sbwc']) ?>"><?= esc($fmt($rk['sbwc'])) ?></span>
                        </div>

                        <div class="text-right lg:col-span-2">
                            <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Total</span>
                            <span class="text-xs font-black npt-num <?= $totalClass ?>"><?= esc($fmt($rk['total'])) ?></span>
                        </div>

                        <div class="col-span-2 lg:col-span-3 flex items-center gap-1.5 min-w-0">
                            <div class="flex items-center gap-[3px] flex-1 min-w-0">
                                <?php for ($m = 1; $m <= 12; $m++):
                                    $u = (float)$perRig[$id][$m]['unpaid'];
                                    $tone = $u <= 0.004
                                        ? 'bg-slate-200 dark:bg-slate-700'
                                        : ($u < 16 ? 'bg-red-500' : 'bg-emerald-500');
                                    if ($u > 0.004 && $u < 16) $polos++;
                                ?>
                                    <span class="flex-1 max-w-[14px] h-4 rounded-sm <?= $tone ?>"
                                        title="<?= $bulanShort[$m] ?>: <?= esc($fmt($u)) ?> jam unpaid"></span>
                                <?php endfor; ?>
                            </div>
                            <?php if ($polos > 0): ?>
                                <span class="text-[9px] font-black text-red-600 dark:text-red-400 npt-num shrink-0"><?= $polos ?>×</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="grid grid-cols-2 lg:grid-cols-12 gap-x-4 gap-y-2 px-4 py-3.5 items-center bg-slate-50 dark:bg-white/[0.03]">
                    <div class="col-span-2 lg:col-span-3 text-xs font-black text-slate-900 dark:text-white">TOTAL</div>
                    <div class="text-right lg:col-span-2">
                        <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Unpaid</span>
                        <span class="text-xs font-black npt-num <?= $numClass($grandUnpaid) ?>"><?= esc($fmt($grandUnpaid)) ?></span>
                    </div>
                    <div class="text-right lg:col-span-2">
                        <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">SBWC</span>
                        <span class="text-xs font-black npt-num <?= $sbwcClass($grandSbwc) ?>"><?= esc($fmt($grandSbwc)) ?></span>
                    </div>
                    <div class="text-right lg:col-span-2">
                        <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Total</span>
                        <span class="text-xs font-black npt-num <?= $totalClass ?>"><?= esc($fmt($grandTotal)) ?></span>
                    </div>
                    <div class="col-span-2 lg:col-span-3 text-[10px] font-semibold text-slate-500 dark:text-slate-400">
                        Rata² <span class="npt-num text-slate-800 dark:text-slate-200"><?= esc($fmt(round($grandTotal / 12, 2))) ?></span> jam/bln
                    </div>
                </div>
            </div>
        </div>

    <?php elseif ($tab === 'bulan'): ?>
        <!-- ═══════════ TAB 3: UNPAID PER BULAN ═══════════ -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-800 bg-amber-50/40 dark:bg-white/[0.02] text-xs font-bold text-slate-900 dark:text-white">
                Akumulasi seluruh armada per bulan &middot; <?= esc($tahun) ?>
            </div>

            <div class="hidden lg:grid grid-cols-12 gap-4 px-4 py-2 border-b border-slate-200 dark:border-slate-800 text-[9.5px] uppercase tracking-wider font-bold text-slate-400 dark:text-slate-500">
                <div class="col-span-3">Bulan</div>
                <div class="col-span-2 text-right">Unpaid</div>
                <div class="col-span-2 text-right">SBWC</div>
                <div class="col-span-2 text-right">Total</div>
                <div class="col-span-3">Unpaid tertinggi</div>
            </div>

            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                <?php for ($m = 1; $m <= 12; $m++):
                    $b = $ringkasBulan[$m];
                    $isNow = ($m === $bulanBerjalan && $tahun == (int)date('Y'));
                ?>
                    <div class="npt-row grid grid-cols-2 lg:grid-cols-12 gap-x-4 gap-y-2 px-4 py-3.5 items-center <?= $isNow ? 'bg-amber-50/60 dark:bg-amber-500/[0.06]' : '' ?>">
                        <div class="col-span-2 lg:col-span-3 min-w-0 flex items-center gap-2">
                            <span class="text-xs font-black text-slate-900 dark:text-white"><?= $bulanFull[$m] ?></span>
                            <?php if ($isNow): ?>
                                <span class="text-[9px] font-black uppercase px-1.5 py-0.5 rounded bg-lime-100 dark:bg-lime-500/15 text-lime-700 dark:text-lime-400">berjalan</span>
                            <?php endif; ?>
                        </div>

                        <div class="text-right lg:col-span-2">
                            <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Unpaid</span>
                            <span class="text-xs font-bold npt-num <?= $numClass($b['unpaid']) ?>"><?= esc($fmt($b['unpaid'])) ?></span>
                        </div>

                        <div class="text-right lg:col-span-2">
                            <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">SBWC</span>
                            <span class="text-xs font-bold npt-num <?= $sbwcClass($b['sbwc']) ?>"><?= esc($fmt($b['sbwc'])) ?></span>
                        </div>

                        <div class="text-right lg:col-span-2">
                            <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Total</span>
                            <span class="text-xs font-black npt-num <?= $totalClass ?>"><?= esc($fmt($b['total'])) ?></span>
                        </div>

                        <div class="col-span-2 lg:col-span-3 text-[11px] font-semibold text-slate-600 dark:text-slate-400 min-w-0">
                            <?php if ($b['top_rig'] === null): ?>
                                <span class="text-slate-400">—</span>
                            <?php else: ?>
                                <?= esc($rigName((int)$b['top_rig'])) ?>
                                <span class="npt-num text-red-600 dark:text-red-400 font-bold"><?= esc($fmt($b['top_jam'])) ?> jam</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endfor; ?>

                <div class="grid grid-cols-2 lg:grid-cols-12 gap-x-4 gap-y-2 px-4 py-3.5 items-center bg-slate-50 dark:bg-white/[0.03]">
                    <div class="col-span-2 lg:col-span-3 text-xs font-black text-slate-900 dark:text-white">TOTAL</div>
                    <div class="text-right lg:col-span-2">
                        <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Unpaid</span>
                        <span class="text-xs font-black npt-num <?= $numClass($grandUnpaid) ?>"><?= esc($fmt($grandUnpaid)) ?></span>
                    </div>
                    <div class="text-right lg:col-span-2">
                        <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">SBWC</span>
                        <span class="text-xs font-black npt-num <?= $sbwcClass($grandSbwc) ?>"><?= esc($fmt($grandSbwc)) ?></span>
                    </div>
                    <div class="text-right lg:col-span-2">
                        <span class="block lg:hidden text-[9.5px] uppercase font-bold tracking-wider text-slate-400">Total</span>
                        <span class="text-xs font-black npt-num <?= $totalClass ?>"><?= esc($fmt($grandTotal)) ?></span>
                    </div>
                    <div class="col-span-2 lg:col-span-3"></div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- ═══════════ TAB 4: SUMMARY ALL RIG ═══════════ -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm px-4 py-3 flex flex-wrap items-center justify-between gap-2">
            <div class="text-xs font-bold text-slate-900 dark:text-white">
                Semua rig &middot; <?= esc($tahun) ?>
                <span class="text-slate-500 dark:text-slate-400 font-semibold">&middot; klik kartu untuk rincian pos</span>
            </div>
            <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-500">pos 0 jam disembunyikan</span>
        </div>

        <div class="grid grid-cols-1 gap-3">
            <?php foreach ($rigs as $r):
                $id = (int)$r['id'];
                $rk = $ringkasRig[$id];
                $posUnpaid = [];
                $posSbwc = [];
                foreach (\App\Models\NptRekapModel::UNPAID as $l) $posUnpaid[$l] = 0.0;
                foreach (\App\Models\NptRekapModel::SBWC as $l)   $posSbwc[$l]   = 0.0;
                $vendor = [];
                for ($m = 1; $m <= 12; $m++) {
                    foreach ($perRig[$id][$m]['detail']['unpaid'] ?? [] as $l => $j) $posUnpaid[$l] += $j;
                    foreach ($perRig[$id][$m]['detail']['sbwc'] ?? [] as $l => $j)   $posSbwc[$l]   += $j;
                    foreach ($perRig[$id][$m]['vendor'] ?? [] as $vn => $vj) {
                        $vendor[$vn] = ($vendor[$vn] ?? 0.0) + $vj;
                    }
                }
                arsort($vendor);
                $posSbwc['3rd Party'] = (float)$rk['third_party'];
                $adaIsi = $rk['total'] > 0.004;
            ?>
                <details class="npt-details bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                    <summary class="px-4 py-3 flex flex-wrap items-center gap-x-3 gap-y-2 hover:bg-amber-50/40 dark:hover:bg-white/[0.02] transition">
                        <i class="fa-solid fa-chevron-right npt-caret text-[9px] text-slate-400 shrink-0"></i>
                        <span class="text-xs font-black text-slate-900 dark:text-white w-16 shrink-0">
                            <?= esc(str_replace('#', ' ', $r['kode'])) ?>
                        </span>
                        <span class="flex-1 flex flex-wrap items-center justify-end gap-x-3 gap-y-1 text-[11px] npt-num">
                            <span class="inline-flex items-baseline gap-1.5">
                                <span class="text-[9px] uppercase font-bold tracking-wider text-slate-400">unpaid</span>
                                <span class="<?= $numClass($rk['unpaid']) ?>"><?= esc($fmt($rk['unpaid'])) ?></span>
                            </span>
                            <span class="inline-flex items-baseline gap-1.5">
                                <span class="text-[9px] uppercase font-bold tracking-wider text-slate-400">sbwc</span>
                                <span class="<?= $sbwcClass($rk['sbwc']) ?>"><?= esc($fmt($rk['sbwc'])) ?></span>
                            </span>
                            <span class="inline-flex items-baseline gap-1.5">
                                <span class="text-[9px] uppercase font-bold tracking-wider text-slate-400">total</span>
                                <span class="<?= $totalClass ?>"><?= esc($fmt($rk['total'])) ?></span>
                            </span>
                        </span>
                    </summary>

                    <div class="px-4 pb-4 space-y-3 border-t border-slate-200 dark:border-slate-800 pt-3">
                        <?php if (!$adaIsi): ?>
                            <p class="text-[11px] italic text-slate-400 dark:text-slate-500">Belum ada downtime tercatat di <?= esc($tahun) ?>.</p>
                        <?php else: ?>
                            <?php foreach ([['UNPAID', $posUnpaid, 'red'], ['SBWC', $posSbwc, 'lime']] as [$grup, $pos, $tone]): ?>
                                <div>
                                    <div class="text-[9px] font-black uppercase tracking-wider mb-1.5
                                        <?= $tone === 'red' ? 'text-red-600 dark:text-red-400' : 'text-amber-600 dark:text-amber-400' ?>">
                                        <?= $grup ?>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1">
                                        <?php foreach ($pos as $label => $jam):
                                            if ($jam <= 0.004) continue;
                                        ?>
                                            <div class="flex items-baseline justify-between gap-3 text-[11px] npt-num">
                                                <span class="text-slate-600 dark:text-slate-400 break-words min-w-0"><?= esc($label) ?></span>
                                                <span class="shrink-0 <?= $tone === 'red' ? $numClass($jam) : $sbwcClass($jam) ?>"><?= esc($fmt($jam)) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php if ($vendor): ?>
                                <div>
                                    <div class="text-[9px] font-black uppercase tracking-wider mb-1.5 text-amber-600 dark:text-amber-400">
                                        3rd Party — per vendor
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1">
                                        <?php foreach ($vendor as $vn => $vj):
                                            if ($vj <= 0.004) continue;
                                        ?>
                                            <div class="flex items-baseline justify-between gap-3 text-[11px] npt-num">
                                                <span class="text-slate-600 dark:text-slate-400 break-words min-w-0"><?= esc($vn) ?></span>
                                                <span class="shrink-0 <?= $sbwcClass($vj) ?>"><?= esc($fmt($vj)) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="rounded-lg bg-slate-50 dark:bg-white/[0.03] border border-slate-200 dark:border-slate-800 px-3 py-2 flex items-center justify-between gap-3 text-[11px] npt-num">
                                <span class="font-bold text-slate-500 dark:text-slate-400">TOTAL DOWNTIME <?= esc($tahun) ?></span>
                                <span class="font-black <?= $totalClass ?>"><?= esc($fmt($rk['total'])) ?> jam</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
