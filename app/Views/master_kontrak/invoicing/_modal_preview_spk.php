<!-- ══════════════════════════════════════════════════════════════════════ -->
<!-- MODAL: LIVE PREVIEW DOKUMEN SPK / WORK ORDER (PDF & GAMBAR)           -->
<!-- ══════════════════════════════════════════════════════════════════════ -->

<div id="modalPreviewSpk" class="mk-modal-backdrop hidden" onclick="if(event.target===this) closeModalPreviewSpk()">
    <div class="mk-modal-dialog w-full max-w-4xl h-[90vh] text-left flex flex-col overflow-hidden shadow-2xl relative" onclick="event.stopPropagation()">
        
        <!-- Header Modal -->
        <div class="p-4 border-b mk-divider flex items-center justify-between shrink-0 bg-slate-50/70 dark:bg-white/[0.02]">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-purple-500/15 text-purple-600 dark:text-purple-400 border border-purple-500/30 flex items-center justify-center text-base font-bold shrink-0">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold font-mono text-slate-900 dark:text-white" id="spkPreviewTitle">
                        Preview Dokumen SPK
                    </h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400" id="spkPreviewSubtitle">
                        Lampiran Surat Perintah Kerja Tambahan PHR
                    </p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <a id="btnDownloadSpkPreview" href="#" target="_blank"
                   class="h-8 px-3 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs flex items-center gap-1.5 transition shadow-sm">
                    <i class="fa-solid fa-download text-xs"></i>
                    <span class="hidden sm:inline">Download SPK</span>
                </a>
                <button type="button" onclick="closeModalPreviewSpk()" class="w-8 h-8 rounded-lg mk-btn-sec flex items-center justify-center text-xs text-slate-400 hover:text-white cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Body Live Preview (PDF iframe or Image) -->
        <div class="flex-1 bg-slate-900 flex items-center justify-center overflow-hidden relative" id="spkPreviewContainer">
            <div class="text-center text-slate-400 font-mono text-xs">
                <i class="fa-solid fa-circle-notch fa-spin text-xl text-purple-500 block mb-2"></i>
                Memuat dokumen SPK...
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="p-3 border-t mk-divider flex items-center justify-between text-xs font-mono text-slate-400 shrink-0 bg-slate-50/50 dark:bg-white/[0.01]">
            <span id="spkPreviewFilename">SPK Document</span>
            <button type="button" onclick="closeModalPreviewSpk()" class="mk-btn-sec h-8 px-3.5 text-xs font-semibold rounded-lg cursor-pointer">
                Tutup Preview
            </button>
        </div>

    </div>
</div>

<script>
function openModalPreviewSpk(woId, woNumber, fileName) {
    if (typeof ensureModalsOnBody === 'function') ensureModalsOnBody();
    const modal = document.getElementById('modalPreviewSpk');
    const container = document.getElementById('spkPreviewContainer');
    const title = document.getElementById('spkPreviewTitle');
    const sub = document.getElementById('spkPreviewSubtitle');
    const dlBtn = document.getElementById('btnDownloadSpkPreview');
    const fname = document.getElementById('spkPreviewFilename');
    if (!modal) return;

    modal.classList.remove('hidden');
    if (typeof lockBackgroundScroll === 'function') lockBackgroundScroll();

    title.textContent = `Dokumen SPK: ${woNumber}`;
    sub.textContent = `Nomor Work Order #${woNumber} &bull; File: ${fileName || 'Lampiran'}`;
    fname.textContent = fileName || 'Dokumen SPK';

    const previewUrl = `<?= base_url('master-kontrak/wo/preview-spk') ?>/${woId}`;
    const downloadUrl = `<?= base_url('master-kontrak/wo/download-spk') ?>/${woId}`;
    dlBtn.href = downloadUrl;

    if (!fileName) {
        container.innerHTML = `
            <div class="p-8 text-center text-slate-400 font-sans space-y-2">
                <i class="fa-solid fa-file-circle-xmark text-4xl text-slate-500 mb-2 block"></i>
                <h4 class="text-sm font-bold text-slate-200">Tidak Ada Berkas Lampiran SPK Fisik</h4>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">
                    Work Order ini didaftarkan tanpa berkas scan PDF/JPG SPK. Anda dapat mengunggah berkas lampiran dengan menekan tombol Edit pada kartu WO.
                </p>
            </div>
        `;
        dlBtn.classList.add('hidden');
        return;
    }

    dlBtn.classList.remove('hidden');

    const ext = fileName.split('.').pop().toLowerCase();
    if (ext === 'pdf') {
        container.innerHTML = `
            <iframe src="${previewUrl}#toolbar=1" class="w-full h-full border-0 bg-slate-900" title="PDF Preview"></iframe>
        `;
    } else {
        container.innerHTML = `
            <div class="w-full h-full overflow-auto flex items-center justify-center p-4">
                <img src="${previewUrl}" alt="Preview SPK" class="max-w-full max-h-full object-contain rounded-lg shadow-lg border border-slate-700">
            </div>
        `;
    }
}

function closeModalPreviewSpk() {
    const modal = document.getElementById('modalPreviewSpk');
    const container = document.getElementById('spkPreviewContainer');
    if (!modal) return;
    modal.classList.add('hidden');
    if (container) container.innerHTML = '';
    if (typeof unlockBackgroundScroll === 'function') unlockBackgroundScroll();
}
</script>
