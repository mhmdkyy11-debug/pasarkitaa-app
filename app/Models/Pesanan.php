<?php

namespace App\Models;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPesanan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => StatusPesanan::class,
            'metode' => MetodePembayaran::class,
            'batas_bayar' => 'datetime',
            'dibayar_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'kode';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
