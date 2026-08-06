<?php

namespace App\Console\Commands;

use App\Models\SecurityEmployee;
use App\Services\SalaryCalculationService;
use App\Services\SalaryPeriodService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateMonthlySalaries extends Command
{
    protected $signature   = 'salary:generate-monthly-summaries {--period= : Salary period key e.g. 2026-07 (defaults to previous period)}';
    protected $description = 'Generate or regenerate monthly salary summaries for all active security employees.';

    public function __construct(
        private SalaryCalculationService $salaryService,
        private SalaryPeriodService $periodService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        // Default to the *previous* salary period (run at start of new period)
        if ($this->option('period')) {
            $periodKey = $this->option('period');
        } else {
            // Yesterday's period = the period that just ended
            $yesterday = Carbon::yesterday();
            $periodKey = $this->periodService->getPeriodKey($yesterday);
        }

        $this->info("Generating salary summaries for period: {$periodKey}");

        $employees = SecurityEmployee::where('is_active', true)->get();
        $success   = 0;
        $failed    = 0;

        foreach ($employees as $employee) {
            try {
                $this->salaryService->generateSummaryForEmployee($employee, $periodKey);
                $success++;
            } catch (\Exception $e) {
                $this->error("Employee #{$employee->id} ({$employee->name}): " . $e->getMessage());
                Log::error("[GenerateMonthlySalaries] Employee #{$employee->id}: " . $e->getMessage());
                $failed++;
            }
        }

        $this->info("Done. Summaries generated: {$success}. Failures: {$failed}.");
        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
