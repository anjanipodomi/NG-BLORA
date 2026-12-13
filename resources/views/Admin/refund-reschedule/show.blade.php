@extends('Admin.refund-reschedule.layout')

@section('title', 'Detail Pesanan HTM/Wahana')

@push('styles')
<style>
.refund-main { padding: 52px 54px 70px; }
.refund-heading {
    margin: 0 0 12px;
    font-family: 'Inter', sans-serif;
    font-size: clamp(36px, 4vw, 56px);
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -.7px;

    background: linear-gradient(
        135deg,
        #e2c997 0%,
        #f8f4ed 50%,
        #b89a6e 100%
    );

    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.refund-subtitle { font-size:16px; line-height:1.75; margin-bottom:32px; max-width:760px; }
.refund-ticket-summary { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; padding:18px 22px; border:1px solid rgba(226,201,151,.13); border-radius:18px; background:#121212; margin-bottom:24px; }
.refund-summary-item { display:flex; align-items:center; gap:12px; min-width:0; }
.refund-summary-item .stat-icon { margin:0; font-size:18px; }
.refund-summary-item .stat-number { font-size:22px; margin:2px 0 0; line-height:1.3; }
.refund-detail-page .refund-card { background:linear-gradient(145deg,#151515,#101010); border:1px solid rgba(255,255,255,.07); border-radius:28px; padding:28px; margin-bottom:24px; }
.refund-detail-page .refund-card > h2 { display:flex; align-items:center; gap:12px; color:#f8f4ed; font:700 20px/1.4 'Inter',sans-serif; padding-bottom:18px; border-bottom:1px solid rgba(255,255,255,.06); margin-bottom:18px; }
.refund-detail-page .refund-card > h2 > i { display:inline-flex; align-items:center; justify-content:center; width:44px; height:44px; flex-shrink:0; border-radius:14px; background:rgba(226,201,151,.07); border:1px solid rgba(226,201,151,.15); color:#e2c997; font-size:18px; }
.refund-detail-page .detail-grid { gap:22px; }
.refund-detail-page .detail-field { padding:14px 0; border-color:rgba(255,255,255,.06); }
.refund-detail-page .muted { font-size:13px; }
.refund-detail-page .detail-value { font-size:15px; }
.refund-detail-page .table-wrapper { border:1px solid rgba(226,201,151,.12); border-radius:18px; background:#141414; }
.refund-detail-page .refund-table th { background:#1b1b1b; font-size:12px; text-transform:uppercase; letter-spacing:.5px; font-weight:700; white-space:normal; }
.refund-detail-page .refund-table td, .refund-detail-page .refund-table th { padding:16px 14px; vertical-align:middle; border-bottom:1px solid rgba(255,255,255,.06); }
.refund-detail-page .refund-table td { font-size:14px; overflow-wrap:anywhere; }
.refund-detail-page .refund-table tbody tr:last-child td { border-bottom:0; }
.refund-detail-page .status-badge { border-radius:999px; padding:7px 12px; font-size:12px; border:1px solid rgba(226,201,151,.12); }
.refund-detail-page .management-panel { border-radius:20px; padding:24px; }
.refund-detail-page .management-panel h3 { font-size:20px; font-weight:700; }
.refund-detail-page .management-description { font-size:14px; }
.refund-detail-page .management-field > label { font-size:15px; font-weight:700; }
.refund-detail-page .management-textarea { min-height:155px; border-radius:14px; background:#171717; font-size:15px; padding:17px 18px; }
.refund-detail-page .management-confirm { border-radius:14px; font-size:13px; }
.refund-detail-page .refund-btn { min-height:46px; border-radius:14px; font-size:14px; font-weight:700; }
.refund-detail-page .management-submit { min-height:56px; }
.refund-detail-page .notice { border-radius:14px; font-size:14px; }
@media(max-width:1450px) { .refund-main { padding:42px 40px 60px; } }
@media(max-width:1200px) { .refund-ticket-summary { grid-template-columns:repeat(2,minmax(0,1fr)); } .refund-detail-page .management-grid { grid-template-columns:1fr; } }
@media(max-width:900px) { .refund-main { padding:85px 20px 35px; } }
@media(max-width:600px) { .refund-main { padding:85px 14px 35px; } .refund-heading { font-size:32px; } .refund-detail-page .refund-card,.refund-detail-page .management-panel { padding:16px; border-radius:18px; } .refund-ticket-summary { padding:14px; gap:12px; } .refund-summary-item { gap:8px; } }
</style>
@endpush

@section('content')

<div class="refund-detail-page">

    <a
        href="{{ route('admin.refund-reschedule.index') }}"
        class="refund-btn btn-outline"
        style="margin-bottom:24px;"
    >

        <i class="fas fa-arrow-left"></i>
        Kembali ke Daftar Pesanan

    </a>

    <h1 class="refund-heading">

        Detail Pesanan HTM/Wahana

    </h1>

    <p class="refund-subtitle">

        Informasi pelanggan, rincian tiket seluruh outlet,
        pembayaran, dan riwayat perubahan pesanan.

    </p>

    {{-- RINGKASAN TIKET --}}

    <div class="refund-ticket-summary">

        @foreach([
            [
                'Total Tiket',
                'total_tiket',
                'fa-ticket'
            ],
            [
                'Sudah Digunakan',
                'total_digunakan',
                'fa-circle-check'
            ],
            [
                'Tiket Refund',
                'total_refund_tiket',
                'fa-rotate-left'
            ],
            [
                'Tiket Tersedia',
                'total_tersedia',
                'fa-ticket-simple'
            ],
        ] as $item)

            <div class="refund-summary-item">

                <i class="fas {{ $item[2] }} stat-icon"></i>

                <div>
                <div class="muted">
                    {{ $item[0] }}
                </div>

                <div class="stat-number">

                    {{ number_format(
                        $ringkasan[$item[1]],
                        0,
                        ',',
                        '.'
                    ) }}

                </div>

                </div>
            </div>

        @endforeach

    </div>

    {{-- INFORMASI PELANGGAN DAN PEMBAYARAN --}}

    <div class="detail-grid">

        <div class="refund-card">

            <h2>

                <i class="fas fa-user"></i>
                Informasi Pelanggan

            </h2>

            <div class="detail-field">

                <div class="muted">Nama Pelanggan</div>

                <div class="detail-value">

                    {{ $pesanan->nama_pelanggan }}

                </div>

            </div>

            <div class="detail-field">

                <div class="muted">Nomor WhatsApp</div>

                <div class="detail-value">

                    {{ $pesanan->no_wa }}

                </div>

            </div>

            @php

                $nomorWa = preg_replace(
                    '/\D/',
                    '',
                    (string) $pesanan->no_wa
                );

                if (str_starts_with($nomorWa, '0')) {

                    $nomorWa = '62' . substr($nomorWa, 1);

                } elseif (str_starts_with($nomorWa, '8')) {

                    $nomorWa = '62' . $nomorWa;
                }

            @endphp

            @if(preg_match('/^628[0-9]{8,11}$/', $nomorWa))

                <a
                    href="https://wa.me/{{ $nomorWa }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="refund-btn"
                    style="
                        margin-top:14px;
                        background:#183b29;
                        color:#9bc9a7;
                        border-color:#31563e;
                    "
                >

                    <i class="fab fa-whatsapp"></i>
                    Hubungi Pelanggan

                </a>

            @endif

            <div class="detail-field">

                <div class="muted">Kode Pesanan</div>

                <div class="detail-value">

                    {{ $pesanan->kode_pesanan }}

                </div>

            </div>

            <div class="detail-field">

                <div class="muted">Tanggal Pembelian</div>

                <div class="detail-value">

                    {{ $pesanan->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB

                </div>

            </div>

        </div>

        <div class="refund-card">

            <h2>

                <i class="fas fa-wallet"></i>
                Informasi Pembayaran

            </h2>

            <div class="detail-field">

                <div class="muted">Metode Pembayaran</div>

                <div class="detail-value">

                    {{ $pesanan->metode_pembayaran }}

                </div>

            </div>

            <div class="detail-field">

                <div class="muted">Status Pesanan</div>

                <div class="detail-value">

                    @if($pesanan->isRefundBerhasil())

                        <span class="status-badge status-danger">
                            Refund Berhasil
                        </span>

                    @elseif($pesanan->isRefundDiproses())

                        <span class="status-badge status-info">
                            Refund Sedang Diproses
                        </span>

                    @elseif(in_array($pesanan->status, [
                        'Lunas',
                        'Menunggu Pengambilan',
                    ]))

                        <span class="status-badge status-success">
                            Sudah Dibayar
                        </span>

                    @else

                        <span class="status-badge">
                            {{ $pesanan->status }}
                        </span>

                    @endif

                </div>

            </div>

            <div class="detail-field">

                <div class="muted">Total Pesanan Awal</div>

                <div class="detail-value money">

                    Rp{{ number_format(
                        $pesanan->total_harga,
                        0,
                        ',',
                        '.'
                    ) }}

                </div>

            </div>

            <div class="detail-field">

                <div class="muted">Penerimaan HTM/Wahana Tercatat</div>

                <div class="detail-value money">

                    Rp{{ number_format(
                        $ringkasan['total_penerimaan'],
                        0,
                        ',',
                        '.'
                    ) }}

                </div>

            </div>

            <div class="detail-field">

                <div class="muted">Total Refund HTM/Wahana</div>

                <div class="detail-value"
                     style="color:#e39b9b;">

                    Rp{{ number_format(
                        $ringkasan['total_refund'],
                        0,
                        ',',
                        '.'
                    ) }}

                </div>

            </div>

            <div class="detail-field">

                <div class="muted">Pendapatan Bersih Tercatat</div>

                <div class="stat-number"
                     style="font-size:26px;">

                    Rp{{ number_format(
                        $ringkasan['pendapatan_bersih'],
                        0,
                        ',',
                        '.'
                    ) }}

                </div>

            </div>

        </div>

    </div>

    {{-- RINCIAN TIKET SELURUH OUTLET --}}

    <div class="refund-card">

        <h2>

            <i class="fas fa-ticket"></i>
            Rincian Tiket Seluruh Outlet

        </h2>

        <div class="table-wrapper">

            <table class="refund-table">

                <thead>

                    <tr>
                        <th>Nama Tiket</th>
                        <th>Outlet</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Dibeli</th>
                        <th>Digunakan</th>
                        <th>Refund</th>
                        <th>Hangus</th>
                        <th>Tersedia</th>
                        <th>Status</th>
                        <th>Subtotal Awal</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($detailTiket as $detail)

                        <tr>

                            <td>

                                <strong>

                                    {{ $detail->tiketWahana?->nama_wahana ?? 'Tiket' }}

                                </strong>

                                <div class="muted">

                                    {{ $detail->tiketWahana?->kategori ?? '-' }}

                                </div>

                            </td>

                            <td>

                                {{ $detail->tiketWahana?->outlet?->nama_outlet
                                    ?? 'Belum memiliki outlet' }}

                            </td>

                            <td>

                                {{ $detail->tanggal_kunjungan?->format('d/m/Y')
                                    ?? '-' }}

                            </td>

                            <td>{{ $detail->qty }}</td>

                            <td style="color:#9bc9a7;">

                                {{ $detail->qty_terpakai }}

                            </td>

                            <td style="color:#e39b9b;">

                                {{ $detail->qty_refund }}

                            </td>

                            <td style="color:#a89988;">

                                {{ $detail->qty_hangus }}

                            </td>

                            <td style="color:#e2c997;">

                                <strong>

                                    {{ $detail->qty_tersedia }}

                                </strong>

                            </td>

                            <td>

                                <span class="status-badge">

                                    {{ $detail->status_tiket }}

                                </span>

                            </td>

                            <td class="money">

                                Rp{{ number_format(
                                    $detail->subtotal,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <p class="muted" style="margin-top:18px;">

            Total tiket hangus:
            {{ $ringkasan['total_hangus'] }}

        </p>

    </div>

    {{-- PRODUK LAIN DALAM PESANAN --}}

    @if($detailProdukLain->isNotEmpty())

        <div class="refund-card">

            <h2>Produk Lain dalam Pesanan</h2>

            @foreach($detailProdukLain as $detail)

                <div class="detail-field">

                    {{ $detail->nama_item }}

                    × {{ $detail->qty }}

                </div>

            @endforeach

            <p class="muted">

                Pesanan campuran belum dapat diproses
                melalui fitur refund/reschedule ini.

            </p>

        </div>

    @endif

    {{-- PENGELOLAAN PESANAN --}}

    <div class="refund-card">

        <h2>

            <i class="fas fa-sliders"></i>
            Pengelolaan Pesanan

        </h2>

        @if($bisaDikelola && !$pesanan->isTerkunciRefund())

            <div class="management-grid">

                {{-- RESCHEDULE --}}

                <div class="management-panel">

                    <h3>

                        <i class="fas fa-calendar-days"></i>
                        Reschedule

                    </h3>

                    <p class="management-description">

                        Ubah tanggal kunjungan seluruh tiket
                        dalam pesanan tanpa mengubah pembayaran.

                    </p>

                    <div class="detail-field"
                        style="margin-bottom:20px;">

                        <div class="muted">
                            Tanggal Kunjungan Saat Ini
                        </div>

                        @foreach(
                            $detailTiket
                                ->pluck('tanggal_kunjungan')
                                ->filter()
                                ->map(fn ($tanggal) =>
                                    $tanggal->locale('id')
                                        ->translatedFormat('d F Y')
                                )
                                ->unique()
                            as $tanggal
                        )

                            <div class="detail-value">

                                {{ $tanggal }}

                            </div>

                        @endforeach

                    </div>

                    <form
                        method="POST"
                        action="{{ route(
                            'admin.refund-reschedule.reschedule',
                            $pesanan->id_pesanan
                        ) }}"
                    >

                        @csrf

                        <div class="management-field">

                            @include('Admin.components.calendar', [
                                'calendarName' =>
                                    'tanggal_kunjungan',

                                'calendarLabel' =>
                                    'Tanggal Kunjungan Baru',

                                'calendarPlaceholder' =>
                                    'Pilih tanggal kunjungan baru',

                                'calendarRequired' =>
                                    true,

                                'minimumDate' =>
                                    now('Asia/Jakarta')->toDateString(),

                                'calendarHint' =>
                                    'Tanggal baru berlaku untuk seluruh tiket dalam pesanan.',
                            ])

                        </div>

                        <div class="management-field">

                            <label for="alasan_reschedule">

                                Alasan Reschedule *

                            </label>

                            <textarea
                                id="alasan_reschedule"
                                name="alasan"
                                class="refund-input management-textarea"
                                placeholder="Masukkan alasan perubahan tanggal..."
                                minlength="5"
                                maxlength="1000"
                                required
                            >{{ old('alasan') }}</textarea>

                        </div>

                        <label class="management-confirm">

                            <input
                                type="checkbox"
                                name="konfirmasi_reschedule"
                                value="1"
                                required
                            >

                            <span>

                                Saya telah memastikan tanggal baru
                                sesuai dengan kesepakatan pelanggan.
                                Perubahan berlaku untuk seluruh tiket
                                pada semua outlet dalam pesanan ini.

                            </span>

                        </label>

                        <button
                            type="submit"
                            class="refund-btn management-submit"
                        >

                            <i class="fas fa-calendar-check"></i>
                            Simpan Reschedule

                        </button>

                    </form>

                </div>

                {{-- REFUND --}}

                <div class="management-panel management-refund">

                    <h3>

                        <i class="fas fa-rotate-left"></i>
                        Refund

                    </h3>

                    <p class="management-description">

                        Pengembalian dana dan pembatalan
                        seluruh tiket dalam pesanan pelanggan.

                    </p>

                    <div class="muted">

                        Pendapatan Bersih Tercatat

                    </div>

                    <div class="management-refund-amount">

                        Rp{{ number_format(
                            $ringkasan['pendapatan_bersih'],
                            0,
                            ',',
                            '.'
                        ) }}

                    </div>

                    <div class="detail-field">

                        <div class="muted">

                            Jumlah Tiket dalam Pesanan

                        </div>

                        <div class="detail-value">

                            {{ $ringkasan['total_tiket'] }} tiket

                        </div>

                    </div>

                    <div class="detail-field">

                        <div class="muted">

                            Tiket Sudah Digunakan

                        </div>

                        <div class="detail-value">

                            {{ $ringkasan['total_digunakan'] }} tiket

                        </div>

                    </div>

                    <p class="management-description"
                    style="margin-top:20px;">

                        Refund akan membatalkan tiket dan
                        mengurangi pendapatan sesuai nominal
                        pengembalian dana yang telah diverifikasi.

                    </p>

                    @if(!$pesanan->isTerkunciRefund())

                        @include('Admin.refund-reschedule.refund-form')

                    @else

                        <div class="management-disabled">
                            Pesanan sedang atau telah di-refund.
                        </div>

                    @endif

                </div>

            </div>

        @elseif($pesanan->isRefundDiproses())

            <div class="notice">
                <i class="fas fa-lock"></i>

                Pengelolaan pesanan dikunci sementara
                selama proses refund berlangsung.

                Silakan lanjutkan proses pada bagian
                Status Pengembalian Dana di bawah.
            </div>

        @elseif($pesanan->isRefundBerhasil())

            <div class="notice">
                <i class="fas fa-circle-check"></i>

                Refund telah berhasil dicatat.
                Pesanan tidak dapat digunakan atau
                dijadwalkan ulang.
            </div>

        @else

            <div class="notice notice-danger">

                <i class="fas fa-circle-info"></i>

                Pesanan tidak memenuhi syarat
                pengelolaan refund atau reschedule.

            </div>

            <p class="muted">
                Pastikan pembayaran telah berhasil,
                tiket belum digunakan atau di-refund,
                dan pengajuan masih dalam batas
                waktu yang ditentukan.
            </p>

        @endif

    </div>

    @if($pesanan->isTerkunciRefund())

        <div class="refund-card">

            <h2>
                <i class="fas fa-rotate-left"></i>
                Status Pengembalian Dana
            </h2>

            @include('Admin.refund-reschedule.refund-form')

        </div>

    @endif

    {{-- RIWAYAT PEMBAYARAN --}}

    <div class="refund-card">

        <h2>

            <i class="fas fa-receipt"></i>
            Riwayat Pembayaran

        </h2>

        <div class="table-wrapper">

            <table class="refund-table"
                   style="min-width:700px;">

                <thead>

                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th>Kanal</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                        <th>Referensi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($riwayatPembayaran as $transaksi)

                        <tr>

                            <td>

                                {{ $transaksi->dibayar_pada?->format('d/m/Y H:i')
                                    ?? '-' }}

                            </td>

                            <td>

                                <span class="status-badge
                                    {{ $transaksi->jenis === 'Refund'
                                        ? 'status-danger'
                                        : 'status-success' }}">

                                    {{ $transaksi->jenis }}

                                </span>

                            </td>

                            <td>{{ $transaksi->kanal }}</td>

                            <td>

                                {{ $transaksi->metode_pembayaran }}

                            </td>

                            <td class="money">

                                Rp{{ number_format(
                                    $transaksi->jumlah,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </td>

                            <td>

                                {{ $transaksi->referensi ?? '-' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="empty-state">

                                <i class="fas fa-receipt"></i>

                                Belum ada riwayat pembayaran.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- RIWAYAT REFUND DAN RESCHEDULE --}}

    <div class="refund-card">

        <h2>

            <i class="fas fa-clock-rotate-left"></i>
            Riwayat Refund/Reschedule

        </h2>

        <div class="table-wrapper">

            <table class="refund-table"
                   style="min-width:750px;">

                <thead>

                    <tr>
                        <th>Waktu Diproses</th>
                        <th>Jenis Perubahan</th>
                        <th>Tiket</th>
                        <th>Outlet</th>
                        <th>Rincian Perubahan</th>
                        <th>Alasan</th>
                        <th>Diproses Oleh</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($riwayatPerubahan as $riwayat)

                        <tr>

                            <td>

                                {{ $riwayat->diproses_pada?->format('d/m/Y H:i')
                                    ?? '-' }}

                            </td>

                            <td>

                                <span class="status-badge
                                    {{ $riwayat->jenis_perubahan === 'Refund'
                                        ? 'status-danger'
                                        : 'status-info' }}">

                                    {{ $riwayat->jenis_perubahan }}

                                </span>

                            </td>

                            <td>

                                {{ $riwayat->nama_tiket ?? '-' }}

                            </td>

                            <td>

                                {{ $riwayat->nama_outlet
                                    ?? 'Belum memiliki outlet' }}

                            </td>

                            <td>

                                @if($riwayat->jenis_perubahan === 'Reschedule')

                                    <div class="muted">
                                        Tanggal Sebelumnya
                                    </div>

                                    <div style="color:#e39b9b;">

                                        {{ $riwayat->tanggal_lama
                                            ?->locale('id')
                                            ->translatedFormat('d F Y') ?? '-' }}

                                    </div>

                                    <div class="muted"
                                        style="margin-top:8px;">

                                        Tanggal Baru

                                    </div>

                                    <strong style="color:#9bc9a7;">

                                        {{ $riwayat->tanggal_baru
                                            ?->locale('id')
                                            ->translatedFormat('d F Y') ?? '-' }}

                                    </strong>

                                @elseif($riwayat->jenis_perubahan === 'Refund')

                                    <div>

                                        {{ $riwayat->qty_refund }} tiket

                                    </div>

                                    <strong style="color:#e39b9b;">

                                        Rp{{ number_format(
                                            $riwayat->nominal_refund,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </strong>

                                @endif

                            </td>

                            <td>

                                {{ $riwayat->alasan ?? '-' }}

                            </td>

                            <td>

                                {{ $riwayat->nama_admin ?? '-' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="empty-state">

                                <i class="fas fa-clock-rotate-left"></i>

                                Belum ada riwayat refund atau reschedule.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection