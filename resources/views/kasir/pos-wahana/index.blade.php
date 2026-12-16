
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Wahana - Noyo Gimbal</title>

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
            width: 94%;
            max-width: 1500px;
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
            min-width: 1100px;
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

        .tanggal-kunjungan {
            color: var(--gold);
            font-weight: 600;
            white-space: nowrap;
            line-height: 1.8;
        }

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


.jenis-pesanan {
    display: flex;
    gap: 12px;
    margin: 22px 0;
}

.jenis-pesanan a {
    display: block;
    flex: 1;
    padding: 18px;
    background: #151515;
    border: 1px solid rgba(226,201,151,.18);
    border-radius: 12px;
    color: #a89988;
    text-decoration: none;
    text-align: center;
    font-size: 13px;
    font-weight: 600;
}

.jenis-pesanan a.active {
    background: rgba(226,201,151,.12);
    color: #e2c997;
    border-color: #e2c997;
}

.jenis-pesanan a:hover {
    border-color: #e2c997;
    color: #e2c997;
}

@media(max-width:600px) {
    .jenis-pesanan { flex-direction: column; }
}

/* =========================================
   IDENTITAS KASIR OUTLET
========================================= */

.outlet-profile {
    padding: 24px;
    margin-bottom: 20px;
    background: linear-gradient(
        135deg,
        rgba(226,201,151,.10),
        #151515
    );
    border: 1px solid rgba(226,201,151,.30);
    border-radius: 17px;
}

.outlet-profile-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.outlet-profile-label {
    color: var(--muted);
    font-size: 12px;
    margin-bottom: 6px;
}

.outlet-profile-name {
    font-family: 'Playfair Display', serif;
    font-size: 25px;
    font-weight: 700;
    color: var(--gold);
    overflow-wrap: anywhere;
}

.outlet-profile-info {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid var(--border);
}

.outlet-profile-value {
    font-size: 14px;
    font-weight: 600;
    color: var(--cream);
}

.outlet-wahana-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 16px;
}

.outlet-wahana-item {
    padding: 8px 12px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: rgba(226,201,151,.06);
    color: var(--gold);
    font-size: 11px;
}

/* =========================================
   STATISTIK KASIR OUTLET
========================================= */

.outlet-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.outlet-stat-card {
    padding: 20px;
    min-width: 0;
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
}

.outlet-stat-label {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.6;
}

.outlet-stat-value {
    margin: 12px 0;
    color: var(--gold);
    font-size: 28px;
    font-weight: 700;
}

.outlet-stat-note {
    font-size: 11px;
    color: var(--muted);
    line-height: 1.6;
}

@media(max-width:1000px) {
    .outlet-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:600px) {
    .outlet-profile {
        padding: 17px;
    }

    .outlet-profile-name {
        font-size: 22px;
    }

    .outlet-profile-info {
        grid-template-columns: 1fr;
    }

    .outlet-stats {
        gap: 10px;
    }

    .outlet-stat-card {
        padding: 14px;
    }

    .outlet-stat-value {
        font-size: 23px;
    }
}

.ticket-change-box {
    margin-top: 14px;
    padding: 14px;
    border-radius: 10px;
    font-size: 12px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.ticket-change-box.reschedule {
    background: rgba(96, 145, 205, .08);
    border: 1px solid rgba(96, 145, 205, .30);
    color: #c0d4ed;
}

.ticket-change-box.refund {
    background: rgba(220, 100, 100, .08);
    border: 1px solid rgba(220, 100, 100, .30);
    color: #efb0b0;
}

.ticket-change-title {
    font-weight: 700;
    margin-bottom: 8px;
    font-size: 13px;
}

.ticket-change-old {
    color: #eb9292;
    text-decoration: line-through;
}

.ticket-change-new {
    color: #9bc9a7;
    font-weight: 700;
}

.ticket-change-meta {
    margin-top: 9px;
    padding-top: 8px;
    border-top: 1px solid rgba(255, 255, 255, .10);
    color: var(--muted);
    font-size: 11px;
}


.ticket-modal {
    position: fixed !important;
    left: 50% !important;
    top: 50% !important;
    right: auto !important;
    bottom: auto !important;

    transform: translate(-50%, -50%) !important;
    margin: 0 !important;

    width: min(440px, calc(100% - 32px));
    max-height: calc(100vh - 32px);
    overflow-y: auto;

    padding: 28px;
    background: var(--panel);
    color: var(--cream);
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: 0 20px 70px rgba(0,0,0,.6);
    text-align: center;
}

.ticket-modal::backdrop {
    background: rgba(0,0,0,.78);
    backdrop-filter: blur(3px);
}


.ticket-modal-icon {
    display: grid;
    place-items: center;
    width: 56px;
    height: 56px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: rgba(226,201,151,.12);
    color: var(--gold);
    font-size: 26px;
}

.ticket-modal h2 {
    margin: 0 0 12px;
    color: var(--gold);
    font: 700 23px 'Playfair Display', serif;
}

.ticket-modal p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
}

