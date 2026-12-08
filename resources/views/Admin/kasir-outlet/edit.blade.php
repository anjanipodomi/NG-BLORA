<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Akun Kasir Outlet | Noyo Gimbal</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        /* ==========================================
           ROOT & RESET
        ========================================== */

        :root {
            --background: #101010;
            --surface: #171717;
            --accent: #e2c997;
            --accent-dark: #b89a6e;
            --text-primary: #f8f4ed;
            --text-muted: #a89988;
            --border: rgba(226,201,151,.15);
            --danger: #ef9999;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text-primary);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            font-size: 14px;
        }

        a {
            text-decoration: none;
        }

        input,
        button {
            font: inherit;
        }


        /* ==========================================
           MAIN CONTENT
        ========================================== */

        .ko-main {
            margin-left: var(--admin-sidebar-width, 280px);
            min-height: 100vh;
            padding: 48px 64px;
        }

        .ko-container {
            width: 100%;
            margin: 0 auto;
        }


        /* ==========================================
           MOBILE SIDEBAR
        ========================================== */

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
            cursor: pointer;
        }


        /* ==========================================
           BREADCRUMB
        ========================================== */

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

        .ko-breadcrumb i {
            font-size: 10px;
        }

        .ko-breadcrumb .current {
            color: var(--accent);
        }


        /* ==========================================
           PAGE HEADER
        ========================================== */

        .ko-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 32px;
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
            color: var(--text-muted);
            margin: 0;
            line-height: 1.8;
        }

        .ko-back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 20px;
            color: var(--accent);
            background: #171717;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-weight: 600;
            transition: .2s ease;
        }

        .ko-back-button:hover {
            background: #252119;
            border-color: var(--accent-dark);
        }


        /* ==========================================
           FORM CARD
        ========================================== */

        .ko-form-card {
            background: linear-gradient(
                145deg,
                #191817,
                #141414
            );

            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
        }

        .ko-card-header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 28px 32px;
            border-bottom: 1px solid var(--border);
        }

        .ko-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            border-radius: 15px;
            background: rgba(226,201,151,.08);
            border: 1px solid var(--border);
            color: var(--accent);
            font-size: 23px;
        }

        .ko-card-header h2 {
            margin: 0 0 8px;
            color: var(--accent);
            font-size: 20px;
        }

        .ko-card-header p {
            margin: 0;
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .ko-form-body {
            padding: 32px;
        }


        /* ==========================================
           FORM GROUP
        ========================================== */

        .ko-form-group {
            margin-bottom: 26px;
            min-width: 0;
        }

        .ko-label {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
            color: var(--text-primary);
            font-size: 14px;
            font-weight: 600;
        }

        .ko-required {
            color: var(--danger);
        }

        .ko-input-wrap {
            position: relative;
        }

        .ko-input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-dark);
            font-size: 15px;
            pointer-events: none;
        }

        .ko-input {
            width: 100%;
            height: 58px;
            padding: 0 48px;
            background: #111111;
            color: var(--text-primary);
            border: 1px solid var(--border);
            border-radius: 14px;
            outline: none;
            transition: .2s ease;
        }

        .ko-input::placeholder {
            color: #756e64;
        }

        .ko-input:focus {
            border-color: var(--accent-dark);
            box-shadow: 0 0 0 4px
                rgba(226,201,151,.06);
        }

        .ko-input.is-invalid {
            border-color: var(--danger);
        }

        .ko-input[readonly] {
            color: var(--accent);
            background: rgba(226,201,151,.04);
            cursor: default;
        }

        .ko-helper {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            margin-top: 10px;
            color: var(--text-muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .ko-helper i {
            margin-top: 3px;
            color: var(--accent-dark);
        }

        .ko-error {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            margin-top: 9px;
            color: var(--danger);
            font-size: 12px;
            line-height: 1.6;
        }

        .ko-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }


        /* ==========================================
           PASSWORD TOGGLE
        ========================================== */

        .ko-password-toggle {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);

            width: 32px;
            height: 32px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: transparent;
            border: none;
            border-radius: 8px;

            color: var(--text-muted);
            cursor: pointer;
        }

        .ko-password-toggle:hover {
            color: var(--accent);
            background: rgba(226,201,151,.06);
        }


        /* ==========================================
           INFORMATION
        ========================================== */

        .ko-information {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 20px;
            background: rgba(226,201,151,.035);
            border: 1px solid var(--border);
            border-radius: 14px;
            color: var(--text-muted);
            line-height: 1.8;
            font-size: 13px;
        }

        .ko-information > i {
            margin-top: 5px;
            color: var(--accent);
            font-size: 18px;
        }

        .ko-information strong {
            display: block;
            color: var(--accent);
            margin-bottom: 5px;
        }

        .ko-alert-error {
            padding: 18px 22px;
            margin-bottom: 24px;
            color: var(--danger);
            background: rgba(239,153,153,.06);
            border: 1px solid rgba(239,153,153,.2);
            border-radius: 12px;
            line-height: 1.7;
        }


        /* ==========================================
           FORM FOOTER
        ========================================== */

        .ko-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding: 24px 32px;
            border-top: 1px solid var(--border);
            background: rgba(0,0,0,.1);
        }

        .ko-cancel-button,
        .ko-submit-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .ko-cancel-button {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border);
        }

        .ko-cancel-button:hover {
            color: var(--accent);
            background: rgba(226,201,151,.05);
        }

        .ko-submit-button {
            color: #15120e;
            border: 1px solid transparent;

            background: linear-gradient(
                135deg,
                #f0d8a8,
                #b89a6e
            );
        }

        .ko-submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px
                rgba(226,201,151,.12);
        }

        .ko-submit-button:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }


        /* ==========================================
           RESPONSIVE
        ========================================== */

        @media (max-width: 1200px) {

            .ko-main {
                padding: 32px;
            }

            .ko-form-body {
                padding: 26px;
            }

        }

        @media (max-width: 900px) {

            .ko-main {
                margin-left: 0;
                padding: 24px;
            }

            .ko-mobile-menu {
                display: inline-flex;
            }

        }

        @media (max-width: 600px) {

            .ko-main {
                padding: 20px 14px;
            }

            .ko-header h1 {
                font-size: 30px;
            }

            .ko-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .ko-card-header {
                padding: 20px;
            }

            .ko-card-icon {
                width: 46px;
                height: 46px;
                font-size: 18px;
            }

            .ko-form-body {
                padding: 20px;
            }

            .ko-form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .ko-form-footer {
                padding: 20px;
            }

            .ko-cancel-button,
            .ko-submit-button {
                width: 100%;
            }

        }

    </style>

