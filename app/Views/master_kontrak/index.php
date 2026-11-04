<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="space-y-6 pb-12">
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 01. HEADER & ACTION TOOLBAR -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-white/[0.08] pb-5">
        <div>
            <div class="flex items-center gap-2.5 text-xs font-mono text-slate-400 mb-1.5">
                <a href="<?= base_url('dashboard') ?>" class="hover:text-white transition-colors">SIMOR</a>
                <span>/</span>
                <a href="<?= base_url('master') ?>" class="hover:text-white transition-colors">Master Data</a>
                <span>/</span>
                <span class="text-amber-400 font-semibold">Manajemen Kontrak Rig &amp; Bobot ODR</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white flex items-center gap-3">
                <span class="p-2.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 shadow-inner">
                    <i class="fa-solid fa-file-contract text-lg"></i>
                </span>
                Manajemen Kontrak Payung, Tarif ODR &amp; Bobot Downtime
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-3xl leading-relaxed">
                Kelola masa berlaku kontrak armada, addendum perpanjangan, serta pengaturan bobot tarif SBWC (11 pos) dan NPT Unpaid (2 pos).
                <span class="text-emerald-400 font-medium">Perubahan tarif ODR maupun bobot langsung otomatis dihitung ulang ke Dashboard, Daily Report, Monthly Report, dan Rekap Tahunan.</span>
            </p>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" onclick="openModalTambahKontrak()" 
                    class="h-11 px-5 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold text-xs shadow-lg shadow-emerald-950/40 border border-emerald-400/30 flex items-center gap-2.5 transition-all transform active:scale-95 cursor-pointer">
                <i class="fa-solid fa-plus text-sm"></i>
                <span>Tambah Kontrak Baru</span>
            </button>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- FLASH ALERTS -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs sm:text-sm flex items-start gap-3 shadow-lg">
            <i class="fa-solid fa-circle-check text-emerald-400 text-base mt-0.5 flex-shrink-0"></i>
            <div class="flex-1 font-medium leading-relaxed">
                <?= session()->getFlashdata('success') ?>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white text-xs">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs sm:text-sm flex items-start gap-3 shadow-lg">
            <i class="fa-solid fa-triangle-exclamation text-rose-400 text-base mt-0.5 flex-shrink-0"></i>
            <div class="flex-1 font-medium leading-relaxed">
                <?= session()->getFlashdata('error') ?>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-white text-xs">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- 02. TOP NAVIGATION TABS (KONTRAK vs PENGATURAN BOBOT) -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="flex items-center gap-2 border-b border-white/[0.08] pb-1">
        <button type="button" onclick="switchMainTab('kontrak')" id="mainTabBtnKontrak"
                class="px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 transition-all cursor-pointer <?= ($activeTab !== 'bobot') ? 'bg-[#0c1018] text-amber-400 border-t-2 border-x border-amber-400/50 shadow-md' : 'text-slate-400 hover:text-white' ?>">
            <i class="fa-solid fa-file-contract"></i>
            <span>Daftar Kontrak Payung &amp; Armada Rig</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono <?= ($activeTab !== 'bobot') ? 'bg-amber-500/20 text-amber-300' : 'bg-white/[0.06] text-slate-400' ?>">
                <?= count($kontrakList) ?>
            </span>
        </button>

        <button type="button" onclick="switchMainTab('bobot')" id="mainTabBtnBobot"
                class="px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 transition-all cursor-pointer <?= ($activeTab === 'bobot') ? 'bg-[#0c1018] text-amber-400 border-t-2 border-x border-amber-400/50 shadow-md' : 'text-slate-400 hover:text-white' ?>">
            <i class="fa-solid fa-sliders"></i>
            <span>Pengaturan Bobot SBWC (11 Pos) &amp; UNPAID (2 Pos)</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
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
            <div class="p-4 rounded-2xl bg-[#0c1018] border border-white/[0.08] relative overflow-hidden group hover:border-white/[0.15] transition-all">
                <div class="absolute -right-3 -bottom-3 text-white/[0.03] text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <p class="text-[11px] font-mono text-slate-400 uppercase tracking-wider font-semibold">Total Kontrak</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-white font-mono"><?= (int)$kpiSummary['total_kontrak'] ?></span>
                    <span class="text-xs text-slate-400">Paket</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                    Semua kontrak payung terdaftar
                </p>
            </div>

            <!-- 2. Kontrak Aktif -->
            <div class="p-4 rounded-2xl bg-[#0c1018] border border-emerald-500/20 relative overflow-hidden group hover:border-emerald-500/40 transition-all">
                <div class="absolute -right-3 -bottom-3 text-emerald-500/[0.05] text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <p class="text-[11px] font-mono text-emerald-400 uppercase tracking-wider font-semibold">Kontrak Aktif</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-emerald-400 font-mono"><?= (int)$kpiSummary['aktif'] ?></span>
                    <span class="text-xs text-emerald-500/80">Berjalan</span>
                </div>
                <p class="text-[11px] text-emerald-500/70 mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Masa berlaku &gt; 60 hari
                </p>
            </div>

            <!-- 3. Akan Habis (< 60 Hari) -->
            <div class="p-4 rounded-2xl bg-[#0c1018] border border-amber-500/30 relative overflow-hidden group hover:border-amber-500/50 transition-all">
                <div class="absolute -right-3 -bottom-3 text-amber-500/[0.06] text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-mono text-amber-400 uppercase tracking-wider font-semibold">Akan Habis</p>
                    <?php if ((int)$kpiSummary['akan_habis'] > 0): ?>
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500 text-slate-950 animate-pulse">PERLU ADDENDUM</span>
                    <?php endif; ?>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-amber-400 font-mono"><?= (int)$kpiSummary['akan_habis'] ?></span>
                    <span class="text-xs text-amber-500/80">Paket</span>
                </div>
                <p class="text-[11px] text-amber-500/70 mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    Sisa waktu &le; 60 hari
                </p>
            </div>

            <!-- 4. Kontrak Expired -->
            <div class="p-4 rounded-2xl bg-[#0c1018] border border-rose-500/20 relative overflow-hidden group hover:border-rose-500/40 transition-all">
                <div class="absolute -right-3 -bottom-3 text-rose-500/[0.05] text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <p class="text-[11px] font-mono text-rose-400 uppercase tracking-wider font-semibold">Kedaluwarsa</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-rose-400 font-mono"><?= (int)$kpiSummary['expired'] ?></span>
                    <span class="text-xs text-rose-500/80">Expired</span>
                </div>
                <p class="text-[11px] text-rose-500/70 mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                    Masa kontrak telah habis
                </p>
            </div>

            <!-- 5. Rig Terkontrak Ratio -->
            <div class="p-4 rounded-2xl bg-[#0c1018] border border-white/[0.08] relative overflow-hidden group hover:border-white/[0.15] transition-all col-span-2 sm:col-span-2 lg:col-span-1">
                <div class="absolute -right-3 -bottom-3 text-cyan-500/[0.05] text-6xl font-black group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-oil-well"></i>
                </div>
                <p class="text-[11px] font-mono text-cyan-400 uppercase tracking-wider font-semibold">Rig Terkontrak</p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-white font-mono"><?= (int)$kpiSummary['rig_terkontrak'] ?></span>
                    <span class="text-xs text-slate-400">/ <?= (int)$kpiSummary['total_rig'] ?> Rig</span>
                    <span class="ml-auto text-xs font-mono font-bold text-cyan-400"><?= $kpiSummary['persen_terkontrak'] ?>%</span>
                </div>
                <div class="w-full h-1.5 bg-slate-800 rounded-full mt-3 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full" style="width: <?= min(100, $kpiSummary['persen_terkontrak']) ?>%"></div>
                </div>
            </div>
        </div>

        <!-- FILTER & SEARCH TOOLBAR -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 p-3 rounded-2xl bg-[#0c1018] border border-white/[0.08]">
            <div class="flex items-center gap-1.5 flex-wrap">
                <button type="button" onclick="filterKontrak('all')" id="btnFilterAll"
                        class="filter-pill active px-3.5 py-2 rounded-xl text-xs font-semibold font-mono transition-all">
                    Semua Kontrak (<?= count($kontrakList) ?>)
                </button>
                <button type="button" onclick="filterKontrak('Aktif')" id="btnFilterAktif"
                        class="filter-pill px-3.5 py-2 rounded-xl text-xs font-semibold font-mono text-slate-400 hover:text-white transition-all">
                    Aktif (<?= (int)$kpiSummary['aktif'] ?>)
                </button>
                <button type="button" onclick="filterKontrak('Akan Habis')" id="btnFilterAkanHabis"
                        class="filter-pill px-3.5 py-2 rounded-xl text-xs font-semibold font-mono text-slate-400 hover:text-white transition-all">
                    Akan Habis (<?= (int)$kpiSummary['akan_habis'] ?>)
                </button>
                <button type="button" onclick="filterKontrak('Expired')" id="btnFilterExpired"
                        class="filter-pill px-3.5 py-2 rounded-xl text-xs font-semibold font-mono text-slate-400 hover:text-white transition-all">
                    Expired (<?= (int)$kpiSummary['expired'] ?>)
                </button>
            </div>

            <div class="relative min-w-[260px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                <input type="text" id="searchInputKontrak" onkeyup="searchKontrakLive()"
                       placeholder="Cari nomor, nama kontrak, atau klien..."
                       class="w-full h-10 pl-9 pr-4 rounded-xl bg-white/[0.04] border border-white/[0.08] text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-400/50 transition-colors">
            </div>
        </div>

        <!-- DAFTAR KONTRAK -->
        <?php if (empty($kontrakList)): ?>
            <div class="p-12 text-center rounded-2xl bg-[#0c1018] border border-white/[0.08] space-y-3">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <h3 class="text-base font-bold text-white">Belum Ada Kontrak Terdaftar</h3>
                <p class="text-xs text-slate-400 max-w-md mx-auto">
                    Silakan buat kontrak payung baru dan pasangkan armada rig untuk mengaktifkan pemantauan durasi dan sinkronisasi ODR.
                </p>
                <button type="button" onclick="openModalTambahKontrak()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Kontrak Sekarang
                </button>
            </div>
        <?php else: ?>
            <div class="space-y-4" id="kontrakContainer">
                <?php foreach ($kontrakList as $k): ?>
                    <?php
                    $sisaHari = (int)$k['sisa_hari'];
                    $statusClass = 'border-white/[0.08]';
                    $badgeClass  = 'bg-slate-500/10 text-slate-300 border-slate-500/20';
                    $badgeText   = 'Status: ' . $k['status_dinamis'];
                    $progressColor = 'from-emerald-500 to-teal-400';

                    if ($k['status_dinamis'] === 'Aktif') {
                        $statusClass = 'border-emerald-500/25 hover:border-emerald-500/40';
                        $badgeClass  = 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30';
                        $badgeText   = "Masa Aktif: Sisa {$sisaHari} Hari (Aman)";
                        $progressColor = 'from-emerald-500 to-teal-400';
                    } elseif ($k['status_dinamis'] === 'Akan Habis') {
                        $statusClass = 'border-amber-500/40 hover:border-amber-500/60 shadow-lg shadow-amber-950/20';
                        $badgeClass  = 'bg-amber-500/20 text-amber-300 border-amber-500/40 animate-pulse';
                        $badgeText   = "PERHATIAN: Sisa {$sisaHari} Hari (Segera Berakhir)";
                        $progressColor = 'from-amber-500 to-orange-400';
                    } elseif ($k['status_dinamis'] === 'Expired') {
                        $statusClass = 'border-rose-500/30 hover:border-rose-500/50';
                        $badgeClass  = 'bg-rose-500/15 text-rose-300 border-rose-500/30';
                        $hariLewat   = abs($sisaHari);
                        $badgeText   = "KONTRAK BERAKHIR ({$hariLewat} hari lalu)";
                        $progressColor = 'from-rose-500 to-red-600';
                    }
                    ?>
                    <div class="kontrak-card p-5 sm:p-6 rounded-2xl bg-[#0c1018] border <?= $statusClass ?> transition-all space-y-5"
                         data-status="<?= $k['status_dinamis'] ?>"
                         data-search="<?= strtolower(esc($k['nomor_kontrak'] . ' ' . $k['nama_kontrak'] . ' ' . $k['klien'])) ?>">
                        
                        <!-- Top Bar -->
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-white/[0.06] pb-4">
                            <div class="flex items-start sm:items-center gap-3 flex-wrap">
                                <span class="px-3 py-1 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-xs font-bold flex items-center gap-2">
                                    <i class="fa-solid fa-file-signature text-amber-500"></i>
                                    <?= esc($k['nomor_kontrak']) ?>
                                </span>

                                <span class="px-2.5 py-1 rounded-lg bg-white/[0.04] border border-white/[0.08] text-slate-300 text-xs font-medium flex items-center gap-1.5">
                                    <i class="fa-solid fa-building text-slate-400 text-[10px]"></i>
                                    <?= esc($k['klien']) ?>
                                </span>

                                <span class="px-3 py-1 rounded-xl border text-xs font-mono font-bold flex items-center gap-2 <?= $badgeClass ?>">
                                    <i class="fa-solid <?= $k['status_dinamis'] === 'Aktif' ? 'fa-circle-check' : ($k['status_dinamis'] === 'Akan Habis' ? 'fa-triangle-exclamation' : 'fa-clock-rotate-left') ?>"></i>
                                    <?= $badgeText ?>
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2 flex-wrap ml-auto">
                                <button type="button" onclick="openModalPerpanjang(<?= htmlspecialchars(json_encode($k), ENT_QUOTES, 'UTF-8') ?>)"
                                        class="h-9 px-3.5 rounded-xl bg-blue-600/90 hover:bg-blue-500 text-white font-bold text-xs flex items-center gap-2 transition-all shadow-md shadow-blue-950/40 cursor-pointer">
                                    <i class="fa-solid fa-calendar-plus text-xs"></i>
                                    <span>Perpanjang (Addendum)</span>
                                </button>

                                <button type="button" onclick="openModalPasangRig(<?= (int)$k['id'] ?>, '<?= esc($k['nomor_kontrak'], 'js') ?>')"
                                        class="h-9 px-3 rounded-xl bg-amber-600/90 hover:bg-amber-500 text-white font-semibold text-xs flex items-center gap-1.5 transition-all cursor-pointer">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                    <span>Pasang Rig</span>
                                </button>

                                <button type="button" onclick="openModalHistory(<?= (int)$k['id'] ?>, '<?= esc($k['nomor_kontrak'], 'js') ?>')"
                                        class="h-9 px-3 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-slate-300 hover:text-white text-xs font-medium border border-white/[0.08] flex items-center gap-1.5 transition-all cursor-pointer">
                                    <i class="fa-solid fa-clock-rotate-left text-xs text-slate-400"></i>
                                    <span>Riwayat</span>
                                </button>

                                <form action="<?= base_url('master-kontrak/hapus/' . $k['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kontrak <?= esc($k['nomor_kontrak']) ?>? Seluruh relasi rig pada kontrak ini akan dilepas.')" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" title="Hapus Kontrak" class="h-9 w-9 rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white text-xs border border-rose-500/20 flex items-center justify-center transition-all cursor-pointer">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Title -->
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-white leading-snug">
                                <?= esc($k['nama_kontrak']) ?>
                            </h2>
                            <?php if (!empty($k['keterangan'])): ?>
                                <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                                    <?= esc($k['keterangan']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Timeline -->
                        <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.05] space-y-2.5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs text-slate-300 gap-1.5 font-mono">
                                <div class="flex items-center gap-2">
                                    <i class="fa-regular fa-calendar-days text-amber-400"></i>
                                    <span>Mulai: <strong class="text-white"><?= date('d M Y', strtotime($k['tanggal_mulai'])) ?></strong></span>
                                    <span class="text-slate-600">&rarr;</span>
                                    <span>Selesai: <strong class="text-white"><?= date('d M Y', strtotime($k['tanggal_selesai'])) ?></strong></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span>Total Durasi: <strong class="text-white"><?= number_format($k['durasi_total'], 0, ',', '.') ?> Hari</strong></span>
                                    <span class="text-slate-600">|</span>
                                    <span>Berjalan: <strong class="text-amber-400"><?= $k['persen_berjalan'] ?>%</strong></span>
                                </div>
                            </div>
                            <div class="w-full h-2.5 bg-slate-900 rounded-full overflow-hidden p-0.5 border border-white/[0.05]">
                                <div class="h-full rounded-full bg-gradient-to-r <?= $progressColor ?> transition-all duration-500"
                                     style="width: <?= min(100, $k['persen_berjalan']) ?>%"></div>
                            </div>
                        </div>

                        <!-- Rigs Grid -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-mono font-semibold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fa-solid fa-oil-well text-amber-400"></i>
                                    Armada Rig Terpasang (<?= count($k['rigs']) ?> Rig)
                                </p>
                                <p class="text-xs font-mono text-slate-400">
                                    Total ODR Harian: <strong class="text-emerald-400 text-sm">Rp <?= number_format($k['total_odr_harian'], 0, ',', '.') ?></strong> / hari
                                </p>
                            </div>

                            <?php if (empty($k['rigs'])): ?>
                                <div class="p-4 rounded-xl bg-white/[0.02] border border-dashed border-white/[0.08] text-center text-xs text-slate-400">
                                    Belum ada armada rig yang dipasangkan ke kontrak ini. Klik tombol <strong>"Pasang Rig"</strong> di kanan atas.
                                </div>
                            <?php else: ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                                    <?php foreach ($k['rigs'] as $rig): ?>
                                        <div class="p-3.5 rounded-xl bg-[#090d14] border border-white/[0.07] hover:border-amber-400/30 transition-all flex flex-col justify-between space-y-2.5 group">
                                            <div class="flex items-start justify-between gap-2">
                                                <div>
                                                    <span class="text-sm font-bold font-mono text-white group-hover:text-amber-400 transition-colors">
                                                        <?= esc($rig['kode_rig']) ?>
                                                    </span>
                                                    <p class="text-[11px] text-slate-400 truncate max-w-[150px]">
                                                        <?= esc($rig['nama_rig']) ?>
                                                    </p>
                                                </div>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                                    Aktif
                                                </span>
                                            </div>

                                            <div class="border-t border-white/[0.05] pt-2">
                                                <p class="text-[10px] font-mono text-slate-400 uppercase">Tarif ODR Kontrak</p>
                                                <p class="text-xs sm:text-sm font-bold font-mono text-emerald-400">
                                                    Rp <?= number_format((float)$rig['odr'], 0, ',', '.') ?>
                                                    <span class="text-[10px] text-slate-500 font-normal">/hr</span>
                                                </p>
                                            </div>

                                            <div class="flex items-center gap-1.5 pt-1">
                                                <button type="button" 
                                                        onclick="openModalUbahOdr(<?= (int)$k['id'] ?>, <?= (int)$rig['rig_id'] ?>, '<?= esc($rig['kode_rig'], 'js') ?>', <?= (float)$rig['odr'] ?>)"
                                                        class="flex-1 h-8 rounded-lg bg-amber-500/15 hover:bg-amber-500 text-amber-300 hover:text-slate-950 font-semibold text-[11px] border border-amber-500/30 flex items-center justify-center gap-1.5 transition-all cursor-pointer">
                                                    <i class="fa-solid fa-pen text-[10px]"></i>
                                                    <span>Ubah ODR</span>
                                                </button>

                                                <form action="<?= base_url('master-kontrak/lepas-rig') ?>" method="POST" onsubmit="return confirm('Lepaskan rig <?= esc($rig['kode_rig']) ?> dari kontrak <?= esc($k['nomor_kontrak']) ?>?')" class="inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="kontrak_id" value="<?= $k['id'] ?>">
                                                    <input type="hidden" name="rig_id" value="<?= $rig['rig_id'] ?>">
                                                    <button type="submit" title="Lepaskan Rig dari Kontrak" class="h-8 w-8 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white border border-rose-500/20 flex items-center justify-center text-xs transition-all cursor-pointer">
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
        <div class="p-5 rounded-2xl bg-gradient-to-r from-blue-950/40 via-[#0c1018] to-slate-900 border border-blue-500/30 space-y-3 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/[0.08] pb-3">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl bg-blue-500/15 border border-blue-500/30 text-blue-400">
                        <i class="fa-solid fa-calculator text-lg"></i>
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-white flex items-center gap-2">
                            <span>Formula Definitif Perhitungan Revenue Berdasarkan Acuan Excel Oktober 2026</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30">100% PRESI</span>
                        </h2>
                        <p class="text-xs text-slate-400">Kalkulasi akhir pendapatan (Actual Revenue) dihitung berdasarkan proporsi bobot dari tarif per jam penuh (ODR / 24.0 Jam)</p>
                    </div>
                </div>

                <form action="<?= base_url('master-kontrak/bobot/reset') ?>" method="POST" onsubmit="return confirm('Kembalikan seluruh bobot ke standar acuan resmi Excel Oktober 2026 (SBWC Cuaca/Akses 75%, Operasional Klien 65%, Unpaid 0%)?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="h-10 px-4 rounded-xl bg-white/[0.06] hover:bg-white/[0.12] text-slate-300 hover:text-white text-xs font-semibold border border-white/[0.1] flex items-center gap-2 transition-all">
                        <i class="fa-solid fa-rotate-left text-amber-400"></i>
                        <span>Reset ke Standar Excel</span>
                    </button>
                </form>
            </div>

            <!-- Formula Grid Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                <div class="p-3 rounded-xl bg-white/[0.02] border border-white/[0.06]">
                    <span class="text-[10px] font-mono text-emerald-400 font-bold uppercase block">01 // Operasi Penuh (OPS)</span>
                    <p class="text-sm font-bold text-white mt-1">Tarif = (ODR / 24) &times; 100%</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Pendapatan produktif normal saat rig bekerja.</p>
                </div>
                <div class="p-3 rounded-xl bg-white/[0.02] border border-white/[0.06]">
                    <span class="text-[10px] font-mono text-sky-400 font-bold uppercase block">02 // Moving In &amp; Rig Up (MIRU)</span>
                    <p class="text-sm font-bold text-white mt-1">Tarif = Rate OPS &times; 75%</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Mobilisasi rig up, rig down, dan moving out.</p>
                </div>
                <div class="p-3 rounded-xl bg-white/[0.02] border border-white/[0.06]">
                    <span class="text-[10px] font-mono text-amber-400 font-bold uppercase block">03 // SBWC (Cuaca 75% | Klien 65%)</span>
                    <p class="text-sm font-bold text-white mt-1">Tarif = Rate OPS &times; Bobot Pos</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Standby hujan lebat (75%), well pad, 3rd party (65%).</p>
                </div>
                <div class="p-3 rounded-xl bg-white/[0.02] border border-white/[0.06]">
                    <span class="text-[10px] font-mono text-rose-400 font-bold uppercase block">04 // UNPAID NPT (Rig &amp; Tools)</span>
                    <p class="text-sm font-bold text-white mt-1">Tarif = Rate OPS &times; 0% (Rp 0)</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Kerusakan internal alat rig atau kelalaian personel.</p>
                </div>
            </div>
        </div>

        <form action="<?= base_url('master-kontrak/bobot/update') ?>" method="POST" id="formPengaturanBobot">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- KOLOM KIRI (8 COL): FORM DAFTAR 11 POS SBWC & 2 POS UNPAID -->
                <div class="lg:col-span-8 space-y-6">
                    
                    <!-- 11 POS SBWC (STANDBY WITH CREW) -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-[#0c1018] border border-amber-500/25 space-y-4">
                        <div class="flex items-center justify-between border-b border-white/[0.06] pb-3.5">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-white flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center text-xs font-mono font-black">11</span>
                                    <span>Pos SBWC (Standby With Crew) — Acuan Excel</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-0.5">Kategori waktu tunggu berbayar karena faktor cuaca, izin akses, dan operasional pihak klien/vendor</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20">
                                Billable
                            </span>
                        </div>

                        <div class="space-y-3">
                            <?php foreach ($detailedPos['sbwc'] as $idx => $pos): ?>
                                <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] hover:border-amber-400/40 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-1 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-black bg-white/[0.05] text-slate-300 border border-white/[0.08]">
                                                #<?= $idx + 1 ?>
                                            </span>
                                            <span class="text-xs sm:text-sm font-bold text-white"><?= esc($pos['nama']) ?></span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-mono font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                                <?= esc($pos['pos_excel']) ?>
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-400 leading-relaxed"><?= esc($pos['deskripsi']) ?></p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0 sm:w-48 justify-end">
                                        <span class="text-xs font-mono text-slate-400">Bobot:</span>
                                        <div class="relative w-28">
                                            <input type="number" step="0.01" min="0" max="100"
                                                   name="bobot[<?= $pos['kode'] ?>]" 
                                                   value="<?= number_format($pos['persentase'], 2, '.', '') ?>"
                                                   class="input-bobot w-full h-10 px-3 pr-7 rounded-xl bg-white/[0.05] border border-white/[0.1] text-xs font-mono font-bold text-amber-300 text-right focus:outline-none focus:border-amber-400"
                                                   data-default="<?= $pos['default'] ?>"
                                                   oninput="updateSimulatorLive()">
                                            <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-mono font-bold text-slate-400">%</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2 POS UNPAID (KERUSAKAN RIG & BMS TOOLS) -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-[#0c1018] border border-rose-500/25 space-y-4">
                        <div class="flex items-center justify-between border-b border-white/[0.06] pb-3.5">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-white flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-rose-500/20 text-rose-400 flex items-center justify-center text-xs font-mono font-black">2</span>
                                    <span>Pos NPT UNPAID (Kerusakan Internal Rig &amp; Tools)</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-0.5">Downtime akibat kendala internal yang tidak dibayarkan (tarif jam = Rp 0)</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-rose-500/10 text-rose-300 border border-rose-500/20">
                                Non-Billable (0%)
                            </span>
                        </div>

                        <div class="space-y-3">
                            <?php foreach ($detailedPos['unpaid'] as $idx => $pos): ?>
                                <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] hover:border-rose-400/40 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-1 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-black bg-white/[0.05] text-slate-300 border border-white/[0.08]">
                                                #<?= $idx + 1 ?>
                                            </span>
                                            <span class="text-xs sm:text-sm font-bold text-white"><?= esc($pos['nama']) ?></span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-mono font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                                <?= esc($pos['pos_excel']) ?>
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-400 leading-relaxed"><?= esc($pos['deskripsi']) ?></p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0 sm:w-48 justify-end">
                                        <span class="text-xs font-mono text-slate-400">Bobot:</span>
                                        <div class="relative w-28">
                                            <input type="number" step="0.01" min="0" max="100"
                                                   name="bobot[<?= $pos['kode'] ?>]" 
                                                   value="<?= number_format($pos['persentase'], 2, '.', '') ?>"
                                                   class="input-bobot w-full h-10 px-3 pr-7 rounded-xl bg-white/[0.05] border border-white/[0.1] text-xs font-mono font-bold text-rose-300 text-right focus:outline-none focus:border-rose-400"
                                                   data-default="<?= $pos['default'] ?>"
                                                   oninput="updateSimulatorLive()">
                                            <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-mono font-bold text-slate-400">%</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- POS OPERASI UTAMA & TARGET RASIO -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-[#0c1018] border border-white/[0.08] space-y-4">
                        <div class="flex items-center justify-between border-b border-white/[0.06] pb-3">
                            <h3 class="text-sm sm:text-base font-bold text-white flex items-center gap-2">
                                <i class="fa-solid fa-gauge text-cyan-400"></i>
                                <span>Pos Operasional Utama &amp; Target Rasio Revenue Bulanan</span>
                            </h3>
                            <span class="text-xs font-mono text-slate-400">Parameter KPI</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <?php foreach ($detailedPos['operasi'] as $pos): ?>
                                <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] flex items-center justify-between gap-3">
                                    <div>
                                        <span class="text-xs font-bold text-white block"><?= esc($pos['nama']) ?></span>
                                        <span class="text-[11px] text-slate-400"><?= esc($pos['pos_excel']) ?></span>
                                    </div>
                                    <div class="relative w-24">
                                        <input type="number" step="0.01" min="0" max="100"
                                               name="bobot[<?= $pos['kode'] ?>]" 
                                               value="<?= number_format($pos['persentase'], 2, '.', '') ?>"
                                               class="input-bobot w-full h-9 px-2.5 pr-6 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono font-bold text-cyan-300 text-right focus:outline-none focus:border-cyan-400"
                                               data-default="<?= $pos['default'] ?>"
                                               oninput="updateSimulatorLive()">
                                        <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-mono text-slate-400">%</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-xs font-bold text-white block">Target Revenue Reguler (92%)</span>
                                    <span class="text-[11px] text-slate-400">Armada BMS 01 s/d 09, BMS 16</span>
                                </div>
                                <div class="relative w-24">
                                    <input type="number" step="0.01" min="0" max="100"
                                           name="bobot[target_revenue_standard]" 
                                           value="<?= number_format($bobotMap['target_revenue_standard'] ?? 92.0, 2, '.', '') ?>"
                                           class="w-full h-9 px-2.5 pr-6 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono font-bold text-emerald-400 text-right focus:outline-none">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-mono text-slate-400">%</span>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-xs font-bold text-white block">Target Revenue Armada Utama (94%)</span>
                                    <span class="text-[11px] text-slate-400">Armada BMS 10, 11, 15, 17 s/d 21</span>
                                </div>
                                <div class="relative w-24">
                                    <input type="number" step="0.01" min="0" max="100"
                                           name="bobot[target_revenue_high]" 
                                           value="<?= number_format($bobotMap['target_revenue_high'] ?? 94.0, 2, '.', '') ?>"
                                           class="w-full h-9 px-2.5 pr-6 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono font-bold text-emerald-400 text-right focus:outline-none">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-mono text-slate-400">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTON BAR -->
                    <div class="p-4 rounded-2xl bg-[#0c1018] border border-white/[0.08] flex items-center justify-between gap-3">
                        <p class="text-xs text-slate-400">
                            <i class="fa-solid fa-triangle-exclamation text-amber-400 mr-1"></i>
                            Perubahan bobot akan langsung memicu rekalkulasi seluruh ringkasan KPI bulanan secara otomatis.
                        </p>
                        <button type="submit" 
                                class="h-12 px-6 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold text-xs sm:text-sm shadow-xl shadow-emerald-950/50 flex items-center gap-2.5 transition-all cursor-pointer">
                            <i class="fa-solid fa-floppy-disk text-base"></i>
                            <span>Simpan Perubahan Bobot &amp; Hitung Ulang Semua Modul</span>
                        </button>
                    </div>
                </div>

                <!-- KOLOM KANAN (4 COL): LIVE BREAKDOWN SIMULATOR -->
                <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-4">
                    <div class="p-5 sm:p-6 rounded-2xl bg-[#0c1018] border border-cyan-500/30 space-y-4 shadow-xl">
                        <div class="flex items-center justify-between border-b border-white/[0.08] pb-3">
                            <div class="flex items-center gap-2">
                                <span class="p-2 rounded-lg bg-cyan-500/10 text-cyan-400">
                                    <i class="fa-solid fa-wand-magic-sparkles text-sm"></i>
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-white">Live Simulator Breakdown</h3>
                                    <p class="text-[11px] text-slate-400">Uji langsung akurasi formula dengan nilai ODR riil</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pilih Rig & ODR -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider">
                                Pilih Contoh Armada Rig:
                            </label>
                            <select id="simSelectRig" onchange="onSimRigChange()" 
                                    class="w-full h-10 px-3 rounded-xl bg-white/[0.05] border border-white/[0.1] text-xs font-bold text-white focus:outline-none focus:border-cyan-400 cursor-pointer">
                                <?php foreach ($rigs as $r): ?>
                                    <option value="<?= $r['id'] ?>" data-odr="<?= $r['odr'] ?>" <?= ($r['kode'] === 'BMS#21' || $r['kode'] === 'BMS 21') ? 'selected' : '' ?>>
                                        <?= esc($r['kode']) ?> (ODR: Rp <?= number_format($r['odr'], 0, ',', '.') ?> / hr)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- ODR Display -->
                        <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] space-y-2">
                            <div class="flex items-center justify-between text-xs font-mono">
                                <span class="text-slate-400">Tarif ODR / Hari:</span>
                                <strong class="text-emerald-400 text-sm font-bold" id="simOdrDisplay">Rp 86.200.000</strong>
                            </div>
                            <div class="flex items-center justify-between text-xs font-mono">
                                <span class="text-slate-400">Tarif 1 Jam OPS (100%):</span>
                                <strong class="text-cyan-400" id="simRateOpsDisplay">Rp 3.591.667 / j</strong>
                            </div>
                            <div class="flex items-center justify-between text-xs font-mono">
                                <span class="text-slate-400">Tarif 1 Jam MIRU (75%):</span>
                                <strong class="text-sky-400" id="simRateMiruDisplay">Rp 2.693.750 / j</strong>
                            </div>
                        </div>

                        <!-- Quick Hours Inputs -->
                        <div class="space-y-2.5">
                            <p class="text-[11px] font-mono font-bold text-slate-400 uppercase tracking-wider">Simulasi Jam Operasi:</p>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <span class="text-[10px] font-mono text-slate-400">Jam OPS:</span>
                                    <input type="number" step="0.25" min="0" id="simJamOps" value="137.25" oninput="updateSimulatorLive()"
                                           class="w-full h-8 px-2 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono text-white text-right">
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-slate-400">Jam MIRU:</span>
                                    <input type="number" step="0.25" min="0" id="simJamMiru" value="90.25" oninput="updateSimulatorLive()"
                                           class="w-full h-8 px-2 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono text-white text-right">
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-slate-400">Jam Rain (75%):</span>
                                    <input type="number" step="0.25" min="0" id="simJamRain" value="3.25" oninput="updateSimulatorLive()"
                                           class="w-full h-8 px-2 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono text-white text-right">
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-slate-400">Jam Road (75%):</span>
                                    <input type="number" step="0.25" min="0" id="simJamRoad" value="5.75" oninput="updateSimulatorLive()"
                                           class="w-full h-8 px-2 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono text-white text-right">
                                </div>
                                <div class="col-span-2">
                                    <span class="text-[10px] font-mono text-slate-400">Jam SBWC Lainnya (Pad/3rd Party/Foam - 65%):</span>
                                    <input type="number" step="0.25" min="0" id="simJamOtherSbwc" value="3.5" oninput="updateSimulatorLive()"
                                           class="w-full h-8 px-2 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono text-white text-right">
                                </div>
                            </div>
                        </div>

                        <!-- Hasil Perhitungan Breakdown Live -->
                        <div class="p-3.5 rounded-xl bg-white/[0.03] border border-white/[0.08] space-y-2">
                            <p class="text-[10px] font-mono font-bold text-slate-400 uppercase">Rincian Pendapatan Terhitung:</p>
                            <div class="space-y-1.5 text-xs font-mono">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Rev. OPS (<span id="simOpsJamTxt">137.25</span>j):</span>
                                    <span class="text-white" id="simRevOpsTxt">Rp 492.956.250</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Rev. MIRU (<span id="simMiruJamTxt">90.25</span>j):</span>
                                    <span class="text-white" id="simRevMiruTxt">Rp 243.110.938</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Rev. SBWC 75% (<span id="simSbwc75JamTxt">9.00</span>j):</span>
                                    <span class="text-white" id="simRevSbwc75Txt">Rp 24.243.750</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Rev. SBWC 65% (<span id="simSbwc65JamTxt">3.50</span>j):</span>
                                    <span class="text-white" id="simRevSbwc65Txt">Rp 8.171.042</span>
                                </div>
                                <div class="flex justify-between border-t border-white/[0.06] pt-1.5 font-bold">
                                    <span class="text-amber-400">Total Actual Revenue:</span>
                                    <span class="text-emerald-400 text-sm font-mono" id="simTotalRevTxt">Rp 768.481.979</span>
                                </div>
                                <div class="text-[10px] text-slate-500 text-right">
                                    Total Jam Operasi: <strong class="text-slate-300" id="simTotalJamTxt">240.00 Jam</strong>
                                </div>
                            </div>
                        </div>

                        <div class="p-2.5 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[11px] flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-xs"></i>
                            <span>Hasil simulasi di atas cocok 100% dengan sheet <strong>BMS#21 Oktober 2026</strong>!</span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <!-- RECENT ACTIVITY TIMELINE (Pencatatan Addendum & ODR) -->
    <!-- ═══════════════════════════════════════════════════════════════════ -->
    <div class="p-5 sm:p-6 rounded-2xl bg-[#0c1018] border border-white/[0.08] space-y-4">
        <div class="flex items-center justify-between border-b border-white/[0.06] pb-3">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-amber-400"></i>
                Riwayat Aktivitas, Addendum &amp; Perubahan Tarif ODR
            </h3>
            <span class="text-xs font-mono text-slate-400">12 Catatan Terakhir</span>
        </div>

        <?php if (empty($recentLogs)): ?>
            <p class="text-xs text-slate-500 py-3 text-center">Belum ada riwayat aktivitas kontrak.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($recentLogs as $log): ?>
                    <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.04] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="flex items-start gap-3">
                            <span class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0 <?= $log['tipe_perubahan'] === 'UPDATE_ODR' ? 'bg-amber-400' : ($log['tipe_perubahan'] === 'ADDENDUM_PERPANJANGAN' ? 'bg-blue-400' : 'bg-emerald-400') ?>"></span>
                            <div>
                                <p class="font-bold text-white flex items-center gap-2 flex-wrap">
                                    <span><?= esc($log['judul']) ?></span>
                                    <?php if (!empty($log['nomor_kontrak'])): ?>
                                        <span class="px-1.5 py-0.2 rounded text-[10px] font-mono bg-white/[0.05] text-slate-300"><?= esc($log['nomor_kontrak']) ?></span>
                                    <?php endif; ?>
                                </p>
                                <p class="text-slate-400 mt-0.5 leading-relaxed">
                                    <?= esc($log['keterangan']) ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center text-[11px] font-mono text-slate-400 flex-shrink-0">
                            <span><?= date('d M Y, H:i', strtotime($log['created_at'])) ?></span>
                            <span class="text-slate-500"><?= esc($log['nama'] ?? $log['username'] ?? 'Sistem') ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════ -->
