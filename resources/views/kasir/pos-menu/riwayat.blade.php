
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Noyo Gimbal</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg: #0a0a0a;
            --panel: #151515;
            --soft: #1a1a1a;
            --gold: #e2c997;
            --cream: #f8f4ed;
            --muted: #a89988;
            --border: rgba(226,201,151,.16);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--cream);
            font-family: Inter, 'DM Sans', Arial, sans-serif;
        }

        button, input, select { font: inherit; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 21px;
            font-weight: 700;
        }

        .brand span { color: var(--gold); }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .username {
            color: var(--muted);
            font-size: 12px;
        }

        details.nav-dropdown { position: relative; }

        .nav-dropdown summary {
            cursor: pointer;
            color: var(--gold);
            font-size: 13px;
            list-style: none;
            font-weight: 600;
        }

        .nav-dropdown summary::-webkit-details-marker {
            display: none;
        }

        .dropdown-content {
            position: absolute;
            top: 32px;
            right: 0;
            width: 210px;
            padding: 10px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0,0,0,.4);
        }

        .dropdown-content a,
        .dropdown-content button {
            display: block;
            width: 100%;
            text-align: left;
            text-decoration: none;
            color: var(--cream);
            background: transparent;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background: rgba(226,201,151,.1);
            color: var(--gold);
        }

        .page {
            width: 92%;
            max-width: 1400px;
            margin: 38px auto;
        }

        h1, h2 {
            font-family: 'Playfair Display', Georgia, serif;
        }

        h1 { margin: 0 0 8px; font-size: 31px; }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 28px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px;
        }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--soft);
            color: var(--cream);
        }

        .search { flex: 1; min-width: 200px; }

        .btn {
            padding: 12px 18px;
            background: var(--gold);
            color: #0a0a0a;
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            text-align: left;
            color: var(--muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
            padding: 14px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 18px 14px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            vertical-align: middle;
        }

        .kode {
            font-weight: 700;
            color: var(--gold);
        }

        .small {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 8px 11px;
            background: rgba(226,201,151,.09);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--gold);
            font-size: 11px;
            white-space: nowrap;
        }

        .detail-box {
            margin-top: 8px;
            padding: 12px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .detail-box div {
            margin: 8px 0;
            font-size: 12px;
        }

        summary.detail-button {
            cursor: pointer;
            color: var(--gold);
            font-weight: 600;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: var(--muted);
        }

        /* =========================================
        PAGINATION RIWAYAT TRANSAKSI
        ========================================= */

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
        }

        .pagination-info {
            color: var(--muted);
            font-size: 12px;
        }

        .pagination-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            background: var(--soft);
            color: var(--gold);
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s;
        }

        .page-btn:hover {
            background: rgba(226, 201, 151, .12);
        }

        .page-btn.disabled {
            opacity: .35;
            cursor: not-allowed;
            pointer-events: none;
        }

        .page-btn i {
            font-size: 10px;
        }

        .page-number {
            padding: 10px 14px;
            color: var(--gold);
            background: rgba(226, 201, 151, .08);
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            .pagination {
                flex-direction: column;
                align-items: center;
            }

            .pagination-buttons {
                justify-content: center;
            }
        }

        /* =========================================
        RINGKASAN PENDAPATAN HARIAN
        ========================================= */

        .revenue-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .revenue-heading h2 {
            margin: 0;
            font-size: 19px;
            color: var(--cream);
        }

        .revenue-date {
            color: var(--muted);
            font-size: 12px;
        }

        .revenue-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .revenue-card {
            background: linear-gradient(
                135deg,
                rgba(226, 201, 151, .06),
                var(--panel)
            );
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            min-width: 0;
        }

        .revenue-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .revenue-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
        }

        .revenue-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(226, 201, 151, .09);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--gold);
            font-size: 18px;
        }

        .revenue-value {
            font-size: clamp(20px, 2vw, 28px);
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .revenue-description {
            font-size: 11px;
            line-height: 1.6;
            color: var(--muted);
        }

        .revenue-card-total {
            border-color: rgba(226, 201, 151, .35);
            background: linear-gradient(
                135deg,
                rgba(226, 201, 151, .12),
                var(--panel)
            );
        }

        @media (max-width: 850px) {
            .revenue-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .revenue-card-total {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 500px) {
            .revenue-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .revenue-card {
                padding: 18px;
            }

            .revenue-value {
                font-size: 24px;
            }
        }

        @media (max-width: 700px) {
            .page { width: 94%; }
            .panel { padding: 14px; }
            .username { display: none; }
            .topbar { padding: 16px 4%; }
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

    <div class="nav-right">
        <span class="username">
            {{ $kasir?->nama ?? 'Kasir Menu' }}
        </span>

        <details class="nav-dropdown">
            <summary>
                <i class="fas fa-bars"></i> Menu Fitur
                <i class="fas fa-chevron-down"></i>
            </summary>

            <nav class="dropdown-content">
                <a href="{{ route('kasir.menu.pos') }}">
                    <i class="fas fa-cart-shopping"></i>
                    Katalog Menu
                </a>

                <a href="{{ route('kasir.menu.pos.riwayat') }}">
                    <i class="fas fa-clock-rotate-left"></i>
                    Riwayat Transaksi
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        <i class="fas fa-right-from-bracket"></i>
                        Logout
                    </button>
                </form>
            </nav>
        </details>
    </div>
</header>

<main class="page">
    <h1>Riwayat Transaksi</h1>
    <p class="subtitle">
        Kasir Menu — Daftar transaksi POS selama 30 hari terakhir.
    </p>

    <!-- RINGKASAN PENDAPATAN HARIAN -->

    <div class="revenue-heading">
        <h2>Pendapatan Hari Ini</h2>

        <span class="revenue-date">
            <i class="fas fa-calendar-days"></i>
            {{ $tanggalPendapatan }} — WIB
        </span>
    </div>

    <div class="revenue-grid">

        <!-- CARD QRIS -->
        <div class="revenue-card">

            <div class="revenue-card-top">
                <span class="revenue-label">
                    Pendapatan QRIS
                </span>

                <div class="revenue-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
            </div>

            <div class="revenue-value">
                Rp {{ number_format(
                    $totalQrisHariIni, 0, ',', '.'
                ) }}
            </div>

            <div class="revenue-description">
                Pembayaran QRIS berhasil hari ini
            </div>

        </div>

        <!-- CARD CASH -->
        <div class="revenue-card">

            <div class="revenue-card-top">
                <span class="revenue-label">
                    Pendapatan Cash
                </span>

                <div class="revenue-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>

            <div class="revenue-value">
                Rp {{ number_format(
                    $totalCashHariIni, 0, ',', '.'
                ) }}
            </div>

            <div class="revenue-description">
                Pembayaran tunai berhasil hari ini
            </div>

        </div>

        <!-- CARD TOTAL -->
        <div class="revenue-card revenue-card-total">

            <div class="revenue-card-top">
                <span class="revenue-label">
                    Total Pendapatan
                </span>

                <div class="revenue-icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>

            <div class="revenue-value">
                Rp {{ number_format(
                    $totalPendapatanHariIni, 0, ',', '.'
                ) }}
            </div>

            <div class="revenue-description">
                Total penerimaan QRIS dan Cash hari ini
            </div>

        </div>

    </div>

    <!-- AKHIR RINGKASAN PENDAPATAN HARIAN -->


    <section class="panel">

    @if(session('success'))
        <div style="padding:14px;margin-bottom:18px;
                    border:1px solid #8fc99a;border-radius:9px;
                    color:#8fc99a;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:14px;margin-bottom:18px;
                    border:1px solid #e2c997;border-radius:9px;
                    color:#e2c997;">
            {{ session('error') }}
        </div>
    @endif

        <form method="GET"
              action="{{ route('kasir.menu.pos.riwayat') }}"
              class="filters">

            <input
                type="search"
                name="search"
                class="search"
                value="{{ $search }}"
                placeholder="Cari kode atau nama pelanggan...">

            <select name="status">
                <option value="">Semua Status</option>
                @foreach($allowedStatuses as $pilihan)
                    <option value="{{ $pilihan }}"
                        @selected($status === $pilihan)>
                        {{ $pilihan }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn">
                Cari
            </button>

            <a class="btn"
               href="{{ route('kasir.menu.pos.riwayat') }}">
                Reset
            </a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanans as $pesanan)
                        <tr>
                            <td>
                                <div class="kode">
                                    {{ $pesanan->kode_pesanan }}
                                </div>
                                <div class="small">
                                    {{ $pesanan->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}                                </div>
                            </td>

                            <td>{{ $pesanan->nama_pelanggan }}</td>

                            <td>{{ $pesanan->metode_pembayaran }}</td>

                            <td>
                                Rp {{ number_format(
                                    $pesanan->total_harga, 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                <span class="status">
                                    @if(in_array($pesanan->status, [
                                        'Lunas',
                                        'Menunggu Pengambilan',
                                        'Selesai'
                                    ], true))
                                        Sudah Dibayar
                                    @else
                                        {{ $pesanan->status }}
                                    @endif
                                </span>
                            </td>

                            <td>
                                @if(in_array($pesanan->status, [
                                    'Menunggu Pembayaran',
                                    'Pembayaran Gagal'
                                ], true))
                                    <form method="POST"
                                        action="{{ route(
                                            'kasir.menu.pos.cek-pembayaran',
                                            $pesanan->kode_pesanan
                                        ) }}"
                                        style="margin-bottom:12px;">
                                        @csrf

                                        <button type="submit" class="btn">
                                            <i class="fas fa-rotate"></i>
                                            Cek Pembayaran
                                        </button>
                                    </form>
                                @endif

                                <details>
                                    <summary class="detail-button">
                                        Lihat Detail
                                    </summary>

                                    <div class="detail-box">
                                        
                                        @foreach($pesanan->details as $detail)
                                            <div>
                                                {{ $detail->menu?->nama_menu ?? 'Menu' }}
                                                × {{ $detail->qty }}
                                                —
                                                Rp {{ number_format(
                                                    $detail->subtotal, 0, ',', '.'
                                                ) }}

                                                @if(filled($detail->catatan))
                                                    <div class="item-note"><strong>Catatan:</strong> {{ $detail->catatan }}</div>
                                                @endif
                                            </div>
                                        @endforeach
                                        
                                        <div>
                                            <strong>
                                                Total:
                                                Rp {{ number_format(
                                                    $pesanan->total_harga,
                                                    0, ',', '.'
                                                ) }}
                                            </strong>
                                        </div>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada riwayat transaksi yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pesanans->hasPages())
    <div class="pagination">

        <span class="pagination-info">
            Menampilkan {{ $pesanans->firstItem() }}
            - {{ $pesanans->lastItem() }}
            dari {{ $pesanans->total() }} transaksi
        </span>

        <div class="pagination-buttons">

            @if($pesanans->onFirstPage())
                <span class="page-btn disabled">
                    <i class="fas fa-chevron-left"></i>
                    Sebelumnya
                </span>
            @else
                <a class="page-btn"
                   href="{{ $pesanans->previousPageUrl() }}">
                    <i class="fas fa-chevron-left"></i>
                    Sebelumnya
                </a>
            @endif

            <span class="page-number">
                {{ $pesanans->currentPage() }}
                /
                {{ $pesanans->lastPage() }}
            </span>

            @if($pesanans->hasMorePages())
                <a class="page-btn"
                   href="{{ $pesanans->nextPageUrl() }}">
                    Selanjutnya
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <span class="page-btn disabled">
                    Selanjutnya
                    <i class="fas fa-chevron-right"></i>
                </span>
            @endif

        </div>

    </div>
@endif
    </section>
</main>

</body>
</html>
