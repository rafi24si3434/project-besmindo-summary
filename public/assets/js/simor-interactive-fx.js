/**
 * SIMOR BMS — TABLE INTELLIGENCE & METRIC FX
 * PT. Besmindo Materi Sewatama
 *
 * Modul yang benar-benar dipakai view:
 * 1. SimorFleetTableIntelligence: Live Rig Search, Multi-Metric Filter, Sorter, & Excel TSV Exporter
 * 2. SimorDataHygiene: Decimal Normalizer & Negative Number Shield
 * 3. SimorOdometer: Fluid Metric Counters & Interactive Unit Toggles
 * 4. SimorClickToCopy: Haptic Telemetry Clipboard Engine
 *
 * Draft, toast, submit guard, dan monitor koneksi ada di simor-utils.js.
 */

(function (window, document) {
    'use strict';

    // ══════════════════════════════════════════════════════════════════════
    // FLEET TABLE INTELLIGENCE (LIVE SEARCH, MULTI-FILTER & SORTER)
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
    // INITIALIZATION
    // ══════════════════════════════════════════════════════════════════════
    function initAll() {
        SimorOdometer.init();
        SimorClickToCopy.init();
        SimorFleetTableIntelligence.init();
        SimorDataHygiene.init();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Export module references ke window
    window.SimorFleetTableIntelligence  = SimorFleetTableIntelligence;
    window.SimorOdometer                = SimorOdometer;

})(window, document);
