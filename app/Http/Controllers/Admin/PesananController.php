<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function __construct(private PesananService $service)
    {
    }

    public function index(Request $r)
    {
        $this->service->kedaluwarsa();

        $pesanan = Pesanan::with('user')
            ->when($r->filled('status'), fn ($q) => $q->where('status', $r->query('status')))
            ->when($r->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('kode', 'like', '%' . $r->query('q') . '%')
                ->orWhere('penerima', 'like', '%' . $r->query('q') . '%')))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pesanan.index', ['pesanan' => $pesanan, 'semuaStatus' => StatusPesanan::cases()]);
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['detail', 'user']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function lanjut(Pesanan $pesanan)
    {
        $ok = $this->service->majukan($pesanan);

        return back()->with($ok ? 'ok' : 'galat', $ok ? 'Status pesanan diperbarui.' : 'Status tidak bisa dimajukan.');
    }

    public function batal(Pesanan $pesanan)
    {
        $ok = $this->service->batalkan($pesanan);

        return back()->with($ok ? 'ok' : 'galat', $ok ? 'Pesanan dibatalkan dan stok dikembalikan.' : 'Pesanan ini tidak bisa dibatalkan.');
    }
}
