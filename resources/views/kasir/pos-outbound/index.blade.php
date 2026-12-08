<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesanan Paket Outbound - Noyo Gimbal</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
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
            font-family: Inter, sans-serif;
        }

        button, input, select { font: inherit; }

        .topbar {
            padding: 19px 5%;
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font: 700 22px 'Playfair Display', serif;
        }

        .brand span { color: var(--gold); }

        .dropdown { position: relative; }

        .dropdown summary {
            color: var(--gold);
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .dropdown nav {
            position: absolute;
            top: 32px;
            right: 0;
            min-width: 210px;
            padding: 9px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 11px;
            z-index: 10;
        }

        .dropdown a,
        .dropdown button {
            display: block;
            width: 100%;
            padding: 12px;
            color: var(--cream);
            background: transparent;
            border: 0;
            border-radius: 7px;
            font-size: 12px;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
        }

        .dropdown a:hover,
        .dropdown button:hover {
            background: rgba(226,201,151,.1);
            color: var(--gold);
        }

        .page {
            width: 92%;
            max-width: 1200px;
            margin: 35px auto;
        }

        h1 {
            margin: 0 0 8px;
            font: 700 28px 'Playfair Display', serif;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .panel {
            padding: 23px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 17px;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        input, select {
            padding: 12px;
            background: var(--soft);
            color: var(--cream);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 13px;
        }

        .search { flex: 1; min-width: 200px; }

        .btn {
            padding: 12px 16px;
            background: var(--gold);
            color: #0a0a0a;
            border: 0;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .outline {
            color: var(--gold);
            background: transparent;
            border: 1px solid var(--border);
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            padding: 15px 12px;
            text-align: left;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 17px 12px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            vertical-align: middle;
        }

        .name { font-weight: 700; }
        .muted { color: var(--muted); }

        .badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 7px;
            background: rgba(226,201,151,.12);
            color: var(--gold);
            white-space: nowrap;
            font-size: 11px;
        }

        .badge.success {
            color: #8fc99a;
            background: rgba(143,201,154,.12);
        }

        .badge.danger {
            color: #eb9292;
            background: rgba(235,130,130,.12);
        }

        .detail summary {
            color: var(--gold);
            cursor: pointer;
            font-size: 12px;
        }

        .detail-box {
            min-width: 220px;
            margin-top: 13px;
            padding: 13px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .detail-item {
            padding: 8px 0;
            font-size: 12px;
            line-height: 1.6;
        }

        .pagination {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination a {
            display: inline-block;
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--gold);
            text-decoration: none;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: var(--muted);
        }

        @media(max-width:700px) {
            .page { width: 94%; }
            .panel { padding: 15px; }
        }

/* Modal konfirmasi penggunaan Outbound */
.modal-outbound {
    border: 1px solid rgba(226,201,151,.3);
    border-radius: 18px;
    padding: 27px;
    width: min(430px, calc(100% - 30px));
    max-width: 430px;
    background: #151515;
    color: #f8f4ed;
    box-shadow: 0 25px 70px rgba(0,0,0,.6);
}

.modal-outbound::backdrop {
    background: rgba(0,0,0,.78);
    backdrop-filter: blur(5px);
}

.modal-outbound h2 {
    font: 700 23px 'Playfair Display', serif;
    margin: 0 0 12px;
}

.modal-outbound p {
    color: #a89988;
    font-size: 13px;
    line-height: 1.7;
}

.modal-outbound .nama-paket {
    background: #1c1c1c;
    padding: 16px;
    border-radius: 10px;
    color: #e2c997;
    font-weight: 700;
    margin: 18px 0;
}

.modal-outbound .actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.modal-outbound .actions button {
    padding: 13px;
    border-radius: 9px;
    cursor: pointer;
    font: 700 12px Inter, sans-serif;
}

.modal-outbound .batal {
    color: #f8f4ed;
    background: #252525;
    border: 1px solid rgba(255,255,255,.1);
}

.modal-outbound .konfirmasi {
    color: #0a0a0a;
    background: #e2c997;
    border: none;
}
</style>
</head>
<body>
<header class="topbar">
    <div class="brand">Noyo <span>Gimbal</span></div>
    <details class="dropdown">
        <summary>☰ Menu Fitur ▾</summary>
        <nav>
            <a href="{{ route('kasir.wahana.satuan.index') }}">Pesanan Wahana</a>
            <a href="{{ route('kasir.wahana.outbound.index') }}">Pesanan Outbound</a>
            <a href="{{ route('kasir.wahana.riwayat.index') }}">Riwayat Verifikasi</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </details>
</header>
<main class="page">
    <h1>Pesanan Paket Outbound</h1>
    <p class="subtitle">Pesanan Paket Outbound/Bundling yang dibuat melalui website public. Cari berdasarkan nama pemesan atau nomor WhatsApp.</p>
    @if(session('success'))
        <div class="panel" style="margin-bottom:15px;color:#8fc99a;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="panel" style="margin-bottom:15px;color:#eb9292;">{{ session('error') }}</div>
    @endif
    <section class="panel">
        <form class="filters" method="GET" action="{{ route('kasir.wahana.outbound.index') }}">
            <input class="search" type="search" name="search" value="{{ $search }}" placeholder="Nama pemesan / nomor WhatsApp">
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['Menunggu Pembayaran','Menunggu Pengambilan','Lunas','Selesai','Batal','Pembayaran Gagal'] as $pilihan)
                    <option value="{{ $pilihan }}" @selected($status === $pilihan)>{{ $pilihan }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Cari</button>
            <a class="btn outline" href="{{ route('kasir.wahana.outbound.index') }}">Reset</a>
        </form>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal Pembelian</th>
                        <th>Pemesan</th>
                        <th>No. WhatsApp</th>
                        <th>Paket Outbound</th>
                        <th>Jumlah</th>
                        <th>Total Transaksi</th>
                        <th>Pembayaran</th>
                        <th>Penggunaan</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($pesanans as $pesanan)
                    @php
                        $dibayar = in_array($pesanan->status, ['Menunggu Pengambilan','Lunas','Selesai'], true);
                        $gagal = in_array($pesanan->status, ['Batal','Pembayaran Gagal'], true);
                        $digunakan = $pesanan->details->isNotEmpty() && $pesanan->details->every(
                            fn ($detail) => $detail->status_item === 'Selesai' || $detail->status_wahana_bundling === 'Selesai'
                        );
                    @endphp
                    <tr>
                        <td>{{ $pesanan->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="name">{{ $pesanan->nama_pelanggan }}</td>
                        <td>{{ $pesanan->no_wa }}</td>
                        <td>
                            @foreach($pesanan->details as $detail)
                                <div class="detail-item">{{ $detail->paketBundling?->nama_paket ?? 'Paket Outbound' }}</div>
                            @endforeach
                        </td>
                        <td>{{ $pesanan->details->sum('qty') }} paket</td>
                        <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if($dibayar)
                                <span class="badge success">Pembayaran Berhasil</span>
                            @elseif($gagal)
                                <span class="badge danger">Pembayaran Gagal</span>
                            @else
                                <span class="badge">Menunggu Pembayaran</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $digunakan ? 'success' : '' }}">{{ $digunakan ? 'Sudah Digunakan' : 'Belum Digunakan' }}</span>
                        </td>
                        <td>
                            <details class="detail">
                                <summary>Lihat Detail</summary>
                                <div class="detail-box">
                                    <strong>Rincian Paket Outbound</strong>
                                    @foreach($pesanan->details as $detail)
                                        <div class="detail-item">
                                            <strong>{{ $detail->paketBundling?->nama_paket ?? 'Paket Outbound' }}</strong>
                                            <div>Jumlah: {{ $detail->qty }} paket</div>
                                            <div>Subtotal: Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</div>
                                            @if($detail->paketBundling?->wahanas?->isNotEmpty())
                                                <div style="margin-top:8px;">Wahana dalam paket:</div>
                                                @foreach($detail->paketBundling->wahanas as $wahana)
                                                    <div class="muted">• {{ $wahana->nama_wahana }}</div>
                                                @endforeach
                                            @endif
                                            @if($detail->paketBundling?->menus?->isNotEmpty())
                                                <div style="margin-top:8px;">Menu dalam paket:</div>
                                                @foreach($detail->paketBundling->menus as $menu)
                                                    <div class="muted">• {{ $menu->nama_menu }}</div>
                                                @endforeach
                                            @endif
                        
                                            <div style="margin-top:8px;">Status penggunaan: {{ $detail->status_item === 'Selesai' || $detail->status_wahana_bundling === 'Selesai' ? 'Sudah Digunakan' : 'Belum Digunakan' }}</div>
                                        </div>
                                            <div style="margin-top:14px;">

                                                @if(
                                                    $detail->status_wahana_bundling === 'Selesai'
                                                    || $detail->status_item === 'Selesai'
                                                )

                                                    <span class="badge success">
                                                        ✓ Sudah Digunakan
                                                    </span>

                                                @elseif(in_array(
                                                    $pesanan->status,
                                                    ['Menunggu Pengambilan', 'Lunas'],
                                                    true
                                                ))

                                                    <button
                                                        type="button"
                                                        class="btn tombol-gunakan-outbound"
                                                        data-nama="{{ $detail->paketBundling?->nama_paket ?? 'Paket Outbound' }}"
                                                        data-action="{{ route(
                                                            'kasir.wahana.outbound.gunakan',
                                                            $detail->id_detail_pesanan
                                                        ) }}">
                                                        Konfirmasi Penggunaan
                                                    </button>

                                                @else

                                                    <span class="badge">
                                                        Belum Bisa Digunakan
                                                    </span>

                                                @endif

                                            </div>

                                    
@endforeach

<div class="detail-item">
    <strong>Status pembayaran:</strong>
    {{ $dibayar ? 'Pembayaran Berhasil' : $pesanan->status }}
</div>

@if(
    $pesanan->status === 'Menunggu Pembayaran'
    && $pesanan->metode_pembayaran === 'QRIS'
)
    <form
        method="POST"
        action="{{ route(
            'kasir.wahana.outbound.cek-pembayaran',
            $pesanan->id_pesanan
        ) }}"
        style="margin-top:12px;">

        @csrf

        <button type="submit" class="btn">
            Periksa Pembayaran QRIS
        </button>
    </form>
