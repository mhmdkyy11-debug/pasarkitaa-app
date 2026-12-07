<?php

namespace App\Enums;

enum MetodePembayaran: string
{
    case Bca = 'bca';
    case Mandiri = 'mandiri';
    case Bni = 'bni';
    case Qris = 'qris';
    case Cod = 'cod';

    public function label(): string
    {
        return match ($this) {
            self::Bca => 'BCA Virtual Account',
            self::Mandiri => 'Mandiri Virtual Account',
            self::Bni => 'BNI Virtual Account',
            self::Qris => 'QRIS',
            self::Cod => 'Bayar di tempat (COD)',
        };
    }

    public function keterangan(): string
    {
        return match ($this) {
            self::Bca => 'ATM, m-banking, atau internet banking BCA',
            self::Mandiri => 'Livin by Mandiri, ATM, atau internet banking',
            self::Bni => 'BNI Mobile Banking, ATM, atau internet banking',
            self::Qris => 'GoPay, OVO, Dana, ShopeePay, dan dompet digital lain',
            self::Cod => 'Bayar tunai ke kurir saat barang sampai',
        };
    }

    public function prefix(): string
    {
        return match ($this) {
            self::Bca => '8801',
            self::Mandiri => '8902',
            self::Bni => '9883',
            default => '',
        };
    }

    public function butuhPembayaranOnline(): bool
    {
        return $this !== self::Cod;
    }

    public function buatKode(): ?string
    {
        return match (true) {
            $this === self::Cod => null,
            $this === self::Qris => 'QR' . strtoupper(bin2hex(random_bytes(5))),
            default => $this->prefix() . str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT),
        };
    }
}