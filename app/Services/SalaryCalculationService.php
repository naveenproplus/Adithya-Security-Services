<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\MonthlySalarySummary;
use App\Models\SalaryLedger;
use App\Models\SecurityEmployee;
use Carbon\Carbon;

class SalaryCalculationService
{
    public function __construct(private SalaryPeriodService $periodService) {}

    /**
     * Called whenever an attendance record is created or updated.
     * Present → upsert a salary_ledger credit (daily_salary × shift units);
     * Absent → delete the credit if it exists.
     */
    public function onAttendanceChanged(Attendance $attendance): void
    {
        $employee = $attendance->employee;
        $date     = Carbon::parse($attendance->date);
        $dateStr  = $date->toDateString();
        $period   = $this->periodService->getPeriodForDate($date);

        if ($attendance->status === 'present') {
            $rate = $employee->getEffectiveRate($date);
            $dailySalary = $rate ? (float) $rate->daily_salary : (float) $employee->daily_salary;
            $units = $attendance->shiftUnits();

            SalaryLedger::updateOrCreate(
                ['employee_id' => $attendance->employee_id, 'date' => $dateStr, 'type' => 'attendance'],
                [
                    'amount'            => round($dailySalary * $units, 2),
                    'rate_snapshot'     => $dailySalary,
                    'quantity_snapshot' => $units,
                    'salary_period'     => $period['key'],
                ]
            );
        } else {
            // Absent — remove any existing attendance credit
            SalaryLedger::where('employee_id', $attendance->employee_id)
                ->whereDate('date', $dateStr)
                ->where('type', 'attendance')
                ->delete();
        }
    }

    /**
     * Generate (or regenerate) the monthly salary summary for a specific employee and period.
     * Safe to call multiple times — uses updateOrCreate.
     * present_days is the sum of shift units (day/night = 1, both = 2).
     */
    public function generateSummaryForEmployee(SecurityEmployee $employee, string $periodKey): MonthlySalarySummary
    {
        $period = $this->periodService->getPeriodForDate(
            Carbon::createFromFormat('Y-m', $periodKey)->startOfMonth()
        );

        $presentDays = (float) Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$period['start'], $period['end']])
            ->where('status', 'present')
            ->get()
            ->sum(fn (Attendance $a) => $a->shiftUnits());

        $absentDays = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$period['start'], $period['end']])
            ->where('status', 'absent')->count();

        $grossSalary = (float) SalaryLedger::where('employee_id', $employee->id)
            ->where('salary_period', $periodKey)
            ->sum('amount');

        $totalAdvances   = (float) $employee->advances()->where('salary_period', $periodKey)->sum('amount');
        $totalDeductions = (float) $employee->deductions()->where('salary_period', $periodKey)->sum('amount');
        $netPayable      = max(0, $grossSalary - $totalAdvances - $totalDeductions);

        $start = Carbon::parse($period['start']);
        $end   = Carbon::parse($period['end']);
        $totalWorkingDays = $start->diffInDays($end) + 1;

        return MonthlySalarySummary::updateOrCreate(
            ['employee_id' => $employee->id, 'salary_period' => $periodKey],
            [
                'period_start'       => $period['start'],
                'period_end'         => $period['end'],
                'total_working_days' => $totalWorkingDays,
                'present_days'       => $presentDays,
                'absent_days'        => $absentDays,
                'gross_salary'       => $grossSalary,
                'total_advances'     => $totalAdvances,
                'total_deductions'   => $totalDeductions,
                'net_payable'        => $netPayable,
            ]
        );
    }
}
