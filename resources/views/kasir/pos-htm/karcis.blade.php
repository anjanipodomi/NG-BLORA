<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Karcis HTM</title>
<style>
* {
    box-sizing:border-box
}
body {
    margin:0;
    background:#eee;
    color:#000;
    font:12px Arial,sans-serif
}
.toolbar {
    text-align:center;
    padding:16px
}
.toolbar button {
    padding:12px 24px;
    cursor:pointer
}
.ticket {
    width:48mm;
    margin:12px auto;
    padding:2mm 1mm;
    background:white;
    text-align:center;
    overflow-wrap:anywhere;
    break-inside:avoid;
    page-break-inside:avoid;
    border-bottom:1px dashed #000
}
h1 {
    font-size:15px;
    margin:4px 0
}
h2 {
    font-size:14px;
    margin:8px 0
}
p {
    margin:4px 0
}
.price {
    font-size:20px;
    font-weight:bold
}
.code {
    font-size:10px
}
hr {
    border:0;
    border-top:1px dashed #000
}
@page {
    margin:0
}
@media print {
    body {
    background:#fff;
    width:48mm
}
.toolbar {
    display:none
}
.ticket {
    margin:0;
    padding:2mm 1mm 4mm;
    break-inside:avoid;
    page-break-inside:avoid
}

}

</style>
</head>
<body>
@php
    $jumlah = (int) $pesanan->details->sum('qty');
    $nomor = 0;
@endphp
<div class="toolbar">
<button onclick="window.print()">Cetak {{ $jumlah }} Karcis</button>
<p>Pilih printer thermal 58 mm, skala 100%, tanpa header/footer. Potong pada garis putus-putus.</p>
</div>
@foreach($pesanan->details as $detail)
    @for($i=0;$i<(int)$detail->qty;$i++)
        @php $nomor++; @endphp
<section class="ticket">
<h1>NOYO GIMBAL VIEW</h1>
<p>Desa Wisata • Blora</p>
<hr>
<h2>KARCIS MASUK</h2>
<p>{{ $detail->tiketWahana?->nama_wahana ?? 'HTM' }}</p>
<p class="price">Rp {{ number_format($detail->harga,0,',','.') }}</p>
<p>Berlaku untuk 1 orang</p>
<p>{{ $pesanan->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
<p>{{ $pesanan->metode_pembayaran }} — LUNAS</p>
<hr>
<p class="code">{{ $pesanan->kode_pesanan }}-{{ str_pad((string)$nomor,3,'0',STR_PAD_LEFT) }}</p>
<p>Karcis {{ $nomor }} / {{ $jumlah }}</p>
<p>Terima kasih</p>
</section>
    @endfor
@endforeach
</body>
</html>