<!-- ─── MODAL INFO RESMI: STANDAR KEBIJAKAN MUTU / QUALITY POLICY PT. BMS ─── -->
<div id="modalKebijakanMutu" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <!-- Header -->
        <div class="p-5 border-b border-slate-200 dark:border-slate-800 bg-gradient-to-r from-blue-900/20 via-slate-900/10 to-amber-900/20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-500 shadow-sm">
                    <i class="fa-solid fa-award text-lg"></i>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white tracking-tight uppercase">
                        Kebijakan Mutu / Quality Policy
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                        PT. Besmindo Materi Sewatama (BMS) — Drilling &amp; Workover Services
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeModalKebijakanMutu()"
                class="w-8 h-8 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="p-5 sm:p-6 space-y-5 max-h-[75vh] overflow-y-auto text-xs sm:text-sm text-slate-700 dark:text-slate-300">
            <!-- Komitmen Manajemen -->
            <div class="p-3.5 rounded-xl bg-slate-100 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60 text-xs leading-relaxed">
                <p class="font-medium">
                    <strong>PT Besmindo Materi Sewatama</strong> sebagai penyedia produk dan jasa layanan <em>Drilling &amp; Work over</em>, fasilitas penyewaan alat-alat pendukung, dan transportasi pada Industri Minyak dan Gas Bumi, berkomitmen untuk menyediakan produk jasa yang berkualitas dan kinerja operasi yang terbaik, serta mematuhi persyaratan hukum dan perbaikan kinerja Sistem Manajemen Mutu secara berkelanjutan.
                </p>
            </div>

            <!-- 3 Pilar Target KPI Mutu -->
            <div>
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Standar Pencapaian Kinerja Operasi (KPI Mutu Resmi):
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- Reliability -->
                    <div class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black uppercase text-emerald-600 dark:text-emerald-400 tracking-wider">Reliability</span>
                            <i class="fa-solid fa-shield-halved text-emerald-500 text-sm"></i>
                        </div>
                        <div class="mt-2 text-2xl font-black text-emerald-600 dark:text-emerald-400 tabular-nums">
                            &ge; 99%
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-tight">
                            Target keandalan operasi drilling &amp; workover tanpa kerusakan kritis.
                        </p>
                    </div>

                    <!-- Availability -->
                    <div class="p-3.5 rounded-xl bg-sky-500/10 border border-sky-500/30">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black uppercase text-sky-600 dark:text-sky-400 tracking-wider">Availability</span>
                            <i class="fa-solid fa-clock text-sky-500 text-sm"></i>
                        </div>
                        <div class="mt-2 text-2xl font-black text-sky-600 dark:text-sky-400 tabular-nums">
                            &ge; 98%
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-tight">
                            Kesiapan armada rig beroperasi penuh di lokasi migas.
                        </p>
                    </div>

                    <!-- Utilization -->
                    <div class="p-3.5 rounded-xl bg-amber-500/10 border border-amber-500/30">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black uppercase text-amber-600 dark:text-amber-400 tracking-wider">Utilization</span>
                            <i class="fa-solid fa-chart-line text-amber-500 text-sm"></i>
                        </div>
                        <div class="mt-2 text-2xl font-black text-amber-600 dark:text-amber-400 tabular-nums">
                            &ge; 90%
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-tight">
                            Utilisasi jam kerja produktif (MIRU &amp; Operasi) armada rig.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Batasan Unpaid NPT -->
            <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 space-y-2">
                <div class="flex items-center gap-2 text-rose-500 dark:text-rose-400 font-black text-xs uppercase tracking-wide">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Batasan Non-Productive Time (NPT) Kategori Unpaid:</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1 text-xs">
                    <div class="p-2.5 rounded-lg bg-white/60 dark:bg-slate-900/60 border border-rose-500/20 flex items-center justify-between">
                        <span class="font-bold">Drilling &amp; Workover Rig:</span>
                        <strong class="text-rose-600 dark:text-rose-400 font-mono font-black">&lt; 16 Jam / bulan</strong>
                    </div>
                    <div class="p-2.5 rounded-lg bg-white/60 dark:bg-slate-900/60 border border-rose-500/20 flex items-center justify-between">
                        <span class="font-bold">LV Rental per Unit:</span>
                        <strong class="text-rose-600 dark:text-rose-400 font-mono font-black">&le; 3 Jam / bulan</strong>
                    </div>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-tight pt-1">
                    <i class="fa-solid fa-circle-info text-blue-400 mr-1"></i>
                    Sistem otomatis memberikan indikator <strong>Badge Peringatan Merah</strong> pada Rig yang mendekati atau melampaui batasan ini.
                </p>
            </div>

            <!-- Kepuasan Pelanggan -->
            <div class="p-3.5 rounded-xl bg-slate-100 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800 flex items-start gap-3">
                <i class="fa-solid fa-handshake-angle text-blue-500 text-lg mt-0.5 shrink-0"></i>
                <div class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    <strong class="text-slate-900 dark:text-white">Kepuasan Pelanggan &amp; Citra Perusahaan:</strong>
                    Tidak ada komplain rekanan supplier / subkontraktor ataupun pelanggan sebagai mitra kerja sampai menimbulkan citra buruk di media. Efisiensi anggaran tetap dilaksanakan dengan kualitas prima.
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 flex items-center justify-between">
            <span class="text-[11px] text-slate-500 font-mono">
                Standar Mutu Resmi PT. BMS
            </span>
            <button type="button" onclick="closeModalKebijakanMutu()"
                class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs transition cursor-pointer">
                Tutup Info
            </button>
        </div>
    </div>
</div>

<script>
    function openModalKebijakanMutu() {
        const modal = document.getElementById('modalKebijakanMutu');
        if (modal) {
            modal.classList.remove('hidden');
            if (typeof lockModalScroll === 'function') lockModalScroll();
        }
    }
    function closeModalKebijakanMutu() {
        const modal = document.getElementById('modalKebijakanMutu');
        if (modal) {
            modal.classList.add('hidden');
            if (typeof unlockModalScroll === 'function') unlockModalScroll();
        }
    }
</script>
