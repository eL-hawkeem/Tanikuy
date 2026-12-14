<?php

namespace App\Services;

use App\Enums\SalesTrendPeriod;
use App\Models\Transaction;
use Carbon\CarbonImmutable;

class SalesTrendService
{
    public function summarize(SalesTrendPeriod $period, ?string $startDate = null, ?string $endDate = null): array
    {
        $today = CarbonImmutable::today();

        [$start, $end, $unit] = match ($period) {
            SalesTrendPeriod::Day => [$today, $today, 'hour'],
            SalesTrendPeriod::Week => [$today->subDays(6), $today, 'day'],
            SalesTrendPeriod::Month => [$today->startOfMonth(), $today->endOfMonth(), 'day'],
            SalesTrendPeriod::Year => [$today->startOfYear(), $today->endOfYear(), 'month'],
            SalesTrendPeriod::Custom => $this->customRange($startDate, $endDate),
        };

        [$keyFormat, $labelFormat, $unitLabel] = match ($unit) {
            'hour' => ['Y-m-d H', 'H:i', 'per jam'],
            'day' => ['Y-m-d', 'd M', 'per hari'],
            'month' => ['Y-m', 'M Y', 'per bulan'],
            'year' => ['Y', 'Y', 'per tahun'],
        };

        $endExclusive = $end->startOfDay()->addDay();
        // Both supported databases can group the timestamp by its fixed-width date prefix.
        $keyLength = strlen($start->format($keyFormat));
        $bucketExpression = "SUBSTR(tanggal, 1, {$keyLength})";

        $totals = Transaction::completed()
            ->where('tanggal', '>=', $start)
            ->where('tanggal', '<', $endExclusive)
            ->selectRaw("{$bucketExpression} as bucket, SUM(total) as revenue")
            ->groupByRaw($bucketExpression)
            ->pluck('revenue', 'bucket');

        $labels = [];
        $sales = [];

        for ($bucket = $start->startOf($unit); $bucket < $endExclusive; $bucket = $bucket->add($unit, 1)) {
            $labels[] = $bucket->locale('id')->translatedFormat($labelFormat);
            $sales[] = (float) $totals->get($bucket->format($keyFormat), 0);
        }

        return [
            'labels' => $labels,
            'sales' => $sales,
            'unit_label' => $unitLabel,
            'start' => $start,
            'end' => $end,
        ];
    }

    private function customRange(string $startDate, string $endDate): array
    {
        $start = CarbonImmutable::parse($startDate)->startOfDay();
        $end = CarbonImmutable::parse($endDate)->startOfDay();
        $unit = match (true) {
            $end->greaterThanOrEqualTo($start->addYearsNoOverflow(2)) => 'year',
            $start->diffInDays($end) >= 62 => 'month',
            default => 'day',
        };

        return [$start, $end, $unit];
    }
}
