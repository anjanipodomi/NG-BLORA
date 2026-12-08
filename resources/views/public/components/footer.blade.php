{{-- ============================================================
     NOYO GIMBAL
     PUBLIC FOOTER
     MODERN / ELEGANT / ACCESSIBLE
     DARK CHARCOAL + CHAMPAGNE GOLD
     ============================================================ --}}

<footer class="public-footer" aria-label="Footer Noyo Gimbal">

    <div class="footer-shell">

        <div class="footer-main">

            {{-- BRAND --}}
            <div class="footer-brand">
                <a
                    href="{{ route('public.home') }}"
                    class="footer-logo"
                    aria-label="Kembali ke halaman utama Noyo Gimbal"
                >
                    <span class="footer-logo-text">
                        <strong class="footer-logo-name">Noyo Gimbal</strong>
                        <span class="footer-logo-tagline">
                            Destinasi Wisata Keluarga &amp; Edukasi Blora
                        </span>
                    </span>
                </a>

                <p class="footer-description">
                    Noyo Gimbal View merupakan destinasi wisata keluarga
                    di Kabupaten Blora yang menghadirkan berbagai wahana
                    rekreasi, pengalaman kuliner, wisata edukasi, serta
                    kegiatan menarik untuk segala usia.
                </p>

                <p class="footer-description">
                    Nikmati momen kebersamaan bersama keluarga dan teman,
                    jelajahi berbagai pilihan wahana, Paket Outing sekolah,
                    kuliner Resto 5758, oleh-oleh, serta event menarik
                    dalam satu destinasi wisata.
                </p>

            </div>

            {{-- JELAJAHI --}}
            <div class="footer-column">
                <h2 class="footer-heading">Jelajahi</h2>

                <ul class="footer-links footer-explore-links">
                    <li>
                        <a href="{{ route('public.home') }}">Home</a>
                    </li>

                    <li>
                        <a href="{{ route('public.tiket-wahana.index') }}">Wahana</a>
                    </li>

                    <li>
                        <a href="{{ route('public.paketbundling.index') }}">Paket Outing</a>
                    </li>

                    <li>
                        <a href="{{ route('public.event.index') }}">Event</a>
                    </li>

                    <li>
                        <a href="{{ route('public.oleholeh.index') }}">Oleh-Oleh</a>
                    </li>

                    <li>
                        <a href="{{ route('public.menu.index') }}">Menu</a>
                    </li>
                </ul>
            </div>

            {{-- KONTAK DAN LOKASI --}}
            <div class="footer-column">
                <h2 class="footer-heading">Kontak & Lokasi</h2>

                <div class="footer-contact-list">

                    <div class="footer-contact-item">
                        <strong>Jam Operasional</strong>
                        <p>Senin – Minggu</p>
                        <p>07.00 – 21.00 WIB</p>
                    </div>

                    <div class="footer-contact-item">
                        <strong>Alamat</strong>
                        <p>
                            2F42+XM6, Sawah, Bangsri,
                            Kec. Jepon, Kabupaten Blora,
                            Jawa Tengah 58261
                        </p>
                    </div>

                    <div class="footer-contact-item">
                        <strong>WhatsApp</strong>
                        <a href="https://wa.me/6285281948157"
                        target="_blank"
                        rel="noopener noreferrer">
                            0852-8194-8157
                        </a>
                    </div>

                    <div class="footer-contact-item">
                        <strong>Instagram</strong>
                        <a href="https://www.instagram.com/noyo_gimbal_view/"
                        target="_blank"
                        rel="noopener noreferrer">
                            @noyo_gimbal_view
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- SMALL BRAND ORNAMENT --}}
        <div class="footer-ornament" aria-hidden="true">
            <span></span>
            <span></span>
        </div>

        {{-- BOTTOM --}}
        <div class="footer-bottom">
            <p class="footer-copyright">
                © {{ date('Y') }} Noyo Gimbal. All rights reserved.
            </p>
        </div>

    </div>
</footer>

<style>
/* ============================================================
   NOYO GIMBAL — MODERN FOOTER
   DARK CHARCOAL + CHAMPAGNE GOLD
   Nyaman untuk desktop, laptop, tablet, dan HP
   Ukuran teks dibuat ramah pengguna termasuk orang tua
   ============================================================ */