<!-- MODALS (TAMBAH KONTRAK, PERPANJANG, UBAH ODR, PASANG RIG, RIWAYAT) -->
<!-- ═══════════════════════════════════════════════════════════════════════ -->

<!-- MODAL 1: TAMBAH KONTRAK BARU -->
<div id="modalTambahKontrak" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeModalTambahKontrak()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="relative w-full max-w-3xl rounded-2xl bg-[#0c1018] border border-white/10 shadow-2xl p-6 sm:p-7 space-y-6 text-slate-200">
            <div class="flex items-center justify-between border-b border-white/[0.08] pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400">
                        <i class="fa-solid fa-file-circle-plus text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-white">Tambah Kontrak Payung Rig Baru</h3>
                        <p class="text-xs text-slate-400">Daftarkan paket kontrak kerja sama dan alokasikan armada rig terkait</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalTambahKontrak()" class="text-slate-400 hover:text-white p-2">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="<?= base_url('master-kontrak/simpan') ?>" method="POST" class="space-y-5">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                            Nomor Kontrak <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" name="nomor_kontrak" required
                               placeholder="Contoh: CTR-BMS-PHR-2026-002"
                               class="w-full h-11 px-3.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-sm text-white focus:outline-none focus:border-emerald-400/50">
                    </div>
                    <div>
                        <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                            Klien / Operator Minyak <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" name="klien" required value="PT. Pertamina Hulu Rokan (PHR)"
                               placeholder="Contoh: PT. Pertamina Hulu Rokan (PHR)"
                               class="w-full h-11 px-3.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-sm text-white focus:outline-none focus:border-emerald-400/50">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Nama / Judul Pekerjaan Kontrak <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" name="nama_kontrak" required
                           placeholder="Contoh: Kontrak Penyediaan Jasa Rig Pemboran & Kerja Ulang WK Rokan"
                           class="w-full h-11 px-3.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-sm text-white focus:outline-none focus:border-emerald-400/50">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                            Tanggal Mulai Kontrak <span class="text-rose-400">*</span>
                        </label>
                        <input type="date" name="tanggal_mulai" required value="<?= date('Y-01-01') ?>"
                               class="w-full h-11 px-3.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-sm text-white focus:outline-none focus:border-emerald-400/50">
                    </div>
                    <div>
                        <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                            Tanggal Selesai (Masa Berakhir) <span class="text-rose-400">*</span>
                        </label>
                        <input type="date" name="tanggal_selesai" required value="<?= date('Y-12-31') ?>"
                               class="w-full h-11 px-3.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-sm text-white focus:outline-none focus:border-emerald-400/50">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Catatan &amp; Ruang Lingkup Kontrak
                    </label>
                    <textarea name="keterangan" rows="2"
                              placeholder="Deskripsi ruang lingkup, lokasi operasi, atau catatan khusus..."
                              class="w-full p-3 rounded-xl bg-white/[0.04] border border-white/[0.08] text-xs text-white focus:outline-none focus:border-emerald-400/50"></textarea>
                </div>

                <!-- Pasangkan Armada Rig ke Kontrak -->
                <div class="space-y-3 border-t border-white/[0.08] pt-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-mono font-semibold text-white uppercase tracking-wider">
                                Pasangkan Satu atau Beberapa Rig ke Kontrak Ini
                            </p>
                            <p class="text-[11px] text-slate-400">Centang rig yang ingin dimasukkan ke dalam kontrak ini dan tentukan nilai ODR-nya</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="toggleSelectAllRigs(true)" class="text-[11px] font-mono text-emerald-400 hover:underline">Pilih Semua</button>
                            <span class="text-slate-600">|</span>
                            <button type="button" onclick="toggleSelectAllRigs(false)" class="text-[11px] font-mono text-slate-400 hover:underline">Batal Semua</button>
                        </div>
                    </div>

                    <div class="max-h-60 overflow-y-auto space-y-2 pr-1 custom-scrollbar">
                        <?php foreach ($rigs as $r): ?>
                            <div class="p-3 rounded-xl bg-white/[0.02] border border-white/[0.06] flex items-center justify-between gap-3 hover:bg-white/[0.04] transition-colors">
                                <label class="flex items-center gap-3 cursor-pointer flex-1">
                                    <input type="checkbox" name="rig_ids[]" value="<?= $r['id'] ?>" class="rig-checkbox w-4 h-4 rounded bg-slate-900 border-white/20 text-emerald-500 focus:ring-0">
                                    <div>
                                        <span class="text-xs font-bold font-mono text-white"><?= esc($r['kode']) ?></span>
                                        <span class="text-[11px] text-slate-400 ml-1.5">(<?= esc($r['nama_rig']) ?>)</span>
                                    </div>
                                </label>

                                <div class="flex items-center gap-2 w-44">
                                    <span class="text-[10px] font-mono text-slate-400">ODR:</span>
                                    <input type="text" name="odr_<?= $r['id'] ?>" value="<?= number_format((float)$r['odr'], 0, ',', '.') ?>"
                                           placeholder="Nilai ODR"
                                           class="odr-input w-full h-8 px-2 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono text-emerald-400 text-right focus:outline-none focus:border-emerald-400/50">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/[0.08]">
                    <button type="button" onclick="closeModalTambahKontrak()"
                            class="h-11 px-5 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-slate-300 font-semibold text-xs transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-11 px-6 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold text-xs shadow-lg shadow-emerald-950/40 flex items-center gap-2 transition-all">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan &amp; Pasangkan Kontrak</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL 2: PERPANJANG KONTRAK (RENEWAL / ADDENDUM) -->
