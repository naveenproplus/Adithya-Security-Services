<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MonthlySalarySummary;
use App\Models\SecurityEmployee;
use App\Services\SalaryCalculationService;
use App\Services\SalaryPeriodService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SalaryController extends Controller
{
    public function __construct(
        private SalaryCalculationService $salaryService,
        private SalaryPeriodService $periodService,
    ) {}

    public function summaries(Request $request)
    {
        $this->authorize('View Salary');

        $currentPeriod = $this->periodService->getPeriodForDate();
        $periodKey     = $request->period ?? $currentPeriod['key'];
        $recentPeriods = $this->periodService->getRecentPeriods(12);

        $summaries = MonthlySalarySummary::where('salary_period', $periodKey)
            ->with('employee.agent')
            ->get();

        // Employees not yet having a summary for this period
        $missing = SecurityEmployee::where('is_active', true)
            ->whereNotIn('id', $summaries->pluck('employee_id'))
            ->count();

        return view('admin.salary.summaries', compact('summaries', 'periodKey', 'recentPeriods', 'missing'));
    }

    public function generate(Request $request)
    {
        $this->authorize('Edit Salary');
        $request->validate(['period' => 'required|string']);

        $employees = SecurityEmployee::where('is_active', true)->get();
        $generated = 0;
        foreach ($employees as $employee) {
            try {
                $this->salaryService->generateSummaryForEmployee($employee, $request->period);
                $generated++;
            } catch (\Exception $e) {
                Log::error('[SalaryController@generate] Employee ' . $employee->id . ': ' . $e->getMessage());
            }
        }

        return back()->with('success', "Generated salary summaries for {$generated} employees.");
    }

    public function finalize(Request $request, MonthlySalarySummary $summary)
    {
        $this->authorize('Edit Salary');
        $summary->update(['is_finalized' => true]);
        return response()->json(['success' => true, 'message' => 'Salary summary finalized.']);
    }
}
