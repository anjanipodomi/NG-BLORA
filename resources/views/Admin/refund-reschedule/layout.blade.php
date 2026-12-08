<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Noyo Gimbal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #0a0a0a;
            color: #f8f4ed;
            font-family: 'Inter', sans-serif;
        }

        .refund-main {
            margin-left: var(--admin-sidebar-width, 280px);
            padding: 52px 54px 70px;
            min-height: 100vh;
        }

        .refund-heading {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 4vw, 58px);
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -1.4px;
            margin: 0 0 12px;
            background: linear-gradient(
                135deg,
                #f8f4ed,
                #e2c997,
                #b89a6e
            );
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .refund-subtitle {
            color: #a89988;
            font-size: 16px;
            line-height: 1.75;
            margin-bottom: 36px;
        }

        .muted {
            color: #a89988;
            font-size: 12px;
            line-height: 1.6;
        }

        .refund-card {
            background: linear-gradient(
                145deg,
                #141414,
                #111111
            );
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 28px;
            padding: 30px;
            margin-bottom: 24px;
            min-width: 0;
            overflow: visible;
        }

        .refund-card h2 {
            font-family: 'Inter', sans-serif;
            color: #f8f4ed;
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 22px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin: 28px 0 6px;
        }

        .stat-icon {
            color: #e2c997;
            font-size: 21px;
            margin-bottom: 14px;
        }

        .stat-number {
            color: #e2c997;
            font-size: 30px;
            font-weight: 700;
            margin-top: 10px;
            overflow-wrap: anywhere;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .filter-field {
            min-width: 0;
        }

        .filter-field label {
            display: block;
            color: #d4c9b5;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .refund-input {
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            background: #0d0d0d;
            border: 1px solid #40392e;
            border-radius: 9px;
            color: #f8f4ed;
            color-scheme: dark;
            font-family: inherit;
            font-size: 13px;
        }

        .refund-input:focus {
            outline: none;
            border-color: #e2c997;
        }

        .refund-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 22px;
            min-height: 48px;
            border: 1px solid transparent;
            border-radius: 14px;
            background: linear-gradient(
                135deg,
                #e2c997,
                #d4b384
            );
            color: #151515;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .refund-btn:hover {
            background: #d4b384;
        }

        .btn-outline {
            background: transparent;
            color: #e2c997;
            border-color: #685b42;
        }

        .btn-outline:hover {
            background: rgba(226,201,151,.08);
        }

        .filter-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .refund-table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        .refund-table th,
        .refund-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #292929;
            text-align: left;
            vertical-align: top;
            font-size: 13px;
            line-height: 1.6;
        }

        .refund-table th {
            background: #1d1a16;
            color: #e2c997;
            font-weight: 600;
            white-space: nowrap;
        }

        .refund-table tbody tr:hover {
            background: rgba(226,201,151,.025);
        }

        .ticket-line {
            padding: 8px 0;
            border-bottom: 1px solid #292929;
        }

        .ticket-line:first-child {
            padding-top: 0;
        }

        .ticket-line:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .outlet-label {
            color: #a89988;
            font-size: 11px;
            margin-top: 3px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 7px;
            background: rgba(226,201,151,.12);
            color: #e2c997;
            font-size: 11px;
            font-weight: 600;
            margin: 2px 0;
        }

        .status-success {
            color: #9bc9a7;
            background: rgba(155,201,167,.12);
        }

        .status-danger {
            color: #e39b9b;
            background: rgba(213,138,138,.12);
        }

        .status-info {
            color: #9abbe6;
            background: rgba(154,187,230,.12);
        }

        .status-neutral {
            color: #bcbcbc;
            background: rgba(255,255,255,.07);
        }

        .pagination-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 22px;
        }

        .pagination-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .detail-field {
            padding: 13px 0;
            border-bottom: 1px solid #292929;
        }

        .detail-field:last-child {
            border-bottom: none;
        }

        .detail-value {
            margin-top: 6px;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .notice {
            padding: 15px 18px;
            background: rgba(226,201,151,.06);
            border: 1px solid rgba(226,201,151,.18);
            border-radius: 10px;
            color: #e2c997;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .notice-danger {
            color: #e39b9b;
            background: rgba(213,138,138,.06);
            border-color: rgba(213,138,138,.18);
        }

        .money {
            color: #e2c997;
            font-weight: 600;
            white-space: nowrap;
        }

        .empty-state {
            padding: 40px 20px !important;
            text-align: center !important;
            color: #a89988;
        }

        .empty-state i {
            display: block;
            font-size: 28px;
            margin-bottom: 14px;
            color: #685b42;
        }

        .management-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .management-panel {
            background: #121212;
            border: 1px solid rgba(226,201,151,.12);
            border-radius: 22px;
            padding: 26px;
            min-width: 0;
            overflow: visible;
        }

        .management-panel h3 {
            font-family: 'Inter', sans-serif;
            color: #f8f4ed;
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 14px;
        }

        .management-description {
            color: #a89988;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .management-field {
            margin-bottom: 20px;
        }

        .management-field label {
            display: block;
            color: #d4c9b5;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .management-textarea {
            min-height: 110px;
            resize: vertical;
        }

        .management-confirm {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            margin: 20px 0;
            background: rgba(226,201,151,.04);
            border: 1px solid rgba(226,201,151,.15);
            border-radius: 14px;
            color: #d4c9b5;
            font-size: 13px;
            line-height: 1.7;
            cursor: pointer;
        }

        .management-confirm input {
            margin-top: 4px;
            flex-shrink: 0;
            accent-color: #e2c997;
        }

        .management-submit {
            width: 100%;
            min-height: 46px;
        }

        .management-refund {
            border-color: rgba(213,138,138,.25);
        }

        .management-refund h3 {
            color: #e39b9b;
        }

        .management-refund-amount {
            color: #e2c997;
            font-size: 28px;
            font-weight: 700;
            margin: 12px 0 20px;
        }

        .management-disabled {
            width: 100%;
            padding: 13px;
            background: rgba(213,138,138,.07);
            border: 1px solid rgba(213,138,138,.20);
            border-radius: 9px;
            color: #a89988;
            font-size: 13px;
            line-height: 1.7;
            text-align: center;
        }

        @media (max-width: 1100px) {
            .management-grid {
                grid-template-columns: 1fr;
            }
        }

        .refund-mobile-toggle {
            display: none;
        }

        @media (max-width: 1200px) {

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {

            .refund-main {
                margin-left: 0;
                padding: 85px 20px 35px;
            }

            .refund-mobile-toggle {
                display: flex;
                position: fixed;
                top: 18px;
                left: 18px;
                z-index: 1080;
                width: 44px;
                height: 44px;
                align-items: center;
                justify-content: center;
                background: #151515;
                color: #e2c997;
                border: 1px solid #685b42;
                border-radius: 10px;
                cursor: pointer;
            }
        }

        @media (max-width: 600px) {

            .refund-main {
                padding-left: 14px;
                padding-right: 14px;
            }

            .refund-heading {
                font-size: 32px;
                letter-spacing: -.8px;
            }

            .refund-card {
                padding: 20px;
                border-radius: 20px;
            }

            .management-panel {
                padding: 18px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-number {
                font-size: 24px;
            }

            .filter-grid,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .filter-actions .refund-btn {
                flex: 1;
            }

            .pagination-row {
                justify-content: center;
            }
        }

    </style>

    @stack('styles')

</head>

<body>

    <button
        type="button"
        class="refund-mobile-toggle"
        id="openAdminSidebar"
        aria-label="Buka menu navigasi"
        aria-controls="adminSidebar"
        aria-expanded="false"
    >
        <i class="fas fa-bars"></i>
    </button>

    @include('Admin.partials.sidebar')

    <main class="refund-main">

        @if(session('success'))

            <div class="notice">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="notice notice-danger">
                {{ session('error') }}
            </div>

        @endif

        @if($errors->any())

            <div class="notice notice-danger">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        @yield('content')

    </main>

    @stack('scripts')

</body>
</html>