<div id="modalPerpanjang" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeModalPerpanjang()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="relative w-full max-w-2xl rounded-2xl bg-[#0c1018] border border-blue-500/30 shadow-2xl p-6 sm:p-7 space-y-6 text-slate-200">
            <div class="flex items-center justify-between border-b border-white/[0.08] pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400">
                        <i class="fa-solid fa-calendar-plus text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-white">Perpanjang Kontrak (Renewal / Addendum)</h3>
                        <p class="text-xs text-slate-400">Perbarui masa berakhir kontrak dan sesuaikan tarif ODR jika diperlukan</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalPerpanjang()" class="text-slate-400 hover:text-white p-2">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="<?= base_url('master-kontrak/perpanjang') ?>" method="POST" class="space-y-5">
                <?= csrf_field() ?>
                <input type="hidden" name="kontrak_id" id="renKontrakId">

                <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] space-y-1">
                    <p class="text-[11px] font-mono text-slate-400 uppercase">Kontrak yang Diperpanjang:</p>
                    <p class="text-sm font-bold text-white" id="renNomorNamaKontrak">-</p>
                    <p class="text-xs text-amber-400 font-mono" id="renCurrentTglSelesai">-</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                            Nomor Addendum / Amandemen <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" name="nomor_addendum" id="renNomorAddendum" required
                               placeholder="Contoh: ADD-01/CTR-BMS-PHR/2027"
                               class="w-full h-11 px-3.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-sm text-white focus:outline-none focus:border-blue-400/50">
                    </div>
                    <div>
                        <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                            Tanggal Selesai Baru (Perpanjangan) <span class="text-rose-400">*</span>
                        </label>
                        <input type="date" name="tanggal_selesai_baru" id="renTglSelesaiBaru" required
                               class="w-full h-11 px-3.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-sm text-white focus:outline-none focus:border-blue-400/50">
                    </div>
                </div>

                <div class="space-y-2.5 border-t border-white/[0.08] pt-4">
                    <p class="text-xs font-mono font-semibold text-white uppercase tracking-wider">
                        Penyesuaian Tarif ODR Armada (Opsional pada Addendum)
                    </p>
                    <p class="text-[11px] text-slate-400">
                        Jika addendum menyepakati perubahan tarif ODR, ubah nilai di bawah. Perubahan ini akan langsung otomatis menyinkronkan seluruh modul.
                    </p>
                    <div id="renRigsContainer" class="space-y-2 max-h-48 overflow-y-auto pr-1 custom-scrollbar"></div>
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Alasan / Catatan Perpanjangan Addendum
                    </label>
                    <textarea name="keterangan_addendum" rows="2"
                              placeholder="Alasan perpanjangan kontrak, persetujuan amandemen dari klien..."
                              class="w-full p-3 rounded-xl bg-white/[0.04] border border-white/[0.08] text-xs text-white focus:outline-none focus:border-blue-400/50"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/[0.08]">
                    <button type="button" onclick="closeModalPerpanjang()"
                            class="h-11 px-5 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-slate-300 font-semibold text-xs transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-11 px-6 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white font-bold text-xs shadow-lg shadow-blue-950/40 flex items-center gap-2 transition-all">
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
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeModalUbahOdr()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="relative w-full max-w-lg rounded-2xl bg-[#0c1018] border border-amber-500/30 shadow-2xl p-6 space-y-6 text-slate-200">
            <div class="flex items-center justify-between border-b border-white/[0.08] pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400">
                        <i class="fa-solid fa-coins text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-white">Ubah Tarif ODR Armada Rig</h3>
                        <p class="text-xs text-slate-400">Operator Daily Rate (ODR) dalam mata uang Rupiah</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalUbahOdr()" class="text-slate-400 hover:text-white p-2">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="<?= base_url('master-kontrak/update-odr') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="kontrak_id" id="odrKontrakId">
                <input type="hidden" name="rig_id" id="odrRigId">

                <div>
                    <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Armada Rig
                    </label>
                    <input type="text" id="odrRigKode" disabled
                           class="w-full h-11 px-3.5 rounded-xl bg-white/[0.02] border border-white/[0.08] text-sm font-bold font-mono text-white">
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Tarif ODR Baru (Rp / Hari) <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-mono font-bold text-slate-400">Rp</span>
                        <input type="text" name="odr" id="odrValueInput" required
                               placeholder="Contoh: 108.000.000"
                               class="odr-input w-full h-11 pl-11 pr-4 rounded-xl bg-white/[0.04] border border-white/[0.08] text-sm font-bold font-mono text-emerald-400 focus:outline-none focus:border-amber-400/50">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Alasan / Keterangan Penyesuaian
                    </label>
                    <input type="text" name="alasan" placeholder="Contoh: Penyesuaian addendum kontrak tahun 2026/2027"
                           class="w-full h-10 px-3.5 rounded-xl bg-white/[0.04] border border-white/[0.08] text-xs text-white focus:outline-none focus:border-amber-400/50">
                </div>

                <div class="p-3.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-300 text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-bolt text-amber-400 mt-0.5 flex-shrink-0"></i>
                    <p class="leading-relaxed">
                        <strong>Sinkronisasi Otomatis:</strong> Nilai ODR ini akan langsung diperbarui ke database rig, dan seluruh indikator target &amp; realisasi revenue di <strong>Dashboard</strong>, <strong>Daily Report</strong>, <strong>Monthly Report</strong>, serta <strong>Rekap Tahunan</strong> akan otomatis dihitung ulang seketika!
                    </p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/[0.08]">
                    <button type="button" onclick="closeModalUbahOdr()"
                            class="h-10 px-4 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-slate-300 font-semibold text-xs transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-10 px-5 rounded-xl bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-slate-950 font-bold text-xs shadow-lg shadow-amber-950/40 flex items-center gap-2 transition-all">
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
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeModalPasangRig()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="relative w-full max-w-lg rounded-2xl bg-[#0c1018] border border-white/10 shadow-2xl p-6 space-y-5 text-slate-200">
            <div class="flex items-center justify-between border-b border-white/[0.08] pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400">
                        <i class="fa-solid fa-link text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-white">Pasang Rig ke Kontrak</h3>
                        <p class="text-xs text-slate-400" id="pasangKontrakTitle">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalPasangRig()" class="text-slate-400 hover:text-white p-2">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="<?= base_url('master-kontrak/pasang-rig') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="kontrak_id" id="pasangKontrakId">

                <div class="space-y-2">
                    <label class="block text-xs font-mono font-semibold text-slate-300 uppercase tracking-wider">
                        Pilih Armada Rig yang Ingin Dipasangkan:
                    </label>
                    <div class="max-h-60 overflow-y-auto space-y-2 pr-1 custom-scrollbar">
                        <?php foreach ($rigs as $r): ?>
                            <div class="p-3 rounded-xl bg-white/[0.02] border border-white/[0.06] flex items-center justify-between gap-3 hover:bg-white/[0.04] transition-colors">
                                <label class="flex items-center gap-3 cursor-pointer flex-1">
                                    <input type="checkbox" name="rig_ids[]" value="<?= $r['id'] ?>" class="w-4 h-4 rounded bg-slate-900 border-white/20 text-amber-500 focus:ring-0">
                                    <div>
                                        <span class="text-xs font-bold font-mono text-white"><?= esc($r['kode']) ?></span>
                                        <span class="text-[11px] text-slate-400 ml-1.5">(<?= esc($r['nama_rig']) ?>)</span>
                                    </div>
                                </label>

                                <div class="flex items-center gap-2 w-40">
                                    <span class="text-[10px] font-mono text-slate-400">ODR:</span>
                                    <input type="text" name="odr_<?= $r['id'] ?>" value="<?= number_format((float)$r['odr'], 0, ',', '.') ?>"
                                           class="odr-input w-full h-8 px-2 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono text-emerald-400 text-right focus:outline-none">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/[0.08]">
                    <button type="button" onclick="closeModalPasangRig()"
                            class="h-10 px-4 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-slate-300 font-semibold text-xs transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-10 px-5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs shadow-lg shadow-amber-950/40 flex items-center gap-2 transition-all">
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
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" onclick="closeModalHistory()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="relative w-full max-w-2xl rounded-2xl bg-[#0c1018] border border-white/10 shadow-2xl p-6 sm:p-7 space-y-5 text-slate-200">
            <div class="flex items-center justify-between border-b border-white/[0.08] pb-4">
                <div class="flex items-center gap-3">
                    <span class="p-2.5 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400">
                        <i class="fa-solid fa-clock-rotate-left text-base"></i>
                    </span>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-white">Riwayat Perubahan &amp; Addendum Kontrak</h3>
                        <p class="text-xs text-slate-400" id="histKontrakTitle">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalHistory()" class="text-slate-400 hover:text-white p-2">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div id="histContentContainer" class="space-y-3 max-h-96 overflow-y-auto pr-1 custom-scrollbar">
                <div class="p-6 text-center text-xs text-slate-500">Memuat riwayat...</div>
            </div>

            <div class="flex items-center justify-end pt-4 border-t border-white/[0.08]">
                <button type="button" onclick="closeModalHistory()"
                        class="h-10 px-5 rounded-xl bg-white/[0.05] hover:bg-white/[0.1] text-slate-300 font-semibold text-xs transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════ -->
