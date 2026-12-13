@extends('public.layouts.app')

@section('title', 'Home')

@section('content')

@php
    $tiketWahanas = collect($tiketWahanas ?? [])->sortByDesc('harga')->take(4)->values();
    $paketBundlings = collect($paketBundlings ?? [])->sortByDesc('harga')->take(4)->values();
    $olehOleh = collect($olehOleh ?? [])->sortByDesc('harga')->take(4)->values();
    $events = collect($events ?? []);
@endphp

<section class="home-hero">

    <div class="hero-background">
        <video
            class="hero-video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            aria-hidden="true"
        >
            <source src="{{ asset('video/noyo.mp4') }}" type="video/mp4">
        </video>
    </div>

    <div class="hero-overlay"></div>

    <div class="hero-content public-container">

        <span class="hero-eyebrow">
            WISATA • KULINER • PENGALAMAN
        </span>

        <h1>
            Nikmati Serunya
            <span>Noyo Gimbal</span>
        </h1>

        <p>
            Jelajahi paket wisata, wahana, oleh-oleh,
            dan event menarik dalam satu tempat.
        </p>

        <div class="hero-actions">
        </div>

    </div>

</section>

<section class="home-about public-container" id="tentang">

    <div class="home-about-image">

        @if(file_exists(public_path('images/noyo2.jpg')))
            <img
                src="{{ asset('images/noyo2.jpg') }}"
                alt="Patung ikonik Noyo Gimbal View"
                loading="lazy"
            >
        @else
            <div class="home-about-placeholder">
                Noyo Gimbal View
            </div>
        @endif

        <div class="home-about-image-caption">
            <span>DESTINASI WISATA</span>
            <strong>Jepon, Blora</strong>
        </div>

    </div>

    <div class="home-about-content">

        <span class="section-eyebrow">
            TENTANG KAMI
        </span>

        <h2>
            Kenali Lebih Dekat
            <span>Noyo Gimbal View.</span>
        </h2>

        <p>
            Noyo Gimbal View merupakan destinasi wisata
            yang berlokasi di Bangsri,
            Kecamatan Jepon, Kabupaten Blora, Jawa Tengah.
        </p>

        <p>
            Nikmati berbagai pilihan wahana, pengalaman
            outing bersama rombongan sekolah, sajian
            kuliner, serta oleh-oleh dalam satu destinasi.
            Tempat untuk menikmati waktu bersama keluarga,
            teman, dan orang-orang terdekat.
        </p>

        <a href="#lokasi" class="text-link">
            <span>Temukan Lokasi Kami</span>
            <span>→</span>
        </a>

    </div>

</section>

@php
    $resolveHomeImage = function ($path) {
        if (!is_string($path) || trim($path) === '') {
            return null;
        }

        $path = trim($path);

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }
        $path = str_replace('\\', '/', $path);
        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        if (str_starts_with($path, 'public/')) {
            $path = substr($path, strlen('public/'));
        }

        $path = ltrim($path, '/');

        return $path !== '' ? asset('storage/' . $path) : null;
    };

    $homeImageFallback = asset('images/no-image.png');
@endphp

{{-- KONTAK DAN JAM OPERASIONAL --}}

<section class="home-contact public-container" id="kontak">

    <div class="home-info-heading">

        <span class="section-eyebrow">
            INFORMASI KUNJUNGAN
        </span>

        <h2>Terhubung dengan Kami</h2>

        <p>
            Informasi jam operasional dan kontak
            untuk membantu merencanakan kunjunganmu.
        </p>

    </div>

    <div class="home-contact-grid">

        {{-- JAM OPERASIONAL --}}

        <article class="home-contact-card">

            <div class="home-contact-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>

                </svg>

            </div>

            <h3>Jam Operasional</h3>

            <p>Senin – Minggu</p>

            <strong>07.00 – 21.00 WIB</strong>

        </article>

        {{-- WHATSAPP --}}

        <article class="home-contact-card">

            <div class="home-contact-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6">

                    <path d="M20 11.5a8 8 0 0 1-8 8
                             8.8 8.8 0 0 1-3.5-.8L4 20
                             l1.3-4.5A8 8 0 1 1 20 11.5Z"/>

                    <path d="m9 8 1 3-1 1
                             3 3 1-1 3 1"/>

                </svg>

            </div>

            <h3>WhatsApp</h3>

            <p>0852-8194-8157</p>

            <a
                href="https://wa.me/6285281948157?text=Halo%20Noyo%20Gimbal%2C%20saya%20ingin%20bertanya%20tentang%20informasi%20kunjungan."
                target="_blank"
                rel="noopener noreferrer"
            >
                Hubungi Kami ↗
            </a>

        </article>

        {{-- INSTAGRAM --}}

        <article class="home-contact-card">

            <div class="home-contact-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6">

                    <rect x="3" y="3" width="18"
                          height="18" rx="5"/>

                    <circle cx="12" cy="12" r="4"/>
                    <circle cx="17.5" cy="6.5" r=".8"/>

                </svg>

            </div>

            <h3>Instagram</h3>

            <p>{{ '@noyo_gimbal_view' }}</p>

            <a
                href="https://www.instagram.com/noyo_gimbal_view/"
                target="_blank"
                rel="noopener noreferrer"
            >
                Kunjungi Instagram ↗
            </a>

        </article>

    </div>

</section>

<section class="home-location" id="lokasi">

    <div class="public-container">

        <div class="location-header">

            <div>

                <span class="section-eyebrow">
                    LOKASI KAMI
                </span>

                <h2>Temukan Noyo Gimbal</h2>

                <p>
                    Rencanakan perjalananmu dan nikmati
                    pengalaman wisata bersama keluarga
                    di Noyo Gimbal View.
                </p>

            </div>

            <a
                href="https://www.google.com/maps/dir/?api=1&destination=NOYO%20GIMBAL%20VIEW%2C%20Bangsri%2C%20Jepon%2C%20Blora"
                target="_blank"
                rel="noopener noreferrer"
                class="location-button"
            >
                <span>Petunjuk Arah</span>
                <span>↗</span>
            </a>

        </div>

        <div class="location-map">

            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.145431476958!2d111.44944037381165!3d-6.9921463930089205!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77414ae0c51af5%3A0x158a10d73edbab!2sNOYO%20GIMBAL%20VIEW!5e0!3m2!1sid!2sid!4v1796316837853!5m2!1sid!2sid"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                title="Lokasi Noyo Gimbal View"
            ></iframe>

        </div>

        <div class="home-address">

            <span class="section-eyebrow">
                ALAMAT LENGKAP
            </span>

            <p>
                2F42+XM6, Sawah, Bangsri, Kec. Jepon,
                Kabupaten Blora, Jawa Tengah 58261.
            </p>

        </div>

    </div>

