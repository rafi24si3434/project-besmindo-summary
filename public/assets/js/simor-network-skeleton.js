    /**
 * SIMOR BMS — REALTIME NETWORK LATENCY & SKELETON LOADING ENGINE
 * PT. Besmindo Materi Sewatama
 *
 * Automatically monitors network conditions, provides shimmering skeleton loaders
 * during slow connection latency, and alerts operators when offline/lagging.
 */

(function (window, document) {
    'use strict';

    // ══════════════════════════════════════════════════════════════════════
    // 1. TOP LASER VELOCITY PROGRESS BAR CONTROLLER
    // ══════════════════════════════════════════════════════════════════════
    const SimorProgressBar = {
        el: null,
        timer: null,
        progress: 0,

        init() {
            if (!this.el) {
                this.el = document.getElementById('simorGlobalProgressBar');
                if (!this.el) {
                    this.el = document.createElement('div');
                    this.el.id = 'simorGlobalProgressBar';
                    document.body.prepend(this.el);
                }
            }
        },

        start() {
            this.init();
            clearInterval(this.timer);
            this.progress = 15;
            this.el.classList.remove('is-done');
            this.el.classList.add('is-active');
            this.el.style.width = '15%';

            // Progressive crawl simulation
            this.timer = setInterval(() => {
                if (this.progress < 75) {
                    this.progress += Math.random() * 12 + 3;
                } else if (this.progress < 92) {
                    this.progress += Math.random() * 2 + 0.5;
                }
                if (this.el) {
                    this.el.style.width = `${Math.min(95, this.progress)}%`;
                }
            }, 180);
        },

        done() {
            if (!this.el) return;
            clearInterval(this.timer);
            this.progress = 100;
            this.el.style.width = '100%';
            this.el.classList.add('is-done');

            setTimeout(() => {
                if (this.el) {
                    this.el.classList.remove('is-active', 'is-done');
                    this.el.style.width = '0%';
                }
            }, 400);
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 2. SKELETON LOADING CONTROLLER
    // ══════════════════════════════════════════════════════════════════════
    const SimorSkeleton = {
        overlay: null,
        showTimer: null,

        init() {
            if (!this.overlay) {
                let el = document.getElementById('simorGlobalSkeleton');
                if (!el) {
                    el = document.createElement('div');
                    el.id = 'simorGlobalSkeleton';
                    el.innerHTML = this.getGlobalSkeletonHTML();
                    document.body.appendChild(el);
                }
                this.overlay = el;
            }
        },

        getGlobalSkeletonHTML() {
            return `
                <div class="max-w-[1600px] mx-auto space-y-6">
                    <!-- Slow signal indicator badge -->
                    <div class="flex items-center justify-between">
                        <div class="sk-slow-badge">
                            <span class="network-radar-dot"></span>
                            <span id="skBadgeMsg">MEMUAT TELEMETRI RIG...</span>
                        </div>
                        <div class="sk-pill simor-skeleton-anim"></div>
                    </div>

                    <!-- Header Skeleton -->
                    <div class="sk-card">
                        <div class="flex items-center gap-4">
                            <div class="sk-circle-lg simor-skeleton-anim"></div>
                            <div class="flex-1 space-y-2">
                                <div class="sk-line-lg simor-skeleton-anim" style="width: 35%;"></div>
                                <div class="sk-line-sm simor-skeleton-anim" style="width: 55%;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- 4 Bento KPI Cards Skeleton -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        ${[1, 2, 3, 4].map(() => `
                            <div class="sk-card">
                                <div class="flex justify-between items-start">
                                    <div class="sk-line-sm simor-skeleton-anim" style="width: 45%;"></div>
                                    <div class="sk-circle-sm simor-skeleton-anim"></div>
                                </div>
                                <div class="sk-line-xl simor-skeleton-anim" style="width: 65%;"></div>
                                <div class="sk-line-sm simor-skeleton-anim" style="width: 80%;"></div>
                            </div>
                        `).join('')}
                    </div>

                    <!-- Chart & Table Split Skeleton -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                        <div class="lg:col-span-8 sk-card">
                            <div class="flex justify-between mb-2">
                                <div class="sk-line-lg simor-skeleton-anim" style="width: 30%;"></div>
                                <div class="sk-pill simor-skeleton-anim"></div>
                            </div>
                            <div class="sk-chart-box simor-skeleton-anim"></div>
                        </div>
                        <div class="lg:col-span-4 sk-card">
                            <div class="sk-line-lg simor-skeleton-anim mb-2" style="width: 50%;"></div>
                            <div class="space-y-3">
                                ${[1, 2, 3, 4, 5].map(() => `
                                    <div class="flex items-center justify-between py-1.5 border-b border-white/[0.05]">
                                        <div class="sk-line-sm simor-skeleton-anim" style="width: 40%;"></div>
                                        <div class="sk-line-sm simor-skeleton-anim" style="width: 25%;"></div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>

                    <!-- Data Ledger Table Skeleton -->
                    <div class="sk-card">
                        <div class="sk-line-lg simor-skeleton-anim mb-3" style="width: 25%;"></div>
                        <div class="space-y-2">
                            ${[1, 2, 3, 4, 5, 6].map(() => `
                                <div class="sk-table-row">
                                    <div class="sk-circle-sm simor-skeleton-anim"></div>
                                    <div class="sk-line simor-skeleton-anim" style="width: 18%;"></div>
                                    <div class="sk-line simor-skeleton-anim" style="width: 25%;"></div>
                                    <div class="sk-line simor-skeleton-anim" style="width: 15%;"></div>
                                    <div class="sk-line simor-skeleton-anim" style="width: 20%;"></div>
                                    <div class="sk-pill simor-skeleton-anim ml-auto"></div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
        },

        show(delay = 140, msg = 'MEMUAT DATA OPERASIONAL RIG...') {
            this.init();
            clearTimeout(this.showTimer);
            this.showTimer = setTimeout(() => {
                if (this.overlay) {
                    const badgeMsg = document.getElementById('skBadgeMsg');
                    if (badgeMsg) badgeMsg.textContent = msg;
                    this.overlay.classList.add('is-active');
                }
            }, delay);
        },

        hide() {
            clearTimeout(this.showTimer);
            if (this.overlay) {
                this.overlay.classList.remove('is-active');
            }
        },

        // Helper untuk memasang skeleton pada tabel tertentu saat request AJAX
        renderTableRows(tbodyEl, count = 6, cols = 7) {
            if (!tbodyEl) return '';
            const origHtml = tbodyEl.innerHTML;
            let rowsHtml = '';
            for (let i = 0; i < count; i++) {
                rowsHtml += '<tr>';
                for (let j = 0; j < cols; j++) {
                    const width = (j === 0) ? '35px' : (Math.floor(Math.random() * 40) + 40) + '%';
                    rowsHtml += `<td class="p-3"><div class="sk-line simor-skeleton-anim" style="width:${width};"></div></td>`;
                }
                rowsHtml += '</tr>';
            }
            tbodyEl.innerHTML = rowsHtml;
            return origHtml;
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 3. REALTIME NETWORK LATENCY & OFFLINE HUD ENGINE
    // ══════════════════════════════════════════════════════════════════════
    const SimorNetwork = {
        hudEl: null,
        pillEl: null,
        dismissTimer: null,
        lastRTT: 0,
        isOffline: !navigator.onLine,

        init() {
            this.createHUD();
            this.bindEvents();
            this.checkConnectionQuality();
        },

        createHUD() {
            if (!this.hudEl) {
                this.hudEl = document.createElement('div');
                this.hudEl.id = 'simorNetworkHUD';
                this.pillEl = document.createElement('div');
                this.pillEl.className = 'simor-network-pill';
                this.hudEl.appendChild(this.pillEl);
                document.body.appendChild(this.hudEl);
            }
        },

        bindEvents() {
            window.addEventListener('online', () => {
                this.isOffline = false;
                this.showStatus('online', 'Koneksi Pulih', 'Sinyal internet stabil kembali.');
                SimorSkeleton.hide();
                SimorProgressBar.done();
                this.updateTopbarRadar('online');
            });

            window.addEventListener('offline', () => {
                this.isOffline = true;
                this.showStatus('offline', 'Koneksi Terputus', 'Anda sedang offline. Mempertahankan sesi telemetri.');
                this.updateTopbarRadar('offline');
            });

            // Network Information API (jika didukung browser)
            if (navigator.connection) {
                navigator.connection.addEventListener('change', () => {
                    this.checkConnectionQuality();
                });
            }

            // Periodic heartbeat ping to measure genuine rig latency
            setInterval(() => {
                if (!this.isOffline) {
                    this.measureLatency();
                }
            }, 45000); // Setiap 45 detik
        },

        checkConnectionQuality() {
            if (!navigator.onLine) {
                this.isOffline = true;
                this.showStatus('offline', 'Koneksi Terputus', 'Jaringan offline.');
                return;
            }

            const conn = navigator.connection;
            if (conn) {
                const rtt = conn.rtt || 0;
                const type = conn.effectiveType || '';

                if (type === 'slow-2g' || type === '2g' || rtt >= 1200) {
                    this.reportSlowConnection(rtt || 1400);
                }
            }
        },

        async measureLatency() {
            try {
                const startTime = performance.now();
                // Micro ping to server root with cache bust
                const res = await fetch(`/?ping=${Date.now()}`, {
                    method: 'HEAD',
                    cache: 'no-store'
                });
                const duration = Math.round(performance.now() - startTime);
                this.lastRTT = duration;

                if (duration > 1500) {
                    this.reportSlowConnection(duration);
                } else {
                    this.updateTopbarRadar('online', duration);
                }
            } catch (err) {
                // Ignore ping errors
            }
        },

        reportSlowConnection(rtt = 0) {
            const rttStr = rtt > 0 ? ` (~${rtt}ms)` : '';
            this.showStatus(
                'slow',
                'Sinyal Lemah / Latensi Tinggi',
                `Koneksi rig Anda melambat${rttStr}. Mode skeleton aktif.`
            );
            this.updateTopbarRadar('slow', rtt);
        },

        showStatus(type, title, subtitle) {
            if (!this.pillEl) return;
            clearTimeout(this.dismissTimer);

            this.pillEl.className = `simor-network-pill is-${type} is-visible`;
            this.pillEl.innerHTML = `
                <span class="network-radar-dot"></span>
                <div class="leading-tight">
                    <span class="block uppercase tracking-wider text-[10px] opacity-80">${title}</span>
                    <span class="block text-xs font-semibold">${subtitle}</span>
                </div>
            `;

            // Auto-dismiss jika sinyal pulih atau warning ringan
            if (type === 'online') {
                this.dismissTimer = setTimeout(() => {
                    this.pillEl.classList.remove('is-visible');
                }, 4000);
            } else if (type === 'slow') {
                this.dismissTimer = setTimeout(() => {
                    this.pillEl.classList.remove('is-visible');
                }, 7000);
            }
        },

        updateTopbarRadar(status, rtt = 0) {
            const badge = document.getElementById('simorNetworkStatusBadge');
            if (!badge) return;

            if (status === 'offline') {
                badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-rose-500/10 border border-rose-500/30 text-rose-400 text-[10px] font-mono font-bold';
                badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-ping"></span> OFFLINE';
            } else if (status === 'slow') {
                badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-amber-500/10 border border-amber-500/30 text-amber-400 text-[10px] font-mono font-bold';
                badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> LATENSI ${rtt}ms`;
            } else {
                badge.className = 'inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-mono font-semibold';
                badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> SINYAL AKTIF';
            }
        }
    };

    // ══════════════════════════════════════════════════════════════════════
    // 4. GLOBAL PAGE TRANSITION & AJAX INTERCEPTOR
    // ══════════════════════════════════════════════════════════════════════
    function setupInterceptors() {
        // Intercept semua klik tautan internal untuk menampilkan Nano Progress & Skeleton jika sinyal lemot
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href');
            // Abaikan link eksternal, hash, javascript, dan tombol logout/modal
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || href.includes('logout') || link.dataset.noSkeleton) {
                return;
            }

            // Validasi origin yang sama
            try {
                const url = new URL(link.href);
                if (url.origin === window.location.origin) {
                    SimorProgressBar.start();

                    // Jika navigasi membutuhkan waktu lebih dari 180ms (sinyal ngeleg), tampilkan skeleton
                    SimorSkeleton.show(180, 'MEMUAT HALAMAN & TELEMETRI...');
                }
            } catch (err) {}
        });

        // Intercept form submission
        document.addEventListener('submit', (e) => {
            if (e.defaultPrevented) return;
            const form = e.target;
            if (form && !form.dataset.noSkeleton) {
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                    return;
                }
                SimorProgressBar.start();
                SimorSkeleton.show(220, 'MENYIMPAN & MENYINKRONKAN TELEMETRI...');
            }
        });

        // Intercept fetch API untuk memantau request yang lambat
        const origFetch = window.fetch;
        window.fetch = async function (...args) {
            const start = performance.now();
            SimorProgressBar.start();

            try {
                const response = await origFetch.apply(this, args);
                const duration = Math.round(performance.now() - start);

                if (duration > 1600) {
                    SimorNetwork.reportSlowConnection(duration);
                }
                return response;
            } finally {
                SimorProgressBar.done();
                SimorSkeleton.hide();
            }
        };

        // Window unload / complete lifecycle
        window.addEventListener('pageshow', () => {
            SimorProgressBar.done();
            SimorSkeleton.hide();
        });
    }

    // Inisialisasi otomatis saat DOM siap
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            SimorProgressBar.init();
            SimorSkeleton.init();
            SimorNetwork.init();
            setupInterceptors();
        });
    } else {
        SimorProgressBar.init();
        SimorSkeleton.init();
        SimorNetwork.init();
        setupInterceptors();
    }

    // Attach ke window agar dapat dipanggil secara manual jika diperlukan
    window.SimorProgressBar = SimorProgressBar;
    window.SimorSkeleton    = SimorSkeleton;
    window.SimorNetwork      = SimorNetwork;

})(window, document);
