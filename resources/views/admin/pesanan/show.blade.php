@extends('layouts.app')
@section('judul', 'Pesanan ' . $pesanan->kode)

@section('isi')
@include('admin._nav')
<div class="bungkus" style="padding-bottom:48px">
    <div class="judul-hasil">
        <h2>{{ $pesanan->kode }}</h2>
        @include('partials.status', ['s' => $pesanan->status])
    </div>

    <div class="dua-kolom" style="padding-top:0">
        <div class="gulir">
            <table class="tabel">
                <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="kanan">Subtotal</th></tr></thead>
                <tbody>
                @foreach($pesanan->detail as $d)
                    <tr><td>{{ $d->nama }}</td><td>@rp($d->harga)</td><td>{{ $d->qty }}</td><td class="kanan">@rp($d->subtotal)</td></tr>
                @endforeach
                <tr><td colspan="3" class="kanan"><strong>Total</strong></td><td class="kanan"><strong>@rp($pesanan->total)</strong></td></tr>
                </tbody>
            </table>
        </div>

        <aside class="panel">
            <dl class="kv" style="grid-template-columns:100px 1fr">
                <dt>Akun</dt><dd>{{ $pesanan->user->nama }} ({{ $pesanan->user->username }})</dd>
                <dt>Penerima</dt><dd>{{ $pesanan->penerima }}<br>{{ $pesanan->telepon }}</dd>
                <dt>Alamat</dt><dd>{{ $pesanan->alamat }}</dd>
                <dt>Pembayaran</dt><dd>{{ $pesanan->metode->label() }}@if($pesanan->kode_bayar)<br><span class="kecil redup">{{ $pesanan->kode_bayar }}</span>@endif</dd>
                <dt>Dibuat</dt><dd>{{ $pesanan->created_at->translatedFormat('d F Y, H:i') }}</dd>
                @if($pesanan->dibayar_at)<dt>Dibayar</dt><dd>{{ $pesanan->dibayar_at->translatedFormat('d F Y, H:i') }}</dd>@endif
            </dl>

            <div style="margin-top:18px;display:grid;gap:10px">
                @if($pesanan->status->aksiLabel())
                    <form method="post" action="{{ route('admin.pesanan.lanjut', $pesanan) }}">
                        @csrf <button class="tbl tbl-utama tbl-blok" type="submit">{{ $pesanan->status->aksiLabel() }}</button>
                    </form>
                @endif
                @if($pesanan->status->bisaDibatalkan())
                    <form method="post" action="{{ route('admin.pesanan.batal', $pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini dan kembalikan stok?')">
                        @csrf <button class="tbl tbl-bahaya tbl-blok" type="submit">Batalkan pesanan</button>
                    </form>
                @endif
                <a class="tbl tbl-garis tbl-blok" href="{{ route('admin.pesanan.index') }}">Kembali ke daftar</a>
            </div>
        </aside>
    </div>
</div>
@endsection