</section>

    {{-- TIKET MASUK / HTM --}}

    <section class="home-htm public-container" id="htm">

        @forelse ($tiketHtm as $htm)

            <div class="home-htm-card">

                <div class="home-htm-image">

                    <img
                        src="{{ $resolveHomeImage($htm->gambar) ?: $homeImageFallback }}"
                        alt="{{ $htm->nama_wahana }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ $homeImageFallback }}';"
                    >

                </div>

                <div class="home-htm-content">

                    <span class="section-eyebrow">
                        MULAI PETUALANGANMU
                    </span>

                    <h2>Tiket Masuk Noyo Gimbal</h2>

                    <p>
                        Awali pengalaman wisatamu dengan membeli
                        tiket masuk Noyo Gimbal View sebelum
                        menikmati berbagai wahana pilihan.
                    </p>

                    <div class="home-htm-price">

                        <strong>
                            Rp {{ number_format($htm->harga, 0, ',', '.') }}
                        </strong>

                        <span>/ orang</span>

                    </div>

                    <div class="home-htm-actions">

                    <div class="home-htm-button-group">

                        <form
                            action="{{ route('pesanan.keranjang.tambah') }}"
                            method="POST"
                            class="home-htm-cart-form"
                        >
                            @csrf

                            <input type="hidden" name="type" value="wahana">

                            <input type="hidden" name="id"
                                value="{{ $htm->id_tiket_wahana }}">

                            <input type="hidden" name="qty" value="1">

                            <button
                                type="submit"
                                class="home-htm-cart-button"
                                aria-label="Tambah tiket masuk ke keranjang"
                                title="Tambah ke keranjang"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="22"
                                    height="22"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <circle cx="9" cy="21" r="1"/>
                                    <circle cx="20" cy="21" r="1"/>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                </svg>
                            </button>

                        </form>

                        <a
                            href="{{ route('public.tiket-masuk.show', $htm->id_tiket_wahana) }}"
                            class="home-htm-button"
                        >
                            Lihat Detail &amp; Pesan
                            <span>→</span>
                        </a>

                    </div>

                    <span class="home-htm-note">
                        Tiket wahana dijual terpisah.
                    </span>

                </div>

                </div>

            </div>

        @empty

            <div class="home-htm-unavailable">
                <h2>Tiket Masuk Noyo Gimbal</h2>
                <p>Tiket masuk sedang tidak tersedia.</p>
            </div>

        @endforelse

    </section>

@if ($tiketWahanas->isNotEmpty())
    @php
        $latestWahanas = $tiketWahanas->take(4);
    @endphp

    <section class="home-section public-container" id="wahana">
        <div class="section-header">
            <div>
                <span class="section-eyebrow">PENGALAMAN</span>
                <h2>Jelajahi Wahana</h2>
            </div>
        </div>

        <div class="wahana-home-grid">
            @foreach ($latestWahanas as $wahana)
                <a href="{{ route('public.tiket-wahana.show', $wahana->id_tiket_wahana) }}" class="wahana-home-card">
                    <div class="wahana-home-image">
                        <img
                            src="{{ $resolveHomeImage($wahana->gambar) ?: $homeImageFallback }}"
                            alt="{{ $wahana->nama_wahana }}"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ $homeImageFallback }}';"
                        >
                        <div class="wahana-overlay"></div>
                        <div class="wahana-price">Rp {{ number_format($wahana->harga, 0, ',', '.') }}</div>
                    </div>

                    <div class="wahana-home-content">
                        <span class="small-label">TIKET WAHANA</span>
                        <h3>{{ $wahana->nama_wahana }}</h3>
                        @if ($wahana->ketentuan)
                            <p>{{ \Illuminate\Support\Str::limit($wahana->ketentuan, 85) }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <div class="section-more">
            <a href="{{ route('public.tiket-wahana.index') }}" class="section-more-link">
                <span>Wahana Lainnya</span>
                <span>→</span>
            </a>
        </div>
    </section>
@endif

@if ($paketBundlings->isNotEmpty())
    <section class="bundling-section">
        <div class="public-container">
            <div class="section-header">
                <div>
                    <span class="section-eyebrow">PAKET PILIHAN</span>
                    <h2>Paket Outing</h2>
                </div>
            </div>

            <div class="bundling-grid">
                @foreach ($paketBundlings as $paket)
                    <a href="{{ route('public.paketbundling.show', $paket->id_paket_bundling) }}" class="bundling-card">
                        <div class="bundling-image">
                            <img
                                src="{{ $resolveHomeImage($paket->gambar) ?: $homeImageFallback }}"
                                alt="{{ $paket->nama_paket }}"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ $homeImageFallback }}';"
                            >
                            @if ($paket->untuk)
                                <span class="bundling-badge">{{ $paket->untuk }}</span>
                            @endif
                        </div>

                        <div class="bundling-content">
                            <span class="small-label">Paket Outing</span>
                            <h3>{{ $paket->nama_paket }}</h3>

                            @if ($paket->deskripsi)
                                <p>{{ \Illuminate\Support\Str::limit($paket->deskripsi, 100) }}</p>
                            @endif

                            @php
                                $paketMenus = collect($paket->menus ?? []);
                                $paketWahanas = collect($paket->wahanas ?? []);
                            @endphp

                            @if ($paketMenus->isNotEmpty() || $paketWahanas->isNotEmpty())
                                <div class="bundling-items">
                                    @foreach ($paketMenus->take(2) as $menu)
                                        <span>{{ $menu->nama_menu }}</span>
                                    @endforeach
                                    @foreach ($paketWahanas->take(2) as $wahana)
                                        <span>{{ $wahana->nama_wahana }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="card-bottom">
                                <span class="card-price">Rp {{ number_format($paket->harga, 0, ',', '.') }}</span>
                                <span class="card-arrow">→</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="section-more">
                <a href="{{ route('public.paketbundling.index') }}" class="section-more-link">
                    <span>Paket Outing Lainnya</span>
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>
@endif

@php
    $latestEvents = $events
        ->filter(function ($event) {
            if (empty($event->tanggal)) {
                return false;
            }

            try {
                $eventDate = \Illuminate\Support\Carbon::parse($event->tanggal);

                return $eventDate->isToday() || $eventDate->isFuture();
            } catch (\Throwable $exception) {
                return false;
            }
        })
        ->sortBy(function ($event) {
            return \Illuminate\Support\Carbon::parse($event->tanggal)->timestamp;
        })
        ->take(3);
@endphp

@if ($latestEvents->isNotEmpty())

    <section class="event-home-section">

        <div class="public-container">

            <div class="section-header">

                <div>

                    <span class="section-eyebrow">
                        AGENDA
                    </span>

                    <h2>
                        Event Mendatang
                    </h2>

                </div>

            </div>

            <div class="home-event-list">

                @foreach ($latestEvents as $event)

                    @php
                        $eventDate = \Illuminate\Support\Carbon::parse($event->tanggal);
                        $isToday = $eventDate->isToday();
                    @endphp

                    <a
                        href="{{ route('public.event.show', $event->id_event) }}"
                        class="home-event-card"
                    >

                        <div class="home-event-image">

                            <img
                                src="{{ $event->gambar_url ?: $homeImageFallback }}"
                                alt="{{ $event->judul }}"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ $homeImageFallback }}';"
                            >

                        </div>

                        <div class="home-event-date">

                            <strong>
                                {{ $eventDate->format('d') }}
                            </strong>

                            <span>
                                {{ strtoupper($eventDate->copy()->locale('id')->translatedFormat('M')) }}
                            </span>

                        </div>

                        <div class="home-event-content">

                            <div class="home-event-meta">

                                @if ($isToday)

                                    <span class="today-label">
                                        HARI INI
                                    </span>

                                @endif

                                <span>
                                    {{ $eventDate->locale('id')->translatedFormat('l') }}
                                </span>

                            </div>

                            <h3>
                                {{ $event->judul }}
                            </h3>

                            @if ($event->deskripsi)

                                <p>
                                    {{ \Illuminate\Support\Str::limit($event->deskripsi, 110) }}
                                </p>

                            @endif

                            <span class="event-detail-link">
                                Lihat Detail →
                            </span>

                        </div>

                    </a>

                @endforeach

            </div>

            <div class="section-more">
                <a href="{{ route('public.event.index') }}" class="section-more-link">
                    <span>Event Lainnya</span>
                    <span>→</span>
                </a>
            </div>

        </div>

    </section>

@endif