.ticket-modal-info {
    margin: 20px 0;
    padding: 20px;
    background: var(--soft);
    border: 1px solid var(--border);
    border-radius: 12px;
}

.ticket-modal-name {
    color: var(--gold);
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.ticket-modal-qty {
    margin: 10px 0;
    color: var(--gold);
    font-size: 30px;
    font-weight: 700;
}

.ticket-modal-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}

.ticket-modal-actions .btn {
    flex: 1;
    padding: 13px;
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

    <h1>Pesanan Wahana Satuan</h1>

    <p class="subtitle">
        Kelola dan verifikasi tiket sesuai outlet yang
        menjadi tanggung jawab Anda.
    </p>

    {{-- IDENTITAS OUTLET KASIR --}}

    <section class="outlet-profile">

        <div class="outlet-profile-header">

            <div>
                <div class="outlet-profile-label">
                    Outlet yang dikelola
                </div>

                <div class="outlet-profile-name">
                    {{ $outlet->nama_outlet }}
                </div>
            </div>

            <span class="badge success">
                {{ $outlet->status }}
            </span>

        </div>

        <div class="outlet-profile-info">

            <div>
                <div class="outlet-profile-label">
                    Petugas Kasir
                </div>

                <div class="outlet-profile-value">
                    {{ $kasir->nama }}
                </div>
            </div>

            <div>
                <div class="outlet-profile-label">
                    Jumlah Jenis Tiket Dikelola
                </div>

                <div class="outlet-profile-value">
                    {{ $daftarWahanaOutlet->count() }} Jenis Tiket
                </div>
            </div>

        </div>

        <div class="outlet-wahana-list">

            @forelse($daftarWahanaOutlet as $wahana)

                <span class="outlet-wahana-item">
                    {{ $wahana->nama_wahana }}

                    @if($wahana->status !== 'Tersedia')
                        (Tidak Tersedia)
                    @endif
                </span>

            @empty

                <span class="muted">
                    Belum ada tiket yang ditugaskan
                    ke outlet ini.
                </span>

            @endforelse

        </div>

    </section>


    {{-- STATISTIK OUTLET KASIR --}}

    <section class="outlet-stats">

        <div class="outlet-stat-card">

            <div class="outlet-stat-label">
                Pesanan Hari Ini
            </div>

            <div class="outlet-stat-value">
                {{ number_format(
                    $statistikOutlet['pesanan_hari_ini'],
                    0, ',', '.'
                ) }}
            </div>

            <div class="outlet-stat-note">
                Berdasarkan tanggal pembelian
            </div>

        </div>

        <div class="outlet-stat-card">

            <div class="outlet-stat-label">
                Menunggu Pembayaran
            </div>

            <div class="outlet-stat-value">
                {{ number_format(
                    $statistikOutlet['menunggu_pembayaran'],
                    0, ',', '.'
                ) }}
            </div>

            <div class="outlet-stat-note">
                Seluruh pesanan belum dibayar
            </div>

        </div>

        <div class="outlet-stat-card">

            <div class="outlet-stat-label">
                Tiket Digunakan Hari Ini
            </div>

            <div class="outlet-stat-value"
                style="color:#8fc99a;">

                {{ number_format(
                    $statistikOutlet['tiket_digunakan'],
                    0, ',', '.'
                ) }}

            </div>

            <div class="outlet-stat-note">
                Tiket berhasil divalidasi
            </div>

        </div>

        <div class="outlet-stat-card">

            <div class="outlet-stat-label">
                Tiket Belum Digunakan Hari Ini
            </div>

            <div class="outlet-stat-value">
                {{ number_format(
                    $statistikOutlet['tiket_belum_digunakan'],
                    0, ',', '.'
                ) }}
            </div>

            <div class="outlet-stat-note">
                Tiket lunas untuk kunjungan hari ini
            </div>

        </div>

    </section>

    @if(session('success'))
        <div class="panel" style="margin-bottom:15px;color:#8fc99a;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="panel" style="margin-bottom:15px;color:#eb9292;">
            {{ session('error') }}
        </div>
    @endif

    <section class="panel">

        <form method="GET"
              action="{{ route('kasir.wahana.satuan.index') }}"
              class="filters">

            <input
                class="search"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Nama pemesan / nomor WhatsApp">

            <select name="status">
                <option value="">Semua Status</option>

                @foreach([
                    'Menunggu Pembayaran',
                    'Menunggu Pengambilan',
                    'Lunas',
                    'Selesai',
                    'Batal',
                    'Pembayaran Gagal',
                    'Refund Diproses',
                    'Refund Berhasil'
                ] as $pilihan)

                    <option value="{{ $pilihan }}"
                        @selected($status === $pilihan)>
                        {{ match ($pilihan) {
                            'Menunggu Pengambilan' => 'Pembayaran Berhasil',
                            default => $pilihan,
                        } }}
                    </option>
                @endforeach
            </select>

            <button class="btn" type="submit">Cari</button>

            <a href="{{ route('kasir.wahana.satuan.index') }}"
               class="btn outline">
                Reset
            </a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal Pembelian</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Pemesan</th>
                        <th>No. WhatsApp</th>
                        <th>Wahana</th>
                        <th>Jumlah</th>
                        <th>Subtotal Outlet</th>
                        <th>Pembayaran</th>
                        <th>Penggunaan</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanans as $pesanan)
                        @php
                            $dibayar = in_array(
                                $pesanan->status,
                                ['Menunggu Pengambilan', 'Lunas', 'Selesai'],
                                true
                            );

                            $gagal = in_array(
                                $pesanan->status,
                                ['Batal', 'Pembayaran Gagal'],
                                true
                            );

                            $adaRefund = $pesanan->details->contains(
                                fn ($detail) => (int) $detail->qty_refund > 0
                            );

                            $refundDiproses = $pesanan->isRefundDiproses();

                            $refundBerhasil = $pesanan->isRefundBerhasil()
                                || $adaRefund;

                            $terkunciRefund = $pesanan->isTerkunciRefund()
                                || $adaRefund;

                            $adaReschedule = $pesanan->details->contains(
                                fn ($detail) => $detail->riwayatPerubahanPesanans
                                    ->contains('jenis_perubahan', 'Reschedule')
                            );
                        @endphp

                        <tr>
                            <td>
                                {{ $pesanan->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @forelse(
                                    $pesanan->details->map(
                                        fn ($detail) => $detail->tanggal_kunjungan?->format('d/m/Y')
                                            ?? 'Belum tersedia'
                                    )->unique() as $tanggal
                                )
                                    <div class="tanggal-kunjungan">
                                        {{ $tanggal }}
                                    </div>
                                @empty
                                    <span class="muted">Belum tersedia</span>
                                    @endforelse

                                    @if($adaReschedule && !$adaRefund)
                                        <div style="margin-top:6px;">
                                            <span class="badge"
                                                style="background:rgba(96,145,205,.12);
                                                    color:#a8c8ef;
                                                    border:1px solid rgba(96,145,205,.25);">
                                                Reschedule
                                            </span>
                                        </div>
                                    @endif
                            </td>

                            <td class="name" data-label="Pemesan">
                                {{ $pesanan->nama_pelanggan }}
                            </td>

                            <td>{{ $pesanan->no_wa }}</td>

                            <td>
                                @foreach($pesanan->details as $detail)
                                    <div class="detail-item">
                                        {{ $detail->tiketWahana?->nama_wahana ?? 'Wahana' }}
                                    </div>
                                @endforeach
                            </td>

                            <td>
                                {{ $pesanan->details->sum('qty') }} tiket
                            </td>

                            <td>
                                Rp {{ number_format(
                                    $pesanan->details->sum('subtotal'), 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                <span class="badge {{
                                    $refundDiproses
                                        ? ''
                                        : ($refundBerhasil || $gagal
                                            ? 'danger'
                                            : ($dibayar ? 'success' : ''))
                                }}">

                                    {{ $refundDiproses
                                        ? 'Refund Diproses'
                                        : ($refundBerhasil
                                            ? 'Refund Berhasil'
                                            : ($dibayar
                                                ? 'Pembayaran Berhasil'
                                                : $pesanan->status)) }}

                                </span>
                            </td>

                            <td>
                                @php
                                    $totalDibeli = (int) $pesanan->details->sum('qty');
                                    $totalTerpakai = (int) $pesanan->details->sum('qty_terpakai');
                                    $totalRefund = (int) $pesanan->details->sum('qty_refund');

                                    $totalSisa = max(
                                        0,
                                        $totalDibeli - $totalTerpakai - $totalRefund
                                    );
                                @endphp

                                <div class="detail-item">
                                    <strong>{{ $totalTerpakai }} / {{ $totalDibeli }}</strong>
                                    tiket digunakan
                                </div>

                                @php
                                    $totalHangus = (int) $pesanan->details->sum(
                                        fn ($detail) => $detail->qty_hangus
                                    );
                                @endphp

                                @if($refundDiproses)

                                    <span class="badge">
                                        Tiket Dikunci Sementara
                                    </span>

                                @elseif($totalRefund > 0)

                                    <span class="badge danger">
                                        {{ $totalRefund }} Tiket Di-refund
                                    </span>

                                @elseif($refundBerhasil)

                                    <span class="badge danger">
                                        Tiket Tidak Aktif - Refund
                                    </span>

                                @elseif($gagal)

                                    <span class="badge danger">
                                        Tiket Tidak Aktif
                                    </span>

                                @elseif(!$dibayar)

                                    <span class="badge">
                                        Menunggu Pembayaran
                                    </span>

                                @elseif($totalDibeli > 0 && $totalTerpakai === $totalDibeli)

                                    <span class="badge success">
                                        ✓ Semua Tiket Sudah Digunakan
                                    </span>

                                @elseif($totalHangus > 0)

                                    <span class="badge danger">
                                        {{ $totalHangus }} Tiket Hangus
                                    </span>
                                @elseif($totalTerpakai > 0)

                                    <span class="badge">
                                        Sebagian Digunakan
                                    </span>
                                @else
                                    <span class="badge">
                                        Belum Digunakan
                                    </span>
                                @endif


                            </td>

                            <td>
                                <details class="detail">
                                    <summary>Lihat Detail</summary>

                                    <div class="detail-box">
                                        <strong>Rincian Tiket</strong>

                                        
                                    @foreach($pesanan->details as $detail)
                                        @php
                                            $qtyDibeli = (int) $detail->qty;
                                            $qtyTerpakai = (int) ($detail->qty_terpakai ?? 0);
                                            $qtyRefund = (int) ($detail->qty_refund ?? 0);

                                            $qtySisa = $detail->sisa_tiket;

                                            $riwayatReschedule = $detail->riwayatPerubahanPesanans
                                                ->where('jenis_perubahan', 'Reschedule');

                                            $riwayatRefund = $detail->riwayatPerubahanPesanans
                                                ->where('jenis_perubahan', 'Refund');

                                            $tanggalKunjungan = $detail->tanggal_kunjungan;

                                            $hariIni = now('Asia/Jakarta')->toDateString();

                                            $tanggalSesuai = $tanggalKunjungan
                                                && $tanggalKunjungan->format('Y-m-d') === $hariIni;

                                            $sudahSelesai = $detail->status_item === 'Selesai';

                                            $pembayaranLunas = in_array(
                                                $pesanan->status,
                                                ['Menunggu Pengambilan', 'Lunas'],
                                                true
                                            );
                                        @endphp

                                        <div class="detail-item"
                                            style="padding:15px 0;border-bottom:1px solid rgba(226,201,151,.18);">

                                            <strong style="color:var(--gold);">
                                                {{ $detail->tiketWahana?->nama_wahana ?? 'Wahana' }}
                                            </strong>

                                            <div style="margin-top:9px;line-height:1.9;">

                                                <div>
                                                    Tanggal kunjungan:
                                                    <strong>
                                                        {{ $tanggalKunjungan
                                                            ? $tanggalKunjungan->format('d/m/Y')
                                                            : 'Belum tersedia' }}
                                                    </strong>
                                                </div>

                                                <div>
                                                    Jumlah dibeli:
                                                    <strong>{{ $qtyDibeli }} tiket</strong>
                                                </div>

                                                <div>
                                                    Sudah digunakan:
                                                    <strong>{{ $qtyTerpakai }} tiket</strong>
                                                </div>

                                                <div>
                                                    Belum digunakan:
                                                    <strong>{{ $qtySisa }} tiket</strong>
                                                </div>

                                                <div>
                                                    Tiket di-refund:
                                                    <strong style="color:#eb9292;">
                                                        {{ $qtyRefund }} tiket
                                                    </strong>
                                                </div>

                                                <div>
                                                    Tiket hangus:
                                                    <strong style="color:#eb9292;">
                                                        {{ $detail->qty_hangus }} tiket
                                                    </strong>
                                                </div>

                                                <div>
                                                    Tiket tersedia:
                                                    <strong style="color:var(--gold);">
                                                        {{ ($terkunciRefund || !$dibayar || $gagal)
                                                            ? 0
                                                            : $detail->qty_tersedia }} tiket
                                                    </strong>
                                                </div>


                                                <div>
                                                    Subtotal:
                                                    Rp {{ number_format(
                                                        $detail->subtotal,
                                                        0,
                                                        ',',
                                                        '.'
                                                    ) }}
                                                </div>

                                            </div>

                                            <div style="margin-top:12px;">
                                                @if($refundDiproses)

                                                    <div class="ticket-change-box refund">

                                                        <div class="ticket-change-title">
                                                            Refund Sedang Diproses
                                                        </div>

                                                        <div>
                                                            Tiket dikunci sementara oleh sistem.
                                                            Tiket tidak dapat digunakan sampai
                                                            proses refund selesai.
                                                        </div>

                                                        <div style="margin-top:8px;">
                                                            Alasan: {{ $pesanan->alasan_refund }}
                                                        </div>

                                                        <div class="ticket-change-meta">

                                                            Diajukan pada:

                                                            {{ $pesanan->refund_diajukan_pada
                                                                ?->format('d/m/Y H:i') ?? '-' }} WIB

                                                        </div>

                                                    </div>

                                                @endif

                                                @foreach($riwayatReschedule as $riwayat)
                                                <div class="ticket-change-box reschedule">

                                                    <div class="ticket-change-title">
                                                        Tiket Telah Di-reschedule
                                                    </div>

                                                    <div>Tanggal sebelumnya:</div>

                                                    <div class="ticket-change-old">
                                                        {{ $riwayat->tanggal_lama
                                                            ? $riwayat->tanggal_lama
                                                                ->locale('id')
                                                                ->translatedFormat('d F Y')
                                                            : '-' }}
                                                    </div>

                                                    <div style="margin-top:6px;">
                                                        Tanggal kunjungan baru:
                                                    </div>

                                                    <div class="ticket-change-new">
                                                        {{ $riwayat->tanggal_baru
                                                            ? $riwayat->tanggal_baru
                                                                ->locale('id')
                                                                ->translatedFormat('d F Y')
                                                            : '-' }}
                                                    </div>

                                                    <div style="margin-top:8px;">
                                                        Alasan: {{ $riwayat->alasan }}
                                                    </div>

                                                    <div class="ticket-change-meta">

                                                        Diproses oleh:
                                                        {{ $riwayat->nama_admin }}

                                                        <div>
                                                            {{ $riwayat->diproses_pada
                                                                ? $riwayat->diproses_pada->format('d/m/Y H:i')
                                                                : '-' }} WIB
                                                        </div>

                                                    </div>

                                                </div>

                                            @endforeach


                                            @foreach($riwayatRefund as $riwayat)

                                                <div class="ticket-change-box refund">

                                                    <div class="ticket-change-title">
                                                        Refund Berhasil
                                                    </div>

                                                    <div>
                                                        Jumlah tiket di-refund:
                                                        <strong>
                                                            {{ $riwayat->qty_refund }} tiket
                                                        </strong>
                                                    </div>

                                                    <div>
                                                        Nominal pengembalian:

                                                        <strong>
                                                            Rp {{ number_format(
                                                                $riwayat->nominal_refund,
                                                                0,
                                                                ',',
                                                                '.'
                                                            ) }}
                                                        </strong>
                                                    </div>

                                                    <div style="margin-top:8px;">
                                                        Alasan: {{ $riwayat->alasan }}
                                                    </div>

                                                    <div class="ticket-change-meta">

                                                        Diproses oleh:
                                                        {{ $riwayat->nama_admin }}

                                                        <div>
                                                            {{ $riwayat->diproses_pada
                                                                ? $riwayat->diproses_pada->format('d/m/Y H:i')
                                                                : '-' }} WIB
                                                        </div>

                                                    </div>

                                                </div>

                                            @endforeach

                                            @if($refundDiproses)

                                                <span class="badge">
                                                    Tiket Dikunci Sementara
                                                </span>

                                                @elseif($qtyRefund > 0 && $qtySisa === 0)

                                                    <span class="badge danger">
                                                        Tiket Telah Di-refund
                                                    </span>

                                                @elseif($refundBerhasil)

                                                    <span class="badge danger">
                                                        Tiket Tidak Aktif - Refund
                                                    </span>

                                                @elseif($gagal)

                                                    <span class="badge danger">
                                                        Tiket Tidak Aktif
                                                    </span>

                                                @elseif(!$dibayar)

                                                    <span class="badge">
                                                        Menunggu Pembayaran
                                                    </span>

                                                @elseif($qtyDibeli > 0 && $qtyTerpakai === $qtyDibeli)

                                                    <span class="badge success">
                                                        ✓ Semua Tiket Sudah Digunakan
                                                    </span>

                                                @elseif($detail->qty_hangus > 0)

                                                    <span class="badge danger">
                                                        {{ $detail->qty_hangus }} Tiket Hangus
                                                    </span>

                                                @elseif($qtyTerpakai > 0)

                                                    <span class="badge">
                                                        Sebagian Digunakan
                                                    </span>

                                                @else

                                                    <span class="badge">
                                                        Belum Digunakan
                                                    </span>

                                                @endif

                                            </div>

                                            @if(
                                                !$sudahSelesai
                                                && $qtySisa > 0
                                                && !$gagal
                                                && !$detail->refund_penuh
                                                && !$terkunciRefund
                                            )

                                                @if(!$tanggalKunjungan)

                                                    <div style="margin-top:12px;">
                                                        <span class="badge danger">
                                                            Tanggal kunjungan belum tersedia
                                                        </span>
                                                    </div>

                                                @elseif($tanggalKunjungan->format('Y-m-d') < $hariIni)

                                                    <div style="margin-top:12px;">
                                                        <span class="badge danger">
                                                            Tiket Kedaluwarsa
                                                        </span>
                                                    </div>

                                                @elseif($tanggalKunjungan->format('Y-m-d') > $hariIni)

                                                    <div style="margin-top:12px;">
                                                        <span class="badge">
                                                            Belum Tanggal Kunjungan
                                                        </span>
                                                    </div>

                                                @elseif(!$pembayaranLunas)

                                                    <div style="margin-top:12px;">
                                                        <span class="badge danger">
                                                            Menunggu Konfirmasi Pembayaran
                                                        </span>
                                                    </div>

                                                @elseif($tanggalSesuai)

                                                    <form
                                                        method="POST"
                                                        action="{{ route(
                                                            'kasir.wahana.satuan.gunakan',
                                                            $detail->id_detail_pesanan
                                                        ) }}"
                                                        style="margin-top:14px;"
                                                        data-ticket-name="{{ $detail->tiketWahana?->nama_wahana ?? 'Wahana' }}"
                                                        onsubmit="return bukaModalTiket(event, this)"
                                                    >
                                                        @csrf

                                                        <label
                                                            for="qty_digunakan_{{ $detail->id_detail_pesanan }}"
                                                            style="display:block;margin-bottom:8px;color:var(--muted);"
                                                        >
                                                            Jumlah tiket digunakan sekarang
                                                        </label>

                                                        <input
                                                            type="number"
                                                            id="qty_digunakan_{{ $detail->id_detail_pesanan }}"
                                                            name="qty_digunakan"
                                                            min="1"
                                                            max="{{ $qtySisa }}"
                                                            value="1"
                                                            required
                                                            style="width:100%;margin-bottom:10px;"
                                                        >

                                                        <button type="submit" class="btn">
                                                            Konfirmasi Penggunaan
                                                        </button>

                                                    </form>

                                                @endif

                                            @endif

                                        </div>
                                    @endforeach


                                        <div class="detail-item">
                                            <strong>Status pembayaran:</strong>
                                            {{ $refundDiproses
                                                ? 'Refund Sedang Diproses'
                                                : ($refundBerhasil
                                                    ? 'Refund Berhasil'
                                                    : match ($pesanan->status) {
                                                        'Menunggu Pembayaran' => 'Belum Dibayar',
                                                        'Menunggu Pengambilan', 'Lunas' => 'Sudah Dibayar',
                                                        'Selesai' => 'Sudah Dibayar',
                                                        default => $pesanan->status,
                                                    })
                                            }}
                                            @if(
                                                $pesanan->status === 'Menunggu Pembayaran'
                                                && $pesanan->metode_pembayaran === 'QRIS'
                                                && !$terkunciRefund
                                            )
                                                <form
                                                    method="POST"
                                                    action="{{ route(
                                                        'kasir.wahana.satuan.cek-pembayaran',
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
                                    </div>
                                </details>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="empty">
                                Belum ada pesanan wahana satuan.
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
                dari {{ $pesanans->total() }} pesanan
            </span>

            <div>
                @if(!$pesanans->onFirstPage())
                    <a href="{{ $pesanans->previousPageUrl() }}">
                        Sebelumnya
                    </a>
                @endif

                @if($pesanans->hasMorePages())
                    <a href="{{ $pesanans->nextPageUrl() }}">
                        Berikutnya
                    </a>
                @endif
            </div>
        </div>
    </section>