<!-- SCRIPTS: VANILLA JS CONTROLLERS -->
<!-- ═══════════════════════════════════════════════════════════════════════ -->
<script>
// Switch between Main Tabs (Kontrak vs Bobot)
function switchMainTab(tab) {
    const secKontrak = document.getElementById('sectionTabKontrak');
    const secBobot   = document.getElementById('sectionTabBobot');
    const btnKontrak = document.getElementById('mainTabBtnKontrak');
    const btnBobot   = document.getElementById('mainTabBtnBobot');

    if (tab === 'bobot') {
        secKontrak.classList.add('hidden');
        secBobot.classList.remove('hidden');

        btnBobot.className = 'px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 transition-all cursor-pointer bg-[#0c1018] text-amber-400 border-t-2 border-x border-amber-400/50 shadow-md';
        btnKontrak.className = 'px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 transition-all cursor-pointer text-slate-400 hover:text-white';
        
        updateSimulatorLive();
    } else {
        secBobot.classList.add('hidden');
        secKontrak.classList.remove('hidden');

        btnKontrak.className = 'px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 transition-all cursor-pointer bg-[#0c1018] text-amber-400 border-t-2 border-x border-amber-400/50 shadow-md';
        btnBobot.className = 'px-5 py-3 rounded-t-xl font-bold text-xs sm:text-sm flex items-center gap-2.5 transition-all cursor-pointer text-slate-400 hover:text-white';
    }
}

