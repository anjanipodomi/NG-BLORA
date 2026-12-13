@extends('public.layouts.app')
@section('title', 'Reservasi Paket Outing - Noyo Gimbal')
@section('content')
@php

    $nomorAdmin = '6289516328034';

    $totalEstimasi = 'Rp ' . number_format(
        (int) $reservasi['total_estimasi'],
        0,
        ',',
        '.'
    );

    $status = $reservasi['status_reservasi']
        ?? 'Belum Terjadwal';

    $statusBayar = $reservasi['status_pembayaran']
        ?? 'Belum Bayar';

    $refundDiproses = $statusBayar === 'Refund Diproses';

    $refundBerhasil = $statusBayar === 'Refund Berhasil';

    $batal = $refundBerhasil || in_array(
        $status,
        ['Batal', 'Reservasi Dibatalkan', 'Ditolak'],
        true
    );

    $gagal = $status === 'Pembayaran Gagal'
        || $statusBayar === 'Pembayaran Gagal';

    $siap = !$batal
        && !$gagal
        && !$refundDiproses
        && match ($reservasi['skema_pembayaran']) {
            'Tanpa DP' => true,
            'DP' => in_array(
                $statusBayar,
                ['Bayar Sebagian', 'Lunas'],
                true
            ),
            'Lunas' => $statusBayar === 'Lunas',
            default => false,
        };

    $judulHalaman = match (true) {
        $refundBerhasil => 'Refund Berhasil',
        $refundDiproses => 'Refund Sedang Diproses',
        $batal => 'Reservasi Dibatalkan',
        $gagal => 'Pembayaran Gagal',
        !$siap => 'Menunggu Verifikasi Pembayaran',
        $status === 'Sudah Digunakan' => 'Reservasi Sudah Digunakan',
        $status === 'Terjadwal' => 'Jadwal Terkonfirmasi',
        default => 'Reservasi Berhasil',
    };

    $deskripsiHalaman = match (true) {
        $refundBerhasil =>
            'Pengembalian dana telah berhasil dicatat. Reservasi tidak dapat digunakan kembali.',

        $refundDiproses =>
            'Pengembalian dana sedang diproses. Hubungi Admin untuk informasi lebih lanjut.',

        $batal =>
            'Reservasi telah dibatalkan. Hubungi Admin apabila membutuhkan informasi tambahan.',

        $gagal || !$siap =>
            'Hubungi Admin untuk memastikan status pembayaran. Jangan melakukan pembayaran ulang sebelum transaksi dipastikan.',

        $status === 'Sudah Digunakan' =>
            'Reservasi Paket Outing telah digunakan.',

        $status === 'Terjadwal' =>
            'Jadwal kunjungan Anda telah dikonfirmasi oleh Admin Noyo Gimbal.',

        default =>
            'Reservasi telah tercatat. Hubungi Admin melalui WhatsApp untuk konfirmasi ketersediaan jadwal kunjungan.',
    };
    $rupiah = fn($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $dibayar = $rupiah($reservasi['total_dibayar'] ?? 0);
    $sisa = $rupiah($reservasi['sisa_pembayaran'] ?? $reservasi['total_estimasi']);
    $pesanWa = "*RESERVASI PAKET OUTING*\n\nHalo Admin Noyo Gimbal,\n\n"
        . "Berikut detail reservasi Paket Outing saya.\n\n"
        . "Nama Sekolah: " . $reservasi['nama_sekolah'] . "\n"
        . "Jenjang: " . $reservasi['jenjang_sekolah'] . "\n"
        . "Penanggung Jawab: " . $reservasi['nama_pelanggan'] . "\n"
        . "Nomor WhatsApp: " . $reservasi['no_wa'] . "\n"
        . "Paket: " . $reservasi['nama_paket'] . "\n"
        . "Tanggal Kunjungan: " . $reservasi['tanggal_kunjungan'] . "\n"
        . "Jumlah Peserta: "
        . (isset($reservasi['jumlah_peserta_rencana'])
            ? $reservasi['jumlah_peserta_rencana'] . ' orang'
            : '-') . "\n"
        . "Skema Pembayaran: " . $reservasi['skema_pembayaran'] . "\n"
        . "Total Tagihan: " . $totalEstimasi . "\n"
        . "Total Dibayar: " . $dibayar . "\n"
        . "Sisa Pembayaran: " . $sisa . "\n\n"
        . "Mohon koordinasi kegiatan melalui WhatsApp. Terima kasih.";

    $urlWa = 'https://wa.me/'
        . $nomorAdmin
        . '?text='
        . rawurlencode($pesanWa);

@endphp
<style>
.outing-success .success-container {
            width: 92%;
            max-width: 880px;
            margin: 32px auto;
        }

        .outing-success .success-heading {
            text-align: center;
            margin-bottom: 20px;
        }

        .outing-success .success-icon {
            width: 54px;
            height: 54px;
            margin: 0 auto 22px;
            display: grid;
            place-items: center;
            background: rgba(155,201,167,.08);
            border: 1px solid rgba(155,201,167,.25);
            border-radius: 50%;
            color: var(--green);
            font-size: 25px;
            box-shadow: 0 0 35px rgba(155,201,167,.06);
        }

        .outing-success .success-heading h1 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-size: clamp(28px, 5vw, 40px);
            line-height: 1.3;
            margin: 0 0 14px;
        }

        .outing-success .success-heading p {
            max-width: 520px;
            margin: 0 auto 20px;
            color: var(--muted);
        }

        .outing-success .status-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gold);
            background: rgba(226,201,151,.08);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .outing-success .reservation-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,.2);
        }

        .outing-success .card-eyebrow {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .outing-success .school-heading {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .outing-success .school-icon {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: rgba(226,201,151,.07);
            color: var(--gold);
            border-radius: 12px;
            font-size: 22px;
        }

        .outing-success .school-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            line-height: 1.4;
            color: var(--gold);
            margin: 0 0 4px;
            overflow-wrap: anywhere;
        }

        .outing-success .school-heading p {
            color: var(--muted);
            margin: 0;
            font-size: 13px;
        }

        .outing-success .card-divider {
            border: 0;
            border-top: 1px solid var(--border);
            margin: 16px 0;
        }

        .outing-success .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 16px 20px;
        }

        .outing-success .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .outing-success .detail-item > i {
            width: 20px;
            color: var(--gold);
            font-size: 16px;
            margin-top: 5px;
            flex-shrink: 0;
        }

        .outing-success .detail-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .outing-success .detail-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .outing-success .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .outing-success .price-label {
            color: var(--muted);
            font-size: 13px;
        }

        .outing-success .price-caption {
            color: var(--muted);
            font-size: 11px;
        }

        .outing-success .price-value {
            font-size: 29px;
            color: var(--gold);
            font-weight: 700;
            white-space: nowrap;
        }

        .outing-success .next-title {
            font-size: 17px;
            color: var(--gold);
            margin: 0 0 20px;
        }

        .outing-success .next-step {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 20px;
        }

        .outing-success .next-step:last-child {
            margin-bottom: 0;
        }

        .outing-success .step-number {
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: rgba(226,201,151,.06);
            color: var(--gold);
            font-weight: 600;
        }

        .outing-success .step-text strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .outing-success .step-text p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .outing-success .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
            margin-bottom: 12px;
        }

        .outing-success .btn-whatsapp {
            color: #ffffff;
            background: #168b49;
        }

        .outing-success .btn-whatsapp:hover {
            background: #11763d;
            transform: translateY(-2px);
        }

        .outing-success .btn-whatsapp i {
            font-size: 21px;
        }

        .outing-success .btn-back {
            color: var(--gold);
            border: 1px solid rgba(226,201,151,.3);
            background: transparent;
        }

        .outing-success .btn-back:hover {
            background: rgba(226,201,151,.06);
        }

        .outing-success .payment-note {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
            margin: 20px 0;
        }

        .outing-success .payment-note i {
            margin-top: 4px;
        }

        .outing-success .success-footer {
            border-top: 1px solid var(--border);
            padding: 25px 15px;
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            letter-spacing: .5px;
        }

        @media (max-width: 550px) {
            .outing-success .success-container {
                margin: 30px auto;
            }

            .outing-success .reservation-card {
                padding: 20px;
                border-radius: 16px;
            }

            .outing-success .detail-grid {
                gap: 22px 12px;
            }

            .outing-success .detail-item {
                gap: 8px;
            }

            .outing-success .detail-value {
                font-size: 12px;
            }

            .outing-success .school-heading h2 {
                font-size: 20px;
            }

            .outing-success .price-value {
                font-size: 23px;
            }

            .outing-success .school-icon {
                width: 44px;
                height: 44px;
            }
        }
    
