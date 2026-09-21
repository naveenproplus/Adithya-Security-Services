<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyRequest;
use App\Models\Agent;
use App\Models\Company;
use App\Models\EmployeeAgentAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Companies');

        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }

        return view('admin.companies.index');
    }

    public function indexAPI(DataTables $datatables)
    {
        $this->authorize('View Companies');
        $query = Company::withTrashed()->with('agent');

        return $datatables->eloquent($query)
            ->addIndexColumn()
            ->addColumn('agent_label', function (Company $company) {
                $agent = $company->agent;
                if (! $agent) {
                    return '—';
                }

                return e($agent->name).' <small class="text-muted">('.$agent->mobile.')</small>';
            })
            ->addColumn('employee_count', fn (Company $company) => $company->securityEmployees()->count())
            ->addColumn('status', function (Company $company) {
                if ($company->trashed()) {
                    return '<span class="badge bg-danger-transparent">Deleted</span>';
                }
                if (! $company->is_active) {
                    return '<span class="badge bg-warning-transparent">Inactive</span>';
                }

                return '<span class="badge bg-success-transparent">Active</span>';
            })
            ->addColumn('actions', function (Company $company) {
                $canRestore = auth()->user()->can('Restore Companies');
                $canEdit = auth()->user()->can('Edit Companies');
                $canDelete = auth()->user()->can('Delete Companies');

                $button = '<div class="d-flex justify-content-center gap-1">';
                if ($company->trashed()) {
                    if ($canRestore) {
                        $button .= '<a href="javascript:void(0);" onclick="commonRestore(\''.route('admin.companies.restore', $company->id).'\', \'Company\')" class="btn btn-warning-light btn-sm btn-icon btn-wave" title="Restore"><i class="ri-arrow-go-back-line"></i></a>';
                    }
                } else {
                    $button .= '<a href="'.route('admin.companies.show', $company->id).'" class="btn btn-info-light btn-sm btn-icon btn-wave" title="View"><i class="ri-eye-line"></i></a>';
                    if ($canEdit) {
                        $button .= '<a href="'.route('admin.companies.edit', $company->id).'" class="btn btn-primary-light btn-sm btn-icon btn-wave" title="Edit"><i class="ri-pencil-line"></i></a>';
                    }
                    if ($canDelete) {
                        $button .= '<a href="javascript:void(0);" onclick="commonDelete(\''.route('admin.companies.destroy', $company->id).'\', \'Company\')" class="btn btn-danger-light btn-sm btn-icon btn-wave" title="Delete"><i class="ri-delete-bin-line"></i></a>';
                    }
                }
                $button .= '</div>';

                return $button;
            })
            ->rawColumns(['agent_label', 'status', 'actions'])
            ->make(true);
    }

    public function create()
    {
        $this->authorize('Create Companies');
        $item = null;
        $agents = Agent::where('is_active', true)->orderBy('name')->get();

        return view('admin.companies.data', compact('item', 'agents'));
    }

    public function store(CompanyRequest $request)
    {
        $this->authorize('Create Companies');
        try {
            DB::beginTransaction();
            Company::create($request->validated());
            DB::commit();

            return redirect()->route('admin.companies.index')->with('success', 'Company created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[CompanyController@store] Exception: '.$e->getMessage());

            return back()->withErrors(['name' => 'Error: '.$e->getMessage()])->withInput();
        }
    }

    public function show(Company $company)
    {
        $this->authorize('View Companies');
        $company->load(['agent', 'securityEmployees']);

        return view('admin.companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        $this->authorize('Edit Companies');
        $item = $company;
        $agents = Agent::where('is_active', true)->orderBy('name')->get();

        return view('admin.companies.data', compact('item', 'agents'));
    }

    public function update(CompanyRequest $request, Company $company)
    {
        $this->authorize('Edit Companies');
        try {
            DB::beginTransaction();
            $data = $request->validated();
            $agentChanged = (int) $data['agent_id'] !== (int) $company->agent_id;

            $company->update($data);

            // Keep denormalized employee.agent_id in sync when company agent changes
            if ($agentChanged) {
                $today = Carbon::today()->toDateString();
                $employeeIds = $company->securityEmployees()->pluck('id');

                $company->securityEmployees()->update(['agent_id' => $data['agent_id']]);

                if ($employeeIds->isNotEmpty()) {
                    EmployeeAgentAssignment::whereIn('employee_id', $employeeIds)
                        ->whereNull('effective_to')
                        ->update(['effective_to' => $today]);

                    foreach ($employeeIds as $employeeId) {
                        EmployeeAgentAssignment::create([
                            'employee_id' => $employeeId,
                            'agent_id' => $data['agent_id'],
                            'effective_from' => $today,
                            'effective_to' => null,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.companies.index')->with('success', 'Company updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[CompanyController@update] Exception: '.$e->getMessage());

            return back()->withErrors(['name' => 'Error: '.$e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        $this->authorize('Delete Companies');
        try {
            Company::findOrFail($id)->delete();

            return response()->json(['success' => true, 'message' => 'Company deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('[CompanyController@destroy] Exception: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function restore(string $id)
    {
        $this->authorize('Restore Companies');
        try {
            Company::withTrashed()->findOrFail($id)->restore();

            return response()->json(['success' => true, 'message' => 'Company restored successfully.']);
        } catch (\Exception $e) {
            Log::error('[CompanyController@restore] Exception: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
