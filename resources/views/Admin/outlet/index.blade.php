
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Outlet Wahana — Admin Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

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

        .outlet-header {
            display: flex;
            justify-content: space-between;

            gap: 24px;

        
            margin-bottom: 36px;
        
            align-items: flex-end;
        }

        .outlet-title {
            margin: 0 0 12px;
            font-family: 'Inter', sans-serif;
            font-size: clamp(36px, 4vw, 56px);
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -.7px;

            background: linear-gradient(
                135deg,
                #e2c997 0%,
                #f8f4ed 50%,
                #b89a6e 100%
            );

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .outlet-description {
            color: #a89988;

            margin: 0;

        
            font-size: 16px;
            max-width: 720px;
            line-height: 1.75;
        }

        .outlet-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            background: linear-gradient(135deg, #e2c997, #d4b384);
            color: #111;
            border: none;

            text-decoration: none;
            white-space: nowrap;
            transition: .25s ease;
        
            border-radius: 999px;
            font-size: 15px;
            font-weight: 800;
            padding: 14px 24px;
        }

        .outlet-btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(226,201,151,.12);
        }

        /* ALERT */

        .outlet-alert {
            padding: 16px 20px;
            margin-bottom: 22px;
            border-radius: 12px;
            border: 1px solid rgba(127,201,149,.22);
            background: rgba(127,201,149,.08);
            color: #7fc995;
            line-height: 1.6;
        }

        .outlet-alert i {
            margin-right: 8px;
        }

        .outlet-alert.error {
            color: #ef9999;
            border-color: rgba(239,153,153,.22);
            background: rgba(239,153,153,.08);
        }

        /* FILTER */

        .outlet-filter {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .outlet-search {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .outlet-search i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #b89a6e;
            font-size: 16px;
            pointer-events: none;
        }

        .outlet-search input {
            width: 100%;
            height: 58px;
            padding: 0 20px 0 52px;
            background: #121212;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 18px;
            color: #f8f4ed;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 400;
            outline: none;
        }

        .outlet-search input::placeholder {
            color: #8d8172;
        }

        .outlet-status-filter-box {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 58px;
            padding: 8px 12px 8px 18px;
            background: #101010;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 18px;
        }

        .outlet-status-filter-box label {
            color: #a89988;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        .outlet-filter select {
            width: 200px;
            height: 40px;
            padding: 0 14px;
            background: #171717;
            border: 1px solid rgba(226,201,151,.14);
            border-radius: 12px;
            color: #f8f4ed;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color-scheme: dark;
            cursor: pointer;
            outline: none;
        }

        .outlet-search input:focus,
        .outlet-filter select:focus {
            border-color: #b89a6e;
        }

        /* TABEL */

        .outlet-table-card {
            overflow: hidden;
        
            background: #121212;
            border: 1px solid rgba(226,201,151,.12);
            border-radius: 22px;
        }

        .outlet-table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 24px;
            border-bottom: 1px solid rgba(226,201,151,.1);
        }

        .outlet-table-header h2 {
            margin: 0;
        
            font-family: 'Inter', sans-serif;
            font-size: 20px;
            font-weight: 800;
        }

        .outlet-table-count {
            font-size: 12px;
            color: #a89988;
        }

        .outlet-table-scroll {
            overflow-x: auto;
        }

        .outlet-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 760px;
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

        .outlet-data-row:hover {
            background: rgba(226,201,151,.025);
        }

        .outlet-name {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .outlet-name-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: rgba(226,201,151,.08);
            color: #e2c997;
        }

        .outlet-name strong {
            display: block;
            color: #f8f4ed;
            font-size: 14px;
            font-weight: 600;
        }

        .outlet-muted {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            color: #a89988;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .outlet-unassigned {
            color: #b5a48d;
            font-size: 12px;
            font-style: italic;
        }

        .outlet-ticket-count {
            color: #e2c997;
            font-weight: 600;
            white-space: nowrap;
        }

        /* STATUS */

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

        /* AKSI */

        .outlet-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .outlet-actions form {
            margin: 0;
        }

        .outlet-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            border: 1px solid rgba(226,201,151,.15);

            background: rgba(226,201,151,.05);
            color: #e2c997;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }

        .outlet-action-btn:hover {
            background: rgba(226,201,151,.15);
            transform: translateY(-2px);
        }

        .outlet-action-btn.danger {
            color: #ef9999;
            border-color: rgba(239,153,153,.15);
            background: rgba(239,153,153,.05);
        }

        .outlet-action-btn.danger:hover {
            background: rgba(239,153,153,.14);
        }

        /* EMPTY STATE */

        .outlet-empty {
            padding: 65px 20px;
            text-align: center;
        }

        .outlet-empty-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            background: rgba(226,201,151,.08);
            color: #e2c997;
            border: 1px solid rgba(226,201,151,.15);
            border-radius: 20px;
            font-size: 28px;
        }

        .outlet-empty h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 24px;
            margin: 0 0 12px;
        }

        .outlet-empty p {
            color: #a89988;
            line-height: 1.8;
            font-size: 13px;
            margin: 0 0 22px;
        }

        /* MODAL KONFIRMASI */

        .outlet-modal {
            display: none;
            position: fixed;
            inset: 0;

            align-items: center;
            justify-content: center;
            padding: 20px;

        
            background: rgba(0,0,0,.82);
            backdrop-filter: blur(8px);
            z-index: 99999;
        }

        .outlet-modal.show {
            display: flex;
        }

        .outlet-modal-card {
            width: 100%;


            border: 1px solid rgba(226,201,151,.2);
            box-shadow: 0 20px 60px rgba(0,0,0,.5);
        
            max-width: 440px;
            padding: 36px;
            text-align: center;
            background: #101010;
            border-radius: 26px;
        }

        .outlet-modal-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;


            font-size: 23px;
            margin-bottom: 18px;
        
            margin: 0 auto 20px;
            width: 62px;
            height: 62px;
            color: #e2c997;
            background: rgba(226,201,151,.08);
            border: 1px solid rgba(226,201,151,.15);
        }

        .outlet-modal-card h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 25px;
            margin: 0 0 12px;
        }

        .outlet-modal-card p {
            color: #a89988;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 24px;
        }

        .outlet-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .outlet-modal-actions button {
            padding: 12px 18px;

            font-family: inherit;

            cursor: pointer;
        
            flex: 1;
            min-height: 50px;
            font-size: 14px;
            font-weight: 800;
            border-radius: 14px;
        }

        .outlet-btn-cancel {
            border: 1px solid rgba(226,201,151,.18);
            background: #202020;
            color: #e2c997;
        }

        .outlet-btn-confirm {

            color: #fff;
        
            background: linear-gradient(135deg,#a64b4b,#743535);
            border: 1px solid rgba(239,153,153,.3);
        }

        /* RESPONSIVE */

        .outlet-mobile-menu {
            display: none;
        }

        @media (max-width: 1100px) {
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

        @media (max-width: 600px) {
            .outlet-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .outlet-filter {
                flex-direction: column;
                align-items: stretch;
            }

            .outlet-status-filter-box {
                width: 100%;
            }

            .outlet-filter select {
                flex: 1;
                width: 100%;
                min-width: 0;
            }

            .outlet-header .outlet-btn-add {
                width: 100%;
            }

            .outlet-table-header {
                padding: 18px;
            }
        }
    
@media (min-width:901px) and (max-width:1280px){.outlet-main{padding:42px 40px 60px}}
</style>
</head>

<body>

    @include('admin.partials.sidebar')

    <main class="outlet-main">

        {{-- MOBILE SIDEBAR BUTTON --}}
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

        {{-- HEADER --}}
        <div class="outlet-header">

            <div>
                

                <h1 class="outlet-title">
                    Kelola Outlet Wahana
                </h1>

                <p class="outlet-description">
                    Kelola outlet, akun kasir, dan daftar wahana
                    yang tersedia di Noyo Gimbal.
                </p>
            </div>

            <a
                href="{{ route('admin.outlet.create') }}"
                class="outlet-btn-add"
            >
                <i class="fas fa-plus"></i>
                Tambah Outlet
            </a>

        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="outlet-alert">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="outlet-alert error">
                <i class="fas fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- SEARCH DAN FILTER --}}

        <div class="outlet-filter">

            <div class="outlet-search">

                <i class="fas fa-search"></i>

                <input
                    type="search"
                    id="outletSearch"
                    placeholder="Cari nama outlet atau akun kasir..."
                    aria-label="Cari outlet atau akun kasir"
                    autocomplete="off"
                >

            </div>

            <div class="outlet-status-filter-box">

                <label for="outletStatusFilter">
                    Status
                </label>

                <select
                    id="outletStatusFilter"
                    aria-label="Filter status outlet"
                >
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>

            </div>

        </div>

        {{-- TABEL OUTLET --}}
        <div class="outlet-table-card">

            <div class="outlet-table-header">

                <h2>Daftar Outlet</h2>

                <span class="outlet-table-count" id="outletCount">
                    {{ $outlets->count() }} outlet
                </span>

            </div>

            @if($outlets->isNotEmpty())

                <div class="outlet-table-scroll">

                    <table class="outlet-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Outlet</th>
                                <th>Akun Kasir</th>
                                <th>Wahana</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($outlets as $outlet)

                                <tr
                                    class="outlet-data-row"
                                    data-search="{{ strtolower(
                                        $outlet->nama_outlet . ' ' .
                                        ($outlet->kasir?->nama ?? '') . ' ' .
                                        ($outlet->kasir?->email ?? '')
                                    ) }}"
                                    data-status="{{ $outlet->status }}"
                                >

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="outlet-name">

                                            <div class="outlet-name-icon">
                                                <i class="fas fa-store"></i>
                                            </div>

                                            <div>
                                                <strong>
                                                    {{ $outlet->nama_outlet }}
                                                </strong>

                                                @if($outlet->deskripsi)
                                                    <span class="outlet-muted">
                                                        {{ \Illuminate\Support\Str::limit(
                                                            $outlet->deskripsi,
                                                            65
                                                        ) }}
                                                    </span>
                                                @endif
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        @if($outlet->kasir)

                                            <strong>
                                                {{ $outlet->kasir->nama }}
                                            </strong>

                                            <span class="outlet-muted">
                                                {{ $outlet->kasir->email }}
                                            </span>

                                        @else

                                            <span class="outlet-unassigned">
                                                Belum ada akun kasir
                                            </span>

                                        @endif
                                    </td>

                                    <td>
                                        <span class="outlet-ticket-count">
                                            {{ $outlet->tiket_wahanas_count }}
                                            jenis tiket
                                        </span>
                                    </td>

                                    <td>
                                        <span class="outlet-status {{ $outlet->status === 'Aktif' ? 'active' : 'inactive' }}">
                                            <i class="fas fa-circle"></i>
                                            {{ $outlet->status }}
                                        </span>
                                    </td>

                                    <td>

                                        <div class="outlet-actions">

                                            {{-- DETAIL --}}
                                            <a
                                                href="{{ route('admin.outlet.show', $outlet->id_outlet) }}"
                                                class="outlet-action-btn"
                                                title="Lihat Detail Outlet"
                                                aria-label="Lihat detail outlet"
                                            >
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            {{-- EDIT --}}
                                            <a
                                                href="{{ route('admin.outlet.edit', $outlet->id_outlet) }}"
                                                class="outlet-action-btn"
                                                title="Edit Outlet"
                                                aria-label="Edit outlet"
                                            >
                                                <i class="fas fa-pen-nib"></i>
                                            </a>

                                            {{-- NONAKTIFKAN --}}
                                            @if($outlet->status === 'Aktif')

                                                <form
                                                    action="{{ route('admin.outlet.destroy', $outlet->id_outlet) }}"
                                                    method="POST"
                                                    class="outlet-deactivate-form"
                                                    data-name="{{ $outlet->nama_outlet }}"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="outlet-action-btn danger"
                                                        title="Nonaktifkan Outlet"
                                                        aria-label="Nonaktifkan outlet"
                                                    >
                                                        <i class="fas fa-power-off"></i>
                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                            {{-- HASIL PENCARIAN KOSONG --}}
                            <tr id="outletNoResult" style="display:none;">
                                <td colspan="6">

                                    <div class="outlet-empty">

                                        <div class="outlet-empty-icon">
                                            <i class="fas fa-search"></i>
                                        </div>

                                        <h3>Outlet Tidak Ditemukan</h3>

                                        <p>
                                            Coba kata kunci atau filter
                                            status lainnya.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            @else

                {{-- DATABASE MASIH KOSONG --}}
                <div class="outlet-empty">

                    <div class="outlet-empty-icon">
                        <i class="fas fa-store"></i>
                    </div>

                    <h3>Belum Ada Outlet</h3>

                    <p>
                        Tambahkan outlet untuk mulai mengelompokkan
                        tiket wahana dan akun kasir.
                    </p>

                    <a
                        href="{{ route('admin.outlet.create') }}"
                        class="outlet-btn-add"
                    >
                        <i class="fas fa-plus"></i>
                        Tambah Outlet Pertama
                    </a>

                </div>

            @endif

        </div>

    </main>

    {{-- MODAL NONAKTIFKAN OUTLET --}}
    <div
        class="outlet-modal"
        id="outletDeactivateModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="outletModalTitle"
        aria-hidden="true"
    >

        <div class="outlet-modal-card">

            <div class="outlet-modal-icon">
                <i class="fas fa-triangle-exclamation"></i>
            </div>

            <h3 id="outletModalTitle">
                Nonaktifkan Outlet?
            </h3>

            <p>
                Apakah kamu yakin ingin menonaktifkan outlet
                <strong id="outletModalName"></strong>?

                Data outlet dan daftar wahana tetap tersimpan.
                Outlet dapat diaktifkan kembali melalui menu edit.
            </p>

            <div class="outlet-modal-actions">

                <button
                    type="button"
                    class="outlet-btn-cancel"
                    id="cancelDeactivate"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="outlet-btn-confirm"
                    id="confirmDeactivate"
                >
                    <i class="fas fa-power-off"></i> Ya, Nonaktifkan
                </button>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // SEARCH DAN FILTER

            const searchInput =
                document.getElementById('outletSearch');

            const statusFilter =
                document.getElementById('outletStatusFilter');

            const rows =
                document.querySelectorAll('.outlet-data-row');

            const noResult =
                document.getElementById('outletNoResult');

            const outletCount =
                document.getElementById('outletCount');

            function filterOutlets() {

                const keyword =
                    searchInput.value.trim().toLowerCase();

                const selectedStatus =
                    statusFilter.value;

                let visibleCount = 0;

                rows.forEach(function (row) {

                    const searchData =
                        (row.dataset.search || '').toLowerCase();

                    const status =
                        row.dataset.status || '';

                    const matchSearch =
                        searchData.includes(keyword);

                    const matchStatus =
                        selectedStatus === '' ||
                        status === selectedStatus;

                    const isVisible =
                        matchSearch && matchStatus;

                    row.style.display =
                        isVisible ? '' : 'none';

                    if (isVisible) {
                        visibleCount++;
                    }

                });

                if (noResult) {
                    noResult.style.display =
                        visibleCount === 0 ? '' : 'none';
                }

                outletCount.textContent =
                    visibleCount + ' outlet';

            }

            searchInput.addEventListener(
                'input',
                filterOutlets
            );

            statusFilter.addEventListener(
                'change',
                filterOutlets
            );


            // MODAL NONAKTIFKAN

            const modal =
                document.getElementById('outletDeactivateModal');

            const modalName =
                document.getElementById('outletModalName');

            const cancelButton =
                document.getElementById('cancelDeactivate');

            const confirmButton =
                document.getElementById('confirmDeactivate');

            let selectedForm = null;
            let previousFocus = null;

            function closeModal() {

                modal.classList.remove('show');
                modal.setAttribute('aria-hidden', 'true');

                selectedForm = null;

                if (previousFocus) {
                    previousFocus.focus();
                }

            }

            document
                .querySelectorAll('.outlet-deactivate-form')
                .forEach(function (form) {

                    form.addEventListener('submit', function (event) {

                        event.preventDefault();

                        selectedForm = form;
                        previousFocus = document.activeElement;

                        modalName.textContent =
                            form.dataset.name || '';

                        modal.classList.add('show');
                        modal.setAttribute('aria-hidden', 'false');

                        cancelButton.focus();

                    });

                });

            cancelButton.addEventListener('click', closeModal);

            confirmButton.addEventListener('click', function () {

                if (selectedForm) {

                    confirmButton.disabled = true;
                    confirmButton.textContent = 'Memproses...';

                    selectedForm.submit();

                }

            });

            modal.addEventListener('click', function (event) {

                if (event.target === modal) {
                    closeModal();
                }

            });

            document.addEventListener('keydown', function (event) {

                if (!modal.classList.contains('show')) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeModal();
                }

                if (event.key === 'Tab') {

                    if (
                        event.shiftKey &&
                        document.activeElement === cancelButton
                    ) {
                        event.preventDefault();
                        confirmButton.focus();
                    } else if (
                        !event.shiftKey &&
                        document.activeElement === confirmButton
                    ) {
                        event.preventDefault();
                        cancelButton.focus();
                    }

                }

            });

        });
    </script>

</body>
</html>
