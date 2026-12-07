<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Produk extends Model
{
    protected $table = 'produk';

    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Produk $p) {
            $dasar = Str::slug($p->nama) ?: 'produk';
            $slug = $dasar;
            $i = 2;
            while (static::where('slug', $slug)->exists()) {
                $slug = $dasar . '-' . $i++;
            }
            $p->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    protected function hargaAkhir(): Attribute
    {
        return Attribute::get(fn () => (int) round($this->harga * (100 - $this->diskon) / 100));
    }

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->foto ? asset('storage/' . $this->foto) : null);
    }

    protected function inisial(): Attribute
    {
        return Attribute::get(fn () => Str::of($this->nama)->explode(' ')->filter()->take(2)
            ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode(''));
    }
}