@if ($olehOleh->isNotEmpty())

    @php
        $latestOlehOleh = $olehOleh->take(4);
    @endphp

    <section class="home-section public-container">

        <div class="section-header">

            <div>

                <span class="section-eyebrow">
                    BUAH TANGAN
                </span>

                <h2>
                    Oleh-Oleh
                </h2>

            </div>

        </div>

        <div class="oleh-home-grid">

            @foreach ($latestOlehOleh as $item)

                <a
                    href="{{ route('public.oleholeh.show', $item->id_oleh_oleh) }}"
                    class="oleh-home-card"
                >

                    <div class="oleh-home-image">

                        <img
                            src="{{ $resolveHomeImage($item->gambar) ?: $homeImageFallback }}"
                            alt="{{ $item->nama }}"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ $homeImageFallback }}';"
                        >

                        @if ($item->jenis)

                            <span class="card-badge">
                                {{ $item->jenis }}
                            </span>

                        @endif

                    </div>

                    <div class="oleh-home-content">

                        <h3>
                            {{ $item->nama }}
                        </h3>

                        @if ($item->deskripsi)

                            <p>
                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}
                            </p>

                        @endif

                        <div class="card-bottom">

                            <span class="card-price">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </span>

                            <span class="card-arrow">
                                →
                            </span>

                        </div>

                    </div>

                </a>

            @endforeach

        </div>

        <div class="section-more">
            <a href="{{ route('public.oleholeh.index') }}" class="section-more-link">
                <span>Oleh-Oleh Lainnya</span>
                <span>→</span>
            </a>
        </div>

    </section>

@endif

{{-- MENU RESTORAN --}}

<section class="home-section public-container" id="menu-restoran">

    <div class="section-header">

        <div>

            <span class="section-eyebrow">
                KULINER NOYO GIMBAL
            </span>

            <h2>Menu Restoran</h2>

        </div>

    </div>

    <div class="oleh-home-grid">

        @forelse ($menus->take(4) as $menu)

            <a
                href="{{ route('public.menu.show', $menu->id_menu) }}"
                class="oleh-home-card"
            >

                <div class="oleh-home-image">

                    <img
                        src="{{ $resolveHomeImage($menu->gambar) ?: $homeImageFallback }}"
                        alt="{{ $menu->nama_menu }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ $homeImageFallback }}';"
                    >

                    @if ($menu->kategori)

                        <span class="card-badge">
                            {{ $menu->kategori }}
                        </span>

                    @endif

                </div>

                <div class="oleh-home-content">

                    <h3>
                        {{ $menu->nama_menu }}
                    </h3>

                    @if ($menu->deskripsi)

                        <p>
                            {{ \Illuminate\Support\Str::limit($menu->deskripsi, 80) }}
                        </p>

                    @endif

                    <div class="card-bottom">

                        <span class="card-price">

                            Rp {{ number_format($menu->harga, 0, ',', '.') }}

                        </span>

                        <span class="card-arrow">
                            →
                        </span>

                    </div>

                </div>

            </a>

        @empty

            <p class="home-menu-empty">
                Menu restoran sedang tidak tersedia.
            </p>

        @endforelse

    </div>

    <div class="section-more">

        <a
            href="{{ route('public.menu.index') }}"
            class="section-more-link"
        >

            <span>Lihat Semua Menu</span>
            <span>→</span>

        </a>

    </div>

</section>

{{-- FAQ --}}

<section class="home-faq public-container" id="faq">

    <div class="home-info-heading">

        <span class="section-eyebrow">
            FAQ
        </span>

        <h2>Pertanyaan yang Sering Diajukan</h2>

        <p>
            Temukan informasi sebelum berkunjung
            ke Noyo Gimbal View.
        </p>

    </div>

    <div class="home-faq-list">

        <details class="home-faq-item">

            <summary>
                Berapa harga tiket masuk Noyo Gimbal?
            </summary>

            <div class="home-faq-answer">

                @forelse ($tiketHtm as $htm)

                    <p>
                        Harga {{ $htm->nama_wahana }}
                        adalah Rp {{ number_format($htm->harga, 0, ',', '.') }}
                        per orang.
                    </p>

                @empty

                    <p>
                        Tiket masuk sedang tidak tersedia.
                        Silakan hubungi kami untuk informasi lebih lanjut.
                    </p>

                @endforelse

                <a href="#htm">
                    Lihat informasi tiket masuk →
                </a>

            </div>

        </details>

        <details class="home-faq-item">

            <summary>
                Apakah tiket masuk sudah termasuk tiket wahana?
            </summary>

            <div class="home-faq-answer">

                <p>
                    Tidak. Tiket masuk dan tiket wahana satuan
                    dibeli secara terpisah sesuai wahana yang
                    ingin dinikmati.
                </p>

            </div>

        </details>

        <details class="home-faq-item">

            <summary>
                Bagaimana cara membeli tiket secara online?
            </summary>

            <div class="home-faq-answer">

                <p>
                    Pilih tiket masuk atau wahana, masukkan
                    ke keranjang, tentukan tanggal kunjungan,
                    lalu selesaikan pembayaran melalui QRIS.
                    Tunjukkan tiket atau bukti pemesanan
                    kepada petugas untuk validasi.
                </p>

            </div>

        </details>

        <details class="home-faq-item">

            <summary>
                Apakah tiket dapat digunakan pada tanggal lain?
            </summary>

            <div class="home-faq-answer">

                <p>
                    <strong>Tidak.</strong> Tiket hanya dapat digunakan
                    pada tanggal kunjungan yang telah dipilih saat pemesanan.
                    Apabila tiket tidak digunakan pada tanggal tersebut,
                    tiket akan hangus dan tidak dapat digunakan pada hari berikutnya.
                </p>

            </div>

        </details>

        <details class="home-faq-item">

            <summary>
                Siapa saja yang dapat memesan Paket Outing?
            </summary>

            <div class="home-faq-answer">

                <p>
                    Paket Outing tersedia untuk rombongan
                    sekolah jenjang TK, SD, dan SMP,
                    dengan maksimal 40 peserta per reservasi.
                    Tiket masuk sudah termasuk dalam paket.
                </p>

                <a href="{{ route('public.paketbundling.index') }}">
                    Lihat Paket Outing →
                </a>

            </div>

        </details>

        <details class="home-faq-item">

            <summary>
                Kapan reservasi Paket Outing harus dilakukan?
            </summary>

            <div class="home-faq-answer">

                <p>
                    Reservasi dilakukan paling lambat
                    tujuh hari sebelum tanggal kunjungan.
                    Tersedia pilihan pembayaran Tanpa DP,
                    DP, atau Lunas.
                </p>

            </div>

        </details>

        <details class="home-faq-item">

            <summary>
                Bagaimana jika ingin mengubah jadwal Paket Outing?
            </summary>

            <div class="home-faq-answer">

                <p>
                    Silakan hubungi Admin melalui WhatsApp
                    untuk mengoordinasikan perubahan jadwal
                    atau pembatalan reservasi.
                </p>

                <a href="#kontak">
                    Lihat kontak kami →
                </a>

            </div>

        </details>

    </div>

</section>

@endsection

@push('styles')

<style>

:root {
    --bg-primary: #0a0a0a;
    --bg-secondary: #151515;
    --bg-soft: #1a1a1a;
    --bg-card: #121212;

    --text-primary: #f8f4ed;
    --text-secondary: #d4c9b5;
    --text-muted: #a89988;
    --text-dim: #8c7f70;

    --accent: #e2c997;
    --accent-hover: #d4b384;
    --accent-dark: #b89a6e;

    --border-soft: rgba(255,255,255,.08);
    --border-gold: rgba(226,201,151,.18);
    --border-gold-strong: rgba(226,201,151,.32);

    --white: #ffffff;
    --black: #000000;

    --shadow-soft: 0 20px 60px rgba(0,0,0,.42);
    --shadow-hover: 0 28px 80px rgba(0,0,0,.54);

    --radius-lg: 28px;
    --radius-md: 18px;
    --radius-sm: 14px;
    --radius-full: 999px;

    --transition: .28s cubic-bezier(.4,0,.2,1);

    --body-size: 16px;
    --small-size: 14px;
    --label-size: 12px;
}

.home-hero,
.home-intro,
.home-section,
.bundling-section,
.event-home-section,
.home-location {
    width: 100%;
}

.home-hero *,
.home-intro *,
.home-section *,
.bundling-section *,
.event-home-section *,
.home-location * {
    box-sizing: border-box;
}

