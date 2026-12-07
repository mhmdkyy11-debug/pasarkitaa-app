<article class="kartu">
    <a href="{{ route('produk.show', $p) }}" aria-label="{{ $p->nama }}">@include('partials.gambar', ['p' => $p])</a>
    <div class="kartu-isi">
        <h3><a href="{{ route('produk.show', $p) }}">{{ $p->nama }}</a></h3>
        <div class="harga">@rp($p->harga_akhir) @if($p->diskon)<s>@rp($p->harga)</s>@endif</div>
        <div class="meta">{{ number_format($p->rating, 1, ',', '.') }} / 5 &nbsp;|&nbsp; terjual {{ number_format($p->terjual, 0, ',', '.') }}</div>
    </div>
</article>