@endif

                                </div>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">Belum ada pesanan Paket Outbound.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <span>Menampilkan {{ $pesanans->firstItem() ?? 0 }}–{{ $pesanans->lastItem() ?? 0 }} dari {{ $pesanans->total() }} pesanan</span>
            <div>
                @if(!$pesanans->onFirstPage())
                    <a href="{{ $pesanans->previousPageUrl() }}">Sebelumnya</a>
                @endif
                @if($pesanans->hasMorePages())
                    <a href="{{ $pesanans->nextPageUrl() }}">Berikutnya</a>
                @endif
            </div>
        </div>
    </section>
</main>

<dialog id="modalGunakanOutbound" class="modal-outbound">
    <h2>Konfirmasi Penggunaan Paket</h2>

    <p>
        Pastikan pelanggan sudah berada di lokasi
        dan akan menggunakan Paket Outbound berikut.
    </p>

    <div id="namaPaketKonfirmasi" class="nama-paket">
        Paket Outbound
    </div>

    <p>
        Setelah dikonfirmasi, penggunaan paket ini
        tidak dapat dikonfirmasi ulang.
    </p>

    <form id="formGunakanOutbound" method="POST">
        @csrf

        <div class="actions">
            <button
                type="button"
                class="batal"
                id="batalGunakanOutbound">
                Batal
            </button>

            <button type="submit" class="konfirmasi"
                    id="simpanGunakanOutbound">
                Ya, Konfirmasi
            </button>
        </div>
    </form>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalGunakanOutbound');
    const form = document.getElementById('formGunakanOutbound');
    const nama = document.getElementById('namaPaketKonfirmasi');
    const batal = document.getElementById('batalGunakanOutbound');
    const simpan = document.getElementById('simpanGunakanOutbound');

    document.querySelectorAll('.tombol-gunakan-outbound')
        .forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                form.action = tombol.dataset.action;
                nama.textContent = tombol.dataset.nama;

                simpan.disabled = false;
                simpan.textContent = 'Ya, Konfirmasi';

                modal.showModal();
            });
        });

    batal.addEventListener('click', function () {
        modal.close();
    });

    form.addEventListener('submit', function () {
        simpan.disabled = true;
        simpan.textContent = 'Memproses...';
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.close();
        }
    });
});
</script>

</body>
</html>