.public-footer {
    --footer-bg: #191816;
    --footer-surface: #121212;
    --footer-surface-soft: #151515;
    --footer-text: #f8f4ed;
    --footer-secondary: #d4c9b5;
    --footer-muted: #a89988;
    --footer-dim: #7a6f62;
    --footer-gold: #e2c997;
    --footer-gold-hover: #d4b384;
    --footer-gold-dark: #b89a6e;
    --footer-border: rgba(255,255,255,.07);
    --footer-border-gold: rgba(226,201,151,.16);
    --footer-shadow: 0 20px 60px rgba(0,0,0,.38);
    --footer-radius-lg: 28px;
    --footer-radius-md: 18px;
    --footer-radius-full: 999px;
    --footer-transition: .25s cubic-bezier(.4,0,.2,1);

    position: relative;
    width: 100%;
    margin-top: 24px;
    border-top: 1px solid rgba(226,201,151,.30);
    background:
        radial-gradient(
            ellipse at 85% 0%,
            rgba(226,201,151,.065),
            transparent 45%
        ),
        linear-gradient(
            180deg,
            #1c1a17 0%,
            #151412 100%
        );
    color: var(--footer-text);
    overflow: hidden;
    isolation: isolate;
}

.public-footer::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: min(460px, 45vw);
    height: min(460px, 45vw);
    border-radius: 50%;
    background: rgba(226,201,151,.025);
    filter: blur(50px);
    pointer-events: none;
    z-index: -1;
}

.public-footer .footer-shell {
    width: min(1280px, calc(100% - 64px));
    margin-inline: auto;
}

.footer-main {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(190px, .75fr) minmax(190px, .75fr);
    gap: clamp(40px, 6vw, 88px);
    padding: 48px 0 36px;
}

.footer-brand,
.footer-column {
    min-width: 0;
}

.footer-brand {
    max-width: 560px;
}

.footer-logo {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    color: var(--footer-text);
    text-decoration: none;
    border-radius: var(--footer-radius-md);
}

.footer-logo-mark {
    width: 56px;
    height: 56px;
    display: grid;
    place-items: center;
    flex: 0 0 auto;
    border: 1px solid var(--footer-border-gold);
    border-radius: 17px;
    background: linear-gradient(145deg, rgba(226,201,151,.14), rgba(255,255,255,.025));
    color: var(--footer-gold);
    font-family: "Playfair Display", Georgia, serif;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: .04em;
    box-shadow: inset 0 0 22px rgba(226,201,151,.025), 0 10px 28px rgba(0,0,0,.24);
    transition: transform var(--footer-transition), border-color var(--footer-transition), background var(--footer-transition);
}

.footer-logo:hover .footer-logo-mark,
.footer-logo:focus-visible .footer-logo-mark {
    transform: translateY(-2px);
    border-color: rgba(226,201,151,.48);
    background: linear-gradient(145deg, rgba(226,201,151,.20), rgba(226,201,151,.04));
}

.footer-logo:focus-visible,
.footer-links a:focus-visible,
.footer-home-button:focus-visible {
    outline: 3px solid rgba(226,201,151,.48);
    outline-offset: 4px;
}

.footer-logo-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.footer-logo-name {
    color: var(--footer-text);
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(20px, 2vw, 27px);
    font-weight: 600;
    line-height: 1.1;
    letter-spacing: -.02em;
}

.footer-logo-tagline {
    margin-top: 5px;
    color: var(--footer-gold-dark);
    font-size: 12px;
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: .11em;
    text-transform: uppercase;
}

.footer-description {
    max-width: 520px;
    margin: 24px 0 0;
    color: var(--footer-secondary);
    font-size: clamp(15px, 1.15vw, 17px);
    line-height: 1.85;
}

.footer-home-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 11px;
    min-height: 52px;
    margin-top: 24px;
    padding: 0 21px;
    border: 1px solid var(--footer-border-gold);
    border-radius: var(--footer-radius-full);
    background: rgba(226,201,151,.07);
    color: var(--footer-secondary);
    text-decoration: none;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.2;
    transition: transform var(--footer-transition), background var(--footer-transition), border-color var(--footer-transition), color var(--footer-transition), box-shadow var(--footer-transition);
}

