
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Stok Oleh-Oleh - Noyo Gimbal</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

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
            font-family: Inter, 'DM Sans', sans-serif;
        }

        button, input { font: inherit; }

        .topbar {
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            padding: 19px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .brand {
            font: 700 22px 'Playfair Display', serif;
        }

        .brand span { color: var(--gold); }

        .top-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .username {
            color: var(--muted);
            font-size: 12px;
        }

        .nav-dropdown { position: relative; }

        .nav-dropdown summary {
            color: var(--gold);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            list-style: none;
        }

        .nav-dropdown summary::-webkit-details-marker {
            display: none;
        }

        .dropdown-content {
            position: absolute;
            top: 32px;
            right: 0;
            width: 215px;
            padding: 9px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 12px;
            z-index: 20;
            box-shadow: 0 12px 30px rgba(0,0,0,.4);
        }

        .dropdown-content a,
        .dropdown-content button {
            display: block;
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 8px;
            color: var(--cream);
            background: transparent;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            color: var(--gold);
            background: rgba(226,201,151,.1);
        }

        .page {
            width: 92%;
            max-width: 1180px;
            margin: 35px auto;
        }

        h1 {
            margin: 0 0 8px;
            font: 700 28px 'Playfair Display', serif;
        }

        .subtitle {
            margin: 0 0 26px;
            font-size: 13px;
            line-height: 1.7;
            color: var(--muted);
        }

        .panel {
            padding: 24px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 17px;
        }

        .search {
            display: flex;
            gap: 12px;
            margin-bottom: 23px;
        }

        .search input {
            flex: 1;
            min-width: 0;
        }

        input {
            padding: 12px;
            border-radius: 9px;
            border: 1px solid var(--border);
            outline: none;
            background: var(--soft);
            color: var(--cream);
            font-size: 13px;
        }

        input:focus {
            border-color: var(--gold);
        }

        .btn {
            display: inline-block;
            padding: 12px 17px;
            border: 0;
            border-radius: 9px;
            background: var(--gold);
            color: #0a0a0a;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--gold);
        }

        .alert {
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--soft);
            color: var(--gold);
            font-size: 13px;
        }

        .success {
            color: #8fc99a;
            border-color: rgba(143,201,154,.35);
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            padding: 15px 13px;
            text-align: left;
            color: var(--muted);
            font-weight: 600;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 17px 13px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            vertical-align: middle;
        }

        .name { font-weight: 700; }

        .muted {
            color: var(--muted);
            font-size: 12px;
        }

        .stock-number {
            font-size: 17px;
            font-weight: 700;
        }

        .badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 7px;
            background: rgba(143,201,154,.12);
            color: #8fc99a;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge.low {
            background: rgba(226,201,151,.12);
            color: var(--gold);
        }

        .badge.empty {
            background: rgba(235,130,130,.12);
            color: #eb9292;
        }

        .edit-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .stock-input {
            width: 90px;
            min-width: 70px;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 24px;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination-links {
            display: flex;
            gap: 10px;
        }

        .pagination-links a,
        .pagination-links span {
            display: inline-block;
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--gold);
            text-decoration: none;
        }

        .pagination-links span {
            opacity: .4;
        }

        .empty-message {
            padding: 35px 15px;
            text-align: center;
            color: var(--muted);
        }

        @media(max-width:700px) {
            .topbar { padding: 17px 4%; }
            .page { width: 94%; }
            .panel { padding: 15px; }
            .username { display: none; }
            .search { flex-wrap: wrap; }
            .search input { flex-basis: 100%; }
        }

        /* Modal Konfirmasi Stok */
        .stock-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: rgba(0, 0, 0, .78);
            backdrop-filter: blur(5px);
        }

        .stock-modal-overlay.active {
            display: flex;
        }

        .stock-modal {
            width: 100%;
            max-width: 430px;
            padding: 27px;
            background: #151515;
            border: 1px solid rgba(226,201,151,.28);
            border-radius: 18px;
            box-shadow: 0 25px 70px rgba(0,0,0,.55);
            animation: modalMasuk .2s ease-out;
        }

        @keyframes modalMasuk {
            from { opacity: 0; transform: translateY(12px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .modal-icon {
            width: 48px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 18px;
            border-radius: 13px;
            background: rgba(226,201,151,.12);
            color: #e2c997;
            font-size: 24px;
        }

        .modal-title {
            margin: 0 0 10px;
            color: #f8f4ed;
            font: 700 23px 'Playfair Display', serif;
        }

        .modal-description {
            margin: 0 0 22px;
            color: #a89988;
            font-size: 13px;
            line-height: 1.7;
        }

        .modal-product {
            padding: 16px;
            margin-bottom: 22px;
            background: #1c1c1c;
            border: 1px solid rgba(226,201,151,.12);
            border-radius: 11px;
        }

        .modal-product-name {
            margin-bottom: 17px;
            color: #e2c997;
            font-size: 14px;
            font-weight: 700;
        }

        .modal-stock-comparison {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-stock-label {
            margin-bottom: 7px;
            color: #a89988;
            font-size: 11px;
        }

        .modal-stock-value {
            color: #f8f4ed;
            font-size: 20px;
            font-weight: 700;
        }

        .modal-stock-value.new {
            color: #e2c997;
        }

        .modal-arrow {
            color: #e2c997;
            font-size: 20px;
        }

        .modal-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 11px;
        }

        .modal-btn {
            padding: 13px;
            border-radius: 9px;
            font: 700 12px Inter, sans-serif;
            cursor: pointer;
            border: none;
        }

        .modal-btn.cancel {
            background: #252525;
            color: #f8f4ed;
            border: 1px solid rgba(255,255,255,.1);
        }

        .modal-btn.confirm {
            background: #e2c997;
            color: #0a0a0a;
        }

        .modal-btn:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">Noyo <span>Gimbal</span></div>

    <div class="top-right">
        <span class="username">
            {{ $kasir?->nama ?? 'Kasir Oleh-Oleh' }}
        </span>

        <details class="nav-dropdown">
            <summary>☰ Menu Fitur ▾</summary>

            <nav class="dropdown-content">
                <a href="{{ route('kasir.oleholeh.pos') }}">
                    Katalog Oleh-Oleh
                </a>

                <a href="{{ route('kasir.oleholeh.pos.riwayat') }}">
                    Riwayat Transaksi
                </a>

                <a href="{{ route('kasir.oleholeh.stock') }}">
                    Atur Stok
                </a>

                <form method="POST"
                      action="{{ route('logout') }}">
                    @csrf

                    <button type="submit">
                        Logout
                    </button>
                </form>
            </nav>
        </details>
    </div>
</header>

<main class="page">

    <h1>Atur Stok Oleh-Oleh</h1>

    <p class="subtitle">
        Pantau ketersediaan produk dan perbarui jumlah stok
        secara manual. Stok juga berkurang otomatis setelah
        transaksi POS berhasil dibayar.
    </p>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="panel">

        <form method="GET"
              action="{{ route('kasir.oleholeh.stock') }}"
              class="search">

            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau jenis oleh-oleh...">

            <button class="btn" type="submit">
                Cari
            </button>

            <a href="{{ route('kasir.oleholeh.stock') }}"
               class="btn btn-outline">
                Reset
            </a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk Oleh-Oleh</th>
                        <th>Jenis</th>
                        <th>Stok Saat Ini</th>
                        <th>Status</th>
                        <th>Perbarui Stok</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $produk)
                        <tr>
                            <td class="name">
                                {{ $produk->nama }}
                            </td>

                            <td class="muted">
                                {{ $produk->jenis ?: '-' }}
                            </td>

                            <td>
                                <span class="stock-number">
                                    {{ $produk->stok }}
                                </span>
                                <span class="muted">pcs</span>
                            </td>

                            <td>
                                @if($produk->stok <= 0)
                                    <span class="badge empty">
                                        Habis
                                    </span>
                                @elseif($produk->stok <= 5)
                                    <span class="badge low">
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="badge">
                                        Tersedia
                                    </span>
                                @endif
                            </td>

                            <td>
                                <form
                                    class="edit-form"
                                    method="POST"
                                    action="{{ route(
                                        'kasir.oleholeh.stock.update',
                                        $produk->id_oleh_oleh
                                    ) }}"

                                    @csrf
                                    @method('PUT')

                                    <input
                                        class="stock-input"
                                        type="number"
                                        name="stok"
                                        min="0"
                                        step="1"
                                        value="{{ $produk->stok }}"
                                        aria-label="Stok baru {{ $produk->nama }}"
                                        required>

                                        <button
                                            class="btn"
                                            type="button"
                                            onclick="bukaKonfirmasi(this)">
                                            Simpan
                                        </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-message">
                                    Produk tidak ditemukan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span>
                Menampilkan {{ $items->firstItem() ?? 0 }}
                –
                {{ $items->lastItem() ?? 0 }}
                dari {{ $items->total() }} produk
            </span>

            <div class="pagination-links">
                @if($items->onFirstPage())
                    <span>Sebelumnya</span>
                @else
                    <a href="{{ $items->previousPageUrl() }}">
                        Sebelumnya
                    </a>
                @endif

                @if($items->hasMorePages())
                    <a href="{{ $items->nextPageUrl() }}">
                        Berikutnya
                    </a>
                @else
                    <span>Berikutnya</span>
                @endif
            </div>
        </div>

    </section>
