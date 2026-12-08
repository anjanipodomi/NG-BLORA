@php
    $calName = $calendarName ?? 'tanggal_kunjungan';
    $calId = 'admin_calendar_' . $calName;
    $calLabel = $calendarLabel ?? 'Tanggal Kunjungan';
    $calRequired = $calendarRequired ?? false;
    $calMin = $minimumDate ?? '';
    $calMax = $maximumDate ?? '';
    $calValue = old($calName, $calendarValue ?? '');
@endphp

<div
    class="admin-calendar-field"
    data-admin-calendar
    data-min-date="{{ $calMin }}"
    data-max-date="{{ $calMax }}"
    data-today="{{ now('Asia/Jakarta')->toDateString() }}"
    data-required="{{ $calRequired ? '1' : '0' }}"
>

    <label for="{{ $calId }}" class="admin-calendar-label">

        {{ $calLabel }}

        @if($calRequired)
            <span>*</span>
        @endif

    </label>

    <div class="admin-calendar-wrapper">

        <input
            type="text"
            id="{{ $calId }}"
            class="admin-calendar-display"
            placeholder="{{ $calendarPlaceholder ?? 'Pilih tanggal' }}"
            autocomplete="off"
            inputmode="none"
            aria-haspopup="dialog"
            aria-expanded="false"
            @if($calRequired) required @endif
        >

        <input
            type="hidden"
            name="{{ $calName }}"
            value="{{ $calValue }}"
            data-calendar-value
        >

        <button
            type="button"
            class="admin-calendar-toggle"
            aria-label="Buka kalender"
            aria-expanded="false"
        >

            <svg
                width="21"
                height="21"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
            >

                <rect x="3" y="5"
                      width="18" height="16" rx="3"/>

                <path d="M16 3v4M8 3v4M3 10h18"/>

            </svg>

        </button>

        <div
            class="admin-calendar-popup"
            role="dialog"
            aria-label="{{ $calLabel }}"
            hidden
        >

            <div class="admin-calendar-header">

                <button
                    type="button"
                    data-calendar-prev
                    aria-label="Bulan sebelumnya"
                >
                    &#8249;
                </button>

                <strong data-calendar-title></strong>

                <button
                    type="button"
                    data-calendar-next
                    aria-label="Bulan berikutnya"
                >
                    &#8250;
                </button>

            </div>

            <div class="admin-calendar-weekdays">

                <span>Sen</span>
                <span>Sel</span>
                <span>Rab</span>
                <span>Kam</span>
                <span>Jum</span>
                <span>Sab</span>
                <span>Min</span>

            </div>

            <div
                class="admin-calendar-days"
                data-calendar-days
            ></div>

            <div class="admin-calendar-footer">

                <button
                    type="button"
                    data-calendar-today
                >
                    Hari Ini
                </button>

                @unless($calRequired)

                    <button
                        type="button"
                        data-calendar-clear
                    >
                        Hapus Tanggal
                    </button>

                @endunless

            </div>

        </div>

    </div>

    @if(!empty($calendarHint))

        <div class="admin-calendar-hint">
            {{ $calendarHint }}
        </div>

    @endif

    <div
        class="admin-calendar-error"
        data-calendar-error
        aria-live="polite"
        hidden
    ></div>

    @error($calName)

        <div class="admin-calendar-error">
            {{ $message }}
        </div>

    @enderror

</div>

@once