// Live Simulator Handler
function onSimRigChange() {
    const sel = document.getElementById('simSelectRig');
    const opt = sel.options[sel.selectedIndex];
    const rawOdr = parseFloat(opt.getAttribute('data-odr')) || 108000000;
    
    document.getElementById('simOdrDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(rawOdr);
    updateSimulatorLive();
}

function updateSimulatorLive() {
    const sel = document.getElementById('simSelectRig');
    if (!sel) return;

    const opt = sel.options[sel.selectedIndex];
    const odr = parseFloat(opt.getAttribute('data-odr')) || 108000000;

    const hourlyOps = odr / 24.0;
    document.getElementById('simRateOpsDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(hourlyOps)) + ' / j';

    // Ambil nilai bobot MIRU dari input form jika ada
    const miruInput = document.querySelector('input[name="bobot[miru_rate]"]');
    const miruPct = miruInput ? (parseFloat(miruInput.value) || 75.0) : 75.0;
    const hourlyMiru = hourlyOps * (miruPct / 100.0);
    document.getElementById('simRateMiruDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(hourlyMiru)) + ' / j';

    // Bobot Rain & Road
    const rainInput = document.querySelector('input[name="bobot[sbwc_rain]"]');
    const rainPct = rainInput ? (parseFloat(rainInput.value) || 75.0) : 75.0;
    const rateRain = hourlyOps * (rainPct / 100.0);

    const roadInput = document.querySelector('input[name="bobot[sbwc_road]"]');
    const roadPct = roadInput ? (parseFloat(roadInput.value) || 75.0) : 75.0;
    const rateRoad = hourlyOps * (roadPct / 100.0);

    // Bobot SBWC Lainnya (Pad/3rd Party/Foam)
    const padInput = document.querySelector('input[name="bobot[sbwc_pad]"]');
    const otherPct = padInput ? (parseFloat(padInput.value) || 65.0) : 65.0;
    const rateOtherSbwc = hourlyOps * (otherPct / 100.0);

    // Ambil jam input
    const jOps  = parseFloat(document.getElementById('simJamOps').value) || 0;
    const jMiru = parseFloat(document.getElementById('simJamMiru').value) || 0;
    const jRain = parseFloat(document.getElementById('simJamRain').value) || 0;
    const jRoad = parseFloat(document.getElementById('simJamRoad').value) || 0;
    const jOther = parseFloat(document.getElementById('simJamOtherSbwc').value) || 0;

    const revOps  = jOps * hourlyOps;
    const revMiru = jMiru * hourlyMiru;
    const revRain = jRain * rateRain;
    const revRoad = jRoad * rateRoad;
    const revSbwc75 = revRain + revRoad;
    const revSbwc65 = jOther * rateOtherSbwc;

    const totalJam = jOps + jMiru + jRain + jRoad + jOther;
    const totalRev = revOps + revMiru + revSbwc75 + revSbwc65;

    document.getElementById('simOpsJamTxt').textContent = jOps.toFixed(2);
    document.getElementById('simRevOpsTxt').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(revOps));

    document.getElementById('simMiruJamTxt').textContent = jMiru.toFixed(2);
    document.getElementById('simRevMiruTxt').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(revMiru));

    document.getElementById('simSbwc75JamTxt').textContent = (jRain + jRoad).toFixed(2);
    document.getElementById('simRevSbwc75Txt').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(revSbwc75));

    document.getElementById('simSbwc65JamTxt').textContent = jOther.toFixed(2);
    document.getElementById('simRevSbwc65Txt').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(revSbwc65));

    document.getElementById('simTotalRevTxt').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(totalRev));
    document.getElementById('simTotalJamTxt').textContent = totalJam.toFixed(2) + ' Jam';
}

