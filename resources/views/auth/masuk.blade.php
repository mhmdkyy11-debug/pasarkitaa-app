@extends('layouts.app')
@section('judul', 'Masuk')

@section('isi')
<div class="bungkus">
    <div class="panel panel-sempit">
        <h1>Masuk</h1>
        <p class="redup">Belum punya akun? <a href="{{ route('daftar') }}" style="color:var(--biru);font-weight:600">Daftar dulu</a>.</p>

        <form method="post" action="{{ route('login') }}">
            @csrf
            <div class="baris-f">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" autofocus required>
                @error('username')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>
            <div class="baris-f">
                <label for="password">Kata sandi</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>
            <label class="cek"><input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini</label>
            <button type="submit" class="tbl tbl-utama tbl-blok">Masuk</button>
        </form>

        <p class="catatan">Akun contoh: <b>demo</b> / demo123 (pembeli), <b>admin</b> / admin123 (admin).</p>
    </div>
</div>
@endsection
