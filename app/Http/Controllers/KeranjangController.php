<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index(Request $r)
    {
        $item = $r->user()->keranjang()->with('produk')->latest('id')->get();

        return view('keranjang.index', [
            'item' => $item,
            'total' => $item->sum(fn ($i) => $i->subtotal),
        ]);
    }

    public function tambah(Request $r, Produk $produk)
    {
        $qty = max(1, min(99, (int) $r->input('qty', 1)));

        if ($produk->stok < 1) {
            return back()->with('galat', "{$produk->nama} sedang habis.");
        }

        $baris = Keranjang::firstOrNew(['user_id' => $r->user()->id, 'produk_id' => $produk->id]);
        $baris->qty = min(($baris->qty ?? 0) + $qty, $produk->stok, 99);
        $baris->save();

        return back()->with('ok', "{$produk->nama} masuk ke keranjang.");
    }

    public function ubah(Request $r, Keranjang $keranjang)
    {
        abort_unless($keranjang->user_id === $r->user()->id, 404);

        $data = $r->validate(['qty' => ['required', 'integer', 'min:1', 'max:99']]);
        $keranjang->update(['qty' => min($data['qty'], max(1, $keranjang->produk->stok))]);

        return back();
    }

    public function hapus(Request $r, Keranjang $keranjang)
    {
        abort_unless($keranjang->user_id === $r->user()->id, 404);
        $keranjang->delete();

        return back()->with('ok', 'Barang dihapus dari keranjang.');
    }
}
