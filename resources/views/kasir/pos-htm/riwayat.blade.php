<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS HTM - Noyo Gimbal</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg-primary: #0a0a0a;
            --bg-secondary: #151515;
            --bg-soft: #1a1a1a;
            --text-primary: #f8f4ed;
            --text-secondary: #d4c9b5;
            --text-muted: #a89988;
            --accent: #e2c997;
            --accent-hover: #d4b384;
            --border-soft: rgba(255,255,255,.07);
            --border-gold: rgba(226,201,151,.16);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Inter','DM Sans',Arial,sans-serif;
        }

        button, input { font: inherit; }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 5%;
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-gold);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 21px;
            font-weight: 700;
        }

        .brand span { color: var(--accent); }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-dropdown { position: relative; }

        .nav-dropdown summary {
            cursor: pointer;
            color: var(--accent);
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
            min-width: 205px;
            padding: 10px;
            border: 1px solid var(--border-gold);
            border-radius: 12px;
            background: var(--bg-soft);
            box-shadow: 0 12px 35px rgba(0,0,0,.4);
        }

        .dropdown-content a,
        .dropdown-content button {
            display: block;
            width: 100%;
            padding: 12px;
            color: var(--text-primary);
            text-align: left;
            text-decoration: none;
            font-size: 12px;
            border: 0;
            background: transparent;
            cursor: pointer;
            border-radius: 8px;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background: rgba(226,201,151,.1);
            color: var(--accent);
        }

        .username {
            font-size: 12px;
            color: var(--text-muted);
        }

        .page {
            width: 92%;
            max-width: 1450px;
            margin: 32px auto;
        }

        .heading h1 {
            margin: 0 0 8px;
            font-family: 'Playfair Display',Georgia,serif;
            font-size: 30px;
        }

        .heading p {
            margin: 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        .pos-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 360px;
            gap: 22px;
            align-items: start;
            margin-top: 25px;
        }

        .panel {
            background: var(--bg-secondary);
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 22px;
        }

        .panel-title {
            margin: 0 0 20px;
            font-family: 'Playfair Display',Georgia,serif;
            font-size: 21px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input,
        .qty-input {
            padding: 12px;
            color: var(--text-primary);
            background: var(--bg-soft);
            border: 1px solid var(--border-gold);
            border-radius: 9px;
            outline: none;
        }

        .search-form input { flex: 1; min-width: 0; }

        .btn {
            padding: 11px 15px;
            color: var(--bg-primary);
            background: var(--accent);
            border: 0;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn:hover { background: var(--accent-hover); }

        .btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill,minmax(175px,1fr));
            gap: 15px;
        }

        .product {
            padding: 12px;
            background: var(--bg-soft);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
        }

        .product img {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h3 {
            font-size: 14px;
            margin: 12px 0 5px;
        }

        .category {
            font-size: 11px;
            color: var(--text-muted);
        }

        .price {
            display: block;
            margin: 10px 0;
            color: var(--accent);
            font-weight: 700;
            font-size: 14px;
        }

        .product .btn { width: 100%; }

        .cart-item {
            padding: 15px 0;
            border-bottom: 1px solid var(--border-soft);
        }

        .cart-name {
            font-size: 13px;
            font-weight: 600;
        }

        .cart-price {
            margin-top: 5px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .cart-update-form {
            flex: 1;
            min-width: 0;
        }


        .cart-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
        }

        .qty-input { width: 75px; padding: 9px; }

        .small-btn {
            padding: 9px 11px;
            background: var(--bg-soft);
            color: var(--accent);
            border: 1px solid var(--border-gold);
            border-radius: 8px;
            cursor: pointer;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 24px 0;
            font-size: 15px;
        }

        .cart-total strong {
            color: var(--accent);
            font-size: 21px;
        }

        .checkout-btn { width: 100%; padding: 15px; }


        .cash-payment-box {
            margin-bottom: 18px;
            padding: 16px;
            border: 1px solid var(--border-gold);
            border-radius: 12px;
            background: rgba(226,201,151,.035);
        }

        .cash-payment-box[hidden] {
            display: none !important;
        }

        .cash-payment-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .cash-payment-input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-gold);
            border-radius: 9px;
            outline: none;
            background: var(--bg-soft);
            color: var(--text-primary);
        }

        .cash-change-box {
            margin-top: 14px;
            padding: 14px;
            border-radius: 10px;
            background: var(--bg-soft);
            text-align: center;
        }

        .cash-change-box span {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .cash-change-box strong {
            font-size: 22px;
            color: var(--accent);
        }

        .cash-payment-hint {
            margin: 10px 0 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        .cash-payment-hint.error {
            color: #e09a91;
        }


        .empty {
            padding: 25px 10px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
        }

        .alert {
            padding: 13px 15px;
            border: 1px solid var(--border-gold);
            border-radius: 10px;
            margin-top: 20px;
            color: var(--accent);
            background: var(--bg-secondary);
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .pos-layout { grid-template-columns: 1fr; }
            .topbar { padding: 15px 4%; }
            .username { display: none; }
            .page { width: 94%; }
        }

        /* =========================================
   RESPONSIVE POS MENU & OLEH-OLEH
   ========================================= */

@media (max-width: 1024px) {
    .pos-layout,
    .layout {
        grid-template-columns: minmax(0, 1fr);
        gap: 20px;
    }

    .panel {
        min-width: 0;
    }

    .products {
        grid-template-columns: repeat(3, minmax(0, 1fr));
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

    .nav-right {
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
        margin: 20px auto;
    }

    .pos-layout {
        margin-top: 15px;
    }

    .panel {
        padding: 16px;
        border-radius: 16px;
    }

    .panel-title,
    .panel h1,
    .panel h2 {
        font-size: 21px;
        margin-bottom: 16px;
    }

    .products {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .product {
        min-width: 0;
        padding: 10px;
    }

    .product img {
        height: 140px;
    }

    .product h3,
    .cart-name,
    .cart-price,
    .cart-info {
        overflow-wrap: anywhere;
    }

    .product h3 {
        font-size: 13px;
    }

    .btn,
    .small-btn {
        min-height: 44px;
    }

    input,
    select,
    textarea {
        font-size: 16px;
        max-width: 100%;
    }

    .qty,
    .qty-input {
        width: 75px;
        min-height: 44px;
    }

    .cart-actions {
        flex-wrap: wrap;
    }

    .cart-total,
    .total {
        flex-wrap: wrap;
        gap: 10px;
    }

    .checkout-btn,
    .full {
        min-height: 48px;
    }

    .cash-payment-box {
        padding: 14px;
    }
}

@media (max-width: 480px) {
    .brand {
        font-size: 18px;
    }

    .panel {
        padding: 12px;
    }

    .products {
        gap: 10px;
    }

    .product img {
        height: 110px;
    }

    .product .btn {
        padding: 10px 6px;
    }

    .search-form,
    .search {
        gap: 8px;
    }

    .cart-total strong,
    .total strong {
        font-size: 20px;
        overflow-wrap: anywhere;
    }
}

@media (max-width: 340px) {
    .products {
        grid-template-columns: minmax(0, 1fr);
    }
}

    
    </style>
<style>.summary{max-width:880px;margin:30px auto;padding:22px;background:#151515;border:1px solid #514735;border-radius:20px}.line{display:flex;justify-content:space-between;gap:12px;padding:14px 0;border-bottom:1px solid #514735}.actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px}.actions a,.actions button{display:inline-block;text-decoration:none}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:760px}th,td{text-align:left;padding:15px;border-bottom:1px solid #514735}th{color:#a89988;font-size:12px}.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin:20px 0}.amount{color:#e2c997;font-size:24px;font-weight:700}.filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px}.filters input,.filters select{background:#1a1a1a;color:#f8f4ed;border:1px solid #514735;padding:12px;border-radius:9px}@media(max-width:600px){.cards{grid-template-columns:1fr}.summary{margin:20px 12px}.actions a,.actions form,.actions button{width:100%}}.detail-toggle{display:inline-flex;align-items:center;gap:8px;list-style:none;cursor:pointer;color:var(--accent);padding:10px;border:1px solid var(--border-gold);border-radius:9px;white-space:nowrap}.detail-toggle::-webkit-details-marker{display:none}.ticket-detail{margin-top:12px;padding:12px;background:var(--bg-soft);border:1px solid var(--border-gold);border-radius:10px;min-width:220px}.ticket-detail p{margin:7px 0;font-size:12px;color:var(--text-secondary)}.ticket-detail strong{color:var(--accent)}.ticket-detail h4{margin:0 0 10px}.detail-item+.detail-item{border-top:1px solid var(--border-gold);padding-top:12px;margin-top:12px}</style></head>

<body><header class="topbar">
        <div class="brand">
            Noyo <span>Gimbal</span>
        </div>

        <div class="nav-right">
            <span class="username">
                {{ auth('admin')->user()?->nama ?? 'Kasir HTM' }}
            </span>

            <details class="nav-dropdown">
                <summary>
                    <i class="fas fa-bars"></i>
                    Menu Fitur
                    <i class="fas fa-chevron-down"></i>
                </summary>

                <nav class="dropdown-content">
                    
                <a href="{{ route('kasir.htm.pos') }}">
                    <i class="fas fa-ticket"></i>
                    Katalog HTM
                </a>
                
                <a href="{{ route('kasir.htm.pos.riwayat') }}">
                    <i class="fas fa-clock-rotate-left"></i>
                    Riwayat Transaksi POS
                </a>

                    <a href="{{ route('kasir.wahana.satuan.index') }}">Pesanan Wahana</a>
                    <a href="{{ route('kasir.wahana.riwayat.index') }}">Riwayat Verifikasi</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">
                            <i class="fas fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </nav>
            </details>
        </div>
    </header><main class="page">
        <h1 style="font-family:Playfair Display">Riwayat Transaksi HTM</h1>
        <p>Pendapatan Hari Ini — {{ $tanggalPendapatan }} WIB</p>
        <div class="cards">@foreach(['Pendapatan QRIS'=>$totalQrisHariIni,'Pendapatan Cash'=>$totalCashHariIni,'Total Pendapatan'=>$totalPendapatanHariIni] as $label=>$nilai)<section class="panel"><p>{{ $label }}</p><strong class="amount">Rp {{ number_format($nilai,0,',','.') }}</strong></section>@endforeach</div>@if(session('error'))<div class="alert">{{ session('error') }}</div>
        @endif @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
        @endif
        <section class="panel"><form class="filters" method="GET" action="{{ route('kasir.htm.pos.riwayat') }}"><input name="search" value="{{ $search }}" placeholder="Cari kode transaksi"><select name="status"><option value="">Semua Status</option>@foreach($allowedStatuses as $pilihan)<option @selected($status === $pilihan)>{{ $pilihan }}</option>@endforeach</select><button class="btn">Cari</button><a class="btn" href="{{ route('kasir.htm.pos.riwayat') }}">Reset</a></form><div class="table-wrap"><table><thead><tr><th>Kode Transaksi</th><th>Jumlah Orang</th><th>Metode</th><th>Total</th><th>Status</th><th>Detail</th></tr></thead><tbody>@forelse($pesanans as $pesanan)<tr><td>{{ $pesanan->kode_pesanan }}<br><small>{{ $pesanan->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small></td><td>{{ $pesanan->details->sum('qty') }}</td><td>{{ $pesanan->metode_pembayaran }}</td><td>Rp {{ number_format($pesanan->total_harga,0,',','.') }}</td><td>{{ match($pesanan->status) {
            'Selesai' => 'Berhasil',
            'Pembayaran Gagal', 'Batal' => 'Gagal',
            default => $pesanan->status
        } }}</td><td><details>
<summary class="detail-toggle"><i class="fas fa-eye"></i> Lihat Detail</summary>
<div class="ticket-detail">
@forelse($pesanan->details as $detail)
<div class="detail-item">
<h4>{{ $detail->tiketWahana?->nama_wahana ?? 'HTM' }}</h4>
<p>Harga satuan: Rp {{ number_format($detail->harga,0,',','.') }}</p>
<p>Jumlah: {{ $detail->qty }} orang</p>
<p>Subtotal: <strong>Rp {{ number_format($detail->subtotal,0,',','.') }}</strong></p>
</div>
@empty
<p>Detail tiket tidak tersedia.</p>
@endforelse
    <p>
        Status: {{ match($pesanan->status) {
        'Selesai' => 'Berhasil',
        'Pembayaran Gagal', 'Batal' => 'Gagal',
        default => $pesanan->status
    } }}
    </p>
</div>
</details><div class="actions">@if($pesanan->status === 'Selesai')<a class="btn" target="_blank" rel="noopener" href="{{ route('kasir.htm.pos.karcis',$pesanan->kode_pesanan) }}">Cetak Ulang</a>@elseif($pesanan->metode_pembayaran === 'QRIS' && in_array($pesanan->status,['Menunggu Pembayaran','Pembayaran Gagal'],true))<form method="POST" action="{{ route('kasir.htm.pos.cek-pembayaran',$pesanan->kode_pesanan) }}">@csrf<button class="btn">Cek Pembayaran</button></form>@endif</div></td></tr>@empty<tr><td colspan="6">Belum ada transaksi.</td></tr>@endforelse</tbody></table></div><div class="actions">@if($pesanans->previousPageUrl())<a class="btn" href="{{ $pesanans->previousPageUrl() }}">Sebelumnya</a>@endif<span>{{ $pesanans->currentPage() }} / {{ $pesanans->lastPage() }}</span>@if($pesanans->nextPageUrl())<a class="btn" href="{{ $pesanans->nextPageUrl() }}">Selanjutnya</a>@endif</div></section></main></body></html>