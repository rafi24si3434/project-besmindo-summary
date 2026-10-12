/**
 * SIMOR BMS — INDUSTRIAL TELEMETRY FX & OPERATIONAL INTELLIGENCE SUITE
 * PT. Besmindo Materi Sewatama
 *
 * Highly productive, rigorous oilfield logic without intrusive popups:
 * 1. SimorCommandPalette: Fast Rig & Module Navigator
 * 2. SimorFinancialSimulator: ODR & Downtime Revenue Loss / Opportunity Calculator
 * 3. SimorFleetTableIntelligence: Live Rig Search, Multi-Metric Filter, Sorter, & Excel TSV Exporter
 * 4. SimorDayBalanceAuditor: Real-time 24.00-Hour Day Balance & Anomaly Indicator
 * 5. SimorDataHygiene: Decimal Normalizer & Negative Number Shield
 * 6. SimorOdometer: Fluid Metric Counters & Interactive Unit Toggles
 * 7. SimorClickToCopy: Haptic Telemetry Clipboard Engine
 * 8. SimorJakartaClock: Live WIB Telemetry Clock & 12-Hour Rig Shift Tracker (Siang / Malam)
 * 9. SimorFormAutoSave: Form Draft Recovery via LocalStorage
 */

(function (window, document) {
    'use strict';

    const BASE_URL = (window.SIMOR_BASE_URL || window.location.origin).replace(/\/+$/, '');

    // 18 Rigs Official Besmindo Database with Actual ODR (Operating Day Rate)
    const BESMINDO_RIGS = [
        { id: 1,  code: 'RIG 01', type: 'Carrier Rig 250HP', odr: 95000000 },
        { id: 2,  code: 'RIG 02', type: 'Carrier Rig 250HP', odr: 95000000 },
        { id: 3,  code: 'RIG 03', type: 'Carrier Rig 350HP', odr: 110000000 },
        { id: 4,  code: 'RIG 04', type: 'Carrier Rig 350HP', odr: 110000000 },
        { id: 5,  code: 'RIG 05', type: 'Carrier Rig 450HP', odr: 125000000 },
        { id: 6,  code: 'RIG 06', type: 'Carrier Rig 450HP', odr: 125000000 },
        { id: 7,  code: 'RIG 07', type: 'Carrier Rig 550HP', odr: 140000000 },
        { id: 8,  code: 'RIG 08', type: 'Carrier Rig 550HP', odr: 140000000 },
        { id: 9,  code: 'RIG 09', type: 'Carrier Rig 550HP', odr: 140000000 },
        { id: 10, code: 'RIG 10', type: 'Carrier Rig 550HP', odr: 140000000 },
        { id: 11, code: 'RIG 11', type: 'Carrier Rig 550HP', odr: 140000000 },
        { id: 12, code: 'RIG 12', type: 'Carrier Rig 550HP', odr: 140000000 },
        { id: 13, code: 'RIG 13', type: 'Carrier Rig 550HP', odr: 140000000 },
        { id: 14, code: 'RIG 14', type: 'Carrier Rig 550HP', odr: 140000000 },
        { id: 15, code: 'RIG 15', type: 'Carrier Rig 650HP', odr: 155000000 },
        { id: 16, code: 'RIG 16', type: 'Carrier Rig 650HP', odr: 155000000 },
        { id: 17, code: 'RIG 17', type: 'Carrier Rig 750HP', odr: 175000000 },
        { id: 18, code: 'RIG 18', type: 'Carrier Rig 750HP', odr: 175000000 }
    ];

    // ══════════════════════════════════════════════════════════════════════
    // 1. FAST RIG & MODULE FINDER (COMMAND PALETTE)
    // ══════════════════════════════════════════════════════════════════════
    const SimorCommandPalette = {
        modal: null,
        input: null,
        list: null,
        selectedIndex: 0,
        items: [],

        init() {
            if (this.modal) return;
            this.buildDOM();
            this.prepareItems();
            this.bindEvents();
        },

        buildDOM() {
            let el = document.getElementById('simorCommandPaletteModal');
            if (!el) {
                el = document.createElement('div');
                el.id = 'simorCommandPaletteModal';
                el.innerHTML = `
                    <div class="cmd-palette-box" role="dialog" aria-modal="true" aria-label="Pencarian Rig dan Modul">
                        <div class="cmd-search-header">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-sm"></i>
                            <input type="text" class="cmd-search-input" id="cmdPaletteInput" placeholder="Ketik nama Rig atau modul... (Contoh: Rig 01, NPT, Log, Simulasi)" autocomplete="off">
                            <button type="button" onclick="SimorCommandPalette.close()" class="px-2 py-1 rounded bg-white/[0.06] hover:bg-white/[0.12] text-[11px] font-bold text-slate-400 hover:text-white transition">Tutup</button>
                        </div>
                        <div class="cmd-results-list" id="cmdPaletteList"></div>
                        <div class="cmd-footer">
                            <div class="flex items-center gap-3">
                                <span>Pilih dengan mouse atau tombol panah</span>
                            </div>
                            <span class="text-[10px] text-slate-500 uppercase tracking-wider font-mono">SIMOR BMS // TELEMETRY FINDER</span>
                        </div>
                    </div>
                `;
                document.body.appendChild(el);
            }
            this.modal = el;
            this.input = document.getElementById('cmdPaletteInput');
            this.list  = document.getElementById('cmdPaletteList');
        },

        prepareItems() {
            const now = new Date();
            const currBulan = now.getMonth() + 1;
            const currTahun = now.getFullYear();

            const rigItems = BESMINDO_RIGS.map(r => ({
                group: 'Armada Rig (18 Unit)',
                title: `${r.code} — Lembar Operasi & NPT`,
                desc: `${r.type} · ODR: Rp ${(r.odr / 1000000).toFixed(0)} Jt/hari`,
                icon: 'fa-solid fa-tower-observation text-emerald-400',
                action: () => { window.location.href = `${BASE_URL}/npt/${r.id}/${currBulan}/${currTahun}?view=rig`; }
            }));

            const navItems = [
                {
                    group: 'Modul Navigasi Utama',
                    title: 'Dashboard Utama & Ringkasan Performa',
                    desc: 'Monitoring 18 rig, target revenue, dan KPI operasional',
                    icon: 'fa-solid fa-gauge-high text-blue-400',
                    action: () => { window.location.href = `${BASE_URL}/dashboard`; }
                },
                {
                    group: 'Modul Navigasi Utama',
                    title: 'Daily Report — Daftar Pekerjaan Sumur',
                    desc: 'Pencatatan sumur, miru, ops jam, dan status job',
                    icon: 'fa-solid fa-bore-hole text-sky-400',
                    action: () => { window.location.href = `${BASE_URL}/daily-report`; }
                },
                {
                    group: 'Modul Navigasi Utama',
                    title: 'Log Harian Operasi 24 Jam & Downtime',
                    desc: 'Matriks pencatatan jam kerja rig 24H dan hourly log',
                    icon: 'fa-solid fa-clipboard-list text-amber-400',
                    action: () => { window.location.href = `${BASE_URL}/daily-report/log-harian`; }
                },
                {
                    group: 'Modul Navigasi Utama',
                    title: 'Buku Laporan NPT (Downtime Harian)',
                    desc: 'Rekapitulasi downtime Unpaid dan Standby With Crew',
                    icon: 'fa-solid fa-table-cells text-rose-400',
                    action: () => { window.location.href = `${BASE_URL}/npt`; }
                },
                {
                    group: 'Modul Navigasi Utama',
                    title: 'Tabel Bulanan Summary RAU',
                    desc: 'Laporan bulanan reliability, availability, and utilization',
                    icon: 'fa-solid fa-chart-line text-indigo-400',
                    action: () => { window.location.href = `${BASE_URL}/monthly-report`; }
                },
                {
                    group: 'Modul Navigasi Utama',
                    title: 'Rekapitulasi Tahunan Operasional',
                    desc: 'Akumulasi tahunan performa rig 12 bulan',
                    icon: 'fa-solid fa-calendar-days text-purple-400',
                    action: () => { window.location.href = `${BASE_URL}/rekap-tahunan`; }
                },
                {
                    group: 'Modul Navigasi Utama',
                    title: 'Audit Log & Riwayat Aktivitas Sistem',
                    desc: 'Jejak audit forensik penginputan dan keamanan',
                    icon: 'fa-solid fa-shield-halved text-teal-400',
                    action: () => { window.location.href = `${BASE_URL}/audit-log`; }
                },
                {
                    group: 'Modul Navigasi Utama',
                    title: 'Keamanan Akun & Ubah Password',
                    desc: 'Pengaturan kredensial sesi operator',
                    icon: 'fa-solid fa-key text-amber-500',
                    action: () => { window.location.href = `${BASE_URL}/akun/password`; }
                }
            ];

            const toolItems = [
                {
                    group: 'Kalkulator & Alat Bantu Cerdas',
                    title: 'Kalkulator Simulasi Finansial ODR & NPT',
                    desc: 'Hitung kerugian uang dan dampak downtime pada pendapatan rig',
                    icon: 'fa-solid fa-calculator text-emerald-400',
                    action: () => { SimorFinancialSimulator.open(); }
                },
                {
                    group: 'Kalkulator & Alat Bantu Cerdas',
                    title: 'Ganti Tema Tampilan (Mode Gelap / Terang)',
                    desc: 'Beralih antara kontras obsidian dan kertas putih',
                    icon: 'fa-solid fa-circle-half-stroke text-amber-400',
                    action: () => {
                        const current = document.documentElement.getAttribute('data-theme') || 'dark';
                        if (typeof window.setSimorTheme === 'function') {
                            window.setSimorTheme(current === 'dark' ? 'light' : 'dark');
                        }
                    }
                },
                {
                    group: 'Kalkulator & Alat Bantu Cerdas',
                    title: 'Unduh Seluruh Data (Export Excel Package)',
                    desc: 'Buka bundle ekspor lembar kerja bulanan dan tahunan',
                    icon: 'fa-solid fa-file-excel text-emerald-400',
                    action: () => { window.location.href = `${BASE_URL}/export/bundle-all/${currBulan}/${currTahun}`; }
                },
                {
                    group: 'Kalkulator & Alat Bantu Cerdas',
                    title: 'Keluar dari Sistem (Logout Aman)',
                    desc: 'Tutup sesi aktif dengan konfirmasi keamanan',
                    icon: 'fa-solid fa-power-off text-rose-500',
                    action: () => {
                        if (typeof window.confirmLogout === 'function') {
                            window.confirmLogout();
                        } else {
                            window.location.href = `${BASE_URL}/logout`;
                        }
                    }
                }
            ];

            this.items = [...toolItems, ...navItems, ...rigItems];
        },

        bindEvents() {
            this.input.addEventListener('input', () => {
                this.selectedIndex = 0;
                this.render();
            });

            this.input.addEventListener('keydown', (e) => {
                const visibleItems = this.getFilteredItems();
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    this.selectedIndex = (this.selectedIndex + 1) % Math.max(1, visibleItems.length);
                    this.render(false);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    this.selectedIndex = (this.selectedIndex - 1 + visibleItems.length) % Math.max(1, visibleItems.length);
                    this.render(false);
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (visibleItems[this.selectedIndex]) {
                        this.execute(visibleItems[this.selectedIndex]);
                    }
                } else if (e.key === 'Escape') {
                    this.close();
                }
            });

            this.modal.addEventListener('click', (e) => {
                if (e.target === this.modal) this.close();
            });
        },

        getFilteredItems() {
            const query = (this.input.value || '').trim().toLowerCase();
            if (!query) return this.items.slice(0, 15);

            return this.items.filter(item => {
                return item.title.toLowerCase().includes(query) ||
                       item.desc.toLowerCase().includes(query) ||
                       item.group.toLowerCase().includes(query);
            });
        },

        render(scrollIntoView = true) {
            const filtered = this.getFilteredItems();
            if (filtered.length === 0) {
                this.list.innerHTML = `
                    <div class="py-8 text-center text-slate-500">
                        <i class="fa-solid fa-magnifying-glass text-xl mb-2 opacity-50 block"></i>
                        <p class="text-xs font-semibold">Tidak ditemukan hasil untuk "${this.input.value}"</p>
                    </div>
                `;
                return;
            }

            let html = '';
            let currentGroup = '';

            filtered.forEach((item, idx) => {
                if (item.group !== currentGroup) {
                    currentGroup = item.group;
                    html += `<div class="cmd-group-label">${currentGroup}</div>`;
                }

                const isSelected = idx === this.selectedIndex;
                html += `
                    <div class="cmd-item ${isSelected ? 'is-selected' : ''}" data-index="${idx}">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-7 h-7 rounded-lg bg-white/[0.04] border border-white/[0.08] flex items-center justify-center flex-shrink-0 text-xs">
                                <i class="${item.icon}"></i>
                            </div>
                            <div class="min-w-0 truncate">
                                <span class="block truncate">${item.title}</span>
                                <span class="block text-[11px] text-slate-500 font-normal truncate">${item.desc}</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-[11px] text-slate-500"></i>
                    </div>
                `;
            });

            this.list.innerHTML = html;

            this.list.querySelectorAll('.cmd-item').forEach(el => {
                el.addEventListener('click', () => {
                    const idx = parseInt(el.getAttribute('data-index'), 10);
                    if (filtered[idx]) this.execute(filtered[idx]);
                });
            });

            if (scrollIntoView) {
                const selectedEl = this.list.querySelector('.cmd-item.is-selected');
                if (selectedEl) selectedEl.scrollIntoView({ block: 'nearest' });
            }
        },

        execute(item) {
            this.close();
            if (typeof item.action === 'function') {
                item.action();
            }
        },

        open() {
            this.init();
            this.modal.classList.add('is-open');
            this.input.value = '';
            this.selectedIndex = 0;
            this.render();
            setTimeout(() => this.input.focus(), 60);
        },

        close() {
            if (this.modal) {
                this.modal.classList.remove('is-open');
            }
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 2. FINANCIAL ODR & DOWNTIME LOSS / REVENUE IMPACT SIMULATOR
    // ══════════════════════════════════════════════════════════════════════
    const SimorFinancialSimulator = {
        modal: null,

        init() {
            if (this.modal) return;
            this.buildDOM();
            this.bindEvents();
            this.calculate();
        },

        buildDOM() {
            let el = document.getElementById('simorFinancialModal');
            if (!el) {
                el = document.createElement('div');
                el.id = 'simorFinancialModal';

                let rigOptions = BESMINDO_RIGS.map(r => `
                    <option value="${r.id}" data-odr="${r.odr}" ${r.id === 1 ? 'selected' : ''}>
                        ${r.code} (${r.type}) — Rp ${(r.odr / 1000000).toFixed(0)} Jt/hari
                    </option>
                `).join('');

                el.innerHTML = `
                    <div class="fin-calc-box" role="dialog" aria-modal="true" aria-label="Simulasi Finansial ODR">
                        <div class="p-5 border-b border-white/[0.08] flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-sm">
                                    <i class="fa-solid fa-calculator"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-white tracking-tight">Kalkulator Simulasi Finansial ODR & NPT</h3>
                                    <p class="text-[11px] text-slate-400">Analisis dampak finansial downtime dan potensi pemulihan pendapatan rig</p>
                                </div>
                            </div>
                            <button type="button" onclick="SimorFinancialSimulator.close()" class="w-8 h-8 rounded-lg bg-white/[0.04] hover:bg-white/[0.1] text-slate-400 hover:text-white flex items-center justify-center transition">
                                <i class="fa-solid fa-xmark text-sm"></i>
                            </button>
                        </div>

                        <div class="p-5 space-y-4 max-h-[75vh] overflow-y-auto">
                            <!-- Baris 1: Pilih Rig & Hari Periode -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                                <div class="sm:col-span-8">
                                    <label class="block text-xs font-bold text-slate-300 mb-1">Pilih Unit Rig:</label>
                                    <select id="finRigSelect" class="w-full px-3 py-2 rounded-lg bg-white/[0.04] border border-white/[0.1] text-xs font-semibold text-white focus:outline-none focus:border-emerald-400 cursor-pointer">
                                        ${rigOptions}
                                    </select>
                                </div>
                                <div class="sm:col-span-4">
                                    <label class="block text-xs font-bold text-slate-300 mb-1">Hari Kerja / Bulan:</label>
                                    <select id="finDaysSelect" class="w-full px-3 py-2 rounded-lg bg-white/[0.04] border border-white/[0.1] text-xs font-semibold text-white focus:outline-none focus:border-emerald-400 cursor-pointer">
                                        <option value="30" selected>30 Hari (720 Jam)</option>
                                        <option value="31">31 Hari (744 Jam)</option>
                                        <option value="28">28 Hari (672 Jam)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Baris 2: Input Jam Downtime & Slider Interaktif -->
                            <div class="p-4 rounded-xl bg-white/[0.02] border border-white/[0.06] space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <label class="text-xs font-bold text-slate-300">Jam Downtime (NPT Unpaid):</label>
                                    <div class="flex items-center gap-1.5">
                                        <input type="number" id="finHoursInput" min="0" max="744" step="0.5" value="24" class="w-20 px-2 py-1 rounded bg-black/40 border border-white/[0.15] text-right font-mono font-bold text-sm text-emerald-400 focus:outline-none focus:border-emerald-400">
                                        <span class="text-xs font-bold text-slate-400">Jam</span>
                                    </div>
                                </div>
                                <input type="range" id="finHoursSlider" min="0" max="168" step="0.5" value="24" class="fin-slider-track">
                                <div class="flex justify-between text-[10px] font-mono text-slate-500">
                                    <span>0 Jam (Zero DT)</span>
                                    <span>24 Jam (1 Hari)</span>
                                    <span>72 Jam (3 Hari)</span>
                                    <span>168 Jam (1 Minggu)</span>
                                </div>
                            </div>

                            <!-- Baris 3: Hasil Komputasi Finansial -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/20">
                                    <span class="text-[10px] font-mono font-semibold uppercase tracking-wider text-rose-400 block mb-1">POTENSI KERUGIAN REVENUE (LOSS)</span>
                                    <h4 id="finLossVal" class="text-xl sm:text-2xl font-extrabold text-white font-mono">Rp 0</h4>
                                    <p id="finLossDesc" class="text-[11px] text-slate-400 mt-1">Downtime membakar tarif rig per jam</p>
                                </div>

                                <div class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                                    <span class="text-[10px] font-mono font-semibold uppercase tracking-wider text-emerald-400 block mb-1">PROYEKSI REVENUE AKTUAL</span>
                                    <h4 id="finActualVal" class="text-xl sm:text-2xl font-extrabold text-white font-mono">Rp 0</h4>
                                    <p id="finTargetDesc" class="text-[11px] text-slate-400 mt-1">Dari target kontrak maksimal</p>
                                </div>
                            </div>

                            <!-- Baris 4: Dampak Reliabilitas & Tarif Per Jam -->
                            <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <span class="text-[10px] font-mono text-slate-500 block">TARIF RIG PER JAM:</span>
                                    <span id="finHourlyRate" class="text-sm font-mono font-bold text-slate-200">Rp 0 / Jam</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-slate-500 block">PROYEKSI RELIABILITAS:</span>
                                    <span id="finReliabilityVal" class="text-sm font-mono font-bold text-sky-400">100.00%</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-mono text-slate-500 block">STATUS KINERJA:</span>
                                    <span id="finStatusBadge" class="text-xs font-bold text-emerald-400">OPTIMAL</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 border-t border-white/[0.08] bg-black/20 flex flex-wrap items-center justify-between gap-3">
                            <span class="text-[11px] text-slate-500 font-mono">Rumus: Loss = (ODR / 24 Jam) × Jam Downtime</span>
                            <div class="flex items-center gap-2">
                                <button type="button" id="btnCopyFinSummary" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-copy"></i>
                                    <span>Salin Ringkasan Simulasi</span>
                                </button>
                                <button type="button" onclick="SimorFinancialSimulator.close()" class="px-3 py-1.5 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] text-slate-300 font-bold text-xs transition">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                document.body.appendChild(el);
            }
            this.modal = el;
        },

        bindEvents() {
            const rigSel = document.getElementById('finRigSelect');
            const daysSel = document.getElementById('finDaysSelect');
            const hrsInput = document.getElementById('finHoursInput');
            const hrsSlider = document.getElementById('finHoursSlider');
            const btnCopy = document.getElementById('btnCopyFinSummary');

            if (rigSel) rigSel.addEventListener('change', () => this.calculate());
            if (daysSel) daysSel.addEventListener('change', () => this.calculate());

            if (hrsInput && hrsSlider) {
                hrsInput.addEventListener('input', () => {
                    hrsSlider.value = hrsInput.value;
                    this.calculate();
                });
                hrsSlider.addEventListener('input', () => {
                    hrsInput.value = hrsSlider.value;
                    this.calculate();
                });
            }

            if (btnCopy) {
                btnCopy.addEventListener('click', () => this.copySummary());
            }

            this.modal.addEventListener('click', (e) => {
                if (e.target === this.modal) this.close();
            });
        },

        calculate() {
            const rigSel = document.getElementById('finRigSelect');
            const daysSel = document.getElementById('finDaysSelect');
            const hrsInput = document.getElementById('finHoursInput');

            if (!rigSel || !daysSel || !hrsInput) return;

            const selectedOpt = rigSel.options[rigSel.selectedIndex];
            const odr = parseFloat(selectedOpt.getAttribute('data-odr')) || 95000000;
            const days = parseInt(daysSel.value, 10) || 30;
            const hours = Math.max(0, parseFloat(hrsInput.value) || 0);

            const totalPeriodHours = days * 24;
            const hourlyRate = odr / 24;
            const revenueTarget = odr * days;
            const lossAmount = hourlyRate * hours;
            const actualRevenue = Math.max(0, revenueTarget - lossAmount);
            const reliability = totalPeriodHours > 0 ? Math.max(0, (1 - (hours / totalPeriodHours)) * 100) : 0;

            // Update UI
            document.getElementById('finHourlyRate').textContent = 'Rp ' + Math.round(hourlyRate).toLocaleString('id-ID') + ' / Jam';
            document.getElementById('finLossVal').textContent = 'Rp ' + Math.round(lossAmount).toLocaleString('id-ID');
            document.getElementById('finActualVal').textContent = 'Rp ' + Math.round(actualRevenue).toLocaleString('id-ID');
            document.getElementById('finLossDesc').textContent = `Setara ${(hours / 24).toFixed(1)} hari operasi hilang (${hours} jam)`;
            document.getElementById('finTargetDesc').textContent = `Target Maks: Rp ${(revenueTarget / 1000000000).toFixed(2)} Miliar`;
            document.getElementById('finReliabilityVal').textContent = reliability.toFixed(2) + '%';

            const statusBadge = document.getElementById('finStatusBadge');
            if (reliability >= 95) {
                statusBadge.textContent = 'OPTIMAL';
                statusBadge.className = 'text-xs font-bold text-emerald-400';
            } else if (reliability >= 85) {
                statusBadge.textContent = 'PERLU PERHATIAN';
                statusBadge.className = 'text-xs font-bold text-amber-400';
            } else {
                statusBadge.textContent = 'KRITIS / REVENUE LOSS';
                statusBadge.className = 'text-xs font-bold text-rose-400';
            }
        },

        copySummary() {
            const rigSel = document.getElementById('finRigSelect');
            const daysSel = document.getElementById('finDaysSelect');
            const hrsInput = document.getElementById('finHoursInput');
            const lossText = document.getElementById('finLossVal').textContent;
            const actualText = document.getElementById('finActualVal').textContent;
            const relText = document.getElementById('finReliabilityVal').textContent;

            const rigName = rigSel.options[rigSel.selectedIndex].text;
            const days = daysSel.value;
            const hours = hrsInput.value;

            const summary = [
                `*LAPORAN SIMULASI FINANSIAL ODR — SIMOR BMS*`,
                `Armada: ${rigName}`,
                `Periode: ${days} Hari Kalender`,
                `Jam Downtime (NPT): ${hours} Jam`,
                `Estimasi Nilai Kerugian (Loss): ${lossText}`,
                `Proyeksi Realisasi Revenue: ${actualText}`,
                `Proyeksi Reliabilitas: ${relText}`,
                `Dicatat otomatis via Sistem SIMOR BMS (PT. Besmindo Materi Sewatama)`
            ].join('\n');

            navigator.clipboard.writeText(summary).then(() => {
                if (window.SimorToast) {
                    window.SimorToast.success('Ringkasan simulasi berhasil disalin ke clipboard.', 'DISALIN');
                } else {
                    alert('Ringkasan simulasi berhasil disalin ke clipboard!');
                }
            }).catch(() => {});
        },

        open() {
            this.init();
            this.modal.classList.add('is-open');
        },

        close() {
            if (this.modal) {
                this.modal.classList.remove('is-open');
            }
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 3. FLEET TABLE INTELLIGENCE (LIVE SEARCH, MULTI-FILTER & SORTER)
    // ══════════════════════════════════════════════════════════════════════
    const SimorFleetTableIntelligence = {
        init() {
            const tables = document.querySelectorAll('.simor-fleet-table, table[data-fleet-table]');
            tables.forEach(table => this.enhanceTable(table));
        },

        enhanceTable(table) {
            if (table.getAttribute('data-enhanced') === 'true') return;
            table.setAttribute('data-enhanced', 'true');

            const thead = table.querySelector('thead');
            const tbody = table.querySelector('tbody');
            if (!thead || !tbody) return;

            // Injeksi Toolbar di atas tabel
            const wrapper = table.closest('.overflow-x-auto') || table.parentElement;
            if (wrapper) {
                const toolbar = document.createElement('div');
                toolbar.className = 'simor-table-toolbar';
                toolbar.innerHTML = `
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="simor-table-search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" placeholder="Cari kode rig atau angka..." class="fleet-search-input">
                        </div>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <button type="button" class="simor-filter-chip is-active" data-filter="all">Semua (18 Rig)</button>
                            <button type="button" class="simor-filter-chip" data-filter="zero-npt">Zero NPT (100%)</button>
                            <button type="button" class="simor-filter-chip" data-filter="has-npt">Ada Downtime</button>
                            <button type="button" class="simor-filter-chip" data-filter="high-util">Utilitas ≥75%</button>
                            <button type="button" class="simor-filter-chip" data-filter="low-rel">Reliabilitas <90%</button>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" class="px-2.5 py-1.5 rounded-lg bg-emerald-600/15 hover:bg-emerald-600/25 border border-emerald-500/30 text-emerald-400 text-xs font-bold transition flex items-center gap-1.5 btn-export-tsv" title="Salin seluruh baris yang tampil langsung ke format tabel Excel">
                            <i class="fa-solid fa-file-excel"></i>
                            <span>Salin ke Excel (TSV)</span>
                        </button>
                    </div>
                `;
                wrapper.parentNode.insertBefore(toolbar, wrapper);

                const searchInput = toolbar.querySelector('.fleet-search-input');
                const chips = toolbar.querySelectorAll('.simor-filter-chip');
                const btnTsv = toolbar.querySelector('.btn-export-tsv');

                let currentFilter = 'all';

                const applyFilters = () => {
                    const query = (searchInput.value || '').trim().toLowerCase();
                    const rows = tbody.querySelectorAll('tr');

                    rows.forEach(row => {
                        const text = row.innerText.toLowerCase();
                        let matchesQuery = !query || text.includes(query);
                        let matchesChip = true;

                        if (currentFilter === 'zero-npt') {
                            // Cek apakah reliability 100% atau unpaid 0
                            matchesChip = text.includes('100.0%') || text.includes('100%');
                        } else if (currentFilter === 'has-npt') {
                            // Ada jam downtime > 0 (tidak 100%)
                            matchesChip = !text.includes('100.0%') && !text.includes('100%');
                        } else if (currentFilter === 'high-util') {
                            // Cek utilitas tinggi
                            matchesChip = row.innerHTML.includes('bg-emerald-400');
                        } else if (currentFilter === 'low-rel') {
                            matchesChip = row.innerHTML.includes('text-rose-400');
                        }

                        row.style.display = (matchesQuery && matchesChip) ? '' : 'none';
                    });
                };

                searchInput.addEventListener('input', applyFilters);

                chips.forEach(chip => {
                    chip.addEventListener('click', () => {
                        chips.forEach(c => c.classList.remove('is-active'));
                        chip.classList.add('is-active');
                        currentFilter = chip.getAttribute('data-filter');
                        applyFilters();
                    });
                });

                if (btnTsv) {
                    btnTsv.addEventListener('click', () => this.exportToTsv(table));
                }
            }

            // Aktifkan Column Header Sorting
            const thList = thead.querySelectorAll('th');
            thList.forEach((th, colIdx) => {
                th.classList.add('simor-sortable-th');
                th.innerHTML = `${th.innerHTML} <span class="simor-sort-arrow"><i class="fa-solid fa-sort"></i></span>`;

                let asc = true;
                th.addEventListener('click', () => {
                    thList.forEach(other => {
                        if (other !== th) {
                            other.classList.remove('simor-sort-asc', 'simor-sort-desc');
                            const icon = other.querySelector('.simor-sort-arrow i');
                            if (icon) icon.className = 'fa-solid fa-sort';
                        }
                    });

                    th.classList.remove('simor-sort-asc', 'simor-sort-desc');
                    th.classList.add(asc ? 'simor-sort-asc' : 'simor-sort-desc');
                    const icon = th.querySelector('.simor-sort-arrow i');
                    if (icon) icon.className = asc ? 'fa-solid fa-sort-up' : 'fa-solid fa-sort-down';

                    this.sortTableByColumn(tbody, colIdx, asc);
                    asc = !asc;
                });
            });
        },

        sortTableByColumn(tbody, colIdx, asc) {
            const rows = Array.from(tbody.querySelectorAll('tr'));
            rows.sort((rowA, rowB) => {
                const cellA = (rowA.children[colIdx]?.innerText || '').trim();
                const cellB = (rowB.children[colIdx]?.innerText || '').trim();

                // Cek apakah angka, persen, atau mata uang
                const cleanA = cellA.replace(/[^0-9.-]/g, '');
                const cleanB = cellB.replace(/[^0-9.-]/g, '');

                const numA = parseFloat(cleanA);
                const numB = parseFloat(cleanB);

                if (!isNaN(numA) && !isNaN(numB) && cleanA !== '' && cleanB !== '') {
                    return asc ? numA - numB : numB - numA;
                }

                return asc ? cellA.localeCompare(cellB) : cellB.localeCompare(cellA);
            });

            rows.forEach(r => tbody.appendChild(r));
        },

        exportToTsv(table) {
            const rows = [];
            const headers = [];
            table.querySelectorAll('thead th').forEach(th => {
                headers.push(th.innerText.replace(/[\n\r]+/g, ' ').trim());
            });
            rows.push(headers.join('\t'));

            table.querySelectorAll('tbody tr').forEach(tr => {
                if (tr.style.display !== 'none') {
                    const cols = [];
                    tr.querySelectorAll('td').forEach(td => {
                        cols.push(td.innerText.replace(/[\n\r\t]+/g, ' ').trim());
                    });
                    rows.push(cols.join('\t'));
                }
            });

            const tsvContent = rows.join('\n');
            navigator.clipboard.writeText(tsvContent).then(() => {
                if (window.SimorToast) {
                    window.SimorToast.success('Tabel berhasil disalin dalam format TSV. Langsung Paste (Ctrl+V) di Microsoft Excel!', 'EKSPOR EXCEL');
                } else {
                    alert('Tabel berhasil disalin! Anda bisa langsung Paste (Ctrl+V) ke Microsoft Excel.');
                }
            }).catch(() => {});
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 4. REALTIME 24-HOUR DAY BALANCE AUDITOR
    // ══════════════════════════════════════════════════════════════════════
    const SimorDayBalanceAuditor = {
        init() {
            // Deteksi formulir yang memiliki field jam operasi
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                const miruField = form.querySelector('[name="miru_jam"], #inputMiru, #miru_jam');
                const opsField  = form.querySelector('[name="ops_jam"], #inputOps, #ops_jam');
                const dtField   = form.querySelector('[name="total_dt"], #inputDt, #total_dt');

                if (miruField && opsField) {
                    this.attachAuditor(form, miruField, opsField, dtField);
                }
            });
        },

        attachAuditor(form, miruField, opsField, dtField) {
            let bar = form.querySelector('.simor-balance-auditor');
            if (!bar) {
                bar = document.createElement('div');
                bar.className = 'simor-balance-auditor';
                form.insertBefore(bar, form.firstChild);
            }

            const update = () => {
                const parseNum = (el) => {
                    if (!el) return 0;
                    const val = (el.value || '0').replace(',', '.');
                    return Math.max(0, parseFloat(val) || 0);
                };

                const miru = parseNum(miruField);
                const ops  = parseNum(opsField);
                const dt   = parseNum(dtField);
                const total = miru + ops + dt;
                const diff  = 24.00 - total;
                const pct   = Math.min(100, Math.max(0, (total / 24.00) * 100));

                let badgeClass = 'is-balanced';
                let fillColor = '#10b981';
                let statusMsg = '';
                let autofillBtn = '';

                if (Math.abs(diff) < 0.01) {
                    badgeClass = 'is-balanced';
                    fillColor = '#10b981';
                    statusMsg = `<span class="text-xs font-bold text-emerald-400">✓ 24.00 / 24.00 Jam (Seimbang Sempurna)</span>`;
                } else if (diff > 0) {
                    badgeClass = 'is-under';
                    fillColor = '#f59e0b';
                    statusMsg = `<span class="text-xs font-bold text-amber-400">⚠ Kurang ${diff.toFixed(2)} Jam (Sisa Waktu Belum Teralokasi)</span>`;
                    autofillBtn = `
                        <button type="button" class="btn-balance-autofill px-2.5 py-1 rounded bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/40 text-xs font-bold transition">
                            Isi Sisa ${diff.toFixed(2)}j ke OPS
                        </button>
                    `;
                } else {
                    badgeClass = 'is-over';
                    fillColor = '#f43f5e';
                    statusMsg = `<span class="text-xs font-bold text-rose-400">⛔ Melebihi 24 Jam (+${Math.abs(diff).toFixed(2)} Jam) — Anomali Fisik!</span>`;
                }

                bar.className = `simor-balance-auditor ${badgeClass}`;
                bar.innerHTML = `
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-clock-rotate-left text-sm ${diff === 0 ? 'text-emerald-400' : (diff > 0 ? 'text-amber-400' : 'text-rose-400')}"></i>
                        <div class="leading-tight">
                            <span class="text-[10px] font-mono text-slate-400 block uppercase tracking-wider">AUDIT ALOKASI 24 JAM:</span>
                            ${statusMsg}
                        </div>
                    </div>
                    <div class="flex items-center gap-3 flex-1 max-w-xs">
                        <div class="simor-balance-progress-track">
                            <div class="simor-balance-progress-fill" style="width: ${pct}%; background-color: ${fillColor}"></div>
                        </div>
                        <span class="text-xs font-mono font-bold text-slate-300 shrink-0">${total.toFixed(2)} / 24.00j</span>
                    </div>
                    ${autofillBtn}
                `;

                const btnAuto = bar.querySelector('.btn-balance-autofill');
                if (btnAuto) {
                    btnAuto.onclick = () => {
                        const currentOps = parseNum(opsField);
                        opsField.value = (currentOps + diff).toFixed(2);
                        opsField.dispatchEvent(new Event('input'));
                    };
                }
            };

            [miruField, opsField, dtField].forEach(f => {
                if (f) f.addEventListener('input', update);
            });

            update();
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 5. DATA HYGIENE (COMMA TO DOT, NO NEGATIVE NUMBERS, DATE VALIDATION)
    // ══════════════════════════════════════════════════════════════════════
    const SimorDataHygiene = {
        init() {
            // Auto convert comma to dot and strip negatives on hour/decimal inputs
            document.querySelectorAll('input[type="number"], input[inputmode="decimal"]').forEach(input => {
                input.addEventListener('blur', () => {
                    if (input.value) {
                        let cleaned = input.value.replace(',', '.');
                        let num = parseFloat(cleaned);
                        if (!isNaN(num) && num < 0 && !input.hasAttribute('data-allow-negative')) {
                            input.value = '0';
                        }
                    }
                });
            });

            // Date validation: ensure tanggal_selesai >= tanggal_mulai
            const tglMulai = document.querySelector('input[name="tanggal_mulai"]');
            const tglSelesai = document.querySelector('input[name="tanggal_selesai"]');

            if (tglMulai && tglSelesai) {
                const checkDates = () => {
                    if (tglMulai.value && tglSelesai.value) {
                        if (tglSelesai.value < tglMulai.value) {
                            if (window.SimorToast) {
                                window.SimorToast.warning('Tanggal selesai lebih awal daripada tanggal mulai. Rentang disesuaikan otomatis.', 'VALIDASI TANGGAL');
                            }
                            tglSelesai.value = tglMulai.value;
                        }
                    }
                };
                tglMulai.addEventListener('change', checkDates);
                tglSelesai.addEventListener('change', checkDates);
            }
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 7. ODOMETER METRIC NUMBERS & INTERACTIVE UNIT TOGGLES
    // ══════════════════════════════════════════════════════════════════════
    const SimorOdometer = {
        init() {
            const elements = document.querySelectorAll('[data-counter]');
            if (!elements.length) return;

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.animateElement(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            elements.forEach(el => observer.observe(el));
            this.bindUnitToggles();
        },

        animateElement(el) {
            const rawVal = parseFloat(el.getAttribute('data-counter')) || 0;
            const format = el.getAttribute('data-format') || 'int';
            const duration = 1200;
            const start = performance.now();

            el.classList.add('simor-counter-metric');

            function update(now) {
                const elapsed = now - start;
                const progress = Math.min(1, elapsed / duration);
                const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                const current = rawVal * ease;

                el.textContent = SimorOdometer.formatValue(current, format, false);

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    el.textContent = SimorOdometer.formatValue(rawVal, format, false);
                }
            }

            requestAnimationFrame(update);
        },

        formatValue(val, format, isCompact = false) {
            if (format === 'currency') {
                if (isCompact && val >= 1000000000) {
                    return 'Rp ' + (val / 1000000000).toFixed(2) + ' M';
                } else if (isCompact && val >= 1000000) {
                    return 'Rp ' + (val / 1000000).toFixed(2) + ' Jt';
                }
                return 'Rp ' + Math.round(val).toLocaleString('id-ID');
            } else if (format === 'percent') {
                return (val).toFixed(2) + '%';
            } else if (format === 'hours') {
                if (isCompact) {
                    return ((val / 24) * 100).toFixed(1) + '% Hari';
                }
                return val.toFixed(2) + ' Jam';
            }
            return Math.round(val).toLocaleString('id-ID');
        },

        bindUnitToggles() {
            document.querySelectorAll('[data-counter]').forEach(el => {
                const format = el.getAttribute('data-format');
                if (format === 'currency' || format === 'hours') {
                    el.setAttribute('title', 'Klik untuk beralih format ringkas / penuh');
                    let isCompact = false;
                    el.addEventListener('click', () => {
                        isCompact = !isCompact;
                        const val = parseFloat(el.getAttribute('data-counter')) || 0;
                        el.textContent = this.formatValue(val, format, isCompact);
                    });
                }
            });
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 8. HAPTIC CLICK-TO-COPY ENGINE
    // ══════════════════════════════════════════════════════════════════════
    const SimorClickToCopy = {
        init() {
            document.addEventListener('click', (e) => {
                const target = e.target.closest('[data-copy], .simor-copyable');
                if (!target) return;

                const textToCopy = target.getAttribute('data-copy') || target.innerText.trim();
                if (!textToCopy) return;

                navigator.clipboard.writeText(textToCopy).then(() => {
                    this.showFeedback(target);
                }).catch(() => {});
            });
        },

        showFeedback(el) {
            el.classList.add('is-copied');

            let tooltip = el.querySelector('.simor-copy-tooltip');
            if (!tooltip) {
                tooltip = document.createElement('span');
                tooltip.className = 'simor-copy-tooltip';
                el.appendChild(tooltip);
            }
            tooltip.textContent = '✓ Disalin ke Clipboard';
            tooltip.classList.add('is-active');

            setTimeout(() => {
                el.classList.remove('is-copied');
                tooltip.classList.remove('is-active');
            }, 1800);
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 9. JAKARTA TELEMETRY CLOCK & RIG 12-HOUR SHIFT TRACKER
    // ══════════════════════════════════════════════════════════════════════
    const SimorJakartaClock = {
        clockEl: null,
        shiftEl: null,

        init() {
            this.clockEl = document.getElementById('simorClockTime');
            this.shiftEl = document.getElementById('simorShiftPill');

            if (!this.clockEl && !this.shiftEl) return;

            this.tick();
            setInterval(() => this.tick(), 1000);
        },

        tick() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            if (this.clockEl) {
                this.clockEl.textContent = `${hours}:${minutes}:${seconds} WIB`;
            }

            const hourNum = now.getHours();
            const isDayShift = hourNum >= 6 && hourNum < 18;

            if (this.shiftEl) {
                if (isDayShift) {
                    this.shiftEl.textContent = 'SHIFT SIANG (DAY TOUR)';
                    this.shiftEl.className = 'text-[10px] font-bold text-amber-400 uppercase tracking-wider';
                } else {
                    this.shiftEl.textContent = 'SHIFT MALAM (NIGHT TOUR)';
                    this.shiftEl.className = 'text-[10px] font-bold text-sky-400 uppercase tracking-wider';
                }
            }
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 10. FORM AUTO-SAVE DRAFT & RECOVERY
    // ══════════════════════════════════════════════════════════════════════
    const SimorFormAutoSave = {
        init() {
            const forms = document.querySelectorAll('form[data-autosave]');
            forms.forEach(form => this.setupForm(form));
        },

        setupForm(form) {
            const key = 'simor_draft_' + form.getAttribute('data-autosave');
            const savedDraft = localStorage.getItem(key);

            if (savedDraft) {
                try {
                    const data = JSON.parse(savedDraft);
                    this.showRecoveryPill(form, data, key);
                } catch (e) {}
            }

            let saveTimeout;
            form.addEventListener('input', () => {
                clearTimeout(saveTimeout);
                saveTimeout = setTimeout(() => {
                    const formData = new FormData(form);
                    const obj = {};
                    formData.forEach((val, k) => {
                        if (!k.includes('csrf') && !k.includes('password')) {
                            obj[k] = val;
                        }
                    });
                    localStorage.setItem(key, JSON.stringify(obj));
                }, 800);
            });

            form.addEventListener('submit', () => {
                localStorage.removeItem(key);
            });
        },

        showRecoveryPill(form, data, key) {
            const pill = document.createElement('div');
            pill.className = 'simor-draft-recovery-pill';
            pill.innerHTML = `
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-sky-400"></i>
                    <span>Draf formulir sebelumnya ditemukan. Ingin memulihkan data?</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" class="px-2.5 py-1 rounded bg-sky-500 hover:bg-sky-400 text-white font-bold text-xs transition" id="btnRestoreDraft">
                        Pulihkan Draf
                    </button>
                    <button type="button" class="px-2 py-1 rounded hover:bg-white/[0.08] text-slate-400 text-xs transition" id="btnDiscardDraft">
                        Abaikan
                    </button>
                </div>
            `;

            form.prepend(pill);

            pill.querySelector('#btnRestoreDraft').onclick = () => {
                Object.keys(data).forEach(name => {
                    const field = form.elements[name];
                    if (field) field.value = data[name];
                });
                pill.remove();
                if (window.SimorToast) SimorToast.info('Draf formulir berhasil dipulihkan.', 'DRAF DIPULIHKAN');
            };

            pill.querySelector('#btnDiscardDraft').onclick = () => {
                localStorage.removeItem(key);
                pill.remove();
            };
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // INITIALIZATION
    // ══════════════════════════════════════════════════════════════════════
    function initAll() {
        SimorOdometer.init();
        SimorClickToCopy.init();
        SimorJakartaClock.init();
        SimorFormAutoSave.init();
        SimorDayBalanceAuditor.init();
        SimorFleetTableIntelligence.init();
        SimorDataHygiene.init();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Export module references ke window
    window.SimorCommandPalette          = SimorCommandPalette;
    window.SimorFinancialSimulator       = SimorFinancialSimulator;
    window.SimorFleetTableIntelligence  = SimorFleetTableIntelligence;
    window.SimorDayBalanceAuditor       = SimorDayBalanceAuditor;
    window.SimorOdometer                = SimorOdometer;

})(window, document);