// Filter status kontrak
function filterKontrak(status) {
    document.querySelectorAll('.filter-pill').forEach(btn => btn.classList.remove('active', 'bg-amber-500/20', 'text-amber-400', 'border', 'border-amber-500/30'));
    
    if (status === 'all') {
        document.getElementById('btnFilterAll').classList.add('active', 'bg-amber-500/20', 'text-amber-400', 'border', 'border-amber-500/30');
    } else if (status === 'Aktif') {
        document.getElementById('btnFilterAktif').classList.add('active', 'bg-amber-500/20', 'text-amber-400', 'border', 'border-amber-500/30');
    } else if (status === 'Akan Habis') {
        document.getElementById('btnFilterAkanHabis').classList.add('active', 'bg-amber-500/20', 'text-amber-400', 'border', 'border-amber-500/30');
    } else if (status === 'Expired') {
        document.getElementById('btnFilterExpired').classList.add('active', 'bg-amber-500/20', 'text-amber-400', 'border', 'border-amber-500/30');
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
    if (e.target.classList.contains('odr-input')) {
        let val = e.target.value.replace(/[^\d]/g, '');
        if (val) {
            e.target.value = new Intl.NumberFormat('id-ID').format(val);
        } else {
            e.target.value = '';
        }
    }
});

// Modal Tambah Kontrak
function openModalTambahKontrak() {
    document.getElementById('modalTambahKontrak').classList.remove('hidden');
}
function closeModalTambahKontrak() {
    document.getElementById('modalTambahKontrak').classList.add('hidden');
}

