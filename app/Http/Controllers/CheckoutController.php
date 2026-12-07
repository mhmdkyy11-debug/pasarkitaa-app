<?php

namespace App\Http\Controllers;

use App\Enums\MetodePembayaran;
use App\Http\Requests\CheckoutRequest;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Services\PesananService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /** @return array{0: \Illuminate\Support\Collection, 1: bool} */
    private function ambil(Request $r): array
    {
        if ($r->filled('beli')) {
            $p = Produk::where('slug', $r->input('beli'))->firstOrFail();
            $qty = max(1, min(99, (int) $r->input('qty', 1)));

            return [collect([['produk' => $p, 'qty' => $qty]]), true];
        }

        $item = $r->user()->keranjang()->with('produk')->get()
            ->map(fn ($k) => ['produk' => $k->produk, 'qty' => $k->qty]);

        return [$item, false];
    }

    public function form(Request $r)
    {
        [$item, $langsung] = $this->ambil($r);

        if ($item->isEmpty()) {
            return redirect()->route('keranjang')->with('galat', 'Belum ada barang untuk di-checkout.');
        }

        return view('checkout.form', [
            'item' => $item,
            'langsung' => $langsung,
            'total' => $item->sum(fn ($i) => $i['produk']->harga_akhir * $i['qty']),
            'metode' => MetodePembayaran::cases(),
        ]);
    }

    public function simpan(CheckoutRequest $r, PesananService $service)
    {
        [$item, $langsung] = $this->ambil($r);

        if ($item->isEmpty()) {
            return redirect()->route('keranjang')->with('galat', 'Keranjang kosong.');
        }

        $baris = $item->mapWithKeys(fn ($i) => [$i['produk']->id => $i['qty']])->all();
        $pesanan = $service->buat($r->user(), $baris, $r->validated());

        if (! $langsung) {
            Keranjang::where('user_id', $r->user()->id)->delete();
        }

        if ($pesanan->metode->butuhPembayaranOnline()) {
            return redirect()->route('bayar', $pesanan);
        }

        return redirect()->route('pesanan.show', $pesanan)
            ->with('ok', 'Pesanan dibuat. Siapkan uang tunai saat kurir tiba.');
    }
}
