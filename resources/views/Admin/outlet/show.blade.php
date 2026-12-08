
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Detail Outlet Wahana — Admin Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #0a0a0a;
            color: #f8f4ed;
            font-family: 'Inter', sans-serif;

        
            font-size: 15px;
            line-height: 1.65;
        }

        .outlet-main {
            margin-left: var(--admin-sidebar-width, 280px);

            min-height: 100vh;
        
            padding: 52px 54px 70px;
        }

        /* BACK BUTTON */

        .outlet-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #c9b18b;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 28px;
            transition: .2s ease;
        }

        .outlet-back:hover {
            color: #e2c997;
            transform: translateX(-3px);
        }

        /* HEADER */

        .outlet-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;

        
            margin-bottom: 36px;
        }


        .outlet-title {
            font-family: 'Playfair Display', Georgia, serif;


        
            font-size: clamp(38px, 4vw, 58px);
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -1.4px;
            margin: 0 0 12px;
            color: #f8f4ed;
        }

        .outlet-description {
            color: #a89988;

            margin: 0;
        
            font-size: 16px;
            max-width: 720px;
            line-height: 1.75;
        }

        .outlet-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            background: linear-gradient(135deg, #e2c997, #d4b384);
            color: #111;
            border: none;

            text-decoration: none;
            white-space: nowrap;
            transition: .2s ease;
        
            border-radius: 999px;
            font-size: 15px;
            font-weight: 800;
            padding: 14px 24px;
        }

        .outlet-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(226,201,151,.12);
        }

        /* OUTLET PROFILE */

        .outlet-profile {
            padding: 28px;

            border: 1px solid rgba(226,201,151,.2);

            margin-bottom: 26px;
        
            background: #121212;
            border-radius: 28px;
        }

        .outlet-profile-top {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .outlet-profile-icon {
            width: 76px;
            height: 76px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: rgba(226,201,151,.08);
            border: 1px solid rgba(226,201,151,.18);
            color: #e2c997;
            font-size: 30px;
        }

        .outlet-profile-name {
            margin: 0 0 10px;
        
            font-family: 'Inter', sans-serif;
            font-size: 24px;
            font-weight: 800;
        }

        .outlet-profile-description {
            color: #a89988;
            font-size: 13px;
            line-height: 1.8;
            margin: 20px 0;
            overflow-wrap: anywhere;
        }

        .outlet-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .outlet-status.active {
            color: #7fc995;
            background: rgba(127,201,149,.09);
            border: 1px solid rgba(127,201,149,.16);
        }

        .outlet-status.inactive {
            color: #ef9999;
            background: rgba(239,153,153,.08);
            border: 1px solid rgba(239,153,153,.16);
        }

        .outlet-status i {
            font-size: 6px;
        }

        /* INFORMATION GRID */

        .outlet-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            padding-top: 22px;
            border-top: 1px solid rgba(226,201,151,.12);
        }

        .outlet-info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .outlet-info-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(226,201,151,.07);
            border-radius: 12px;
            color: #e2c997;
        }

        .outlet-info-label {
            display: block;
            color: #a89988;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .outlet-info-value {
            display: block;
            font-size: 15px;
            color: #f8f4ed;
            font-weight: 600;
        }

        .outlet-info-small {
            display: block;
            font-size: 11px;
            color: #a89988;
            margin-top: 6px;
            overflow-wrap: anywhere;
        }

        .outlet-info-number {
            font-size: 26px;
            font-weight: 700;
            color: #e2c997;
        }

        /* TICKET TABLE */

        .outlet-table-card {
            overflow: hidden;
        
            background: #121212;
            border: 1px solid rgba(226,201,151,.12);
            border-radius: 22px;
        }

        .outlet-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 24px;
            border-bottom: 1px solid rgba(226,201,151,.1);
        }

        .outlet-table-header h2 {
            margin: 0 0 7px;
        
            font-family: 'Inter', sans-serif;
            font-size: 20px;
            font-weight: 800;
        }

        .outlet-table-header p {
            color: #a89988;
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .outlet-table-count {
            font-size: 12px;
            color: #e2c997;
            white-space: nowrap;
        }

        .outlet-table-scroll {
            overflow-x: auto;
        }

        .outlet-table {
            width: 100%;
            min-width: 680px;
            border-collapse: collapse;
            text-align: left;
        }

        .outlet-table th {
            padding: 18px 20px;
            background: #191919;


            text-transform: uppercase;

            white-space: nowrap;
        
            color: #e2c997;
            font-weight: 800;
            letter-spacing: .7px;
            font-size: 12px;
        }

        .outlet-table td {
            border-top: 1px solid rgba(255,255,255,.055);

            vertical-align: middle;
        
            font-size: 14px;
            padding: 20px 22px;
        }

        .outlet-table tbody tr:hover {
            background: rgba(226,201,151,.025);
        }

        .outlet-ticket-name {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .outlet-ticket-image {
            width: 66px;
            height: 56px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid rgba(226,201,151,.15);
        }

        .outlet-ticket-placeholder {
            width: 66px;
            height: 56px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #24211c;
            border-radius: 10px;
            color: #e2c997;
            font-size: 20px;
        }

        .outlet-ticket-name strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
        }

        .outlet-ticket-description {
            display: block;
            color: #a89988;
            font-size: 11px;
            margin-top: 6px;
            line-height: 1.6;
        }

        .outlet-category {
            display: inline-flex;
            padding: 7px 12px;
            border-radius: 8px;
            color: #e2c997;
            background: rgba(226,201,151,.08);
            font-size: 11px;
            font-weight: 600;
        }

        .outlet-category.htm {
            color: #e2c997;
            border: 1px solid rgba(226,201,151,.3);
        }

        .outlet-price {
            color: #e2c997;
            font-weight: 700;
            white-space: nowrap;
        }

        .outlet-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            border: 1px solid rgba(226,201,151,.15);

            background: rgba(226,201,151,.05);
            color: #e2c997;
            text-decoration: none;
            transition: .2s ease;
        
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }

        .outlet-action-btn:hover {
            background: rgba(226,201,151,.15);
        }

        /* EMPTY STATE */

        .outlet-empty {
            padding: 65px 20px;
            text-align: center;
        }

        .outlet-empty-icon {
            width: 72px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border-radius: 20px;
            background: rgba(226,201,151,.08);
            border: 1px solid rgba(226,201,151,.15);
            color: #e2c997;
            font-size: 28px;
        }

        .outlet-empty h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 24px;
            margin: 0 0 12px;
        }

        .outlet-empty p {
            color: #a89988;
            font-size: 13px;
            line-height: 1.8;
            margin: 0 0 22px;
        }

        /* INFORMATION */

        .outlet-note {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 18px 20px;
            margin-top: 24px;
            background: rgba(226,201,151,.045);
            border: 1px solid rgba(226,201,151,.12);
            border-radius: 14px;
        }

        .outlet-note > i {
            color: #e2c997;
            margin-top: 3px;
        }

        .outlet-note strong {
            display: block;
            color: #e2c997;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .outlet-note p {
            color: #a89988;
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        /* RESPONSIVE */

        .outlet-mobile-menu {
            display: none;
        }

        @media (max-width: 900px) {

            .outlet-main {
                margin-left: 0;
                padding: 24px 20px;
            }

            .outlet-mobile-menu {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 44px;
                height: 44px;
                margin-bottom: 22px;
                border: 1px solid rgba(226,201,151,.2);
                border-radius: 11px;
                background: #171717;
                color: #e2c997;
                cursor: pointer;
            }

        }

        @media (max-width: 650px) {

            .outlet-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .outlet-info-grid {
                grid-template-columns: 1fr;
            }

            .outlet-profile {
                padding: 20px;
            }

            .outlet-profile-name {
                font-size: 23px;
            }

            .outlet-profile-icon {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }

            .outlet-header .outlet-btn {
                width: 100%;
            }

        }

    
@media (min-width:901px) and (max-width:1280px){.outlet-main{padding:42px 40px 60px}}
</style>

</head>

<body>

    @include('admin.partials.sidebar')

    @php

        $tickets = $outlet->tiketWahanas;

        $totalTickets = $tickets->count();

        $availableTickets = $tickets
            ->where('status', 'Tersedia')
            ->count();

        $unavailableTickets = $tickets
            ->where('status', 'Tidak Tersedia')
            ->count();

    @endphp

    <main class="outlet-main">

        {{-- MOBILE SIDEBAR --}}

        <button
            type="button"
            id="openAdminSidebar"
            class="outlet-mobile-menu"
            aria-label="Buka menu navigasi"
            aria-controls="adminSidebar"
            aria-expanded="false"
        >
            <i class="fas fa-bars"></i>
        </button>

        {{-- BACK BUTTON --}}

        <a
            href="{{ route('admin.outlet.index') }}"
            class="outlet-back"
        >
            <i class="fas fa-arrow-left"></i>
            Kembali ke Daftar Outlet
        </a>

        {{-- HEADER --}}

        <div class="outlet-header">

            <div>

                

                <h1 class="outlet-title">
                    Detail Outlet Wahana
                </h1>

                <p class="outlet-description">
                    Informasi outlet, akun kasir, dan tiket
                    wahana yang dikelola.
                </p>

            </div>

            <a
                href="{{ route('admin.outlet.edit', $outlet->id_outlet) }}"
                class="outlet-btn"
            >
                <i class="fas fa-pen-nib"></i>
                Edit Outlet
            </a>

        </div>

        {{-- PROFIL OUTLET --}}

        <div class="outlet-profile">

            <div class="outlet-profile-top">

                <div class="outlet-profile-icon">
                    <i class="fas fa-store"></i>
                </div>

                <div>

                    <h2 class="outlet-profile-name">
                        {{ $outlet->nama_outlet }}
                    </h2>

                    <span class="outlet-status {{ $outlet->status === 'Aktif' ? 'active' : 'inactive' }}">

                        <i class="fas fa-circle"></i>

                        {{ $outlet->status }}

                    </span>

                </div>

            </div>

            <p class="outlet-profile-description">
                {{ $outlet->deskripsi ?: 'Belum ada deskripsi outlet.' }}
            </p>

            <div class="outlet-info-grid">

                {{-- AKUN KASIR --}}

                <div class="outlet-info-item">

                    <div class="outlet-info-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>

                        <span class="outlet-info-label">
                            Akun Kasir Outlet
                        </span>

                        @if($outlet->kasir)

                            <strong class="outlet-info-value">
                                {{ $outlet->kasir->nama }}
                            </strong>

                            <span class="outlet-info-small">
                                {{ $outlet->kasir->email }}
                            </span>

                        @else

                            <strong class="outlet-info-value">
                                Belum ada akun kasir
                            </strong>

                            <span class="outlet-info-small">
                                Atur melalui menu Edit Outlet
                            </span>

                        @endif

                    </div>

                </div>

                {{-- JUMLAH TIKET --}}

                <div class="outlet-info-item">

                    <div class="outlet-info-icon">
                        <i class="fas fa-ticket"></i>
                    </div>

                    <div>

                        <span class="outlet-info-label">
                            Jumlah Jenis Tiket
                        </span>

                        <strong class="outlet-info-number">
                            {{ $totalTickets }}
                        </strong>

                    </div>

                </div>

                {{-- TANGGAL DIBUAT --}}

                <div class="outlet-info-item">

                    <div class="outlet-info-icon">
                        <i class="fas fa-calendar-days"></i>
                    </div>

                    <div>

                        <span class="outlet-info-label">
                            Tanggal Dibuat
                        </span>

                        <strong class="outlet-info-value">
                            {{ $outlet->created_at?->format('d/m/Y') ?? '-' }}
                        </strong>

                    </div>

                </div>

            </div>

        </div>

        {{-- DAFTAR TIKET OUTLET --}}

        <div class="outlet-table-card">

            <div class="outlet-table-header">

                <div>

                    <h2>Daftar Tiket dalam Outlet</h2>

                    <p>
                        Seluruh tiket yang terhubung dengan
                        {{ $outlet->nama_outlet }}.
                    </p>

                </div>

                <span class="outlet-table-count">
                    {{ $totalTickets }} jenis tiket
                </span>

            </div>

            @if($tickets->isNotEmpty())

                <div class="outlet-table-scroll">

                    <table class="outlet-table">

                        <thead>

                            <tr>
                                <th>No.</th>
                                <th>Nama Tiket</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($tickets as $ticket)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>

                                        <div class="outlet-ticket-name">

                                            @if($ticket->gambar)

                                                <img
                                                    src="{{ $ticket->gambar_url }}"
                                                    alt="{{ $ticket->nama_wahana }}"
                                                    class="outlet-ticket-image"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                >

                                                <div
                                                    class="outlet-ticket-placeholder"
                                                    style="display:none;"
                                                >
                                                    <i class="fas fa-ticket"></i>
                                                </div>

                                            @else

                                                <div class="outlet-ticket-placeholder">
                                                    <i class="fas fa-ticket"></i>
                                                </div>

                                            @endif

                                            <div>

                                                <strong>
                                                    {{ $ticket->nama_wahana }}
                                                </strong>

                                                @if($ticket->ketentuan)

                                                    <span class="outlet-ticket-description">
                                                        {{ \Illuminate\Support\Str::limit(
                                                            $ticket->ketentuan,
                                                            60
                                                        ) }}
                                                    </span>

                                                @endif

                                            </div>

                                        </div>

                                    </td>

                                    <td>

                                        <span class="outlet-category {{ $ticket->kategori === 'HTM' ? 'htm' : '' }}">

                                            {{ $ticket->kategori }}

                                        </span>

                                    </td>

                                    <td>

                                        <span class="outlet-price">

                                            Rp {{ number_format(
                                                $ticket->harga,
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </span>

                                    </td>

                                    <td>

                                        <span class="outlet-status {{ $ticket->status === 'Tersedia' ? 'active' : 'inactive' }}">

                                            <i class="fas fa-circle"></i>

                                            {{ $ticket->status }}

                                        </span>

                                    </td>

                                    <td>

                                        <a
                                            href="{{ route('admin.tiket-wahana.edit', $ticket->id_tiket_wahana) }}"
                                            class="outlet-action-btn"
                                            title="Edit Tiket"
                                            aria-label="Edit tiket"
                                        >
                                            <i class="fas fa-pen-nib"></i>
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                {{-- EMPTY STATE --}}

                <div class="outlet-empty">

                    <div class="outlet-empty-icon">
                        <i class="fas fa-ticket"></i>
                    </div>

                    <h3>Belum Ada Tiket Wahana</h3>

                    <p>
                        Belum ada tiket yang terhubung dengan
                        outlet ini.<br>

                        Pengelompokan tiket dilakukan melalui
                        pengelolaan tiket wahana.
                    </p>

                    <a
                        href="{{ route('admin.tiket-wahana.index') }}"
                        class="outlet-btn"
                    >
                        <i class="fas fa-ticket"></i>
                        Kelola Tiket Wahana
                    </a>

                </div>

            @endif

        </div>

        {{-- INFORMASI PENGELOLAAN --}}

        <div class="outlet-note">

            <i class="fas fa-circle-info"></i>

            <div>

                <strong>
                    Informasi Pengelolaan Outlet
                </strong>

                <p>
                    Daftar tiket pada halaman ini ditampilkan
                    berdasarkan hubungan tiket dengan outlet.
                    Satu outlet dapat mengelola beberapa jenis
                    tiket, termasuk tiket masuk (HTM).
                </p>

            </div>

        </div>

    </main>

</body>

</html>
