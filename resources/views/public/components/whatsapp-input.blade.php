
@php
    $waOld = preg_replace('/\D/', '', (string) old('no_wa', ''));

    if (str_starts_with($waOld, '62')) {
        $waOld = substr($waOld, 2);
    } elseif (str_starts_with($waOld, '0')) {
        $waOld = substr($waOld, 1);
    }
@endphp

<div class="ng-wa-field"
     data-ng-wa-field
     data-wa-format="{{ $waFormat ?? 'international' }}">

    <label for="ng_wa_local" class="ng-wa-label">
        Nomor WhatsApp <span>*</span>
    </label>

    <div class="ng-wa-wrapper">
        <span class="ng-wa-prefix">+62</span>

        <input
            type="tel"
            id="ng_wa_local"
            class="ng-wa-input"
            value="{{ $waOld }}"
            placeholder="81234567890"
            inputmode="numeric"
            autocomplete="tel-national"
            maxlength="12"
            required
            pattern="8[0-9]{8,11}"
        >
    </div>

    <input
        type="hidden"
        name="no_wa"
        value="{{ $waOld ? (($waFormat ?? 'international') === 'local' ? $waOld : '+62' . $waOld) : '' }}"
        data-ng-wa-value
    >

    <div class="ng-wa-hint">
        Masukkan nomor WhatsApp aktif tanpa angka 0 di depan.
    </div>

    <div class="ng-wa-error" aria-live="polite" hidden></div>

    @error('no_wa')
        <div class="ng-wa-error">{{ $message }}</div>
    @enderror

</div>

@once
<style>
    .ng-wa-field {
        margin-bottom: 24px;
        width: 100%;
    }

    .ng-wa-label {
        display: block;
        margin-bottom: 10px;
        color: #d4c9b5;
        font-size: 15px;
        font-weight: 700;
    }

    .ng-wa-label span {
        color: #e2c997;
    }

    .ng-wa-wrapper {
        display: flex;
        align-items: center;
        min-height: 54px;
        background: #101010;
        border: 1px solid rgba(226,201,151,.20);
        border-radius: 13px;
        overflow: hidden;
        transition: .2s ease;
    }

    .ng-wa-wrapper:focus-within {
        border-color: #e2c997;
        box-shadow: 0 0 0 3px rgba(226,201,151,.10);
    }

    .ng-wa-prefix {
        flex-shrink: 0;
        padding: 0 16px;
        color: #e2c997;
        font-size: 16px;
        font-weight: 700;
        border-right: 1px solid rgba(226,201,151,.20);
    }

    .ng-wa-input {
        width: 100%;
        min-width: 0;
        min-height: 54px;
        padding: 0 15px;
        background: transparent;
        border: 0;
        outline: none !important;
        box-shadow: none !important;
        color: #f8f4ed;
        font: inherit;
        font-size: 16px;
    }

    .ng-wa-input::placeholder {
        color: #756b60;
    }

    .ng-wa-hint {
        margin-top: 8px;
        color: #a89988;
        font-size: 13px;
        line-height: 1.6;
    }

    .ng-wa-error {
        margin-top: 7px;
        color: #dfa69e;
        font-size: 13px;
        line-height: 1.5;
    }

    .ng-wa-error[hidden] {
        display: none;
    }

    .ng-wa-wrapper.is-invalid {
        border-color: #d98276;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-ng-wa-field]').forEach(function (field) {

        const input = field.querySelector('.ng-wa-input');
        const hidden = field.querySelector('[data-ng-wa-value]');
        const error = field.querySelector('.ng-wa-error');
        const wrapper = field.querySelector('.ng-wa-wrapper');

        function validate(showError = true) {

            const number = input.value;
            let message = '';

            if (number.length === 0) {
                message = 'Nomor WhatsApp wajib diisi.';
            } else if (!/^8/.test(number)) {
                message = 'Nomor WhatsApp harus diawali angka 8.';
            } else if (number.length < 9) {
                message = 'Nomor WhatsApp minimal 9 digit tanpa angka 0 di depan.';
            } else if (number.length > 12) {
                message = 'Nomor WhatsApp maksimal 12 digit.';
            } else if (!/^8[0-9]{8,11}$/.test(number)) {
                message = 'Format nomor WhatsApp tidak valid.';
            }

            const valid = message === '';

            hidden.value = valid
                ? (field.dataset.waFormat === 'local'
                    ? number
                    : '+62' + number)
                : '';

            input.setCustomValidity(message);

            if (showError) {
                error.textContent = message;
                error.hidden = valid;

                wrapper.classList.toggle('is-invalid', !valid);

                input.setAttribute('aria-invalid', String(!valid));
            }

            return valid;
        }

        input.addEventListener('input', function () {
            input.value = input.value
                .replace(/[^0-9]/g, '')
                .replace(/^0+/, '')
                .slice(0, 12);

            validate(true);
        });

        input.addEventListener('paste', function (event) {
            event.preventDefault();

            let number = event.clipboardData
                .getData('text')
                .replace(/[^0-9]/g, '');

            if (number.startsWith('62')) {
                number = number.slice(2);
            }

            number = number.replace(/^0+/, '');

            input.value = number.slice(0, 12);

            validate(true);
        });

        input.addEventListener('blur', function () {
            validate(true);
        });

        input.addEventListener('invalid', function (event) {
            event.preventDefault();
            validate(true);
            input.focus();
        });

        const form = input.closest('form');

        if (form) {
            form.addEventListener('submit', function (event) {
                if (!validate(true)) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    input.focus();
                }
            }, true);
        }

        validate(false);

    });

});
</script>
@endonce
