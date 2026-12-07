@extends('layouts.app')
@section('judul', request('q') ? 'Cari: ' . request('q') : 'Belanja')

@section('isi')
<div class="bungkus katalog">
    <aside class="saring">
        <form method="get" action="{{ route('beranda') }}">
            @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
            @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif

            <h2>Kategori</h2>
            <ul class="daftar-kat">
                <li><a href="{{ route('beranda', request()->except('kategori', 'page')) }}" class="{{ request('kategori') ? '' : 'on' }}">Semua <span>{{ $total }}</span></a></li>
                @foreach($kategori as $k)
                    <li><a href="{{ route('beranda', array_merge(request()->except('page'), ['kategori' => $k->slug])) }}" class="{{ request('kategori') === $k->slug ? 'on' : '' }}">{{ $k->nama }} <span>{{ $k->produk_count }}</span></a></li>
                @endforeach
            </ul>

            <h2>Urutkan</h2>
            <select name="urut" aria-label="Urutkan">
                @foreach(['' => 'Terlaris', 'terbaru' => 'Terbaru', 'termurah' => 'Harga terendah', 'termahal' => 'Harga tertinggi'] as $v => $t)
                    <option value="{{ $v }}" @selected(request('urut', '') === $v)>{{ $t }}</option>
                @endforeach
            </select>

            <h2>Rentang harga (Rp)</h2>
            <div class="dua">
                <input type="number" name="min" min="0" placeholder="Minimum" value="{{ request('min') }}" aria-label="Harga minimum">
                <input type="number" name="maks" min="0" placeholder="Maksimum" value="{{ request('maks') }}" aria-label="Harga maksimum">
            </div>

            <label class="cek"><input type="checkbox" name="diskon" value="1" @checked(request()->boolean('diskon'))> Hanya yang diskon</label>
            <button type="submit" class="tbl tbl-garis tbl-blok">Terapkan</button>

            @if(request()->hasAny(['q', 'kategori', 'urut', 'min', 'maks', 'diskon']))
                <a class="reset" href="{{ route('beranda') }}">Hapus semua filter</a>
            @endif
        </form>
    </aside>

    <section>
        <div class="judul-hasil">
            <h1>
                @if(request('q')) Hasil untuk "{{ request('q') }}"
                @elseif(request('kategori')) {{ optional($kategori->firstWhere('slug', request('kategori')))->nama ?? 'Produk' }}
                @else Produk terlaris @endif
            </h1>
            <span class="redup kecil">{{ $produk->total() }} produk ditemukan</span>
        </div>

        @if($produk->count())
            <div class="grid">
                @foreach($produk as $p) @include('partials.kartu', ['p' => $p]) @endforeach
            </div>
            {{ $produk->links() }}
        @else
            <div class="kosong panel">
                <p><strong>Tidak ada produk yang cocok.</strong></p>
                <p>Coba kata kunci lain atau longgarkan filter harga.</p>
                <a class="tbl tbl-garis" href="{{ route('beranda') }}">Lihat semua produk</a>
            </div>
        @endif
    </section>
</div>
@endsection
