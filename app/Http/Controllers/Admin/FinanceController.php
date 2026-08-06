<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MonthlySalarySummary;
use App\Models\OperationalExpense;
use App\Models\RevenueEntry;
use App\Services\SalaryPeriodService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FinanceController extends Controller
{
    public function __construct(private SalaryPeriodService $periodService) {}

    // Revenue -------------------------------------------------------

    public function revenueIndex(Request $request)
    {
        $this->authorize('View Finance');
        $revenues      = RevenueEntry::with('recordedBy')->orderByDesc('date')->paginate(20);
        $recentPeriods = $this->periodService->getRecentPeriods(12);
        return view('admin.finance.revenue', compact('revenues', 'recentPeriods'));
    }

    public function revenueStore(Request $request)
    {
        $this->authorize('Create Finance');
        $data = $request->validate([
            'amount'        => 'required|numeric|min:0.01',
            'client_label'  => 'nullable|string|max:255',
            'date'          => 'required|date',
            'salary_period' => 'nullable|string',
            'notes'         => 'nullable|string|max:500',
        ]);
        $data['recorded_by'] = auth()->id();
        RevenueEntry::create($data);
        return back()->with('success', 'Revenue entry added.');
    }

    public function revenueUpdate(Request $request, RevenueEntry $revenue)
    {
        $this->authorize('Edit Finance');
        $data = $request->validate([
            'amount'        => 'required|numeric|min:0.01',
            'client_label'  => 'nullable|string|max:255',
            'date'          => 'required|date',
            'salary_period' => 'nullable|string',
            'notes'         => 'nullable|string|max:500',
        ]);
        $revenue->update($data);
        return back()->with('success', 'Revenue entry updated.');
    }

    public function revenueDestroy(RevenueEntry $revenue)
    {
        $this->authorize('Delete Finance');
        $revenue->delete();
        return response()->json(['success' => true, 'message' => 'Revenue entry deleted.']);
    }

    // Expenses -------------------------------------------------------

    public function expensesIndex(Request $request)
    {
        $this->authorize('View Finance');
        $expenses      = OperationalExpense::with('recordedBy')->orderByDesc('date')->paginate(20);
        $recentPeriods = $this->periodService->getRecentPeriods(12);
        $categories    = ['Rent', 'Transport', 'Utilities', 'Office Supplies', 'Miscellaneous'];
        return view('admin.finance.expenses', compact('expenses', 'recentPeriods', 'categories'));
    }

    public function expensesStore(Request $request)
    {
        $this->authorize('Create Finance');
        $data = $request->validate([
            'category'      => 'required|string|max:100',
            'amount'        => 'required|numeric|min:0.01',
            'date'          => 'required|date',
            'salary_period' => 'nullable|string',
            'notes'         => 'nullable|string|max:500',
        ]);
        $data['recorded_by'] = auth()->id();
        OperationalExpense::create($data);
        return back()->with('success', 'Expense entry added.');
    }

    public function expensesUpdate(Request $request, OperationalExpense $expense)
    {
        $this->authorize('Edit Finance');
        $data = $request->validate([
            'category'      => 'required|string|max:100',
            'amount'        => 'required|numeric|min:0.01',
            'date'          => 'required|date',
            'salary_period' => 'nullable|string',
            'notes'         => 'nullable|string|max:500',
        ]);
        $expense->update($data);
        return back()->with('success', 'Expense updated.');
    }

    public function expensesDestroy(OperationalExpense $expense)
    {
        $this->authorize('Delete Finance');
        $expense->delete();
        return response()->json(['success' => true, 'message' => 'Expense deleted.']);
    }

    // Profit & Loss --------------------------------------------------

    public function pl(Request $request)
    {
        $this->authorize('View Finance');

        $currentPeriod = $this->periodService->getPeriodForDate();
        $periodKey     = $request->period ?? $currentPeriod['key'];
        $recentPeriods = $this->periodService->getRecentPeriods(12);

        $period = null;
        foreach ($recentPeriods as $p) {
            if ($p['key'] === $periodKey) { $period = $p; break; }
        }
        $period ??= $currentPeriod;

        $totalRevenue       = (float) RevenueEntry::where('salary_period', $periodKey)->sum('amount');
        $totalSalaryExpenses= (float) MonthlySalarySummary::where('salary_period', $periodKey)->sum('gross_salary');
        $totalAdvances      = (float) MonthlySalarySummary::where('salary_period', $periodKey)->sum('total_advances');
        $otherExpenses      = (float) OperationalExpense::where('salary_period', $periodKey)->sum('amount');
        $totalExpenses      = $totalSalaryExpenses + $otherExpenses;
        $netProfitLoss      = $totalRevenue - $totalExpenses;

        return view('admin.finance.pl', compact(
            'periodKey', 'period', 'recentPeriods',
            'totalRevenue', 'totalSalaryExpenses', 'totalAdvances',
            'otherExpenses', 'totalExpenses', 'netProfitLoss'
        ));
    }
}
