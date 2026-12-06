{{--
    Ringkasan error validasi, taruh di atas <form>.
        @include('partials.form-errors')
    Setiap error ditautkan ke input-nya (#id input = nama field), dan fokus otomatis
    dipindah ke sini oleh public/js/app.js sehingga langsung dibacakan pembaca layar.

    Untuk error per-field, pakai pola ini di bawah input:
        <input class="form-control input" id="email" name="email"
               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email') <p class="invalid-feedback field-error" id="email-error">{{ $message }}</p> @enderror

    Opsional: ['bag' => 'login'] untuk named error bag, ['autofocus' => false] agar fokus tidak dipindah.
--}}
@php($bag = $errors->getBag($bag ?? 'default'))
@if ($bag->any())
    <div class="alert alert--error alert-danger" id="form-errors" role="alert" tabindex="-1" @if (($autofocus ?? true) === false) data-autofocus="false" @endif aria-labelledby="form-errors-title">
        <span class="alert__icon" aria-hidden="true">✕</span>
        <div class="alert__body">
            <p id="form-errors-title"><strong>Ada {{ $bag->count() }} isian yang perlu diperbaiki:</strong></p>
            <ul>
                @foreach ($bag->keys() as $field)
                    @foreach ($bag->get($field) as $message)
                        <li><a href="#{{ str_replace('.', '_', $field) }}">{{ $message }}</a></li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </div>
@endif
