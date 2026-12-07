<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $r)
    {
        $harga = 'harga * (100 - diskon) / 100';

        $query = Produk::with('kategori')
            ->when($r->filled('q'), fn ($q) => $q->where('nama', 'like', '%' . $r->query('q') . '%'))
            ->when($r->filled('kategori'), fn ($q) => $q->whereHas('kategori', fn ($k) => $k->where('slug', $r->query('kategori'))))
            ->when($r->filled('min'), fn ($q) => $q->whereRaw("$harga >= ?", [(int) $r->query('min')]))
            ->when($r->filled('maks'), fn ($q) => $q->whereRaw("$harga <= ?", [(int) $r->query('maks')]))
            ->when($r->boolean('diskon'), fn ($q) => $q->where('diskon', '>', 0));

        switch ($r->query('urut')) {
            case 'termurah':
                $query->orderByRaw("$harga asc");
                break;
            case 'termahal':
                $query->orderByRaw("$harga desc");
                break;
            case 'terbaru':
                $query->latest('id');
                break;
            default:
                $query->orderByDesc('terjual')->orderBy('id');
        }

        return view('katalog.index', [
            'produk' => $query->paginate(12)->withQueryString(),
            'kategori' => Kategori::withCount('produk')->orderBy('nama')->get(),
            'total' => Produk::count(),
        ]);
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori');

        $serupa = Produk::where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->orderByDesc('terjual')
            ->take(4)
            ->get();

        return view('katalog.show', compact('produk', 'serupa'));
    }
}
