/*
 * [NAMA_APP] — JavaScript kecil untuk panel aksesibilitas (tanpa Vite/npm).
 *
 * File ini dimuat di <head> TANPA defer supaya preferensi (kontras & ukuran teks)
 * langsung dipasang ke <html> sebelum halaman tergambar (tidak berkedip).
 *
 * Preferensi disimpan di localStorage:
 *   a11y.textSize  -> "normal" | "large" | "xlarge"
 *   a11y.contrast  -> "normal" | "high"
 *   a11y.panel     -> "open" | "closed"
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var SIZES = { normal: 'normal (A)', large: 'besar (A+)', xlarge: 'sangat besar (A++)' };

    function read(key, fallback) {
        try { return window.localStorage.getItem(key) || fallback; } catch (e) { return fallback; }
    }
    function write(key, value) {
        try { window.localStorage.setItem(key, value); } catch (e) { /* mode privat: abaikan */ }
    }

    function applySize(size) {
        if (!SIZES[size]) size = 'normal';
        if (size === 'normal') root.removeAttribute('data-text-size');
        else root.setAttribute('data-text-size', size);
        return size;
    }
    function applyContrast(mode) {
        if (mode === 'high') root.setAttribute('data-contrast', 'high');
        else root.removeAttribute('data-contrast');
        return mode === 'high' ? 'high' : 'normal';
    }

    // 1) Pasang preferensi sedini mungkin
    var state = {
        size: applySize(read('a11y.textSize', 'normal')),
        contrast: applyContrast(read('a11y.contrast', 'normal'))
    };

    // 2) Hubungkan kontrol setelah DOM siap
    function init() {
        var panel = document.getElementById('a11y-panel');
        var toggle = document.getElementById('a11y-toggle');
        var live = document.getElementById('a11y-live');
        var sizeButtons = document.querySelectorAll('[data-size]');
        var contrastSwitch = document.getElementById('contrast-switch');

        function announce(msg) {
            if (!live) return;
            live.textContent = '';
            window.setTimeout(function () { live.textContent = msg; }, 50);
        }

        function syncControls() {
            sizeButtons.forEach(function (btn) {
                btn.setAttribute('aria-pressed', btn.getAttribute('data-size') === state.size ? 'true' : 'false');
            });
            if (contrastSwitch) {
                contrastSwitch.setAttribute('aria-checked', state.contrast === 'high' ? 'true' : 'false');
            }
        }

        // Buka/tutup panel
        if (panel && toggle) {
            var open = read('a11y.panel', 'open') !== 'closed';
            var setOpen = function (value) {
                panel.hidden = !value;
                toggle.setAttribute('aria-expanded', value ? 'true' : 'false');
                write('a11y.panel', value ? 'open' : 'closed');
            };
            setOpen(open);
            toggle.addEventListener('click', function () {
                var willOpen = panel.hidden;
                setOpen(willOpen);
                if (willOpen) {
                    var first = panel.querySelector('button');
                    if (first) first.focus();
                }
            });
            // Esc menutup panel dan mengembalikan fokus ke tombolnya
            panel.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { setOpen(false); toggle.focus(); }
            });
        }

        sizeButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                state.size = applySize(btn.getAttribute('data-size'));
                write('a11y.textSize', state.size);
                syncControls();
                announce('Ukuran teks: ' + SIZES[state.size]);
            });
        });

        if (contrastSwitch) {
            contrastSwitch.addEventListener('click', function () {
                state.contrast = applyContrast(state.contrast === 'high' ? 'normal' : 'high');
                write('a11y.contrast', state.contrast);
                syncControls();
                announce(state.contrast === 'high' ? 'Mode kontras tinggi aktif' : 'Mode kontras tinggi nonaktif');
            });
        }

        syncControls();

        // Konfirmasi sebelum aksi berbahaya: <form data-confirm="Yakin hapus?">
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
            });
        });

        // Jika ada ringkasan error form, pindahkan fokus ke sana agar langsung dibacakan
        var errorSummary = document.getElementById('form-errors');
        if (errorSummary && errorSummary.getAttribute('data-autofocus') !== 'false') errorSummary.focus();
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
