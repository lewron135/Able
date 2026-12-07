{{--
    Tombol Tampilkan/Sembunyikan password. Disembunyikan sampai public/js/auth.js aktif.
    Pemakaian: @include('auth.partials.password-toggle', ['target' => 'id-input-password'])
--}}
<button type="button" class="pw-toggle" data-toggle-password="{{ $target }}" aria-pressed="false" aria-controls="{{ $target }}" hidden>
    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
    <span class="pw-toggle__label">Tampilkan</span>
    <span class="sr-only">password</span>
</button>