.home-hero a,
.home-intro a,
.home-section a,
.bundling-section a,
.event-home-section a,
.home-location a {
    -webkit-tap-highlight-color: transparent;
}

.public-container {
    width: min(1400px, calc(100% - 64px));
    margin-inline: auto;
}

.home-hero {
    position: relative;
    min-height: min(650px, 76vh);
    display: flex;
    align-items: center;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(circle at 78% 18%, rgba(226,201,151,.13), transparent 27%),
        radial-gradient(circle at 15% 80%, rgba(226,201,151,.055), transparent 30%),
        var(--bg-primary);
}

.home-hero::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    background:
        linear-gradient(90deg, rgba(0,0,0,.84) 0%, rgba(0,0,0,.48) 42%, rgba(0,0,0,.12) 100%),
        linear-gradient(180deg, rgba(0,0,0,.04) 0%, rgba(10,10,10,.1) 55%, rgba(10,10,10,.92) 100%);
}

.hero-background {
    position: absolute;
    inset: 0;
    z-index: -1;
    overflow: hidden;
    background: var(--bg-primary);
}

.hero-video {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
    opacity: .72;
    filter: saturate(.86) contrast(1.04);
}

.hero-background::after {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
        radial-gradient(circle at 78% 22%, rgba(226,201,151,.10), transparent 28%),
        radial-gradient(circle at 20% 80%, rgba(226,201,151,.045), transparent 34%);
}

.hero-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(180deg, transparent 55%, rgba(10,10,10,.88) 100%);
}

.hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    padding: clamp(90px, 11vw, 125px) 0 clamp(70px, 8vw, 95px);
}

.hero-eyebrow,
.section-eyebrow,
.small-label {
    text-transform: uppercase;
}

.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 24px;
    padding: 10px 15px;
    border: 1px solid var(--border-gold);
    border-radius: var(--radius-full);
    background: rgba(226,201,151,.06);
    color: var(--accent);
    font-size: clamp(11px, .8vw, 13px);
    font-weight: 800;
    line-height: 1;
    letter-spacing: .13em;
    backdrop-filter: blur(14px);
}

.hero-content h1 {
    max-width: 980px;
    margin: 0;
    color: var(--text-primary);
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(52px, 7.6vw, 102px);
    font-weight: 500;
    line-height: .98;
    letter-spacing: -.045em;
    text-wrap: balance;
}

.hero-content h1 span {
    display: block;
    color: var(--accent);
    font-style: italic;
}

.hero-content p {
    max-width: 650px;
    margin: 30px 0 0;
    color: var(--text-secondary);
    font-size: clamp(16px, 1.15vw, 19px);
    line-height: 1.85;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 13px;
    margin-top: 30px;
}

.hero-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    min-height: 52px;
    padding: 0 22px;
    border: 1px solid var(--border-gold);
    border-radius: var(--radius-full);
    color: var(--text-primary);
    text-decoration: none;
    font-size: 14px;
    font-weight: 800;
    transition: transform var(--transition), background var(--transition), border-color var(--transition), color var(--transition);
}

.hero-button-primary {
    background: var(--accent);
    border-color: var(--accent);
    color: #17130d;
}

.hero-button-primary:hover,
.hero-button-primary:focus-visible {
    transform: translateY(-3px);
    background: var(--accent-hover);
}

.hero-button-secondary {
    background: rgba(10,10,10,.42);
    backdrop-filter: blur(10px);
}

.hero-button-secondary:hover,
.hero-button-secondary:focus-visible {
    transform: translateY(-3px);
    border-color: var(--accent);
    color: var(--accent);
}

.home-intro {
    display: grid;
    grid-template-columns: minmax(0,1.05fr) minmax(320px,.8fr);
    gap: clamp(48px, 7vw, 100px);
    padding-top: clamp(48px, 5vw, 72px);
    padding-bottom: clamp(58px, 6vw, 82px);
}

.section-eyebrow {
    display: block;
    margin-bottom: 11px;
    color: var(--accent-dark);
    font-size: var(--label-size);
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: .15em;
}

.intro-heading h2,
.section-header h2,
.location-header h2 {
    margin: 0;
    color: var(--text-primary);
    font-family: "Playfair Display", Georgia, serif;
    font-weight: 500;
    line-height: 1.08;
    letter-spacing: -.03em;
    text-wrap: balance;
}

.intro-heading h2 {
    max-width: 760px;
    font-size: clamp(40px, 5vw, 68px);
}

.intro-heading h2 span {
    display: block;
    color: var(--accent);
    font-style: italic;
}

.intro-description {
    align-self: end;
    max-width: 620px;
}

.intro-description p {
    margin: 0;
    color: var(--text-muted);
    font-size: clamp(16px, 1.05vw, 18px);
    line-height: 1.9;
}

.text-link,
.section-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--text-secondary);
    text-decoration: none;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.3;
    transition: color var(--transition), transform var(--transition);
}

.text-link {
    margin-top: 24px;
}

.text-link:hover,
.text-link:focus-visible,
.section-link:hover,
.section-link:focus-visible {
    color: var(--accent);
}

.text-link span:last-child,
.section-link span:last-child {
    transition: transform var(--transition);
}

.text-link:hover span:last-child,
.text-link:focus-visible span:last-child,
.section-link:hover span:last-child,
.section-link:focus-visible span:last-child {
    transform: translateX(4px);
}

.home-section {
    padding-bottom: clamp(58px, 6vw, 78px);
}

.section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 28px;
    margin-bottom: 24px;
}

.section-header h2 {
    margin-top: 7px;
    font-size: clamp(36px, 4vw, 54px);
}

.section-more {
    display: flex;
    justify-content: center;
    margin-top: 24px;
}

.section-more-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 50px;
    padding: 0 20px;
    border: 1px solid var(--border-gold);
    border-radius: var(--radius-full);
    background: rgba(226,201,151,.06);
    color: var(--text-secondary);
    text-decoration: none;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.2;
    transition: transform var(--transition), border-color var(--transition), background var(--transition), color var(--transition), box-shadow var(--transition);
}

.section-more-link:hover,
.section-more-link:focus-visible {
    transform: translateY(-2px);
    border-color: var(--accent);
    background: rgba(226,201,151,.12);
    color: var(--accent);
    box-shadow: 0 14px 35px rgba(0,0,0,.28);
    outline: none;
}

.section-more-link span:last-child {
    transition: transform var(--transition);
}

.section-more-link:hover span:last-child,
.section-more-link:focus-visible span:last-child {
    transform: translateX(4px);
}

.card-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: auto;
    padding-top: 20px;
}

.card-price {
    color: var(--accent);
    font-size: 16px;
    font-weight: 800;
    line-height: 1.35;
}

.card-arrow {
    color: var(--text-dim);
    font-size: 22px;
    line-height: 1;
    transition: color var(--transition), transform var(--transition);
}

.card-badge,
.bundling-badge,
.today-label {
    font-size: 11px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: .04em;
}

.card-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    padding: 8px 11px;
    border: 1px solid rgba(226,201,151,.28);
    border-radius: var(--radius-full);
    background: rgba(10,10,10,.80);
    color: var(--accent);
    backdrop-filter: blur(12px);
}

.menu-home-grid,
.wahana-home-grid,
.bundling-grid,
.oleh-home-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 22px;
}

.menu-home-card,
.wahana-home-card,
.bundling-card,
.oleh-home-card {
    overflow: hidden;
    border: 1px solid var(--border-soft);
    border-radius: 24px;
    background: var(--bg-card);
    text-decoration: none;
    box-shadow: 0 10px 28px rgba(0,0,0,.16);
    transition: transform var(--transition), border-color var(--transition), box-shadow var(--transition), background var(--transition);
}

