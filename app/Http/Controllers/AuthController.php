<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function formMasuk()
    {
        return view('auth.masuk');
    }

    public function masuk(Request $r)
    {
        $data = $r->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $ok = Auth::attempt(
            ['username' => Str::lower(trim($data['username'])), 'password' => $data['password']],
            $r->boolean('ingat')
        );

        if (! $ok) {
            return back()->withErrors(['username' => 'Username atau kata sandi salah.'])->onlyInput('username');
        }

        $r->session()->regenerate();

        return redirect()->intended(route('beranda'));
    }

    public function formDaftar()
    {
        return view('auth.daftar');
    }

    public function daftar(Request $r)
    {
        $r->merge(['username' => Str::lower(trim((string) $r->input('username')))]);

        $data = $r->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create($data + ['role' => 'user']);
        Auth::login($user);
        $r->session()->regenerate();

        return redirect()->route('beranda')->with('ok', "Akun dibuat. Selamat datang, {$user->namaDepan()}.");
    }

    public function keluar(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
