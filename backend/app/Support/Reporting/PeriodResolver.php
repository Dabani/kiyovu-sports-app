<?php

namespace App\Support\Reporting;

use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Requirement #7: every module's report screen must support daily, weekly,
 * monthly, quarterly, annual, and custom-period reports. Rather than every
 * controller reimplementing this, callers do:
 *
 *   [$from, $to] = PeriodResolver::resolve($request);
 *
 * Request params:
 *   period = daily|weekly|monthly|quarterly|annual|custom
 *   date        (for daily; default: today)
 *   week_start  (for weekly; default: start of this week)
 *   month       (for monthly, format YYYY-MM; default: this month)
 *   quarter     (for quarterly, format YYYY-Q1..Q4; default: this quarter)
 *   year        (for annual, format YYYY; default: this year)
 *   from, to    (for custom, format YYYY-MM-DD)
 */
class PeriodResolver
{
    /**
     * @return array{0: Carbon, 1: Carbon, 2: string} [start, end, label]
     */
    public static function resolve(Request $request): array
    {
        $period = $request->string('period', 'monthly')->toString();

        return match ($period) {
            'daily' => self::daily($request),
            'weekly' => self::weekly($request),
            'quarterly' => self::quarterly($request),
            'annual' => self::annual($request),
            'custom' => self::custom($request),
            default => self::monthly($request),
        };
    }

    private static function daily(Request $request): array
    {
        $date = $request->filled('date') ? Carbon::parse($request->string('date')) : now();
        return [$date->copy()->startOfDay(), $date->copy()->endOfDay(), 'Daily — '.$date->toDateString()];
    }

    private static function weekly(Request $request): array
    {
        $start = $request->filled('week_start')
            ? Carbon::parse($request->string('week_start'))->startOfWeek()
            : now()->startOfWeek();
        $end = $start->copy()->endOfWeek();
        return [$start, $end, 'Weekly — '.$start->toDateString().' to '.$end->toDateString()];
    }

    private static function monthly(Request $request): array
    {
        $month = $request->filled('month') ? Carbon::parse($request->string('month').'-01') : now();
        return [$month->copy()->startOfMonth(), $month->copy()->endOfMonth(), 'Monthly — '.$month->format('F Y')];
    }

    private static function quarterly(Request $request): array
    {
        if ($request->filled('quarter')) {
            [$year, $q] = explode('-Q', strtoupper($request->string('quarter')));
            $startMonth = ((int) $q - 1) * 3 + 1;
            $start = Carbon::create((int) $year, $startMonth, 1);
        } else {
            $start = now()->firstOfQuarter();
        }
        $end = $start->copy()->endOfQuarter();
        $quarterNumber = (int) ceil($start->month / 3);
        return [$start, $end, "Quarterly — Q{$quarterNumber} {$start->year}"];
    }

    private static function annual(Request $request): array
    {
        $year = $request->filled('year') ? (int) $request->string('year') : now()->year;
        $start = Carbon::create($year, 1, 1)->startOfYear();
        return [$start, $start->copy()->endOfYear(), "Annual — {$year}"];
    }

    private static function custom(Request $request): array
    {
        $from = Carbon::parse($request->string('from', now()->startOfMonth()->toDateString()))->startOfDay();
        $to = Carbon::parse($request->string('to', now()->toDateString()))->endOfDay();
        return [$from, $to, 'Custom — '.$from->toDateString().' to '.$to->toDateString()];
    }
}
