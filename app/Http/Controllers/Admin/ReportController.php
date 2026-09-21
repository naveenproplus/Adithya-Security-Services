<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advance;
use App\Models\Agent;
use App\Models\Attendance;
use App\Models\MonthlySalarySummary;
use App\Models\OperationalExpense;
use App\Models\SecurityEmployee;
use App\Services\SalaryPeriodService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ReportController extends Controller
{
    public function __construct(private SalaryPeriodService $periodService) {}

    public function index()
    {
        $this->authorize('View Reports');
        return view('admin.reports.index');
    }

    public function attendance(Request $request)
    {
        $this->authorize('View Reports');

        if ($request->ajax()) {
            $query = Attendance::with(['employee.company', 'agent'])
                ->when($request->date_from, fn($q) => $q->where('date', '>=', $request->date_from))
                ->when($request->date_to,   fn($q) => $q->where('date', '<=', $request->date_to))
                ->when($request->agent_id,  fn($q) => $q->where('agent_id', $request->agent_id))
                ->when($request->status,    fn($q) => $q->where('status', $request->status))
                ->when($request->shift,     fn($q) => $q->where('shift', $request->shift));

            return app(DataTables::class)->eloquent($query)
                ->addIndexColumn()
                ->addColumn('employee_name',  fn($a) => $a->employee?->name ?? '—')
                ->addColumn('company_name',  fn($a) => $a->employee?->company?->name ?? '—')
                ->addColumn('agent_name',     fn($a) => $a->agent?->name ?? '—')
                ->editColumn('date', fn($a) => format_date($a->date))
                ->addColumn('shift_label', fn($a) => $a->shiftLabel() ?? '—')
                ->addColumn('status_badge', fn($a) =>
                    $a->status === 'present'
                        ? '<span class="badge bg-success-transparent">Present</span>'
                        : '<span class="badge bg-danger-transparent">Absent</span>')
                ->rawColumns(['status_badge'])
                ->make(true);
        }

        $agents        = Agent::where('is_active', true)->orderBy('name')->get();
        return view('admin.reports.attendance', compact('agents'));
    }

    public function salary(Request $request)
    {
        $this->authorize('View Reports');

        if ($request->ajax()) {
            $query = MonthlySalarySummary::with(['employee.agent'])
                ->when($request->period, fn($q) => $q->where('salary_period', $request->period));

            return app(DataTables::class)->eloquent($query)
                ->addIndexColumn()
                ->addColumn('employee_name', fn($s) => $s->employee?->name ?? '—')
                ->addColumn('agent_name', fn($s) => $s->employee?->agent?->name ?? '—')
                ->addColumn('gross_formatted', fn($s) => '₹' . number_format($s->gross_salary, 2))
                ->addColumn('net_formatted', fn($s) => '₹' . number_format($s->net_payable, 2))
                ->make(true);
        }

        $recentPeriods = $this->periodService->getRecentPeriods(12);
        return view('admin.reports.salary', compact('recentPeriods'));
    }

    public function advances(Request $request)
    {
        $this->authorize('View Reports');

        if ($request->ajax()) {
            $query = Advance::with(['employee'])
                ->when($request->date_from, fn($q) => $q->where('date', '>=', $request->date_from))
                ->when($request->date_to,   fn($q) => $q->where('date', '<=', $request->date_to));

            return app(DataTables::class)->eloquent($query)
                ->addIndexColumn()
                ->addColumn('employee_name',   fn($a) => $a->employee?->name ?? '—')
                ->editColumn('date', fn($a) => format_date($a->date))
                ->addColumn('formatted_amount',fn($a) => '₹' . number_format($a->amount, 2))
                ->make(true);
        }

        return view('admin.reports.advances');
    }

    public function expenses(Request $request)
    {
        $this->authorize('View Reports');

        if ($request->ajax()) {
            $query = OperationalExpense::with(['recordedBy'])
                ->when($request->date_from, fn($q) => $q->where('date', '>=', $request->date_from))
                ->when($request->date_to,   fn($q) => $q->where('date', '<=', $request->date_to))
                ->when($request->category,  fn($q) => $q->where('category', $request->category));

            return app(DataTables::class)->eloquent($query)
                ->addIndexColumn()
                ->editColumn('date', fn($e) => format_date($e->date))
                ->addColumn('formatted_amount', fn($e) => '₹' . number_format($e->amount, 2))
                ->make(true);
        }

        return view('admin.reports.expenses');
    }
}
