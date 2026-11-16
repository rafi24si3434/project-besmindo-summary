<!-- ─── MODAL COMPONENT: TAMBAH ITEM PROVISIONAL SUM / WO ─── -->
<div id="modalTambahProvSum" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modalProvSumTitle" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="closeModalTambahProvSum()"></div>

    <div class="flex min-h-full items-center justify-center p-3 sm:p-6">
        <div class="relative w-full max-w-xl rounded-2xl bg-slate-900 border border-slate-700/80 shadow-2xl p-6 sm:p-8 space-y-6 text-slate-100">
            
            <!-- Header Modal -->
            <div class="flex items-start justify-between gap-4 border-b border-slate-700/80 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-purple-500/15 border border-purple-500/30 text-purple-400 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <h3 id="modalProvSumTitle" class="text-base sm:text-lg font-black text-white tracking-tight">
                            Tambah Item Provisional Sum / Work Order
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Pencatatan alokasi pagu &amp; tarif item pendukung di luar ODR harian rig
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeModalTambahProvSum()" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-600/60 text-slate-400 hover:text-white flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Form -->
            <form action="<?= base_url('invoicing/prov-sum/simpan') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kontrak -->
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Kontrak Payung *</label>
                        <select name="kontrak_id" required class="w-full h-10 px-3 rounded-xl bg-slate-950 border border-slate-700 text-white font-mono text-xs focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                            <option value="">-- Pilih Kontrak --</option>
                            <?php foreach ($kontrakList as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= esc($k['nomor_kontrak']) ?> (<?= esc($k['klien']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Rig -->
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Armada Rig *</label>
                        <select name="rig_id" required class="w-full h-10 px-3 rounded-xl bg-slate-950 border border-slate-700 text-white font-mono text-xs focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                            <option value="">-- Pilih Rig --</option>
                            <?php foreach ($rigs as $r): ?>
                                <option value="<?= $r['id'] ?>"><?= esc($r['kode']) ?> - <?= esc($r['nama_rig'] ?? $r['nama'] ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Item WO -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Nama Item WO / Pekerjaan Pendukung *</label>
                    <input type="text" name="item_wo" required placeholder="Contoh: Bug Blower 2 Unit, CCTV Camp Crew, Lowbed + Dozer"
                           class="w-full h-10 px-3.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs placeholder-slate-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Pagu Item -->
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Pagu Item Prov. Sum (Rp) *</label>
                        <input type="number" step="0.01" name="pagu_item" required placeholder="0"
                               class="w-full h-10 px-3.5 rounded-xl bg-slate-950 border border-slate-700 text-white font-mono text-xs placeholder-slate-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Invoice Value Saat Ini -->
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Nilai Tertagih Saat Ini (Rp)</label>
                        <input type="number" step="0.01" name="invoice_value" value="0" placeholder="0"
                               class="w-full h-10 px-3.5 rounded-xl bg-slate-950 border border-slate-700 text-white font-mono text-xs placeholder-slate-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Charge Rate -->
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Charge Rate Harian (Rp)</label>
                        <input type="number" step="0.01" name="charge_rate" value="0" placeholder="0"
                               class="w-full h-10 px-3.5 rounded-xl bg-slate-950 border border-slate-700 text-white font-mono text-xs placeholder-slate-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Charge Type -->
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Tipe Charge</label>
                        <select name="charge_type" class="w-full h-10 px-3 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                            <option value="Daily Lump sum">Daily Lump sum</option>
                            <option value="Actual usage">Actual usage</option>
                            <option value="Fixed Lump sum">Fixed Lump sum</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Periode Pemakaian -->
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Periode Pemakaian</label>
                        <input type="text" name="periode_pemakaian" placeholder="Contoh: 01-30 Sept 2026"
                               class="w-full h-10 px-3.5 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs placeholder-slate-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                    </div>

                    <!-- Target Selesai -->
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">Target Selesai / Tanggal</label>
                        <input type="date" name="target_date_finish"
                               class="w-full h-10 px-3.5 rounded-xl bg-slate-950 border border-slate-700 text-white font-mono text-xs focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none">
                    </div>
                </div>

                <!-- Catatan / Note -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">Catatan / Keterangan</label>
                    <textarea name="note" rows="2" placeholder="Catatan perpanjangan, spesifikasi, atau addendum..."
                              class="w-full p-3 rounded-xl bg-slate-950 border border-slate-700 text-white text-xs placeholder-slate-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none resize-none"></textarea>
                </div>

                <!-- Footer Buttons -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-700/80">
                    <button type="button" onclick="closeModalTambahProvSum()" class="h-10 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-600/70 text-slate-300 hover:text-white font-bold text-xs transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="h-10 px-5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs flex items-center gap-2 shadow-md transition cursor-pointer">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Item Prov. Sum</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openModalTambahProvSum() {
    const modal = document.getElementById('modalTambahProvSum');
    if (!modal) return;
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeModalTambahProvSum() {
    const modal = document.getElementById('modalTambahProvSum');
    if (!modal) return;
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
</script>
