/*
 * Pratinjau kartu lowongan di form perusahaan.
 * Format gaji sengaja mengikuti JobListing::salaryLabel().
 */
(function () {
    'use strict';

    var card = document.querySelector('[data-job-preview]');
    var form = document.querySelector('[data-job-form]');
    if (!card || !form) return;

    function field(name) { return form.querySelector('[name="' + name + '"]'); }
    function target(name) { return card.querySelector('[data-preview="' + name + '"]'); }

    function amount(n) {
        return n >= 1000000
            ? String(Math.round(n / 100000) / 10).replace('.', ',')
            : n.toLocaleString('id-ID');
    }
    function unit(n) { return n >= 1000000 ? ' jt' : ''; }

    function salary(min, max) {
        if (min && max) return 'Rp ' + amount(min) + '–' + amount(max) + unit(max) + ' / bln';
        if (min) return 'Rp ' + amount(min) + unit(min) + '+ / bln';
        if (max) return 'Hingga Rp ' + amount(max) + unit(max) + ' / bln';
        return 'Gaji dirahasiakan';
    }

    function update() {
        ['title', 'location'].forEach(function (name) {
            var el = target(name);
            el.textContent = field(name).value.trim() || el.getAttribute('data-empty');
        });

        ['employment_type', 'work_type'].forEach(function (name) {
            var select = field(name);
            var el = target(name);
            el.textContent = select.value ? select.options[select.selectedIndex].text : '';
            el.hidden = !select.value;
        });

        target('salary').textContent = salary(
            parseInt(field('salary_min').value, 10) || 0,
            parseInt(field('salary_max').value, 10) || 0
        );

        form.querySelectorAll('[name="accommodations[]"]').forEach(function (box) {
            var chip = card.querySelector('[data-preview-accommodation="' + box.value + '"]');
            if (chip) chip.hidden = !box.checked;
        });
    }

    form.addEventListener('input', update);
    form.addEventListener('change', update);
    update();
})();
