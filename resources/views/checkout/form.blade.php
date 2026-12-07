@extends('layouts.app')
@section('judul', 'Checkout')

@section('isi')
<div class="bungkus">
    <h1 style="padding-top:24px">Checkout</h1>

    <form method="post" action="{{ route('checkout.simpan') }}" class="dua-kolom">
        @csrf
        <div>
            @error('stok')<div class="notif galat" style="margin:0 0 16px">{{ $message }}</div>@enderror

            <div class="panel">
                <h2 style="margin-bottom:14px">Alamat pengiriman</h2>
                <div class="dua">
                    <div class="baris-f">
                        <label for="penerima">Nama penerima</label>
                        <input id="penerima" type="text" name="penerima" value="{{ old('penerima', auth()->user()->nama) }}" required>
                        @error('penerima')<div class="galat-teks">{{ $message }}</div>@enderror
                    </div>
                    <div class="baris-f">
                        <label for="telepon">Nomor telepon</label>
                        <input id="telepon" type="text" name="telepon" value="{{ old('telepon') }}" inputmode="tel" placeholder="08xxxxxxxxxx" required>
                        @error('telepon')<div class="galat-teks">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="baris-f" style="margin-bottom:0">
                    <label for="alamat">Alamat lengkap</label>
                    <textarea id="alamat" name="alamat" placeholder="Jalan, nomor, RT/RW, kelurahan, kecamatan, kota, kode pos" required>{{ old('alamat') }}</textarea>
                    @error('alamat')<div class="galat-teks">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="panel jarak">
                <h2 style="margin-bottom:14px">Metode pembayaran</h2>
                <div class="metode">
                    @foreach($metode as $m)
                        <label>
                            <input type="radio" name="metode" value="{{ $m->value }}" @checked(old('metode', 'bca') === $m->value) required>
                            <span>{{ $m->label() }}<small>{{ $m->keterangan() }}</small></span>
                        </label>
                    @endforeach
                </div>
                @error('metode')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>

            <div class="panel jarak gulir">
                <h2 style="margin-bottom:10px">Barang yang dibeli</h2>
                @foreach($item as $i)
                    <div class="sel-produk" style="padding:8px 0">
                        <div class="mini">@include('partials.gambar', ['p' => $i['produk'], 'polos' => true])</div>
                        <div style="flex:1"><strong>{{ $i['produk']->nama }}</strong><div class="meta">@rp($i['produk']->harga_akhir)</div></div>
                        @if($langsung)
                            <input type="hidden" name="beli" value="{{ $i['produk']->slug }}">
                            <input type="number" name="qty" id="qty-langsung" value="{{ old('qty', $i['qty']) }}" min="1" max="{{ min(99, max(1, $i['produk']->stok)) }}"
                                   data-harga="{{ $i['produk']->harga_akhir }}" style="width:76px" aria-label="Jumlah">
                        @else
                            <span>x {{ $i['qty'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <aside class="panel ringkas">
            <h2>Ringkasan</h2>
            <dl>
                <div><dt>Jumlah barang</dt><dd id="r-jumlah">{{ $item->sum('qty') }}</dd></div>
                <div class="jumlah"><dt>Total bayar</dt><dd id="r-total">@rp($total)</dd></div>
            </dl>
            <button type="submit" class="tbl tbl-utama tbl-blok">Buat pesanan</button>
            <p class="catatan">Pembayaran online berlaku 24 jam. Setelah itu pesanan dibatalkan otomatis dan stok dikembalikan.</p>
        </aside>
    </form>
</div>

@if($langsung)
<script>
(function () {
    var q = document.getElementById('qty-langsung');
    if (!q) return;
    function rp(n) { return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
    q.addEventListener('input', function () {
        var n = Math.max(1, parseInt(q.value, 10) || 1);
        document.getElementById('r-jumlah').textContent = n;
        document.getElementById('r-total').textContent = rp(n * parseInt(q.dataset.harga, 10));
    });
})();
</script>
@endif
@endsection
