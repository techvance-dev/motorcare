<?php

namespace App\Core;

class Validator
{
    public static function str(array $in, string $key): string
    {
        $v = $in[$key] ?? '';

        return is_string($v) ? trim($v) : '';
    }

    /** Bilangan bulat >= 0 dari string; null jika tidak valid. */
    public static function nonNegInt(string $v): ?int
    {
        $v = str_replace(['.', ' '], '', $v);
        if ($v === '' || !ctype_digit($v) || strlen($v) > 9) {
            return null;
        }

        return (int) $v;
    }

    /** Tanggal Y-m-d valid dan tidak di masa depan. */
    public static function pastDate(string $v): ?string
    {
        $d = \DateTime::createFromFormat('Y-m-d', $v);
        if (!$d || $d->format('Y-m-d') !== $v) {
            return null;
        }
        if ($v > date('Y-m-d')) {
            return null;
        }

        return $v;
    }

    public static function validDate(string $v): ?string
    {
        $d = \DateTime::createFromFormat('Y-m-d', $v);

        return ($d && $d->format('Y-m-d') === $v) ? $v : null;
    }
}