.menu-home-card:hover,
.menu-home-card:focus-visible,
.wahana-home-card:hover,
.wahana-home-card:focus-visible,
.bundling-card:hover,
.bundling-card:focus-visible,
.oleh-home-card:hover,
.oleh-home-card:focus-visible {
    transform: translateY(-7px);
    border-color: var(--border-gold-strong);
    box-shadow: var(--shadow-hover);
    outline: none;
}

.menu-home-image,
.wahana-home-image,
.bundling-image,
.oleh-home-image {
    position: relative;
    overflow: hidden;
    background: var(--bg-soft);
}

.menu-home-image {
    aspect-ratio: 4 / 3;
}

.wahana-home-image {
    aspect-ratio: 4 / 4.1;
}

.bundling-image {
    aspect-ratio: 16 / 10;
}

.oleh-home-image {
    aspect-ratio: 1 / 1;
}

.menu-home-image img,
.wahana-home-image img,
.bundling-image img,
.oleh-home-image img,
.home-event-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .55s ease;
}

.menu-home-card:hover .menu-home-image img,
.menu-home-card:focus-visible .menu-home-image img,
.wahana-home-card:hover .wahana-home-image img,
.wahana-home-card:focus-visible .wahana-home-image img,
.bundling-card:hover .bundling-image img,
.bundling-card:focus-visible .bundling-image img,
.oleh-home-card:hover .oleh-home-image img,
.oleh-home-card:focus-visible .oleh-home-image img,
.home-event-card:hover .home-event-image img,
.home-event-card:focus-visible .home-event-image img {
    transform: scale(1.045);
}

.menu-home-content,
.oleh-home-content,
.bundling-content {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 22px;
}

.menu-home-card,
.oleh-home-card,
.bundling-card {
    display: flex;
    flex-direction: column;
}

.menu-home-content h3,
.oleh-home-content h3,
.wahana-home-content h3,
.bundling-content h3,
.home-event-content h3 {
    color: var(--text-primary);
    font-weight: 750;
}

.menu-home-content h3,
.oleh-home-content h3,
.wahana-home-content h3 {
    font-size: clamp(18px, 1.35vw, 21px);
    line-height: 1.42;
}

.menu-home-content h3,
.oleh-home-content h3 {
    margin: 0;
}

.menu-home-content p,
.oleh-home-content p,
.wahana-home-content p,
.bundling-content p,
.home-event-content p {
    color: var(--text-dim);
    font-size: var(--small-size);
    line-height: 1.75;
}

.menu-home-content p,
.oleh-home-content p,
.wahana-home-content p,
.bundling-content p,
.home-event-content p {
    margin-top: 10px;
}

.wahana-home-card {
    display: flex;
    flex-direction: column;
}

.wahana-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,.78), rgba(0,0,0,.03) 58%);
}

.wahana-price {
    position: absolute;
    left: 19px;
    bottom: 18px;
    color: var(--accent);
    font-size: 17px;
    font-weight: 800;
    line-height: 1.3;
}

.wahana-home-content {
    padding: 21px;
}

.small-label {
    color: var(--accent-dark);
    font-size: 12px;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: .10em;
}

.wahana-home-content h3 {
    margin: 9px 0 0;
}

.detail-link {
    display: inline-flex;
    align-items: center;
    margin-top: 17px;
    color: var(--text-secondary);
    font-size: 14px;
    font-weight: 800;
    line-height: 1.35;
    transition: color var(--transition);
}

.wahana-home-card:hover .detail-link,
.wahana-home-card:focus-visible .detail-link {
    color: var(--accent);
}

.bundling-section {
    padding: clamp(58px, 6vw, 78px) 0;
    background: var(--bg-primary);
}

.bundling-content h3 {
    margin: 9px 0 0;
    font-size: clamp(19px, 1.5vw, 23px);
    line-height: 1.4;
}

.bundling-items {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 16px;
}

.bundling-items span {
    padding: 7px 10px;
    border: 1px solid var(--border-soft);
    border-radius: 9px;
    color: var(--text-secondary);
    background: rgba(255,255,255,.025);
    font-size: 12px;
    line-height: 1.25;
}

.oleh-home-card .card-price {
    font-size: 16px;
}

.event-home-section {
    padding: clamp(58px, 6vw, 78px) 0;
}

.home-event-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.home-event-card {
    display: grid;
    grid-template-columns: 210px 100px minmax(0,1fr);
    align-items: stretch;
    min-height: 170px;
    overflow: hidden;
    border: 1px solid var(--border-soft);
    border-radius: 22px;
    background: var(--bg-card);
    text-decoration: none;
    box-shadow: 0 10px 28px rgba(0,0,0,.14);
    transition: transform var(--transition), border-color var(--transition), background var(--transition), box-shadow var(--transition);
}

.home-event-card:hover,
.home-event-card:focus-visible {
    transform: translateX(5px);
    border-color: var(--border-gold-strong);
    background: var(--bg-secondary);
    box-shadow: var(--shadow-soft);
    outline: none;
}

.home-event-image {
    min-height: 170px;
    overflow: hidden;
    background: var(--bg-soft);
}

.home-event-date {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100%;
    padding: 16px 10px;
    border-left: 1px solid var(--border-soft);
    border-right: 1px solid var(--border-soft);
    text-align: center;
}

.home-event-date strong {
    color: var(--accent);
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(38px, 3vw, 50px);
    font-weight: 500;
    line-height: 1;
}

.home-event-date span {
    margin-top: 8px;
    color: var(--text-secondary);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .08em;
}

.home-event-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
    padding: 26px 30px;
}

.home-event-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    color: var(--text-dim);
    font-size: 13px;
    line-height: 1.4;
}

.today-label {
    padding: 6px 9px;
    border: 1px solid rgba(226,201,151,.22);
    border-radius: 7px;
    background: rgba(226,201,151,.08);
    color: var(--accent);
}

.home-event-content h3 {
    margin: 9px 0 0;
    font-size: clamp(19px, 1.65vw, 24px);
    line-height: 1.4;
}

.home-event-content p {
    max-width: 760px;
}

.event-detail-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    width: fit-content;
    margin-top: 16px;
    color: var(--text-secondary);
    font-size: 14px;
    font-weight: 800;
    line-height: 1.35;
}

.home-event-card:hover .event-detail-link,
.home-event-card:focus-visible .event-detail-link {
    color: var(--accent);
}

.home-location {
    padding-top: 0;
    padding-bottom: clamp(70px, 8vw, 100px);
}

.location-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 35px;
    margin-bottom: 30px;
}

.location-header h2 {
    font-size: clamp(38px, 4.5vw, 60px);
}

.location-header p {
    max-width: 700px;
    margin: 16px 0 0;
    color: var(--text-muted);
    font-size: clamp(16px, 1.05vw, 18px);
    line-height: 1.85;
}

.location-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    flex-shrink: 0;
    min-height: 54px;
    padding: 0 23px;
    border: 1px solid var(--border-gold);
    border-radius: var(--radius-full);
    background: rgba(226,201,151,.07);
    color: var(--text-primary);
    font-size: 14px;
    font-weight: 800;
    line-height: 1;
    text-decoration: none;
    transition: transform var(--transition), border-color var(--transition), background var(--transition), color var(--transition), box-shadow var(--transition);
}

.location-button:hover,
.location-button:focus-visible {
    transform: translateY(-3px);
    border-color: var(--accent);
    background: rgba(226,201,151,.14);
    color: var(--accent);
    box-shadow: var(--shadow-soft);
    outline: none;
}

.location-map {
    position: relative;
    overflow: hidden;
    min-height: 480px;
    border: 1px solid var(--border-gold);
    border-radius: 28px;
    background: var(--bg-secondary);
    box-shadow: var(--shadow-soft);
}

.location-map iframe {
    display: block;
    width: 100%;
    height: 480px;
    border: 0;
    filter: grayscale(.08) contrast(.98) saturate(.92);
}

