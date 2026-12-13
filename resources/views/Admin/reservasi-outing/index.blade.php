<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservasi Outing | Noyo Gimbal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body { margin:0; background:#0a0a0a; color:#f8f4ed; font-family:'Inter',sans-serif; font-size:15px; line-height:1.65; }
        .outing-main { margin-left:var(--admin-sidebar-width,280px); padding:52px 54px 70px; min-height:100vh; min-width:0; }
        .outing-heading {
            margin:0 0 12px;
            font-family:'Inter',sans-serif;
            font-size:clamp(36px,4vw,56px);
            font-weight:700;
            line-height:1.08;
            letter-spacing:-.7px;

            background:linear-gradient(
                135deg,
                #e2c997 0%,
                #f8f4ed 50%,
                #b89a6e 100%
            );

            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
        }
        .outing-description { color:#a89988; font-size:16px; margin:0 0 36px; }
        .outing-main .muted { color:#a89988; font-size:13px; }
        .filter-panel { margin-bottom:18px; }
        .outing-filter-grid { display:grid; grid-template-columns:minmax(0,1.15fr) repeat(2,minmax(0,1fr)) auto; gap:12px; align-items:end; }
        .filter-field { display:flex; flex-direction:column; gap:7px; min-width:0; }
        .filter-search { grid-column:1/-1; }
        .filter-field label { color:#a89988; font-size:13px; font-weight:700; }
        .filter-field > input,.search-wrap input,.filter-field select { width:100%; min-width:0; height:54px; padding:0 15px; background:#181818; border:1px solid rgba(226,201,151,.15); border-radius:14px; color:#f8f4ed; font:inherit; font-size:14px; color-scheme:dark; outline:none; }
        .filter-field > input:focus,.search-wrap input:focus,.filter-field select:focus { border-color:#e2c997; box-shadow:0 0 0 3px rgba(226,201,151,.07); }
        .search-wrap input::placeholder,.filter-field > input::placeholder { color:#a89988; }
        .search-wrap { position:relative; min-width:0; }
        .search-wrap input { padding-left:48px; }
        .search-icon { position:absolute; left:18px; top:50%; transform:translateY(-50%); color:#a89988; pointer-events:none; }
        .filter-actions { grid-column:auto; display:flex; justify-content:flex-end; gap:10px; }
        .filter-actions .outing-btn { min-height:54px; white-space:nowrap; }
        .outing-filter-grid .admin-calendar-label { color:#a89988; font-size:13px; font-weight:700; margin-bottom:7px; }
        .outing-filter-grid .admin-calendar-wrapper { min-height:54px; background:#181818; border-color:rgba(226,201,151,.15); border-radius:14px; }
        .outing-filter-grid .admin-calendar-display { min-height:52px; font-size:14px; }
        .outing-filter-grid .admin-calendar-popup { width:350px; max-width:calc(100vw - 40px); z-index:150; }
        @media(max-width:1250px) { .outing-filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        .outing-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:44px; padding:0 18px; border:1px solid transparent; border-radius:14px; background:linear-gradient(135deg,#e2c997,#d4b384); color:#0a0a0a; font-size:14px; font-weight:700; text-decoration:none; cursor:pointer; }
        .outing-btn:hover { background:#d4b384; }
        .btn-outline { background:rgba(226,201,151,.035); color:#e2c997; border-color:rgba(226,201,151,.18); }
        .btn-outline:hover { background:rgba(226,201,151,.1); }
        .table-panel { border:1px solid rgba(226,201,151,.15); border-radius:28px; background:linear-gradient(145deg,#191919,#121212); overflow:hidden; }
        .table-wrapper { width:100%; overflow-x:auto; scrollbar-width:thin; scrollbar-color:#685b42 transparent; }
        .outing-table { width:100%; min-width:1320px; border-collapse:collapse; table-layout:auto; }
        .outing-table th,.outing-table td { text-align:left; padding:17px 12px; border-bottom:1px solid rgba(255,255,255,.06); vertical-align:middle; }
        .outing-table th { color:#a89988; background:rgba(255,255,255,.025); font-size:12px; font-weight:800; letter-spacing:.45px; text-transform:uppercase; line-height:1.45; }
        .outing-table td { color:#d4c9b5; font-size:14px; line-height:1.55; }
        .outing-table td strong { color:#f8f4ed; font-weight:700; }
        .outing-table td:nth-child(3),.outing-table td:nth-child(4),.outing-table td:nth-child(6) { white-space:nowrap; }
        .outing-table td:nth-child(6) { color:#e2c997; font-weight:800; }
        .outing-table td:nth-child(8) { min-width:180px; }
        .outing-table td:nth-child(9) { min-width:145px; }
        .outing-table th:last-child,.outing-table td:last-child { text-align:center; }
        .outing-table tbody tr:hover { background:rgba(226,201,151,.035); }
        .status-badge { display:inline-flex; align-items:center; justify-content:center; padding:7px 11px; border-radius:999px; border:1px solid rgba(226,201,151,.15); background:rgba(226,201,151,.08); color:#e2c997; font-size:12px; font-weight:700; line-height:1.4; margin-bottom:4px; }
        .action-button { display:inline-flex; align-items:center; justify-content:center; width:44px; height:44px; border:1px solid rgba(226,201,151,.15); border-radius:13px; background:rgba(226,201,151,.045); color:#d4c9b5; text-decoration:none; transition:.2s; }
        .action-button:hover { color:#e2c997; border-color:#e2c997; background:rgba(226,201,151,.1); }
        .pagination-row { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:15px 18px; }
        .pagination-row > div { display:flex; align-items:center; flex-wrap:wrap; gap:8px; }
        .pagination-row .outing-btn { min-height:40px; font-size:13px; }
        .sr-only { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
        .admin-mobile-menu-button { display:none; }
        @media(max-width:1199px) { .outing-main { padding:42px 26px 58px; } }
        @media(max-width:900px) { .outing-main { margin-left:0; padding:90px 26px 48px; } .admin-mobile-menu-button { display:flex; position:fixed; top:16px; left:16px; z-index:2000; width:48px; height:48px; align-items:center; justify-content:center; flex-direction:column; gap:5px; border:1px solid rgba(226,201,151,.2); border-radius:14px; background:#181818; color:#e2c997; } .admin-mobile-menu-button span { width:20px; height:2px; background:currentColor; border-radius:99px; } }
        @media(max-width:600px) { .outing-main { padding:78px 15px 36px; } .outing-filter-grid { grid-template-columns:1fr; } .filter-actions .outing-btn { flex:1; } .table-panel { border-radius:20px; } }

        .status-badge.outing-status-pending {
            background: rgba(234, 179, 8, 0.14);
            color: #facc15;
            border: 1px solid rgba(234, 179, 8, 0.30);
        }

        .status-badge.outing-status-scheduled {
            background: rgba(59, 130, 246, 0.14);
            color: #93c5fd;
            border: 1px solid rgba(59, 130, 246, 0.30);
        }

        .status-badge.outing-status-used {
            background: rgba(34, 197, 94, 0.14);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.30);
        }

        .status-badge.outing-status-cancelled {
            background: rgba(239, 68, 68, 0.14);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.30);
        }

        .status-badge.payment-unpaid {
            background: rgba(234,179,8,.14);
            color: #facc15;
            border: 1px solid rgba(234,179,8,.30);
        }

        .status-badge.payment-partial {
            background: rgba(59,130,246,.14);
            color: #93c5fd;
            border: 1px solid rgba(59,130,246,.30);
        }

        .status-badge.payment-paid {
            background: rgba(34,197,94,.14);
            color: #86efac;
            border: 1px solid rgba(34,197,94,.30);
        }

        .status-badge.payment-failed {
            background: rgba(239,68,68,.14);
            color: #fca5a5;
            border: 1px solid rgba(239,68,68,.30);
        }

        .status-badge.payment-refund-process {
            background: rgba(234,179,8,.14);
            color: #facc15;
            border: 1px solid rgba(234,179,8,.30);
        }

        .status-badge.payment-refund-success {
            background: rgba(34,197,94,.14);
            color: #86efac;
            border: 1px solid rgba(34,197,94,.30);
        }

    </style>

</head>

<body>

<button
    type="button"
    class="admin-mobile-menu-button"
    id="openAdminSidebar"
    aria-label="Buka menu navigasi"
    aria-controls="adminSidebar"
    aria-expanded="false"
>
    <span></span>
    <span></span>
    <span></span>
</button>

@include('Admin.partials.sidebar')

<main class="outing-main">

    <h1 class="outing-heading">Reservasi Outing</h1>

    <p class="outing-description">
        Kelola reservasi, pembayaran, dan kunjungan sekolah.
    </p>

    <div class="filter-panel">

<form
        method="GET"
        action="{{ route('admin.reservasi-outing.index') }}"
        class="filter-form outing-filter-grid"
    >

        <div class="filter-field filter-search">

            <label for="search" class="sr-only">Pencarian</label>
            <div class="search-wrap">
                <i class="fas fa-search search-icon" aria-hidden="true"></i>

            <input
                type="text"
                id="search"
                name="search"
                value="{{ $search }}"
                placeholder="Cari sekolah, penanggung jawab, nomor WA, atau Order ID..."
                autocomplete="off"
            >
            </div>

        </div>

        <div class="filter-field calendar-filter">
            @include('Admin.components.calendar', [
                'calendarName' => 'tanggal',
                'calendarLabel' => 'Tanggal Kunjungan',
                'calendarPlaceholder' => 'Pilih tanggal',
                'calendarValue' => $tanggal,
                'calendarRequired' => false,
            ])
        </div>

        <div class="filter-field">

            <label for="status">
                Status Reservasi
            </label>

            <select name="status" id="status">

                <option value="">
                    Semua Status Reservasi
                </option>

                @foreach($statusOptions as $pilihan)

                    <option
                        value="{{ $pilihan }}"
                        @selected($status === $pilihan)
                    >
                        {{ $pilihan }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="filter-field">

            <label for="status_pembayaran">
                Status Pembayaran
            </label>

            <select
                name="status_pembayaran"
                id="status_pembayaran"
            >

                <option value="">
                    Semua Status Pembayaran
                </option>

                @foreach($statusPembayaranOptions as $option)

                    <option
                        value="{{ $option }}"
                        @selected($statusPembayaran === $option)
                    >
                        {{ $option }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="filter-actions">

            <button type="submit" class="outing-btn">
                <i class="fas fa-search"></i>
                Filter
            </button>

            <a
                href="{{ route('admin.reservasi-outing.index') }}"
                class="outing-btn btn-outline"
            >
                <i class="fas fa-rotate-left"></i>
                Reset
            </a>

        </div>

    </form>

    </div>

    <div class="table-panel">

<div class="table-wrapper">

            <table class="outing-table">

                <thead>
                    <tr>
                        <th>Nama Sekolah</th>
                        <th>Penanggung Jawab</th>
                        <th>WhatsApp</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Paket Outing</th>
                        <th>Total Tagihan</th>
                        <th>Skema Pembayaran</th>
                        <th>Status Pembayaran</th>
                        <th>Status Reservasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($reservasis as $reservasi)

                        @php
                            $pesanan = $reservasi->pesanan;

                            $paket = $pesanan?->details
                                ?->first()?->paketBundling;

                            $kelas = match ($reservasi->status_reservasi_label) {
                                'Belum Terjadwal' =>
                                    'outing-status-pending',

                                'Terjadwal' =>
                                    'outing-status-scheduled',

                                'Sudah Digunakan' =>
                                    'outing-status-used',

                                'Reservasi Dibatalkan' =>
                                    'outing-status-cancelled',

                                default => '',
                            };

                            $statusBayar = $reservasi->status_pembayaran;

                            $kelasPembayaran = match ($statusBayar) {
                                'Belum Bayar' =>
                                    'payment-unpaid',

                                'Bayar Sebagian' =>
                                    'payment-partial',

                                'Lunas' =>
                                    'payment-paid',

                                'Pembayaran Gagal' =>
                                    'payment-failed',

                                'Refund Diproses' =>
                                    'payment-refund-process',

                                'Refund Berhasil' =>
                                    'payment-refund-success',

                                default => '',
                            };

                        @endphp

                        <tr>

                            <td>
                                <strong>
                                    {{ $reservasi->nama_sekolah }}
                                </strong>

                                <div class="muted">
                                    {{ $reservasi->jenjang_sekolah }}
                                </div>
                            </td>

                            <td>
                                {{ $pesanan?->nama_pelanggan ?? '-' }}
                            </td>

                            <td>
                                {{ $pesanan?->no_wa ?? '-' }}
                            </td>

                            <td>
                                {{ $reservasi->tanggal_kunjungan?->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $paket?->nama_paket ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($reservasi->total_tagihan, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $reservasi->skema_pembayaran }}
                            </td>

                            <td>
                            
                            <span class="status-badge {{ $kelasPembayaran }}">
                                {{ $statusBayar }}
                            </span>

                            @if($reservasi->isRefundBerhasil() && $reservasi->jenis_refund)

                                <div class="muted" style="margin-top:4px;">
                                    {{ $reservasi->jenis_refund }}
                                </div>

                            @endif

                            <div class="muted">
                                {{ $reservasi->isRefundBerhasil()
                                    ? 'Pembayaran Bersih'
                                    : 'Dibayar' }}:

                                Rp {{ number_format(
                                    $reservasi->total_dibayar,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>

                            <div class="muted">
                                Sisa: Rp {{ number_format(
                                    $reservasi->sisa_pembayaran,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>
                            </td>
                            
                            <td>
                                <span class="status-badge {{ $kelas }}">
                                    {{ $reservasi->status_reservasi_label }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.reservasi-outing.show', $reservasi->id_reservasi) }}"
                                    class="action-button"
                                    title="Detail Reservasi"
                                    aria-label="Detail Reservasi"
                                >
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="10"
                                style="text-align:center;padding:50px;color:#a89988;"
                            >
                                <i
                                    class="fas fa-calendar"
                                    style="font-size:30px;margin-bottom:15px;"
                                ></i>

                                <p>Belum ada reservasi yang ditemukan.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-row">

            <span class="muted">
                Total {{ $reservasis->total() }} reservasi
            </span>

            <div>

                @if($reservasis->previousPageUrl())

                    <a
                        href="{{ $reservasis->previousPageUrl() }}"
                        class="outing-btn btn-outline"
                    >
                        Sebelumnya
                    </a>

                @endif

                <span style="padding:10px;">
                    {{ $reservasis->currentPage() }}
                    /
                    {{ $reservasis->lastPage() }}
                </span>

                @if($reservasis->nextPageUrl())

                    <a
                        href="{{ $reservasis->nextPageUrl() }}"
                        class="outing-btn btn-outline"
                    >
                        Selanjutnya
                    </a>

                @endif

            </div>

        </div>

    </div>

</main>

</body>
</html>