<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Reservasi Outing | Noyo Gimbal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #0a0a0a;
            color: #f8f4ed;
            font-family: 'Inter', sans-serif;
        }

        .outing-main {
            margin-left: 280px;
            padding: 45px 35px;
            min-height: 100vh;
        }

        h2 {
            color: #e2c997;
            font-size: 20px;
            margin-top: 0;
        }

        .outing-card {
            background: #151515;
            border: 1px solid rgba(226,201,151,.15);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            overflow: visible;
        }

        .outing-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding: 12px 0;
            border-bottom: 1px solid #292929;
            font-size: 14px;
        }

        .info-label {
            color: #a89988;
        }

        .info-value {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .muted {
            color: #a89988;
            font-size: 13px;
            line-height: 1.7;
        }

        .outing-btn {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 8px;
            background: #e2c997;
            color: #151515;
            border: none;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-wa {
            background: #25D366;
            color: #102c1a;
        }

        .btn-danger {
            background: #9f3d3d;
            color: #fff;
        }

        .outing-input {
            width: 100%;
            background: #0a0a0a;
            border: 1px solid #40392e;
            color: #f8f4ed;
            padding: 12px;
            border-radius: 8px;
            margin: 10px 0 18px;
            font-family: inherit;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #183526;
            color: #9bc9a7;
        }

        .alert-error {
            background: #3c2020;
            color: #efaaaa;
        }

        .alert-warning {
            background: #30271b;
            color: #e2c997;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .outing-table {
            width: 100%;
            min-width: 500px;
            border-collapse: collapse;
        }

        .outing-table th,
        .outing-table td {
            padding: 13px 10px;
            border-bottom: 1px solid #292929;
            text-align: left;
            font-size: 13px;
        }

        .outing-table th {
            color: #e2c997;
        }

        /* PENGELOLAAN RESERVASI OUTING */

        .outing-grid {
            align-items: start;
        }

        .outing-action-form {
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid #40392e;
        }

        .outing-action-form label {
            display: block;
            color: #e2c997;
            font-size: 13px;
            font-weight: 600;
        }

        .outing-action-form textarea {
            min-height: 90px;
            resize: vertical;
        }

        .outing-action-form .outing-input {
            color-scheme: dark;
        }

        .outing-note-history {
            background: #101010;
            border: 1px solid #40392e;
            border-radius: 8px;
            padding: 15px;
            font-size: 13px;
            line-height: 1.8;
            color: #c8bca9;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            max-height: 280px;
            overflow-y: auto;
        }

        .outing-arrival-card {
            align-self: start;
        }

        .outing-arrival-info {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            background: #1c1914;
            border: 1px solid #40392e;
            border-radius: 10px;
            padding: 16px;
        }

        .outing-arrival-info > i {
            color: #e2c997;
            font-size: 22px;
            margin-top: 3px;
        }

        .outing-arrival-info strong {
            color: #e2c997;
            font-size: 15px;
        }

        /* REFUND PAKET OUTING */

        .outing-refund-card {
            grid-column: 1 / -1;
        }

        .outing-refund-form {
            margin-top: 22px;
        }

        .outing-refund-form > label:not(.outing-refund-check) {
            display: block;
            color: #e2c997;
            font-size: 13px;
            font-weight: 600;
        }

        .outing-refund-form .outing-input {
            margin: 8px 0 18px;
            color-scheme: dark;
        }

        .outing-refund-form textarea {
            min-height: 115px;
            resize: vertical;
        }

        .outing-refund-form input[readonly] {
            background: #1b1916;
            color: #a89988;
            cursor: default;
        }

        .outing-refund-check {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 18px 0;
            font-size: 13px;
            line-height: 1.7;
            color: #c8bca9;
            cursor: pointer;
        }

        .outing-refund-check input {
            width: 17px;
            height: 17px;
            margin-top: 3px;
            flex-shrink: 0;
            accent-color: #e2c997;
        }

        .refund-midtrans-btn {
            background: transparent;
            border: 1px solid #685b42;
            color: #e2c997;
            margin: 10px 0;
        }

        .refund-cancel-form {
            padding-top: 18px;
            border-top: 1px solid #40392e;
        }

        .outing-refund-card .outing-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        @media(max-width: 600px) {
            .outing-refund-card .outing-btn {
                width: 100%;
            }
        }

        @media(max-width: 1200px) {
            .outing-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 900px) {
            .outing-main {
                margin-left: 0;
                padding: 90px 20px 35px;
            }
        }

        @media(max-width: 600px) {
            h1 {
                font-size: 30px;
            }

            .outing-card {
                padding: 16px;
            }
        }

        /* MODAL KONFIRMASI RESERVASI OUTING */

        .outing-confirm-modal {
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0,0,0,.75);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .outing-confirm-modal.is-open {
            display: flex;
        }

        .outing-confirm-box {
            width: 100%;
            max-width: 420px;
            background: #191919;
            border: 1px solid #514737;
            border-radius: 18px;
            padding: 28px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
        }

        .outing-confirm-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: rgba(226,201,151,.12);
            color: #e2c997;
            font-size: 24px;
        }

        .outing-confirm-box h3 {
            color: #e2c997;
            font-size: 21px;
            margin: 0 0 12px;
        }

        .outing-confirm-box p {
            color: #bcb2a1;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .outing-confirm-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .outing-confirm-actions button {
            padding: 12px;
            border-radius: 9px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .outing-confirm-cancel {
            background: transparent;
            color: #e2c997;
            border: 1px solid #514737;
        }

        .outing-confirm-submit {
            background: #e2c997;
            color: #151515;
            border: 1px solid #e2c997;
        }
    
        .outing-main { margin-left:var(--admin-sidebar-width,280px); padding:52px 54px 70px; font-size:15px; line-height:1.65; }
        .outing-main h1 {
            margin:18px 0 12px;
            font-family:'Inter',sans-serif;
            font-size:clamp(36px,4vw,56px);
            font-weight:700;
            line-height:1.08;
            letter-spacing:-.7px;

            background:linear-gradient(
                135deg,
                #e2c997 0%,
                #f8f4ed 50%,
                #b89a6e 100%
            );

            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
        }
        .outing-description { color:#a89988; margin:0 0 36px; font-size:16px; }
        .outing-back { display:inline-flex; align-items:center; gap:9px; padding:10px 16px; border:1px solid rgba(226,201,151,.18); border-radius:14px; color:#e2c997; font-size:14px; font-weight:700; text-decoration:none; }
        .outing-back:hover { background:rgba(226,201,151,.08); }
        .outing-card { background:linear-gradient(145deg,#191919,#121212); border-radius:28px; padding:30px; margin-bottom:24px; }
        .outing-grid { gap:24px; }
        .outing-main h2 { display:flex; align-items:center; gap:14px; color:#f8f4ed; font-family:Inter,sans-serif; font-size:20px; font-weight:800; line-height:1.35; margin:0 0 22px; padding-bottom:18px; border-bottom:1px solid rgba(226,201,151,.12); }
        .outing-main h2 > i { display:grid; place-items:center; flex:0 0 46px; height:46px; border-radius:14px; background:rgba(226,201,151,.10); color:#e2c997; font-size:19px; }
        .info-row { padding:13px 0; border-color:rgba(255,255,255,.06); }
        .info-value { color:#f8f4ed; font-weight:700; }
        .outing-main form label:not(.outing-refund-check):not(.admin-calendar-label) { color:#d4c9b5; font-size:15px; font-weight:700; }
        .outing-input { min-height:58px; padding:14px 18px; border-radius:14px; background:#181818; border:1px solid rgba(226,201,151,.18); font-size:15px; outline:none; }
        .outing-input:focus { border-color:#e2c997; box-shadow:0 0 0 3px rgba(226,201,151,.08); }
        .outing-main textarea.outing-input { min-height:115px; }
        .outing-main .admin-calendar-label { font-size:15px; font-weight:700; }
        .outing-main .admin-calendar-wrapper { min-height:58px; border-radius:14px; background:#181818; }
        .outing-main .admin-calendar-display { min-height:56px; font-size:15px; }
        .outing-main .admin-calendar-field { margin-bottom:18px; }
        .outing-btn { display:inline-flex; align-items:center; justify-content:center; gap:9px; min-height:48px; padding:12px 20px; border-radius:14px; background:linear-gradient(135deg,#e2c997,#d4b384); color:#111; font-size:14px; font-weight:800; text-align:center; }
        .outing-btn:hover { filter:brightness(1.08); }
        .outing-btn.btn-wa { background:rgba(37,211,102,.10); border:1px solid rgba(37,211,102,.3); color:#72d39a; }
        .outing-btn.btn-danger { background:rgba(239,118,118,.12); border:1px solid rgba(239,118,118,.35); color:#ef7676; }
        .outing-btn.refund-midtrans-btn { background:transparent; border:1px solid rgba(226,201,151,.25); color:#e2c997; }
        .alert { border-radius:14px; margin:14px 0 20px; padding:16px 18px; }
        .outing-note-history,.outing-arrival-info { border-radius:14px; }
        .table-wrapper { border:1px solid rgba(226,201,151,.12); border-radius:18px; }
        .outing-table th { background:rgba(255,255,255,.025); color:#a89988; text-transform:uppercase; letter-spacing:.4px; font-size:12px; font-weight:800; }
        .outing-table td,.outing-table th { padding:16px; border-color:rgba(255,255,255,.06); }
        .outing-confirm-box { border-radius:28px; padding:32px; }
        .outing-confirm-actions button { min-height:48px; border-radius:14px; font-weight:700; }
        @media(max-width:1199px) { .outing-main { padding:42px 26px 58px; } }
        @media(max-width:900px) { .outing-main { margin-left:0; padding:90px 26px 48px; } }
        @media(max-width:600px) { .outing-main { padding:78px 15px 36px; } .outing-card { padding:20px; border-radius:20px; } .outing-main h1 { font-size:36px; } .outing-main .outing-btn { max-width:100%; white-space:normal; } .info-row { gap:10px; } .info-value { min-width:0; } }

    </style>

</head>

<body>

<button
    type="button"
    class="admin-mobile-menu-button"
    id="openAdminSidebar"
    aria-label="Buka menu navigasi"
    aria-controls="adminSidebar"
    aria-expanded="false"
>
    <span></span>
    <span></span>
    <span></span>
</button>

@include('Admin.partials.sidebar')

@php

    $pesanan = $reservasi->pesanan;

    $paket = $pesanan?->details
        ?->first()?->paketBundling;

    $rupiah = fn($nilai) =>
        'Rp ' . number_format((int) $nilai, 0, ',', '.');

    $nomorWa = preg_replace(
        '/\D+/',
        '',
        $pesanan?->no_wa ?? ''
    );

    if (str_starts_with($nomorWa, '08')) {
        $nomorWa = '62' . substr($nomorWa, 1);
    }

    $pesanWa = "Halo "
        . ($pesanan?->nama_pelanggan ?? '')
        . ", kami Admin Noyo Gimbal.\n\n"
        . "Informasi Reservasi Paket Outing\n"
        . "Sekolah: " . $reservasi->nama_sekolah . "\n"
        . "Paket: " . ($paket?->nama_paket ?? '-') . "\n"
        . "Tanggal Pemesanan: "
        . $reservasi->created_at?->copy()
            ->timezone('Asia/Jakarta')
            ->format('d/m/Y H:i')
        . " WIB\n"
        . "Tanggal Kunjungan: "
        . $reservasi->tanggal_kunjungan?->format('d/m/Y')
        . $reservasi->tanggal_kunjungan?->format('d/m/Y')
        . "\nJumlah peserta: "
        . ($reservasi->jumlah_peserta_rencana !== null
            ? $reservasi->jumlah_peserta_rencana . ' orang'
            : '-')
        . "\nOrder ID: "
        . ($pesanan?->kode_pesanan ?? '-')
        . "\nStatus reservasi: "
        . $reservasi->status_reservasi_label
        . "\nStatus pembayaran: "
        . $reservasi->status_pembayaran
        . "\nSkema pembayaran: "
        . $reservasi->skema_pembayaran
        . "\nTotal tagihan: "
        . $rupiah($reservasi->total_tagihan)
        . "\nTotal dibayar: " . $rupiah($reservasi->total_dibayar)
        . "\nSisa pembayaran: " . $rupiah($reservasi->sisa_pembayaran);

    if ($reservasi->dp_ditetapkan > 0) {
        $pesanWa .= "\nNominal DP: "
            . $rupiah($reservasi->dp_ditetapkan);
    }

    if ($reservasi->isRefundDiproses()) {

    $pesanWa .= "\n\nPengajuan refund sedang diproses."
        . " Kami akan menginformasikan perkembangan selanjutnya.";

    } elseif ($reservasi->isRefundBerhasil()) {

        $pesanWa .= "\n\nPengembalian dana telah berhasil dicatat."
            . " Reservasi telah dibatalkan.";

    } elseif ($reservasi->isBelumTerjadwal()) {

        $pesanWa .= "\n\nJadwal kunjungan masih memerlukan"
            . " konfirmasi ketersediaan dari Admin.";

    } elseif ($reservasi->isTerjadwal()) {

        $pesanWa .= "\n\nJadwal kunjungan telah dikonfirmasi."
            . " Kami menantikan kedatangan rombongan sekolah.";

    }

    $urlWa = 'https://wa.me/'
        . $nomorWa
        . '?text='
        . rawurlencode($pesanWa);

@endphp

<main class="outing-main">

    <a
        href="{{ route('admin.reservasi-outing.index') }}"
        class="outing-back"
    >
        <i class="fas fa-arrow-left"></i>
        Kembali ke Reservasi Outing
    </a>

    <h1>Detail Reservasi Outing</h1>
    <p class="outing-description">Kelola informasi reservasi, jadwal kunjungan, dan pembayaran sekolah.</p>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-error">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif

    <div class="outing-grid">

        <div class="outing-card">

            <h2>
                <i class="fas fa-school"></i>
                Informasi Sekolah
            </h2>

            @foreach([
                'Order ID' => $pesanan?->kode_pesanan,
                'Tanggal Pemesanan' => $reservasi->created_at
                    ?->copy()
                    ->timezone('Asia/Jakarta')
                    ->format('d/m/Y H:i') . ' WIB',
                'Nama Sekolah' => $reservasi->nama_sekolah,
                'Jenjang Sekolah' => $reservasi->jenjang_sekolah,
                'Penanggung Jawab' => $pesanan?->nama_pelanggan,
                'Nomor WhatsApp' => $pesanan?->no_wa,
                'Tanggal Kunjungan' => $reservasi->tanggal_kunjungan?->format('d/m/Y'),
                'Jumlah Peserta' => $reservasi->jumlah_peserta_rencana !== null
                    ? $reservasi->jumlah_peserta_rencana . ' orang'
                    : '-',
                'Paket Outing' => $paket?->nama_paket,
                'Status Reservasi' => $reservasi->status_reservasi_label,
                'Tanggal Konfirmasi Jadwal' =>
                    $reservasi->dikonfirmasi_pada
                        ?->format('d/m/Y H:i') ?? 'Belum dikonfirmasi',
            ] as $label => $nilai)

                <div class="info-row">

                    <span class="info-label">
                        {{ $label }}
                    </span>

                    <strong class="info-value">
                        {{ $nilai ?? '-' }}
                    </strong>

                </div>

            @endforeach

            @if(preg_match('/^628[0-9]{8,11}$/', $nomorWa))

                <a
                    href="{{ $urlWa }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="outing-btn btn-wa"
                    style="margin-top:20px;"
                >
                    <i class="fab fa-whatsapp"></i>
                    Hubungi Penanggung Jawab
                </a>

            @endif

        </div>

        <div class="outing-card">

            <h2>
                <i class="fas fa-wallet"></i>
                Informasi Pembayaran
            </h2>

            @foreach([
            'Skema Pembayaran' => $reservasi->skema_pembayaran,

            'Harga per Rombongan' => $rupiah($reservasi->harga_per_rombongan),

            'Total Tagihan' => $rupiah($reservasi->total_tagihan),

            'DP Ditetapkan' => $rupiah($reservasi->dp_ditetapkan),

            'Total Penerimaan' => $rupiah(
                $pesanan->transaksiPembayarans
                    ->where('kanal', 'OUTING_CLASS')
                    ->where('jenis', 'Penerimaan')
                    ->sum('jumlah')
            ),

            'Total Refund' => $rupiah(
                $pesanan->transaksiPembayarans
                    ->where('kanal', 'OUTING_CLASS')
                    ->where('jenis', 'Refund')
                    ->sum('jumlah')
            ),

            'Pembayaran Bersih' => $rupiah(
                $reservasi->total_dibayar
            ),

            'Sisa Pembayaran' => $rupiah($reservasi->sisa_pembayaran),

            'Status Pembayaran' => $reservasi->status_pembayaran,

            'Jenis Refund' => $reservasi->jenis_refund ?: '-',
        ] as $label => $nilai)
                <div class="info-row">

                    <span class="info-label">
                        {{ $label }}
                    </span>

                    <strong class="info-value">
                        {{ $nilai }}
                    </strong>

                </div>

            @endforeach

        </div>

    </div>

    <div class="outing-card">

        <h2>
            <i class="fas fa-calendar-days"></i>
            Pemeriksaan Jadwal Kunjungan
        </h2>

        <p class="muted">
            Tanggal kunjungan:
            {{ $reservasi->tanggal_kunjungan?->format('d/m/Y') }}
        </p>

        @if($jadwalLain->isNotEmpty())

            <div class="alert alert-warning">

                <div style="font-weight:600;">
                    Terdapat reservasi sekolah lain pada tanggal ini.
                </div>

                <div style="margin-top:6px; font-size:13px; line-height:1.6;">
                    Koordinasikan jadwal kegiatan dengan sekolah melalui WhatsApp.
                </div>

            </div>

            <div class="table-wrapper">

                <table class="outing-table">

                    <thead>
                        <tr>
                            <th>Nama Sekolah</th>
                            <th>Penanggung Jawab</th>
                            <th>Jumlah Peserta</th>
                            <th>Status Reservasi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($jadwalLain as $jadwal)

                            <tr>

                                <td>
                                    {{ $jadwal->nama_sekolah }}
                                </td>

                                <td>
                                    {{ $jadwal->pesanan?->nama_pelanggan ?? '-' }}
                                </td>

                                <td>
                                    {{ $jadwal->jumlah_peserta_rencana !== null
                                        ? $jadwal->jumlah_peserta_rencana . ' orang'
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $jadwal->status_reservasi_label }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="alert alert-success">
                Belum ada reservasi sekolah lain pada tanggal ini.
            </div>

        @endif

        <p class="muted">
    Ketersediaan jadwal diperiksa secara manual oleh Admin.
</p>

@if($reservasi->bisaKonfirmasiJadwal())

    <form
        method="POST"
        action="{{ route(
            'admin.reservasi-outing.konfirmasi-jadwal',
            $reservasi->id_reservasi
        ) }}"
        class="outing-action-form"
        onsubmit="return confirm('Simpan hasil pemeriksaan ketersediaan jadwal?')"
    >
        @csrf

        <h2>
            <i class="fas fa-calendar-check"></i>
            Konfirmasi Ketersediaan Jadwal
        </h2>

        <label for="ketersediaan">
            Ketersediaan Jadwal
        </label>

        <select
            class="outing-input"
            name="ketersediaan"
            id="ketersediaan"
            required
        >
            <option value="">
                Pilih ketersediaan jadwal
            </option>

            <option
                value="Tersedia"
                {{ old('ketersediaan') === 'Tersedia'
                    ? 'selected' : '' }}
            >
                Tersedia
            </option>

            <option
                value="Tidak Tersedia"
                {{ old('ketersediaan') === 'Tidak Tersedia'
                    ? 'selected' : '' }}
            >
                Tidak Tersedia
            </option>

        </select>

        <label for="catatan_jadwal">
            Catatan Pemeriksaan Jadwal
        </label>

        <textarea
            class="outing-input"
            name="catatan"
            id="catatan_jadwal"
            rows="3"
            maxlength="1000"
            placeholder="Wajib diisi apabila jadwal tidak tersedia..."
        >{{ old('catatan') }}</textarea>

            <p class="muted">
                Jika jadwal tersedia, status reservasi akan
                menjadi Terjadwal. Jika tidak tersedia,
                koordinasikan tanggal alternatif dengan pelanggan.
            </p>

            <button type="submit" class="outing-btn">
                <i class="fas fa-calendar-check"></i>
                Simpan Konfirmasi Jadwal
            </button>

        </form>

    @elseif($reservasi->isTerkunciRefund())

        <div class="alert alert-warning">
            Pemeriksaan jadwal tidak dapat diubah karena
            reservasi terkunci oleh proses refund.
        </div>

    @elseif($reservasi->isBelumTerjadwal())

        <div class="alert alert-warning">
            Reservasi belum memenuhi syarat konfirmasi jadwal.
            Periksa status pembayaran dan tanggal kunjungan.
        </div>

    @elseif($reservasi->isTerjadwal())

        <div class="alert alert-success">
            <i class="fas fa-circle-check"></i>
            Jadwal kunjungan telah dikonfirmasi oleh Admin.
        </div>

    @endif

    </div>

    <div class="outing-card">

        <h2>
            <i class="fas fa-note-sticky"></i>
            Catatan Reservasi
        </h2>

        <p class="muted">Catatan Pelanggan</p>

        <p style="white-space:pre-wrap;">{{ $reservasi->catatan_pelanggan ?: 'Tidak ada catatan.' }}</p>

        <p class="muted">Catatan Admin</p>

        <div class="outing-note-history">
            {{ $reservasi->catatan_admin ?: 'Belum ada catatan.' }}
        </div>

        @if(
            !$reservasi->isTerkunciRefund()
            && !$reservasi->isReservasiDibatalkan()
        )

            <form
                method="POST"
                action="{{ route(
                    'admin.reservasi-outing.catatan',
                    $reservasi->id_reservasi
                ) }}"
                class="outing-action-form"
            >
                @csrf

                <label for="catatan_admin">
                    Tambah Catatan Admin
                </label>

                <textarea
                    class="outing-input"
                    name="catatan_admin"
                    id="catatan_admin"
                    rows="3"
                    minlength="3"
                    maxlength="1000"
                    placeholder="Masukkan hasil koordinasi atau informasi tambahan..."
                    required
                >{{ old('catatan_admin') }}</textarea>

                <p class="muted">
                    Catatan baru akan ditambahkan tanpa menghapus
                    riwayat catatan sebelumnya.
                </p>

                <button type="submit" class="outing-btn">
                    <i class="fas fa-floppy-disk"></i>
                    Simpan Catatan
                </button>

            </form>

        @endif

    </div>

    <div class="outing-card">

        <h2>
            <i class="fas fa-receipt"></i>
            Riwayat Pembayaran
        </h2>

        <div class="table-wrapper">

            <table class="outing-table">

                <thead>
                    <tr>
                        <th>Tanggal Pembayaran</th>
                        <th>Metode</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(
                        $pesanan->transaksiPembayarans
                            ->where('kanal', 'OUTING_CLASS')
                            ->sortByDesc('dibayar_pada')
                        as $transaksi
                    )

                        <tr>

                            <td>
                                {{ $transaksi->dibayar_pada?->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ $transaksi->metode_pembayaran }}
                            </td>

                            <td>
                                {{ $transaksi->jenis }}
                            </td>

                            <td>
                                {{ $rupiah($transaksi->jumlah) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="4"
                                style="text-align:center;color:#a89988;padding:25px;"
                            >
                                Belum ada pembayaran.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @php
        $refundDiproses = $reservasi->isRefundDiproses();

        $refundBerhasil = $reservasi->isRefundBerhasil();

        $terkunciRefund = $reservasi->isTerkunciRefund();

        $belumTerjadwal = !$terkunciRefund
            && $reservasi->isBelumTerjadwal();

        $aktif = !$terkunciRefund
            && $reservasi->isTerjadwal();

        $datang = !$terkunciRefund
            && $reservasi->isSudahDigunakan()
            && $reservasi->kedatangan_pada !== null
            && !$reservasi->isSelesaiOperasional();

        $bisaReschedule = ($belumTerjadwal || $aktif)
            && $reservasi->kedatangan_pada === null
            && (int) $reservasi->jumlah_peserta_aktual === 0;

        $bisaRefund = $bisaReschedule
            && $reservasi->total_dibayar > 0;

        $bisaBatal = $bisaReschedule
            && $reservasi->total_dibayar === 0
            && $pesanan->metode_pembayaran !== 'QRIS';
    @endphp

    <div class="outing-grid">
    @if($bisaReschedule)
        <div class="outing-card">
            <h2><i class="fas fa-calendar-days"></i> Ubah Tanggal Kunjungan</h2>
            <form method="POST" action="{{ route('admin.reservasi-outing.ubah-tanggal', $reservasi->id_reservasi) }}">
                @csrf
                @include('Admin.components.calendar', [
                    'calendarName' => 'tanggal_kunjungan',
                    'calendarLabel' => 'Tanggal Kunjungan Baru',
                    'calendarPlaceholder' => 'Pilih tanggal kunjungan',
                    'calendarRequired' => true,
                    'minimumDate' => now('Asia/Jakarta')->toDateString(),
                    'calendarHint' => 'Pilih tanggal baru sesuai kesepakatan dengan pelanggan. Jadwal harus dikonfirmasi kembali oleh Admin.',
                ])
                <label>Alasan perubahan</label>
                <textarea
                    class="outing-input"
                    name="alasan"
                    minlength="5"
                    maxlength="500"
                    rows="3"
                    placeholder="Masukkan alasan perubahan tanggal kunjungan..."
                    required
                >{{ old('alasan') }}</textarea>

                <div class="alert alert-warning">
                    Perubahan tanggal akan mengembalikan status reservasi
                    menjadi Belum Terjadwal.

                    Pembayaran yang sudah tercatat tidak akan berubah.
                </div>
                <button class="outing-btn">Simpan Perubahan Jadwal</button>
            </form>
        </div>

    @endif

    @if($aktif)
        
        <div class="outing-card outing-arrival-card">

            <h2>
                <i class="fas fa-users"></i>
                Konfirmasi Kedatangan
            </h2>
            
            @if(
                $reservasi->tanggal_kunjungan->toDateString()
                === now('Asia/Jakarta')->toDateString()
            )

                <p class="muted">
                    Jumlah peserta berdasarkan reservasi:
                    <strong>
                        {{ $reservasi->jumlah_peserta_rencana ?? '-' }}
                        orang
                    </strong>
                </p>

                <form
                    method="POST"
                    action="{{ route('admin.reservasi-outing.kedatangan', $reservasi->id_reservasi) }}"
                    onsubmit="return confirm('Pastikan jumlah peserta yang hadir sudah benar. Konfirmasi kedatangan sekarang?')"
                >

                    @csrf

                    <label for="jumlah_peserta_aktual">
                        Jumlah Peserta yang Hadir
                    </label>

                    <input
                        class="outing-input"
                        type="number"
                        id="jumlah_peserta_aktual"
                        name="jumlah_peserta_aktual"
                        min="1"
                        max="40"
                        step="1"
                        value="{{ old('jumlah_peserta_aktual', $reservasi->jumlah_peserta_rencana) }}"
                        required
                    >

                    <p class="muted"
                        style="font-size:12px;margin:6px 0 14px;">
                        Masukkan jumlah peserta yang benar-benar
                        hadir. Maksimal 40 peserta per rombongan.
                        Jumlah peserta tidak mengubah harga paket.
                    </p>

                    @error('jumlah_peserta_aktual')
                        <p style="color:#d58a8a;font-size:12px;">
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit" class="outing-btn">
                        Konfirmasi Kedatangan
                    </button>

                </form>

            @else

                <div class="outing-arrival-info">

                    <i class="fas fa-calendar-day"></i>

                    <div>

                        <strong>
                            {{ $reservasi->tanggal_kunjungan->format('d/m/Y') }}
                        </strong>

                        <p class="muted" style="margin:5px 0 0;">

                            @if(
                                $reservasi->tanggal_kunjungan->toDateString()
                                < now('Asia/Jakarta')->toDateString()
                            )

                                Tanggal kunjungan telah berlalu.
                                Koordinasikan kembali dengan pelanggan.

                            @else

                                Menunggu kedatangan rombongan sekolah.
                                Konfirmasi tersedia pada hari kunjungan.

                            @endif

                        </p>

                    </div>

                </div>

            @endif

        </div>

    @endif
    @if(
        !$terkunciRefund
        && !$reservasi->isReservasiDibatalkan()
        && !$reservasi->isSelesaiOperasional()
        && $reservasi->sisa_pembayaran > 0
    )
        <div class="outing-card">

            <h2>
                <i class="fas fa-wallet"></i>
                Pelunasan Pembayaran
            </h2>

            <div class="info-row">
                <span class="info-label">Total Tagihan</span>
                <strong class="info-value">
                    {{ $rupiah($reservasi->total_tagihan) }}
                </strong>
            </div>

            <div class="info-row">
                <span class="info-label">Total Dibayar</span>
                <strong style="color:#86efac;">
                    {{ $rupiah($reservasi->total_dibayar) }}
                </strong>
            </div>

            <div class="info-row">
                <span class="info-label">Sisa Pembayaran</span>
                <strong style="color:#e2c997;font-size:22px;">
                    {{ $rupiah($reservasi->sisa_pembayaran) }}
                </strong>
            </div>

            @if(!$datang)

                <div class="alert alert-warning">
                    <i class="fas fa-clock"></i>
                    Pelunasan dapat dicatat setelah kedatangan
                    rombongan dikonfirmasi dan kegiatan selesai.
                </div>

            @else
            <form
                method="POST"
                action="{{ route('admin.reservasi-outing.pelunasan', $reservasi->id_reservasi) }}"
                data-confirm="Pastikan kegiatan telah selesai dan pembayaran benar-benar diterima. Simpan pelunasan?"
            >
                @csrf

                <label for="metode_pelunasan">
                    Metode Pembayaran
                </label>

                <select
                    class="outing-input"
                    id="metode_pelunasan"
                    name="metode"
                    required
                >
                    <option value="">Pilih metode pembayaran</option>
                    <option value="Cash">Cash</option>
                    <option value="QRIS">QRIS</option>
                </select>

                <div id="referensi-pelunasan" hidden>

                    <label for="bukti_pelunasan">
                        Referensi Transaksi QRIS
                    </label>

                    <input
                        class="outing-input"
                        id="bukti_pelunasan"
                        name="bukti"
                        maxlength="100"
                        placeholder="Masukkan referensi pembayaran QRIS"
                    >

                </div>

                <div class="alert alert-warning">
                    Pastikan nominal pembayaran sesuai dengan
                    sisa tagihan reservasi.
                </div>

                <label style="display:flex;gap:10px;align-items:flex-start;margin:16px 0;">
                    <input
                        type="checkbox"
                        name="konfirmasi"
                        value="1"
                        required
                    >

                    <span>
                        Kegiatan telah selesai dan pembayaran
                        sudah diterima serta diperiksa.
                    </span>
                </label>

                <button type="submit" class="outing-btn">
                    <i class="fas fa-check-circle"></i>
                    Konfirmasi Pelunasan
                </button>
            </form>
                @endif
        </div>
    @endif
    @if($datang && $reservasi->sisa_pembayaran === 0)
        <div class="outing-card">
            <h2><i class="fas fa-circle-check"></i> Selesaikan Reservasi</h2>
            <form method="POST" action="{{ route('admin.reservasi-outing.selesai', $reservasi->id_reservasi) }}" onsubmit="return confirm('Kegiatan sudah selesai?')">
                @csrf
                <button class="outing-btn">Selesaikan Reservasi</button>
            </form>
        </div>
    @endif

    @if(
        $refundDiproses
        || $refundBerhasil
        || $bisaReschedule
    )
        <div class="outing-card outing-refund-card">

            <h2>
                <i class="fas fa-rotate-left"></i>
                Refund &amp; Pembatalan Reservasi
            </h2>

            @if($refundBerhasil)

                <div class="alert alert-success">
                    <strong>
                        <i class="fas fa-circle-check"></i>
                        Refund Berhasil
                    </strong>

                    <p>
                        Pengembalian dana telah berhasil dicatat.
                        Reservasi tidak dapat digunakan kembali.
                    </p>
                </div>

                <div class="info-row">
                    <span class="info-label">Nominal Refund</span>

                    <strong style="color:#e39b9b;">
                        {{ $rupiah(
                            $pesanan->transaksiPembayarans
                                ->where('kanal', 'OUTING_CLASS')
                                ->where('jenis', 'Refund')
                                ->sum('jumlah')
                        ) }}
                    </strong>
                </div>

                <div class="info-row">
                    <span class="info-label">Alasan Refund</span>
                    <strong class="info-value">
                        {{ $pesanan->alasan_refund ?? '-' }}
                    </strong>
                </div>

                <div class="info-row">
                    <span class="info-label">Tanggal Pengembalian Dana</span>
                    <strong class="info-value">
                        {{ $pesanan->transaksiPembayarans
                            ->where('kanal', 'OUTING_CLASS')
                            ->where('jenis', 'Refund')
                            ->sortByDesc('dibayar_pada')
                            ->first()?->dibayar_pada?->format('d/m/Y') ?? '-' }}
                    </strong>
                </div>

                <div class="info-row">
                    <span class="info-label">Status Reservasi</span>
                    <strong style="color:#e39b9b;">
                        {{ $reservasi->status_reservasi_label }}
                    </strong>
                </div>

            @elseif($refundDiproses)

                <div class="alert alert-warning">
                    <strong>
                        <i class="fas fa-clock"></i>
                        Refund Sedang Diproses
                    </strong>

                    <p>
                        Reservasi dikunci sementara sampai
                        pengembalian dana berhasil dikonfirmasi
                        atau pengajuan dibatalkan.
                    </p>
                </div>

                <div class="info-row">
                    <span class="info-label">Alasan Refund</span>
                    <strong class="info-value">
                        {{ $pesanan->alasan_refund }}
                    </strong>
                </div>

                <div class="info-row">
                    <span class="info-label">Tanggal Pengajuan</span>
                    <strong class="info-value">
                        {{ $pesanan->refund_diajukan_pada?->format('d/m/Y H:i') }}
                    </strong>
                </div>

                <div class="info-row">
                    <span class="info-label">Dana yang Telah Dibayarkan</span>
                    <strong style="color:#e2c997;">
                        {{ $rupiah($reservasi->total_dibayar) }}
                    </strong>
                </div>

                <p class="muted">
                    Lakukan pengembalian dana melalui Dashboard
                    Midtrans terlebih dahulu. Konfirmasi pada
                    website ini hanya dilakukan setelah refund
                    benar-benar berhasil.
                </p>

                <a
                    href="{{ config('midtrans.is_production', false)
                        ? 'https://dashboard.midtrans.com/'
                        : 'https://dashboard.sandbox.midtrans.com/' }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="outing-btn refund-midtrans-btn"
                >
                    <i class="fas fa-arrow-up-right-from-square"></i>
                    Buka Dashboard Midtrans
                </a>

                <form
                    method="POST"
                    action="{{ route(
                        'admin.reservasi-outing.refund.konfirmasi',
                        $reservasi->id_reservasi
                    ) }}"
                    class="outing-refund-form"
                >
                    @csrf

                    <label>Nominal Refund (Rp)</label>

                    <input
                        class="outing-input"
                        type="number"
                        name="nominal_refund"
                        min="1"
                        max="{{ $reservasi->total_dibayar }}"
                        value="{{ old('nominal_refund', $reservasi->total_dibayar) }}"
                        required
                    >

                    <label>Order ID Midtrans</label>

                    <input
                        class="outing-input"
                        type="text"
                        value="{{ $pesanan->kode_pesanan }}"
                        readonly
                    >


                    @include('Admin.components.calendar', [
                        'calendarName' => 'tanggal_refund',
                        'calendarLabel' => 'Tanggal Pengembalian Dana',
                        'calendarPlaceholder' => 'Pilih tanggal refund',
                        'calendarRequired' => true,
                        'calendarValue' => old(
                            'tanggal_refund',
                            now('Asia/Jakarta')->toDateString()
                        ),
                        'minimumDate' => $pesanan->refund_diajukan_pada?->toDateString(),
                        'maximumDate' => now('Asia/Jakarta')->toDateString(),
                        'calendarHint' => 'Pilih tanggal pengembalian dana yang telah berhasil dilakukan.',
                    ])

                    <label class="outing-refund-check">
                        <input
                            type="checkbox"
                            name="konfirmasi_refund"
                            value="1"
                            required
                        >
                        <span>
                            Saya memastikan pengembalian dana
                            telah berhasil dilakukan melalui Midtrans.
                        </span>
                    </label>

                    <button type="submit" class="outing-btn">
                        <i class="fas fa-circle-check"></i>
                        Konfirmasi Refund Berhasil
                    </button>

                </form>

                <form
                    method="POST"
                    action="{{ route(
                        'admin.reservasi-outing.refund.batalkan',
                        $reservasi->id_reservasi
                    ) }}"
                    class="outing-refund-form refund-cancel-form"
                >
                    @csrf

                    <label class="outing-refund-check">
                        <input
                            type="checkbox"
                            name="konfirmasi_pembatalan"
                            value="1"
                            required
                        >
                        <span>
                            Saya memastikan tidak ada dana yang
                            telah dikembalikan atau refund yang
                            masih diproses oleh Midtrans.
                        </span>
                    </label>

                    <button
                        type="submit"
                        class="outing-btn btn-danger"
                    >
                        <i class="fas fa-xmark"></i>
                        Batalkan Pengajuan Refund
                    </button>

                </form>

            @elseif($bisaRefund)

                <div class="info-row">
                    <span class="info-label">Skema Pembayaran</span>
                    <strong>{{ $reservasi->skema_pembayaran }}</strong>
                </div>

                <div class="info-row">
                    <span class="info-label">Total Pembayaran</span>
                    <strong style="color:#e2c997;">
                        {{ $rupiah($reservasi->total_dibayar) }}
                    </strong>
                </div>

                <p class="muted">
                    Pengajuan refund dilakukan setelah Admin
                    menyetujui permintaan pelanggan melalui WhatsApp.
                    Nominal pengembalian tidak boleh melebihi
                    dana yang telah dibayarkan.
                </p>

                <form
                    method="POST"
                    action="{{ route(
                        'admin.reservasi-outing.refund.ajukan',
                        $reservasi->id_reservasi
                    ) }}"
                    class="outing-refund-form"
                >
                    @csrf

                    <label>Alasan Pengajuan Refund</label>

                    <textarea
                        class="outing-input"
                        name="alasan_refund"
                        minlength="5"
                        maxlength="1000"
                        placeholder="Masukkan alasan pengajuan refund..."
                        required
                    >{{ old('alasan_refund') }}</textarea>

                    <label class="outing-refund-check">
                        <input
                            type="checkbox"
                            name="konfirmasi_pengajuan"
                            value="1"
                            required
                        >
                        <span>
                            Saya telah menyetujui pengajuan refund
                            pelanggan melalui WhatsApp.
                        </span>
                    </label>

                    <button type="submit" class="outing-btn">
                        <i class="fas fa-rotate-left"></i>
                        Ajukan Refund
                    </button>

                </form>

            @elseif($bisaBatal)

                <div class="alert alert-warning">
                    Belum ada pembayaran yang diterima.
                    Reservasi dapat dibatalkan tanpa refund.
                </div>

                <form
                    method="POST"
                    action="{{ route(
                        'admin.reservasi-outing.batal',
                        $reservasi->id_reservasi
                    ) }}"
                    class="outing-refund-form"
                >
                    @csrf

                    <label>Alasan Pembatalan</label>

                    <textarea
                        class="outing-input"
                        name="alasan"
                        minlength="5"
                        maxlength="500"
                        placeholder="Masukkan alasan pembatalan..."
                        required
                    >{{ old('alasan') }}</textarea>

                    <label class="outing-refund-check">
                        <input type="checkbox" required>
                        <span>
                            Saya memastikan reservasi ini akan
                            dibatalkan sesuai kesepakatan pelanggan.
                        </span>
                    </label>

                    <button
                        type="submit"
                        class="outing-btn btn-danger"
                    >
                        <i class="fas fa-ban"></i>
                        Batalkan Kunjungan
                    </button>

                </form>

            @else

                <div class="alert alert-warning">

                    @if(
                        $pesanan->metode_pembayaran === 'QRIS'
                        && $reservasi->total_dibayar === 0
                    )

                        Pembayaran QRIS belum tercatat.

                        Periksa status transaksi melalui Dashboard Midtrans
                        sebelum melakukan pembatalan atau pengajuan refund.

                    @else

                        Reservasi belum memenuhi syarat refund.
                        Periksa status reservasi dan pembayaran.

                    @endif

                </div>

            @endif

        </div>
    @endif
    
    </div>

</main>

<div
    class="outing-confirm-modal"
    id="outingConfirmModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="outingConfirmTitle"
    aria-hidden="true"
>
    <div class="outing-confirm-box">

        <div class="outing-confirm-icon">
            <i class="fas fa-circle-question"></i>
        </div>

        <h3 id="outingConfirmTitle">
            Konfirmasi Tindakan
        </h3>

        <p id="outingConfirmMessage"></p>

        <div class="outing-confirm-actions">

            <button
                type="button"
                class="outing-confirm-cancel"
                id="outingConfirmCancel"
            >
                Batal
            </button>

            <button
                type="button"
                class="outing-confirm-submit"
                id="outingConfirmSubmit"
            >
                Ya, Lanjutkan
            </button>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('outingConfirmModal');
    const message = document.getElementById('outingConfirmMessage');
    const cancel = document.getElementById('outingConfirmCancel');
    const submit = document.getElementById('outingConfirmSubmit');

    let activeForm = null;
    let activeSubmitter = null;
    let previousFocus = null;

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        activeForm = null;
        activeSubmitter = null;

        if (previousFocus) {
            previousFocus.focus();
        }
    }

    document.querySelectorAll('.outing-main form').forEach(function (form) {

        // Mengalihkan konfirmasi browser lama ke modal website.
        const oldConfirm = form.getAttribute('onsubmit');

        if (oldConfirm) {
            const match = oldConfirm.match(
                /^\s*return\s+confirm\((['"])(.*?)\1\)\s*;?\s*$/
            );

            if (match) {
                form.dataset.confirm = match[2];
                form.removeAttribute('onsubmit');
            }
        }

        if (!form.dataset.confirm) {
            return;
        }

        form.addEventListener('submit', function (event) {

            if (form.dataset.confirmed === '1') {
                delete form.dataset.confirmed;
                return;
            }

            event.preventDefault();

            activeForm = form;
            activeSubmitter = event.submitter;
            previousFocus = document.activeElement;

            message.textContent = form.dataset.confirm;

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');

            cancel.focus();

        });

    });

    cancel.addEventListener('click', closeModal);

    submit.addEventListener('click', function () {

        if (!activeForm) {
            return;
        }

        const form = activeForm;
        const submitter = activeSubmitter;

        closeModal();

        if (!form.reportValidity()) {
            return;
        }

        form.dataset.confirmed = '1';

        if (submitter) {
            form.requestSubmit(submitter);
        } else {
            form.requestSubmit();
        }

    });

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            closeModal();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (!modal.classList.contains('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeModal();
        }

        if (event.key === 'Tab') {
            event.preventDefault();

            if (document.activeElement === cancel) {
                submit.focus();
            } else {
                cancel.focus();
            }
        }

    });

    // Pengaturan input referensi pelunasan QRIS.
    const metode = document.getElementById('metode_pelunasan');
    const referensi = document.getElementById('referensi-pelunasan');
    const bukti = document.getElementById('bukti_pelunasan');

    if (metode && referensi && bukti) {

        function updateMetode() {

            const qris = metode.value === 'QRIS';

            referensi.hidden = !qris;
            bukti.required = qris;

            if (!qris) {
                bukti.value = '';
            }

        }

        metode.addEventListener('change', updateMetode);

        updateMetode();

    }

});
</script>

</body>
</html>