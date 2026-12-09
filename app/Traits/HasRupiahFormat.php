<?php

namespace App\Traits;

trait HasRupiahFormat
{
    public static function rupiah(int|float $amount): string
    {
        return 'Rp'.number_format((float) $amount, 0, ',', '.');
    }

    public static function percentage(int|float $part, int|float $whole): float
    {
        return $whole <= 0 ? 0.0 : round(($part / $whole) * 100, 2);
    }
}
