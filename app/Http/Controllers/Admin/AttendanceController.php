<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Attendance;
use App\Models\Company;
use App\Models\SecurityEmployee;
use App\Services\SalaryCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class AttendanceController extends Controller
{
    public function __construct(private SalaryCalculationService $salaryService) {}

    public function index(Request $request)
    {
        $this->authorize('View Attendance');

        if ($request->ajax()) {
            return $this->indexAPI($request, app(DataTables::class));
        }

        $agents    = Agent::where('is_active', true)->orderBy('name')->get();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $employees = SecurityEmployee::where('is_active', true)->orderBy('name')->get();
        $today     = Carbon::today()->toDateString();

        return view('admin.attendance.index', compact('agents', 'companies', 'employees', 'today'));
    }

    protected function indexAPI(Request $request, DataTables $datatables)
    {
        $query = Attendance::with(['employee.company', 'agent'])
            ->when($request->filter_date, fn ($q) => $q->where('date', $request->filter_date))
            ->when($request->filter_agent_id, fn ($q) => $q->where('agent_id', $request->filter_agent_id))
            ->when($request->filter_company_id, function ($q) use ($request) {
                $q->whereHas('employee', fn ($eq) => $eq->where('company_id', $request->filter_company_id));
            })
            ->when($request->filter_employee_id, fn ($q) => $q->where('employee_id', $request->filter_employee_id))
            ->when($request->filter_status, fn ($q) => $q->where('status', $request->filter_status))
            ->when($request->filter_shift, fn ($q) => $q->where('shift', $request->filter_shift));

        return $datatables->eloquent($query)
            ->addIndexColumn()
            ->addColumn('employee_name', fn ($a) => $a->employee?->name ?? '—')
            ->addColumn('agent_name', fn ($a) => $a->agent?->name ?? '—')
            ->addColumn('company_name', fn ($a) => $a->employee?->company?->name ?? '—')
            ->editColumn('date', fn ($a) => format_date($a->date))
            ->addColumn('status_badge', function ($a) {
                return $a->status === 'present'
                    ? '<span class="badge bg-success-transparent">Present</span>'
                    : '<span class="badge bg-danger-transparent">Absent</span>';
            })
            ->addColumn('shift_badge', function ($a) {
                if (! $a->shift) {
                    return '—';
                }

                $class = match ($a->shift) {
                    Attendance::SHIFT_DAY => 'bg-info-transparent',
                    Attendance::SHIFT_NIGHT => 'bg-primary-transparent',
                    Attendance::SHIFT_BOTH => 'bg-warning-transparent',
                    default => 'bg-secondary-transparent',
                };

                return '<span class="badge '.$class.'">'.e($a->shiftLabel()).'</span>';
            })
            ->addColumn('actions', function ($a) {
                if (! auth()->user()->can('Edit Attendance')) {
                    return '';
                }

                return '<button type="button" class="btn btn-primary-light btn-sm btn-wave"
                    onclick="editAttendance('.$a->id.', \''.$a->status.'\', \''.($a->shift ?? '').'\')" title="Edit">
                    <i class="ri-pencil-line"></i></button>';
            })
            ->rawColumns(['status_badge', 'shift_badge', 'actions'])
            ->make(true);
    }

    public function update(Request $request, Attendance $attendance)
    {
        $this->authorize('Edit Attendance');

        $request->validate([
            'status' => 'required|in:present,absent',
            'shift'  => [
                Rule::requiredIf($request->status === 'present'),
                'nullable',
                Rule::in([Attendance::SHIFT_DAY, Attendance::SHIFT_NIGHT, Attendance::SHIFT_BOTH]),
            ],
        ]);

        try {
            $shift = $request->status === 'present' ? $request->shift : null;
            $attendance->update(['status' => $request->status, 'shift' => $shift]);
            $this->salaryService->onAttendanceChanged($attendance->fresh());

            return response()->json(['success' => true, 'message' => 'Attendance updated successfully.']);
        } catch (\Exception $e) {
            Log::error('[AttendanceController@update] '.$e->getMessage());

            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
