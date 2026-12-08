<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kasir Menu - Noyo Gimbal</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg-primary: #0a0a0a;
            --bg-secondary: #151515;
            --bg-soft: #1a1a1a;
            --text-primary: #f8f4ed;
            --text-secondary: #d4c9b5;
            --text-muted: #a89988;
            --accent: #e2c997;
            --accent-hover: #d4b384;
            --border-soft: rgba(255,255,255,.07);
            --border-gold: rgba(226,201,151,.16);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Inter','DM Sans',Arial,sans-serif;
        }

        button, input { font: inherit; }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 5%;
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-gold);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 21px;
            font-weight: 700;
        }

        .brand span { color: var(--accent); }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-dropdown { position: relative; }

        .nav-dropdown summary {
            cursor: pointer;
            color: var(--accent);
            font-size: 13px;
            font-weight: 600;
            list-style: none;
        }

        .nav-dropdown summary::-webkit-details-marker {
            display: none;
        }

        .dropdown-content {
            position: absolute;
            top: 32px;
            right: 0;
            min-width: 205px;
            padding: 10px;
            border: 1px solid var(--border-gold);
            border-radius: 12px;
            background: var(--bg-soft);
            box-shadow: 0 12px 35px rgba(0,0,0,.4);
        }

        .dropdown-content a,
        .dropdown-content button {
            display: block;
            width: 100%;
            padding: 12px;
            color: var(--text-primary);
            text-align: left;
            text-decoration: none;
            font-size: 12px;
            border: 0;
            background: transparent;
            cursor: pointer;
            border-radius: 8px;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background: rgba(226,201,151,.1);
            color: var(--accent);
        }

        .username {
            font-size: 12px;
            color: var(--text-muted);
        }

        .page {
            width: 92%;
            max-width: 1450px;
            margin: 32px auto;
        }

        .heading h1 {
            margin: 0 0 8px;
            font-family: 'Playfair Display',Georgia,serif;
            font-size: 30px;
        }

        .heading p {
            margin: 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        .pos-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 360px;
            gap: 22px;
            align-items: start;
            margin-top: 25px;
        }

        .panel {
            background: var(--bg-secondary);
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 22px;
        }

        .panel-title {
            margin: 0 0 20px;
            font-family: 'Playfair Display',Georgia,serif;
            font-size: 21px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input,
        .qty-input {
            padding: 12px;
            color: var(--text-primary);
            background: var(--bg-soft);
            border: 1px solid var(--border-gold);
            border-radius: 9px;
            outline: none;
        }

        .search-form input { flex: 1; min-width: 0; }

        .btn {
            padding: 11px 15px;
            color: var(--bg-primary);
            background: var(--accent);
            border: 0;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn:hover { background: var(--accent-hover); }

        .btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill,minmax(175px,1fr));
            gap: 15px;
        }

        .product {
            padding: 12px;
            background: var(--bg-soft);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
        }

        .product img {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h3 {
            font-size: 14px;
            margin: 12px 0 5px;
        }

        .category {
            font-size: 11px;
            color: var(--text-muted);
        }

        .price {
            display: block;
            margin: 10px 0;
            color: var(--accent);
            font-weight: 700;
            font-size: 14px;
        }

        .product .btn { width: 100%; }

        .cart-item {
            padding: 15px 0;
            border-bottom: 1px solid var(--border-soft);
        }

        .cart-name {
            font-size: 13px;
            font-weight: 600;
        }

        .cart-price {
            margin-top: 5px;
            font-size: 12px;
            color: var(--text-muted);
        }


        .cart-note {
            display: block;
            width: 100%;
            min-height: 66px;
            margin: 10px 0;
            padding: 10px;
            resize: vertical;
            border: 1px solid var(--border-gold);
            border-radius: 9px;
            background: var(--bg-soft);
            color: var(--text-primary);
            font: inherit;
            font-size: 12px;
            line-height: 1.5;
        }

        .cart-note-label {
            display: block;
            margin-top: 12px;
            color: var(--text-muted);
            font-size: 12px;
        }

        .cart-update-form {
            flex: 1;
            min-width: 0;
        }

        .cart-update-form .cart-note {
            max-width: 100%;
        }

        .cart-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
        }

        .qty-input { width: 75px; padding: 9px; }

        .small-btn {
            padding: 9px 11px;
            background: var(--bg-soft);
            color: var(--accent);
            border: 1px solid var(--border-gold);
            border-radius: 8px;
            cursor: pointer;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 24px 0;
            font-size: 15px;
        }

        .cart-total strong {
            color: var(--accent);
            font-size: 21px;
        }

        .checkout-btn { width: 100%; padding: 15px; }


        .cash-payment-box {
            margin-bottom: 18px;
            padding: 16px;
            border: 1px solid var(--border-gold);
            border-radius: 12px;
            background: rgba(226,201,151,.035);
        }

        .cash-payment-box[hidden] {
            display: none !important;
        }

        .cash-payment-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .cash-payment-input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-gold);
            border-radius: 9px;
            outline: none;
            background: var(--bg-soft);
            color: var(--text-primary);
        }

        .cash-change-box {
            margin-top: 14px;
            padding: 14px;
            border-radius: 10px;
            background: var(--bg-soft);
            text-align: center;
        }

        .cash-change-box span {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .cash-change-box strong {
            font-size: 22px;
            color: var(--accent);
        }

        .cash-payment-hint {
            margin: 10px 0 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        .cash-payment-hint.error {
            color: #e09a91;
        }


        .empty {
            padding: 25px 10px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
        }

        .alert {
            padding: 13px 15px;
            border: 1px solid var(--border-gold);
            border-radius: 10px;
            margin-top: 20px;
            color: var(--accent);
            background: var(--bg-secondary);
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .pos-layout { grid-template-columns: 1fr; }
            .topbar { padding: 15px 4%; }
            .username { display: none; }
            .page { width: 94%; }
        }

        /* =========================================
   RESPONSIVE POS MENU & OLEH-OLEH
   ========================================= */

@media (max-width: 1024px) {
    .pos-layout,
    .layout {
        grid-template-columns: minmax(0, 1fr);
        gap: 20px;
    }

    .panel {
        min-width: 0;
    }

    .products {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .topbar {
        padding: 14px 4%;
        gap: 10px;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .brand {
        font-size: 20px;
    }

    .username {
        display: none;
    }

    .nav-right {
        gap: 10px;
    }

    .nav-dropdown summary {
        min-height: 44px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .dropdown-content {
        z-index: 110;
    }

    .page {
        width: 94%;
        margin: 20px auto;
    }

    .pos-layout {
        margin-top: 15px;
    }

    .panel {
        padding: 16px;
        border-radius: 16px;
    }

    .panel-title,
    .panel h1,
    .panel h2 {
        font-size: 21px;
        margin-bottom: 16px;
    }

    .products {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .product {
        min-width: 0;
        padding: 10px;
    }

    .product img {
        height: 140px;
    }

    .product h3,
    .cart-name,
    .cart-price,
    .cart-info {
        overflow-wrap: anywhere;
    }

    .product h3 {
        font-size: 13px;
    }

    .btn,
    .small-btn {
        min-height: 44px;
    }

    input,
    select,
    textarea,
    .cart-note {
        font-size: 16px;
        max-width: 100%;
    }

    .qty,
    .qty-input {
        width: 75px;
        min-height: 44px;
    }

    .cart-actions {
        flex-wrap: wrap;
    }

    .cart-total,
    .total {
        flex-wrap: wrap;
        gap: 10px;
    }

    .checkout-btn,
    .full {
        min-height: 48px;
    }

    .cash-payment-box {
        padding: 14px;
    }
}

@media (max-width: 480px) {
    .brand {
        font-size: 18px;
    }

    .panel {
        padding: 12px;
    }

    .products {
        gap: 10px;
    }

    .product img {
        height: 110px;
    }

    .product .btn {
        padding: 10px 6px;
    }

    .search-form,
    .search {
        gap: 8px;
    }

    .cart-total strong,
    .total strong {
        font-size: 20px;
        overflow-wrap: anywhere;
    }
}

@media (max-width: 340px) {
    .products {
        grid-template-columns: minmax(0, 1fr);
    }
}

    
    </style>
</head>

<body>
    <header class="topbar">
        <div class="brand">
            Noyo <span>Gimbal</span>
        </div>

        <div class="nav-right">
            <span class="username">
                {{ $kasir?->nama ?? 'Kasir Menu' }}
            </span>

            <details class="nav-dropdown">
                <summary>
                    <i class="fas fa-bars"></i>
                    Menu Fitur
                    <i class="fas fa-chevron-down"></i>
                </summary>

                <nav class="dropdown-content">
                    
                <a href="{{ route('kasir.menu.pos') }}">
                    <i class="fas fa-utensils"></i>
                    Katalog Menu
                </a>
                
                <a href="{{ route('kasir.menu.pos.riwayat') }}">
                    <i class="fas fa-clock-rotate-left"></i>
                    Riwayat Transaksi
                </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">
                            <i class="fas fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </nav>
            </details>
        </div>
    </header>

    <main class="page">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <div class="pos-layout">
            <section class="panel">
                <h2 class="panel-title">Katalog Menu</h2>

                <form method="GET"
                      action="{{ route('kasir.menu.pos') }}"
                      class="search-form">
                    <input type="search"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari makanan atau minuman...">

                    <button class="btn" type="submit">
                        Cari
                    </button>
                </form>

                <div class="products">
                    @forelse($menus as $menu)
                        <article class="product">
                            <img
                            src="{{ !empty($menu->gambar)
                                ? (filter_var($menu->gambar, FILTER_VALIDATE_URL)
                                    ? $menu->gambar
                                    : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $menu->gambar), '/')))
                                : asset('images/no-image.png') }}"
                            alt="{{ $menu->nama_menu }}"
                            onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">
                            <h3>{{ $menu->nama_menu }}</h3>

                            <div class="category">
                                {{ $menu->kategori }}
                            </div>

                            <span class="price">
                                {{ $menu->formatted_harga }}
                            </span>

                            <form method="POST"
                                  action="{{ route('kasir.menu.pos.tambah') }}">
                                @csrf

                                <input type="hidden"
                                       name="id_menu"
                                       value="{{ $menu->id_menu }}">

                                <input type="hidden" name="qty" value="1">

                                <button type="submit" class="btn">
                                    <i class="fas fa-plus"></i>
                                    Tambah
                                </button>
                            </form>
                        </article>
                    @empty
                        <p class="empty">Menu tidak ditemukan.</p>
                    @endforelse
                </div>
            </section>

            <aside class="panel">
                <h2 class="panel-title">
                    <i class="fas fa-basket-shopping"></i>
                    Keranjang
                </h2>

                @forelse($cart as $item)
                    <div class="cart-item">
                        <div class="cart-name">
                            {{ $item['nama'] }}
                        </div>

                        <div class="cart-price">
                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                            × {{ $item['qty'] }}
                            =
                            Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                        </div>

                        <div class="cart-actions">
                            <form method="POST"
                                action="{{ route('kasir.menu.pos.update') }}"
                                class="cart-update-form">
                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="id_menu"
                                       value="{{ $item['id_menu'] }}">

                                <input class="qty-input"
                                       type="number"
                                       name="qty"
                                       min="1"
                                       max="99"
                                       value="{{ $item['qty'] }}">

                                
                                <label
                                    class="cart-note-label"
                                    for="catatan-menu-{{ $item['id_menu'] }}">
                                    Catatan Pesanan (Opsional)
                                </label>

                                <textarea
                                    class="cart-note"
                                    id="catatan-menu-{{ $item['id_menu'] }}"
                                    name="catatan"
                                    data-menu-id="{{ $item['id_menu'] }}"
                                    maxlength="255"
                                    rows="2"
                                    placeholder="Contoh: 1 es, 1 panas">{{ $item['catatan'] ?? '' }}</textarea>


                                <button class="small-btn" type="submit">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('kasir.menu.pos.hapus') }}">
                                @csrf
                                @method('DELETE')

                                <input type="hidden"
                                       name="id_menu"
                                       value="{{ $item['id_menu'] }}">

                                <button class="small-btn" type="submit"
                                        aria-label="Hapus produk">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="empty">
                        <i class="fas fa-cart-shopping"></i>
                        Keranjang masih kosong.
                    </p>
                @endforelse

                <div class="cart-total">
                    <span>Total</span>
                    <strong>
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>

                @if(count($cart) > 0)
                    <form method="POST"
                        action="{{ route('kasir.menu.pos.bayar') }}"
                        id="formBayarPos">
                        @csrf

                        <div style="margin-bottom:12px;">
                            <label for="nama_pelanggan"
                                style="display:block;margin-bottom:7px;font-size:13px;">
                                Nama Pelanggan
                            </label>

                            <input id="nama_pelanggan"
                                type="text"
                                name="nama_pelanggan"
                                value="{{ old('nama_pelanggan', 'Pelanggan Langsung') }}"
                                required
                                maxlength="255"
                                style="width:100%;padding:12px;border-radius:9px;
                                        border:1px solid var(--border-gold);
                                        background:var(--bg-soft);
                                        color:var(--text-primary);">
                        </div>


                        
                        <div style="margin-bottom:18px;">
                            <label for="metode_pembayaran"
                                style="display:block;margin-bottom:7px;font-size:13px;">
                                Metode Pembayaran *
                            </label>

                            <select
                                id="metode_pembayaran"
                                name="metode_pembayaran"
                                required
                                style="width:100%;padding:12px;border-radius:9px;
                                    border:1px solid var(--border-gold);
                                    background:var(--bg-soft);
                                    color:var(--text-primary);">

                                <option value=""
                                    @selected(!in_array(old('metode_pembayaran'), ['Cash', 'QRIS'], true))>
                                    -- Pilih Metode Pembayaran --
                                </option>

                                <option value="Cash"
                                    @selected(old('metode_pembayaran') === 'Cash')>
                                    Cash (Tunai)
                                </option>

                                <option value="QRIS"
                                    @selected(old('metode_pembayaran') === 'QRIS')>
                                    QRIS
                                </option>
                            </select>
                        </div>

                        {{-- Muncul hanya ketika metode Cash dipilih --}}
                        <div
                            class="cash-payment-box"
                            id="cashPaymentBox"
                            hidden>

                            <label
                                for="uang_diterima"
                                class="cash-payment-label">
                                Uang Diterima (Rp) *
                            </label>

                            <input
                                type="text"
                                id="uang_diterima"
                                name="uang_diterima"
                                class="cash-payment-input"
                                value="{{ old('uang_diterima') }}"
                                placeholder="Contoh: 50.000"
                                inputmode="numeric"
                                autocomplete="off"
                                disabled>

                            <div class="cash-change-box">
                                <span>Kembalian</span>
                                <strong id="cashChangeValue">Rp 0</strong>
                            </div>

                            <p
                                class="cash-payment-hint"
                                id="cashPaymentHint">
                                Masukkan nominal uang yang diterima.
                            </p>

                        </div>


                        <button
                            class="btn checkout-btn"
                            type="submit"
                            id="tombolBayarPos"
                            disabled>
                            <i class="fas fa-credit-card"></i>
                            <span id="teksTombolBayar">
                                Pilih Metode Pembayaran
                            </span>
                        </button>
                    </form>
                @endif


                @if(count($cart) > 0)
                    <form method="POST"
                          action="{{ route('kasir.menu.pos.kosongkan') }}"
                          style="margin-top:12px;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="small-btn"
                                style="width:100%;">
                            Kosongkan Keranjang
                        </button>
                    </form>
                @endif
            </aside>
        </div>
    </main>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const metode = document.getElementById('metode_pembayaran');
    const cashBox = document.getElementById('cashPaymentBox');
    const uangInput = document.getElementById('uang_diterima');
    const kembalian = document.getElementById('cashChangeValue');
    const hint = document.getElementById('cashPaymentHint');
    const tombol = document.getElementById('tombolBayarPos');
    const teksTombol = document.getElementById('teksTombolBayar');
    const form = document.getElementById('formBayarPos');

    if (!metode || !cashBox || !uangInput || !tombol || !form) {
        return;
    }

    const totalBelanja = @json((int) $total);

    const formatRupiah = function (angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    };

    const bacaUang = function () {
        return Number(uangInput.value.replace(/\D/g, '')) || 0;
    };

    function perbaruiPembayaran() {
        const pilihan = metode.value;
        const cashDipilih = pilihan === 'Cash';
        const qrisDipilih = pilihan === 'QRIS';

        cashBox.hidden = !cashDipilih;
        uangInput.disabled = !cashDipilih;
        uangInput.required = cashDipilih;

        if (cashDipilih) {
            const uang = bacaUang();
            const cukup = uang >= totalBelanja;

            kembalian.textContent = formatRupiah(
                Math.max(0, uang - totalBelanja)
            );

            hint.textContent = cukup
                ? 'Uang diterima sudah mencukupi.'
                : 'Masukkan uang minimal sebesar total belanja.';

            hint.classList.toggle('error', !cukup);

            teksTombol.textContent = 'Konfirmasi Pembayaran Cash';
            tombol.disabled = !cukup;
        } else if (qrisDipilih) {
            teksTombol.textContent = 'Lanjut Pembayaran QRIS';
            tombol.disabled = false;
        } else {
            teksTombol.textContent = 'Pilih Metode Pembayaran';
            tombol.disabled = true;
        }
    }

    uangInput.addEventListener('input', function () {
        const angka = uangInput.value.replace(/\D/g, '');

        uangInput.value = angka
            ? Number(angka).toLocaleString('id-ID')
            : '';

        perbaruiPembayaran();
    });

    metode.addEventListener('change', perbaruiPembayaran);

    form.addEventListener('submit', function (event) {
        perbaruiPembayaran();

        if (tombol.disabled || !form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        form.querySelectorAll('.checkout-note').forEach(function (input) {
            input.remove();
        });

        document.querySelectorAll('.cart-note').forEach(function (textarea) {
            const input = document.createElement('input');

            input.type = 'hidden';
            input.className = 'checkout-note';
            input.name = 'catatan_menu[' + textarea.dataset.menuId + ']';
            input.value = textarea.value.trim();

            form.appendChild(input);
        });

        tombol.disabled = true;
        teksTombol.textContent = 'Memproses Pembayaran...';
    });

    perbaruiPembayaran();
});
</script>

</body>
</html>
