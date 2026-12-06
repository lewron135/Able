/*
 * Halaman Masuk & Daftar (Rizki)
 * 1. Tombol Tampilkan/Sembunyikan password
 * 2. Kolom "Nama perusahaan" hanya muncul jika memilih Perusahaan
 * 3. Checklist syarat password yang berubah saat mengetik
 */
document.addEventListener('DOMContentLoaded', function () {
    // 1. Tampilkan / sembunyikan password
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        var input = document.getElementById(button.dataset.togglePassword);
        var label = button.querySelector('.pw-toggle__label');
        if (!input) return;

        button.hidden = false; // tombol hanya tampil jika JavaScript aktif

        button.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            label.textContent = show ? 'Sembunyikan' : 'Tampilkan';
        });
    });

    // 2. Kolom nama perusahaan
    var companyField = document.getElementById('company-field');
    var roleRadios = document.querySelectorAll('input[name="role"]');
    function updateCompanyField() {
        var checked = document.querySelector('input[name="role"]:checked');
        companyField.style.display = (checked && checked.value === 'employer') ? '' : 'none';
    }
    if (companyField && roleRadios.length) {
        roleRadios.forEach(function (radio) { radio.addEventListener('change', updateCompanyField); });
        updateCompanyField();
    }

    // 3. Checklist syarat password
    var password = document.getElementById('password');
    var confirmation = document.getElementById('password_confirmation');
    var rules = document.getElementById('password-rules');
    function setRule(name, ok) {
        var item = rules.querySelector('[data-rule="' + name + '"]');
        item.dataset.ok = ok ? 'true' : 'false';
        item.querySelector('.pw-rules__dot').textContent = ok ? '✓' : '';
        item.querySelector('.pw-rules__status').textContent = ok ? '— sudah' : '— belum';
    }
    function updateRules() {
        setRule('length', password.value.length >= 8);
        setRule('match', password.value !== '' && password.value === confirmation.value);
    }
    if (password && confirmation && rules) {
        password.addEventListener('input', updateRules);
        confirmation.addEventListener('input', updateRules);
        updateRules();
    }
});
