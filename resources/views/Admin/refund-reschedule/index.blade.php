@extends('Admin.refund-reschedule.layout')

@section('title', 'Refund/Reschedule HTM/Wahana')

@push('styles')
<style>
    .refund-main { padding: 52px 54px 70px; }
    .refund-heading {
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
    .refund-subtitle { font-size: 16px; line-height: 1.75; max-width: 760px; margin-bottom: 36px; }
    .refund-index-filters { margin-bottom: 22px; }
    .refund-index-filters .filter-grid { grid-template-columns: repeat(2,minmax(0,1fr)) minmax(0,1fr) minmax(0,1fr) auto; gap: 12px; align-items: end; }
    .refund-index-filters .refund-search-field { grid-column: 1 / -1; }
    .refund-search-field > label { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
    .refund-search-wrap { position: relative; }
    .refund-search-wrap > i { position: absolute; left: 19px; top: 50%; transform: translateY(-50%); color: #b89a6e; pointer-events: none; }
    .refund-index-filters .refund-search-wrap input { padding-left: 46px; }
    .refund-index-filters .filter-field label { font-size: 13px; font-weight: 700; }
    .refund-index-filters .refund-input, .refund-index-filters .admin-calendar-wrapper { height: 54px; min-height: 54px; border-radius: 14px; background: #161616; border: 1px solid rgba(226,201,151,.13); }
    .refund-index-filters .refund-input:focus, .refund-index-filters .admin-calendar-wrapper:focus-within { border-color: #e2c997; }
    .refund-index-filters .admin-calendar-wrapper .admin-calendar-display { min-height: 52px; font-size: 13px; }
    .refund-index-filters .admin-calendar-popup { width: 320px; max-width: calc(100vw - 40px); z-index: 200; }
    .refund-index-filters .filter-actions { margin: 0; flex-wrap: nowrap; gap: 8px; }
    .refund-index-filters .filter-actions .refund-btn { min-height: 54px; border-radius: 14px; white-space: nowrap; font-weight: 700; }
    .refund-index-list { min-width: 0; }
    .refund-index-list > h2 { font-size: 20px; font-weight: 700; color: #f8f4ed; margin-bottom: 6px; }
    .refund-index-list .table-wrapper { border: 1px solid rgba(226,201,151,.12); border-radius: 22px; background: linear-gradient(145deg,#181818,#111); }
    .refund-index-list .refund-table { min-width: 980px; }
    .refund-index-list .refund-table th { background: #1b1b1b; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; font-weight: 700; white-space: normal; }
    .refund-index-list .refund-table th, .refund-index-list .refund-table td { padding: 18px 16px; vertical-align: middle; border-bottom: 1px solid rgba(255,255,255,.05); }
    .refund-index-list .refund-table tbody tr:last-child td { border-bottom: 0; }
    .refund-index-list .refund-table td { overflow-wrap: anywhere; }
    .refund-index-list .refund-table th:last-child, .refund-index-list .refund-table td:last-child { text-align: center; }
    .refund-index-list .status-badge { border-radius: 999px; border: 1px solid rgba(226,201,151,.12); }
    .refund-index-list .status-success { border-color: rgba(114,211,154,.18); }
    .refund-index-list .status-danger { border-color: rgba(239,118,118,.18); }
    .refund-index-list .status-info { border-color: rgba(154,187,230,.18); }
    .refund-index-list .money { color: #e2c997; font-weight: 700; white-space: nowrap; }
    .refund-index-list .refund-detail-icon { width: 42px; height: 42px; padding: 0; border-radius: 12px; background: rgba(226,201,151,.06); color: #e2c997; border: 1px solid rgba(226,201,151,.15); }
    .refund-index-list .refund-detail-icon:hover { background: rgba(226,201,151,.16); }
    .refund-index-list .pagination-actions .refund-btn { border-radius: 12px; }
    @media(max-width: 1450px) { .refund-main { padding: 42px 40px 60px; } .refund-index-filters .filter-grid { grid-template-columns: repeat(2,minmax(0,1fr)) auto; } .refund-index-filters .refund-search-field { grid-column: 1 / -1; } .refund-index-filters .filter-field:nth-child(2), .refund-index-filters .filter-field:nth-child(3) { grid-column: auto; } .refund-index-filters .filter-field:nth-child(3) { grid-column: span 2; } }
    @media(max-width: 900px) { .refund-main { padding: 85px 20px 35px; } }
    @media(max-width: 600px) { .refund-main { padding: 85px 14px 35px; } .refund-heading { font-size: 32px; } .refund-index-filters .filter-grid { grid-template-columns: 1fr; } .refund-index-filters .filter-field:nth-child(3) { grid-column: auto; } .refund-index-filters .filter-actions { flex-wrap: wrap; } .refund-index-filters .admin-calendar-popup { width: min(320px,100%); } }
</style>
@endpush

@section('content')

    <h1 class="refund-heading">
        Refund/Reschedule HTM/Wahana
    </h1>

    <p class="refund-subtitle">
        Kelola perubahan tanggal kunjungan dan pengembalian
        dana pesanan tiket masuk serta wahana dari seluruh outlet.
    </p>

    {{-- FILTER DAN PENCARIAN --}}

    <div class="refund-index-filters">

        <form
            method="GET"
            action="{{ route('admin.refund-reschedule.index') }}"
        >

            <div class="filter-grid">

                <div class="filter-field refund-search-field">

                    <label for="search">
                        Pencarian
                    </label>

                    <div class="refund-search-wrap">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input
                        id="search"
                        type="text"
                        name="search"
                        class="refund-input"
                        value="{{ $search }}"
                        placeholder="Cari nama, WhatsApp, kode, wahana..."
                    >
                    </div>

                </div>

                <div class="filter-field">

                    <label for="outlet">
                        Outlet / Loket
                    </label>

                    <select
                        id="outlet"
                        name="outlet"
                        class="refund-input"
                    >

                        <option value="">
                            Semua Outlet
                        </option>

                        @foreach($outlets as $item)

                            <option
                                value="{{ $item->id_outlet }}"
                                @selected(
                                    (string) $outlet ===
                                    (string) $item->id_outlet
                                )
                            >

                                {{ $item->nama_outlet }}

                            </option>

                        @endforeach

                        <option
                            value="tanpa_outlet"
                            @selected($outlet === 'tanpa_outlet')
                        >

                            Belum Memiliki Outlet

                        </option>

                    </select>

                </div>

                <div class="filter-field">

                    <label for="status">
                        Status Pesanan
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="refund-input"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        @foreach($daftarStatus as $item)

                            <option
                                value="{{ $item }}"
                                @selected($status === $item)
                            >

                                {{ $item }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="filter-field">

                    @include('Admin.components.calendar', [
                        'calendarName' => 'tanggal_pembelian',
                        'calendarLabel' => 'Tanggal Pembelian',
                        'calendarPlaceholder' => 'Pilih tanggal pembelian',
                        'calendarValue' => $tanggalPembelian,
                        'calendarRequired' => false,
                        'maximumDate' => now('Asia/Jakarta')->toDateString(),
                    ])

                </div>

                <div class="filter-field">

                    @include('Admin.components.calendar', [
                        'calendarName' => 'tanggal_kunjungan',
                        'calendarLabel' => 'Tanggal Kunjungan',
                        'calendarPlaceholder' => 'Pilih tanggal kunjungan',
                        'calendarValue' => $tanggalKunjungan,
                        'calendarRequired' => false,
                    ])

                </div>

            <div class="filter-actions">

                <button
                    type="submit"
                    class="refund-btn"
                >

                    <i class="fas fa-search"></i>
                    Filter

                </button>

                <a
                    href="{{ route('admin.refund-reschedule.index') }}"
                    class="refund-btn btn-outline"
                >

                    <i class="fas fa-rotate-left"></i>
                    Reset

                </a>

            </div>
            </div>

        </form>

    </div>

    {{-- DAFTAR PESANAN --}}

    <div class="refund-index-list">

        <h2>Daftar Pesanan HTM/Wahana</h2>

        <p class="muted" style="margin-bottom:20px;">

            Satu baris mewakili satu pesanan pelanggan.
            Seluruh tiket dalam pesanan tetap ditampilkan,
            termasuk tiket dari outlet yang berbeda.

        </p>

        <div class="table-wrapper">

            <table class="refund-table">

                <thead>

                    <tr>
                        <th>Pelanggan</th>
                        <th>Tanggal Pembelian</th>
                        <th>Tiket dan Outlet</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Total Pesanan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($pesanans as $pesanan)

                        @php

                            $tiket = $pesanan->details
                                ->filter(
                                    fn ($detail) =>
                                        $detail->isTiketWahanaSatuan()
                                );

                            $tanggalKunjunganPesanan = $tiket
                                ->pluck('tanggal_kunjungan')
                                ->filter()
                                ->map(
                                    fn ($tanggal) =>
                                        $tanggal->format('d/m/Y')
                                )
                                ->unique();

                            $pernahRefund = $pesanan
                                ->riwayatPerubahanPesanans
                                ->contains(
                                    'jenis_perubahan',
                                    'Refund'
                                );

                            $pernahReschedule = $pesanan
                                ->riwayatPerubahanPesanans
                                ->contains(
                                    'jenis_perubahan',
                                    'Reschedule'
                                );

                            $labelStatus = match($pesanan->status) {

                                'Lunas',
                                'Menunggu Pengambilan'
                                    => 'Sudah Dibayar',

                                default => $pesanan->status,

                            };

                            $kelasStatus = match($pesanan->status) {

                                'Lunas',
                                'Menunggu Pengambilan',
                                'Selesai'
                                    => 'status-success',

                                'Batal',
                                'Pembayaran Gagal'
                                    => 'status-danger',

                                default => '',

                            };

                        @endphp

                        <tr>

                            <td>

                                <strong>
                                    {{ $pesanan->nama_pelanggan }}
                                </strong>

                                <div class="muted">

                                    {{ $pesanan->no_wa }}

                                </div>

                                <div class="muted">

                                    {{ $pesanan->kode_pesanan }}

                                </div>

                            </td>

                            <td>

                                {{ $pesanan->created_at?->timezone('Asia/Jakarta')->format('d/m/Y') }}

                                <div class="muted">

                                    {{ $pesanan->created_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB

                                </div>

                            </td>

                            <td>

                                @foreach($tiket as $detail)

                                    <div class="ticket-line">

                                        <strong>

                                            {{ $detail->tiketWahana?->nama_wahana ?? 'Tiket' }}

                                        </strong>

                                        × {{ $detail->qty }}

                                        <div class="outlet-label">

                                            <i class="fas fa-store"></i>

                                            {{ $detail->tiketWahana?->outlet?->nama_outlet
                                                ?? 'Belum memiliki outlet' }}

                                        </div>

                                    </div>

                                @endforeach

                            </td>

                            <td>

                                @forelse($tanggalKunjunganPesanan as $tanggal)

                                    <div>{{ $tanggal }}</div>

                                @empty

                                    -

                                @endforelse

                            </td>

                            <td>

                                <span class="money">

                                    Rp{{ number_format(
                                        $pesanan->total_harga,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </span>

                                <div class="muted">

                                    {{ $tiket->sum('qty') }} tiket

                                </div>

                            </td>

                            <td>

                                <span class="status-badge {{ $kelasStatus }}">

                                    {{ $labelStatus }}

                                </span>

                                @if($pernahReschedule)

                                    <div>

                                        <span class="status-badge status-info">

                                            Reschedule

                                        </span>

                                    </div>

                                @endif

                                @if($pernahRefund)

                                    <div>

                                        <span class="status-badge status-danger">

                                            Refund Tercatat

                                        </span>

                                    </div>

                                @endif

                            </td>

                            <td>

                                <a
                                    href="{{ route(
                                        'admin.refund-reschedule.show',
                                        $pesanan->id_pesanan
                                    ) }}"
                                    class="refund-btn refund-detail-icon"
                                    title="Detail Pesanan"
                                    aria-label="Detail Pesanan"
                                >

                                    <i class="fas fa-eye" aria-hidden="true"></i>

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="empty-state">

                                <i class="fas fa-ticket"></i>

                                Tidak ada pesanan yang ditemukan.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}

        <div class="pagination-row">

            <span class="muted">

                Menampilkan
                {{ $pesanans->firstItem() ?? 0 }}
                -
                {{ $pesanans->lastItem() ?? 0 }}

                dari {{ $pesanans->total() }} pesanan

            </span>

            <div class="pagination-actions">

                @if($pesanans->previousPageUrl())

                    <a
                        href="{{ $pesanans->previousPageUrl() }}"
                        class="refund-btn btn-outline"
                    >

                        <i class="fas fa-chevron-left"></i>
                        Sebelumnya

                    </a>

                @endif

                <span class="muted">

                    {{ $pesanans->currentPage() }}
                    /
                    {{ $pesanans->lastPage() }}

                </span>

                @if($pesanans->nextPageUrl())

                    <a
                        href="{{ $pesanans->nextPageUrl() }}"
                        class="refund-btn btn-outline"
                    >

                        Selanjutnya
                        <i class="fas fa-chevron-right"></i>

                    </a>

                @endif

            </div>

        </div>

    </div>

@endsection