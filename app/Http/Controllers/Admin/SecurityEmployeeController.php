<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SecurityEmployeeRequest;
use App\Models\Company;
use App\Models\EmployeeAgentAssignment;
use App\Models\EmployeeSalaryRate;
use App\Models\SecurityEmployee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class SecurityEmployeeController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Security Employees');

        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }

        return view('admin.security-employees.index');
    }

    public function indexAPI(DataTables $datatables)
    {
        $this->authorize('View Security Employees');
        $query = SecurityEmployee::withTrashed()->with(['agent', 'company']);

        return $datatables->eloquent($query)
            ->addIndexColumn()
            ->addColumn('company_name', fn (SecurityEmployee $e) => $e->company?->name ?? '—')
            ->addColumn('agent_name', fn (SecurityEmployee $e) => $e->agent?->name ?? '—')
            ->addColumn('status', function (SecurityEmployee $e) {
                if ($e->trashed()) {
                    return '<span class="badge bg-danger-transparent">Deleted</span>';
                }
                if (! $e->is_active) {
                    return '<span class="badge bg-warning-transparent">Inactive</span>';
                }

                return '<span class="badge bg-success-transparent">Active</span>';
            })
            ->addColumn('formatted_salary', fn (SecurityEmployee $e) => '₹'.number_format($e->daily_salary, 2))
            ->addColumn('actions', function (SecurityEmployee $e) {
                $canRestore = auth()->user()->can('Restore Security Employees');
                $canEdit = auth()->user()->can('Edit Security Employees');
                $canDelete = auth()->user()->can('Delete Security Employees');

                $button = '<div class="d-flex justify-content-center gap-1">';
                if ($e->trashed()) {
                    if ($canRestore) {
                        $button .= '<a href="javascript:void(0);" onclick="commonRestore(\''.route('admin.security-employees.restore', $e->id).'\', \'Employee\')" class="btn btn-warning-light btn-sm btn-icon btn-wave" title="Restore"><i class="ri-arrow-go-back-line"></i></a>';
                    }
                } else {
                    $button .= '<a href="'.route('admin.security-employees.show', $e->id).'" class="btn btn-info-light btn-sm btn-icon btn-wave" title="View"><i class="ri-eye-line"></i></a>';
                    if ($canEdit) {
                        $button .= '<a href="'.route('admin.security-employees.edit', $e->id).'" class="btn btn-primary-light btn-sm btn-icon btn-wave" title="Edit"><i class="ri-pencil-line"></i></a>';
                    }
                    if ($canDelete) {
                        $button .= '<a href="javascript:void(0);" onclick="commonDelete(\''.route('admin.security-employees.destroy', $e->id).'\', \'Employee\')" class="btn btn-danger-light btn-sm btn-icon btn-wave" title="Delete"><i class="ri-delete-bin-line"></i></a>';
                    }
                }
                $button .= '</div>';

                return $button;
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function create()
    {
        $this->authorize('Create Security Employees');
        $item = null;
        $companies = Company::with('agent')->where('is_active', true)->orderBy('name')->get();

        return view('admin.security-employees.data', compact('item', 'companies'));
    }

    public function store(SecurityEmployeeRequest $request)
    {
        $this->authorize('Create Security Employees');
        try {
            DB::beginTransaction();
            $data = $request->validated();
            $company = Company::findOrFail($data['company_id']);
            $data['agent_id'] = $company->agent_id;

            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('employees/photos', 'public');
            }
            if ($request->hasFile('id_proof_file')) {
                $data['id_proof_file'] = $request->file('id_proof_file')->store('employees/id-proofs', 'public');
            }

            $employee = SecurityEmployee::create($data);

            EmployeeSalaryRate::create([
                'employee_id' => $employee->id,
                'daily_salary' => $data['daily_salary'],
                'effective_from' => Carbon::today()->toDateString(),
            ]);

            EmployeeAgentAssignment::create([
                'employee_id' => $employee->id,
                'agent_id' => $data['agent_id'],
                'effective_from' => Carbon::today()->toDateString(),
                'effective_to' => null,
            ]);

            DB::commit();

            return redirect()->route('admin.security-employees.index')->with('success', 'Security employee created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[SecurityEmployeeController@store] Exception: '.$e->getMessage());

            return back()->withErrors(['name' => 'Error: '.$e->getMessage()])->withInput();
        }
    }

    public function show(SecurityEmployee $securityEmployee)
    {
        $this->authorize('View Security Employees');
        $securityEmployee->load(['agent', 'company', 'salaryRates', 'assignments.agent', 'salarySummaries', 'advances', 'deductions']);

        return view('admin.security-employees.show', ['employee' => $securityEmployee]);
    }

    public function edit(SecurityEmployee $securityEmployee)
    {
        $this->authorize('Edit Security Employees');
        $item = $securityEmployee;
        $companies = Company::with('agent')->where('is_active', true)->orderBy('name')->get();

        return view('admin.security-employees.data', compact('item', 'companies'));
    }

    public function update(SecurityEmployeeRequest $request, SecurityEmployee $securityEmployee)
    {
        $this->authorize('Edit Security Employees');
        try {
            DB::beginTransaction();
            $data = $request->validated();
            $company = Company::findOrFail($data['company_id']);
            $data['agent_id'] = $company->agent_id;

            if ($request->hasFile('photo')) {
                if ($securityEmployee->photo) {
                    Storage::disk('public')->delete($securityEmployee->photo);
                }
                $data['photo'] = $request->file('photo')->store('employees/photos', 'public');
            }
            if ($request->hasFile('id_proof_file')) {
                if ($securityEmployee->id_proof_file) {
                    Storage::disk('public')->delete($securityEmployee->id_proof_file);
                }
                $data['id_proof_file'] = $request->file('id_proof_file')->store('employees/id-proofs', 'public');
            }

            $salaryChanged = (float) $data['daily_salary'] !== (float) $securityEmployee->daily_salary;
            $agentChanged = (int) $data['agent_id'] !== (int) $securityEmployee->agent_id;

            $securityEmployee->update($data);

            if ($salaryChanged) {
                EmployeeSalaryRate::create([
                    'employee_id' => $securityEmployee->id,
                    'daily_salary' => $data['daily_salary'],
                    'effective_from' => Carbon::today()->toDateString(),
                ]);
            }

            if ($agentChanged) {
                EmployeeAgentAssignment::where('employee_id', $securityEmployee->id)
                    ->whereNull('effective_to')
                    ->update(['effective_to' => Carbon::today()->toDateString()]);

                EmployeeAgentAssignment::create([
                    'employee_id' => $securityEmployee->id,
                    'agent_id' => $data['agent_id'],
                    'effective_from' => Carbon::today()->toDateString(),
                    'effective_to' => null,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.security-employees.index')->with('success', 'Employee updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[SecurityEmployeeController@update] Exception: '.$e->getMessage());

            return back()->withErrors(['name' => 'Error: '.$e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        $this->authorize('Delete Security Employees');
        try {
            SecurityEmployee::findOrFail($id)->delete();

            return response()->json(['success' => true, 'message' => 'Employee deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('[SecurityEmployeeController@destroy] Exception: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function restore(string $id)
    {
        $this->authorize('Restore Security Employees');
        try {
            SecurityEmployee::withTrashed()->findOrFail($id)->restore();

            return response()->json(['success' => true, 'message' => 'Employee restored successfully.']);
        } catch (\Exception $e) {
            Log::error('[SecurityEmployeeController@restore] Exception: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
