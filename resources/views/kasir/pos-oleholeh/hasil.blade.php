
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil QRIS - Kasir Oleh-Oleh</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
    :root {
        --gold: #e2c997;
        --text: #f8f4ed;
        --muted: #a89988;
        --card: #121212;
        --border: rgba(226,201,151,.16);
        --green: #9bc9a7;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 32px 16px;
        background: #0a0a0a;
        color: var(--text);
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        line-height: 1.65;
    }

    .brand {
        max-width: 880px;
        margin: 0 auto 32px;
        text-align: center;
        color: var(--gold);
        font: 700 24px 'Playfair Display', serif;
    }

    .panel {
        width: 92%;
        max-width: 880px;
        margin: auto;
    }

    /* SUCCESS HEADING */

    .success-heading {
        text-align: center;
        margin-bottom: 28px;
    }

    .success-icon {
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

    .success-icon.pending {
        background: rgba(226,201,151,.08);
        border-color: rgba(226,201,151,.25);
        color: var(--gold);
    }

    h1 {
        font-family: 'Playfair Display', serif;
        color: var(--gold);
        font-size: clamp(28px,4vw,38px);
        line-height: 1.3;
        margin: 0 0 14px;
    }

    .status {
        max-width: 650px;
        margin: 0 auto 20px;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .success,
    .paid {
        color: var(--green);
    }

    /* RINGKASAN PESANAN */

    .reservation-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 15px 50px rgba(0,0,0,.2);
    }

    .card-eyebrow {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--muted);
        margin-bottom: 18px;
    }

    h2 {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--muted);
        margin: 22px 0 12px;
    }

    .row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
        font-size: 14px;
    }

    .row > span {
        color: var(--muted);
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .row strong {
        color: var(--text);
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .row:last-child {
        border-bottom: 0;
    }

    .row .total {
        color: var(--gold);
        font-size: 29px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* TOMBOL */

    .btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 16px;
        margin: 0 0 12px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: var(--gold);
        color: #0a0a0a;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn:hover {
        background: #d4b384;
        transform: translateY(-2px);
    }

    .secondary {
        background: transparent;
        color: var(--gold);
        border: 1px solid rgba(226,201,151,.3);
    }

    .secondary:hover {
        background: rgba(226,201,151,.06);
    }

    .alert {
        padding: 14px 18px;
        margin: 15px 0;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: rgba(226,201,151,.05);
        color: var(--gold);
        font-size: 13px;
        line-height: 1.7;
    }

    .alert.paid {
        color: var(--green);
        border-color: rgba(155,201,167,.25);
    }

    @media (max-width: 550px) {
        body {
            padding: 25px 12px;
        }

        .panel {
            width: 100%;
        }

        .reservation-card {
            padding: 20px;
            border-radius: 16px;
        }

        .row {
            font-size: 13px;
        }

        .row .total {
            font-size: 23px;
        }
    }
</style>
</head>
<body>
<div class="brand">Noyo Gimbal</div>

<main class="panel">

    @php
        $dibayar = in_array(
            $pesanan->status,
            ['Selesai', 'Lunas', 'Menunggu Pengambilan'],
            true
        );

        $isCash = $pesanan->metode_pembayaran === 'Cash';

        $cashReceipt = session('cash_receipt', []);

        $cashReceiptValid = $isCash
            && $dibayar
            && is_array($cashReceipt)
            && ($cashReceipt['kode_pesanan'] ?? null)
                === $pesanan->kode_pesanan;

        $uangDiterima = $cashReceiptValid
            ? (int) ($cashReceipt['uang_diterima'] ?? 0)
            : null;

        $kembalian = $cashReceiptValid
            ? (int) ($cashReceipt['kembalian'] ?? 0)
            : null;
    @endphp

    <section class="success-heading">

        <div class="success-icon {{ !$dibayar ? 'pending' : '' }}"
            aria-hidden="true">
            {{ $dibayar ? '✓' : '…' }}
        </div>

        <h1>
            {{ $dibayar ? 'Pembayaran Berhasil' : 'Status Pembayaran' }}
        </h1>

        <div class="status {{ $dibayar ? 'paid' : '' }}">
            @if($dibayar)
                {{ $isCash
                    ? 'Pembayaran Cash berhasil dikonfirmasi.'
                    : 'Pembayaran QRIS sudah terverifikasi.' }}
            @else
                {{ $pesanan->status }}
            @endif
        </div>

    </section>

    @if(session('success'))
        <div class="alert paid">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    <section class="reservation-card">

    <div class="card-eyebrow">
        Ringkasan Pesanan
    </div>

    <div class="row">
        <span>Kode Transaksi</span>
        <strong>{{ $pesanan->kode_pesanan }}</strong>
    </div>

    <div class="row">
        <span>Pelanggan</span>
        <strong>{{ $pesanan->nama_pelanggan }}</strong>
    </div>

    <div class="row">
        <span>Metode Pembayaran</span>
        <strong>{{ $isCash ? 'Cash (Tunai)' : 'QRIS' }}</strong>
    </div>

    <h2>Rincian Pembelian</h2>

    @foreach($pesanan->detailPesanans as $detail)
        <div class="row">
            <span>
                {{ $detail->olehOleh?->nama ?? 'Oleh-Oleh' }}
                × {{ $detail->qty }}
            </span>
            <strong>
                Rp {{ number_format(
                    $detail->subtotal, 0, ',', '.'
                ) }}
            </strong>
        </div>
    @endforeach

    <div class="row">
        <strong>Total</strong>
        <strong class="total">
            Rp {{ number_format(
                $pesanan->total_harga, 0, ',', '.'
            ) }}
        </strong>
    </div>


    @if($cashReceiptValid)
        <div class="row">
            <span>Uang Diterima</span>
            <strong>
                Rp {{ number_format($uangDiterima, 0, ',', '.') }}
            </strong>
        </div>

        <div class="row">
            <span>Kembalian</span>
            <strong class="total">
                Rp {{ number_format($kembalian, 0, ',', '.') }}
            </strong>
        </div>
    @endif

    </section>

    @if(
        !$isCash &&
        $pesanan->status === 'Menunggu Pembayaran'
    )
        <form method="POST"
              action="{{ route(
                  'kasir.oleholeh.pos.cek-pembayaran',
                  $pesanan->kode_pesanan
              ) }}">
            @csrf
            <button type="submit" class="btn">
                Periksa Status Pembayaran QRIS
            </button>
        </form>
    @endif

    <a href="{{ route('kasir.oleholeh.pos') }}"
       class="btn {{ $dibayar ? '' : 'secondary' }}">
        Kembali ke Katalog Oleh-Oleh
    </a>

    <a href="{{ route('kasir.oleholeh.pos.riwayat') }}"
       class="btn secondary">
        Riwayat Transaksi
    </a>
</main>
</body>
</html>
