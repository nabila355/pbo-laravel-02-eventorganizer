<?php

namespace App\Support;

final class CurrencyFormatter
{
    // Method static: bisa dipanggil tanpa membuat objek
    public static function rupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
