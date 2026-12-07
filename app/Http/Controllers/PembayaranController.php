<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function __construct(private PesananService $service)
    {
    }

    private function milik(Request $r, Pesanan $p): void
    {
        abort_unless($p->user_id === $r->user()->id, 404);
    }

    public function show(Request $r, Pesanan $pesanan)
    {
        $this->milik($r, $pesanan);
        $this->service->kedaluwarsa();
        $pesanan->refresh()->load('detail');

        if ($pesanan->status !== StatusPesanan::Menunggu) {
            return redirect()->route('pesanan.show', $pesanan);
        }

        return view('pembayaran.show', compact('pesanan'));
    }

    public function konfirmasi(Request $r, Pesanan $pesanan)
    {
        $this->milik($r, $pesanan);
        $this->service->kedaluwarsa();
        $pesanan->refresh();

        if ($pesanan->status !== StatusPesanan::Menunggu) {
            return redirect()->route('pesanan.show', $pesanan)->with('galat', 'Pesanan ini sudah tidak menunggu pembayaran.');
        }

        // Simulasi: pada produksi, status diubah oleh webhook payment gateway.
        $this->service->majukan($pesanan);

        return redirect()->route('pesanan.show', $pesanan)->with('ok', 'Pembayaran diterima. Pesanan sedang diproses.');
    }

    public function batal(Request $r, Pesanan $pesanan)
    {
        $this->milik($r, $pesanan);

        $ok = $this->service->batalkan($pesanan);

        return redirect()->route('pesanan.index')->with(
            $ok ? 'ok' : 'galat',
            $ok ? 'Pesanan dibatalkan.' : 'Pesanan ini tidak bisa dibatalkan lagi.'
        );
    }
}
