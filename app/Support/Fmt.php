<?php

namespace App\Support;

class Fmt
{
    public static function peso($n): string
    {
        $n = (float) $n;

        return '₱' . number_format($n, floor($n) == $n ? 0 : 2);
    }

    public static function label(?string $value): string
    {
        $value = trim((string) $value);
        return $value === '' ? '—' : ucwords(str_replace('_', ' ', strtolower($value)));
    }

    public static function key(?string $label): string
    {
        return strtolower(str_replace(' ', '_', trim((string) $label)));
    }
}
