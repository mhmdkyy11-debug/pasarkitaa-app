@extends('layouts.app')
@section('judul', $produk->nama)

@section('isi')
<div class="bungkus">
    <nav class="jejak" aria-label="Jejak">
        <a href="{{ route('beranda') }}">Beranda</a> /
        <a href="{{ route('beranda', ['kategori' => $produk->kategori->slug]) }}">{{ $produk->kategori->nama }}</a> /
        <span>{{ $produk->nama }}</span>
    </nav>

    <div class="detail">
        @include('partials.gambar', ['p' => $produk])

        <div>
            <h1>{{ $produk->nama }}</h1>
            <div class="meta">{{ number_format($produk->rating, 1, ',', '.') }} / 5 &nbsp;|&nbsp; terjual {{ number_format($produk->terjual, 0, ',', '.') }}</div>

            <div class="harga-besar">@rp($produk->harga_akhir) @if($produk->diskon)<s>@rp($produk->harga)</s>@endif</div>
            @if($produk->diskon)<div class="kecil" style="color:var(--merah);font-weight:600">Hemat @rp($produk->harga - $produk->harga_akhir) ({{ $produk->diskon }}%)</div>@endif

            <p class="jarak kecil {{ $produk->stok > 0 && $produk->stok <= 5 ? 'stok-rendah' : 'redup' }}">
                @if($produk->stok < 1) Stok habis
                @elseif($produk->stok <= 5) Tinggal {{ $produk->stok }} lagi
                @else Stok tersedia: {{ $produk->stok }} @endif
            </p>

            @if($produk->stok > 0)
                <form method="post" action="{{ route('keranjang.tambah', $produk) }}" class="beli">
                    @csrf
                    <div class="jml">
                        <label for="qty">Jumlah</label>
                        <input id="qty" type="number" name="qty" value="1" min="1" max="{{ min(99, $produk->stok) }}">
                    </div>
                    <button type="submit" class="tbl tbl-garis">Masukkan keranjang</button>
                    <a class="tbl tbl-utama" href="{{ route('checkout', ['beli' => $produk->slug]) }}"
                       onclick="this.href=this.href.split('&qty=')[0]+'&qty='+document.getElementById('qty').value">Beli sekarang</a>
                </form>
            @else
                <div class="beli"><button class="tbl tbl-garis" disabled>Stok habis</button></div>
            @endif

            <h2>Deskripsi</h2>
            <p class="deskripsi jarak">{{ $produk->deskripsi ?: 'Penjual belum menambahkan deskripsi.' }}</p>
        </div>
    </div>

    @if($serupa->count())
        <h2 style="margin-bottom:14px">Produk serupa</h2>
        <div class="grid" style="margin-bottom:48px">
            @foreach($serupa as $p) @include('partials.kartu', ['p' => $p]) @endforeach
        </div>
    @endif
</div>
@endsection