.text-link:focus-visible,
.section-link:focus-visible,
.location-button:focus-visible,
.menu-home-card:focus-visible,
.wahana-home-card:focus-visible,
.bundling-card:focus-visible,
.oleh-home-card:focus-visible,
.home-event-card:focus-visible {
    outline: 3px solid rgba(226,201,151,.55);
    outline-offset: 3px;
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
    }
}

@media (min-width: 1600px) {
    .public-container {
        width: min(1480px, calc(100% - 96px));
    }

    .hero-content p {
        max-width: 700px;
    }
}

@media (max-width: 1200px) {
    .public-container {
        width: min(1120px, calc(100% - 56px));
    }

    .home-intro {
        grid-template-columns: 1fr 1fr;
        gap: 52px;
    }

    .menu-home-grid,
    .wahana-home-grid,
    .bundling-grid,
    .oleh-home-grid {
        gap: 18px;
    }

    .home-event-card {
        grid-template-columns: 190px 90px minmax(0,1fr);
    }
}

@media (min-width: 993px) {
    .bundling-grid > :nth-child(n+4),
    .wahana-home-grid > :nth-child(n+4),
    .oleh-home-grid > :nth-child(n+4) {
        display: none;
    }
}

@media (max-width: 992px) {
    .public-container {
        width: min(900px, calc(100% - 48px));
    }

    .menu-home-grid,
    .wahana-home-grid,
    .bundling-grid,
    .oleh-home-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .menu-home-image,
    .wahana-home-image,
    .bundling-image,
    .oleh-home-image {
        aspect-ratio: 4 / 3;
    }

    .menu-home-content,
    .oleh-home-content,
    .bundling-content,
    .wahana-home-content {
        padding: 15px;
    }

    .menu-home-content h3,
    .oleh-home-content h3,
    .wahana-home-content h3 {
        font-size: 16px;
        line-height: 1.35;
    }

    .menu-home-content p,
    .oleh-home-content p,
    .wahana-home-content p,
    .bundling-content p {
        font-size: 12px;
        line-height: 1.6;
    }

    .small-label {
        font-size: 10px;
    }

    .card-price,
    .wahana-price,
    .oleh-home-card .card-price {
        font-size: 14px;
    }

    .home-hero {
        min-height: 540px;
    }

    .hero-content {
        padding-top: 95px;
        padding-bottom: 85px;
    }

    .home-intro {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .intro-description {
        max-width: 760px;
    }

    .menu-home-grid,
    .wahana-home-grid,
    .bundling-grid,
    .oleh-home-grid {
        grid-template-columns: repeat(2, minmax(0,1fr));
    }

    .location-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 22px;
    }

    .location-button {
        width: fit-content;
    }
}

@media (max-width: 768px) {
    .public-container {
        width: min(680px, calc(100% - 36px));
    }

    .home-hero {
        min-height: 630px;
    }

    .hero-content {
        padding-top: 105px;
        padding-bottom: 105px;
    }

    .hero-eyebrow {
        margin-bottom: 20px;
        padding: 10px 13px;
        font-size: 11px;
        letter-spacing: .09em;
    }

    .hero-content h1 {
        font-size: clamp(48px, 11vw, 72px);
    }

    .hero-content p {
        max-width: 620px;
        font-size: 16px;
        line-height: 1.8;
    }

    .home-intro {
        padding-top: 60px;
        padding-bottom: 68px;
    }

    .intro-heading h2,
    .section-header h2,
    .location-header h2 {
        font-size: clamp(36px, 8vw, 50px);
    }

    .intro-description p,
    .location-header p {
        font-size: 16px;
    }

    .section-header {
        align-items: flex-start;
        gap: 16px;
    }

    .section-link {
        font-size: 14px;
    }

    .home-section {
        padding-bottom: 64px;
    }

    .bundling-section,
    .event-home-section {
        padding-top: 64px;
        padding-bottom: 68px;
    }

    .menu-home-content,
    .oleh-home-content,
    .bundling-content {
        padding: 20px;
    }

    .home-event-card {
        grid-template-columns: 155px 82px minmax(0,1fr);
    }

    .home-event-content {
        padding: 22px;
    }

    .home-event-content p {
        font-size: 14px;
    }

    .location-map,
    .location-map iframe {
        min-height: 400px;
        height: 400px;
    }

}

@media (max-width: 600px) {
    .hero-video {
        object-position: center center;
        opacity: .66;
    }

    .public-container {
        width: calc(100% - 28px);
    }

    .home-hero {
        min-height: 600px;
    }

    .hero-content {
        padding-top: 72px;
        padding-bottom: 65px;
    }

    .hero-eyebrow {
        font-size: 10px;
    }

    .hero-content h1 {
        font-size: clamp(43px, 13vw, 58px);
        line-height: 1.01;
    }

    .hero-content p {
        margin-top: 22px;
        font-size: 15.5px;
        line-height: 1.75;
    }

    .hero-actions {
        gap: 10px;
        margin-top: 24px;
    }

    .hero-button {
        min-height: 48px;
        padding: 0 16px;
        font-size: 12.5px;
    }

    .home-intro {
        padding-top: 48px;
        padding-bottom: 52px;
        gap: 22px;
    }

    .section-eyebrow {
        font-size: 11px;
        margin-bottom: 9px;
    }

    .intro-heading h2,
    .section-header h2,
    .location-header h2 {
        font-size: clamp(34px, 10vw, 44px);
    }

    .intro-description p,
    .location-header p {
        font-size: 15px;
        line-height: 1.8;
    }

    .text-link,
    .section-link,
    .detail-link,
    .event-detail-link {
        font-size: 14px;
    }

    .menu-home-grid,
    .wahana-home-grid,
    .bundling-grid,
    .oleh-home-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .menu-home-card,
    .wahana-home-card,
    .bundling-card,
    .oleh-home-card {
        border-radius: 17px;
    }

    .menu-home-image,
    .wahana-home-image,
    .bundling-image,
    .oleh-home-image {
        aspect-ratio: 4 / 3;
    }

    .menu-home-content,
    .oleh-home-content,
    .bundling-content,
    .wahana-home-content {
        padding: 11px;
    }

    .menu-home-content h3,
    .oleh-home-content h3,
    .wahana-home-content h3 {
        font-size: 14.5px;
        line-height: 1.3;
    }

    .menu-home-content p,
    .oleh-home-content p,
    .wahana-home-content p,
    .bundling-content p {
        margin-top: 7px;
        font-size: 11px;
        line-height: 1.55;
    }

    .small-label {
        font-size: 9px;
        letter-spacing: .07em;
    }

    .card-badge,
    .bundling-badge {
        top: 8px;
        left: 8px;
        padding: 6px 8px;
        font-size: 9px;
    }

    .card-bottom {
        gap: 8px;
        padding-top: 10px;
    }

    .card-price,
    .wahana-price,
    .oleh-home-card .card-price {
        font-size: 13.5px;
    }

    .card-arrow {
        font-size: 18px;
    }

    .wahana-price {
        left: 11px;
        bottom: 10px;
    }

    .detail-link {
        margin-top: 9px;
        font-size: 11.5px;
    }

    .bundling-items {
        gap: 5px;
        margin-top: 9px;
    }

    .bundling-items span {
        padding: 5px 7px;
        font-size: 9.5px;
    }

    .section-more {
        margin-top: 16px;
    }

    .section-more-link {
        min-height: 44px;
        padding: 0 16px;
        font-size: 12.5px;
    }

    .home-event-card {
        grid-template-columns: 110px 66px minmax(0,1fr);
        min-height: 142px;
        border-radius: 19px;
    }

    .home-event-image {
        min-height: 142px;
    }

    .home-event-date {
        padding: 12px 7px;
    }

    .home-event-date strong {
        font-size: 30px;
    }

    .home-event-date span {
        font-size: 10px;
        letter-spacing: .06em;
    }

    .home-event-content {
        padding: 17px 16px;
    }

    .home-event-meta {
        gap: 7px;
        font-size: 11px;
    }

    .today-label {
        padding: 5px 7px;
        font-size: 9px;
    }

    .home-event-content h3 {
        font-size: 16px;
        line-height: 1.35;
    }

    .home-event-content p {
        display: none;
    }

    .event-detail-link {
        margin-top: 11px;
        font-size: 12px;
    }

    .section-more {
        margin-top: 20px;
    }

    .section-more-link {
        width: 100%;
        min-height: 52px;
    }

    .location-button {
        width: 100%;
        min-height: 54px;
        font-size: 14px;
    }

    .location-map,
    .location-map iframe {
        min-height: 330px;
        height: 330px;
        border-radius: 21px;
    }

.map-pin {
        width: 42px;
        height: 42px;
        font-size: 13px;
    }

    .map-info {
        flex: 1 1 calc(100% - 52px);
        min-width: 130px;
    }

    .map-info strong {
        font-size: 14px;
    }

    .map-info span {
        font-size: 12px;
    }

}