</main>

<div
    id="modalKonfirmasiStok"
    class="stock-modal-overlay"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalJudul"
    aria-describedby="modalDeskripsi">

    <div class="stock-modal">

        <div class="modal-icon">▣</div>

        <h2 class="modal-title" id="modalJudul">
            Konfirmasi Perubahan Stok
        </h2>

        <p class="modal-description" id="modalDeskripsi">
            Apakah kamu yakin ingin memperbarui stok
            produk ini?
        </p>

        <div class="modal-product">
            <div class="modal-product-name"
                 id="modalNamaProduk">
                -
            </div>

            <div class="modal-stock-comparison">
                <div>
                    <div class="modal-stock-label">
                        Stok Lama
                    </div>

                    <div class="modal-stock-value"
                         id="modalStokLama">
                        0 pcs
                    </div>
                </div>

                <div class="modal-arrow">→</div>

                <div>
                    <div class="modal-stock-label">
                        Stok Baru
                    </div>

                    <div class="modal-stock-value new"
                         id="modalStokBaru">
                        0 pcs
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-actions">
            <button
                type="button"
                class="modal-btn cancel"
                onclick="tutupKonfirmasi()">
                Batal
            </button>

            <button
                type="button"
                id="tombolYaPerbarui"
                class="modal-btn confirm"
                onclick="konfirmasiPerbaruiStok()">
                Ya, Perbarui
            </button>
        </div>

    </div>
