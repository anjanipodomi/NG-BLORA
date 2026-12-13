@extends('public.layouts.app')

@section('title', 'Pesanan Berhasil - Noyo Gimbal')

@section('content')
@php
    $nomorWhatsAppNoyo = '6289516328034';

    $namaPelanggan = $pesanan->nama_pelanggan ?? '-';
    $noWa = $pesanan->no_wa ?? '-';
    $kodePesanan = $pesanan->kode_pesanan ?? '-';
    $metodePembayaran = $pesanan->metode_pembayaran ?? 'Cash';
    $statusPesanan = $pesanan->status ?? 'Menunggu Pembayaran';
    $totalHarga = (int) ($pesanan->total_harga ?? 0);
    $isQris = strtoupper(trim((string) $metodePembayaran)) === 'QRIS';
    $statusNormalized = mb_strtolower(trim((string) $statusPesanan));
    $statusPembayaran = mb_strtolower(trim((string) ($pesanan->status_pembayaran ?? '')));
    $isPaymentFailed = in_array($statusNormalized, ['pembayaran gagal', 'batal', 'dibatalkan', 'failed', 'cancelled', 'canceled'], true)
        || in_array($statusPembayaran, ['gagal', 'failed', 'expire', 'expired', 'cancel', 'cancelled', 'canceled'], true);
    $isPaid = !$isPaymentFailed && (
        in_array($statusPembayaran, ['berhasil', 'success', 'paid', 'settlement', 'capture', 'lunas'], true)
        || in_array($statusNormalized, ['menunggu pengambilan', 'diproses', 'selesai', 'lunas'], true)
    );

    $formatRupiah = function ($nominal) {
        return 'Rp ' . number_format((int) $nominal, 0, ',', '.');
    };

    $detailPesanan = $pesanan->details ?? collect();

    if (is_array($detailPesanan)) {
        $detailPesanan = collect($detailPesanan);
    } elseif (!$detailPesanan instanceof \Illuminate\Support\Collection && !$detailPesanan instanceof \Illuminate\Database\Eloquent\Collection) {
        $detailPesanan = collect();
    }

    $namaItem = function ($detail) {
        $detail = is_array($detail) ? (object) $detail : $detail;

        $menu = data_get($detail, 'menu');
        if ($menu) {
            return data_get($menu, 'nama') ?? data_get($menu, 'nama_menu') ?? 'Menu';
        }

        $tiket = data_get($detail, 'tiketWahana');
        if ($tiket) {
            return data_get($tiket, 'nama_wahana')
                ?? data_get($tiket, 'nama_tiket')
                ?? data_get($tiket, 'nama')
                ?? 'Tiket Wahana';
        }

        $olehOleh = data_get($detail, 'olehOleh');
        if ($olehOleh) {
            return data_get($olehOleh, 'nama')
                ?? data_get($olehOleh, 'nama_oleh_oleh')
                ?? 'Oleh-Oleh';
        }

        $paket = data_get($detail, 'paketBundling');
        if ($paket) {
            return data_get($paket, 'nama_paket')
                ?? data_get($paket, 'nama_paket_bundling')
                ?? 'Paket Outing';
        }

        return data_get($detail, 'nama_produk') ?? data_get($detail, 'nama') ?? 'Produk';
    };

    $jenisItem = function ($detail) {
        if (data_get($detail, 'menu')) return 'Menu';
        if (data_get($detail, 'tiketWahana')) {
            return data_get($detail, 'tiketWahana.kategori') === 'HTM'
                ? 'Tiket Masuk (HTM)'
                : 'Tiket Wahana';
        }
        if (data_get($detail, 'olehOleh')) return 'Oleh-Oleh';
        if (data_get($detail, 'paketBundling')) return 'Paket Outing';
        return 'Produk';
    };

    $pesanWa = "Halo Admin Noyo Gimbal 👋\n\n";

    if ($isQris && $isPaid) {
        $pesanWa .= "*KONFIRMASI PESANAN ONLINE*\n";
    } elseif ($isQris) {
        $pesanWa .= "*PENGECEKAN PEMBAYARAN QRIS*\n";
    } else {
        $pesanWa .= "*KONFIRMASI PESANAN CASH*\n";
    }

    $pesanWa .= "────────────────────\n\n";

    $pesanWa .= "*Informasi Pelanggan*\n";
    $pesanWa .= "Nama: {$namaPelanggan}\n";
    $pesanWa .= "No. WhatsApp: {$noWa}\n\n";

    $pesanWa .= "Kode Pesanan: {$kodePesanan}\n\n";
    $pesanWa .= "*Detail Pesanan*\n";

    foreach ($detailPesanan as $index => $detail) {
        $nama = $namaItem($detail);
        $qty = (int) ($detail->qty ?? 1);
        $subtotal = $formatRupiah($detail->subtotal ?? 0);

        $pesanWa .= ($index + 1) . ". {$nama}\n";
        $pesanWa .= "   Jumlah: {$qty}\n";
        $pesanWa .= "   Subtotal: {$subtotal}\n";

        if ($detail->id_tiket_wahana && $detail->tanggal_kunjungan) {
            $tanggal = \Carbon\Carbon::parse(
                $detail->tanggal_kunjungan
            )->format('d/m/Y');

            $pesanWa .= "   Tanggal kunjungan: {$tanggal}\n";
        }

        $pesanWa .= "\n";
    }

    $pesanWa .= "────────────────────\n";
    $pesanWa .= "*Total: {$formatRupiah($totalHarga)}*\n";
    $pesanWa .= "Metode pembayaran: {$metodePembayaran}\n";

    $statusWa = $isPaymentFailed
        ? $statusPesanan
        : ($isPaid ? 'Pembayaran Berhasil' : 'Menunggu Pembayaran');

    $pesanWa .= "Status: {$statusWa}\n\n";

    if ($isQris && $isPaid) {
        $pesanWa .= "Saya sudah melakukan pembayaran dan ingin mengonfirmasi pesanan saya kepada Admin Noyo Gimbal.\n\n";
    } elseif ($isQris) {
        $pesanWa .= "Mohon bantuan untuk memeriksa status pembayaran pesanan saya.\n\n";
    } else {
        $pesanWa .= "Saya ingin mengonfirmasi pesanan dengan pembayaran tunai.\n\n";
    }

    $pesanWa .= "Terima kasih. 🙏";

    $nomorWhatsAppNoyo = preg_replace('/\D+/', '', $nomorWhatsAppNoyo);
    $whatsappUrl = 'https://wa.me/' . $nomorWhatsAppNoyo
        . '?text=' . rawurlencode($pesanWa);

    if ($isQris && $isPaid) {

        $pageTitle = 'Pembayaran Berhasil';

        $pageDescription = 'Terima kasih telah melakukan pemesanan di Noyo Gimbal. Silakan konfirmasi pesanan melalui WhatsApp Admin untuk informasi kunjungan selanjutnya.';

    } elseif ($isQris && $isPaymentFailed) {

        $pageTitle = 'Status Pembayaran Perlu Diperiksa';

        $pageDescription = 'Pesanan tercatat, tetapi status pembayaran QRIS belum berhasil. Hubungi admin untuk memeriksa transaksi sebelum mencoba membayar kembali.';

    } elseif ($isQris) {

        $pageTitle = 'Pesanan Berhasil Dibuat';

        $pageDescription = 'Pesanan kamu sudah dibuat. Status pembayaran QRIS masih menunggu konfirmasi dari Midtrans. Jangan melakukan pembayaran ulang sebelum status transaksi dipastikan.';

    } elseif ($isPaymentFailed) {

        $pageTitle = 'Pesanan Tidak Aktif';

        $pageDescription = 'Pesanan ini berstatus dibatalkan atau pembayaran gagal. Hubungi admin apabila membutuhkan bantuan.';

    } else {

        $pageTitle = 'Pesanan Berhasil Dibuat';

        $pageDescription = 'Pesanan kamu sudah berhasil dibuat. Silakan datang ke Noyo Gimbal dan lakukan pembayaran tunai kepada kasir. Sampaikan nama pelanggan atau nomor WhatsApp yang digunakan saat pemesanan.';

    }
