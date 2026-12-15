/**
 * SIMOR BMS — OPERASIONAL UTILITIES
 * PT. Besmindo Materi Sewatama
 *
 * Empat modul lapangan yang benar-benar terpasang di view:
 *   1. SimorNotify     — toast konsisten, juga pengganti alert() via simorAlert()
 *   2. SimorDraft      — draf form ke localStorage + peringatan beforeunload
 *   3. SimorSubmitGuard— blokir submit ganda, indikator tombol ringan
 *   4. SimorConnection — banner saat jaringan lapangan putus
 *
 * Semua modul tidak menyentuh DOM kecuali elemen targetnya ada.
 */
(function (window, document) {
    'use strict';

    // ═══════════════════════════════════════════════════════════════════════
    // UTIL DASAR — dipakai view lewat window.SimorUtil.debounce
    // ═══════════════════════════════════════════════════════════════════════
    function debounce(fn, wait) {
        let t;
        return function (...args) {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), wait);
        };
    }

    window.SimorUtil = { debounce };

    // ═══════════════════════════════════════════════════════════════════════
    // 1. TOAST — fallback ringan bila SimorToast belum termuat
    // ═══════════════════════════════════════════════════════════════════════
    const SimorNotify = {
        host: null,

        ensureHost() {
            if (!this.host || !this.host.isConnected) {
                this.host = document.createElement('div');
                this.host.className = 'smtoast-host';
                this.host.setAttribute('role', 'status');
                this.host.setAttribute('aria-live', 'polite');
                document.body.appendChild(this.host);
            }
            return this.host;
        },

        show(type, message, timeout = 4500) {
            if (window.SimorToast && typeof window.SimorToast[type] === 'function') {
                return window.SimorToast[type](String(message));
            }

            const host = this.ensureHost();
            const el = document.createElement('div');
            el.className = `smtoast smtoast-${type}`;
            el.innerHTML = '<i class="smtoast-ico"></i><span class="smtoast-msg"></span>';
            el.querySelector('.smtoast-msg').textContent = String(message);
            host.appendChild(el);

            requestAnimationFrame(() => el.classList.add('is-in'));

            const close = () => {
                el.classList.remove('is-in');
                setTimeout(() => el.remove(), 200);
            };
            el.addEventListener('click', close);
            if (timeout > 0) setTimeout(close, timeout);
            return el;
        },

        success(m, t) { return this.show('success', m, t); },
        error(m, t) { return this.show('error', m, t); },
        warning(m, t) { return this.show('warning', m, t); },
        info(m, t) { return this.show('info', m, t); }
    };

    window.SimorNotify = SimorNotify;

    // Pengganti alert(): peringatan yang tidak memblokir render.
    window.simorAlert = function (message) {
        SimorNotify.warning(message);
    };

    // ═══════════════════════════════════════════════════════════════════════
    // 2. DRAFT MANAGER — proteksi data hilang
    //    Atribut: <form data-draft="kunci-unik">
    // ═══════════════════════════════════════════════════════════════════════
    const SimorDraft = {
        TTL_MS: 7 * 24 * 3600 * 1000,
        SAVE_DELAY: 700,
        dirty: false,

        init() {
            const forms = document.querySelectorAll('form[data-draft]');
            if (!forms.length) return;

            forms.forEach(form => this.attach(form));

            window.addEventListener('beforeunload', (e) => {
                if (!this.dirty) return;
                e.preventDefault();
                e.returnValue = '';
                return '';
            });
        },

        /**
         * Kunci draf = data-draft + nilai elemen di data-draft-key-from.
         * Dipakai form yang berpindah konteks (well + tanggal): draf sumur A
         * tidak boleh dipulihkan ke sumur B.
         */
        keyFor(form) {
            let key = form.dataset.draft || form.id || 'form';
            const from = form.dataset.draftKeyFrom;
            if (from) {
                const parts = from.split(',').map(id => {
                    const el = document.getElementById(id.trim());
                    return el && el.value ? el.value : '';
                });
                if (parts.some(v => !v)) return null; // konteks belum lengkap, jangan simpan
                key += '_' + parts.join('_');
            }
            return 'simor_draft_' + key;
        },

        attach(form) {
            const key = this.keyFor(form);
            if (key) this.offerRestore(form, key);

            const persist = debounce(() => this.save(form), this.SAVE_DELAY);
            // Hanya interaksi user asli yang menandai dirty + menyimpan draf.
            // Event sintetis saat init halaman (autofill, kalkulasi ulang) tidak boleh
            // menimpa draf yang belum dipulihkan.
            const onEdit = (e) => {
                if (e.isTrusted === false) return;
                this.dirty = true;
                persist();
            };
            form.addEventListener('input', onEdit);
            form.addEventListener('change', onEdit);

            // Draf dibuang saat submit diterima, supaya tidak muncul lagi setelah redirect.
            form.addEventListener('submit', () => {
                this.dirty = false;
                const k = this.keyFor(form);
                if (k) { try { localStorage.removeItem(k); } catch (e) {} }
            });

            // Form dengan konteks dinamis: tawarkan draf milik konteks yang baru dipilih.
            if (form.dataset.draftKeyFrom) {
                form.dataset.draftKeyFrom.split(',').forEach(id => {
                    const el = document.getElementById(id.trim());
                    if (!el) return;
                    el.addEventListener('change', () => {
                        const bar = form.querySelector('.smdraft-bar');
                        if (bar) bar.remove();
                        const k = this.keyFor(form);
                        if (k) this.offerRestore(form, k);
                    });
                });
            }
        },

        save(form) {
            const key = this.keyFor(form);
            if (!key) return;

            const skipIds = this.contextIds(form);
            const data = { __ts: Date.now(), values: {} };

            form.querySelectorAll('input, select, textarea').forEach(el => {
                if (!el.name) return;
                if (skipIds.includes(el.id)) return;
                if (el.type === 'password' || el.type === 'file' || el.type === 'hidden') return;
                if (/csrf/i.test(el.name)) return;
                if (el.type === 'checkbox' || el.type === 'radio') {
                    if (el.checked) data.values[el.name] = el.value;
                } else {
                    data.values[el.name] = el.value;
                }
            });

            // Abaikan draf kosong supaya banner pemulihan tidak muncul sia-sia.
            if (Object.keys(data.values).length === 0) return;

            try {
                localStorage.setItem(key, JSON.stringify(data));
            } catch (e) {
                // Kuota penuh: jangan ganggu operasi lapangan.
            }
        },

        contextIds(form) {
            const from = form.dataset.draftKeyFrom;
            return from ? from.split(',').map(s => s.trim()).filter(Boolean) : [];
        },

        offerRestore(form, key) {
            if (form.querySelector('.smdraft-bar')) return;

            let raw;
            try { raw = localStorage.getItem(key); } catch (e) { return; }
            if (!raw) return;

            let data;
            try { data = JSON.parse(raw); } catch (e) { localStorage.removeItem(key); return; }
            if (!data || !data.values || (data.__ts && Date.now() - data.__ts > this.TTL_MS)) {
                try { localStorage.removeItem(key); } catch (e) {}
                return;
            }

            const bar = document.createElement('div');
            bar.className = 'smdraft-bar';
            bar.innerHTML =
                '<div class="smdraft-text">' +
                    '<i class="fa-solid fa-clock-rotate-left"></i>' +
                    '<span></span>' +
                '</div>' +
                '<div class="smdraft-actions">' +
                    '<button type="button" class="smdraft-btn smdraft-restore">Pulihkan</button>' +
                    '<button type="button" class="smdraft-btn smdraft-discard">Abaikan</button>' +
                '</div>';

            const when = data.__ts ? new Date(data.__ts).toLocaleString('id-ID') : '';
            bar.querySelector('.smdraft-text span').textContent =
                'Draf isian sebelumnya ditemukan' + (when ? ' (' + when + ')' : '') + '.';

            form.prepend(bar);

            bar.querySelector('.smdraft-restore').addEventListener('click', () => {
                Object.keys(data.values).forEach(name => {
                    const el = form.elements[name];
                    if (!el) return;

                    if (el instanceof RadioNodeList) {
                        [...el].forEach(r => {
                            r.checked = (r.value === data.values[name]);
                            r.dispatchEvent(new Event('change', { bubbles: true }));
                        });
                        return;
                    }

                    if (el.type === 'checkbox') {
                        el.checked = true;
                    } else {
                        el.value = data.values[name];
                    }
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                });
                bar.remove();
                SimorNotify.success('Draf berhasil dipulihkan.', 3000);
            });

            bar.querySelector('.smdraft-discard').addEventListener('click', () => {
                try { localStorage.removeItem(key); } catch (e) {}
                bar.remove();
            });
        }
    };

    window.SimorDraft = SimorDraft;

    // ═══════════════════════════════════════════════════════════════════════
    // 3. ANTI DOUBLE-SUBMIT
    //    Listener fase bubble: validasi milik halaman sudah jalan lebih dulu,
    //    jadi tombol hanya dikunci bila submit benar-benar diteruskan.
    // ═══════════════════════════════════════════════════════════════════════
    const SimorSubmitGuard = {
        init() {
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (e.defaultPrevented) return;

                if (form.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

                form.dataset.submitting = '1';

                const btn = form.querySelector('[type="submit"], button:not([type])');
                if (btn) {
                    btn.dataset.originalHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.classList.add('is-submitting');
                    btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Memproses…</span>';
                }

                // Bila server tidak berpindah halaman (validasi gagal), pulihkan tombol.
                setTimeout(() => {
                    if (!document.contains(form)) return;
                    form.dataset.submitting = '0';
                    if (btn && btn.dataset.originalHtml) {
                        btn.disabled = false;
                        btn.classList.remove('is-submitting');
                        btn.innerHTML = btn.dataset.originalHtml;
                    }
                }, 12000);
            });
        }
    };

    // ═══════════════════════════════════════════════════════════════════════
    // 4. KONEKSI LAPANGAN — banner halus saat offline
    // ═══════════════════════════════════════════════════════════════════════
    const SimorConnection = {
        banner: null,

        init() {
            window.addEventListener('offline', () => this.show());
            window.addEventListener('online', () => this.hide());
            if (!navigator.onLine) this.show();
        },

        show() {
            if (this.banner) return;
            this.banner = document.createElement('div');
            this.banner.className = 'smconn-banner is-offline';
            this.banner.innerHTML =
                '<i class="fa-solid fa-wifi"></i>' +
                '<span><strong>Koneksi terputus.</strong> Data isian tetap tersimpan di perangkat ini. Jangan tutup tab sebelum jaringan pulih.</span>';
            document.body.appendChild(this.banner);
            requestAnimationFrame(() => this.banner.classList.add('is-in'));
        },

        hide() {
            if (!this.banner) return;
            const el = this.banner;
            this.banner = null;
            el.classList.remove('is-in');
            setTimeout(() => el.remove(), 250);
            SimorNotify.success('Koneksi pulih. Data siap dikirim.', 3500);
        }
    };

    window.SimorConnection = SimorConnection;

    // ═══════════════════════════════════════════════════════════════════════
    // 5. FILTER DEBOUNCE — untuk input pencarian tabel besar
    //    Pakai: <input data-filter-debounce="namaFungsiGlobal">
    //    Menggantikan oninput/onkeyup langsung supaya tidak filter per ketikan.
    // ═══════════════════════════════════════════════════════════════════════
    function initFilterDebounce() {
        document.querySelectorAll('[data-filter-debounce]').forEach(input => {
            const fnName = input.dataset.filterDebounce;
            const fn = window[fnName];
            if (typeof fn !== 'function') return;

            const run = debounce(() => fn(), 160);
            input.addEventListener('input', run);
            // Escape mengosongkan pencarian tanpa menunggu debounce.
            input.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                input.value = '';
                fn();
            });
        });
    }

    // ═══════════════════════════════════════════════════════════════════════
    // BOOTSTRAP
    // ═══════════════════════════════════════════════════════════════════════
    function boot() {
        SimorDraft.init();
        SimorSubmitGuard.init();
        SimorConnection.init();
        initFilterDebounce();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot, { once: true });
    } else {
        boot();
    }

})(window, document);
