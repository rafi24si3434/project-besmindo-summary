<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- TAB 2: PENGATURAN BOBOT SBWC & NPT (COMPACT 2-COLUMN LAYOUT)        -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<form id="formSettingBobot" action="<?= base_url('master-kontrak/bobot/update') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- ─────────────────────────────────────────────────────────── -->
        <!-- KOLOM KIRI (lg:col-span-8): Compact Row-List Pengaturan Bobot -->
        <!-- ─────────────────────────────────────────────────────────── -->
        <div class="lg:col-span-8 space-y-5 min-w-0">

            <!-- 1. Pos Produktif (2 Pos Utama) -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-xs font-mono shrink-0">
                            01
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Pos Operasional Produktif (2 Pos)</h4>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500">Acuan tarif jam kerja produktif rig</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-mono font-semibold px-2 py-0.5 rounded-full bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20">
                        Billable
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <?php foreach ($detailedPos['operasi'] as $p): ?>
                        <div class="p-3.5 rounded-lg bg-slate-50/70 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-700/60 flex items-center justify-between gap-3 transition hover:border-slate-300 dark:hover:border-slate-600">
                            <div class="min-w-0 pr-2">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-100 block truncate" title="<?= esc($p['deskripsi'] ?? $p['nama']) ?>">
                                    <?= esc($p['nama']) ?>
                                </span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 block truncate mt-0.5">
                                    <?= esc($p['sub_title']) ?>
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <input type="number" step="0.01" min="0" max="100" 
                                       name="bobot[<?= esc($p['kode']) ?>]" 
                                       id="bobot_<?= esc($p['kode']) ?>"
                                       value="<?= number_format((float)$p['persentase'], 2, '.', '') ?>"
                                       oninput="updateSimulatorLive()"
                                       class="w-24 h-9 px-2.5 text-right font-mono text-xs font-bold tabular-nums rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <span class="text-xs font-mono font-bold text-slate-400 dark:text-slate-500">%</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2. Stand By With Crew / SBWC (11 Pos) -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center font-bold text-xs font-mono shrink-0">
                            02
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Stand By With Crew / SBWC (11 Pos)</h4>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500">Downtime berbayar: cuaca (75%) &amp; kendala lapangan / pihak ketiga (65%)</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-mono font-semibold px-2 py-0.5 rounded-full bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-500/20">
                        11 Item Pos
                    </span>
                </div>

                <!-- Grid 2 Kolom Padat: 1 baris rapi per item (Nama di kiri, Input % di kanan) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2.5">
                    <?php foreach ($detailedPos['sbwc'] as $p): ?>
                        <div class="flex items-center justify-between gap-3 py-1.5 px-3 rounded-lg hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition border border-slate-100 dark:border-slate-800/60">
                            <div class="min-w-0 pr-2">
                                <div class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate cursor-help" title="<?= esc($p['deskripsi'] ?? $p['nama']) ?>">
                                    <?= esc($p['nama']) ?>
                                </div>
                                <div class="text-[10px] text-slate-400 dark:text-slate-500 truncate">
                                    <?= esc($p['sub_title']) ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <input type="number" step="0.01" min="0" max="100" 
                                       name="bobot[<?= esc($p['kode']) ?>]" 
                                       id="bobot_<?= esc($p['kode']) ?>"
                                       value="<?= number_format((float)$p['persentase'], 2, '.', '') ?>"
                                       oninput="updateSimulatorLive()"
                                       class="w-24 h-8 px-2 text-right font-mono text-xs font-bold tabular-nums rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <span class="text-xs font-mono font-bold text-slate-400 dark:text-slate-500">%</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 3. Unpaid NPT (2 Pos) -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold text-xs font-mono shrink-0">
                            03
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Unpaid NPT (2 Pos Kerusakan Internal)</h4>
                            <p class="text-[11px] text-slate-400 dark:text-slate-500">Kerusakan internal rig &amp; tools tidak dibayar (Zero Billable / 0%)</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-mono font-semibold px-2 py-0.5 rounded-full bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20">
                        Zero Billable
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <?php foreach ($detailedPos['unpaid'] as $p): ?>
                        <div class="p-3.5 rounded-lg bg-rose-50/40 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-900/40 flex items-center justify-between gap-3 transition">
                            <div class="min-w-0 pr-2">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-100 block truncate" title="<?= esc($p['deskripsi'] ?? $p['nama']) ?>">
                                    <?= esc($p['nama']) ?>
                                </span>
                                <span class="text-[11px] text-rose-500 dark:text-rose-400 font-medium block truncate mt-0.5">
                                    <?= esc($p['sub_title']) ?>
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <input type="number" step="0.01" min="0" max="100" 
                                       name="bobot[<?= esc($p['kode']) ?>]" 
                                       id="bobot_<?= esc($p['kode']) ?>"
                                       value="<?= number_format((float)$p['persentase'], 2, '.', '') ?>"
                                       oninput="updateSimulatorLive()"
                                       class="w-24 h-9 px-2.5 text-right font-mono text-xs font-bold tabular-nums text-rose-600 dark:text-rose-400 rounded-md border border-rose-200 dark:border-rose-800/60 bg-white dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:border-rose-400 transition">
                                <span class="text-xs font-mono font-bold text-rose-400 dark:text-rose-500">%</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        <!-- ─────────────────────────────────────────────────────────── -->
        <!-- KOLOM KANAN (lg:col-span-4): Panel Sticky Aksi & Simulator  -->
        <!-- ─────────────────────────────────────────────────────────── -->
        <div class="lg:col-span-4 lg:sticky lg:top-6 space-y-5 min-w-0">

            <!-- 1. Kartu Aksi & Info Rumus -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-5 shadow-xs space-y-4">
                
                <!-- Rumus Inti Ringkas -->
                <div class="p-3.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60 space-y-1">
                    <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 dark:text-slate-400">
                        <span class="font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Rumus Kalkulasi ODR</span>
                        <i class="fa-solid fa-calculator text-slate-400"></i>
                    </div>
                    <div class="text-sm font-extrabold text-slate-900 dark:text-slate-100 font-mono tabular-nums tracking-tight">
                        Tarif/Jam = (ODR &divide; 24) &times; Bobot%
                    </div>
                </div>

                <!-- Pengingat Singkat Tenang -->
                <div class="flex items-start gap-2.5 p-3 rounded-lg bg-blue-50/50 dark:bg-blue-950/20 border border-blue-100/70 dark:border-blue-900/40 text-slate-600 dark:text-slate-400">
                    <i class="fa-solid fa-shield-halved text-blue-500 text-xs mt-0.5 shrink-0"></i>
                    <p class="text-[11px] leading-relaxed">
                        Data historis terkunci — perubahan hanya berlaku untuk perhitungan baru.
                    </p>
                </div>

                <!-- Tombol Aksi Simpan & Reset -->
                <div class="space-y-2 pt-1">
                    <button type="button" onclick="confirmSaveBobot(event)" 
                            class="w-full h-11 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-xs cursor-pointer transition focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Pengaturan Bobot</span>
                    </button>

                    <button type="button" onclick="confirmResetBobot(event)" 
                            class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold text-xs flex items-center justify-center gap-2 transition cursor-pointer">
                        <i class="fa-solid fa-rotate-left text-slate-400"></i>
                        <span>Reset Default</span>
                    </button>
                </div>
            </div>

            <!-- 2. Kartu Live Simulator (Langsung Terlihat Saat Edit Bobot) -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800/80">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-teal-50 dark:bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">Live Simulator</h4>
                    </div>
                    <span class="text-[10px] font-mono text-slate-400 dark:text-slate-500">24 Jam Standar</span>
                </div>

                <!-- Dropdown Pilih Armada Rig (Tampil ODR/hari) -->
                <div class="space-y-1">
                    <label class="text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">PILIH ARMADA RIG:</label>
                    <select id="simRigSelect" onchange="onSimRigChange()" 
                            class="w-full h-9 px-2.5 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <?php foreach ($rigs as $r): ?>
                            <option value="<?= (float)$r['odr'] ?>" data-kode="<?= esc($r['kode']) ?>">
                                <?= esc($r['kode']) ?> &bull; Rp <?= number_format((float)$r['odr'], 0, ',', '.') ?>/hari
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 3 Input Kecil Sejajar: OPS (j), MIRU (j), SBWC (j) -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <span>ALOKASI JAM:</span>
                        <span id="simTotalJamLabel" class="text-slate-800 dark:text-slate-200 font-bold tabular-nums">24.0 Jam</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="text-[10px] text-slate-400 dark:text-slate-500 block font-mono">OPS (j)</label>
                            <input type="number" id="simJamOps" value="12" step="0.5" min="0" max="24" oninput="updateSimulatorLive()"
                                   class="w-full h-8 px-2 text-right font-mono text-xs font-bold tabular-nums rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 dark:text-slate-500 block font-mono">MIRU (j)</label>
                            <input type="number" id="simJamMiru" value="4" step="0.5" min="0" max="24" oninput="updateSimulatorLive()"
                                   class="w-full h-8 px-2 text-right font-mono text-xs font-bold tabular-nums rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-400 dark:text-slate-500 block font-mono">SBWC (j)</label>
                            <input type="number" id="simJamSbwc" value="8" step="0.5" min="0" max="24" oninput="updateSimulatorLive()"
                                   class="w-full h-8 px-2 text-right font-mono text-xs font-bold tabular-nums rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        </div>
                    </div>
                </div>

                <!-- Kotak Hasil Estimasi Pendapatan Harian (Rp ...) -->
                <div class="p-3.5 rounded-xl bg-slate-900 text-white space-y-1.5 shadow-xs">
                    <div class="flex items-center justify-between text-[10px] text-slate-400 uppercase font-mono tracking-wider">
                        <span>ESTIMASI PENDAPATAN HARIAN</span>
                        <span id="simOpsMiruRevenueLabel" class="text-teal-400 font-medium">OPS+MIRU: Rp 0</span>
                    </div>
                    <div id="simTotalRevenueLabel" class="text-xl sm:text-2xl font-extrabold text-white font-mono tabular-nums tracking-tight">
                        Rp 0
                    </div>
                    <div class="text-[10px] text-slate-400 font-mono pt-1.5 border-t border-slate-800 flex items-center justify-between">
                        <span>Tarif Basis ODR:</span>
                        <span id="simHourlyRateLabel" class="text-slate-300 tabular-nums">Rp 0 / jam</span>
                    </div>
                </div>

            </div>

        </div>

    </div>
</form>
