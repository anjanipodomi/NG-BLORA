
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Outlet Wahana — Admin Panel</title>

    {{-- FONT --}}

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet"
    >

    {{-- FONT AWESOME --}}

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    {{-- VITE --}}

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>

        /* ==========================================
           BASE
        ========================================== */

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

        .outlet-form-container {
        
            max-width: none;
            margin: 0;
        }

        /* ==========================================
           BACK BUTTON
        ========================================== */

        .outlet-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #c9b18b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 28px;
            transition: .2s ease;
        }

        .outlet-back:hover {
            color: #e2c997;
            transform: translateX(-3px);
        }

        /* ==========================================
           HEADER
        ========================================== */

        .outlet-header {
        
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

        /* ==========================================
           FORM CARD
        ========================================== */

        .outlet-form-card {

            overflow: hidden;
        
            background: #121212;
            border-radius: 28px;
            border: 1px solid rgba(255,255,255,.06);
        }

        .outlet-card-header {
            display: flex;
            align-items: center;


            border-bottom: 1px solid rgba(226,201,151,.1);
        
            padding: 34px 34px 24px;
            gap: 14px;
        }

        .outlet-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            background: rgba(226,201,151,.08);
            border: 1px solid rgba(226,201,151,.13);
            color: #e2c997;

        
            width: 46px;
            height: 46px;
            font-size: 18px;
            border-radius: 14px;
        }

        .outlet-card-header h2 {
            margin: 0 0 6px;
        
            font-family: 'Inter', sans-serif;
            font-size: 20px;
            font-weight: 800;
        }

        .outlet-card-header p {
            color: #a89988;

            margin: 0;
            line-height: 1.6;
        
            font-size: 14px;
        }

        .outlet-form-body {
        
            padding: 30px 34px;
        }

        /* ==========================================
           FORM INPUT
        ========================================== */

        .outlet-form-group {
            margin-bottom: 28px;
        }

        .outlet-form-group:last-child {
            margin-bottom: 0;
        }

        .outlet-label {
            display: block;

            color: #e8dfd2;

        
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .outlet-required {
        
            color: #ef7676;
        }

        .outlet-optional {
            color: #8f8373;
            font-size: 11px;
            font-weight: 400;
            margin-left: 5px;
        }

        .outlet-input,
        .outlet-textarea,
        .outlet-select {
            display: block;
            width: 100%;
            background: #171717;
            color: #f8f4ed;
            border: 1px solid rgba(226,201,151,.17);
            border-radius: 14px;
            font-family: inherit;
            font-size: 15px;
            padding: 15px 18px;
            outline: none;
            transition: .2s ease;
        }

        .outlet-input,
        .outlet-select {
            min-height: 58px;
        }

        .outlet-textarea {
            min-height: 155px;
            resize: vertical;
            line-height: 1.8;
        }

        .outlet-select {
            color-scheme: dark;
            cursor: pointer;
        }

        .outlet-select option {
            background: #171717;
            color: #f8f4ed;
        }

        .outlet-input::placeholder,
        .outlet-textarea::placeholder {
            color: #817668;
        }

        .outlet-input:focus,
        .outlet-textarea:focus,
        .outlet-select:focus {
            border-color: #b99a6b;
            box-shadow: 0 0 0 3px rgba(226,201,151,.05);
        }

        .outlet-help {
            display: block;
            color: #a89988;

            line-height: 1.8;
            margin-top: 9px;
        
            font-size: 13px;
        }

        .outlet-help i {
            margin-right: 5px;
            color: #c9b18b;
        }

        /* ==========================================
           CHARACTER COUNTER
        ========================================== */

        .outlet-textarea-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        .outlet-counter {
            color: #a89988;
            font-size: 11px;
            margin-top: 10px;
            white-space: nowrap;
        }

        /* ==========================================
           STATUS RADIO CARD
        ========================================== */

        .outlet-status-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .outlet-status-option {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .outlet-status-option input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }

        .outlet-status-card {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 90px;
            padding: 18px;
            background: #171717;
            border: 1px solid rgba(226,201,151,.14);
            border-radius: 14px;
            transition: .2s ease;
        }

        .outlet-status-card:hover {
            border-color: rgba(226,201,151,.35);
        }

        .outlet-status-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 11px;
            background: rgba(226,201,151,.06);
            color: #a89988;
            font-size: 17px;
        }

        .outlet-status-text {
            flex: 1;
        }

        .outlet-status-text strong {
            display: block;
            font-size: 13px;
            color: #e8dfd2;
            margin-bottom: 6px;
        }

        .outlet-status-text small {
            display: block;
            color: #a89988;
            font-size: 11px;
            line-height: 1.6;
        }

        .outlet-radio-indicator {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            border-radius: 50%;
            border: 1px solid #746654;
        }

        .outlet-status-option input:checked
        + .outlet-status-card.status-active {
            background: rgba(127,201,149,.06);
            border-color: rgba(127,201,149,.5);
        }

        .outlet-status-option input:checked
        + .status-active .outlet-status-icon {
            color: #7fc995;
            background: rgba(127,201,149,.1);
        }

        .outlet-status-option input:checked
        + .status-active .outlet-status-text strong {
            color: #7fc995;
        }

        .outlet-status-option input:checked
        + .status-active .outlet-radio-indicator {
            background: #7fc995;
            border-color: #7fc995;
            box-shadow: inset 0 0 0 4px #1b241e;
        }

        .outlet-status-option input:checked
        + .outlet-status-card.status-inactive {
            background: rgba(239,153,153,.06);
            border-color: rgba(239,153,153,.4);
        }

        .outlet-status-option input:checked
        + .status-inactive .outlet-status-icon {
            color: #ef9999;
            background: rgba(239,153,153,.08);
        }

        .outlet-status-option input:checked
        + .status-inactive .outlet-status-text strong {
            color: #ef9999;
        }

        .outlet-status-option input:checked
        + .status-inactive .outlet-radio-indicator {
            background: #ef9999;
            border-color: #ef9999;
            box-shadow: inset 0 0 0 4px #281d1d;
        }

        .outlet-status-option input:focus-visible
        + .outlet-status-card {
            outline: 2px solid #e2c997;
            outline-offset: 3px;
        }

        /* ==========================================
           INFORMATION BOX
        ========================================== */

        .outlet-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px 18px;
            margin-top: 25px;
            background: rgba(226,201,151,.045);
            border: 1px solid rgba(226,201,151,.12);
            border-radius: 14px;
        }

        .outlet-info > i {
            color: #e2c997;
            margin-top: 3px;
        }

        .outlet-info strong {
            display: block;
            color: #e2c997;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .outlet-info p {
            color: #a89988;
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        /* ==========================================
           VALIDATION
        ========================================== */

        .outlet-error-summary {
            padding: 18px 22px;
            margin-bottom: 24px;
            background: rgba(239,153,153,.07);
            border: 1px solid rgba(239,153,153,.2);
            color: #ef9999;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.8;
        }

        .outlet-error-summary ul {
            margin: 8px 0 0;
            padding-left: 20px;
            list-style: disc;
        }

        .outlet-error {
            display: block;
            color: #ef9999;
            font-size: 12px;
            margin-top: 9px;
            line-height: 1.6;
        }

        .outlet-invalid {
            border-color: #d77979 !important;
        }

        /* ==========================================
           FORM FOOTER
        ========================================== */

        .outlet-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;

            border-top: 1px solid rgba(226,201,151,.1);
        
            padding: 24px 34px;
        }

        .outlet-btn-cancel,
        .outlet-btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 56px;
            padding: 13px 22px;
            border-radius: 11px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .outlet-btn-cancel {
            background: #171717;
            color: #e2c997;
            border: 1px solid rgba(226,201,151,.18);
        }

        .outlet-btn-cancel:hover {
            background: #25221c;
        }

        .outlet-btn-save {
            background: linear-gradient(
                135deg,
                #e2c997,
                #d4b384
            );
            color: #111;
            border: none;
            font-weight: 700;
        }

        .outlet-btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(226,201,151,.12);
        }

        .outlet-btn-save:disabled {
            opacity: .65;
            cursor: wait;
            transform: none;
        }

        /* ==========================================
           RESPONSIVE
        ========================================== */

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

        @media (max-width: 600px) {

            .outlet-card-header,
            .outlet-form-body,
            .outlet-form-footer {
                padding: 20px;
            }

            .outlet-status-options {
                grid-template-columns: 1fr;
            }

            .outlet-form-footer {
                flex-direction: column-reverse;
            }

            .outlet-btn-cancel,
            .outlet-btn-save {
                width: 100%;
            }

        }

    