.footer-home-button:hover {
    transform: translateY(-2px);
    background: rgba(226,201,151,.13);
    border-color: rgba(226,201,151,.34);
    color: var(--footer-gold);
    box-shadow: 0 14px 34px rgba(0,0,0,.26);
}

.footer-home-button span:last-child {
    transition: transform var(--footer-transition);
}

.footer-home-button:hover span:last-child {
    transform: translateX(4px);
}

.footer-heading {
    margin: 4px 0 22px;
    color: var(--footer-gold);
    font-size: 18px;
    font-weight: 700;
    line-height: 1.3;
}

.footer-heading::after {
    content: "";
    display: block;
    width: 34px;
    height: 2px;
    margin-top: 10px;
    border-radius: var(--footer-radius-full);
    background: var(--footer-gold);
    opacity: .75;
}

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 4px;
    list-style: none;
    margin: 0;
    padding: 0;
}

.footer-links a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    min-height: 44px;
    padding: 4px 0;
    color: var(--footer-muted);
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.45;
    transition: color var(--footer-transition), transform var(--footer-transition);
}

.footer-links a:hover {
    color: var(--footer-gold);
    transform: translateX(4px);
}

.footer-contact-list {
    display: flex;
    flex-direction: column;
    gap: 19px;
}

.footer-contact-item {
    min-width: 0;
}

.footer-contact-item strong {
    display: block;
    margin-bottom: 5px;
    color: var(--footer-text);
    font-size: 15px;
    font-weight: 700;
}

.footer-contact-item p,
.footer-contact-item a {
    margin: 0;
    color: var(--footer-secondary);
    font-size: 14px;
    line-height: 1.8;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.footer-contact-item a:hover {
    color: var(--footer-gold);
}

.footer-map-button {
    width: fit-content;
    max-width: 100%;
    margin-top: 0;
}

.footer-map-button svg {
    flex-shrink: 0;
}

@media (max-width: 700px) {
    .footer-contact-item p,
    .footer-contact-item a {
        font-size: 15px;
    }

    .footer-map-button {
        width: 100%;
    }
}

.footer-ornament {
    display: flex;
    align-items: center;
    gap: 18px;
    width: 100%;
}

.footer-ornament > span {
    flex: 1;
    height: 1px;
    background: rgba(226,201,151,.10);
}

.footer-ornament strong {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    flex: 0 0 auto;
    border: 1px solid rgba(226,201,151,.20);
    border-radius: 50%;
    background: var(--footer-bg);
    color: var(--footer-gold-dark);
    font-family: "Playfair Display", Georgia, serif;
    font-size: 12px;
    letter-spacing: .04em;
}

.footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 22px 0 30px;
}

.footer-copyright,
.footer-bottom-note {
    margin: 0;
    font-size: 14px;
    line-height: 1.6;
}

.footer-copyright {
    color: var(--footer-dim);
}

.footer-bottom-note {
    color: var(--footer-secondary);
    text-align: right;
}

/* ============================================================
   LARGE DESKTOP
   ============================================================ */
@media (min-width: 1440px) {
    .public-footer .footer-shell {
        width: min(1320px, calc(100% - 80px));
    }

    .footer-main {
        gap: 96px;
    }
}

/* ============================================================
   LAPTOP / SMALL DESKTOP
   ============================================================ */
@media (max-width: 1180px) {
    .public-footer .footer-shell {
        width: min(1080px, calc(100% - 52px));
    }

    .footer-main {
        grid-template-columns: minmax(0, 1.25fr) minmax(170px, .8fr) minmax(170px, .8fr);
        gap: 44px;
    }
}

/* ============================================================
   TABLET LANDSCAPE
   ============================================================ */
@media (max-width: 900px) {
    .public-footer .footer-shell {
        width: min(760px, calc(100% - 40px));
    }

    .footer-main {
        grid-template-columns: 1fr 1fr;
        gap: 38px 30px;
        padding-top: 56px;
        padding-bottom: 42px;
    }

    .footer-brand {
        grid-column: 1 / -1;
        max-width: 700px;
    }

    .footer-description {
        max-width: 680px;
    }
}

/* ============================================================
   TABLET PORTRAIT / HP BESAR
   ============================================================ */
