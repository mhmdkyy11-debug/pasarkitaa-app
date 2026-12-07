@extends('layouts.app')
@section('judul', $produk->exists ? 'Ubah ' . $produk->nama : 'Tambah produk')

@section('isi')
@include('admin._nav')
<div class="bungkus" style="padding-bottom:48px">
    <form method="post" enctype="multipart/form-data" class="panel" style="max-width:720px"
          action="{{ $produk->exists ? route('admin.produk.update', $produk) : route('admin.produk.store') }}">
        @csrf
        @if($produk->exists) @method('PUT') @endif

        <h2 style="margin-bottom:16px">{{ $produk->exists ? 'Ubah produk' : 'Produk baru' }}</h2>

        <div class="baris-f">
            <label for="nama">Nama produk</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama', $produk->nama) }}" required>
            @error('nama')<div class="galat-teks">{{ $message }}</div>@enderror
        </div>

        <div class="baris-f">
            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">Pilih kategori</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}" @selected(old('kategori_id', $produk->kategori_id) == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            @error('kategori_id')<div class="galat-teks">{{ $message }}</div>@enderror
        </div>

        <div class="baris-f">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            @error('deskripsi')<div class="galat-teks">{{ $message }}</div>@enderror
        </div>

        <div class="dua" style="grid-template-columns:repeat(3,1fr)">
            <div class="baris-f">
                <label for="harga">Harga (Rp)</label>
                <input id="harga" type="number" name="harga" min="100" value="{{ old('harga', $produk->harga) }}" required>
                @error('harga')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>
            <div class="baris-f">
                <label for="diskon">Diskon (%)</label>
                <input id="diskon" type="number" name="diskon" min="0" max="90" value="{{ old('diskon', $produk->diskon) }}">
                @error('diskon')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>
            <div class="baris-f">
                <label for="stok">Stok</label>
                <input id="stok" type="number" name="stok" min="0" value="{{ old('stok', $produk->stok) }}">
                @error('stok')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="baris-f">
            <label for="foto">Foto produk <span class="redup" style="font-weight:400">(JPG, PNG, atau WebP, maks 2 MB)</span></label>
            @if($produk->foto_url)
                <div class="mini" style="width:96px;height:96px;margin-bottom:8px"><img src="{{ $produk->foto_url }}" alt="" style="width:96px;height:96px;object-fit:cover"></div>
            @endif
            <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
            @error('foto')<div class="galat-teks">{{ $message }}</div>@enderror
        </div>

        <div class="aksi" style="justify-content:flex-start">
            <button type="submit" class="tbl tbl-utama">Simpan</button>
            <a class="tbl tbl-garis" href="{{ route('admin.produk.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