</head>

<body>

    {{-- SIDEBAR ADMIN --}}

    @include('Admin.partials.sidebar')


    <main class="ko-main">

        {{-- MOBILE SIDEBAR BUTTON --}}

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

                <a href="{{ route('admin.kasir-outlet.index') }}">
                    Akun Kasir Outlet
                </a>

                <i class="fas fa-chevron-right"></i>

                <span class="current">
                    Edit Kasir
                </span>

            </div>


            {{-- PAGE HEADER --}}

            <div class="ko-header">

                <div>

                    <h1>Edit Akun Kasir Outlet</h1>

                    <p>
                        Perbarui informasi akun kasir yang mengelola
                        operasional outlet wahana Noyo Gimbal.
                    </p>

                </div>

                <a
                    href="{{ route('admin.kasir-outlet.index') }}"
                    class="ko-back-button"
                >

                    <i class="fas fa-arrow-left"></i>

                    Kembali

                </a>

            </div>


            {{-- VALIDATION ALERT --}}

            @if($errors->any())

                <div class="ko-alert-error" role="alert">

                    <i class="fas fa-circle-exclamation"></i>

                    Terdapat data yang belum sesuai.
                    Silakan periksa kembali formulir di bawah.

                </div>

            @endif

            @if(session('error'))

                <div class="ko-alert-error" role="alert">

                    {{ session('error') }}

                </div>

            @endif


            {{-- FORM CARD --}}

            <section class="ko-form-card">

                <div class="ko-card-header">

                    <div class="ko-card-icon">

                        <i class="fas fa-user-pen"></i>

                    </div>

                    <div>

                        <h2>Informasi Akun Kasir</h2>

                        <p>
                            Perbarui data akun kasir outlet
                            yang sudah terdaftar.
                        </p>

                    </div>

                </div>


                {{-- FORM --}}

                <form
                    action="{{ route('admin.kasir-outlet.update', $kasir->id_user) }}"
                    method="POST"
                    id="kasirOutletForm"
                >

                    @csrf
                    @method('PUT')

                    <div class="ko-form-body">


                        {{-- NAMA LENGKAP --}}

                        <div class="ko-form-group">

                            <label
                                for="nama"
                                class="ko-label"
                            >

                                Nama Lengkap

                                <span class="ko-required">*</span>

                            </label>

                            <div class="ko-input-wrap">

                                <i class="fas fa-user ko-input-icon"></i>

                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="ko-input @error('nama') is-invalid @enderror"
                                    value="{{ old('nama', $kasir->nama) }}"
                                    placeholder="Masukkan nama lengkap kasir"
                                    autocomplete="name"
                                    maxlength="255"
                                    required
                                >

                            </div>

                            @error('nama')

                                <small class="ko-error">

                                    <i class="fas fa-circle-exclamation"></i>

                                    {{ $message }}

                                </small>

                            @enderror

                        </div>


                        {{-- EMAIL --}}

                        <div class="ko-form-group">

                            <label
                                for="email"
                                class="ko-label"
                            >

                                Alamat Email

                                <span class="ko-required">*</span>

                            </label>

                            <div class="ko-input-wrap">

                                <i class="fas fa-envelope ko-input-icon"></i>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="ko-input @error('email') is-invalid @enderror"
                                    value="{{ old('email', $kasir->email) }}"
                                    placeholder="Masukkan alamat email kasir"
                                    autocomplete="email"
                                    maxlength="255"
                                    required
                                >

                            </div>

                            <div class="ko-helper">

                                <i class="fas fa-circle-info"></i>

                                Email digunakan sebagai identitas
                                saat kasir melakukan login.

                            </div>

                            @error('email')

                                <small class="ko-error">

                                    <i class="fas fa-circle-exclamation"></i>

                                    {{ $message }}

                                </small>

                            @enderror

                        </div>


                        {{-- PASSWORD GRID --}}

                        <div class="ko-form-grid">


                            {{-- PASSWORD --}}

                            <div class="ko-form-group">

                                <label
                                    for="password"
                                    class="ko-label"
                                >

                                    Password Baru (Opsional)

                                </label>

                                <div class="ko-input-wrap">

                                    <i class="fas fa-lock ko-input-icon"></i>

                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="ko-input @error('password') is-invalid @enderror"
                                        placeholder="Kosongkan jika tidak ingin mengganti password"
                                        autocomplete="new-password"
                                        minlength="8"
                                        maxlength="72"
                                    >

                                    <button
                                        type="button"
                                        class="ko-password-toggle"
                                        data-target="password"
                                        aria-label="Tampilkan password"
                                        aria-pressed="false"
                                    >

                                        <i class="fas fa-eye"></i>

                                    </button>

                                </div>

                                <div class="ko-helper">

                                    <i class="fas fa-shield-halved"></i>

                                    Kosongkan kolom password apabila
                                    tidak ingin mengubah password lama.

                                </div>

                                @error('password')

                                    <small class="ko-error">

                                        <i class="fas fa-circle-exclamation"></i>

                                        {{ $message }}

                                    </small>

                                @enderror

                            </div>


                            {{-- KONFIRMASI PASSWORD --}}

                            <div class="ko-form-group">

                                <label
                                    for="password_confirmation"
                                    class="ko-label"
                                >

                                    Konfirmasi Password Baru

                                </label>

                                <div class="ko-input-wrap">

                                    <i class="fas fa-lock ko-input-icon"></i>

                                    <input
                                        type="password"
                                        name="password_confirmation"
                                        id="password_confirmation"
                                        class="ko-input"
                                        placeholder="Ulangi password baru"
                                        autocomplete="new-password"
                                        minlength="8"
                                        maxlength="72"
                                    >

                                    <button
                                        type="button"
                                        class="ko-password-toggle"
                                        data-target="password_confirmation"
                                        aria-label="Tampilkan konfirmasi password"
                                        aria-pressed="false"
                                    >

                                        <i class="fas fa-eye"></i>

                                    </button>

                                </div>

                                <small
                                    id="passwordMatchError"
                                    class="ko-error"
                                    style="display: none;"
                                    aria-live="polite"
                                >

                                    <i class="fas fa-circle-exclamation"></i>

                                    Konfirmasi password tidak sesuai.

                                </small>

                            </div>

                        </div>


                        {{-- ROLE AKUN --}}

                        <div class="ko-form-group">

                            <label
                                for="role_display"
                                class="ko-label"
                            >

                                Role Akun

                            </label>

                            <div class="ko-input-wrap">

                                <i class="fas fa-shield-halved ko-input-icon"></i>

                                <input
                                    type="text"
                                    id="role_display"
                                    class="ko-input"
                                    value="Kasir Wahana"
                                    readonly
                                >

                            </div>

                            <div class="ko-helper">

                                <i class="fas fa-circle-info"></i>

                                Role akun ditentukan secara otomatis
                                oleh sistem dan tidak dapat diubah
                                melalui formulir ini.

                            </div>

                        </div>

                        {{-- OUTLET SAAT INI --}}
                        <div class="ko-form-group">

                            <label
                                for="outlet_display"
                                class="ko-label"
                            >
                                Outlet Saat Ini
                            </label>

                            <div class="ko-input-wrap">

                                <i class="fas fa-store ko-input-icon"></i>

                                <input
                                    type="text"
                                    id="outlet_display"
                                    class="ko-input"
                                    value="{{ $kasir->outlet?->nama_outlet ?? 'Belum ditentukan' }}"
                                    readonly
                                >

                            </div>

                            <div class="ko-helper">

                                <i class="fas fa-circle-info"></i>

                                Penempatan outlet dapat diubah melalui
                                menu Outlet Wahana.

                            </div>

                        </div>


                        {{-- INFORMASI OUTLET --}}

                        <div class="ko-information">

                            <i class="fas fa-circle-info"></i>

                            <div>

                                <strong>
                                    Informasi Penempatan Outlet
                                </strong>

                                Perubahan informasi akun tidak akan mengubah
                                penempatan outlet secara otomatis.
                                Untuk mengatur penempatan kasir, gunakan
                                menu Outlet Wahana.

                            </div>

                        </div>

                    </div>


                    {{-- FORM FOOTER --}}

                    <div class="ko-form-footer">

                        <a
                            href="{{ route('admin.kasir-outlet.index') }}"
                            class="ko-cancel-button"
                        >

                            <i class="fas fa-xmark"></i>

                            Batal

                        </a>

                        <button
                            type="submit"
                            id="submitButton"
                            class="ko-submit-button"
                        >

                            <i class="fas fa-floppy-disk"></i>

                            <span>Simpan Perubahan</span>

                        </button>

                    </div>

                </form>

            </section>

        </div>

    </main>


    {{-- JAVASCRIPT --}}

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                const form =
                    document.getElementById('kasirOutletForm');

                const password =
                    document.getElementById('password');

                const confirmation =
                    document.getElementById('password_confirmation');

                const passwordMatchError =
                    document.getElementById('passwordMatchError');

                const submitButton =
                    document.getElementById('submitButton');


                /* ==================================
                   SHOW / HIDE PASSWORD
                ================================== */

                document
                    .querySelectorAll('.ko-password-toggle')
                    .forEach(function (button) {

                        button.addEventListener(
                            'click',
                            function () {

                                const input =
                                    document.getElementById(
                                        button.dataset.target
                                    );

                                const icon =
                                    button.querySelector('i');

                                const isHidden =
                                    input.type === 'password';

                                input.type =
                                    isHidden ? 'text' : 'password';

                                icon.className =
                                    isHidden
                                        ? 'fas fa-eye-slash'
                                        : 'fas fa-eye';

                                button.setAttribute(
                                    'aria-label',
                                    isHidden
                                        ? 'Sembunyikan password'
                                        : 'Tampilkan password'
                                );

                                button.setAttribute(
                                    'aria-pressed',
                                    String(isHidden)
                                );

                            }
                        );

                    });


                /* ==================================
                   PASSWORD VALIDATION
                ================================== */

                function validatePassword() {
                    const mismatch =
                        password.value !== confirmation.value;

                    passwordMatchError.style.display =
                        mismatch ? 'flex' : 'none';

                    confirmation.classList.toggle(
                        'is-invalid',
                        mismatch
                    );

                    confirmation.setCustomValidity(
                        mismatch
                            ? 'Konfirmasi password tidak sesuai.'
                            : ''
                    );

                    return !mismatch;

                }

                password.addEventListener(
                    'input',
                    validatePassword
                );

                confirmation.addEventListener(
                    'input',
                    validatePassword
                );


                /* ==================================
                   SUBMIT FORM
                ================================== */

                form.addEventListener(
                    'submit',
                    function (event) {

                        if (!validatePassword()) {

                            event.preventDefault();

                            confirmation.reportValidity();

                            return;

                        }

                        submitButton.disabled = true;

                        submitButton.innerHTML =
                            '<i class="fas fa-spinner fa-spin"></i>' +
                            '<span>Menyimpan Akun...</span>';

                    }
                );


                /* RESET BUTTON WHEN RETURNING */

                window.addEventListener(
                    'pageshow',
                    function () {

                        submitButton.disabled = false;

                        submitButton.innerHTML =
                            '<i class="fas fa-floppy-disk"></i>' +
                            '<span>Simpan Perubahan</span>';

                    }
                );

            }
        );

    </script>

</body>

</html>