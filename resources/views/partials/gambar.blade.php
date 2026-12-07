<div class="gambar t{{ $p->id % 6 }}">
    @if($p->foto_url)
        <img src="{{ $p->foto_url }}" alt="{{ $p->nama }}" loading="lazy">
    @else
        <span aria-hidden="true">{{ $p->inisial }}</span>
    @endif
    @if(empty($polos))
        @if($p->diskon)<em class="tag-diskon" style="font-style:normal">-{{ $p->diskon }}%</em>@endif
        @if($p->stok < 1)<b class="tag-habis">Stok habis</b>@endif
    @endif
</div>