@media (max-width: 420px) {
    .public-container {
        width: calc(100% - 24px);
    }

    .home-hero {
        min-height: 515px;
    }

    .hero-content h1 {
        font-size: clamp(40px, 13.5vw, 52px);
    }

    .hero-content p {
        font-size: 15px;
    }

    .home-event-card {
        grid-template-columns: 92px 58px minmax(0,1fr);
        min-height: 130px;
    }

    .home-event-image {
        min-height: 130px;
    }

    .home-event-date strong {
        font-size: 27px;
    }

    .home-event-content {
        padding: 14px 12px;
    }

    .home-event-content h3 {
        font-size: 15px;
    }

    .home-event-meta {
        font-size: 10px;
    }

    .event-detail-link {
        font-size: 11px;
    }

    .bundling-items span {
        font-size: 11px;
    }

    .location-map,
    .location-map iframe {
        min-height: 300px;
        height: 300px;
    }
}

@media (max-width: 340px) {
    .public-container {
        width: calc(100% - 16px);
    }

    .menu-home-grid,
    .wahana-home-grid,
    .bundling-grid,
    .oleh-home-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .menu-home-content,
    .oleh-home-content,
    .bundling-content,
    .wahana-home-content {
        padding: 9px;
    }

    .menu-home-content h3,
    .oleh-home-content h3,
    .wahana-home-content h3 {
        font-size: 13px;
    }

    .menu-home-content p,
    .oleh-home-content p,
    .wahana-home-content p,
    .bundling-content p {
        font-size: 10.5px;
    }

    .card-price,
    .wahana-price,
    .oleh-home-card .card-price {
        font-size: 13px;
    }

    .hero-content h1 {
        font-size: 38px;
    }

    .hero-content p,
    .intro-description p,
    .location-header p {
        font-size: 14.5px;
    }

    .home-event-card {
        grid-template-columns: 78px 54px minmax(0,1fr);
    }

    .home-event-content {
        padding: 12px 10px;
    }

    .home-event-content h3 {
        font-size: 14px;
    }
}

/* =========================================
   HOME - TENTANG NOYO GIMBAL
========================================= */

.home-about{
    display:grid;
    grid-template-columns:1fr 1fr;
    align-items:center;
    gap:64px;
    padding-top:90px;
    padding-bottom:90px;
}

.home-about-image{
    position:relative;
    min-width:0;
    height:440px;
    overflow:hidden;
    border-radius:24px;
    border:1px solid rgba(226,201,151,.20);
    background:#151515;
}

.home-about-image img{
    width:100%;
    height:100%;
    display:block;
    object-fit:cover;
}

.home-about-placeholder{
    width:100%;
    height:100%;
    display:grid;
    place-items:center;
    color:#e2c997;
    font-family:"Playfair Display", Georgia, serif;
    font-size:28px;
}

.home-about-image-caption{
    position:absolute;
    left:0;
    right:0;
    bottom:0;
    display:flex;
    flex-direction:column;
    gap:6px;
    padding:50px 26px 24px;
    background:linear-gradient(
        transparent,
        rgba(0,0,0,.85)
    );
}

.home-about-image-caption span{
    color:#e2c997;
    font-size:11px;
    letter-spacing:2px;
    font-weight:600;
}

.home-about-image-caption strong{
    color:#f8f4ed;
    font-family:"Playfair Display", Georgia, serif;
    font-size:24px;
}

.home-about-content h2{
    margin:16px 0 24px;
    color:#f8f4ed;
    font-family:"Playfair Display", Georgia, serif;
    font-size:clamp(36px,4vw,56px);
    font-weight:500;
    line-height:1.15;
}

.home-about-content h2 span{
    display:block;
    color:#e2c997;
    font-style:italic;
}

.home-about-content p{
    margin:0 0 18px;
    color:#a89988;
    font-size:16px;
    line-height:1.9;
}

.home-about-content .text-link{
    margin-top:12px;
}

@media(max-width:900px){

    .home-about{
        gap:32px;
        padding-top:64px;
        padding-bottom:64px;
    }

    .home-about-image{
        height:380px;
    }
}

@media(max-width:700px){

    .home-about{
        grid-template-columns:1fr;
        gap:28px;
        padding-top:48px;
        padding-bottom:48px;
    }

    .home-about-image{
        height:320px;
        border-radius:18px;
    }

    .home-about-content h2{
        font-size:36px;
    }

    .home-about-content p{
        font-size:15px;
    }
}

/* =========================================
   HOME - TIKET MASUK HTM
========================================= */

.home-htm{
    padding-top:0;
    padding-bottom:40px;
    scroll-margin-top:110px;
}

.home-htm-card{
    display:grid;
    grid-template-columns:300px minmax(0,1fr);
    align-items:center;
    gap:30px;
    padding:24px;
    margin-bottom:0;
    border:1px solid rgba(226,201,151,.40);
    border-radius:22px;
    background:linear-gradient(
        120deg,
        #1c1811 0%,
        #15130f 55%,
        #111111 100%
    );
}

.home-htm-image{
    height:220px;
    min-width:0;
    overflow:hidden;
    border-radius:14px;
    background:#151515;
}

.home-htm-image img{
    display:block;
    width:100%;
    height:100%;
    object-fit:contain;
}

.home-htm-content h2{
    margin:10px 0 12px;
    font-family:"Playfair Display", Georgia, serif;
    font-size:clamp(26px,2.5vw,34px);
    font-weight:600;
    line-height:1.2;
    color:#f8f4ed;
}

.home-htm-content p{
    max-width:540px;
    margin:0;
    font-size:15px;
    line-height:1.8;
    color:#a89988;
}

.home-htm-price{
    display:flex;
    align-items:baseline;
    flex-wrap:wrap;
    gap:10px;
    margin:18px 0;
}

.home-htm-price strong{
    font-size:32px;
    line-height:1;
    font-weight:700;
    color:#e2c997;
}

.home-htm-price span{
    font-size:15px;
    color:#a89988;
}

/* HTM QUICK CART */

.home-htm-button-group {
    display: flex;
    align-items: stretch;
    flex-wrap: wrap;
    gap: 10px;
}

.home-htm-cart-form {
    display: flex;
    margin: 0;
}

.home-htm-cart-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    min-height: 52px;
    padding: 12px;
    border: 1px solid rgba(226, 201, 151, 0.25);
    border-radius: 14px;
    background: rgba(226, 201, 151, 0.07);
    color: #e2c997;
    cursor: pointer;
    transition: all 0.25s ease;
}

.home-htm-cart-button:hover {
    background: rgba(226, 201, 151, 0.16);
    border-color: #e2c997;
}

.home-htm-cart-button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

@media (max-width: 600px) {
    .home-htm-cart-button {
        width: 52px;
    }
}

.home-htm-actions{
    display:flex;
    align-items:flex-start;
    flex-direction:column;
    gap:12px;
}

.home-htm-button{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:24px;
    padding:16px 26px;
    border-radius:12px;
    background:linear-gradient(
        135deg,
        #e8cf9c,
        #c9a775
    );
    color:#151515;
    font-size:15px;
    font-weight:700;
    text-decoration:none;
    transition:transform .2s ease, filter .2s ease;
}

