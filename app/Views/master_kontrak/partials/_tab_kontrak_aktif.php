<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- TAB 1: DAFTAR KONTRAK AKTIF (GRID CARD MINIMALIS & SCAN-FRIENDLY)   -->
<!-- Menampilkan HANYA kontrak aktif dalam format grid 3-kolom yang padat -->
<!-- ══════════════════════════════════════════════════════════════════════ -->

<?php if (empty($kontrakList)): ?>
    <div class="mk-surface-card p-12 text-center space-y-3 rounded-2xl border border-slate-200 dark:border-slate-800">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-500/10 text-blue-500 flex items-center justify-center text-2xl">
            <i class="fa-solid fa-file-contract"></i>
        </div>
        <h3 class="text-base font-bold text-slate-800 dark:text-slate-100">Tidak Ada Kontrak Aktif Berjalan</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 max-w-md mx-auto">
            Seluruh kontrak saat ini telah selesai atau diarsipkan. Silakan daftarkan kontrak baru untuk memulai pemantauan armada.
        </p>
        <button type="button" onclick="openModalTambahKontrak()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs cursor-pointer shadow-sm">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kontrak Baru</span>
        </button>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4" id="kontrakContainer">
        <?php foreach ($kontrakList as $k): ?>
            <?php
            $sisaHari = (int)$k['sisa_hari'];
            $isAkanHabis = ($k['status_dinamis'] === 'Akan Habis');

            // Badge Status
            if ($isAkanHabis) {
                $badgeCls = 'bg-amber-50 text-amber-700 border-amber-200/80 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/30 animate-pulse';
                $badgeDot = 'bg-amber-500';
                $statusLabel = "Akan Habis • Sisa {$sisaHari} Hari";
            } else {
                $badgeCls = 'bg-emerald-50 text-emerald-700 border-emerald-200/80 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30';
                $badgeDot = 'bg-emerald-500';
                $statusLabel = "Aktif • Sisa {$sisaHari} Hari";
            }

            // Kumpulkan kode rig untuk quick search data
            $rigCodes = [];
            foreach ($k['rigs'] as $r) {
                $rigCodes[] = strtoupper($r['kode_rig']);
            }
            $rigSearchData = implode(' ', $rigCodes);
            $searchString = strtolower($k['nomor_kontrak'] . ' ' . $k['nama_kontrak'] . ' ' . $k['klien'] . ' ' . $rigSearchData);
            ?>

            <!-- Minimalist Contract Card -->
            <div class="kontrak-card bg-white dark:bg-[#0c1018] rounded-2xl border border-slate-200/80 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/[0.18] p-5 flex flex-col justify-between space-y-4 transition-all duration-200 shadow-sm hover:shadow"
                 data-status="<?= $k['status_dinamis'] ?>"
                 data-rigs="<?= esc($rigSearchData) ?>"
                 data-search="<?= esc($searchString) ?>">

                <!-- Top Section -->
                <div class="space-y-3">
                    <!-- 1. Header Card: Nomor Kontrak, Badge Status & Klien -->
                    <div class="space-y-1.5 border-b border-slate-100 dark:border-slate-800/80 pb-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200 tracking-tight flex items-center gap-1.5" title="<?= esc($k['nomor_kontrak']) ?>">
                                <i class="fa-solid fa-file-signature text-blue-500 text-[11px]"></i>
                                <?= esc($k['nomor_kontrak']) ?>
                            </span>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10.5px] font-mono font-bold border <?= $badgeCls ?>">
                                <span class="w-1.5 h-1.5 rounded-full <?= $badgeDot ?>"></span>
                                <?= $statusLabel ?>
                            </span>
                        </div>

                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate flex items-center gap-1.5">
                            <i class="fa-regular fa-building text-[10px] text-slate-400"></i>
                            <span><?= esc($k['klien']) ?></span>
                        </p>
                    </div>

                    <!-- 2. Judul Kontrak (Maks 2 Baris) -->
                    <div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white line-clamp-2 leading-snug min-h-[2.5rem]" title="<?= esc($k['nama_kontrak']) ?>">
                            <?= esc($k['nama_kontrak']) ?>
                        </h3>
                    </div>

                    <!-- 3. Info Finansial & Periode -->
                    <div class="p-3 rounded-xl bg-slate-50/80 dark:bg-white/[0.03] border border-slate-100 dark:border-white/[0.05] space-y-2.5">
                        <div class="grid grid-cols-2 gap-2 text-xs font-mono">
                            <div>
                                <span class="text-[10px] uppercase font-semibold text-slate-400 block tracking-wider">Nilai Pagu</span>
                                <span class="font-bold text-slate-900 dark:text-slate-100 tabular-nums">
                                    <?= (float)($k['nilai_kontrak'] ?? 0) > 0 ? 'Rp ' . number_format((float)$k['nilai_kontrak'], 0, ',', '.') : '-' ?>
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] uppercase font-semibold text-slate-400 block tracking-wider">Total ODR / Hari</span>
                                <span class="font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">
                                    Rp <?= number_format($k['total_odr_harian'], 0, ',', '.') ?>
                                </span>
                            </div>
                        </div>

                        <!-- Periode & Progress Bar -->
                        <div class="space-y-1.5 pt-1 border-t border-slate-200/60 dark:border-white/[0.05]">
                            <div class="flex items-center justify-between text-[10.5px] font-mono text-slate-500 dark:text-slate-400">
                                <span><?= date('d M Y', strtotime($k['tanggal_mulai'])) ?> &ndash; <?= date('d M Y', strtotime($k['tanggal_selesai'])) ?></span>
                                <span class="font-bold text-slate-700 dark:text-slate-300 tabular-nums"><?= $k['persen_berjalan'] ?>%</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-200/80 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full rounded-full <?= $isAkanHabis ? 'bg-amber-500' : 'bg-blue-600 dark:bg-blue-500' ?> transition-all duration-300"
                                     style="width: <?= min(100, $k['persen_berjalan']) ?>%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Daftar Rig Terhubung (Compact Pills) -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-[10.5px] font-mono text-slate-400 uppercase font-semibold tracking-wider">
                            <span>Armada Rig (<?= count($k['rigs']) ?>):</span>
                        </div>
                        <div class="flex items-center gap-1.5 flex-wrap min-h-[1.75rem]">
                            <?php if (empty($k['rigs'])): ?>
                                <span class="text-xs text-slate-400 italic">Belum ada rig terpasang</span>
                            <?php else: ?>
                                <?php foreach ($k['rigs'] as $rig): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-[11px] font-mono font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700/60"
                                          title="<?= esc($rig['nama_rig']) ?> (ODR: Rp <?= number_format($rig['odr'], 0, ',', '.') ?>/hr)">
                                        <img src="<?= base_url('assets/img/bms_emblem_transparent.png') ?>" alt="BMS" class="w-3.5 h-3.5 object-contain inline-block">
                                        <span><?= esc($rig['kode_rig']) ?></span>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- 5. Footer Aksi Minimalis (Hanya 2 Tombol Bersih) -->
                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center gap-2">
                    <!-- Tombol Utama: Kelola / Detail -->
                    <button type="button" 
                            onclick="openModalKelolaKontrak(<?= (int)$k['id'] ?>)" 
                            class="flex-1 h-9 px-3.5 rounded-xl bg-slate-900 hover:bg-slate-800 dark:bg-blue-600 dark:hover:bg-blue-500 active:scale-[0.98] text-white font-bold text-xs flex items-center justify-center gap-2 transition-all cursor-pointer shadow-sm">
                        <i class="fa-solid fa-sliders text-xs"></i>
                        <span>Kelola / Detail</span>
                    </button>

                    <!-- Tombol Sekunder / Ikon: Selesaikan & Arsipkan -->
                    <button type="button" 
                            onclick="konfirmasiArsipkanKontrak(<?= (int)$k['id'] ?>, '<?= esc($k['nomor_kontrak'], 'js') ?>')" 
                            class="h-9 px-3 rounded-xl border border-slate-200 hover:border-amber-400 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-50/50 dark:hover:bg-amber-500/10 active:scale-[0.98] font-semibold text-xs flex items-center gap-1.5 transition-all cursor-pointer"
                            title="Selesaikan &amp; Arsipkan Kontrak (EOC / Kontrak Baru)">
                        <i class="fa-solid fa-box-archive text-xs"></i>
                        <span class="hidden sm:inline">Arsipkan</span>
                    </button>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
