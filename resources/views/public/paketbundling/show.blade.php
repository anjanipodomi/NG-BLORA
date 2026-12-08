
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $paketBundling->nama_paket }} - Noyo Gimbal View</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg: #0a0a0a;
            --card: #151515;
            --accent: #e2c997;
            --muted: #a89988;
            --text: #f8f4ed;
            --border: rgba(226,201,151,.16);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            line-height: 1.7;
        }

        .detail-container {
            width: 92%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 0 70px;
        }

        .brand {
            color: var(--accent);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 28px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--accent);
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: minmax(0,1fr) minmax(0,1fr);
            gap: 28px;
            align-items: start;
        }

        .detail-image {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            display: block;
            border-radius: 22px;
            border: 1px solid var(--border);
        }

        .image-placeholder {
            aspect-ratio: 4 / 3;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 12px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            color: var(--muted);
        }

        .image-placeholder i {
            font-size: 45px;
            color: var(--accent);
        }

        .detail-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 28px;
        }

        .package-badge {
            display: inline-block;
            background: rgba(226,201,151,.08);
            border: 1px solid var(--border);
            color: var(--accent);
            border-radius: 30px;
            padding: 5px 14px;
            font-size: 12px;
            font-weight: 600;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(28px,4vw,42px);
            line-height: 1.3;
            margin: 18px 0 12px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin: 0 0 16px;
        }

        .description {
            color: var(--muted);
            font-size: 14px;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .price-box {
            padding: 20px 0;
            margin: 20px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .price-label {
            color: var(--muted);
            font-size: 13px;
        }

        .price {
            color: var(--accent);
            font-size: 32px;
            font-weight: 700;
        }

        .included-box {
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: rgba(226,201,151,.045);
            margin-bottom: 22px;
        }

        .included-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .included-item:last-child {
            margin-bottom: 0;
        }

        .included-item i {
            color: var(--accent);
            width: 20px;
            text-align: center;
        }

        .reservation-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            background: var(--accent);
            color: #17130e;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .reservation-button:hover {
            background: #f0d9ae;
            transform: translateY(-2px);
        }

        .component-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 24px;
            margin-top: 28px;
        }

        .component-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .component-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid rgba(255,255,255,.06);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .component-list li:last-child {
            border-bottom: none;
        }

        .component-list i {
            color: var(--accent);
            flex-shrink: 0;
        }

        .empty-text {
            color: var(--muted);
            font-size: 14px;
        }

        .terms-card {
            margin-top: 28px;
        }

        .terms-card ul {
            padding-left: 20px;
            margin-bottom: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .terms-card li {
            margin-bottom: 9px;
        }

        .footer-text {
            text-align: center;
            margin-top: 35px;
            font-size: 12px;
            color: var(--muted);
        }

        @media (max-width: 768px) {
            .detail-grid,
            .component-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .detail-container {
                width: 92%;
                padding-top: 24px;
            }

            .detail-card {
                padding: 20px;
                border-radius: 17px;
            }

            .price {
                font-size: 28px;
            }

            .detail-image {
                border-radius: 17px;
            }
        }
    </style>
</head>

<body>

@php
    $resolveBundleImage = static function ($path) {
        if (!is_string($path) && !is_numeric($path)) {
            return null;
        }

        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = str_replace('\\', '/', $path);
        $path = ltrim($path, '/');

        do {
            $previousPath = $path;

            $path = preg_replace(
                '#^(?:(?:public|storage)/|app/public/)+#i',
                '',
                $path
            );

        } while ($path !== $previousPath);

        $path = ltrim((string) $path, '/');

        return $path !== ''
            ? asset('storage/' . $path)
            : null;
    };

    $bundleImageFallback = asset('images/no-image.png');

    $gambarPaket = $resolveBundleImage(
        $paketBundling->gambar
    ) ?: $bundleImageFallback;
@endphp

<main class="detail-container">
    <div class="brand">
        Noyo Gimbal View
    </div>

    <a href="{{ route('public.paketbundling.index') }}"
       class="back-link">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Paket Outing
    </a>

    <div class="detail-grid">

        <div>
            <img
                src="{{ $gambarPaket }}"
                alt="{{ $paketBundling->nama_paket }}"
                class="detail-image"
                onerror="
                    this.onerror = null;
                    this.src = '{{ $bundleImageFallback }}';
                "
            >
        </div>

        <section class="detail-card">

            <span class="package-badge">
                TK / SD / SMP
            </span>

            <h1>{{ $paketBundling->nama_paket }}</h1>

            <p class="description">{{ $paketBundling->deskripsi ?: 'Paket kegiatan wisata dan edukasi untuk rombongan sekolah.' }}</p>

            <div class="price-box">

                <div class="price-label">
                    Harga per Rombongan
                </div>

                <div class="price">
                    Rp {{ number_format($paketBundling->harga, 0, ',', '.') }}
                </div>

            </div>

            <div class="included-box">

                @if($paketBundling->wahanas->contains('kategori', 'HTM'))
                    <div class="included-item">
                        <i class="fas fa-circle-check"></i>
                        Sudah termasuk tiket masuk (HTM)
                    </div>
                @endif

                <div class="included-item">
                    <i class="fas fa-circle-check"></i>
                    Sudah termasuk guide / pemandu
                </div>

                <div class="included-item">
                    <i class="fas fa-users"></i>
                    Maksimal 40 peserta per rombongan
                </div>

                <div class="included-item">
                    <i class="fas fa-calendar-days"></i>
                    Reservasi minimal H-7
                </div>

            </div>

            <a href="{{ route('public.paketbundling.reservasi', $paketBundling->id_paket_bundling) }}"
               class="reservation-button">

                <i class="fas fa-calendar-check"></i>
                Reservasi Paket Outing

            </a>

        </section>

    </div>

    <div class="component-grid">

        <section class="detail-card">

            <h2>
                <i class="fas fa-ticket"
                   style="color:var(--accent);"></i>
                Wahana Termasuk
            </h2>

            <ul class="component-list">

                @forelse($paketBundling->wahanas->where('kategori', '!=', 'HTM') as $wahana)

                    <li>
                        <i class="fas fa-circle-check"></i>
                        {{ $wahana->nama_wahana }}
                    </li>

                @empty

                    <li class="empty-text">
                        Belum ada wahana tambahan.
                    </li>

                @endforelse

            </ul>

        </section>

        <section class="detail-card">

            <h2>
                <i class="fas fa-utensils"
                   style="color:var(--accent);"></i>
                Menu Termasuk
            </h2>

            <ul class="component-list">

                @forelse($paketBundling->menus as $menu)

                    <li>
                        <i class="fas fa-circle-check"></i>
                        {{ $menu->nama_menu }}
                    </li>

                @empty

                    <li class="empty-text">
                        Belum ada menu tambahan.
                    </li>

                @endforelse

            </ul>

        </section>

    </div>

    <section class="detail-card terms-card">

        <h2>Ketentuan Reservasi</h2>

        <ul>
            <li>Paket diperuntukkan bagi rombongan sekolah TK, SD, dan SMP.</li>
            <li>Maksimal 40 peserta dalam satu reservasi.</li>
            <li>Reservasi dilakukan minimal 7 hari sebelum tanggal kunjungan.</li>
            <li>Harga paket berlaku untuk satu rombongan, bukan per peserta.</li>
            <li>Tersedia pilihan pembayaran Tanpa DP, DP 50%, atau Lunas.</li>
            <li>Koordinasi kegiatan dilakukan bersama Admin melalui WhatsApp.</li>
        </ul>

    </section>

    <div class="footer-text">
        &copy; {{ date('Y') }} Noyo Gimbal View
    </div>

</main>

</body>
</html>
