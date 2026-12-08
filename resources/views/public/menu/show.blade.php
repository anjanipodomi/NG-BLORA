@extends('public.layouts.app')

@section('title', $menu->nama_menu)

@section('content')

{{-- ============================================================
     MENU DETAIL
     NOYO GIMBAL
     DARK LUXURY / GOLDEN HOUR
     ============================================================ --}}


{{-- ============================================================
     BREADCRUMB
     ============================================================ --}}

<section class="menu-detail-breadcrumb">

    <div class="public-container">

        <div class="menu-detail-breadcrumb-inner">

            <a
                href="{{ route('public.home') }}"
                class="menu-detail-breadcrumb-link"
            >
                Home
            </a>

            <span class="menu-detail-breadcrumb-separator">
                /
            </span>

            <a
                href="{{ route('public.menu.index') }}"
                class="menu-detail-breadcrumb-link"
            >
                Menu
            </a>

            <span class="menu-detail-breadcrumb-separator">
                /
            </span>

            <span class="menu-detail-breadcrumb-current">
                {{ $menu->nama_menu }}
            </span>

        </div>

    </div>

</section>



{{-- ============================================================
     DETAIL MENU
     ============================================================ --}}

<section class="menu-detail-section">

    <div class="public-container">

        <div class="menu-detail-grid">


            {{-- ====================================================
                 IMAGE
                 ==================================================== --}}

            <div class="menu-detail-image-column">

                <div class="menu-detail-image-wrapper">

                    <img
                        src="{{ $menu->gambar_url }}"
                        alt="{{ $menu->nama_menu }}"
                        class="menu-detail-image"
                        onerror="
                            this.onerror=null;
                            this.src='{{ asset('images/no-image.png') }}';
                        "
                    >

                    <div class="menu-detail-image-overlay"></div>


                    {{-- CATEGORY ON IMAGE --}}
                    @if($menu->kategori)

                        <div class="menu-detail-image-category">

                            <span>
                                {{ $menu->kategori }}
                            </span>

                        </div>

                    @endif

                </div>

            </div>



            {{-- ====================================================
                 INFORMATION
                 ==================================================== --}}

            <div class="menu-detail-information">

                {{-- CATEGORY --}}
                @if($menu->kategori)

                    <div class="menu-detail-category">
                        {{ $menu->kategori }}
                    </div>

                @endif


                {{-- NAME --}}
                <h1 class="menu-detail-title">
                    {{ $menu->nama_menu }}
                </h1>


                {{-- DIVIDER --}}
                <div class="menu-detail-divider"></div>


                {{-- DESCRIPTION --}}
                <div class="menu-detail-description-section">

                    <h2 class="menu-detail-description-title">
                        Tentang Menu
                    </h2>

                    @if($menu->deskripsi)

                        <p class="menu-detail-description">
                            {{ $menu->deskripsi }}
                        </p>

                    @else

                        <p class="menu-detail-description menu-detail-description-empty">
                            Belum ada deskripsi untuk menu ini.
                        </p>

                    @endif

                </div>


                {{-- INFORMATION BOX --}}
                <div class="menu-detail-info-grid">


                    {{-- STATUS --}}
                    <div class="menu-detail-info-box">

                        <div class="menu-detail-info-icon">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.6"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m9 12.75 2.25 2.25L15 9.75"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                                />

                            </svg>

                        </div>

                        <div>

                            <p class="menu-detail-info-label">
                                Ketersediaan
                            </p>

                            <p class="menu-detail-info-value">
                                {{ $menu->status }}
                            </p>

                        </div>

                    </div>


                    {{-- CATEGORY --}}
                    @if($menu->kategori)

                        <div class="menu-detail-info-box">

                            <div class="menu-detail-info-icon">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.6"
                                    stroke="currentColor"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9.568 3.75H6.75A2.25 2.25 0 0 0 4.5 6v2.818c0 .597.237 1.17.659 1.591l7.932 7.932a2.25 2.25 0 0 0 3.182 0l3.068-3.068a2.25 2.25 0 0 0 0-3.182L11.409 4.16a2.25 2.25 0 0 0-1.591-.66Z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M7.5 7.5h.008v.008H7.5V7.5Z"
                                    />

                                </svg>

                            </div>

                            <div>

                                <p class="menu-detail-info-label">
                                    Kategori
                                </p>

                                <p class="menu-detail-info-value">
                                    {{ $menu->kategori }}
                                </p>

                            </div>

                        </div>

                    @endif

                </div>


                {{-- BACK BUTTON --}}
                <div class="menu-detail-actions">

                    <a
                        href="{{ route('public.menu.index') }}"
                        class="menu-back-button"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.8"
                            stroke="currentColor"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"
                            />

                        </svg>

                        <span>
                            Kembali ke Menu
                        </span>

                    </a>



                </div>

            </div>

        </div>

    </div>

