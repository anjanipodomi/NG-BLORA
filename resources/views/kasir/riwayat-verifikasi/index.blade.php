
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Verifikasi - Noyo Gimbal</title>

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

        input, select, button {
            font: inherit;
        }

        .topbar {
            padding: 19px 5%;
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font: 700 22px 'Playfair Display', Georgia, serif;
        }

        .brand span { color: var(--gold); }

        .dropdown { position: relative; }

        .dropdown summary {
            color: var(--gold);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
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
            z-index: 20;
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
            margin-bottom: 25px;
            line-height: 1.7;
        }


        /* Monitoring tiket wahana online */
        .monitoring-section {
            margin-bottom: 26px;
        }

        .monitoring-heading {
            margin-bottom: 17px;
        }

        .monitoring-heading h2 {
            margin: 0 0 7px;
            font: 700 21px 'Playfair Display', serif;
        }

        .monitoring-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .monitoring-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .monitoring-card {
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--soft);
            min-width: 0;
        }

        .monitoring-card-label {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 12px;
        }

        .monitoring-card-value {
            color: var(--gold);
            font-size: clamp(20px, 2.5vw, 27px);
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .monitoring-note {
            margin-top: 16px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        @media (max-width: 600px) {
            .monitoring-grid {
                grid-template-columns: 1fr;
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
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 23px;
        }

        input, select {
            padding: 12px;
            background: var(--soft);
            color: var(--cream);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 13px;
        }

        .search {
            flex: 1;
            min-width: 200px;
        }

        .btn {
            display: inline-block;
            padding: 12px 16px;
            border: 0;
            border-radius: 9px;
            background: var(--gold);
            color: #0a0a0a;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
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
            vertical-align: middle;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .name { font-weight: 700; }

        .muted {
            color: var(--muted);
            font-size: 12px;
        }

        .badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 7px;
            background: rgba(226,201,151,.12);
            color: var(--gold);
            font-size: 11px;
            white-space: nowrap;
        }

        .badge.success {
            background: rgba(143,201,154,.12);
            color: #8fc99a;
        }

        .item {
            padding: 7px 0;
            line-height: 1.6;
        }

        .detail summary {
            color: var(--gold);
            cursor: pointer;
        }

        .detail-box {
            margin-top: 10px;
            padding: 13px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 9px;
            min-width: 210px;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 23px;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination a {
            color: var(--gold);
            text-decoration: none;
            margin-left: 13px;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: var(--muted);
        }

        .outlet-identity {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            padding: 20px;
            margin-bottom: 28px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        .outlet-identity span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 8px;
        }

        .outlet-identity strong {
            display: block;
            color: var(--gold);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        @media (max-width: 600px) {
            .outlet-identity {
                grid-template-columns: 1fr;
                gap: 18px;
            }
        }

    </style>

    @vite(['resources/css/app.css'])

</head>

<body class="kasir-wahana">

<header class="topbar">
    <div class="brand">Noyo <span>Gimbal</span></div>

    <details class="dropdown">
        <summary>☰ Menu Fitur ▾</summary>

        <nav>

            @php
                $bisaPosHtm = isset($outlet)
                    && $outlet->status === 'Aktif'
                    && $outlet->tiketWahanas()
                        ->where('kategori', 'HTM')
                        ->exists();
            @endphp

            @if($bisaPosHtm)
                <a href="{{ route('kasir.htm.pos') }}">
                    Katalog
                </a>
            @endif

            <a href="{{ route('kasir.wahana.satuan.index') }}">
                Pesanan Wahana
            </a>

            @if($bisaPosHtm)
                <a href="{{ route('kasir.htm.pos.riwayat') }}">
                    Riwayat Transaksi
                </a>
            @endif

            <a href="{{ route('kasir.wahana.riwayat.index') }}">
                Riwayat Verifikasi
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </details>
</header>

<main class="page">
    <h1>Riwayat Verifikasi</h1>

    <p class="subtitle">
        Riwayat penggunaan tiket khusus outlet
        <strong style="color:var(--gold);">
            {{ $outlet->nama_outlet }}
        </strong>.
        Halaman ini menampilkan aktivitas verifikasi,
        jumlah tiket yang digunakan, dan petugas kasir.
    </p>

    <div class="outlet-identity">
        <div>
            <span>Outlet Aktif</span>
            <strong>{{ $outlet->nama_outlet }}</strong>
        </div>

        <div>
            <span>Petugas Kasir</span>
            <strong>{{ $kasir->nama }}</strong>
        </div>

        <div>
            <span>Status Outlet</span>
            <strong style="color:#8fc99a;">
                {{ $outlet->status }}
            </strong>
        </div>
    </div>


    {{-- MONITORING TIKET WAHANA ONLINE --}}
    <section class="monitoring-section">

        <div class="monitoring-heading">
            <h2>Monitoring Hari Ini</h2>
            <p>
                Ringkasan transaksi online {{ $outlet->nama_outlet }}
                — {{ $monitoringWahana['tanggal'] }}
            </p>
        </div>

        <div class="monitoring-grid">

            {{-- Penerimaan QRIS online --}}
            <div class="monitoring-card">

                <div class="monitoring-card-label">
                    Penerimaan QRIS Online Hari Ini
                </div>

                <div class="monitoring-card-value">
                    Rp {{ number_format(
                        $monitoringWahana['penerimaan_qris'],
                        0, ',', '.'
                    ) }}
                </div>

                <div class="monitoring-note">
                    Total pembayaran sebelum dikurangi refund.
                </div>

            </div>

            {{-- Refund QRIS online --}}
            <div class="monitoring-card">

                <div class="monitoring-card-label">
                    Refund QRIS Hari Ini
                </div>

                <div class="monitoring-card-value"
                    style="color:#dfa69e;">

                    Rp {{ number_format(
                        $monitoringWahana['refund_qris'],
                        0, ',', '.'
                    ) }}

                </div>

                <div class="monitoring-note">

                    @if($monitoringWahana['jumlah_tiket_refund'] > 0)

                        {{ $monitoringWahana['jumlah_tiket_refund'] }}
                        tiket telah di-refund hari ini.

                    @else

                        Tidak ada refund hari ini.

                    @endif

                </div>

            </div>

            {{-- Pendapatan bersih QRIS --}}
            <div class="monitoring-card">

                <div class="monitoring-card-label">
                    Pendapatan Bersih QRIS Hari Ini
                </div>

                <div class="monitoring-card-value"
                    style="{{ $monitoringWahana['pendapatan_qris'] < 0
                        ? 'color:#dfa69e;'
                        : '' }}">

                    Rp {{ number_format(
                        $monitoringWahana['pendapatan_qris'],
                        0, ',', '.'
                    ) }}

                </div>

                <div class="monitoring-note">
                    Penerimaan QRIS dikurangi refund hari ini.
                </div>

            </div>

            {{-- Tiket online yang sudah digunakan --}}
            <div class="monitoring-card">
                <div class="monitoring-card-label">
                    Tiket Online Digunakan Hari Ini
                </div>

                <div class="monitoring-card-value">
                    {{ number_format(
                        $monitoringWahana['tiket_digunakan'],
                        0, ',', '.'
                    ) }} tiket
                </div>
            </div>

            {{-- Pendapatan berdasarkan wahana --}}
            @foreach($monitoringWahana['per_wahana'] as $wahana)

                <div class="monitoring-card">

                    <div class="monitoring-card-label">
                        Pendapatan Bersih {{ $wahana['nama'] }}
                    </div>

                    <div class="monitoring-card-value"
                        style="{{ $wahana['total'] < 0
                            ? 'color:#dfa69e;'
                            : '' }}">

                        Rp {{ number_format(
                            $wahana['total'],
                            0, ',', '.'
                        ) }}

                    </div>

                    <div class="monitoring-note">

                        Penerimaan:
                        Rp {{ number_format(
                            $wahana['penerimaan'],
                            0, ',', '.'
                        ) }}

                        <br>

                        Refund:
                        Rp {{ number_format(
                            $wahana['refund'],
                            0, ',', '.'
                        ) }}

                        <br>

                        {{ $wahana['jumlah_tiket'] }}
                        tiket dibayar hari ini.

                        <br>

                        @if($wahana['jumlah_tiket_refund'] > 0)

                            <span style="color:#dfa69e;">
                                {{ $wahana['jumlah_tiket_refund'] }}
                                tiket di-refund hari ini.
                            </span>

                        @else

                            Tidak ada refund tiket hari ini.

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

        <p class="monitoring-note">
            Penerimaan dihitung berdasarkan tanggal pembayaran berhasil.
            Refund dihitung berdasarkan tanggal pengembalian dana.
            Pendapatan bersih merupakan penerimaan dikurangi refund.
            Tiket digunakan dihitung berdasarkan waktu verifikasi kasir.
            Data hanya mencakup transaksi tiket online pada outlet ini.
        </p>

    </section>

    <section class="panel">

        <form method="GET"
              action="{{ route('kasir.wahana.riwayat.index') }}"
              class="filters">

            <input
                class="search"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Nama pemesan / nomor WhatsApp">


            <button type="submit" class="btn">Cari</button>

            <a href="{{ route('kasir.wahana.riwayat.index') }}"
               class="btn outline">
                Reset
            </a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu Verifikasi</th>
                        <th>Pemesan</th>
                        <th>No. WhatsApp</th>
                        <th>Wahana</th>
                        <th>Jumlah Digunakan</th>
                        <th>Kasir</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayats as $riwayat)
                        @php
                            $detail = $riwayat->detailPesanan;
                            $pesanan = $detail?->pesanan;

                            $qtyDibeli = (int) ($detail?->qty ?? 0);
                            $qtyTerpakai = (int) ($detail?->qty_terpakai ?? 0);
                            $qtyHangus = (int) ($detail?->qty_hangus ?? 0);
                            $qtyTersedia = (int) ($detail?->qty_tersedia ?? 0);

                            $jumlahVerifikasi = (int) $riwayat->qty_digunakan;
                        @endphp

                        <tr>
                            <td data-label="Waktu Verifikasi">
                                <strong>
                                    {{ $riwayat->created_at?->timezone('Asia/Jakarta')->format('d/m/Y') ?? '-' }}
                                </strong>

                                <div class="muted" style="margin-top:5px;">
                                    {{ $riwayat->created_at?->timezone('Asia/Jakarta')->format('H:i:s') ?? '-' }}
                                    WIB
                                </div>
                            </td>

                            <td class="name" data-label="Pemesan">
                                {{ $pesanan?->nama_pelanggan ?? '-' }}
                            </td>

                            <td data-label="No. WhatsApp">
                                {{ $pesanan?->no_wa ?? '-' }}
                            </td>

                            <td data-label="Wahana">
                                {{ $detail?->tiketWahana?->nama_wahana ?? 'Wahana' }}
                            </td>

                            <td data-label="Jumlah Digunakan">
                                <strong style="color:var(--gold);">
                                    {{ $jumlahVerifikasi }} tiket
                                </strong>
                            </td>

                            <td data-label="Kasir">
                                {{ $riwayat->nama_kasir ?? 'Kasir' }}
                            </td>

                            <td data-label="Status">
                                <span class="badge success">
                                    Berhasil Digunakan
                                </span>
                            </td>

                            <td data-label="Detail">
                                <details class="detail">
                                    <summary>Lihat Detail</summary>

                                    <div class="detail-box">
                                        <div class="item">
                                            <strong>
                                                {{ $detail?->tiketWahana?->nama_wahana ?? 'Wahana' }}
                                            </strong>
                                        </div>

                                        <div class="item">
                                            Kode pesanan:
                                            <strong>
                                                {{ $pesanan?->kode_pesanan ?? '-' }}
                                            </strong>
                                        </div>

                                        <div class="item">
                                            Tanggal kunjungan:
                                            <strong>
                                                {{ $detail?->tanggal_kunjungan?->format('d/m/Y') ?? '-' }}
                                            </strong>
                                        </div>

                                        <div class="item">
                                            Jumlah dibeli:
                                            <strong>{{ $qtyDibeli }} tiket</strong>
                                        </div>

                                        <div class="item">
                                            Digunakan pada verifikasi ini:
                                            <strong>{{ $jumlahVerifikasi }} tiket</strong>
                                        </div>

                                        <div class="item">
                                            Total sudah digunakan:
                                            <strong>{{ $qtyTerpakai }} tiket</strong>
                                        </div>

                                        <div class="item">
                                            Tiket hangus:
                                            <strong>{{ $qtyHangus }} tiket</strong>
                                        </div>

                                        <div class="item">
                                            Tiket masih tersedia:
                                            <strong>{{ $qtyTersedia }} tiket</strong>
                                        </div>

                                        <div class="item">
                                            Diverifikasi oleh:
                                            <strong>
                                                {{ $riwayat->nama_kasir ?? 'Kasir' }}
                                            </strong>
                                        </div>

                                        <div class="item">
                                            Waktu verifikasi:
                                            <strong>
                                                {{ $riwayat->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') ?? '-' }}
                                                WIB
                                            </strong>
                                        </div>

                                        <div class="muted" style="margin-top:10px;">
                                            Total penggunaan dan sisa tiket
                                            menunjukkan kondisi terkini.
                                            Jumlah verifikasi ini merupakan
                                            catatan penggunaan pada waktu tersebut.
                                        </div>
                                    </div>
                                </details>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada riwayat penggunaan tiket wahana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span>
                Menampilkan {{ $riwayats->firstItem() ?? 0 }}
                –
                {{ $riwayats->lastItem() ?? 0 }}
                dari {{ $riwayats->total() }} aktivitas verifikasi
            </span>

            <div>
                @if(!$riwayats->onFirstPage())
                    <a href="{{ $riwayats->previousPageUrl() }}">
                        Sebelumnya
                    </a>
                @endif

                @if($riwayats->hasMorePages())
                    <a href="{{ $riwayats->nextPageUrl() }}">
                        Berikutnya
                    </a>
                @endif
            </div>
        </div>

    </section>

</main>

</body>
</html>
