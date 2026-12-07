<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\PesananService;

class DashboardController extends Controller
{
    public function index(PesananService $service)
    {
        $service->kedaluwarsa();
        $terbayar = StatusPesanan::terbayar();

        $harian = collect(range(6, 0))->map(function ($i) use ($terbayar) {
            $hari = now()->subDays($i)->startOfDay();

            return [
                'tgl' => $hari,
                'total' => (int) Pesanan::whereIn('status', $terbayar)
                    ->whereBetween('created_at', [$hari, $hari->copy()->endOfDay()])->sum('total'),
            ];
        });

        return view('admin.dashboard', [
            'omzet' => (int) Pesanan::whereIn('status', $terbayar)->sum('total'),
            'perluDiproses' => Pesanan::where('status', StatusPesanan::Diproses->value)->count(),
            'menunggu' => Pesanan::where('status', StatusPesanan::Menunggu->value)->count(),
            'jumlahProduk' => Produk::count(),
            'harian' => $harian,
            'stokTipis' => Produk::where('stok', '<=', 5)->orderBy('stok')->take(6)->get(),
            'terbaru' => Pesanan::with('user')->latest('id')->take(6)->get(),
        ]);
    }
}
