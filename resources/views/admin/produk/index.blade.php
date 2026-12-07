@extends('layouts.app')
@section('judul', 'Kelola produk')

@section('isi')
@include('admin._nav')
<div class="bungkus" style="padding-bottom:48px">
    <div class="toolbar">
        <form method="get" action="{{ route('admin.produk.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk" aria-label="Cari produk">
            <button class="tbl tbl-garis tbl-kecil" type="submit">Cari</button>
        </form>
        <a class="tbl tbl-utama" href="{{ route('admin.produk.create') }}">Tambah produk</a>
    </div>

    <div class="gulir">
        <table class="tabel">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Diskon</th><th>Stok</th><th>Terjual</th><th></th></tr></thead>
            <tbody>
            @forelse($produk as $p)
                <tr>
                    <td><div class="sel-produk"><div class="mini">@include('partials.gambar', ['p' => $p, 'polos' => true])</div><strong>{{ $p->nama }}</strong></div></td>
                    <td>{{ $p->kategori->nama }}</td>
                    <td>@rp($p->harga)</td>
                    <td>{{ $p->diskon ? $p->diskon . '%' : '-' }}</td>
                    <td class="{{ $p->stok <= 5 ? 'stok-rendah' : '' }}">{{ $p->stok }}</td>
                    <td>{{ number_format($p->terjual, 0, ',', '.') }}</td>
                    <td>
                        <div class="aksi">
                            <a class="tbl tbl-garis tbl-kecil" href="{{ route('admin.produk.edit', $p) }}">Ubah</a>
                            <form method="post" action="{{ route('admin.produk.destroy', $p) }}" onsubmit="return confirm('Hapus {{ addslashes($p->nama) }}?')">
                                @csrf @method('DELETE')
                                <button class="tbl tbl-bahaya tbl-kecil" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="redup">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $produk->links() }}
</div>
@endsection
