<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ActionLogController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('View Action Logs');
        if ($request->ajax()) {
            return $this->indexAPI(app(DataTables::class));
        }
        return view('admin.action-log.index');
    }

    // DataTables AJAX endpoint
    public function indexAPI(DataTables $datatables)
    {
        $query = ActionLog::with(['user', 'agent'])->latest();
        return $datatables->eloquent($query)
            ->addIndexColumn()
            ->addColumn('user_name', function ($log) {
                if ($log->user) {
                    $badgeClass = $log->user->user_type == 'admin' ? 'bg-danger-transparent' : 'bg-warning-transparent';
                    return $log->user->name . ' <span class="badge ' . $badgeClass . '">' . $log->user->user_type . '</span>';
                }
                if ($log->agent) {
                    return $log->agent->name . ' <span class="badge bg-info-transparent">agent</span>';
                }
                return '-';
            })
            ->editColumn('created_at', function ($log) {
                return $log->created_at ? $log->created_at->format('d-M-y h:i:s A') : '-';
            })
            ->addColumn('view', function ($log) {
                return '<a href="' . route('admin.action-logs.show', $log->id) . '" class="btn btn-primary-light btn-sm btn-wave">View</a>';
            })
            ->rawColumns(['view', 'user_name'])
            ->make(true);
    }

    public function show($id)
    {
        $this->authorize('View Action Logs');
        $log = ActionLog::findOrFail($id);
        return view('admin.action-log.show', compact('log'));
    }
}