.outing-success { --gold:#e2c997; --text:#f8f4ed; --muted:#a89988; --card:#121212; --border:rgba(226,201,151,.16); --green:#9bc9a7; color:var(--text); padding:90px 16px 24px; background:#0a0a0a; }
.outing-success .btn-whatsapp { text-align:center; color:white; }
.outing-success .success-heading h1 { font-size:clamp(28px,4vw,38px); }
.outing-success .success-heading p { max-width:650px; font-size:14px; }
@media(max-width:700px){ .outing-success .detail-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:400px){ .outing-success .detail-grid { grid-template-columns:1fr; } }
/* FINALISASI UKURAN HALAMAN BERHASIL OUTING */

.outing-success .success-container {
    width: 100%;
    max-width: 720px;
    margin: 24px auto;
}

.outing-success .success-heading {
    margin-bottom: 18px;
}

.outing-success .success-heading h1 {
    font-size: clamp(24px, 3vw, 30px);
    margin-bottom: 10px;
}

.outing-success .success-heading p {
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 14px;
}

.outing-success .success-icon {
    width: 48px;
    height: 48px;
    font-size: 22px;
    margin-bottom: 14px;
}

.outing-success .reservation-card {
    padding: 20px;
    border-radius: 14px;
    margin-bottom: 16px;
}

.outing-success .school-heading h2 {
    font-size: 22px;
}

.outing-success .price-value {
    font-size: 24px;
}

.outing-success .action-btn {
    padding: 12px;
    font-size: 13px;
    margin-bottom: 10px;
}

@media (max-width: 550px) {
    .outing-success .reservation-card {
        padding: 16px;
    }

    .outing-success .school-heading h2 {
        font-size: 18px;
    }
}

@media (max-width: 768px) {
    .outing-success {
        padding-top: 80px;
    }
}

</style>
<div class="outing-success">
<main class="success-container">

    <section class="success-heading">

        <div class="success-icon" aria-hidden="true">
            {{ $siap || $refundBerhasil ? '✓' : '!' }}
        </div>

        <h1>{{ $judulHalaman }}</h1>

        <p>{{ $deskripsiHalaman }}</p>

    </section>

    <section class="reservation-card">

        <div class="card-eyebrow">
            Ringkasan Reservasi
        </div>

        <div class="school-heading">

            <div class="school-icon">
                <i class="fas fa-school"></i>
            </div>

            <div>

                <h2>
                    {{ $reservasi['nama_sekolah'] }}
                </h2>

                <p>
                    Jenjang {{ $reservasi['jenjang_sekolah'] }}
                </p>

            </div>

        </div>

        <hr class="card-divider">

        <div class="detail-grid">

            @foreach([
                [
                    'fa-user',
                    'Penanggung Jawab',
                    $reservasi['nama_pelanggan']
                ],
                [
                    'fa-phone',
                    'Nomor WhatsApp',
                    $reservasi['no_wa']
                ],
                [
                    'fa-calendar-days',
                    'Tanggal Kunjungan',
                    $reservasi['tanggal_kunjungan']
                ],
                [
                    'fa-users',
                    'Jumlah Peserta',
                    isset($reservasi['jumlah_peserta_rencana'])
                        ? $reservasi['jumlah_peserta_rencana'] . ' orang'
                        : '-'
                ],
                [
                    'fa-box-open',
                    'Paket Outing',
                    $reservasi['nama_paket']
                ],
                [
                    'fa-wallet',
                    'Skema Pembayaran',
                    $reservasi['skema_pembayaran']
                ],
            ] as $item)

                <div class="detail-item">

                    <i class="fas {{ $item[0] }}"></i>

                    <div>

                        <div class="detail-label">
                            {{ $item[1] }}
                        </div>

                        <div class="detail-value">
                            {{ $item[2] }}
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <hr class="card-divider">

        <div class="price-row">

            <div>

                <div class="price-label">
                    Total Tagihan
                </div>

                <div class="price-caption">
                    Harga per rombongan
                </div>

            </div>

            <div class="price-value">
                {{ $totalEstimasi }}
            </div>

        </div>

        <hr class="card-divider">
        <div class="price-row"><span>Total Dibayar</span><strong>{{ $dibayar }}</strong></div>
        <div class="price-row"><span>Sisa Pembayaran</span><strong>{{ $sisa }}</strong></div>
        <div class="price-row" style="margin-top:12px;">
            <span>Status Pembayaran</span>

            <strong style="color:{{ match ($statusBayar) {
                'Lunas', 'Refund Berhasil' => '#86efac',
                'Bayar Sebagian' => '#93c5fd',
                'Pembayaran Gagal' => '#fca5a5',
                default => '#facc15',
            } }};">
                {{ $statusBayar }}
            </strong>
        </div>

        <div class="price-row" style="margin-top:12px;">
            <span>Status Reservasi</span>

            <strong style="color:{{ match ($status) {
                'Terjadwal' => '#93c5fd',
                'Sudah Digunakan' => '#86efac',
                'Reservasi Dibatalkan' => '#fca5a5',
                default => '#facc15',
            } }};">
                {{ $status }}
            </strong>
        </div>
    </section>

    <a href="{{ $urlWa }}" target="_blank" rel="noopener noreferrer" class="action-btn btn-whatsapp">
        <span>
            {{ $siap && $status === 'Belum Terjadwal'
            ? 'Konfirmasi Jadwal via WhatsApp'
            : 'Hubungi Admin via WhatsApp' }}
        </span>
    </a>

    <a
        href="{{ route('public.paketbundling.index') }}"
        class="action-btn btn-back"
    >

        <i class="fas fa-arrow-left"></i>
        Kembali ke Katalog Paket Outing

    </a>

    <div class="payment-note">

        <i class="fas fa-circle-info"></i>

        <span>
            Pastikan menekan Kirim di WhatsApp agar Admin menerima detail reservasi.
        </span>

    </div>

</main>
</div>
@endsection