// Modal Perpanjang (Addendum)
function openModalPerpanjang(kontrak) {
    document.getElementById('renKontrakId').value = kontrak.id;
    document.getElementById('renNomorNamaKontrak').textContent = `${kontrak.nomor_kontrak} — ${kontrak.nama_kontrak}`;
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
            row.className = 'p-2.5 rounded-xl bg-white/[0.03] border border-white/[0.06] flex items-center justify-between gap-3';
            row.innerHTML = `
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold font-mono text-white">${r.kode_rig}</span>
                    <span class="text-[11px] text-slate-400">(${r.nama_rig})</span>
                </div>
                <div class="flex items-center gap-2 w-44">
                    <span class="text-[10px] font-mono text-slate-400">ODR Baru:</span>
                    <input type="text" name="odr_rig[${r.rig_id}]" value="${formattedOdr}"
                           class="odr-input w-full h-8 px-2 rounded-lg bg-white/[0.05] border border-white/[0.1] text-xs font-mono text-emerald-400 text-right focus:outline-none focus:border-blue-400">
                </div>
            `;
            rigsContainer.appendChild(row);
        });
    } else {
        rigsContainer.innerHTML = '<p class="text-xs text-slate-500 py-2">Tidak ada rig terpasang.</p>';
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
    document.getElementById('odrRigKode').value = `Armada ${kodeRig}`;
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

// Modal Riwayat
function openModalHistory(kontrakId, nomorKontrak) {
    document.getElementById('histKontrakTitle').textContent = `Kontrak: ${nomorKontrak}`;
    const container = document.getElementById('histContentContainer');
    container.innerHTML = '<div class="p-6 text-center text-xs text-slate-500"><i class="fa-solid fa-spinner fa-spin mr-2"></i>Memuat riwayat kontrak...</div>';
    document.getElementById('modalHistory').classList.remove('hidden');

    fetch(`<?= base_url('master-kontrak/detail') ?>/${kontrakId}`)
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success' && res.data.history) {
                const logs = res.data.history;
                if (logs.length === 0) {
                    container.innerHTML = '<div class="p-6 text-center text-xs text-slate-500">Belum ada riwayat tercatat untuk kontrak ini.</div>';
                    return;
                }

                let html = '';
                logs.forEach(l => {
                    const tagColor = l.tipe_perubahan === 'UPDATE_ODR' ? 'text-amber-400 bg-amber-500/10 border-amber-500/20' : 
                                    (l.tipe_perubahan === 'ADDENDUM_PERPANJANGAN' ? 'text-blue-400 bg-blue-500/10 border-blue-500/20' : 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20');
                    html += `
                        <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.05] space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold border ${tagColor}">
                                    ${l.tipe_perubahan}
                                </span>
                                <span class="text-[11px] font-mono text-slate-500">${l.created_at}</span>
                            </div>
                            <p class="font-bold text-white">${l.judul}</p>
                            <p class="text-slate-400 leading-relaxed">${l.keterangan || '-'}</p>
                            <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-1 border-t border-white/[0.03]">
                                <span>Oleh: <strong class="text-slate-300">${l.nama || l.username || 'Sistem'}</strong></span>
                                ${l.kode_rig ? `<span>Rig: <strong class="text-amber-400">${l.kode_rig}</strong></span>` : ''}
                            </div>
                        </div>
                    `;
                });
                container.innerHTML = html;
            } else {
                container.innerHTML = '<div class="p-6 text-center text-xs text-rose-400">Gagal mengambil data riwayat.</div>';
            }
        })
        .catch(err => {
            container.innerHTML = `<div class="p-6 text-center text-xs text-rose-400">Terjadi kesalahan: ${err.message}</div>`;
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

<style>
.filter-pill.active {
    background-color: rgba(245, 158, 11, 0.15);
    color: rgb(251, 191, 36);
    border: 1px solid rgba(245, 158, 11, 0.3);
}
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.2);
}
</style>

<?= $this->endSection() ?>
