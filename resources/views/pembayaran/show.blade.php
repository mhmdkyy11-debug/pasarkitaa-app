@extends('layouts.app')
@section('judul', 'Pembayaran ' . $pesanan->kode)

@section('isi')
<div class="bungkus">
    <div class="panel bayar">
        <div class="redup kecil">Pesanan {{ $pesanan->kode }}</div>
        <h1>Selesaikan pembayaran</h1>
        <div class="total">@rp($pesanan->total)</div>
        <p class="kecil">Bayar sebelum <strong>{{ $pesanan->batas_bayar->translatedFormat('l, d F Y, H:i') }}</strong>
            (<span class="hitung" id="hitung" data-batas="{{ $pesanan->batas_bayar->toIso8601String() }}">sisa waktu dihitung...</span>)</p>

        <h2 style="margin-top:22px">{{ $pesanan->metode->label() }}</h2>

        @if($pesanan->metode === \App\Enums\MetodePembayaran::Qris)
            <div class="qr">{!! \App\Support\QrContoh::svg($pesanan->kode) !!}</div>
            <p class="kecil redup" style="text-align:center">Kode referensi: {{ $pesanan->kode_bayar }}</p>
            <ol class="kecil" style="padding-left:18px">
                <li>Buka aplikasi dompet digital atau m-banking.</li>
                <li>Pilih menu bayar dengan QRIS, lalu pindai kode di atas.</li>
                <li>Periksa nominal, lalu konfirmasi pembayaran.</li>
            </ol>
        @else
            <p class="kecil redup" style="margin:6px 0 0">Nomor virtual account</p>
            <div class="kode-bayar">{{ $pesanan->kode_bayar }}</div>
            <ol class="kecil" style="padding-left:18px">
                <li>Pilih menu transfer ke virtual account di {{ $pesanan->metode->keterangan() }}.</li>
                <li>Masukkan nomor di atas, nominal terisi otomatis.</li>
                <li>Periksa nama penerima, lalu selesaikan pembayaran.</li>
            </ol>
        @endif

        <form method="post" action="{{ route('bayar.konfirmasi', $pesanan) }}" class="jarak">
            @csrf
            <button type="submit" class="tbl tbl-utama tbl-blok">Saya sudah bayar</button>
        </form>
        <form method="post" action="{{ route('pesanan.batal', $pesanan) }}" style="margin-top:10px"
              onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf
            <button type="submit" class="tbl tbl-bahaya tbl-blok">Batalkan pesanan</button>
        </form>

        <p class="catatan">Ini simulasi. Tombol "Saya sudah bayar" langsung menandai pesanan terbayar. Pada toko sungguhan, status diubah otomatis oleh payment gateway lewat webhook.</p>
    </div>
</div>

<script>
(function () {
    var el = document.getElementById('hitung');
    var batas = new Date(el.dataset.batas).getTime();
    function tik() {
        var s = Math.floor((batas - Date.now()) / 1000);
        if (s <= 0) { el.textContent = 'waktu habis'; return; }
        var j = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), d = s % 60;
        el.textContent = 'sisa ' + j + ' jam ' + m + ' menit ' + d + ' detik';
        setTimeout(tik, 1000);
    }
    tik();
})();
</script>
@endsection
