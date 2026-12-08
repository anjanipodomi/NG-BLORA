
@php
    $calendarMin = $minimumDate ?? now('Asia/Jakarta')->toDateString();
    $calendarOld = old('tanggal_kunjungan', '');
@endphp

<div class="ng-calendar-field"
     data-ng-calendar
     data-min-date="{{ $calendarMin }}">

    <label for="tanggal_kunjungan" class="ng-calendar-label">
        Tanggal Kunjungan <span>*</span>
    </label>

    <div class="ng-calendar-wrapper">

        <input
            type="text"
            id="tanggal_kunjungan"
            class="ng-calendar-display"
            placeholder="Pilih tanggal kunjungan"
            autocomplete="off"
            inputmode="none"
            aria-haspopup="dialog"
            aria-expanded="false"
            required
        >

        <input
            type="hidden"
            name="tanggal_kunjungan"
            value="{{ $calendarOld }}"
            data-calendar-value
        >

        <button type="button"
                class="ng-calendar-toggle"
                aria-label="Buka kalender"
                aria-expanded="false">

            <svg width="21" height="21"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <rect x="3" y="5"
                      width="18" height="16"
                      rx="3"/>

                <path d="M16 3v4M8 3v4M3 10h18"/>
            </svg>

        </button>

        <div class="ng-calendar-popup"
             role="dialog"
             aria-label="Pilih tanggal kunjungan"
             hidden>

            <div class="ng-calendar-header">

                <button type="button"
                        data-calendar-prev
                        aria-label="Bulan sebelumnya">
                    &#8249;
                </button>

                <strong data-calendar-title></strong>

                <button type="button"
                        data-calendar-next
                        aria-label="Bulan berikutnya">
                    &#8250;
                </button>

            </div>

            <div class="ng-calendar-weekdays">
                <span>Sen</span>
                <span>Sel</span>
                <span>Rab</span>
                <span>Kam</span>
                <span>Jum</span>
                <span>Sab</span>
                <span>Min</span>
            </div>

            <div class="ng-calendar-days"
                 data-calendar-days>
            </div>

            <div class="ng-calendar-footer">
                Pilih tanggal yang tersedia.
            </div>

        </div>

    </div>

    <div class="ng-calendar-hint">
        {{ $calendarHint ?? 'Pilih tanggal kedatangan ke Noyo Gimbal.' }}
    </div>

    <div class="ng-calendar-error"
         data-calendar-error
         aria-live="polite"
         hidden>
    </div>

    @error('tanggal_kunjungan')
        <div class="ng-calendar-error">
            {{ $message }}
        </div>
    @enderror

</div>

