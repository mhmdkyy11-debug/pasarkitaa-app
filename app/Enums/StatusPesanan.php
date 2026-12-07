<?php

namespace App\Enums;

enum StatusPesanan: string
{
    case Menunggu = 'Menunggu Pembayaran';
    case Diproses = 'Diproses';
    case Dikirim = 'Dikirim';
    case Selesai = 'Selesai';
    case Dibatalkan = 'Dibatalkan';

    public function css(): string
    {
        return match ($this) {
            self::Menunggu => 's-tunggu',
            self::Diproses => 's-proses',
            self::Dikirim => 's-kirim',
            self::Selesai => 's-selesai',
            self::Dibatalkan => 's-batal',
        };
    }

    public function berikutnya(): ?self
    {
        return match ($this) {
            self::Menunggu => self::Diproses,
            self::Diproses => self::Dikirim,
            self::Dikirim => self::Selesai,
            default => null,
        };
    }

    public function aksiLabel(): ?string
    {
        return match ($this) {
            self::Menunggu => 'Konfirmasi pembayaran',
            self::Diproses => 'Tandai dikirim',
            self::Dikirim => 'Tandai selesai',
            default => null,
        };
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this, [self::Menunggu, self::Diproses], true);
    }

    /** Status yang dihitung sebagai penjualan. */
    public static function terbayar(): array
    {
        return [self::Diproses->value, self::Dikirim->value, self::Selesai->value];
    }
}