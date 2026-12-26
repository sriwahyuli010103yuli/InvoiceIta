<?php

namespace App\Services;

class TerbilangService
{
    /** @var array<int, string> */
    private const array WORDS = [
        '',
        'satu',
        'dua',
        'tiga',
        'empat',
        'lima',
        'enam',
        'tujuh',
        'delapan',
        'sembilan',
        'sepuluh',
        'sebelas',
    ];

    /**
     * Convert an integer rupiah amount into Indonesian currency wording.
     */
    public static function rupiah(int|float $amount): string
    {
        $value = (int) round(abs($amount));

        if ($value === 0) {
            return 'Nol rupiah';
        }

        $prefix = $amount < 0 ? 'Minus ' : '';
        $words = trim(self::convert($value));

        return $prefix.ucfirst($words).' rupiah';
    }

    private static function convert(int $number): string
    {
        if ($number < 12) {
            return self::WORDS[$number];
        }

        if ($number < 20) {
            return self::convert($number - 10).' belas';
        }

        if ($number < 100) {
            return trim(self::convert(intdiv($number, 10)).' puluh '.self::convert($number % 10));
        }

        if ($number < 200) {
            return trim('seratus '.self::convert($number - 100));
        }

        if ($number < 1000) {
            return trim(self::convert(intdiv($number, 100)).' ratus '.self::convert($number % 100));
        }

        if ($number < 2000) {
            return trim('seribu '.self::convert($number - 1000));
        }

        if ($number < 1_000_000) {
            return trim(self::convert(intdiv($number, 1000)).' ribu '.self::convert($number % 1000));
        }

        if ($number < 1_000_000_000) {
            return trim(self::convert(intdiv($number, 1_000_000)).' juta '.self::convert($number % 1_000_000));
        }

        if ($number < 1_000_000_000_000) {
            return trim(self::convert(intdiv($number, 1_000_000_000)).' miliar '.self::convert($number % 1_000_000_000));
        }

        return trim(self::convert(intdiv($number, 1_000_000_000_000)).' triliun '.self::convert($number % 1_000_000_000_000));
    }
}