</div>


<script>
    let formStokAktif = null;
    let tombolPemicu = null;

    const modalStok = document.getElementById(
        'modalKonfirmasiStok'
    );

    function bukaKonfirmasi(tombol) {
        const form = tombol.closest('form');
        const baris = tombol.closest('tr');
        const input = form.querySelector('input[name="stok"]');

        if (!form || !baris || !input) return;

        // Jalankan validasi bawaan HTML terlebih dahulu.
        if (!form.reportValidity()) return;

        const namaProduk = baris.querySelector('.name')
            ?.textContent.trim() || 'Produk Oleh-Oleh';

        const stokLama = baris.querySelector('.stock-number')
            ?.textContent.trim() || '0';

        const stokBaru = input.value.trim();

        if (!/^\d+$/.test(stokBaru)) {
            input.setCustomValidity(
                'Masukkan stok berupa bilangan bulat positif atau nol.'
            );
            input.reportValidity();
            input.setCustomValidity('');
            return;
        }

        formStokAktif = form;
        tombolPemicu = tombol;

        document.getElementById('modalNamaProduk')
            .textContent = namaProduk;

        document.getElementById('modalStokLama')
            .textContent = stokLama + ' pcs';

        document.getElementById('modalStokBaru')
            .textContent = stokBaru + ' pcs';

        modalStok.classList.add('active');
        document.body.style.overflow = 'hidden';

        document.getElementById('tombolYaPerbarui').focus();
    }

    function tutupKonfirmasi() {
        modalStok.classList.remove('active');
        document.body.style.overflow = '';

        formStokAktif = null;

        if (tombolPemicu) {
            tombolPemicu.focus();
        }

        tombolPemicu = null;
    }

    function konfirmasiPerbaruiStok() {
        if (!formStokAktif) return;

        const tombol = document.getElementById(
            'tombolYaPerbarui'
        );

        if (!formStokAktif.reportValidity()) return;

        tombol.disabled = true;
        tombol.textContent = 'Menyimpan...';

        // Kirim form yang sudah memiliki CSRF dan method PUT.
        formStokAktif.requestSubmit();
    }

    // Klik area gelap untuk membatalkan.
    modalStok.addEventListener('click', function(event) {
        if (event.target === modalStok) {
            tutupKonfirmasi();
        }
    });

    // Tekan ESC untuk membatalkan.
    document.addEventListener('keydown', function(event) {
        if (
            event.key === 'Escape' &&
            modalStok.classList.contains('active')
        ) {
            tutupKonfirmasi();
        }
    });
</script>
</body>
</html>
