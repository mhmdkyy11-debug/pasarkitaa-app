@extends('layouts.app')
@section('judul', 'Daftar')

@section('isi')
<div class="bungkus">
    <div class="panel panel-sempit">
        <h1>Buat akun</h1>
        <p class="redup">Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--biru);font-weight:600">Masuk</a>.</p>

        <form method="post" action="{{ route('daftar') }}">
            @csrf
            <div class="baris-f">
                <label for="nama">Nama lengkap</label>
                <input id="nama" type="text" name="nama" value="{{ old('nama') }}" autocomplete="name" autofocus required>
                @error('nama')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>
            <div class="baris-f">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required>
                @error('username')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>
            <div class="baris-f">
                <label for="password">Kata sandi</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required>
                @error('password')<div class="galat-teks">{{ $message }}</div>@enderror
            </div>
            <div class="baris-f">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>
            <button type="submit" class="tbl tbl-utama tbl-blok">Daftar</button>
        </form>
    </div>
</div>
@endsection
