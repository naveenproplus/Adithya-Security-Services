<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\MonthlySalarySummary;
use App\Models\OvertimeEntry;
use App\Models\SalaryLedger;
use App\Models\SecurityEmployee;
use Carbon\Carbon;

class SalaryCalculationService
{
    public function __construct(private SalaryPeriodService $periodService) {}

    /**
     * Called whenever an attendance record is created or updated.
     * Present → upsert a salary_ledger credit; Absent → delete the credit if it exists.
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
     * Called whenever an overtime entry is created or updated.
     * Validates that attendance is Present before creating the credit.
     *
     * @throws \InvalidArgumentException if attendance is not Present for the date.
     */
    public function onOvertimeChanged(OvertimeEntry $entry): void
    {
        $entryDate = $entry->date instanceof \Carbon\Carbon
            ? $entry->date->toDateString()
            : Carbon::parse($entry->date)->toDateString();

        $presentCheck = Attendance::where('employee_id', $entry->employee_id)
            ->whereDate('date', $entryDate)
            ->where('status', 'present')
            ->exists();

        if (! $presentCheck) {
            throw new \InvalidArgumentException('Overtime can only be logged on days the employee is marked Present.');
        }

        $employee = $entry->employee;
        $date     = Carbon::parse($entry->date);
        $period   = $this->periodService->getPeriodForDate($date);
        $rate     = $employee->getEffectiveRate($date);
        $hourRate = $rate ? (float)$rate->extra_hour_rate : (float)$employee->extra_hour_rate;
        $hours    = (float)$entry->hours;

        SalaryLedger::updateOrCreate(
            ['employee_id' => $entry->employee_id, 'date' => $entry->date, 'type' => 'overtime'],
            [
                'amount'            => round($hours * $hourRate, 2),
                'rate_snapshot'     => $hourRate,
                'quantity_snapshot' => $hours,
                'salary_period'     => $period['key'],
            ]
        );
    }

    /**
     * Generate (or regenerate) the monthly salary summary for a specific employee and period.
     * Safe to call multiple times — uses updateOrCreate.
     */
    public function generateSummaryForEmployee(SecurityEmployee $employee, string $periodKey): MonthlySalarySummary
    {
        $period = $this->periodService->getPeriodForDate(
            Carbon::createFromFormat('Y-m', $periodKey)->startOfMonth()
        );

        $presentDays  = (float) Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$period['start'], $period['end']])
            ->where('status', 'present')
            ->get()
            ->sum(fn (Attendance $a) => $a->shiftUnits());

        $absentDays   = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$period['start'], $period['end']])
            ->where('status', 'absent')->count();

        $extraHours   = (float) OvertimeEntry::where('employee_id', $employee->id)
            ->whereBetween('date', [$period['start'], $period['end']])
            ->sum('hours');

        $grossSalary  = (float) SalaryLedger::where('employee_id', $employee->id)
            ->where('salary_period', $periodKey)
            ->sum('amount');

        $totalAdvances   = (float) $employee->advances()->where('salary_period', $periodKey)->sum('amount');
        $totalDeductions = (float) $employee->deductions()->where('salary_period', $periodKey)->sum('amount');
        $netPayable      = max(0, $grossSalary - $totalAdvances - $totalDeductions);

        // Calendar days in this period that are applicable (period_start to period_end inclusive)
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
                'total_extra_hours'  => $extraHours,
                'gross_salary'       => $grossSalary,
                'total_advances'     => $totalAdvances,
                'total_deductions'   => $totalDeductions,
                'net_payable'        => $netPayable,
            ]
        );
    }
}
