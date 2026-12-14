<?php

namespace App\Enums;

enum SalesTrendPeriod: string
{
    case Day = 'day';
    case Week = 'week';
    case Month = 'month';
    case Year = 'year';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Day => 'Hari',
            self::Week => 'Minggu',
            self::Month => 'Bulan',
            self::Year => 'Tahun',
            self::Custom => 'Rentang tanggal',
        };
    }
}