</section>



{{-- ============================================================
     STYLE
     ============================================================ --}}

<style>

    /* ============================================================
       DESIGN SYSTEM
       ============================================================ */

    .menu-detail-breadcrumb,
    .menu-detail-section,
    .other-menu-section {

        --bg-primary:
            #0a0a0a;

        --bg-secondary:
            #151515;

        --bg-soft:
            #1a1a1a;

        --bg-card:
            #121212;

        --text-primary:
            #f8f4ed;

        --text-secondary:
            #d4c9b5;

        --text-muted:
            #a89988;

        --text-dim:
            #7a6f62;

        --accent:
            #e2c997;

        --accent-hover:
            #d4b384;

        --accent-dark:
            #b89a6e;

        --border-soft:
            rgba(255,255,255,.06);

        --border-gold:
            rgba(226,201,151,.15);

        --border-gold-strong:
            rgba(226,201,151,.30);

        --shadow-soft:
            0 20px 60px rgba(0,0,0,.40);

        --shadow-hover:
            0 25px 70px rgba(0,0,0,.50);

        --transition:
            .25s cubic-bezier(.4,0,.2,1);
    }


    /* ============================================================
       BREADCRUMB
       ============================================================ */

    .menu-detail-breadcrumb {

        padding:
            42px 0 0;
    }


    .menu-detail-breadcrumb-inner {

        display:
            flex;

        align-items:
            center;

        gap:
            10px;

        min-width:
            0;

        font-size:
            12px;
    }


    .menu-detail-breadcrumb-link {

        flex-shrink:
            0;

        color:
            var(--text-muted);

        transition:
            color var(--transition);
    }


    .menu-detail-breadcrumb-link:hover {

        color:
            var(--accent);
    }


    .menu-detail-breadcrumb-separator {

        flex-shrink:
            0;

        color:
            var(--text-dim);
    }


    .menu-detail-breadcrumb-current {

        min-width:
            0;

        overflow:
            hidden;

        color:
            var(--text-secondary);

        white-space:
            nowrap;

        text-overflow:
            ellipsis;
    }


    /* ============================================================
       DETAIL SECTION
       ============================================================ */

    .menu-detail-section {

        padding:
            48px 0 120px;
    }


    .menu-detail-grid {

        display:
            grid;

        grid-template-columns:
            minmax(0, 1.05fr)
            minmax(0, .95fr);

        gap:
            70px;

        align-items:
            center;
    }


    /* ============================================================
       IMAGE
       ============================================================ */

    .menu-detail-image-column {

        position:
            sticky;

        top:
            110px;
    }


    .menu-detail-image-wrapper {

        position:
            relative;

        width:
            100%;

        min-height:
            470px;

        overflow:
            hidden;

        border:
            1px solid
            var(--border-gold);

        border-radius:
            var(--radius-lg);

        background:
            var(--bg-soft);

        box-shadow:
            var(--shadow-soft);
    }


    .menu-detail-image {

        display:
            block;

        width:
            100%;

        height:
            470px;

        object-fit:
            cover;

        transition:
            transform .6s
            cubic-bezier(.2,.7,.2,1);
    }


    .menu-detail-image-wrapper:hover
    .menu-detail-image {

        transform:
            scale(1.025);
    }


    .menu-detail-image-overlay {

        position:
            absolute;

        inset:
            0;

        background:
            linear-gradient(
                to bottom,
                transparent 55%,
                rgba(10,10,10,.48) 100%
            );

        pointer-events:
            none;
    }


    .menu-detail-image-category {

        position:
            absolute;

        left:
            22px;

        bottom:
            22px;

        z-index:
            2;
    }


    .menu-detail-image-category span {

        display:
            inline-flex;

        align-items:
            center;

        min-height:
            32px;

        padding:
            0 13px;

        border:
            1px solid
            rgba(226,201,151,.28);

        border-radius:
            999px;

        background:
            rgba(10,10,10,.72);

        backdrop-filter:
            blur(12px);

        -webkit-backdrop-filter:
            blur(12px);

        color:
            var(--accent);

        font-size:
            11px;

        font-weight:
            600;

        letter-spacing:
            .06em;
    }


    /* ============================================================
       INFORMATION
       ============================================================ */

    .menu-detail-information {

        padding:
            18px 0;
    }


    .menu-detail-category {

        display:
            inline-flex;

        align-items:
            center;

        min-height:
            31px;

        padding:
            0 12px;

        margin-bottom:
            17px;

        border:
            1px solid
            var(--border-gold);

        border-radius:
            999px;

        background:
            rgba(226,201,151,.055);

        color:
            var(--accent);

        font-size:
            10px;

        font-weight:
            600;

        letter-spacing:
            .10em;

        text-transform:
            uppercase;
    }


    .menu-detail-title {

        margin:
            0;

        color:
            var(--text-primary);

        font-family:
            'Playfair Display',
            Georgia,
            serif;

        font-size:
            clamp(42px, 5vw, 64px);

        line-height:
            1.04;

        font-weight:
            700;

        letter-spacing:
            -.035em;
    }


    /* ============================================================
       DIVIDER
       ============================================================ */

    .menu-detail-divider {

        width:
            100%;

        height:
            1px;

        margin:
            30px 0;

        background:
            linear-gradient(
                to right,
                var(--border-gold),
                transparent
            );
    }


    /* ============================================================
       DESCRIPTION
       ============================================================ */

    .menu-detail-description-title {

        margin:
            0 0 11px;

        color:
            var(--text-primary);

        font-family:
            'Playfair Display',
            Georgia,
            serif;

        font-size:
            20px;

        font-weight:
            700;
    }


    .menu-detail-description {

        max-width:
            680px;

        color:
            var(--text-muted);

        font-size:
            14px;

        line-height:
            1.9;
    }


    .menu-detail-description-empty {

        color:
            var(--text-dim);

        font-style:
            italic;
    }


    /* ============================================================
       INFO GRID
       ============================================================ */

    .menu-detail-info-grid {

        display:
            grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap:
            10px;

        margin-top:
            30px;
    }


    .menu-detail-info-box {

        display:
            flex;

        align-items:
            center;

        gap:
            12px;

        min-height:
            72px;

        padding:
            12px;

        border:
            1px solid
            var(--border-soft);

        border-radius:
            15px;

        background:
            rgba(255,255,255,.025);

        transition:
            border-color var(--transition),
            background var(--transition);
    }


    .menu-detail-info-box:hover {

        border-color:
            var(--border-gold);

        background:
            rgba(226,201,151,.035);
    }


    .menu-detail-info-icon {

        width:
            40px;

        height:
            40px;

        flex-shrink:
            0;

        display:
            flex;

        align-items:
            center;

        justify-content:
            center;

        border:
            1px solid
            var(--border-gold);

        border-radius:
            11px;

        background:
            rgba(226,201,151,.06);

        color:
            var(--accent);
    }


    .menu-detail-info-icon svg {

        width:
            19px;

        height:
            19px;
    }


    .menu-detail-info-label {

        color:
            var(--text-dim);

        font-size:
            10px;

        letter-spacing:
            .04em;
    }


    .menu-detail-info-value {

        margin-top:
            2px;

        color:
            var(--text-primary);

        font-size:
            12px;

        font-weight:
            600;
    }


    /* ============================================================
       BACK BUTTON
       ============================================================ */

    .menu-detail-actions {

        margin-top:
            30px;

        display:
            flex;

        flex-wrap:
            wrap;

        gap:
            10px;
    }


    .menu-back-button {

        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        gap:
            8px;

        min-height:
            48px;

        padding:
            0 19px;

        border:
            1px solid
            var(--border-gold);

        border-radius:
            999px;

        background:
            rgba(226,201,151,.055);

        color:
            var(--text-secondary);

        font-size:
            12px;

        font-weight:
            600;

        transition:
            all var(--transition);
    }


    .menu-back-button svg {

        width:
            17px;

        height:
            17px;
    }


    .menu-back-button:hover {

        border-color:
            var(--accent);

        background:
            rgba(226,201,151,.10);

        color:
            var(--accent);

        transform:
            translateX(-3px);
    }


    /* ============================================================
       OTHER MENU SECTION
       ============================================================ */

    .other-menu-section {

        padding:
            0 0 120px;
    }


    .other-menu-heading {

        margin-bottom:
            15px;
    }


    .other-menu-eyebrow {

        margin:
            0;

        color:
            var(--accent);

        font-size:
            10px;

        font-weight:
            600;

        letter-spacing:
            .20em;

        text-transform:
            uppercase;
    }


    .other-menu-title {

        margin:
            7px 0 0;

        color:
            var(--text-primary);

        font-family:
            'Playfair Display',
            Georgia,
            serif;

        font-size:
            clamp(30px, 4vw, 44px);

        line-height:
            1.1;

        font-weight:
            700;
    }


    .other-menu-subheader {

        display:
            flex;

        align-items:
            center;

        justify-content:
            space-between;

        gap:
            20px;

        margin-bottom:
            24px;
    }


    .other-menu-subheader p {

        margin:
            0;

        color:
            var(--text-muted);

        font-size:
            13px;
    }


    .other-menu-view-all {

        display:
            inline-flex;

        align-items:
            center;

        gap:
            7px;

        flex-shrink:
            0;

        color:
            var(--text-secondary);

        font-size:
            12px;

        transition:
            color var(--transition);
    }


    .other-menu-view-all:hover {

        color:
            var(--accent);
    }


    .other-menu-view-all svg {

        width:
            16px;

        height:
            16px;
    }


    /* ============================================================
       OTHER MENU GRID
       ============================================================ */

    .other-menu-grid {

        display:
            grid;

        grid-template-columns:
            repeat(4, minmax(0, 1fr));

        gap:
            20px;
    }


    /* ============================================================
       OTHER MENU CARD
       ============================================================ */

    .other-menu-card {

        overflow:
            hidden;

        display:
            flex;

        flex-direction:
            column;

        border:
            1px solid
            var(--border-soft);

        border-radius:
            20px;

        background:
            var(--bg-card);

        transition:
            transform var(--transition),
            border-color var(--transition),
            background var(--transition),
            box-shadow var(--transition);
    }


    .other-menu-card:hover {

        transform:
            translateY(-6px);

        border-color:
            var(--border-gold-strong);

        background:
            var(--bg-secondary);

        box-shadow:
            var(--shadow-hover);
    }


    .other-menu-image-link {

        display:
            block;
    }


    .other-menu-image {

        position:
            relative;

        width:
            100%;

        height:
            195px;

        overflow:
            hidden;

        background:
            var(--bg-soft);
    }


    .other-menu-image img {

        width:
            100%;

        height:
            100%;

        object-fit:
            cover;

        transition:
            transform .5s
            cubic-bezier(.2,.7,.2,1);
    }


    .other-menu-card:hover
    .other-menu-image img {

        transform:
            scale(1.06);
    }


    .other-menu-image-overlay {

        position:
            absolute;

        inset:
            0;

        background:
            linear-gradient(
                to bottom,
                transparent 45%,
                rgba(10,10,10,.45)
            );

        pointer-events:
            none;
    }


    /* ============================================================
       OTHER MENU CONTENT
       ============================================================ */

    .other-menu-content {

        padding:
            17px;

        display:
            flex;

        flex-direction:
            column;

        flex:
            1;
    }


    .other-menu-category {

        margin:
            0 0 6px;

        color:
            var(--accent);

        font-size:
            9px;

        font-weight:
            600;

        letter-spacing:
            .10em;

        text-transform:
            uppercase;
    }


    .other-menu-name {

        margin:
            0;

        color:
            var(--text-primary);

        font-family:
            'Playfair Display',
            Georgia,
            serif;

        font-size:
            18px;

        line-height:
            1.3;

        font-weight:
            700;
    }


    .other-menu-name a {

        color:
            inherit;

        transition:
            color var(--transition);
    }


    .other-menu-name a:hover {

        color:
            var(--accent);
    }


    .other-menu-bottom {

        margin-top:
            auto;

        padding-top:
            17px;

        display:
            flex;

        align-items:
            center;

        justify-content:
            space-between;

        gap:
            12px;

        border-top:
            1px solid
            var(--border-soft);
    }


    .other-menu-price {

        color:
            var(--accent);

        font-size:
            13px;

        font-weight:
            700;
    }


    .other-menu-arrow {

        width:
            34px;

        height:
            34px;

        display:
            flex;

        align-items:
            center;

        justify-content:
            center;

        border:
            1px solid
            var(--border-gold);

        border-radius:
            10px;

        background:
            rgba(226,201,151,.055);

        color:
            var(--accent);

        transition:
            all var(--transition);
    }


    .other-menu-arrow svg {

        width:
            16px;

        height:
            16px;
    }


    .other-menu-arrow:hover {

        background:
            var(--accent);

        border-color:
            var(--accent);

        color:
            var(--bg-primary);

        transform:
            translateX(2px);
    }


    /* ============================================================
       EMPTY
       ============================================================ */

    .other-menu-empty {

        padding:
            45px 25px;

        text-align:
            center;

        border:
            1px dashed
            var(--border-gold);

        border-radius:
            20px;

        background:
            rgba(255,255,255,.02);
    }


    .other-menu-empty p {

        margin:
            0;

        color:
            var(--text-muted);

        font-size:
            13px;
    }


    /* ============================================================
       MOBILE VIEW ALL
       ============================================================ */

    .other-menu-mobile-action {

        display:
            none;

        margin-top:
            22px;
    }


    .other-menu-mobile-button {

        width:
            100%;

        min-height:
            48px;

        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        gap:
            8px;

        border:
            1px solid
            var(--accent);

        border-radius:
            999px;

        background:
            linear-gradient(
                135deg,
                var(--accent),
                var(--accent-hover)
            );

        color:
            var(--bg-primary);

        font-size:
            12px;

        font-weight:
            700;

        transition:
            all var(--transition);
    }


    .other-menu-mobile-button:hover {

        background:
            linear-gradient(
                135deg,
                var(--accent-hover),
                var(--accent-dark)
            );

        transform:
            translateY(-2px);
    }


    .other-menu-mobile-button svg {

        width:
            16px;

        height:
            16px;
    }


    /* ============================================================
       RESPONSIVE
       ============================================================ */

    @media (max-width: 1200px) {

        .menu-detail-grid {

            gap:
                50px;
        }


        .menu-detail-image-wrapper,
        .menu-detail-image {

            min-height:
                430px;

            height:
                430px;
        }


        .other-menu-grid {

            grid-template-columns:
                repeat(3, minmax(0, 1fr));
        }

    }


    @media (max-width: 992px) {

        .menu-detail-section {

            padding:
                40px 0 90px;
        }


        .menu-detail-grid {

            grid-template-columns:
                1fr;

            gap:
                45px;
        }


        .menu-detail-image-column {

            position:
                relative;

            top:
                auto;
        }


        .menu-detail-image-wrapper,
        .menu-detail-image {

            min-height:
                430px;

            height:
                430px;
        }


        .menu-detail-information {

            padding:
                0;
        }


        .other-menu-grid {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

    }


    @media (max-width: 768px) {

        .menu-detail-breadcrumb {

            padding-top:
                30px;
        }


        .menu-detail-section {

            padding-top:
                35px;
        }


        .menu-detail-title {

            font-size:
                44px;
        }
.menu-detail-image-wrapper,
        .menu-detail-image {

            min-height:
                360px;

            height:
                360px;
        }


        .other-menu-section {

            padding-bottom:
                80px;
        }

    }


    @media (max-width: 640px) {

        .menu-detail-breadcrumb-inner {

            font-size:
                11px;
        }


        .menu-detail-grid {

            gap:
                35px;
        }


        .menu-detail-image-wrapper,
        .menu-detail-image {

            min-height:
                330px;

            height:
                330px;

            border-radius:
                20px;
        }


        .menu-detail-image-category {

            left:
                16px;

            bottom:
                16px;
        }


        .menu-detail-title {

            font-size:
                38px;
        }


        .menu-detail-info-grid {

            grid-template-columns:
                1fr;
        }


        .other-menu-subheader {

            align-items:
                flex-start;

            flex-direction:
                column;

            gap:
                10px;
        }


        .other-menu-view-all {

            display:
                none;
        }


        .other-menu-grid {

            grid-template-columns:
                1fr;

            gap:
                16px;
        }


        .other-menu-image {

            height:
                225px;
        }


        .other-menu-mobile-action {

            display:
                block;
        }

    }



    @media (max-width: 768px) {
        .menu-detail-actions {
            display: grid;
            grid-template-columns: 1fr;
        }

        .menu-back-button {
            width: 100%;
        }
    }

    @media (max-width: 420px) {

        .menu-detail-title {

            font-size:
                34px;
        }
.menu-detail-description {

            font-size:
                13px;
        }


        .menu-back-button {

            width:
                100%;
        }

    }



</style>


@endsection
