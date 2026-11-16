<!-- ─── MODAL INPUT / EDIT REVENUE BULANAN ─── -->
<div id="modalTambahRevenue" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50 dark:bg-slate-950/50">
            <h3 class="text-sm font-extrabold uppercase text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-emerald-500"></i>
                <span>Input / Update Pecahan Periode Revenue Bulanan</span>
            </h3>
            <button type="button" onclick="closeModalTambahRevenue()" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="<?= base_url('master-kontrak/invoicing/simpan-revenue') ?>" method="POST" class="p-5 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="bulan" value="<?= $bulan ?? 9 ?>">
            <input type="hidden" name="tahun" value="<?= $tahun ?? 2026 ?>">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Armada Rig *</label>
                    <select name="rig_id" required class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white">
                        <option value="">Pilih Rig...</option>
                        <?php foreach ($rigs as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= esc($r['kode']) ?> - <?= esc($r['nama_rig']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Kontrak Payung *</label>
                    <select name="kontrak_id" required class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white">
                        <option value="">Pilih Kontrak...</option>
                        <?php foreach ($kontrakList as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= esc($k['nomor_kontrak']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- 6 Periode Termin -->
            <div class="space-y-2.5 pt-2 border-t border-slate-800">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wide block">Pecahan Termin Penagihan (Hingga 6 Periode)</span>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                    <!-- Period 1 -->
                    <div class="p-2.5 rounded-lg bg-slate-950 border border-slate-800">
                        <span class="font-bold text-emerald-400 block mb-1">Period 1</span>
                        <input type="text" name="period_1_range" placeholder="Range (01-12 Sept)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white mb-1.5">
                        <input type="number" step="0.01" name="period_1_amount" placeholder="Nominal (Rp)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white font-mono font-bold">
                    </div>

                    <!-- Period 2 -->
                    <div class="p-2.5 rounded-lg bg-slate-950 border border-slate-800">
                        <span class="font-bold text-emerald-400 block mb-1">Period 2</span>
                        <input type="text" name="period_2_range" placeholder="Range (12-22 Sept)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white mb-1.5">
                        <input type="number" step="0.01" name="period_2_amount" placeholder="Nominal (Rp)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white font-mono font-bold">
                    </div>

                    <!-- Period 3 -->
                    <div class="p-2.5 rounded-lg bg-slate-950 border border-slate-800">
                        <span class="font-bold text-emerald-400 block mb-1">Period 3</span>
                        <input type="text" name="period_3_range" placeholder="Range (12-30 Sept)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white mb-1.5">
                        <input type="number" step="0.01" name="period_3_amount" placeholder="Nominal (Rp)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white font-mono font-bold">
                    </div>

                    <!-- Period 4 -->
                    <div class="p-2.5 rounded-lg bg-slate-950 border border-slate-800">
                        <span class="font-bold text-emerald-400 block mb-1">Period 4</span>
                        <input type="text" name="period_4_range" placeholder="Range tanggal" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white mb-1.5">
                        <input type="number" step="0.01" name="period_4_amount" placeholder="Nominal (Rp)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white font-mono font-bold">
                    </div>

                    <!-- Period 5 -->
                    <div class="p-2.5 rounded-lg bg-slate-950 border border-slate-800">
                        <span class="font-bold text-emerald-400 block mb-1">Period 5</span>
                        <input type="text" name="period_5_range" placeholder="Range tanggal" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white mb-1.5">
                        <input type="number" step="0.01" name="period_5_amount" placeholder="Nominal (Rp)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white font-mono font-bold">
                    </div>

                    <!-- Period 6 -->
                    <div class="p-2.5 rounded-lg bg-slate-950 border border-slate-800">
                        <span class="font-bold text-emerald-400 block mb-1">Period 6</span>
                        <input type="text" name="period_6_range" placeholder="Range tanggal" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white mb-1.5">
                        <input type="number" step="0.01" name="period_6_amount" placeholder="Nominal (Rp)" class="w-full h-8 px-2 bg-slate-800 border border-slate-700 rounded text-xs text-white font-mono font-bold">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeModalTambahRevenue()" class="px-4 py-2 rounded-xl bg-slate-800 text-xs font-bold text-slate-300 hover:text-white">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-xs font-extrabold text-white">Simpan Revenue</button>
            </div>
        </form>
    </div>
</div>
