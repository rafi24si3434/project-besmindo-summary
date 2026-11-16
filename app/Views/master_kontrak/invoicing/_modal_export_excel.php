<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL COMPONENT: EXPORT EXCEL LAPORAN INVOICING & KOMERSIAL RIG BMS  -->
<!-- Mengadopsi format resmi Report Invoicing Period Sept 2026.xlsx       -->
<!-- Senior-Proof, Kontras Tinggi, Responsive                             -->
<!-- ══════════════════════════════════════════════════════════════════════ -->

<div id="modalExportInvoicing" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modalExportTitle" role="dialog" aria-modal="true">
    <!-- Backdrop Blur -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="closeModalExportInvoicing()"></div>

    <div class="flex min-h-full items-center justify-center p-3 sm:p-6">
        <div class="relative w-full max-w-2xl rounded-2xl bg-slate-900 border border-slate-700/80 shadow-2xl p-6 sm:p-8 space-y-6 text-slate-100">
            
            <!-- Header Modal -->
            <div class="flex items-start justify-between gap-4 border-b border-slate-700/80 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-2xl shrink-0">
                        <i class="fa-solid fa-file-excel"></i>
                    </div>
                    <div>
                        <h3 id="modalExportTitle" class="text-base sm:text-lg font-black text-white tracking-tight flex items-center gap-2">
                            <span>Export Laporan Invoicing &amp; Komersial Rig</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">.XLSX</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Format baku resmi PT. Besmindo Materi Sewatama berbasis PhpSpreadsheet
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeModalExportInvoicing()" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-600/60 text-slate-400 hover:text-white flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Form Pilihan Export -->
            <form id="formExportInvoicing" method="GET" action="<?= base_url('invoicing/export') ?>" target="_blank" class="space-y-5">
                
                <!-- Pilihan Periode Bulan & Tahun -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-950/60 p-4 rounded-xl border border-slate-800">
                    <div>
                        <label for="exportBulan" class="block text-xs font-bold text-slate-300 mb-1.5 flex items-center gap-1.5">
                            <i class="fa-regular fa-calendar text-emerald-400"></i>
                            <span>Periode Bulan</span>
                        </label>
                        <select id="exportBulan" name="bulan" class="w-full h-11 px-3.5 rounded-xl bg-slate-900 border border-slate-700 text-white font-medium text-xs sm:text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                            <?php 
                            $bulanList = [
                                1 => '01 - Januari', 2 => '02 - Februari', 3 => '03 - Maret', 4 => '04 - April',
                                5 => '05 - Mei', 6 => '06 - Juni', 7 => '07 - Juli', 8 => '08 - Agustus',
                                9 => '09 - September (Acuan)', 10 => '10 - Oktober', 11 => '11 - November', 12 => '12 - Desember'
                            ];
                            $currMonth = (int)date('n');
                            // Jika ada bulan 9 (September 2026), defaultkan ke 9 sebagai baseline data komersial
                            $defaultMonth = 9;
                            foreach ($bulanList as $num => $lbl): ?>
                                <option value="<?= $num ?>" <?= ($num === $defaultMonth) ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="exportTahun" class="block text-xs font-bold text-slate-300 mb-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-calendar-days text-emerald-400"></i>
                            <span>Tahun</span>
                        </label>
                        <select id="exportTahun" name="tahun" class="w-full h-11 px-3.5 rounded-xl bg-slate-900 border border-slate-700 text-white font-medium text-xs sm:text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none font-mono">
                            <?php for ($y = 2024; $y <= 2027; $y++): ?>
                                <option value="<?= $y ?>" <?= ($y === 2026) ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <!-- Pilihan Lingkup Sheet (Scope) -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-layer-group text-emerald-400"></i>
                        <span>Pilih Lembar Kerja (Sheet Scope)</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-950/70 border-2 border-emerald-500/50 hover:border-emerald-500 cursor-pointer transition-colors sm:col-span-2 group">
                            <input type="radio" name="sheet" value="all" checked class="w-4 h-4 text-emerald-600 bg-slate-900 border-slate-700 focus:ring-emerald-500">
                            <div class="flex-1">
                                <div class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                                    <span>Seluruh Lembar Kerja (Workbook Lengkap - 4 Sheet)</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-300">Rekomendasi</span>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-0.5">Mencakup Contract Value, Revenue Bulanan, Pipeline Invoice &amp; Prov. Sum</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-950/40 border border-slate-800 hover:border-slate-700 cursor-pointer transition-colors">
                            <input type="radio" name="sheet" value="contract_value" class="w-4 h-4 text-emerald-600 bg-slate-900 border-slate-700 focus:ring-emerald-500">
                            <div>
                                <div class="text-xs font-bold text-slate-200">Sheet 1: Contract Value Status</div>
                                <p class="text-[10px] text-slate-400">Pagu, Realisasi, Sisa Hari &amp; EOC</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-950/40 border border-slate-800 hover:border-slate-700 cursor-pointer transition-colors">
                            <input type="radio" name="sheet" value="revenue" class="w-4 h-4 text-emerald-600 bg-slate-900 border-slate-700 focus:ring-emerald-500">
                            <div>
                                <div class="text-xs font-bold text-slate-200">Sheet 2: Summary Revenue</div>
                                <p class="text-[10px] text-slate-400">Breakdown Period 1 - Period 6</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-950/40 border border-slate-800 hover:border-slate-700 cursor-pointer transition-colors">
                            <input type="radio" name="sheet" value="pipeline" class="w-4 h-4 text-emerald-600 bg-slate-900 border-slate-700 focus:ring-emerald-500">
                            <div>
                                <div class="text-xs font-bold text-slate-200">Sheet 3: Proses Invoice Berjalan</div>
                                <p class="text-[10px] text-slate-400">Tracking 7 Tahapan Tagihan</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl bg-slate-950/40 border border-slate-800 hover:border-slate-700 cursor-pointer transition-colors">
                            <input type="radio" name="sheet" value="prov_sum" class="w-4 h-4 text-emerald-600 bg-slate-900 border-slate-700 focus:ring-emerald-500">
                            <div>
                                <div class="text-xs font-bold text-slate-200">Sheet 4: Prov. Sum Status</div>
                                <p class="text-[10px] text-slate-400">Pagu WO &amp; Item Tambahan Non-ODR</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Informasi Spesifikasi File -->
                <div class="p-3.5 rounded-xl bg-blue-950/30 border border-blue-800/40 text-blue-200 text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-blue-400 mt-0.5 shrink-0 text-sm"></i>
                    <div class="space-y-1">
                        <div class="font-bold text-blue-300">Fitur &amp; Formula Otomatis Excel:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-slate-300 text-[11px]">
                            <li>Format angka ribuan akuntansi resmi (<span class="font-mono text-emerald-300">#,##0.00</span>).</li>
                            <li>Rumus <span class="font-mono text-amber-300">=SUM(...)</span>, <span class="font-mono text-amber-300">=E-F</span> (Remaining), dan kalkulasi sisa hari (<span class="font-mono text-amber-300">=J/N</span>).</li>
                            <li>Peringatan otomatis warna merah lembut jika estimasi budget habis sebelum kontrak berakhir.</li>
                        </ul>
                    </div>
                </div>

                <!-- Footer Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-700/80">
                    <button type="button" onclick="closeModalExportInvoicing()" class="h-11 px-5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-600/70 text-slate-300 hover:text-white font-bold text-xs sm:text-sm transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="h-11 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm flex items-center gap-2 transition-all shadow-lg shadow-emerald-950/40 cursor-pointer">
                        <i class="fa-solid fa-download"></i>
                        <span>Unduh Workbook Excel (.xlsx)</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
function openModalExportInvoicing(preselectedScope = 'all') {
    const modal = document.getElementById('modalExportInvoicing');
    if (!modal) return;
    
    // Set radio scope jika dispesifikasikan
    const radio = modal.querySelector(`input[name="sheet"][value="${preselectedScope}"]`);
    if (radio) {
        radio.checked = true;
    }
    
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeModalExportInvoicing() {
    const modal = document.getElementById('modalExportInvoicing');
    if (!modal) return;
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
</script>
