
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Oleh-Oleh - Noyo Gimbal</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg: #0a0a0a;
            --panel: #151515;
            --soft: #1a1a1a;
            --gold: #e2c997;
            --cream: #f8f4ed;
            --muted: #a89988;
            --border: rgba(226,201,151,.16);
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

        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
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
            background: transparent;
            color: var(--cream);
            border: 0;
            border-radius: 7px;
            font-size: 12px;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background: rgba(226,201,151,.1);
            color: var(--gold);
        }

        .page {
            width: 92%;
            max-width: 1450px;
            margin: 32px auto;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0,1fr) 360px;
            gap: 22px;
            align-items: start;
        }

        .panel {
            padding: 23px;
            border: 1px solid var(--border);
            background: var(--panel);
            border-radius: 19px;
        }

        h1, h2 {
            font-family: 'Playfair Display', serif;
        }

        h1 {
            font-size: 23px;
            margin: 0 0 20px;
        }

        h2 {
            font-size: 21px;
            margin: 0 0 20px;
        }

        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search input {
            flex: 1;
            min-width: 0;
        }

        input {
            padding: 12px;
            background: var(--soft);
            color: var(--cream);
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .btn {
            padding: 12px 15px;
            background: var(--gold);
            border: 0;
            border-radius: 9px;
            color: #0a0a0a;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill,minmax(175px,1fr));
            gap: 15px;
        }

        .product {
            padding: 12px;
            background: var(--soft);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 14px;
        }

        .product img {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h3 {
            margin: 12px 0 5px;
            font-size: 14px;
        }

        .category, .stock {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .stock { color: #8fc99a; }

        .stock.low { color: var(--gold); }

        .price {
            display: block;
            color: var(--gold);
            margin: 12px 0;
            font-weight: 700;
            font-size: 14px;
        }

        .product .btn { width: 100%; }
        .product .btn:disabled {
            background: #555;
            color: #aaa;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .cart-item {
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .cart-name {
            font-size: 13px;
            font-weight: 700;
        }

        .cart-info {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }

        .cart-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
        }

        .cart-actions form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty { width: 75px; padding: 9px; }

        .small-btn {
            padding: 9px 11px;
            background: var(--soft);
            color: var(--gold);
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 24px 0;
        }

        .total strong {
            color: var(--gold);
            font-size: 22px;
        }

        .full { width: 100%; }


        .cash-payment-box {
            margin-top: 15px;
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: rgba(226,201,151,.035);
        }

        .cash-payment-box[hidden] {
            display: none !important;
        }

        .cash-payment-box label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .cash-payment-box input {
            width: 100%;
        }

        .cash-change {
            margin-top: 14px;
            padding: 13px;
            background: var(--soft);
            border-radius: 9px;
            text-align: center;
        }

        .cash-change span {
            display: block;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .cash-change strong {
            color: var(--gold);
            font-size: 22px;
        }

        .cash-hint {
            margin: 10px 0 0;
            font-size: 11px;
            color: var(--muted);
        }

        .cash-hint.error {
            color: #e09a91;
        }

        .btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .alert {
            margin-bottom: 20px;
            padding: 14px;
            color: var(--gold);
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 13px;
        }

        .empty {
            padding: 20px;
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }

        @media(max-width:850px) {
            .layout { grid-template-columns: 1fr; }
            .page { width: 94%; }
            .username { display: none; }
            .topbar { padding: 17px 4%; }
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

.qty-update-form {
    flex-wrap: wrap;
}

.qty-error-message {
    display: none;
    width: 100%;
    color: #ef7676;
    font-size: 11px;
    line-height: 1.5;
    margin: 3px 0 0;
}

.qty-error-message.show {
    display: block;
}

.qty.invalid {
    border-color: #ef7676;
    box-shadow: 0 0 0 3px rgba(239,118,118,.08);
}

    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">Noyo <span>Gimbal</span></div>

    <div class="nav-right">
        <span class="username">
            {{ $kasir?->nama ?? 'Kasir Oleh-Oleh' }}
        </span>

        <details class="nav-dropdown">
            <summary>
                <i class="fas fa-bars"></i>
                Menu Fitur
                <i class="fas fa-chevron-down"></i>
            </summary>

            <nav class="dropdown-content">
                <a href="{{ route('kasir.oleholeh.pos') }}">
                    <i class="fas fa-shopping-bag"></i>
                    Katalog Oleh-Oleh
                </a>

                <a href="{{ route('kasir.oleholeh.pos.riwayat') }}">
                    <i class="fas fa-clock-rotate-left"></i>
                    Riwayat Transaksi
                </a>

                <a href="{{ url('/kasir-oleholeh/stok') }}">
                    <i class="fas fa-boxes-stacked"></i>
                    Atur Stok
                </a>

                <form method="POST" action="{{ route('logout') }}">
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

    <div class="layout">

        <section class="panel">
            <h1>Katalog Oleh-Oleh</h1>

            <form class="search"
                  method="GET"
                  action="{{ route('kasir.oleholeh.pos') }}">

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari produk oleh-oleh...">

                <button class="btn" type="submit">
                    Cari
                </button>
            </form>

            <div class="products">

                @forelse($produks as $produk)
                    <article class="product">

                        <img
                            src="{{ !empty($produk->gambar) ? (filter_var($produk->gambar, FILTER_VALIDATE_URL) ? $produk->gambar : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $produk->gambar), '/'))) : asset('images/no-image.png') }}"
                            alt="{{ $produk->nama }}"
                            onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">
                        <h3>{{ $produk->nama }}</h3>

                        <div class="category">
                            {{ $produk->jenis }}
                        </div>

                        <div class="stock
                            {{ $produk->stok <= 0 ? 'low' : ($produk->stok <= 5 ? 'low' : '') }}">

                            Stok: {{ $produk->stok }}

                            @if ($produk->stok <= 0)
                                (Habis)
                            @elseif ($produk->stok <= 5)
                                (Terbatas)
                            @else
                                (Tersedia)
                            @endif

                        </div>

                        <span class="price">
                            {{ $produk->formatted_harga }}
                        </span>

                        <form method="POST"
                            action="{{ route('kasir.oleholeh.pos.tambah') }}">
                            @csrf

                            <input
                                type="hidden"
                                name="id_oleh_oleh"
                                value="{{ $produk->id_oleh_oleh }}">

                            <input type="hidden" name="qty" value="1">

                            <button
                                class="btn"
                                type="submit"
                                {{ $produk->stok <= 0 ? 'disabled' : '' }}>

                                @if ($produk->stok <= 0)
                                    Stok Habis
                                @else
                                    <i class="fas fa-plus"></i>
                                    Tambah
                                @endif

                            </button>
                        </form>

                    </article>
                @empty
                    <div class="empty">
                        Produk oleh-oleh tidak ditemukan.
                    </div>
                @endforelse

            </div>
        </section>

        <aside class="panel">
            <h2>
                <i class="fas fa-basket-shopping"></i>
                Keranjang
            </h2>

            @forelse($cart as $item)
                <div class="cart-item">

                    <div class="cart-name">
                        {{ $item['nama'] }}
                    </div>

                    <div class="cart-info">
                        Rp {{ number_format($item['harga'], 0, ',', '.') }}
                        × {{ $item['qty'] }}
                        =
                        Rp {{ number_format(
                            $item['harga'] * $item['qty'],
                            0, ',', '.'
                        ) }}
                    </div>

                    <div class="cart-actions">

                        <form method="POST"
                            class="qty-update-form"
                            action="{{ route('kasir.oleholeh.pos.update') }}"
                            novalidate>
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="id_oleh_oleh"
                                value="{{ $item['id_oleh_oleh'] }}">

                            <input
                                class="qty"
                                type="number"
                                name="qty"
                                min="1"
                                max="99"
                                step="1"
                                required
                                value="{{ $item['qty'] }}">

                            <button class="small-btn" type="submit">
                                <i class="fas fa-check"></i>
                            </button>

                            <p class="qty-error-message" role="alert"></p>
                        </form>

                        <form method="POST"
                              action="{{ route('kasir.oleholeh.pos.hapus') }}">
                            @csrf
                            @method('DELETE')

                            <input
                                type="hidden"
                                name="id_oleh_oleh"
                                value="{{ $item['id_oleh_oleh'] }}">

                            <button class="small-btn" type="submit">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty">
                    Keranjang masih kosong.
                </div>
            @endforelse

            <div class="total">
                <span>Total</span>
                <strong>
                    Rp {{ number_format($total, 0, ',', '.') }}
                </strong>
            </div>


            @if(count($cart) > 0)
                <form method="POST"
                    action="{{ route('kasir.oleholeh.pos.bayar') }}"
                    id="formBayarOlehOleh">
                    @csrf

                    <label for="nama_pelanggan"
                        style="display:block;margin:16px 0 8px;font-size:12px;">
                        Nama Pelanggan
                    </label>

                    <input
                        type="text"
                        id="nama_pelanggan"
                        name="nama_pelanggan"
                        placeholder="Masukkan nama pelanggan"
                        value="{{ old('nama_pelanggan') }}"
                        maxlength="255"
                        required
                        style="width:100%;">

                    
                    <label for="metode_pembayaran"
                        style="display:block;margin:16px 0 8px;font-size:12px;">
                        Metode Pembayaran *
                    </label>

                    <select
                        id="metode_pembayaran"
                        name="metode_pembayaran"
                        required
                        style="width:100%;padding:12px;background:#1a1a1a;
                            color:#f8f4ed;border:1px solid rgba(226,201,151,.16);
                            border-radius:9px;">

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

                    {{-- Input muncul hanya untuk pembayaran Cash --}}
                    <div
                        class="cash-payment-box"
                        id="cashPaymentBox"
                        hidden>

                        <label for="uang_diterima">
                            Uang Diterima (Rp) *
                        </label>

                        <input
                            type="text"
                            id="uang_diterima"
                            name="uang_diterima"
                            value="{{ old('uang_diterima') }}"
                            placeholder="Contoh: 50.000"
                            inputmode="numeric"
                            maxlength="15"
                            autocomplete="off"
                            disabled>

                        <div class="cash-change">
                            <span>Kembalian</span>
                            <strong id="cashChangeValue">Rp 0</strong>
                        </div>

                        <p class="cash-hint" id="cashPaymentHint">
                            Masukkan uang yang diterima.
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="btn full"
                        id="tombolBayarOlehOleh"
                        style="margin-top:18px;"
                        disabled>
                        <span id="teksTombolBayar">
                            Pilih Metode Pembayaran
                        </span>
                    </button>
                </form>
            @endif


            @if(count($cart) > 0)
                <form method="POST"
                      action="{{ route('kasir.oleholeh.pos.kosongkan') }}"
                      style="margin-top:12px;">
                    @csrf
                    @method('DELETE')

                    <button class="small-btn full" type="submit">
                        Kosongkan Keranjang
                    </button>
                </form>
            @endif
        </aside>

    </div>
</main>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formBayarOlehOleh');
    const metode = document.getElementById('metode_pembayaran');
    const cashBox = document.getElementById('cashPaymentBox');
    const uangInput = document.getElementById('uang_diterima');
    const kembalian = document.getElementById('cashChangeValue');
    const hint = document.getElementById('cashPaymentHint');
    const tombol = document.getElementById('tombolBayarOlehOleh');
    const teksTombol = document.getElementById('teksTombolBayar');

    if (!form || !metode || !cashBox || !uangInput || !tombol) {
        return;
    }

    const totalBelanja = @json((int) $total);
    let sedangDiproses = false;

    function rupiah(nilai) {
        return 'Rp ' + Number(nilai).toLocaleString('id-ID');
    }

    function bacaUang() {
        return Number(uangInput.value.replace(/\D/g, '')) || 0;
    }

    function perbarui() {
        const cash = metode.value === 'Cash';
        const qris = metode.value === 'QRIS';

        cashBox.hidden = !cash;
        uangInput.disabled = !cash;
        uangInput.required = cash;

        if (cash) {
            const cukup = bacaUang() >= totalBelanja;

            kembalian.textContent = rupiah(
                Math.max(0, bacaUang() - totalBelanja)
            );

            hint.textContent = cukup
                ? 'Uang diterima sudah mencukupi.'
                : 'Uang diterima belum mencukupi.';

            hint.classList.toggle('error', !cukup);

            teksTombol.textContent = 'Konfirmasi Pembayaran Cash';
            tombol.disabled = !cukup || sedangDiproses;
        } else if (qris) {
            teksTombol.textContent = 'Lanjut Pembayaran QRIS';
            tombol.disabled = sedangDiproses;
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

        perbarui();
    });

    metode.addEventListener('change', perbarui);

    form.addEventListener('submit', function (event) {
        perbarui();

        if (sedangDiproses || tombol.disabled || !form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        sedangDiproses = true;
        tombol.disabled = true;
        teksTombol.textContent = 'Memproses Pembayaran...';
    });

    perbarui();
});
</script>

<script>
document.querySelectorAll('.qty-update-form').forEach(function (form) {
    const input = form.querySelector('input[name="qty"]');
    const error = form.querySelector('.qty-error-message');

    function validasiJumlah() {
        const nilai = input.value.trim();
        const jumlah = Number(nilai);
        let pesan = '';

        if (input.validity.badInput) {
            pesan = 'Jumlah harus berupa angka bulat.';
        } else if (nilai === '') {
            pesan = 'Jumlah barang wajib diisi.';
        } else if (!Number.isInteger(jumlah)) {
            pesan = 'Jumlah harus berupa angka bulat.';
        } else if (jumlah < 1) {
            pesan = 'Jumlah minimal 1 barang.';
        } else if (jumlah > 99) {
            pesan = 'Jumlah maksimal 99 barang.';
        }

        error.textContent = pesan;
        error.classList.toggle('show', pesan !== '');
        input.classList.toggle('invalid', pesan !== '');
        input.setAttribute('aria-invalid', pesan !== '' ? 'true' : 'false');

        return pesan === '';
    }

    form.addEventListener('submit', function (event) {
        if (!validasiJumlah()) {
            event.preventDefault();
            input.focus();
        }
    });

    input.addEventListener('input', validasiJumlah);
});
</script>

</body>
</html>
