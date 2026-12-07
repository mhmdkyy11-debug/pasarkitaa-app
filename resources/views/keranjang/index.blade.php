@extends('layouts.app')
@section('judul', 'Keranjang')

@section('isi')
<div class="bungkus">
    <h1 style="padding-top:24px">Keranjang belanja</h1>

    @if($item->isEmpty())
        <div class="panel kosong jarak">
            <p><strong>Keranjang Anda masih kosong.</strong></p>
            <a class="tbl tbl-utama" href="{{ route('beranda') }}">Mulai belanja</a>
        </div>
    @else
    <div class="dua-kolom">
        <div class="gulir">
            <table class="tabel">
                <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="kanan">Subtotal</th><th></th></tr></thead>
                <tbody>
                @foreach($item as $i)
                    <tr>
                        <td>
                            <div class="sel-produk">
                                <div class="mini">@include('partials.gambar', ['p' => $i->produk, 'polos' => true])</div>
                                <div>
                                    <a href="{{ route('produk.show', $i->produk) }}"><strong>{{ $i->produk->nama }}</strong></a>
                                    @if($i->produk->stok < $i->qty)<div class="galat-teks">Stok tinggal {{ $i->produk->stok }}</div>@endif
                                </div>
                            </div>
                        </td>
                        <td>@rp($i->produk->harga_akhir)</td>
                        <td>
                            <form method="post" action="{{ route('keranjang.ubah', $i) }}" class="ubah-qty">
                                @csrf @method('PATCH')
                                <input type="number" name="qty" value="{{ $i->qty }}" min="1" max="{{ min(99, max(1, $i->produk->stok)) }}" aria-label="Jumlah {{ $i->produk->nama }}" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td class="kanan"><strong>@rp($i->subtotal)</strong></td>
                        <td>
                            <form method="post" action="{{ route('keranjang.hapus', $i) }}">
                                @csrf @method('DELETE')
                                <button class="tautan kecil" style="color:var(--merah)" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <aside class="panel ringkas">
            <h2>Ringkasan</h2>
            <dl>
                <div><dt>Jumlah barang</dt><dd>{{ $item->sum('qty') }}</dd></div>
                <div class="jumlah"><dt>Total</dt><dd>@rp($total)</dd></div>
            </dl>
            <a href="{{ route('checkout') }}" class="tbl tbl-utama tbl-blok">Lanjut ke checkout</a>
            <a href="{{ route('beranda') }}" class="reset">Tambah barang lain</a>
        </aside>
    </div>
    @endif
</div>
@endsection