@endphp

<style>
.htm-success .success-container {
            width: 92%;
            max-width: 880px;
            margin: 32px auto;
        }

        .htm-success .success-heading {
            text-align: center;
            margin-bottom: 20px;
        }

        .htm-success .success-icon {
            width: 54px;
            height: 54px;
            margin: 0 auto 22px;
            display: grid;
            place-items: center;
            background: rgba(155,201,167,.08);
            border: 1px solid rgba(155,201,167,.25);
            border-radius: 50%;
            color: var(--green);
            font-size: 25px;
            box-shadow: 0 0 35px rgba(155,201,167,.06);
        }

        .htm-success .success-heading h1 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-size: clamp(28px, 5vw, 40px);
            line-height: 1.3;
            margin: 0 0 14px;
        }

        .htm-success .success-heading p {
            max-width: 520px;
            margin: 0 auto 20px;
            color: var(--muted);
        }

        .htm-success .status-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gold);
            background: rgba(226,201,151,.08);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .htm-success .reservation-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,.2);
        }

        .htm-success .card-eyebrow {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .htm-success .school-heading {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .htm-success .school-icon {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: rgba(226,201,151,.07);
            color: var(--gold);
            border-radius: 12px;
            font-size: 22px;
        }

        .htm-success .school-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            line-height: 1.4;
            color: var(--gold);
            margin: 0 0 4px;
            overflow-wrap: anywhere;
        }

        .htm-success .school-heading p {
            color: var(--muted);
            margin: 0;
            font-size: 13px;
        }

        .htm-success .card-divider {
            border: 0;
            border-top: 1px solid var(--border);
            margin: 16px 0;
        }

        .htm-success .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 16px 20px;
        }

        .htm-success .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .htm-success .detail-item > i {
            width: 20px;
            color: var(--gold);
            font-size: 16px;
            margin-top: 5px;
            flex-shrink: 0;
        }

        .htm-success .detail-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .htm-success .detail-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .htm-success .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .htm-success .price-label {
            color: var(--muted);
            font-size: 13px;
        }

        .htm-success .price-caption {
            color: var(--muted);
            font-size: 11px;
        }

        .htm-success .price-value {
            font-size: 29px;
            color: var(--gold);
            font-weight: 700;
            white-space: nowrap;
        }

        .htm-success .next-title {
            font-size: 17px;
            color: var(--gold);
            margin: 0 0 20px;
        }

        .htm-success .next-step {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 20px;
        }

        .htm-success .next-step:last-child {
            margin-bottom: 0;
        }

        .htm-success .step-number {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: rgba(226,201,151,.06);
            color: var(--gold);
            font-weight: 600;
        }

        .htm-success .step-text strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .htm-success .step-text p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .htm-success .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
            margin-bottom: 12px;
        }

        .htm-success .btn-whatsapp {
            color: #ffffff;
            background: #168b49;
        }

        .htm-success .btn-whatsapp:hover {
            background: #11763d;
            transform: translateY(-2px);
        }

        .htm-success .btn-whatsapp i {
            font-size: 21px;
        }

        .htm-success .btn-back {
            color: var(--gold);
            border: 1px solid rgba(226,201,151,.3);
            background: transparent;
        }

        .htm-success .btn-back:hover {
            background: rgba(226,201,151,.06);
        }

        .htm-success .payment-note {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
            margin: 20px 0;
        }

        .htm-success .payment-note i {
            margin-top: 4px;
        }

        .htm-success .success-footer {
            border-top: 1px solid var(--border);
            padding: 25px 15px;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            letter-spacing: .5px;
        }

        @media (max-width: 550px) {
            .htm-success .success-container {
                margin: 30px auto;
            }

            .htm-success .reservation-card {
                padding: 20px;
                border-radius: 16px;
            }

            .htm-success .detail-grid {
                gap: 22px 12px;
            }

            .htm-success .detail-item {
                gap: 8px;
            }

            .htm-success .detail-value {
                font-size: 12px;
            }

            .htm-success .school-heading h2 {
                font-size: 20px;
            }

            .htm-success .price-value {
                font-size: 23px;
            }

            .htm-success .school-icon {
                width: 44px;
                height: 44px;
            }
        }
    
