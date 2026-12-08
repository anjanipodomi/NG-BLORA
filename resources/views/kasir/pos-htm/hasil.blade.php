<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pembayaran HTM - Noyo Gimbal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --gold: #e2c997;
            --text: #f8f4ed;
            --muted: #a89988;
            --card: #121212;
            --border: rgba(226,201,151,.16);
            --green: #9bc9a7;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            background: #0a0a0a;
            color: var(--text);
            font: 14px/1.65 'Inter', sans-serif;
        }
        .brand {
            max-width: 880px;
            margin: 0 auto 32px;
            text-align: center;
            color: var(--gold);
            font: 700 24px 'Playfair Display', serif;
        }
        .panel { width: 92%; max-width: 880px; margin: auto; }
        .success-heading { text-align: center; margin-bottom: 28px; }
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
        .status { margin: 0 auto 20px; color: var(--muted); }
        .status.success { color: var(--green); }
        .reservation-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,.2);
        }
        .card-eyebrow, h2 {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
        }
        .card-eyebrow { margin-bottom: 18px; }
        h2 { margin: 22px 0 12px; }
        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid var(--border);
        }
        .row > span { color: var(--muted); min-width: 0; overflow-wrap: anywhere; }
        .row strong { font-weight: 600; text-align: right; min-width: 0; overflow-wrap: anywhere; }
        .row:last-child { border-bottom: 0; }
        .row .total { color: var(--gold); font-size: 29px; font-weight: 700; }
        .actions {
            display: flex;
            justify-content: center;
            align-items: stretch;
            flex-wrap: wrap;
            gap: 12px;
        }
        .actions form { margin: 0; display: flex; }
        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 50px;
            padding: 14px 22px;
            border: 1px solid transparent;
            border-radius: 11px;
            background: var(--gold);
            color: #0a0a0a;
            font: 600 14px 'Inter', sans-serif;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }
        .btn:hover { background: #d4b384; transform: translateY(-2px); }
        .secondary { background: transparent; color: var(--gold); border-color: rgba(226,201,151,.3); }
        .secondary:hover { background: rgba(226,201,151,.06); }
        .alert { padding: 14px 18px; margin: 15px 0; border: 1px solid var(--border); border-radius: 12px; color: var(--gold); }
        .alert.paid { color: var(--green); }
        @media (max-width: 550px) {
            body { padding: 25px 12px; }
            .panel { width: 100%; }
            .reservation-card { padding: 20px; border-radius: 16px; }
            .row { font-size: 13px; }
            .row .total { font-size: 23px; }
            .actions { flex-direction: column; }
            .actions .btn, .actions form { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="brand">Noyo Gimbal</div>
    <main class="panel">
        @php
            $dibayar = $pesanan->status === 'Selesai';
            $receipt = session('cash_receipt', []);
        @endphp

        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert paid">{{ session('success') }}</div>
        @endif

        <section class="success-heading">
            <div class="success-icon {{ !$dibayar ? 'pending' : '' }}" aria-hidden="true">
                {{ $dibayar ? '✓' : '…' }}
            </div>
            <h1>{{ $dibayar ? 'Pembayaran Berhasil' : 'Status Pembayaran' }}</h1>
            <div class="status {{ $dibayar ? 'success' : '' }}">
                {{ $dibayar
                    ? ($pesanan->metode_pembayaran === 'Cash'
                        ? 'Pembayaran Cash berhasil dikonfirmasi.'
                        : 'QRIS telah dikonfirmasi oleh Midtrans.')
                    : $pesanan->status }}
            </div>
        </section>

        <section class="reservation-card">
            <div class="card-eyebrow">Ringkasan Pesanan</div>
            <div class="row">
                <span>Kode Transaksi</span>
                <strong>{{ $pesanan->kode_pesanan }}</strong>
            </div>
            <div class="row">
                <span>Metode Pembayaran</span>
                <strong>{{ $pesanan->metode_pembayaran === 'Cash' ? 'Cash (Tunai)' : $pesanan->metode_pembayaran }}</strong>
            </div>
            <h2>Rincian Pembelian</h2>
            @foreach($pesanan->details as $detail)
                <div class="row">
                    <span>{{ $detail->tiketWahana?->nama_wahana ?? 'HTM' }} × {{ $detail->qty }}</span>
                    <strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                </div>
            @endforeach
            <div class="row">
                <span>Jumlah Orang</span>
                <strong>{{ $pesanan->details->sum('qty') }}</strong>
            </div>
            <div class="row">
                <strong>Total</strong>
                <strong class="total">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
            </div>
            @if($dibayar && $pesanan->metode_pembayaran === 'Cash' && ($receipt['kode_pesanan'] ?? null) === $pesanan->kode_pesanan)
                <div class="row">
                    <span>Uang Diterima</span>
                    <strong>Rp {{ number_format($receipt['uang_diterima'], 0, ',', '.') }}</strong>
                </div>
                <div class="row">
                    <span>Kembalian</span>
                    <strong>Rp {{ number_format($receipt['kembalian'], 0, ',', '.') }}</strong>
                </div>
            @endif
        </section>

        <div class="actions">
            @if($dibayar)
                <a class="btn" target="_blank" rel="noopener" href="{{ route('kasir.htm.pos.karcis', $pesanan->kode_pesanan) }}">
                    <i class="fas fa-print" aria-hidden="true"></i>
                    Cetak {{ $pesanan->details->sum('qty') }} Karcis
                </a>
            @elseif($pesanan->metode_pembayaran === 'QRIS')
                <form method="POST" action="{{ route('kasir.htm.pos.cek-pembayaran', $pesanan->kode_pesanan) }}">
                    @csrf
                    <button class="btn" type="submit">Cek Pembayaran</button>
                </form>
            @endif
            <a class="btn secondary" href="{{ route('kasir.htm.pos') }}">Kembali ke Katalog</a>
            <a class="btn secondary" href="{{ route('kasir.htm.pos.riwayat') }}">Riwayat Transaksi</a>
        </div>
    </main>
</body>
</html>
