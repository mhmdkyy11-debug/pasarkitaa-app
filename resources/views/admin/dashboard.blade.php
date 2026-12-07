@extends('layouts.app')
@section('judul', 'Admin')

@section('isi')
@include('admin._nav')
@php $maks = max(1, $harian->max('total')); @endphp
<div class="bungkus" style="padding-bottom:48px">
    <div class="stat">
        <div><span class="redup kecil">Omzet (pesanan terbayar)</span><b>@rp($omzet)</b></div>
        <div><span class="redup kecil">Perlu diproses</span><b>{{ $perluDiproses }}</b></div>
        <div><span class="redup kecil">Menunggu pembayaran</span><b>{{ $menunggu }}</b></div>
        <div><span class="redup kecil">Jumlah produk</span><b>{{ $jumlahProduk }}</b></div>
    </div>

    <div class="dua-admin">
        <div class="panel">
            <h2>Omzet 7 hari terakhir</h2>
            <div class="grafik" role="img" aria-label="Grafik omzet harian">
                @foreach($harian as $h)
                    <div title="@rp($h['total'])">
                        <i style="height:{{ round($h['total'] / $maks * 100) }}%"></i>
                        <span style="margin-top:6px">{{ $h['tgl']->translatedFormat('D') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="panel">
            <h2 style="margin-bottom:8px">Stok menipis</h2>
            @forelse($stokTipis as $p)
                <div style="display:flex;justify-content:space-between;padding:5px 0;gap:10px">
                    <a href="{{ route('admin.produk.edit', $p) }}">{{ $p->nama }}</a>
                    <span class="{{ $p->stok == 0 ? 'stok-rendah' : '' }}">{{ $p->stok }}</span>
                </div>
            @empty
                <p class="redup">Semua stok aman.</p>
            @endforelse
        </div>
    </div>

    <div class="judul-hasil"><h2>Pesanan terbaru</h2><a class="kecil" style="color:var(--biru)" href="{{ route('admin.pesanan.index') }}">Lihat semua</a></div>
    <div class="gulir">
        <table class="tabel">
            <thead><tr><th>Kode</th><th>Pembeli</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($terbaru as $p)
                <tr>
                    <td>{{ $p->kode }}</td><td>{{ $p->user->nama }}</td><td>@rp($p->total)</td>
                    <td>@include('partials.status', ['s' => $p->status])</td>
                    <td class="kanan"><a class="tbl tbl-garis tbl-kecil" href="{{ route('admin.pesanan.show', $p) }}">Buka</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="redup">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
