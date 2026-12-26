<?php

namespace App\Services;

use Carbon\CarbonInterface;

class InvoiceFormattingService
{
    /** @var array<int, string> */
    private const array FULL_MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /** @var array<int, string> */
    private const array SHORT_MONTHS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    public static function dateLong(CarbonInterface $date): string
    {
        $month = self::FULL_MONTHS[$date->month] ?? $date->format('F');

        return $date->day.' '.$month.' '.$date->year;
    }

    public static function dateShort(CarbonInterface $date): string
    {
        $month = self::SHORT_MONTHS[$date->month] ?? $date->format('M');

        return $date->format('d').' '.$month.' '.$date->year;
    }

    public static function number(int|float $value): string
    {
        $floatValue = (float) $value;

        if (abs($floatValue - round($floatValue)) < 0.005) {
            return number_format((int) round($floatValue), 0, ',', '.');
        }

        return number_format($floatValue, 2, ',', '.');
    }

    public static function rupiah(int|float $value): string
    {
        return 'Rp '.self::number($value);
    }

    public static function percent(float $rate): string
    {
        $formatted = rtrim(rtrim(number_format($rate, 2, ',', ''), '0'), ',');

        return $formatted.'%';
    }
}