<style>

    .admin-calendar-field {
        width: 100%;
        min-width: 0;
    }

    .admin-calendar-label {
        display: block;
        margin-bottom: 8px;
        color: #d4c9b5;
        font-size: 12px;
        font-weight: 600;
    }

    .admin-calendar-label span {
        color: #e2c997;
    }

    .admin-calendar-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 44px;
        background: #101010;
        border: 1px solid #40392e;
        border-radius: 9px;
    }

    .admin-calendar-wrapper:focus-within {
        border-color: #e2c997;
        box-shadow: 0 0 0 3px rgba(226,201,151,.09);
    }

    .admin-calendar-wrapper .admin-calendar-display {
        flex: 1;
        width: 100%;
        min-width: 0;
        min-height: 44px;
        padding: 0 13px;
        border: 0;
        border-radius: 9px;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        color: #f8f4ed;
        font: inherit;
        font-size: 13px;
        cursor: pointer;
        caret-color: transparent;
    }

    .admin-calendar-display::placeholder {
        color: #a89988;
    }

    .admin-calendar-toggle {
        display: grid;
        place-items: center;
        flex: 0 0 44px;
        min-height: 44px;
        border: 0;
        background: transparent;
        color: #e2c997;
        cursor: pointer;
    }

    .admin-calendar-popup {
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

    .admin-calendar-popup[hidden],
    .admin-calendar-error[hidden] {
        display: none !important;
    }

    .admin-calendar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 16px;
        color: #e2c997;
        font-size: 14px;
    }

    .admin-calendar-header button {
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

    .admin-calendar-header button:disabled {
        opacity: .3;
        cursor: not-allowed;
    }

    .admin-calendar-weekdays,
    .admin-calendar-days {
        display: grid;
        grid-template-columns: repeat(7, minmax(0,1fr));
        gap: 4px;
    }

    .admin-calendar-weekdays {
        margin-bottom: 9px;
        text-align: center;
        color: #a89988;
        font-size: 11px;
    }

    .admin-calendar-days button {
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

    .admin-calendar-days button:hover:not(:disabled) {
        background: rgba(226,201,151,.10);
        border-color: rgba(226,201,151,.30);
    }

    .admin-calendar-days button.is-today {
        border-color: rgba(226,201,151,.45);
        color: #e2c997;
    }

    .admin-calendar-days button.is-selected {
        background: #e2c997;
        color: #111111;
        font-weight: 700;
    }

    .admin-calendar-days button:disabled {
        color: #625b51;
        cursor: not-allowed;
        opacity: .55;
    }

    .admin-calendar-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 13px;
        padding-top: 11px;
        border-top: 1px solid rgba(226,201,151,.12);
    }

    .admin-calendar-footer button {
        padding: 7px 10px;
        border: 1px solid rgba(226,201,151,.20);
        border-radius: 7px;
        background: transparent;
        color: #e2c997;
        font: inherit;
        font-size: 11px;
        cursor: pointer;
    }

    .admin-calendar-footer button:hover:not(:disabled) {
        background: rgba(226,201,151,.10);
    }

    .admin-calendar-footer button:disabled {
        opacity: .35;
        cursor: not-allowed;
    }

    .admin-calendar-hint {
        margin-top: 8px;
        color: #a89988;
        font-size: 12px;
        line-height: 1.6;
    }

    .admin-calendar-error {
        margin-top: 7px;
        color: #dfa69e;
        font-size: 12px;
    }

    .admin-calendar-wrapper.is-invalid {
        border-color: #d98276;
    }

    @media (max-width: 420px) {

        .admin-calendar-popup {
            padding: 12px;
        }

        .admin-calendar-days {
            gap: 2px;
        }

        .admin-calendar-days button {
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

    document.querySelectorAll('[data-admin-calendar]')
        .forEach(function (field) {

        const minimum = field.dataset.minDate || '';
        const maximum = field.dataset.maxDate || '';
        const today = field.dataset.today;
        const required = field.dataset.required === '1';

        const display = field.querySelector(
            '.admin-calendar-display'
        );

        const wrapper = field.querySelector(
            '.admin-calendar-wrapper'
        );

        const hidden = field.querySelector(
            '[data-calendar-value]'
        );

        const popup = field.querySelector(
            '.admin-calendar-popup'
        );

        const toggle = field.querySelector(
            '.admin-calendar-toggle'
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

        const todayButton = field.querySelector(
            '[data-calendar-today]'
        );

        const clearButton = field.querySelector(
            '[data-calendar-clear]'
        );

        const error = field.querySelector(
            '[data-calendar-error]'
        );

        function pad(number) {
            return String(number).padStart(2, '0');
        }

        function dateString(year, month, day) {

            return String(year).padStart(4, '0') + '-' +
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
                && (!minimum || value >= minimum)
                && (!maximum || value <= maximum);

        }

        let selected = validDate(hidden.value)
            ? hidden.value
            : '';

        let initialDate = selected || today;

        if (minimum && initialDate < minimum) {
            initialDate = minimum;
        }

        if (maximum && initialDate > maximum) {
            initialDate = maximum;
        }

        const initial = initialDate.split('-').map(Number);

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

            const valid = selected
                ? validDate(selected)
                : !required;

            display.setCustomValidity(
                valid ? '' : 'Silakan pilih tanggal yang tersedia.'
            );

            error.textContent = valid
                ? ''
                : 'Silakan pilih tanggal yang tersedia.';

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

        function selectDate(value) {

            if (value && !validDate(value)) {
                return;
            }

            selected = value;

            if (value) {

                const parts = value.split('-').map(Number);

                year = parts[0];
                month = parts[1] - 1;

            }

            syncValue();
            renderCalendar();
            closeCalendar();

            display.focus();

            hidden.dispatchEvent(
                new Event('change', { bubbles: true })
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

            const firstDate = dateString(year, month, 1);

            const lastDate = dateString(
                year, month, totalDays
            );

            previous.disabled = minimum
                ? firstDate.slice(0, 7) <= minimum.slice(0, 7)
                : year <= 1900 && month === 0;

            next.disabled = maximum
                ? lastDate.slice(0, 7) >= maximum.slice(0, 7)
                : year >= 9999 && month === 11;

            todayButton.disabled = !validDate(today);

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
                button.disabled = !validDate(value);

                button.setAttribute(
                    'aria-label',
                    day + ' ' + monthNames[month] + ' ' + year
                );

                button.setAttribute(
                    'aria-pressed',
                    String(value === selected)
                );

                if (value === today) {
                    button.classList.add('is-today');
                }

                if (value === selected) {
                    button.classList.add('is-selected');
                }

                button.addEventListener('click', function () {

                    selectDate(value);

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

        todayButton.addEventListener('click', function () {

            selectDate(today);

        });

        if (clearButton) {

            clearButton.addEventListener('click', function () {

                selectDate('');

            });

        }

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

            if (
                event.key === 'Enter' ||
                event.key === ' ' ||
                event.key === 'ArrowDown'
            ) {

                event.preventDefault();

                openCalendar();

                const available = days.querySelector(
                    'button.is-selected:not(:disabled)'
                ) || days.querySelector(
                    'button:not(:disabled)'
                );

                if (available) {
                    available.focus();
                }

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