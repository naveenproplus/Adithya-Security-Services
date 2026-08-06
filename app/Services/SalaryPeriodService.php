<?php

namespace App\Services;

use App\Models\Setting;
use Carbon\Carbon;

class SalaryPeriodService
{
    /**
     * Given any date (defaults to today), return the salary period it falls in.
     *
     * With start_day = 26:
     *   Jan 1  → period: "2025-12-26 to 2026-01-25", key: "2025-12"
     *   Jan 26 → period: "2026-01-26 to 2026-02-25", key: "2026-01"
     *
     * With start_day = 1 (calendar month):
     *   Any day in July → period: "2026-07-01 to 2026-07-31", key: "2026-07"
     */
    public function getPeriodForDate(?Carbon $date = null): array
    {
        $date = $date ?? Carbon::today();
        $startDay = Setting::getSalaryMonthStartDay();

        if ($startDay === 1) {
            $periodStart = $date->copy()->startOfMonth();
            $periodEnd   = $date->copy()->endOfMonth();
            $key         = $periodStart->format('Y-m');
        } else {
            // If today is on or after start_day, period starts this month on start_day
            if ($date->day >= $startDay) {
                $periodStart = $date->copy()->day($startDay);
            } else {
                $periodStart = $date->copy()->subMonthNoOverflow()->day($startDay);
            }
            $periodEnd = $periodStart->copy()->addMonthNoOverflow()->day($startDay - 1);
            $key       = $periodStart->format('Y-m');
        }

        return [
            'key'   => $key,
            'start' => $periodStart->toDateString(),
            'end'   => $periodEnd->toDateString(),
            'label' => $periodStart->format('d M Y') . ' — ' . $periodEnd->format('d M Y'),
        ];
    }

    /**
     * Return an array of salary periods for the past N months (for report dropdowns).
     */
    public function getRecentPeriods(int $count = 12): array
    {
        $periods = [];
        $date = Carbon::today();

        for ($i = 0; $i < $count; $i++) {
            $periods[] = $this->getPeriodForDate($date);
            $date->subMonthNoOverflow();
        }

        return $periods;
    }

    /**
     * Get the period key string for a given date (convenience wrapper).
     */
    public function getPeriodKey(?Carbon $date = null): string
    {
        return $this->getPeriodForDate($date)['key'];
    }
}
