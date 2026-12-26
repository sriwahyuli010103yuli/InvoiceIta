<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case BelumLunas = 'BELUM_LUNAS';
    case Lunas = 'LUNAS';

    public function label(): string
    {
        return match ($this) {
            self::BelumLunas => 'BELUM LUNAS',
            self::Lunas => 'LUNAS',
        };
    }

    public function isPaid(): bool
    {
        return $this === self::Lunas;
    }
}
