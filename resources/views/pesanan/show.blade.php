@extends('layouts.app')
@section('judul', 'Pesanan ' . $pesanan->kode)

@section('isi')
@php
    $urutan = [\App\Enums\StatusPesanan::Menunggu, \App\Enums\StatusPesanan::Diproses, \App\Enums\StatusPesanan::Dikirim, \App\Enums\StatusPesanan::Selesai];
    $posisi = array_search($pesanan->status, $urutan, true);
@endphp
<div class="bungkus">
    <nav class="jejak"><a href="{{ route('pesanan.index') }}">Pesanan saya</a> / <span>{{ $pesanan->kode }}</span></nav>
    <div class="judul-hasil" style="padding-top:12px">
        <h1>Pesanan {{ $pesanan->kode }}</h1>
        @include('partials.status', ['s' => $pesanan->status])
    </div>

    <div class="dua-kolom" style="padding-top:8px">
        <div>
            @if($pesanan->status === \App\Enums\StatusPesanan::Dibatalkan)
                <div class="notif galat" style="margin:0 0 16px">Pesanan ini dibatalkan. Stok barang sudah dikembalikan.</div>
            @else
                <ol class="langkah panel" style="padding:18px 10px">
                    @foreach($urutan as $n => $st)
                        <li class="{{ $n < $posisi ? 'lalu' : ($n === $posisi ? 'kini' : '') }}">{{ $st->value }}</li>
                    @endforeach
                </ol>
            @endif

            <div class="gulir">
                <table class="tabel">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="kanan">Subtotal</th></tr></thead>
                    <tbody>
                    @foreach($pesanan->detail as $d)
                        <tr>
                            <td>
                                @if($d->produk_id) <a href="{{ route('produk.show', $d->produk) }}">{{ $d->nama }}</a>
                                @else {{ $d->nama }} @endif
                            </td>
                            <td>@rp($d->harga)</td>
                            <td>{{ $d->qty }}</td>
                            <td class="kanan">@rp($d->subtotal)</td>
                        </tr>
                    @endforeach
                    <tr><td colspan="3" class="kanan"><strong>Total</strong></td><td class="kanan"><strong>@rp($pesanan->total)</strong></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="panel ringkas">
            <h2 style="margin-bottom:12px">Informasi</h2>
            <dl class="kv" style="grid-template-columns:100px 1fr">
                <dt>Tanggal</dt><dd>{{ $pesanan->created_at->translatedFormat('d F Y, H:i') }}</dd>
                <dt>Pembayaran</dt><dd>{{ $pesanan->metode->label() }}</dd>
                @if($pesanan->dibayar_at)<dt>Dibayar</dt><dd>{{ $pesanan->dibayar_at->translatedFormat('d F Y, H:i') }}</dd>@endif
                <dt>Penerima</dt><dd>{{ $pesanan->penerima }}<br>{{ $pesanan->telepon }}</dd>
                <dt>Alamat</dt><dd>{{ $pesanan->alamat }}</dd>
            </dl>
            @if($pesanan->status === \App\Enums\StatusPesanan::Menunggu)
                <a class="tbl tbl-utama tbl-blok" style="margin-top:16px" href="{{ route('bayar', $pesanan) }}">Bayar sekarang</a>
            @endif
            @if($pesanan->status->bisaDibatalkan())
                <form method="post" action="{{ route('pesanan.batal', $pesanan) }}" style="margin-top:10px" onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf <button class="tbl tbl-bahaya tbl-blok" type="submit">Batalkan pesanan</button>
                </form>
            @endif
        </aside>
    </div>
</div>
@endsection