.htm-success { --gold:#e2c997; --text:#f8f4ed; --muted:#a89988; --card:#121212; --border:rgba(226,201,151,.16); --green:#9bc9a7; color:var(--text); padding:90px 16px 24px; background:#0a0a0a; }
.htm-success .btn-whatsapp { text-align:center; color:white; }
.htm-success .success-heading h1 { font-size:clamp(28px,4vw,38px); }
.htm-success .success-heading p { max-width:650px; font-size:14px; }
@media(max-width:700px){ .htm-success .detail-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:400px){ .htm-success .detail-grid { grid-template-columns:1fr; } }

.htm-success .ticket-row {display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:12px 20px;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);}
.htm-success .ticket-row:last-child {border-bottom:0;}
.htm-success .ticket-meta {color:var(--muted);font-size:12px;}
.htm-success .ticket-subtotal {color:var(--gold);font-weight:700;text-align:right;}
.htm-success .success-icon.warning {color:#dfa69e;border-color:#dfa69e;background:rgba(217,130,118,.06);}
@media(max-width:550px){.htm-success .ticket-row{grid-template-columns:minmax(0,1fr) auto;gap:6px 12px;}.htm-success .ticket-subtotal{grid-column:2;grid-row:1 / span 2;}}
@media (max-width: 768px) {
    .htm-success {
        padding-top: 80px;
    }
}
</style>
<div class="htm-success">
<main class="success-container">
    <section class="success-heading">
        <div class="success-icon {{ $isPaymentFailed ? 'warning' : '' }}" aria-hidden="true">{{ $isPaymentFailed ? '!' : ($isPaid || !$isQris ? '✓' : '…') }}</div>
        <h1>{{ $pageTitle }}</h1>
        <p>{{ $pageDescription }}</p>
    </section>
    <section class="reservation-card">
        <div class="card-eyebrow">Ringkasan Pesanan</div>
        <div class="school-heading">
            <div class="school-icon"><i class="fas fa-ticket-alt"></i></div>
            <div><h2>{{ $namaPelanggan }}</h2><p>{{ $kodePesanan }}</p></div>
        </div>
        <hr class="card-divider">
        <div class="detail-grid">
            @foreach([
                ['fa-phone', 'Nomor WhatsApp', $noWa],
                ['fa-wallet', 'Metode Pembayaran', $metodePembayaran],
                ['fa-circle-info', 'Status Pembayaran', $statusWa],
            ] as $item)
                <div class="detail-item">
                    <i class="fas {{ $item[0] }}"></i>
                    <div><div class="detail-label">{{ $item[1] }}</div><div class="detail-value">{{ $item[2] }}</div></div>
                </div>
            @endforeach
        </div>
        <hr class="card-divider">
        <div class="card-eyebrow">Detail Pesanan</div>
        @forelse($detailPesanan as $detail)
            <div class="ticket-row">
                <div>
                    <div class="detail-value">{{ $namaItem($detail) }}</div>
                    <div class="ticket-meta">{{ $jenisItem($detail) }} · {{ $formatRupiah(data_get($detail, 'harga', 0)) }} / item</div>
                    @if(data_get($detail, 'id_tiket_wahana') && data_get($detail, 'tanggal_kunjungan'))
                        <div class="ticket-meta">Tanggal kunjungan: {{ \Carbon\Carbon::parse(data_get($detail, 'tanggal_kunjungan'))->format('d/m/Y') }}</div>
                    @endif
                </div>
                <div class="ticket-meta">x{{ (int) data_get($detail, 'qty', 1) }}</div>
                <div class="ticket-subtotal">{{ $formatRupiah(data_get($detail, 'subtotal', 0)) }}</div>
            </div>
        @empty
            <p>Tidak ada detail pesanan.</p>
        @endforelse
        <hr class="card-divider">
        <div class="price-row"><span class="price-label">Total Pesanan</span><strong class="price-value">{{ $formatRupiah($totalHarga) }}</strong></div>
    </section>
    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="action-btn btn-whatsapp">
        <span>{{ $isPaymentFailed || ($isQris && !$isPaid) ? 'Hubungi Admin via WhatsApp' : 'Konfirmasi Pesanan via WhatsApp' }}<br>+62 895-1632-8034</span>
    </a>
    @if($isQris && !$isPaid && !$isPaymentFailed)
        <a href="{{ route('pesanan.berhasil', ['kode' => $kodePesanan]) }}" class="action-btn btn-back">Cek Status Pembayaran</a>
    @endif
    <a href="{{ route('public.home') }}" class="action-btn btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Home</a>
    <div class="payment-note"><i class="fas fa-circle-info"></i><span>Pastikan menekan Kirim di WhatsApp agar Admin menerima detail pesanan.</span></div>
</main>
</div>
@endsection
