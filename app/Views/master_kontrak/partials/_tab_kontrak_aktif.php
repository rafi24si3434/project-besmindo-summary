<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- TAB 1: DAFTAR KONTRAK AKTIF (GRID CARD MINIMALIS & SCAN-FRIENDLY)   -->
<!-- Grid 1/2/3 kolom, zero horizontal scroll, tanpa teks terpotong       -->
<!-- ══════════════════════════════════════════════════════════════════════ -->

<?php if (empty($kontrakList)): ?>
    <div class="mk-surface-card p-10 sm:p-12 text-center space-y-3 rounded-2xl border border-slate-200 dark:border-slate-800">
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
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3.5 sm:gap-4" id="kontrakContainer">
        <?php foreach ($kontrakList as $k): ?>
            <?php
            $sisaHari = (int)$k['sisa_hari'];
            $isAkanHabis = ($k['status_dinamis'] === 'Akan Habis');

            if ($isAkanHabis) {
                $badgeCls = 'bg-amber-50 text-amber-700 border-amber-200/80 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/30';
                $badgeDot = 'bg-amber-500';
                $statusLabel = "Akan Habis • {$sisaHari}h";
            } else {
                $badgeCls = 'bg-emerald-50 text-emerald-700 border-emerald-200/80 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30';
                $badgeDot = 'bg-emerald-500';
                $statusLabel = "Aktif • {$sisaHari}h";
            }

            $rigCodes = [];
            foreach ($k['rigs'] as $r) {
                $rigCodes[] = strtoupper($r['kode_rig']);
            }
            $rigSearchData = implode(' ', $rigCodes);
            $searchString = strtolower($k['nomor_kontrak'] . ' ' . $k['nama_kontrak'] . ' ' . $k['klien'] . ' ' . $rigSearchData);
            ?>

            <!-- Contract Card -->
            <div class="kontrak-card bg-white dark:bg-[#0c1018] rounded-2xl border border-slate-200 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/[0.16] p-4 flex flex-col gap-3.5 transition-all duration-200 shadow-sm hover:shadow"
                 data-status="<?= $k['status_dinamis'] ?>"
                 data-rigs="<?= esc($rigSearchData) ?>"
                 data-search="<?= esc($searchString) ?>">

                <!-- 1. Header: Nomor Kontrak + Status -->
                <div class="flex items-center justify-between gap-2 min-w-0">
                    <span class="font-mono text-[11px] sm:text-xs font-bold text-slate-800 dark:text-slate-200 truncate flex items-center gap-1.5 min-w-0" title="<?= esc($k['nomor_kontrak']) ?>">
                        <i class="fa-solid fa-file-signature text-blue-500 text-[10px] shrink-0"></i>
                        <span class="truncate"><?= esc($k['nomor_kontrak']) ?></span>
                    </span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-mono font-bold border shrink-0 whitespace-nowrap <?= $badgeCls ?>">
                        <span class="w-1.5 h-1.5 rounded-full <?= $badgeDot ?>"></span>
                        <?= $statusLabel ?>
                    </span>
                </div>

                <!-- 2. Nama Kontrak + Klien -->
                <div class="min-w-0 space-y-1">
                    <h3 class="text-[13px] font-bold text-slate-900 dark:text-white leading-snug line-clamp-2 min-h-[2.4rem]" title="<?= esc($k['nama_kontrak']) ?>">
                        <?= esc($k['nama_kontrak']) ?>
                    </h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate flex items-center gap-1.5">
                        <i class="fa-regular fa-building text-[10px] text-slate-400 shrink-0"></i>
                        <span class="truncate"><?= esc($k['klien']) ?></span>
                    </p>
                </div>

                <!-- 3. Nilai Pagu & ODR/Hari (grid 2 kolom) -->
                <div class="grid grid-cols-2 gap-3 p-3 rounded-xl bg-slate-50/80 dark:bg-white/[0.03] border border-slate-100 dark:border-white/[0.05]">
                    <div class="min-w-0">
                        <span class="block text-[9.5px] uppercase font-bold tracking-wider text-slate-400 mb-0.5">Nilai Pagu</span>
                        <span class="block text-[11.5px] font-bold font-mono text-slate-900 dark:text-slate-100 tabular-nums truncate"
                              title="<?= (float)($k['nilai_kontrak'] ?? 0) > 0 ? 'Rp ' . number_format((float)$k['nilai_kontrak'], 0, ',', '.') : '-' ?>">
                            <?= (float)($k['nilai_kontrak'] ?? 0) > 0 ? 'Rp ' . number_format((float)$k['nilai_kontrak'], 0, ',', '.') : '-' ?>
                        </span>
                    </div>
                    <div class="min-w-0 text-right">
                        <span class="block text-[9.5px] uppercase font-bold tracking-wider text-slate-400 mb-0.5">ODR / Hari</span>
                        <span class="block text-[11.5px] font-bold font-mono text-emerald-600 dark:text-emerald-400 tabular-nums truncate"
                              title="Rp <?= number_format($k['total_odr_harian'], 0, ',', '.') ?>">
                            Rp <?= number_format($k['total_odr_harian'], 0, ',', '.') ?>
                        </span>
                    </div>
                </div>

                <!-- 4. Periode & Progress -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2 text-[10.5px] font-mono text-slate-500 dark:text-slate-400">
                        <span class="truncate"><?= date('d M Y', strtotime($k['tanggal_mulai'])) ?> &ndash; <?= date('d M Y', strtotime($k['tanggal_selesai'])) ?></span>
                        <span class="font-bold text-slate-700 dark:text-slate-300 tabular-nums shrink-0"><?= $k['persen_berjalan'] ?>%</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-200/80 dark:bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full rounded-full <?= $isAkanHabis ? 'bg-amber-500' : 'bg-blue-600 dark:bg-blue-500' ?> transition-all duration-300"
                             style="width: <?= min(100, $k['persen_berjalan']) ?>%"></div>
                    </div>
                </div>

                <!-- 5. Armada Rig -->
                <div class="space-y-1.5">
                    <span class="block text-[9.5px] font-mono text-slate-400 uppercase font-bold tracking-wider">
                        Armada Rig (<?= count($k['rigs']) ?>)
                    </span>
                    <div class="flex items-center gap-1.5 flex-wrap min-h-[1.5rem]">
                        <?php if (empty($k['rigs'])): ?>
                            <span class="text-[11px] text-slate-400 italic">Belum ada rig terpasang</span>
                        <?php else: ?>
                            <?php foreach ($k['rigs'] as $rig): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10.5px] font-mono font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700/60"
                                      title="<?= esc($rig['nama_rig']) ?> (ODR: Rp <?= number_format($rig['odr'], 0, ',', '.') ?>/hr)">
                                    <img src="<?= base_url('assets/img/bms_emblem_transparent.png') ?>" alt="BMS" class="w-3 h-3 object-contain inline-block shrink-0">
                                    <span><?= esc($rig['kode_rig']) ?></span>
                                </span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 6. Footer Aksi -->
                <div class="pt-3 mt-auto border-t border-slate-100 dark:border-slate-800 flex items-center gap-2">
                    <button type="button"
                            onclick="openModalKelolaKontrak(<?= (int)$k['id'] ?>)"
                            class="flex-1 h-9 px-3 rounded-lg bg-slate-900 hover:bg-slate-800 dark:bg-blue-600 dark:hover:bg-blue-500 active:scale-[0.98] text-white font-bold text-[11.5px] flex items-center justify-center gap-1.5 transition cursor-pointer shadow-sm whitespace-nowrap">
                        <i class="fa-solid fa-sliders text-[11px]"></i>
                        <span>Kelola</span>
                    </button>
                    <button type="button"
                            onclick="konfirmasiArsipkanKontrak(<?= (int)$k['id'] ?>, '<?= esc($k['nomor_kontrak'], 'js') ?>')"
                            class="h-9 px-3 rounded-lg border border-slate-200 hover:border-amber-400 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-50/50 dark:hover:bg-amber-500/10 active:scale-[0.98] font-semibold text-[11.5px] flex items-center gap-1.5 transition cursor-pointer whitespace-nowrap shrink-0"
                            title="Selesaikan &amp; Arsipkan Kontrak (EOC / Kontrak Baru)">
                        <i class="fa-solid fa-box-archive text-[11px]"></i>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
