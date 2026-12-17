<?php

namespace App\Support;

/**
 * Русское склонение по числу: Plural::ru('место|места|мест', 21) → «место».
 */
final class Plural
{
    public static function ru(string $forms, int|float $number): string
    {
        $parts = explode('|', $forms);
        [$one, $few, $many] = array_pad($parts, 3, end($parts));

        $n = abs((int) $number);
        $mod10 = $n % 10;
        $mod100 = $n % 100;

        return match (true) {
            $mod10 === 1 && $mod100 !== 11 => $one,
            $mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14) => $few,
            default => $many,
        };
    }
}
