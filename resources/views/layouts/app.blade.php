<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('judul')@yield('judul') - PasarKita @else PasarKita @endif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="kepala">
    <div class="bungkus kepala-isi">
        <a href="{{ route('beranda') }}" class="merk"><i class="tanda"></i>PasarKita</a>
        <form class="cari" action="{{ route('beranda') }}" method="get" role="search">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk" aria-label="Cari produk">
            <button type="submit">Cari</button>
        </form>
        <nav class="menu" aria-label="Menu utama">
            <a href="{{ route('keranjang') }}">Keranjang @if($jumlahKeranjang)<span class="lencana">{{ $jumlahKeranjang }}</span>@endif</a>
            @auth
                <a href="{{ route('pesanan.index') }}">Pesanan</a>
                @if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
                <form method="post" action="{{ route('logout') }}">@csrf
                    <button class="tautan" type="submit">Keluar ({{ auth()->user()->namaDepan() }})</button>
                </form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('daftar') }}" class="tbl tbl-utama tbl-kecil">Daftar</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @if(session('ok') || session('galat'))
        <div class="bungkus">
            @foreach(['ok', 'galat'] as $k)
                @if(session($k))<div class="notif {{ $k }}" role="status">{{ session($k) }}</div>@endif
            @endforeach
        </div>
    @endif
    @yield('isi')
</main>

<footer>
    <div class="bungkus">PasarKita. Proyek latihan marketplace dengan Laravel. Pembayaran di sini hanya simulasi.</div>
</footer>
</body>
</html>
