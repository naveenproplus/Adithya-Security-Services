<?php

namespace Database\Seeders;

use App\Models\EmployeeSalaryRate;
use App\Models\SecurityEmployee;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EmployeeSalaryRateSeeder extends Seeder
{
    public function run(): void
    {
        $employees = SecurityEmployee::query()->orderBy('id')->get();

        if ($employees->isEmpty()) {
            return;
        }

        $effectiveFrom = Carbon::now()->startOfMonth()->toDateString();

        foreach ($employees as $employee) {
            EmployeeSalaryRate::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'effective_from' => $effectiveFrom,
                ],
                [
                    'daily_salary' => $employee->daily_salary,
                    'extra_hour_rate' => $employee->extra_hour_rate,
                ]
            );
        }
    }
}
