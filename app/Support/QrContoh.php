<?php

namespace App\Support;

/** Pola mirip QR untuk simulasi pembayaran. Bukan QR yang bisa dipindai. */
class QrContoh
{
    public static function svg(string $bibit, int $n = 25, int $px = 8): string
    {
        $ukuran = $n * $px;
        $sel = '';
        $mata = fn (int $x, int $y) => ($x < 7 && $y < 7) || ($x >= $n - 7 && $y < 7) || ($x < 7 && $y >= $n - 7);

        for ($y = 0; $y < $n; $y++) {
            for ($x = 0; $x < $n; $x++) {
                if ($mata($x, $y)) {
                    $lx = $x >= $n - 7 ? $x - ($n - 7) : $x;
                    $ly = $y >= $n - 7 ? $y - ($n - 7) : $y;
                    $isi = $lx === 0 || $lx === 6 || $ly === 0 || $ly === 6 || ($lx >= 2 && $lx <= 4 && $ly >= 2 && $ly <= 4);
                } else {
                    $isi = (crc32($bibit . ':' . $x . ':' . $y) & 3) !== 0;
                }
                if ($isi) {
                    $sel .= '<rect x="' . ($x * $px) . '" y="' . ($y * $px) . '" width="' . $px . '" height="' . $px . '"/>';
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $ukuran . ' ' . $ukuran
            . '" role="img" aria-label="Contoh kode QRIS" fill="#1b1f3b">' . $sel . '</svg>';
    }
}