</main>
<dialog
    id="ticketConfirmModal"
    class="ticket-modal"
    aria-labelledby="ticketModalTitle"
>
    <div class="ticket-modal-icon">
        ✓
    </div>

    <h2 id="ticketModalTitle">
        Konfirmasi Penggunaan Tiket
    </h2>

    <p>
        Pastikan jumlah tiket yang akan
        digunakan sudah sesuai.
    </p>

    <div class="ticket-modal-info">

        <div
            id="ticketModalName"
            class="ticket-modal-name">
        </div>

        <div
            id="ticketModalQty"
            class="ticket-modal-qty">
        </div>

        <p style="margin:0;">
            Jumlah tiket yang akan digunakan
        </p>

    </div>

    <p>
        Tiket yang sudah digunakan
        tidak dapat digunakan kembali.
    </p>

    <div class="ticket-modal-actions">

        <button
            type="button"
            class="btn outline"
            id="ticketModalCancel">
            Batal
        </button>

        <button
            type="button"
            class="btn"
            id="ticketModalConfirm">
            Konfirmasi
        </button>

    </div>
</dialog>

<script>
    const ticketModal = document.getElementById(
        'ticketConfirmModal'
    );

    const ticketModalConfirm = document.getElementById(
        'ticketModalConfirm'
    );

    let activeTicketForm = null;

    function bukaModalTiket(event, form) {
        event.preventDefault();

        if (!form.reportValidity()) {
            return false;
        }

        const input = form.querySelector(
            '[name="qty_digunakan"]'
        );

        if (!input) {
            return false;
        }

        activeTicketForm = form;

        document.getElementById(
            'ticketModalName'
        ).textContent = form.dataset.ticketName || 'Wahana';

        document.getElementById(
            'ticketModalQty'
        ).textContent = input.value + ' Tiket';

        ticketModalConfirm.disabled = false;
        ticketModalConfirm.textContent = 'Konfirmasi';

        ticketModal.showModal();

        return false;
    }

    document.getElementById(
        'ticketModalCancel'
    ).addEventListener('click', function () {
        ticketModal.close();
    });

    ticketModal.addEventListener('close', function () {
        activeTicketForm = null;
    });

    ticketModalConfirm.addEventListener(
        'click',
        function () {
            if (!activeTicketForm) {
                return;
            }

            if (!activeTicketForm.reportValidity()) {
                ticketModal.close();
                return;
            }

            this.disabled = true;
            this.textContent = 'Memproses...';

            HTMLFormElement.prototype.submit.call(
                activeTicketForm
            );
        }
    );
</script>
</body>
</html>
