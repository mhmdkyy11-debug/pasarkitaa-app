@extends('layouts.app')
@section('judul', 'Pesanan saya')

@section('isi')
<div class="bungkus">
    <h1 style="padding:24px 0 16px">Pesanan saya</h1>

    @forelse($pesanan as $p)
        <article class="pesanan-kartu">
            <div class="pk-kepala">
                <div><strong>{{ $p->kode }}</strong> <span class="redup kecil">&nbsp;{{ $p->created_at->translatedFormat('d F Y, H:i') }}</span></div>
                @include('partials.status', ['s' => $p->status])
            </div>
            <div class="pk-isi">
                @foreach($p->detail as $d)
                    <div style="display:flex;justify-content:space-between;gap:12px;padding:3px 0">
                        <span>{{ $d->nama }} <span class="redup">x {{ $d->qty }}</span></span>
                        <span>@rp($d->subtotal)</span>
                    </div>
                @endforeach
            </div>
            <div class="pk-kaki">
                <div><span class="redup kecil">Total</span> <strong>@rp($p->total)</strong> <span class="redup kecil">&nbsp;{{ $p->metode->label() }}</span></div>
                <div class="aksi">
                    @if($p->status === \App\Enums\StatusPesanan::Menunggu)
                        <a class="tbl tbl-utama tbl-kecil" href="{{ route('bayar', $p) }}">Bayar sekarang</a>
                    @endif
                    <a class="tbl tbl-garis tbl-kecil" href="{{ route('pesanan.show', $p) }}">Detail</a>
                </div>
            </div>
        </article>
    @empty
        <div class="panel kosong">
            <p><strong>Belum ada pesanan.</strong></p>
            <a class="tbl tbl-utama" href="{{ route('beranda') }}">Mulai belanja</a>
        </div>
    @endforelse

    {{ $pesanan->links() }}
    <div style="height:40px"></div>
</div>
@endsection
