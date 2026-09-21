<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advance;
use App\Models\SecurityEmployee;
use App\Services\SalaryPeriodService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class AdvanceController extends Controller
{
    public function __construct(private SalaryPeriodService $periodService) {}

    public function index(Request $request)
    {
        $this->authorize('View Advances');

        if ($request->ajax()) {
            $query = Advance::with(['employee', 'recordedBy']);
            return app(DataTables::class)->eloquent($query)
                ->addIndexColumn()
                ->addColumn('employee_name', fn($a) => $a->employee?->name ?? '—')
                ->addColumn('recorded_by_name', fn($a) => $a->recordedBy?->name ?? '—')
                ->editColumn('date', fn($a) => format_date($a->date))
                ->addColumn('formatted_amount', fn($a) => '₹' . number_format($a->amount, 2))
                ->addColumn('actions', function ($a) {
                    if (! auth()->user()->can('Delete Advances')) return '';
                    return '<a href="javascript:void(0);" onclick="commonDelete(\'' . route('admin.advances.destroy', $a->id) . '\', \'Advance\')" class="btn btn-danger-light btn-sm btn-icon btn-wave"><i class="ri-delete-bin-line"></i></a>';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        $employees     = SecurityEmployee::with('company')->where('is_active', true)->orderBy('name')->get();
        $recentPeriods = $this->periodService->getRecentPeriods(6);
        $preEmployee   = $request->employee_id ? SecurityEmployee::find($request->employee_id) : null;

        return view('admin.advances.index', compact('employees', 'recentPeriods', 'preEmployee'));
    }

    public function create(Request $request)
    {
        $this->authorize('Create Advances');
        $employees     = SecurityEmployee::with('company')->where('is_active', true)->orderBy('name')->get();
        $recentPeriods = $this->periodService->getRecentPeriods(6);
        $preEmployee   = $request->employee_id ? SecurityEmployee::find($request->employee_id) : null;
        return view('admin.advances.create', compact('employees', 'recentPeriods', 'preEmployee'));
    }

    public function store(Request $request)
    {
        $this->authorize('Create Advances');
        $data = $request->validate([
            'employee_id'   => 'required|exists:security_employees,id',
            'amount'        => 'required|numeric|min:0.01',
            'date'          => 'required|date',
            'salary_period' => 'required|string',
            'notes'         => 'nullable|string|max:500',
        ]);
        $data['recorded_by'] = auth()->id();

        Advance::create($data);
        return redirect()->route('admin.advances.index')->with('success', 'Advance recorded successfully.');
    }

    public function edit(Advance $advance)
    {
        $this->authorize('Edit Advances');
        $employees     = SecurityEmployee::with('company')->where('is_active', true)->orderBy('name')->get();
        $recentPeriods = $this->periodService->getRecentPeriods(6);
        return view('admin.advances.edit', compact('advance', 'employees', 'recentPeriods'));
    }

    public function update(Request $request, Advance $advance)
    {
        $this->authorize('Edit Advances');
        $data = $request->validate([
            'employee_id'   => 'required|exists:security_employees,id',
            'amount'        => 'required|numeric|min:0.01',
            'date'          => 'required|date',
            'salary_period' => 'required|string',
            'notes'         => 'nullable|string|max:500',
        ]);
        $advance->update($data);
        return redirect()->route('admin.advances.index')->with('success', 'Advance updated successfully.');
    }

    public function destroy(Advance $advance)
    {
        $this->authorize('Delete Advances');
        try {
            $advance->delete();
            return response()->json(['success' => true, 'message' => 'Advance deleted.']);
        } catch (\Exception $e) {
            Log::error('[AdvanceController@destroy] ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