.home-htm-button:hover{
    transform:translateY(-2px);
    filter:brightness(1.08);
    color:#151515;
}

.home-htm-note{
    font-size:12px;
    color:#a89988;
}

.home-htm-unavailable{
    padding:32px;
    border:1px solid rgba(226,201,151,.20);
    border-radius:20px;
    background:#151515;
    color:#e2c997;
}

.home-htm-unavailable p{
    margin-top:12px;
    color:#a89988;
}

@media(max-width:900px){

    .home-htm-card{
        grid-template-columns:240px minmax(0,1fr);
        gap:22px;
        padding:20px;
    }

    .home-htm-image{
        height:200px;
    }
}

@media(max-width:700px){

    .home-htm{
        padding-bottom:48px;
    }

    .home-htm-card{
        grid-template-columns:1fr;
        gap:24px;
        padding:18px;
        border-radius:20px;
    }

    .home-htm-image{
        height:240px;
        border-radius:14px;
    }

    .home-htm-button{
        width:100%;
    }

    .home-htm-content h2{
        font-size:30px;
    }
}

/* HOME - MENU RESTORAN */

#menu-restoran{
    scroll-margin-top:110px;
}

.home-menu-empty{
    grid-column:1 / -1;
    padding:24px;
    border:1px solid rgba(226,201,151,.15);
    border-radius:16px;
    background:#151515;
    color:#a89988;
    text-align:center;
}

/* =========================================
   HOME - ALAMAT
========================================= */

.home-address{
    margin-top:22px;
    padding:22px 26px;
    border:1px solid rgba(226,201,151,.15);
    border-radius:16px;
    background:#151515;
}

.home-address p{
    margin:10px 0 0;
    color:#d4c9b5;
    font-size:14px;
    line-height:1.8;
}

/* =========================================
   HOME - HEADING KONTAK DAN FAQ
========================================= */

.home-info-heading{
    max-width:760px;
    margin:0 auto 34px;
    text-align:center;
}

.home-info-heading h2{
    margin:12px 0 14px;
    font-family:"Playfair Display", Georgia, serif;
    font-size:clamp(30px,3.5vw,44px);
    font-weight:600;
    line-height:1.2;
    color:#f8f4ed;
}

.home-info-heading p{
    margin:0;
    color:#a89988;
    font-size:14px;
    line-height:1.8;
}

/* =========================================
   HOME - KONTAK
========================================= */

.home-contact{
    padding-top:64px;
    padding-bottom:64px;
    scroll-margin-top:110px;
}

.home-contact-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:20px;
}

.home-contact-card{
    display:flex;
    flex-direction:column;
    align-items:flex-start;
    padding:26px;
    min-width:0;
    border:1px solid rgba(226,201,151,.18);
    border-radius:20px;
    background:#151515;
    transition:border-color .25s ease,
               transform .25s ease;
}

.home-contact-card:hover{
    border-color:rgba(226,201,151,.40);
    transform:translateY(-3px);
}

.home-contact-icon{
    width:48px;
    height:48px;
    display:grid;
    place-items:center;
    margin-bottom:20px;
    border-radius:13px;
    border:1px solid rgba(226,201,151,.18);
    background:rgba(226,201,151,.08);
    color:#e2c997;
}

.home-contact-icon svg{
    width:24px;
    height:24px;
}

.home-contact-card h3{
    margin:0 0 12px;
    font-family:"Playfair Display", Georgia, serif;
    font-size:23px;
    color:#f8f4ed;
}

.home-contact-card p{
    margin:0 0 14px;
    color:#a89988;
    font-size:14px;
    overflow-wrap:anywhere;
}

.home-contact-card strong,
.home-contact-card a{
    margin-top:auto;
    color:#e2c997;
    font-size:14px;
    font-weight:600;
    text-decoration:none;
}

.home-contact-card a:hover{
    color:#f8f4ed;
}

/* =========================================
   HOME - FAQ
========================================= */

.home-faq{
    padding-top:50px;
    padding-bottom:24px;
    scroll-margin-top:110px;
}

.home-faq-list{
    width:100%;
    max-width:100%;
    margin:0 auto;
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    align-items:start;
    gap:16px;
}

.home-faq-item:last-child{
    grid-column:1 / -1;
}

.home-faq-item{
    border:1px solid rgba(226,201,151,.15);
    border-radius:15px;
    background:#151515;
    overflow:hidden;
}

.home-faq-item[open]{
    border-color:rgba(226,201,151,.35);
}

.home-faq-item summary{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    min-height:72px;
    padding:18px 22px;
    color:#f8f4ed;
    font-size:14px;
    font-weight:600;
    line-height:1.6;
    cursor:pointer;
    list-style:none;
    transition:color .2s ease,
               background .2s ease;
}

.home-faq-item summary:hover{
    color:#e2c997;
    background:rgba(226,201,151,.03);
}

.home-faq-item summary::-webkit-details-marker{
    display:none;
}

.home-faq-item summary::after{
    content:"+";
    flex-shrink:0;
    color:#e2c997;
    font-size:24px;
    font-weight:400;
}

.home-faq-item[open] summary::after{
    content:"−";
}

.home-faq-item[open] summary{
    color:#e2c997;
}

.home-faq-answer{
    margin:0 22px;
    padding:16px 0 20px;
    border-top:1px solid rgba(226,201,151,.12);
    color:#b8ad9d;
    font-size:14px;
    line-height:1.8;
}

.home-faq-answer strong{
    color:#e2c997;
    font-weight:600;
}

.home-faq-answer p:last-child{
    margin-bottom:0;
}

.home-faq-answer p{
    margin:0 0 10px;
}

.home-faq-answer a{
    color:#e2c997;
    font-weight:600;
    text-decoration:none;
}

/* =========================================
   RESPONSIVE
========================================= */

@media(max-width:900px){

    .home-contact-grid{
        gap:14px;
    }

    .home-contact-card{
        padding:20px;
    }

    .home-contact-card h3{
        font-size:20px;
    }
}

@media(max-width:700px){

    .home-contact-grid{
        grid-template-columns:1fr;
    }

    .home-contact{
        padding-top:40px;
        padding-bottom:40px;
    }

    .home-faq{
        padding-top:40px;
        padding-bottom:20px;
    }

    .home-info-heading{
        margin-bottom:24px;
    }

    .home-contact-card{
        padding:22px;
    }

    .home-address{
        padding:18px;
    }

    .home-faq-item summary{
        padding:18px;
        font-size:14px;
    }

    .home-faq-answer{
        padding:0 18px 18px;
        font-size:13px;
    }

    .location-map iframe{
        height:300px;
    }
}

/* RESPONSIVE FAQ - FINAL */

@media(max-width:768px){

    .home-faq-list{
        grid-template-columns:1fr;
        gap:12px;
    }

    .home-faq-item:last-child{
        grid-column:auto;
    }

    .home-faq-item summary{
        min-height:64px;
        padding:16px 18px;
        font-size:14px;
    }

    .home-faq-answer{
        margin:0 18px;
        padding:14px 0 18px;
        font-size:13px;
    }
}

/* Penyesuaian heading Lokasi Kami */
#lokasi .location-header {
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 22px;
}

#lokasi .location-header > div {
    width: 100%;
    max-width: 760px;
    margin: 0 auto;
}

#lokasi .location-header h2 {
    margin: 12px 0 14px;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(30px, 3.5vw, 44px);
    font-weight: 600;
    line-height: 1.2;
    letter-spacing: normal;
    color: #f8f4ed;
}

#lokasi .location-header p {
    max-width: 760px;
    margin: 0 auto;
    color: #a89988;
    font-size: 14px;
    line-height: 1.8;
}

#lokasi .location-button {
    width: fit-content;
    align-self: center;
}

</style>

@endpush