.outlet-input-wrap{position:relative}.outlet-input-wrap>i{position:absolute;left:18px;top:50%;transform:translateY(-50%);color:#b89a6e;pointer-events:none}.outlet-input-wrap .outlet-input,.outlet-input-wrap .outlet-select{padding-left:48px}

@media (min-width:901px) and (max-width:1280px){.outlet-main{padding:42px 40px 60px}}
</style>

</head>

<body>

    {{-- SIDEBAR ADMIN --}}

    @include('admin.partials.sidebar')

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

        <div class="outlet-form-container">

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

                

                <h1 class="outlet-title">
                    Edit Outlet Wahana
                </h1>

                <p class="outlet-description">
                    Perbarui informasi outlet dan akun kasir
                    yang mengelola wahana Noyo Gimbal.
                </p>

            </div>

            {{-- VALIDATION SUMMARY --}}

            @if($errors->any())

                <div class="outlet-error-summary" role="alert">

                    <strong>
                        <i class="fas fa-circle-exclamation"></i>
                        Data belum dapat disimpan.
                    </strong>

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            {{-- FORM --}}

            <form
                action="{{ route('admin.outlet.update', $outlet->id_outlet) }}"
                method="POST"
                id="outletCreateForm"
                class="outlet-form-card"
            >

                @csrf
                @method('PUT')

                {{-- CARD HEADER --}}

                <div class="outlet-card-header">

                    <div class="outlet-card-icon">
                        <i class="fas fa-store"></i>
                    </div>

                    <div>

                        <h2>Informasi Outlet</h2>

                        <p>
                            Lengkapi informasi outlet di bawah ini.
                        </p>

                    </div>

                </div>

                <div class="outlet-form-body">

                    {{-- NAMA OUTLET --}}

                    <div class="outlet-form-group">

                        <label
                            for="nama_outlet"
                            class="outlet-label"
                        >
                            Nama Outlet
                            <span class="outlet-required">*</span>
                        </label>

                        <div class="outlet-input-wrap"><i class="fas fa-store" aria-hidden="true"></i><input
                            type="text"
                            id="nama_outlet"
                            name="nama_outlet"
                            class="outlet-input @error('nama_outlet') outlet-invalid @enderror"
                            value="{{ old('nama_outlet', $outlet->nama_outlet) }}"
                            placeholder="Contoh: Pintu Masuk, Kolam Ikan"
                            maxlength="150"
                            required
                        ></div>

                        <span class="outlet-help">
                            Gunakan nama outlet yang mudah dikenali.
                        </span>

                        @error('nama_outlet')

                            <span class="outlet-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    {{-- DESKRIPSI --}}

                    <div class="outlet-form-group">

                        <label
                            for="deskripsi"
                            class="outlet-label"
                        >
                            Deskripsi Outlet

                            <span class="outlet-optional">
                                (Opsional)
                            </span>

                        </label>

                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            class="outlet-textarea @error('deskripsi') outlet-invalid @enderror"
                            placeholder="Tuliskan informasi mengenai outlet ini..."
                            maxlength="2000"
                            rows="5"
                        >{{ old('deskripsi', $outlet->deskripsi) }}</textarea>

                        <div class="outlet-textarea-footer">

                            <span class="outlet-help">
                                Jelaskan fungsi atau jenis wahana
                                yang dikelola outlet.
                            </span>

                            <span
                                class="outlet-counter"
                                id="descriptionCounter"
                            >
                                0 / 2000
                            </span>

                        </div>

                        @error('deskripsi')

                            <span class="outlet-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    {{-- AKUN KASIR --}}

                    <div class="outlet-form-group">

                        <label
                            for="id_user"
                            class="outlet-label"
                        >
                            Akun Kasir Outlet

                            <span class="outlet-optional">
                                (Opsional)
                            </span>

                        </label>

                        <div class="outlet-input-wrap"><i class="fas fa-user" aria-hidden="true"></i><select
                            id="id_user"
                            name="id_user"
                            class="outlet-select @error('id_user') outlet-invalid @enderror"
                        >

                            <option value="">
                                -- Belum menentukan kasir --
                            </option>

                            @foreach($kasirs as $kasir)

                                <option
                                    value="{{ $kasir->id_user }}"
                                    @selected(
                                        (string) old('id_user', $outlet->id_user) ===
                                        (string) $kasir->id_user
                                    )
                                >
                                    {{ $kasir->nama }}
                                    — {{ $kasir->email }}
                                </option>

                            @endforeach

                        </select></div>

                        @if($kasirs->isEmpty())

                            <span class="outlet-help">
                                <i class="fas fa-circle-info"></i>
                                Belum ada akun kasir wahana
                                yang tersedia untuk outlet baru.
                            </span>

                        @else

                            <span class="outlet-help">
                                <i class="fas fa-circle-info"></i>

                                Tersedia {{ $kasirs->count() }}
                                akun kasir wahana yang dapat
                                dipilih untuk outlet ini.
                            </span>

                        @endif

                        @error('id_user')

                            <span class="outlet-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    {{-- STATUS OUTLET --}}

                    <div class="outlet-form-group">

                        <span
                            class="outlet-label"
                            id="outletStatusLabel"
                        >
                            Status Outlet
                            <span class="outlet-required">*</span>
                        </span>

                        <div
                            class="outlet-status-options"
                            role="radiogroup"
                            aria-labelledby="outletStatusLabel"
                        >

                            {{-- AKTIF --}}

                            <label class="outlet-status-option">

                                <input
                                    type="radio"
                                    name="status"
                                    value="Aktif"
                                    @checked(
                                        old('status', $outlet->status) === 'Aktif'
                                    )
                                    required
                                >

                                <span class="outlet-status-card status-active">

                                    <span class="outlet-status-icon">
                                        <i class="fas fa-circle-check"></i>
                                    </span>

                                    <span class="outlet-status-text">

                                        <strong>Aktif</strong>

                                        <small>
                                            Outlet beroperasi
                                        </small>

                                    </span>

                                    <span class="outlet-radio-indicator"></span>

                                </span>

                            </label>

                            {{-- TIDAK AKTIF --}}

                            <label class="outlet-status-option">

                                <input
                                    type="radio"
                                    name="status"
                                    value="Tidak Aktif"
                                    @checked(
                                        old('status', $outlet->status) === 'Tidak Aktif'
                                    )
                                >

                                <span class="outlet-status-card status-inactive">

                                    <span class="outlet-status-icon">
                                        <i class="fas fa-power-off"></i>
                                    </span>

                                    <span class="outlet-status-text">

                                        <strong>Tidak Aktif</strong>

                                        <small>
                                            Outlet nonaktif
                                        </small>

                                    </span>

                                    <span class="outlet-radio-indicator"></span>

                                </span>

                            </label>

                        </div>

                        @error('status')

                            <span class="outlet-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                    {{-- INFORMASI --}}

                    <div class="outlet-info">

                        <i class="fas fa-circle-info"></i>

                        <div>

                            <strong>Informasi Pengelolaan Outlet</strong>

                            <p>
                                Perubahan akun kasir akan menentukan akun
                                yang terhubung dengan outlet ini.
                                Perubahan informasi outlet tidak menghapus
                                tiket wahana maupun riwayat transaksi.
                            </p>

                        </div>

                    </div>

                </div>

                {{-- FOOTER --}}

                <div class="outlet-form-footer">

                    <a
                        href="{{ route('admin.outlet.index') }}"
                        class="outlet-btn-cancel"
                    >
                        <i class="fas fa-xmark"></i>
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="outlet-btn-save"
                        id="saveOutletButton"
                    >
                        <i class="fas fa-floppy-disk"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </main>

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            // CHARACTER COUNTER

            const description =
                document.getElementById('deskripsi');

            const counter =
                document.getElementById('descriptionCounter');

            function updateCounter() {

                counter.textContent =
                    description.value.length + ' / 2000';

            }

            description.addEventListener(
                'input',
                updateCounter
            );

            updateCounter();


            // PREVENT DOUBLE SUBMIT

            const form =
                document.getElementById('outletCreateForm');

            const saveButton =
                document.getElementById('saveOutletButton');

            form.addEventListener('submit', function () {

                saveButton.disabled = true;

                saveButton.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

            });

            window.addEventListener('pageshow', function (event) {

                if (event.persisted) {

                    saveButton.disabled = false;

                    saveButton.innerHTML =
                        '<i class="fas fa-floppy-disk"></i> Simpan Perubahan';

                }

            });

        });

    </script>

</body>

</html>
