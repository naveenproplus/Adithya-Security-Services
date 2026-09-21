<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalaryDeduction;
use App\Models\SecurityEmployee;
use App\Services\SalaryPeriodService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class DeductionController extends Controller
{
    public function __construct(private SalaryPeriodService $periodService) {}

    public function index(Request $request)
    {
        $this->authorize('View Deductions');

        if ($request->ajax()) {
            $query = SalaryDeduction::with(['employee', 'recordedBy']);
            return app(DataTables::class)->eloquent($query)
                ->addIndexColumn()
                ->addColumn('employee_name', fn($d) => $d->employee?->name ?? '—')
                ->addColumn('formatted_amount', fn($d) => '₹' . number_format($d->amount, 2))
                ->addColumn('actions', function ($d) {
                    if (! auth()->user()->can('Delete Deductions')) return '';
                    return '<a href="javascript:void(0);" onclick="commonDelete(\'' . route('admin.deductions.destroy', $d->id) . '\', \'Deduction\')" class="btn btn-danger-light btn-sm btn-icon btn-wave"><i class="ri-delete-bin-line"></i></a>';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        $employees     = SecurityEmployee::with('company')->where('is_active', true)->orderBy('name')->get();
        $recentPeriods = $this->periodService->getRecentPeriods(6);
        return view('admin.deductions.index', compact('employees', 'recentPeriods'));
    }

    public function create(Request $request)
    {
        $this->authorize('Create Deductions');
        $employees     = SecurityEmployee::with('company')->where('is_active', true)->orderBy('name')->get();
        $recentPeriods = $this->periodService->getRecentPeriods(6);
        return view('admin.deductions.create', compact('employees', 'recentPeriods'));
    }

    public function store(Request $request)
    {
        $this->authorize('Create Deductions');
        $data = $request->validate([
            'employee_id'   => 'required|exists:security_employees,id',
            'amount'        => 'required|numeric|min:0.01',
            'reason'        => 'required|string|max:255',
            'salary_period' => 'required|string',
        ]);
        $data['recorded_by'] = auth()->id();
        SalaryDeduction::create($data);
        return redirect()->route('admin.deductions.index')->with('success', 'Deduction recorded successfully.');
    }

    public function edit(SalaryDeduction $deduction)
    {
        $this->authorize('Edit Deductions');
        $employees     = SecurityEmployee::with('company')->where('is_active', true)->orderBy('name')->get();
        $recentPeriods = $this->periodService->getRecentPeriods(6);
        return view('admin.deductions.edit', compact('deduction', 'employees', 'recentPeriods'));
    }

    public function update(Request $request, SalaryDeduction $deduction)
    {
        $this->authorize('Edit Deductions');
        $data = $request->validate([
            'employee_id'   => 'required|exists:security_employees,id',
            'amount'        => 'required|numeric|min:0.01',
            'reason'        => 'required|string|max:255',
            'salary_period' => 'required|string',
        ]);
        $deduction->update($data);
        return redirect()->route('admin.deductions.index')->with('success', 'Deduction updated.');
    }

    public function destroy(SalaryDeduction $deduction)
    {
        $this->authorize('Delete Deductions');
        try {
            $deduction->delete();
            return response()->json(['success' => true, 'message' => 'Deduction deleted.']);
        } catch (\Exception $e) {
            Log::error('[DeductionController@destroy] ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
