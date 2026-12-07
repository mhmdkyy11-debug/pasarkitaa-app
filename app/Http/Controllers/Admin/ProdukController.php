<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdukRequest;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $r)
    {
        $produk = Produk::with('kategori')
            ->when($r->filled('q'), fn ($q) => $q->where('nama', 'like', '%' . $r->query('q') . '%'))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('admin.produk.form', [
            'produk' => new Produk(['diskon' => 0, 'stok' => 0]),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(ProdukRequest $r)
    {
        $data = $r->safe()->except('foto');
        if ($r->hasFile('foto')) {
            $data['foto'] = $r->file('foto')->store('produk', 'public');
        }

        $produk = Produk::create($data);

        return redirect()->route('admin.produk.index')->with('ok', "{$produk->nama} ditambahkan.");
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.form', [
            'produk' => $produk,
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(ProdukRequest $r, Produk $produk)
    {
        $data = $r->safe()->except('foto');
        if ($r->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $r->file('foto')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('ok', "{$produk->nama} diperbarui.");
    }

    public function destroy(Produk $produk)
    {
        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('ok', 'Produk dihapus.');
    }
}
