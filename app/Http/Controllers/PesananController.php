<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $r, PesananService $service)
    {
        $service->kedaluwarsa();

        $pesanan = $r->user()->pesanan()->with('detail')->latest('id')->paginate(8);

        return view('pesanan.index', compact('pesanan'));
    }

    public function show(Request $r, Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id === $r->user()->id, 404);
        $pesanan->load('detail');

        return view('pesanan.show', compact('pesanan'));
    }
}
