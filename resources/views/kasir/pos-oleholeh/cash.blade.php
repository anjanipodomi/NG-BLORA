
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Cash - Kasir Oleh-Oleh</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px 16px;
            background: #0a0a0a;
            color: #f8f4ed;
            font-family: Inter, sans-serif;
        }

        h1, h2, .brand {
            font-family: 'Playfair Display', Georgia, serif;
        }

        .brand {
            max-width: 550px;
            margin: 0 auto 22px;
            font-size: 22px;
            font-weight: 700;
            color: #e2c997;
        }

        .panel {
            max-width: 550px;
            margin: auto;
            padding: 28px;
            background: #151515;
            border: 1px solid rgba(226,201,151,.2);
            border-radius: 17px;
        }

        h1 { font-size: 27px; margin: 0 0 10px; }
        h2 { font-size: 19px; margin: 25px 0 10px; }

        .muted { color: #a89988; font-size: 13px; }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
            font-size: 13px;
        }

        .row strong { text-align: right; }

        .total {
            color: #e2c997;
            font-size: 25px;
            font-weight: 700;
        }

        label {
            display: block;
            margin: 24px 0 8px;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid rgba(226,201,151,.3);
            border-radius: 10px;
            background: #1a1a1a;
            color: #f8f4ed;
            font: inherit;
        }

        .change {
            padding: 18px;
            margin-top: 18px;
            border-radius: 10px;
            background: #1a1a1a;
            text-align: center;
            font-size: 13px;
        }

        .change strong {
            display: block;
            margin-top: 8px;
            font-size: 27px;
            color: #e2c997;
        }

        .btn {
            display: block;
            width: 100%;
            margin-top: 15px;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #e2c997;
            color: #0a0a0a;
            font: 700 13px Inter, sans-serif;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }

        .btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .secondary {
            background: transparent;
            color: #e2c997;
            border: 1px solid rgba(226,201,151,.3);
        }

        .alert {
            padding: 14px;
            margin: 18px 0;
            border: 1px solid rgba(226,201,151,.3);
            border-radius: 9px;
            color: #e2c997;
            font-size: 13px;
        }

        .paid {
            color: #8fc99a;
            border-color: rgba(143,201,154,.4);
        }

        .hint {
            margin-top: 10px;
            color: #a89988;
            font-size: 12px;
        }

        @media(max-width:600px) {
            .panel { padding: 20px; }
        }
    </style>
</head>
<body>
<div class="brand">Noyo Gimbal</div>

<main class="panel">
    @if($pesanan->status === 'Menunggu Pembayaran')

        <h1>Pembayaran Cash</h1>
        <p class="muted">
            Kasir Oleh-Oleh — Terima uang sebelum konfirmasi.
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
            <strong>Total Pembayaran</strong>
            <strong class="total">
                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </strong>
        </div>

        <form method="POST"
              action="{{ route('kasir.oleholeh.pos.cash.konfirmasi',
                  $pesanan->kode_pesanan) }}">
            @csrf

            <label for="uang_diterima">Uang Diterima (Rp)</label>
            <input
                type="text"
                inputmode="numeric"
                name="uang_diterima"
                id="uang_diterima"
                value="{{ old('uang_diterima') }}"
                placeholder="Contoh: 50.000"
                autocomplete="off"
                required>

            <div class="change">
                Kembalian
                <strong id="kembalian">Rp 0</strong>
                <div id="keterangan" class="hint">
                    Masukkan nominal uang.
                </div>
            </div>

            <button
                class="btn"
                type="submit"
                id="tombolKonfirmasi"
                disabled>
                Konfirmasi Pembayaran Cash
            </button>
        </form>

    @else

        @php
            $berhasil = in_array(
                $pesanan->status,
                ['Selesai', 'Lunas', 'Menunggu Pengambilan'],
                true
            );
        @endphp

        <h1>
            {{ $berhasil
                ? 'Pembayaran Berhasil'
                : 'Status Transaksi' }}
        </h1>

        <div class="alert {{ $berhasil ? 'paid' : '' }}">
            {{ $berhasil
                ? 'Pembayaran Cash berhasil dikonfirmasi.'
                : $pesanan->status }}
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
            <span>Metode</span>
            <strong>Cash</strong>
        </div>

        <h2>Rincian Pembelian</h2>

        @foreach($pesanan->detailPesanans as $detail)
            <div class="row">
                <span>
                    {{ $detail->olehOleh?->nama ?? 'Oleh-Oleh' }}
                    × {{ $detail->qty }}
                </span>

                <strong>
                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                </strong>
            </div>
        @endforeach

        <div class="row">
            <strong>Total</strong>
            <strong class="total">
                Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </strong>
        </div>

        @if(session()->has('kembalian_cash'))
            <div class="change">
                Kembalian
                <strong>
                    Rp {{ number_format(
                        session('kembalian_cash'), 0, ',', '.'
                    ) }}
                </strong>
            </div>
        @endif

    @endif

    <a href="{{ route('kasir.oleholeh.pos') }}"
       class="btn secondary">
        Kembali ke Katalog Oleh-Oleh
    </a>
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
                info.textContent = 'Uang mencukupi.';
            }
        }

        input.addEventListener('input', hitungKembalian);
        hitungKembalian();
    }
</script>
</body>
</html>
