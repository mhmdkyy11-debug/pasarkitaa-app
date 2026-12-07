@extends('layouts.app')
@section('judul', 'Kelola pesanan')

@section('isi')
@include('admin._nav')
<div class="bungkus" style="padding-bottom:48px">
    <div class="toolbar">
        <form method="get" action="{{ route('admin.pesanan.index') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Kode atau nama penerima" aria-label="Cari pesanan">
            <select name="status" aria-label="Filter status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach($semuaStatus as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->value }}</option>@endforeach
            </select>
            <button class="tbl tbl-garis tbl-kecil" type="submit">Terapkan</button>
        </form>
    </div>

    <div class="gulir">
        <table class="tabel">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Pembeli</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($pesanan as $p)
                <tr>
                    <td><strong>{{ $p->kode }}</strong></td>
                    <td class="kecil">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td>{{ $p->penerima }}<div class="kecil redup">{{ $p->user->username }}</div></td>
                    <td>@rp($p->total)</td>
                    <td>@include('partials.status', ['s' => $p->status])</td>
                    <td class="kanan"><a class="tbl tbl-garis tbl-kecil" href="{{ route('admin.pesanan.show', $p) }}">Buka</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="redup">Tidak ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pesanan->links() }}
</div>
@endsection
