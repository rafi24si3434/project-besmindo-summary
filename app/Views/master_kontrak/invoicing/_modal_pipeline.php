<!-- ─── MODAL INPUT / EDIT PIPELINE INVOICE ─── -->
<div id="modalTambahPipeline" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50 dark:bg-slate-950/50">
            <h3 class="text-sm font-extrabold uppercase text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-file-invoice text-blue-500"></i>
                <span>Tambah Tagihan Pipeline</span>
            </h3>
            <button type="button" onclick="closeModalTambahPipeline()" class="text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="<?= base_url('master-kontrak/invoicing/simpan-pipeline') ?>" method="POST" class="p-5 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="pipeline_id" id="pipelineId" value="">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Armada Rig *</label>
                    <select name="rig_id" id="pipeRigId" required class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white">
                        <option value="">Pilih Rig...</option>
                        <?php foreach ($rigs as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= esc($r['kode']) ?> - <?= esc($r['nama_rig']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Kontrak Payung *</label>
                    <select name="kontrak_id" id="pipeKontrakId" required class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white">
                        <option value="">Pilih Kontrak...</option>
                        <?php foreach ($kontrakList as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= esc($k['nomor_kontrak']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1">Periode Tagihan *</label>
                <input type="text" name="periode_label" id="pipePeriodeLabel" required placeholder="Contoh: 01-12 Sept 2026"
                    class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Nominal Tagihan (Rp) *</label>
                    <input type="number" name="nominal" id="pipeNominal" step="0.01" min="0" required placeholder="0"
                        class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white font-mono font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Tipe Tagihan</label>
                    <select name="item_type" id="pipeItemType" class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white">
                        <option value="ODR Operation">ODR Operation</option>
                        <option value="Provisional Sum / WO">Provisional Sum / WO</option>
                        <option value="Penyesuaian Tarif">Penyesuaian Tarif</option>
                        <option value="Mobilisasi / Demobilisasi">Mobilisasi / Demobilisasi</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Tahap Saat Ini *</label>
                    <select name="tahap" id="pipeTahap" class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white">
                        <?php foreach (\App\Models\InvoicePipelineModel::TAHAP_LIST as $st): ?>
                            <option value="<?= $st ?>"><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Durasi Hari Kerja</label>
                    <input type="number" name="durasi_hari_kerja" id="pipeDurasi" min="0" value="1"
                        class="w-full h-10 px-3 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1">Remark / Keterangan</label>
                <textarea name="remark" id="pipeRemark" rows="2" placeholder="Catatan proses verifikasi..."
                    class="w-full p-2.5 bg-slate-800 border border-slate-700 rounded-lg text-xs text-white"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeModalTambahPipeline()" class="px-4 py-2 rounded-xl bg-slate-800 text-xs font-bold text-slate-300 hover:text-white">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-extrabold text-white">Simpan Pipeline</button>
            </div>
        </form>
    </div>
</div>
