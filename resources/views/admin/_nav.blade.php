<div class="bungkus">
    <h1 style="padding-top:24px">Panel admin</h1>
    <nav class="sub-nav" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">Ringkasan</a>
        <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'on' : '' }}">Produk</a>
        <a href="{{ route('admin.pesanan.index') }}" class="{{ request()->routeIs('admin.pesanan.*') ? 'on' : '' }}">Pesanan</a>
    </nav>
</div>