@once
<style>
    .ng-calendar-field {
        width: 100%;
        margin-bottom: 24px;
        min-width: 0;
    }

    .ng-calendar-label {
        display: block;
        margin-bottom: 10px;
        color: #d4c9b5;
        font-size: 15px;
        font-weight: 700;
    }

    .ng-calendar-label span {
        color: #e2c997;
    }

    .ng-calendar-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 54px;
        background: #101010;
        border: 1px solid rgba(226,201,151,.20);
        border-radius: 13px;
    }

    .ng-calendar-wrapper:focus-within {
        border-color: #e2c997;
        box-shadow: 0 0 0 3px rgba(226,201,151,.09);
    }

    .ng-calendar-wrapper .ng-calendar-display {
        flex: 1;
        width: 100%;
        min-width: 0;
        min-height: 54px;
        padding: 0 15px;
        border: 0;
        border-radius: 13px;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        color: #f8f4ed;
        font: inherit;
        font-size: 16px;
        cursor: pointer;
        caret-color: transparent;
    }

    .ng-calendar-display::placeholder {
        color: #a89988;
    }

    .ng-calendar-toggle {
        display: grid;
        place-items: center;
        flex: 0 0 48px;
        min-height: 54px;
        border: 0;
        background: transparent;
        color: #e2c997;
        cursor: pointer;
    }

    .ng-calendar-popup {
        position: absolute;
        top: calc(100% + 9px);
        left: 0;
        z-index: 100;
        width: min(350px, 100%);
        padding: 16px;
        border: 1px solid rgba(226,201,151,.28);
        border-radius: 16px;
        background: #1a1a1a;
        box-shadow: 0 18px 50px rgba(0,0,0,.55);
    }

    .ng-calendar-popup[hidden],
    .ng-calendar-error[hidden] {
        display: none !important;
    }

    .ng-calendar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 16px;
        color: #e2c997;
        font-size: 14px;
    }

    .ng-calendar-header button {
        width: 34px;
        height: 34px;
        border: 1px solid rgba(226,201,151,.15);
        border-radius: 8px;
        background: #111111;
        color: #e2c997;
        font-size: 25px;
        line-height: 1;
        cursor: pointer;
    }

    .ng-calendar-header button:disabled {
        opacity: .3;
        cursor: not-allowed;
    }

    .ng-calendar-weekdays,
    .ng-calendar-days {
        display: grid;
        grid-template-columns: repeat(7, minmax(0,1fr));
        gap: 4px;
    }

    .ng-calendar-weekdays {
        margin-bottom: 9px;
        text-align: center;
        color: #a89988;
        font-size: 11px;
    }

    .ng-calendar-days button {
        display: grid;
        place-items: center;
        width: 100%;
        min-width: 0;
        height: 36px;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: #f8f4ed;
        font: inherit;
        font-size: 13px;
        cursor: pointer;
    }

    .ng-calendar-days button:hover:not(:disabled) {
        background: rgba(226,201,151,.10);
        border-color: rgba(226,201,151,.30);
    }

    .ng-calendar-days button.is-selected {
        background: #e2c997;
        color: #111111;
        font-weight: 700;
    }

    .ng-calendar-days button:disabled {
        color: #625b51;
        cursor: not-allowed;
        opacity: .55;
    }

    .ng-calendar-footer {
        margin-top: 13px;
        padding-top: 11px;
        border-top: 1px solid rgba(226,201,151,.12);
        color: #a89988;
        text-align: center;
        font-size: 11px;
    }

    .ng-calendar-hint {
        margin-top: 8px;
        color: #a89988;
        font-size: 13px;
        line-height: 1.6;
    }

    .ng-calendar-error {
        margin-top: 7px;
        color: #dfa69e;
        font-size: 13px;
    }

    .ng-calendar-wrapper.is-invalid {
        border-color: #d98276;
    }

    @media (max-width: 420px) {
        .ng-calendar-popup {
            padding: 12px;
        }

        .ng-calendar-days {
            gap: 2px;
        }

        .ng-calendar-days button {
            height: 34px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const monthNames = [
        'Januari', 'Februari', 'Maret',
        'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September',
        'Oktober', 'November', 'Desember'
    ];

    document.querySelectorAll('[data-ng-calendar]')
        .forEach(function (field) {

        const minimum = field.dataset.minDate;

        const display = field.querySelector(
            '.ng-calendar-display'
        );

        const wrapper = field.querySelector(
            '.ng-calendar-wrapper'
        );

        const hidden = field.querySelector(
            '[data-calendar-value]'
        );

        const popup = field.querySelector(
            '.ng-calendar-popup'
        );

        const toggle = field.querySelector(
            '.ng-calendar-toggle'
        );

        const title = field.querySelector(
            '[data-calendar-title]'
        );

        const days = field.querySelector(
            '[data-calendar-days]'
        );

        const previous = field.querySelector(
            '[data-calendar-prev]'
        );

        const next = field.querySelector(
            '[data-calendar-next]'
        );

        const error = field.querySelector(
            '[data-calendar-error]'
        );

        function pad(number) {
            return String(number).padStart(2, '0');
        }

        function dateString(year, month, day) {
            return year + '-' +
                pad(month + 1) + '-' + pad(day);
        }

        function validDate(value) {

            if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
                return false;
            }

            const parts = value.split('-').map(Number);

            const date = new Date(
                parts[0], parts[1] - 1, parts[2]
            );

            return date.getFullYear() === parts[0]
                && date.getMonth() === parts[1] - 1
                && date.getDate() === parts[2]
                && value >= minimum;
        }

        let selected = validDate(hidden.value)
            ? hidden.value
            : '';

        const initial = (selected || minimum)
            .split('-').map(Number);

        let year = initial[0];
        let month = initial[1] - 1;

        function syncValue(showError = false) {

            hidden.value = selected;

            if (selected) {

                const parts = selected.split('-').map(Number);

                display.value =
                    parts[2] + ' ' +
                    monthNames[parts[1] - 1] + ' ' +
                    parts[0];

            } else {
                display.value = '';
            }

            const valid = validDate(selected);

            display.setCustomValidity(
                valid ? '' : 'Silakan pilih tanggal kunjungan.'
            );

            error.textContent = valid
                ? ''
                : 'Silakan pilih tanggal kunjungan yang tersedia.';

            error.hidden = valid || !showError;

            wrapper.classList.toggle(
                'is-invalid',
                !valid && showError
            );

            display.setAttribute(
                'aria-invalid',
                String(!valid && showError)
            );
        }

        function renderCalendar() {

            title.textContent =
                monthNames[month] + ' ' + year;

            days.replaceChildren();

            const firstDay =
                (new Date(year, month, 1).getDay() + 6) % 7;

            const totalDays =
                new Date(year, month + 1, 0).getDate();

            const minParts = minimum.split('-').map(Number);

            previous.disabled =
                year * 12 + month <=
                minParts[0] * 12 + minParts[1] - 1;

            for (let i = 0; i < firstDay; i++) {
                days.appendChild(
                    document.createElement('span')
                );
            }

            for (let day = 1; day <= totalDays; day++) {

                const value = dateString(year, month, day);

                const button = document.createElement('button');

                button.type = 'button';
                button.textContent = day;
                button.disabled = value < minimum;

                button.setAttribute(
                    'aria-label',
                    day + ' ' + monthNames[month] + ' ' + year
                );

                button.setAttribute(
                    'aria-pressed',
                    String(value === selected)
                );

                if (value === selected) {
                    button.classList.add('is-selected');
                }

                button.addEventListener('click', function () {

                    selected = value;

                    syncValue();
                    renderCalendar();
                    closeCalendar();

                    display.focus();

                    hidden.dispatchEvent(
                        new Event('change', { bubbles: true })
                    );
                });

                days.appendChild(button);
            }
        }

        function openCalendar() {

            renderCalendar();

            popup.hidden = false;

            display.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-expanded', 'true');
        }

        function closeCalendar() {

            popup.hidden = true;

            display.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-expanded', 'false');
        }

        function changeMonth(direction) {

            const date = new Date(
                year, month + direction, 1
            );

            year = date.getFullYear();
            month = date.getMonth();

            renderCalendar();
        }

        previous.addEventListener('click', function () {
            changeMonth(-1);
        });

        next.addEventListener('click', function () {
            changeMonth(1);
        });

        toggle.addEventListener('click', function () {

            if (popup.hidden) {
                openCalendar();
            } else {
                closeCalendar();
            }
        });

        display.addEventListener('click', openCalendar);

        display.addEventListener('beforeinput', function (event) {
            event.preventDefault();
        });

        display.addEventListener('input', function () {
            syncValue();
        });

        display.addEventListener('keydown', function (event) {

            if (event.key === 'Enter' ||
                event.key === ' ' ||
                event.key === 'ArrowDown') {

                event.preventDefault();
                openCalendar();

                const available = days.querySelector(
                    'button.is-selected:not(:disabled), button:not(:disabled)'
                );

                if (available) available.focus();
            }
        });

        display.addEventListener('invalid', function (event) {

            event.preventDefault();

            syncValue(true);
            display.focus();
            openCalendar();
        });

        document.addEventListener('click', function (event) {

            if (!field.contains(event.target)) {
                closeCalendar();
            }
        });

        field.addEventListener('keydown', function (event) {

            if (event.key === 'Escape' && !popup.hidden) {

                event.preventDefault();

                closeCalendar();
                display.focus();
            }
        });

        syncValue();
        renderCalendar();

    });

});
</script>
@endonce
