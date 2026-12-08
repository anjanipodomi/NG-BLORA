
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Cash - Noyo Gimbal</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            background: #0a0a0a;
            color: #f8f4ed;
            font-family: Inter, Arial, sans-serif;
        }
        .brand {
            font: 700 22px 'Playfair Display', serif;
            max-width: 550px;
            margin: 0 auto 22px;
            color: #e2c997;
        }
        .panel {
            max-width: 550px;
            margin: auto;
            padding: 28px;
            background: #151515;
            border: 1px solid rgba(226,201,151,.2);
            border-radius: 18px;
        }
        h1, h2 {
            font-family: 'Playfair Display', Georgia, serif;
        }
        h1 { font-size: 27px; margin: 0 0 8px; }
        h2 { font-size: 19px; margin-top: 25px; }
        .muted { color: #a89988; font-size: 13px; }
        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
            font-size: 13px;
        }
        .row strong { text-align: right; }
        .total {
            font-size: 27px;
            color: #e2c997;
            font-weight: 700;
        }
        label {
            display: block;
            margin: 22px 0 8px;
            font-size: 13px;
        }
        input {
            display: block;
            width: 100%;
            padding: 14px;
            background: #1a1a1a;
            color: #f8f4ed;
            border: 1px solid rgba(226,201,151,.3);
            border-radius: 10px;
            font: inherit;
            outline: none;
        }
        input:focus { border-color: #e2c997; }
        .change {
            margin-top: 16px;
            padding: 20px;
            border-radius: 10px;
            background: #1a1a1a;
            text-align: center;
            font-size: 13px;
        }
        .change strong {
            display: block;
            margin-top: 8px;
            color: #e2c997;
            font-size: 26px;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            margin-top: 15px;
            border: 0;
            border-radius: 10px;
            background: #e2c997;
            color: #0a0a0a;
            text-align: center;
            text-decoration: none;
            font: 700 13px Inter, sans-serif;
            cursor: pointer;
        }
        .btn:disabled { opacity: .45; cursor: not-allowed; }
        .secondary {
            background: transparent;
            color: #e2c997;
            border: 1px solid rgba(226,201,151,.3);
        }
        .alert {
            padding: 13px;
            border: 1px solid rgba(226,201,151,.3);
            border-radius: 9px;
            margin: 15px 0;
            color: #e2c997;
            font-size: 13px;
        }
        .paid { color: #8fc99a; border-color: #8fc99a; }
        .hint { margin-top: 10px; font-size: 12px; color: #a89988; }
        @media(max-width: 600px) {
            .panel { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="brand">Noyo Gimbal</div>

<main class="panel">
    @php
        $sudahDibayar = in_array(
            $pesanan->status,
            ['Lunas', 'Menunggu Pengambilan', 'Selesai'],
            true
        );
    @endphp

    @if(!$sudahDibayar && $pesanan->status === 'Menunggu Pembayaran')

        <h1>Pembayaran Cash</h1>
        <p class="muted">
            Terima uang dari pelanggan, lalu konfirmasi pembayaran.
        </p>

        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <div class="row">
            <span>Pelanggan</span>
            <strong>{{ $pesanan->nama_pelanggan }}</strong>
        </div>

        <div class="row">
            <strong>Total Belanja</strong>
            <span class="total">
                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </span>
        </div>

        <form method="POST"
              action="{{ route('kasir.menu.pos.cash.konfirmasi',
                  $pesanan->kode_pesanan) }}">
            @csrf

            <label for="uang_diterima">Uang Diterima (Rp)</label>

            <input
                type="text"
                inputmode="numeric"
                id="uang_diterima"
                name="uang_diterima"
                placeholder="Contoh: 50.000"
                value="{{ old('uang_diterima') }}"
                autocomplete="off"
                required>

            <div class="change">
                Kembalian
                <strong id="kembalian">Rp 0</strong>
                <div id="keterangan" class="hint">
                    Masukkan nominal uang diterima.
                </div>
            </div>

            <button class="btn" id="tombolKonfirmasi"
                    type="submit" disabled>
                Konfirmasi Pembayaran Cash
            </button>
        </form>

        <a href="{{ route('kasir.menu.pos') }}"
           class="btn secondary">
            Kembali ke Katalog Menu
        </a>

    @else

        <h1>
            {{ $sudahDibayar
                ? 'Pembayaran Berhasil'
                : 'Status Transaksi' }}
        </h1>

        <div class="alert {{ $sudahDibayar ? 'paid' : '' }}">
            {{ $sudahDibayar
                ? 'Pembayaran Cash sudah dikonfirmasi kasir.'
                : $pesanan->status }}
        </div>

        <div class="row">
            <span class="muted">Kode Pesanan</span>
            <strong>{{ $pesanan->kode_pesanan }}</strong>
        </div>

        <div class="row">
            <span class="muted">Pelanggan</span>
            <strong>{{ $pesanan->nama_pelanggan }}</strong>
        </div>

        <div class="row">
            <span class="muted">Metode</span>
            <strong>Cash</strong>
        </div>

        <h2>Rincian Pembelian</h2>

        @foreach($pesanan->details as $detail)
            <div class="row">
                <span>
                    {{ $detail->menu?->nama_menu ?? 'Menu' }}
                    × {{ $detail->qty }}
                </span>
                <strong>
                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                </strong>
            </div>
        @endforeach

        <div class="row">
            <strong>Total</strong>
            <span class="total">
                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </span>
        </div>

        @if(session()->has('kembalian_cash'))
            <div class="change">
                Kembalian
                <strong>
                    Rp {{ number_format(session('kembalian_cash'), 0, ',', '.') }}
                </strong>
            </div>
        @endif

        <a href="{{ route('kasir.menu.pos') }}" class="btn">
            Kembali ke Katalog Menu
        </a>
    @endif
</main>

<script>
    const input = document.getElementById('uang_diterima');
    const output = document.getElementById('kembalian');
    const info = document.getElementById('keterangan');
    const tombol = document.getElementById('tombolKonfirmasi');
    const total = @json((int) $pesanan->total_harga);

    if (input && output && info && tombol) {
        function hitungKembalian() {
            const angka = input.value.replace(/\D/g, '');
            const uang = Number(angka) || 0;

            input.value = angka
                ? Number(angka).toLocaleString('id-ID')
                : '';

            tombol.disabled = uang < total;

            if (uang < total) {
                output.textContent = 'Rp 0';
                info.textContent = angka
                    ? 'Uang kurang Rp ' +
                        (total - uang).toLocaleString('id-ID')
                    : 'Masukkan nominal uang diterima.';
            } else {
                output.textContent = 'Rp ' +
                    (uang - total).toLocaleString('id-ID');
                info.textContent = 'Uang mencukupi untuk pembayaran.';
            }
        }

        input.addEventListener('input', hitungKembalian);
        hitungKembalian();
    }
</script>
</body>
</html>
