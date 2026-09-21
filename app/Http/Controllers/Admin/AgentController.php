<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AgentRequest;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class AgentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Agents');

        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }

        return view('admin.agents.index');
    }

    public function indexAPI(DataTables $datatables)
    {
        $this->authorize('View Agents');
        $query = Agent::withTrashed();

        return $datatables->eloquent($query)
            ->addIndexColumn()
            ->addColumn('status', function (Agent $agent) {
                if ($agent->trashed()) {
                    return '<span class="badge bg-danger-transparent">Deleted</span>';
                } elseif (! $agent->is_active) {
                    return '<span class="badge bg-warning-transparent">Inactive</span>';
                }
                return '<span class="badge bg-success-transparent">Active</span>';
            })
            ->addColumn('password1', function (Agent $agent) {
                if (auth()->user()->can('Password Agents') && $agent->password1) {
                    return EncryptDecrypt('decrypt', $agent->password1);
                }
                return '';
            })
            ->addColumn('employee_count', function (Agent $agent) {
                return $agent->securityEmployees()->count();
            })
            ->addColumn('company_count', function (Agent $agent) {
                return $agent->companies()->count();
            })
            ->addColumn('actions', function (Agent $agent) {
                $canRestore = auth()->user()->can('Restore Agents');
                $canEdit    = auth()->user()->can('Edit Agents');
                $canDelete  = auth()->user()->can('Delete Agents');

                $button = '<div class="d-flex justify-content-center gap-1">';
                if ($agent->trashed()) {
                    if ($canRestore) {
                        $button .= '<a href="javascript:void(0);" onclick="commonRestore(\'' . route('admin.agents.restore', $agent->id) . '\', \'Agent\')" class="btn btn-warning-light btn-sm btn-icon btn-wave" title="Restore"><i class="ri-arrow-go-back-line"></i></a>';
                    }
                } else {
                    $button .= '<a href="' . route('admin.agents.show', $agent->id) . '" class="btn btn-info-light btn-sm btn-icon btn-wave" title="View"><i class="ri-eye-line"></i></a>';
                    if ($canEdit) {
                        $button .= '<a href="' . route('admin.agents.edit', $agent->id) . '" class="btn btn-primary-light btn-sm btn-icon btn-wave" title="Edit"><i class="ri-pencil-line"></i></a>';
                    }
                    if ($canDelete) {
                        $button .= '<a href="javascript:void(0);" onclick="commonDelete(\'' . route('admin.agents.destroy', $agent->id) . '\', \'Agent\')" class="btn btn-danger-light btn-sm btn-icon btn-wave" title="Delete"><i class="ri-delete-bin-line"></i></a>';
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
        $this->authorize('Create Agents');
        $item = null;
        return view('admin.agents.data', compact('item'));
    }

    public function store(AgentRequest $request)
    {
        $this->authorize('Create Agents');
        try {
            DB::beginTransaction();
            $data = $request->validated();
            $data['password1'] = EncryptDecrypt('encrypt', $data['password']);
            $data['password']  = Hash::make($data['password']);
            Agent::create($data);
            DB::commit();
            return redirect()->route('admin.agents.index')->with('success', 'Agent created successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('[AgentController@store] QueryException: ' . $e->getMessage());
            $msg = $e->getCode() == 23000 ? 'Mobile number already exists.' : 'Error creating Agent.';
            return back()->withErrors(['name' => $msg])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[AgentController@store] Exception: ' . $e->getMessage());
            return back()->withErrors(['name' => 'Unexpected error: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Agent $agent)
    {
        $this->authorize('View Agents');
        $agent->load([
            'companies',
            'securityEmployees' => fn ($q) => $q->with('company'),
        ]);
        return view('admin.agents.show', compact('agent'));
    }

    public function edit(Agent $agent)
    {
        $this->authorize('Edit Agents');
        $item = $agent;
        return view('admin.agents.data', compact('item'));
    }

    public function update(AgentRequest $request, Agent $agent)
    {
        $this->authorize('Edit Agents');
        $data = $request->validated();

        if (! empty($data['password'])) {
            $data['password1'] = EncryptDecrypt('encrypt', $data['password']);
            $data['password']  = Hash::make($data['password']);
        } else {
            unset($data['password'], $data['password1']);
        }

        try {
            DB::beginTransaction();
            $agent->update($data);
            DB::commit();
            return redirect()->route('admin.agents.index')->with('success', 'Agent updated successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('[AgentController@update] QueryException: ' . $e->getMessage());
            $msg = $e->getCode() == 23000 ? 'Mobile number already exists.' : 'Error updating Agent.';
            return back()->withErrors(['name' => $msg])->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[AgentController@update] Exception: ' . $e->getMessage());
            return back()->withErrors(['name' => 'Unexpected error: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        $this->authorize('Delete Agents');
        try {
            $agent = Agent::findOrFail($id);
            $agent->delete();
            return response()->json(['success' => true, 'message' => 'Agent deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('[AgentController@destroy] Exception: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function restore(string $id)
    {
        $this->authorize('Restore Agents');
        try {
            Agent::withTrashed()->findOrFail($id)->restore();
            return response()->json(['success' => true, 'message' => 'Agent restored successfully.']);
        } catch (\Exception $e) {
            Log::error('[AgentController@restore] Exception: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
