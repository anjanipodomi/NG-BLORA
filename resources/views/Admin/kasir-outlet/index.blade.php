<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Akun Kasir Outlet | Noyo Gimbal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* ==========================================
           ROOT & RESET
        ========================================== */

        :root {
            --background: #0a0a0a;
            --surface: #171717;
            --surface-hover: #1d1b17;
            --accent: #e2c997;
            --accent-dark: #b99a60;
            --text-primary: #f5f5f5;
            --text-muted: #99958e;
            --border: rgba(226, 201, 151, .15);
            --success: #86d9a3;
            --danger: #ef9999;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: #f8f4ed;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            line-height: 1.65;
        }

        button,
        input,
        select {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        /* ==========================================
           MAIN CONTENT
        ========================================== */

        .ko-main {
            margin-left: var(--admin-sidebar-width, 290px);
            min-height: 100vh;
            padding: 52px 54px 70px;
        }

        .ko-container {
            width: 100%;
            max-width: none;
            margin: 0;
        }

        .ko-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            color: var(--text-muted);
            font-size: 12px;
            margin-bottom: 24px;
        }

        .ko-breadcrumb a {
            color: var(--text-muted);
        }

        .ko-breadcrumb a:hover {
            color: var(--accent);
        }

        .ko-breadcrumb .current {
            color: var(--accent);
        }

        .ko-breadcrumb i {
            font-size: 10px;
        }

        /* ==========================================
           PAGE HEADER
        ========================================== */

        .ko-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .ko-header h1 {
            margin: 0 0 12px;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(32px, 3vw, 56px);
            font-weight: 700;
            line-height: 1.2;

            background: linear-gradient(
                135deg,
                #e2c997,
                #f8f4ed
            );

            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .ko-header p {
            margin: 0;
            color: var(--text-muted);
            line-height: 1.7;
        }

        .ko-add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 52px;
            padding: 0 24px;
            background: linear-gradient(
                135deg,
                #e2c997,
                #d4b384
            );
            color: #17130e;
            font-size: 15px;
            font-weight: 800;
            border-radius: 999px;
            white-space: nowrap;
            transition: .2s ease;
        }

        .ko-add-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px
                rgba(185, 154, 96, .18);
        }

        /* ==========================================
           STATISTIC CARDS
        ========================================== */

        .ko-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .ko-stat-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: linear-gradient(
                145deg,
                #1d1a15,
                #151515
            );
        }

        .ko-stat-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(226, 201, 151, .08);
            border: 1px solid var(--border);
            color: var(--accent);
            font-size: 23px;
            flex-shrink: 0;
        }

        .ko-stat-number {
            color: var(--accent);
            font-size: 30px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .ko-stat-label {
            color: var(--text-muted);
            font-size: 13px;
        }

        /* ==========================================
           ALERT
        ========================================== */

        .ko-alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .ko-alert-success {
            color: var(--success);
            background: rgba(134, 217, 163, .07);
            border: 1px solid rgba(134, 217, 163, .2);
        }

        .ko-alert-error {
            color: var(--danger);
            background: rgba(239, 153, 153, .07);
            border: 1px solid rgba(239, 153, 153, .2);
        }

        /* ==========================================
           TABLE CARD
        ========================================== */

        .ko-card {
            background: linear-gradient(
                145deg,
                #151515,
                #121212
            );
            border: 1px solid rgba(226,201,151,.15);
            border-radius: 28px;
            overflow: hidden;
        }

        .ko-card-header {
            padding: 24px;
            border-bottom: 1px solid var(--border);
        }

        .ko-card-header h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 8px;
            color: #f8f4ed;
            font-family: 'Inter', sans-serif;
            font-size: 20px;
            font-weight: 800;
        }

        .ko-card-header p {
            margin: 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        /* ==========================================
           FILTER
        ========================================== */

        .ko-filters {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto auto;
            gap: 14px;
            padding: 0;
            margin-bottom: 24px;
        }

        .ko-search {
            position: relative;
            min-width: 0;
        }

        .ko-search i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-dark);
        }

        .ko-search input,
        .ko-select {
            width: 100%;
            height: 58px;
            min-width: 0;
            background: #111111;
            color: #f8f4ed;
            border: 1px solid rgba(226,201,151,.15);
            border-radius: 14px;
            font-size: 14px;
            outline: none;
        }

        .ko-search input {
            padding: 0 16px 0 43px;
        }

        .ko-search input::placeholder {
            color: var(--text-muted);
        }

        .ko-select {
            padding: 0 14px;
            cursor: pointer;
            color-scheme: dark;
        }

        .ko-select option {
            background: #171717;
            color: var(--text-primary);
        }

        .ko-search input:focus,
        .ko-select:focus {
            border-color: var(--accent-dark);
            box-shadow: 0 0 0 3px
                rgba(185, 154, 96, .08);
        }

        /* ==========================================
           TABLE
        ========================================== */

        .ko-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .ko-table {
            width: 100%;
            min-width: 850px;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        .ko-table th {
            padding: 19px 22px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            background: rgba(255,255,255,.025);
            color: #e2c997;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.25px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .ko-table td {
            padding: 19px 22px;
            border-bottom: 1px solid rgba(255,255,255,.045);
            color: #d4c9b5;
            font-size: 14px;
            vertical-align: middle;
        }

        .ko-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ko-table tbody tr.ko-kasir-row {
            transition: background .25s ease;
        }

        .ko-table tbody tr.ko-kasir-row:hover {
            background: rgba(226,201,151,.035);
        }

        .ko-number {
            color: #a89988;
            font-size: 14px;
        }

        /* ==========================================
           ACCOUNT INFO
        ========================================== */

        .ko-account {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .ko-avatar {
            width: 62px;
            height: 62px;
            border-radius: 16px;
            background: rgba(226,201,151,.055);
            border: 1px solid rgba(226,201,151,.18);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e2c997;
            font-size: 20px;
            flex-shrink: 0;
        }
        .ko-account-name {
            color: #f8f4ed;
            font-size: 15px;
            font-weight: 750;
            line-height: 1.4;
            margin-bottom: 5px;
        }

        .ko-account-email {
            color: #a89988;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .ko-role {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(226,201,151,.07);
            border: 1px solid rgba(226,201,151,.15);
            color: #e2c997;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .ko-outlet-name {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #e2c997;
            font-size: 14px;
            font-weight: 600;
        }

        .ko-outlet-empty {
            color: var(--text-muted);
            font-style: italic;
            font-size: 12px;
        }

        .ko-outlet-inactive {
            display: block;
            margin-top: 7px;
            color: var(--danger);
            font-size: 11px;
        }

        /* ==========================================
           STATUS
        ========================================== */

        .ko-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .ko-status i {
            font-size: 7px;
        }

        .ko-status-assigned {
            color: var(--success);
            background: rgba(134, 217, 163, .08);
            border: 1px solid rgba(134, 217, 163, .15);
        }

        .ko-status-unassigned {
            color: var(--accent);
            background: rgba(226, 201, 151, .08);
            border: 1px solid var(--border);
        }

        /* ==========================================
           ACTION BUTTON
        ========================================== */

        .ko-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ko-action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 37px;
            height: 37px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: rgba(226, 201, 151, .06);
            color: var(--accent);
            transition: .2s;
        }

        .ko-action-button:hover {
            background: var(--accent);
            color: #151515;
        }

        /* ==========================================
           EMPTY STATE
        ========================================== */

        .ko-empty {
            padding: 60px 20px !important;
            text-align: center;
        }

        .ko-empty-icon {
            font-size: 40px;
            color: var(--accent-dark);
            margin-bottom: 18px;
        }

        .ko-empty h3 {
            color: var(--accent);
            margin: 0 0 10px;
            font-size: 18px;
        }

        .ko-empty p {
            color: var(--text-muted);
            margin: 0;
            line-height: 1.7;
        }

        /* ==========================================
           PAGINATION
        ========================================== */

        .ko-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 24px;
        }

        .ko-pagination-info {
            color: var(--text-muted);
            font-size: 12px;
        }

        .ko-pagination-buttons {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .ko-page-button {
            min-width: 35px;
            height: 35px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #111111;
            color: var(--text-primary);
            cursor: pointer;
        }

        .ko-page-button:hover:not(:disabled),
        .ko-page-button.active {
            background: var(--accent);
            color: #151515;
            border-color: var(--accent);
        }

        .ko-page-button:disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        /* ==========================================
           INFORMATION
        ========================================== */

        .ko-information {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 20px;
            margin-top: 24px;
            background: rgba(226, 201, 151, .035);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .ko-information i {
            color: var(--accent);
            margin-top: 5px;
        }

        .ko-information strong {
            color: var(--accent);
        }

        /* ==========================================
           RESPONSIVE
        ========================================== */

        @media (max-width: 1200px) {
            .ko-main {
                padding: 24px;
            }

            .ko-stat-card {
                padding: 18px;
                gap: 12px;
            }

            .ko-stat-icon {
                width: 46px;
                height: 46px;
                font-size: 19px;
            }

            .ko-filters {
                grid-template-columns: 1fr 1fr;
            }

            .ko-search {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 900px) {
            .ko-main {
                margin-left: 0;
                padding: 24px 18px;
            }

            .ko-stats {
                gap: 12px;
            }
        }

        @media (max-width: 600px) {
            .ko-main {
                padding: 20px 14px;
            }

            .ko-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .ko-header h1 {
                font-size: 32px;
                letter-spacing: -.8px;
            }

            .ko-add-button {
                width: 100%;
            }

            .ko-stats {
                grid-template-columns: 1fr;
            }

            .ko-filters {
                grid-template-columns: 1fr;
                padding: 16px;
            }

            .ko-card-header {
                padding: 20px 16px;
            }

            .ko-pagination {
                padding: 18px 16px;
            }
        }

        /* MOBILE SIDEBAR BUTTON */
        .ko-mobile-menu {
            display: none;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            margin-bottom: 24px;

            background: #171717;
            color: var(--accent);

            border: 1px solid var(--border);
            border-radius: 10px;

            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .ko-mobile-menu {
                display: inline-flex;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR ADMIN --}}
    @include('Admin.partials.sidebar')

    @php
        $totalKasir = $kasirs->count();

        $kasirTerhubung = $kasirs
            ->filter(fn ($kasir) => $kasir->outlet !== null)
            ->count();

        $kasirBelumTerhubung =
            $totalKasir - $kasirTerhubung;
    @endphp

    <main class="ko-main">

        <button
            type="button"
            id="openAdminSidebar"
            class="ko-mobile-menu"
            aria-label="Buka menu navigasi"
            aria-controls="adminSidebar"
            aria-expanded="false"
        >
            <i class="fas fa-bars"></i>
            Menu
        </button>

        <div class="ko-container">

            {{-- BREADCRUMB --}}

            <div class="ko-breadcrumb">

                <a href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>

                <i class="fas fa-chevron-right"></i>

                <span>Manajemen Akun</span>

                <i class="fas fa-chevron-right"></i>

                <span class="current">
                    Akun Kasir Outlet
                </span>

            </div>


            {{-- PAGE HEADER --}}

            <div class="ko-header">

                <div>
                    <h1>Kelola Akun Kasir Outlet</h1>

                    <p>
                        Kelola akun kasir dan penempatan
                        outlet wahana Noyo Gimbal.
                    </p>
                </div>

                <a href="{{ route('admin.kasir-outlet.create') }}"
                   class="ko-add-button">

                    <i class="fas fa-plus"></i>

                    Tambah Kasir

                </a>

            </div>


            {{-- FLASH MESSAGE --}}

            @if(session('success'))

                <div class="ko-alert ko-alert-success">

                    <i class="fas fa-circle-check"></i>

                    {{ session('success') }}

                </div>

            @endif

            @if(session('error'))

                <div class="ko-alert ko-alert-error">

                    <i class="fas fa-circle-exclamation"></i>

                    {{ session('error') }}

                </div>

            @endif



                {{-- FILTER --}}

                <div class="ko-filters">

                    <div class="ko-search">

                        <i class="fas fa-search"></i>

                        <input
                            type="search"
                            id="searchKasir"
                            aria-label="Cari akun kasir"
                            placeholder="Cari nama, email, atau outlet..."
                        >

                    </div>

                    <select
                        id="filterPenempatan"
                        class="ko-select"
                        aria-label="Filter penempatan outlet"
                    >

                        <option value="">
                            Semua Penempatan
                        </option>

                        <option value="assigned">
                            Memiliki Outlet
                        </option>

                        <option value="unassigned">
                            Belum Memiliki Outlet
                        </option>

                    </select>

                    <select
                        id="itemsPerPage"
                        class="ko-select"
                        aria-label="Jumlah data per halaman"
                    >

                        <option value="5">5 Data</option>

                        <option value="10" selected>
                            10 Data
                        </option>

                        <option value="25">25 Data</option>

                        <option value="50">50 Data</option>

                    </select>

                </div>


                {{-- TABLE --}}

            <section class="ko-card">

                <div class="ko-table-wrapper">

                    <table class="ko-table">

                        <thead>

                            <tr>
                                <th>No.</th>
                                <th>Nama Kasir</th>
                                <th>Role</th>
                                <th>Outlet Wahana</th>
                                <th>Penempatan</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($kasirs as $kasir)

                                <tr
                                    class="ko-kasir-row"

                                    data-search="{{ $kasir->nama }} {{ $kasir->email }} {{ $kasir->outlet?->nama_outlet ?? '' }}"

                                    data-penempatan="{{ $kasir->outlet ? 'assigned' : 'unassigned' }}"
                                >

                                    {{-- NOMOR --}}

                                    <td class="ko-number">
                                        {{ $loop->iteration }}
                                    </td>


                                    {{-- AKUN --}}

                                    <td>

                                        <div class="ko-account">

                                            <div class="ko-avatar">
                                                <i class="fas fa-user"></i>
                                            </div>

                                            <div>

                                                <div class="ko-account-name">
                                                    {{ $kasir->nama }}
                                                </div>

                                                <div class="ko-account-email">
                                                    {{ $kasir->email }}
                                                </div>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- ROLE --}}

                                    <td>

                                        <span class="ko-role">

                                            <i class="fas fa-id-badge"></i>

                                            Kasir Wahana

                                        </span>

                                    </td>


                                    {{-- OUTLET --}}

                                    <td>

                                        @if($kasir->outlet)

                                            <div class="ko-outlet-name">

                                                <i class="fas fa-store"></i>

                                                {{ $kasir->outlet->nama_outlet }}

                                            </div>

                                            @if(!$kasir->outlet->isAktif())

                                                <span class="ko-outlet-inactive">
                                                    Outlet Nonaktif
                                                </span>

                                            @endif

                                        @else

                                            <span class="ko-outlet-empty">
                                                Belum ditentukan
                                            </span>

                                        @endif

                                    </td>


                                    {{-- STATUS PENEMPATAN --}}

                                    <td>

                                        @if($kasir->outlet)

                                            <span class="ko-status ko-status-assigned">

                                                <i class="fas fa-circle"></i>

                                                Terhubung

                                            </span>

                                        @else

                                            <span class="ko-status ko-status-unassigned">

                                                <i class="fas fa-circle"></i>

                                                Belum Terhubung

                                            </span>

                                        @endif

                                    </td>


                                    {{-- ACTION --}}

                                    <td>

                                        <div class="ko-actions">

                                            <a
                                                href="{{ route('admin.kasir-outlet.edit', $kasir->id_user) }}"
                                                class="ko-action-button"
                                                title="Edit akun kasir"
                                                aria-label="Edit akun kasir"
                                            >

                                                <i class="fas fa-pen"></i>

                                            </a>

                                            @if($kasir->outlet)

                                                <a
                                                    href="{{ route('admin.outlet.show', $kasir->outlet->id_outlet) }}"
                                                    class="ko-action-button"
                                                    title="Lihat detail outlet"
                                                    aria-label="Lihat detail outlet"
                                                >

                                                    <i class="fas fa-store"></i>

                                                </a>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="ko-empty">

                                        <div class="ko-empty-icon">
                                            <i class="fas fa-users-slash"></i>
                                        </div>

                                        <h3>Belum Ada Akun Kasir</h3>

                                        <p>
                                            Tambahkan akun kasir outlet
                                            untuk memulai pengelolaan.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse


                            {{-- SEARCH EMPTY --}}

                            <tr
                                id="searchEmpty"
                                style="display: none;"
                            >

                                <td colspan="6" class="ko-empty">

                                    <div class="ko-empty-icon">
                                        <i class="fas fa-search"></i>
                                    </div>

                                    <h3>Akun Kasir Tidak Ditemukan</h3>

                                    <p>
                                        Coba gunakan kata kunci
                                        atau filter yang berbeda.
                                    </p>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                {{-- PAGINATION --}}

                <div class="ko-pagination">

                    <div
                        id="paginationInfo"
                        class="ko-pagination-info"
                        aria-live="polite"
                    >
                        Menampilkan 0 data
                    </div>

                    <div
                        id="paginationButtons"
                        class="ko-pagination-buttons"
                    ></div>

                </div>

            </section>


            {{-- INFORMATION --}}

            <div class="ko-information">

                <i class="fas fa-circle-info"></i>

                <div>

                    <strong>Informasi Penempatan Kasir</strong>

                    <br>

                    Akun kasir yang baru dibuat belum memiliki
                    outlet secara otomatis. Untuk menentukan
                    outlet yang ditangani, buka menu
                    Outlet Wahana dan pilih akun kasir
                    yang bersangkutan.

                </div>

            </div>

        </div>

    </main>


    {{-- JAVASCRIPT --}}

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const searchKasir =
                    document.getElementById('searchKasir');

                const filterPenempatan =
                    document.getElementById('filterPenempatan');

                const itemsPerPage =
                    document.getElementById('itemsPerPage');

                const searchEmpty =
                    document.getElementById('searchEmpty');

                const paginationInfo =
                    document.getElementById('paginationInfo');

                const paginationButtons =
                    document.getElementById('paginationButtons');

                const kasirRows = Array.from(
                    document.querySelectorAll('.ko-kasir-row')
                );

                let currentPage = 1;


                /* FILTER DATA */

                function getFilteredRows() {

                    const keyword =
                        searchKasir.value.toLowerCase().trim();

                    const penempatan =
                        filterPenempatan.value;

                    return kasirRows.filter(function (row) {

                        const data =
                            (row.dataset.search || '')
                                .toLowerCase();

                        const status =
                            row.dataset.penempatan || '';

                        const cocokKeyword =
                            data.includes(keyword);

                        const cocokPenempatan =
                            penempatan === '' ||
                            status === penempatan;

                        return cocokKeyword &&
                               cocokPenempatan;

                    });
                }


                /* CREATE PAGE BUTTON */

                function createPageButton(
                    label,
                    page,
                    disabled = false,
                    active = false
                ) {

                    const button =
                        document.createElement('button');

                    button.type = 'button';

                    button.className = 'ko-page-button';

                    button.textContent = label;

                    button.disabled = disabled;

                    if (active) {
                        button.classList.add('active');
                        button.setAttribute(
                            'aria-current',
                            'page'
                        );
                    }

                    button.addEventListener(
                        'click',
                        function () {

                            currentPage = page;

                            renderPagination();

                        }
                    );

                    return button;
                }


                /* RENDER PAGINATION */

                function renderPagination() {

                    const filteredRows =
                        getFilteredRows();

                    const perPage =
                        Number(itemsPerPage.value) || 10;

                    const totalData =
                        filteredRows.length;

                    const totalPages =
                        Math.max(
                            1,
                            Math.ceil(totalData / perPage)
                        );

                    currentPage = Math.max(
                        1,
                        Math.min(currentPage, totalPages)
                    );

                    const start =
                        (currentPage - 1) * perPage;

                    const end =
                        Math.min(start + perPage, totalData);


                    kasirRows.forEach(function (row) {

                        row.style.display = 'none';

                    });


                    filteredRows
                        .slice(start, end)
                        .forEach(function (row, index) {

                            row.style.display = '';

                            const numberCell =
                                row.querySelector('.ko-number');

                            if (numberCell) {

                                numberCell.textContent =
                                    start + index + 1;

                            }

                        });


                    searchEmpty.style.display =
                        kasirRows.length > 0 &&
                        totalData === 0
                            ? ''
                            : 'none';


                    paginationInfo.textContent =
                        totalData === 0
                            ? 'Menampilkan 0 data'
                            : 'Menampilkan ' +
                              (start + 1) +
                              '–' +
                              end +
                              ' dari ' +
                              totalData +
                              ' akun kasir';


                    paginationButtons.innerHTML = '';

                    if (totalPages <= 1) {
                        return;
                    }


                    paginationButtons.appendChild(
                        createPageButton(
                            '‹',
                            currentPage - 1,
                            currentPage === 1
                        )
                    );


                    const firstPage =
                        Math.max(1, currentPage - 2);

                    const lastPage =
                        Math.min(totalPages, currentPage + 2);


                    for (
                        let page = firstPage;
                        page <= lastPage;
                        page++
                    ) {

                        paginationButtons.appendChild(
                            createPageButton(
                                page,
                                page,
                                false,
                                page === currentPage
                            )
                        );

                    }


                    paginationButtons.appendChild(
                        createPageButton(
                            '›',
                            currentPage + 1,
                            currentPage === totalPages
                        )
                    );

                }


                /* EVENT LISTENER */

                searchKasir.addEventListener(
                    'input',
                    function () {

                        currentPage = 1;

                        renderPagination();

                    }
                );

                filterPenempatan.addEventListener(
                    'change',
                    function () {

                        currentPage = 1;

                        renderPagination();

                    }
                );

                itemsPerPage.addEventListener(
                    'change',
                    function () {

                        currentPage = 1;

                        renderPagination();

                    }
                );


                /* INITIAL RENDER */

                renderPagination();

            }
        );
    </script>

</body>
</html>