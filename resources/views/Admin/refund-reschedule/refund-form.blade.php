@once
<style>
    .manual-refund-form {
        width: 100%;
        min-width: 0;
    }

    .manual-refund-form .refund-field {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 25px;
        width: 100%;
    }

    .manual-refund-form .refund-field label {
        display: block;
        color: #d4c9b5;
        font-size: 15px;
        font-weight: 700;
    }

    .manual-refund-form .refund-input {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 58px;
        box-sizing: border-box;
        padding: 15px 18px;
        background: #171717;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 14px;
        color: #f8f4ed;
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        outline: none;
        transition: .2s ease;
    }

    .manual-refund-form .refund-input:focus {
        border-color: #b89a6e;
        box-shadow: 0 0 0 3px rgba(226,201,151,.08);
    }

    .manual-refund-form .refund-input::placeholder {
        color: #81786b;
    }

    .manual-refund-form textarea.refund-input {
        min-height: 155px;
        resize: vertical;
        line-height: 1.7;
    }

    .manual-refund-form input[type="date"] {
        color-scheme: dark;
    }

    .manual-refund-form .refund-hint {
        color: #a89988;
        font-size: 13px;
        line-height: 1.7;
    }

    .manual-refund-form .refund-btn {
        max-width: 100%;
        min-height: 52px;
        padding: 12px 20px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 800;
        box-sizing: border-box;
        white-space: normal;
    }

    .manual-refund-form .refund-cancel-btn {
        background: rgba(213,138,138,.07);
        border: 1px solid rgba(213,138,138,.35);
        color: #e39b9b;
    }

    .manual-refund-form .refund-cancel-btn:hover {
        background: rgba(213,138,138,.14);
    }

    .manual-refund-form .refund-input[readonly] {
        background: #1b1916;
        color: #e2c997;
        cursor: default;
    }

    @media (max-width: 600px) {
        .manual-refund-form .refund-input {
            font-size: 16px;
        }
    }
</style>
@endonce

<div class="manual-refund-form">

@if($pesanan->isRefundBerhasil())

    <div class="notice">

        <strong>Refund Berhasil</strong>

        <p style="margin-top:8px;">
            Pengembalian dana telah dicatat oleh Admin.
            Seluruh tiket tidak dapat digunakan kembali.
        </p>

        <div style="margin-top:10px;">
            Alasan: {{ $pesanan->alasan_refund }}
        </div>

        <div style="margin-top:6px;">
            Dicatat pada:
            {{ $pesanan->refund_selesai_pada
                ?->format('d/m/Y H:i') ?? '-' }} WIB
        </div>

    </div>

@elseif($pesanan->isRefundDiproses())

    <div class="notice">

        <strong>Refund Sedang Diproses</strong>

        <p style="margin-top:8px;">
            Seluruh tiket telah dikunci sementara.
        </p>

        <p style="margin-top:8px;">
            Alasan: {{ $pesanan->alasan_refund }}
        </p>

    </div>

    <p class="management-description"
       style="margin:15px 0;">

        Lakukan pengembalian dana melalui Dashboard
        Midtrans. Form berikut hanya digunakan untuk
        mencatat refund yang telah berhasil.

    </p>

    <a href="{{ config('midtrans.is_production', false)
        ? 'https://dashboard.midtrans.com/'
        : 'https://dashboard.sandbox.midtrans.com/' }}"
       target="_blank"
       rel="noopener noreferrer"
       class="refund-btn"
       style="margin-bottom:20px;">

        Buka Dashboard Midtrans

    </a>

    <form method="POST"
          action="{{ route(
              'admin.refund-reschedule.refund.konfirmasi',
              $pesanan->id_pesanan
          ) }}">

        @csrf

        <div class="refund-field">

            <label>Order ID Midtrans</label>

            <input
                type="text"
                class="refund-input"
                value="{{ $pesanan->kode_pesanan }}"
                readonly
            >

            <small class="refund-hint">
                Gunakan Order ID ini untuk mencari transaksi
                pada Dashboard Midtrans.
            </small>

        </div>

        <div class="refund-field">

            @include('Admin.components.calendar', [
                'calendarName' => 'tanggal_refund',
                'calendarLabel' => 'Tanggal Pengembalian Dana',
                'calendarPlaceholder' => 'Pilih tanggal refund',
                'calendarRequired' => true,
                'calendarValue' => now('Asia/Jakarta')->toDateString(),
                'minimumDate' => $pesanan->refund_diajukan_pada?->toDateString(),
                'maximumDate' => now('Asia/Jakarta')->toDateString(),
                'calendarHint' => 'Pilih tanggal pengembalian dana yang telah dikonfirmasi berhasil oleh Midtrans.',
            ])

        </div>

        <label class="management-confirm">

            <input
                type="checkbox"
                name="konfirmasi_refund"
                value="1"
                required
            >

            <span>
                Saya memastikan pengembalian dana penuh
                telah berhasil melalui Dashboard Midtrans.
            </span>

        </label>

        <button type="submit"
                class="refund-btn management-submit">

            Konfirmasi Refund Berhasil

        </button>

    </form>

    <form method="POST"
          style="margin-top:24px;"
          action="{{ route(
              'admin.refund-reschedule.refund.batalkan',
              $pesanan->id_pesanan
          ) }}">

        @csrf

        <label class="management-confirm">

            <input
                type="checkbox"
                name="konfirmasi_pembatalan"
                value="1"
                required
            >

            <span>
                Saya memastikan tidak ada dana yang
                dikembalikan atau masih dalam proses
                refund melalui Midtrans.
            </span>

        </label>

        <button type="submit"
                class="refund-btn management-submit refund-cancel-btn">

            Batalkan Pengajuan Refund

        </button>

    </form>

@else

    <form method="POST"
          action="{{ route(
              'admin.refund-reschedule.refund.ajukan',
              $pesanan->id_pesanan
          ) }}">

        @csrf

        <div class="refund-field">

        <label for="alasan_refund">
            Alasan Refund *
        </label>

        <textarea
            id="alasan_refund"
            name="alasan_refund"
            class="refund-input management-textarea"
            minlength="5"
            maxlength="1000"
            placeholder="Masukkan alasan pengembalian dana..."
            required
        >{{ old('alasan_refund') }}</textarea>

        <span class="refund-hint">
            Tuliskan alasan refund sesuai kesepakatan
            dengan pelanggan melalui WhatsApp.
        </span>

    </div>

        <label class="management-confirm">

            <input
                type="checkbox"
                name="konfirmasi_pengajuan"
                value="1"
                required
            >

            <span>
                Saya menyetujui pengajuan refund pelanggan
                dan memahami seluruh tiket akan dikunci
                sementara.
            </span>

        </label>

        <button type="submit"
                class="refund-btn management-submit">

            Ajukan Refund

        </button>

        </form>

@endif

</div>