@media (max-width: 700px) {
    .public-footer {
        margin-top: 20px;
    }

    .public-footer .footer-shell {
        width: calc(100% - 30px);
    }

    .footer-main {
        grid-template-columns: 1fr 1fr;
        gap: 32px 24px;
        padding: 48px 0 38px;
    }

    .footer-brand {
        grid-column: 1 / -1;
    }

    .footer-logo-mark {
        width: 52px;
        height: 52px;
        border-radius: 16px;
    }

    .footer-logo-name {
        font-size: 23px;
    }

    .footer-logo-tagline {
        font-size: 11px;
    }

    .footer-description {
        margin-top: 21px;
        font-size: 15.5px;
        line-height: 1.8;
    }

    .footer-home-button {
        min-height: 52px;
        font-size: 15px;
    }

    .footer-heading {
        font-size: 17px;
        margin-bottom: 19px;
    }

    .footer-links a {
        min-height: 45px;
        font-size: 15px;
    }

    .footer-bottom {
        align-items: flex-start;
        flex-direction: column;
        gap: 7px;
        padding: 20px 0 26px;
    }

    .footer-copyright,
    .footer-bottom-note {
        font-size: 13.5px;
        text-align: left;
    }
}

/* ============================================================
   HP 430 / 414 / 400
   ============================================================ */
@media (max-width: 430px) {
    .public-footer .footer-shell {
        width: calc(100% - 24px);
    }

    .footer-main {
        grid-template-columns: 1fr;
        gap: 29px;
        padding: 42px 0 34px;
    }

    .footer-brand {
        grid-column: auto;
    }

    .footer-logo {
        gap: 12px;
    }

    .footer-logo-mark {
        width: 50px;
        height: 50px;
    }

    .footer-logo-name {
        font-size: 22px;
    }

    .footer-description {
        font-size: 15px;
    }

    .footer-home-button {
        width: 100%;
    }

    .footer-heading {
        margin-bottom: 17px;
    }

    .footer-links a {
        min-height: 46px;
        padding: 4px 0;
        font-size: 15px;
    }

    .footer-ornament {
        gap: 12px;
    }

    .footer-ornament strong {
        width: 40px;
        height: 40px;
    }
}

/* ============================================================
   HP KECIL
   ============================================================ */
@media (max-width: 360px) {
    .public-footer .footer-shell {
        width: calc(100% - 20px);
    }

    .footer-main {
        gap: 27px;
        padding-top: 38px;
    }

    .footer-logo-mark {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        font-size: 16px;
    }

    .footer-logo-name {
        font-size: 20px;
    }

    .footer-logo-tagline {
        font-size: 10px;
    }

    .footer-description {
        font-size: 14px;
    }

    .footer-links a {
        font-size: 14px;
    }

    .footer-copyright,
    .footer-bottom-note {
        font-size: 13px;
    }
}

@media (hover: none) {
    .footer-links a:hover,
    .footer-home-button:hover,
    .footer-logo:hover .footer-logo-mark {
        transform: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .public-footer *,
    .public-footer *::before,
    .public-footer *::after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
    }
}

/* FINAL FOOTER REFINEMENT */

.public-footer .footer-explore-links {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.public-footer .footer-explore-links li {
    display: block;
    margin: 0;
    padding: 0;
    opacity: 1;
    visibility: visible;
}

.public-footer .footer-explore-links li a {
    display: flex;
    align-items: center;
    min-height: 42px;
    padding: 5px 0;
    color: #d4c9b5;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    opacity: 1;
    visibility: visible;
}

.public-footer .footer-explore-links li a:hover {
    color: #e2c997;
    transform: translateX(4px);
}

.public-footer .footer-description {
    max-width: 560px;
    line-height: 1.85;
}

.public-footer .footer-description + .footer-description {
    margin-top: 14px;
}

.public-footer .footer-logo-tagline {
    white-space: normal;
    line-height: 1.6;
}

.public-footer .footer-bottom {
    justify-content: center;
    text-align: center;
}

@media (max-width: 700px) {
    .public-footer .footer-bottom {
        align-items: center;
    }

    .public-footer .footer-explore-links li a {
        min-height: 38px;
        font-size: 14px;
    }
}

</style>
