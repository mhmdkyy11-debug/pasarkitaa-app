<?php

namespace App\Services;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PesananService
{
    /**
     * @param  array<int,int>  $baris  [produk_id => qty]
     * @param  array{penerima:string,telepon:string,alamat:string,metode:string}  $data
     */
    public function buat(User $user, array $baris, array $data): Pesanan
    {
        $metode = MetodePembayaran::from($data['metode']);

        return DB::transaction(function () use ($user, $baris, $data, $metode) {
            $produk = Produk::whereIn('id', array_keys($baris))->lockForUpdate()->get()->keyBy('id');

            $total = 0;
            foreach ($baris as $id => $qty) {
                $p = $produk[$id] ?? null;
                if (! $p) {
                    throw ValidationException::withMessages(['stok' => 'Ada produk yang sudah tidak tersedia.']);
                }
                if ($p->stok < $qty) {
                    $sisa = $p->stok > 0 ? "tinggal {$p->stok}" : 'habis';
                    throw ValidationException::withMessages(['stok' => "Stok {$p->nama} {$sisa}."]);
                }
                $total += $p->harga_akhir * $qty;
            }

            $pesanan = Pesanan::create([
                'kode' => 'PK' . now()->format('ymd') . strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'total' => $total,
                'status' => $metode->butuhPembayaranOnline() ? StatusPesanan::Menunggu : StatusPesanan::Diproses,
                'metode' => $metode,
                'kode_bayar' => $metode->buatKode(),
                'penerima' => $data['penerima'],
                'telepon' => $data['telepon'],
                'alamat' => $data['alamat'],
                'batas_bayar' => $metode->butuhPembayaranOnline() ? now()->addHours(24) : null,
            ]);

            foreach ($baris as $id => $qty) {
                $p = $produk[$id];
                $pesanan->detail()->create([
                    'produk_id' => $p->id,
                    'nama' => $p->nama,
                    'harga' => $p->harga_akhir,
                    'qty' => $qty,
                ]);
                $p->decrement('stok', $qty);
            }

            return $pesanan;
        });
    }

    /** Majukan status satu langkah (Menunggu -> Diproses -> Dikirim -> Selesai). */
    public function majukan(Pesanan $pesanan): bool
    {
        return DB::transaction(function () use ($pesanan) {
            $pesanan = Pesanan::whereKey($pesanan->id)->lockForUpdate()->first();
            $next = $pesanan->status->berikutnya();
            if (! $next) {
                return false;
            }

            $pesanan->status = $next;
            if ($next === StatusPesanan::Diproses && ! $pesanan->dibayar_at) {
                $pesanan->dibayar_at = now();
            }
            $pesanan->save();

            if ($next === StatusPesanan::Selesai) {
                foreach ($pesanan->detail as $d) {
                    if ($d->produk_id) {
                        Produk::whereKey($d->produk_id)->increment('terjual', $d->qty);
                    }
                }
            }

            return true;
        });
    }

    /** Batalkan pesanan dan kembalikan stok. */
    public function batalkan(Pesanan $pesanan): bool
    {
        return DB::transaction(function () use ($pesanan) {
            $pesanan = Pesanan::whereKey($pesanan->id)->lockForUpdate()->first();
            if (! $pesanan->status->bisaDibatalkan()) {
                return false;
            }

            foreach ($pesanan->detail as $d) {
                if ($d->produk_id) {
                    Produk::whereKey($d->produk_id)->increment('stok', $d->qty);
                }
            }
            $pesanan->update(['status' => StatusPesanan::Dibatalkan]);

            return true;
        });
    }

    /** Batalkan semua pesanan yang melewati batas bayar. Mengembalikan jumlahnya. */
    public function kedaluwarsa(): int
    {
        $jumlah = 0;
        Pesanan::where('status', StatusPesanan::Menunggu->value)
            ->where('batas_bayar', '<', now())
            ->get()
            ->each(function (Pesanan $p) use (&$jumlah) {
                if ($this->batalkan($p)) {
                    $jumlah++;
                }
            });

        return $jumlah;
    }
}
