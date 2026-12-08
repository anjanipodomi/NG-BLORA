
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi Oleh-Oleh - Noyo Gimbal</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg: #0a0a0a;
            --panel: #151515;
            --soft: #1c1c1c;
            --gold: #e2c997;
            --cream: #f8f4ed;
            --muted: #a89988;
            --border: rgba(226,201,151,.18);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--cream);
            font-family: Inter, 'DM Sans', sans-serif;
        }

        a { text-decoration: none; }

        .topbar {
            padding: 19px 5%;
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            font: 700 22px 'Playfair Display', Georgia, serif;
        }

        .brand span { color: var(--gold); }

        .top-right {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .username {
            color: var(--muted);
            font-size: 12px;
        }

        .nav-dropdown { position: relative; }

        .nav-dropdown summary {
            cursor: pointer;
            color: var(--gold);
            font-size: 13px;
            font-weight: 600;
            list-style: none;
        }

        .nav-dropdown summary::-webkit-details-marker {
            display: none;
        }

        .dropdown-content {
            position: absolute;
            top: 32px;
            right: 0;
            min-width: 210px;
            padding: 9px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 11px;
            z-index: 10;
            box-shadow: 0 12px 30px rgba(0,0,0,.4);
        }

        .dropdown-content a,
        .dropdown-content button {
            display: block;
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: var(--cream);
            text-align: left;
            cursor: pointer;
            font: 500 12px Inter, sans-serif;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background: rgba(226,201,151,.1);
            color: var(--gold);
        }

        .page {
            width: 92%;
            max-width: 1180px;
            margin: 35px auto;
        }

        .heading {
            margin-bottom: 25px;
        }

        h1, h2 {
            font-family: 'Playfair Display', Georgia, serif;
        }

        h1 {
            font-size: 27px;
            margin: 0 0 8px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* =========================================
        RINGKASAN PENDAPATAN HARIAN
        ========================================= */

        .income-section {
            margin-bottom: 25px;
        }

        .income-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .income-header h2 {
            margin: 0;
            font-size: 19px;
            color: var(--cream);
        }

        .income-date {
            color: var(--muted);
            font-size: 12px;
        }

        .income-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .income-card {
            position: relative;
            padding: 22px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
        }

        .income-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            margin-bottom: 16px;
            border-radius: 11px;
            background: rgba(226,201,151,.09);
            color: var(--gold);
            font-size: 19px;
        }

        .income-label {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 10px;
        }

        .income-value {
            display: block;
            color: var(--gold);
            font-size: 25px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .income-description {
            display: block;
            margin-top: 10px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .income-card.total {
            background: linear-gradient(
                135deg,
                rgba(226,201,151,.10),
                var(--panel)
            );
            border-color: rgba(226,201,151,.35);
        }

        @media (max-width: 700px) {
            .income-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .income-card {
                padding: 18px;
            }

            .income-value {
                font-size: 23px;
            }
        }

        .panel {
            padding: 23px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 17px;
        }

        .filters {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        input, select {
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--soft);
            color: var(--cream);
            font: 13px Inter, sans-serif;
        }

        .search-input {
            flex: 1;
            min-width: 200px;
        }

        .btn {
            display: inline-block;
            padding: 12px 17px;
            background: var(--gold);
            color: #0a0a0a;
            border: 0;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--gold);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            text-align: left;
            padding: 15px 13px;
            color: var(--muted);
            font-weight: 600;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 17px 13px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            vertical-align: middle;
        }

        .code {
            font-weight: 700;
            color: var(--gold);
            white-space: nowrap;
        }

        .money {
            font-weight: 700;
            white-space: nowrap;
        }

        .badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            background: rgba(226,201,151,.12);
            color: var(--gold);
        }

        .badge.success {
            background: rgba(143,201,154,.1);
            color: #8fc99a;
        }

        .badge.danger {
            background: rgba(235,130,130,.1);
            color: #eb9292;
        }

        .detail-btn {
            color: var(--gold);
            font-size: 12px;
            cursor: pointer;
        }

        .detail-box {
            margin: 14px 0;
            padding: 18px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .detail-heading {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            font-size: 12px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .detail-row:last-child { border-bottom: none; }

        .detail-row strong { text-align: right; }

        .empty {
            padding: 45px 20px;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 22px;
            flex-wrap: wrap;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination a {
            padding: 9px 14px;
            border: 1px solid var(--border);
            color: var(--gold);
            border-radius: 8px;
        }

        .pagination .disabled {
            padding: 9px 14px;
            opacity: .4;
        }

        @media(max-width:700px) {
            .topbar { padding: 17px 4%; }
            .page { width: 94%; }
            .panel { padding: 15px; }
            .username { display: none; }
            .filters > * { width: 100%; }
        }

        /* =========================================
   RESPONSIVE RIWAYAT POS
   ========================================= */

@media (max-width: 1024px) {
    .revenue-grid,
    .income-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .revenue-card-total,
    .income-card.total {
        grid-column: 1 / -1;
    }

    .panel {
        min-width: 0;
    }

    .table-wrap {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table-wrap table {
        min-width: 760px;
    }
}

@media (max-width: 768px) {
    .topbar {
        padding: 14px 4%;
        gap: 10px;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .brand {
        font-size: 20px;
    }

    .username {
        display: none;
    }

    .nav-right,
    .top-right {
        gap: 10px;
    }

    .nav-dropdown summary {
        min-height: 44px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .dropdown-content {
        z-index: 110;
    }

    .page {
        width: 94%;
        margin: 24px auto;
    }

    h1 {
        font-size: 25px;
    }

    .panel {
        padding: 14px;
        border-radius: 14px;
    }

    .filters {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .filters input,
    .filters select {
        grid-column: 1 / -1;
        width: 100%;
        min-width: 0;
        font-size: 16px;
        min-height: 44px;
    }

    .filters .btn {
        width: 100%;
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-button,
    .detail-btn {
        padding: 12px 0;
    }

    .detail-box {
        overflow-wrap: anywhere;
    }

    .pagination {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .pagination-buttons,
    .pagination > div {
        flex-wrap: wrap;
        justify-content: center;
    }
}

@media (max-width: 600px) {
    .revenue-grid,
    .income-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
    }

    .revenue-card,
    .income-card {
        padding: 18px;
        min-width: 0;
    }

    .revenue-value,
    .income-value {
        font-size: 24px;
        overflow-wrap: anywhere;
    }

    .revenue-heading,
    .income-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .brand {
        font-size: 18px;
    }

    .panel {
        padding: 12px;
    }
}
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">Noyo <span>Gimbal</span></div>

    <div class="top-right">
        <span class="username">
            {{ $kasir?->nama ?? 'Kasir Oleh-Oleh' }}
        </span>

        <details class="nav-dropdown">
            <summary>
                ☰ Menu Fitur ▾
            </summary>

            <nav class="dropdown-content">
                <a href="{{ route('kasir.oleholeh.pos') }}">
                    Katalog Oleh-Oleh
                </a>

                <a href="{{ route('kasir.oleholeh.pos.riwayat') }}">
                    Riwayat Transaksi
                </a>

                <a href="{{ route('kasir.oleholeh.stock') }}">
                    Atur Stok
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </nav>
        </details>
    </div>
</header>

<main class="page">

    <div class="heading">
        <h1>Riwayat Transaksi</h1>

        <div class="subtitle">
            Daftar transaksi POS Kasir Oleh-Oleh dalam 30 hari terakhir.
        </div>
    </div>

    {{-- RINGKASAN PENDAPATAN HARI INI --}}

    <section class="income-section">

        <div class="income-header">
            <h2>Pendapatan Hari Ini</h2>

            <span class="income-date">
                <i class="far fa-calendar"></i>

                {{ now('Asia/Jakarta')
                    ->locale('id')
                    ->translatedFormat('d F Y') }}
            </span>
        </div>

        <div class="income-grid">

            {{-- PENDAPATAN CASH --}}
            <div class="income-card">

                <div class="income-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>

                <span class="income-label">
                    Pendapatan Cash
                </span>

                <strong class="income-value">
                    Rp {{ number_format(
                        $pendapatanCash, 0, ',', '.'
                    ) }}
                </strong>

                <span class="income-description">
                    Penerimaan pembayaran tunai hari ini
                </span>

            </div>

            {{-- PENDAPATAN QRIS --}}
            <div class="income-card">

                <div class="income-icon">
                    <i class="fas fa-qrcode"></i>
                </div>

                <span class="income-label">
                    Pendapatan QRIS
                </span>

                <strong class="income-value">
                    Rp {{ number_format(
                        $pendapatanQris, 0, ',', '.'
                    ) }}
                </strong>

                <span class="income-description">
                    Penerimaan pembayaran QRIS hari ini
                </span>

            </div>

            {{-- TOTAL PENDAPATAN --}}
            <div class="income-card total">

                <div class="income-icon">
                    <i class="fas fa-wallet"></i>
                </div>

                <span class="income-label">
                    Total Pendapatan
                </span>

                <strong class="income-value">
                    Rp {{ number_format(
                        $totalPendapatan, 0, ',', '.'
                    ) }}
                </strong>

                <span class="income-description">
                    Total penerimaan Cash dan QRIS hari ini
                </span>

            </div>

        </div>

    </section>

    <section class="panel">

        <form method="GET"
              action="{{ route('kasir.oleholeh.pos.riwayat') }}"
              class="filters">

            <input
                class="search-input"
                type="search"
                name="search"
                placeholder="Cari kode atau nama pelanggan..."
                value="{{ $search }}">

            <select name="status">
                <option value="">Semua Status</option>

                @foreach([
                    'Menunggu Pembayaran',
                    'Menunggu Pengambilan',
                    'Lunas',
                    'Selesai',
                    'Batal',
                    'Pembayaran Gagal'
                ] as $pilihan)
                    <option value="{{ $pilihan }}"
                        @selected($status === $pilihan)>
                        {{ $pilihan === 'Selesai'
                            ? 'Sudah Dibayar / Selesai'
                            : $pilihan }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn">
                Cari
            </button>

            <a href="{{ route('kasir.oleholeh.pos.riwayat') }}"
               class="btn btn-outline">
                Reset
            </a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanans as $pesanan)
                        @php
                            $dibayar = in_array(
                                $pesanan->status,
                                ['Selesai', 'Lunas', 'Menunggu Pengambilan'],
                                true
                            );

                            $gagal = in_array(
                                $pesanan->status,
                                ['Batal', 'Pembayaran Gagal'],
                                true
                            );
                        @endphp

                        <tr>
                            <td>
                                {{ $pesanan->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                            </td>

                            <td class="code">
                                {{ $pesanan->kode_pesanan }}
                            </td>

                            <td>{{ $pesanan->nama_pelanggan }}</td>

                            <td>
                                {{ strtoupper($pesanan->metode_pembayaran) }}
                            </td>

                            <td class="money">
                                Rp {{ number_format(
                                    $pesanan->total_harga, 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                <span class="badge
                                    {{ $dibayar ? 'success' : '' }}
                                    {{ $gagal ? 'danger' : '' }}">
                                    {{ $dibayar
                                        ? 'Sudah Dibayar'
                                        : $pesanan->status }}
                                </span>
                            </td>

                            <td>
                                <details>
                                    <summary class="detail-btn">
                                        Lihat Detail
                                    </summary>
                                </details>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="7" style="padding:0;">
                                <details class="order-detail">
                                    <summary style="display:none;"></summary>
                                    <div class="detail-box">
                                        <div class="detail-heading">
                                            Rincian Produk
                                        </div>

                                        @foreach($pesanan->detailPesanans as $detail)
                                            <div class="detail-row">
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

                                        <div class="detail-row">
                                            <strong>Total Transaksi</strong>
                                            <strong>
                                                Rp {{ number_format(
                                                    $pesanan->total_harga, 0, ',', '.'
                                                ) }}
                                            </strong>
                                        </div>

                                        @if(
                                            $pesanan->metode_pembayaran === 'Cash'
                                            && $pesanan->status === 'Menunggu Pembayaran'
                                        )
                                            <a class="btn"
                                               style="margin-top:15px;"
                                               href="{{ route(
                                                   'kasir.oleholeh.pos.cash',
                                                   $pesanan->kode_pesanan
                                               ) }}">
                                                Lanjut Pembayaran Cash
                                            </a>
                                        @endif

                                        @if(
                                            $pesanan->metode_pembayaran === 'QRIS'
                                            && $pesanan->status === 'Menunggu Pembayaran'
                                        )
                                            <a class="btn"
                                            style="margin-top:15px;"
                                            href="{{ route(
                                                'kasir.oleholeh.pos.hasil',
                                                $pesanan->kode_pesanan
                                            ) }}">
                                                Periksa Pembayaran QRIS
                                            </a>
                                        @endif

                                    </div>
                                </details>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    Belum ada transaksi yang sesuai.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span>
                Menampilkan {{ $pesanans->firstItem() ?? 0 }}
                –
                {{ $pesanans->lastItem() ?? 0 }}
                dari {{ $pesanans->total() }} transaksi
            </span>

            <div style="display:flex;gap:10px;">
                @if($pesanans->onFirstPage())
                    <span class="disabled">Sebelumnya</span>
                @else
                    <a href="{{ $pesanans->previousPageUrl() }}">
                        Sebelumnya
                    </a>
                @endif

                @if($pesanans->hasMorePages())
                    <a href="{{ $pesanans->nextPageUrl() }}">
                        Berikutnya
                    </a>
                @else
                    <span class="disabled">Berikutnya</span>
                @endif
            </div>
        </div>

    </section>
</main>

<script>
    document.querySelectorAll('tbody tr').forEach(function(row) {
        const detailButton = row.querySelector('.detail-btn');

        if (!detailButton) return;

        detailButton.addEventListener('click', function(event) {
            event.preventDefault();

            const detailRow = row.nextElementSibling;
            const detail = detailRow?.querySelector('.order-detail');

            if (!detail) return;

            detail.open = !detail.open;
        });
    });
</script>

</body>
</html>
