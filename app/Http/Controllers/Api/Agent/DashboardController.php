<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SecurityEmployee;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Agent dashboard snapshot — scoped to the authenticated agent's employees.
     */
    public function index(Request $request): JsonResponse
    {
        $agent = $request->user();
        $today = Carbon::today()->toDateString();

        $employeeIds = SecurityEmployee::where('agent_id', $agent->id)
            ->where('is_active', true)
            ->pluck('id');

        $totalEmployees = $employeeIds->count();

        $presentToday = Attendance::whereIn('employee_id', $employeeIds)
            ->where('date', $today)
            ->where('status', 'present')
            ->count();

        $absentToday = Attendance::whereIn('employee_id', $employeeIds)
            ->where('date', $today)
            ->where('status', 'absent')
            ->count();

        $markedToday = $presentToday + $absentToday;
        $notMarkedToday = max(0, $totalEmployees - $markedToday);

        $companySummary = SecurityEmployee::query()
            ->where('security_employees.agent_id', $agent->id)
            ->where('security_employees.is_active', true)
            ->leftJoin('companies', 'companies.id', '=', 'security_employees.company_id')
            ->leftJoin('attendances', function ($join) use ($today) {
                $join->on('attendances.employee_id', '=', 'security_employees.id')
                    ->where('attendances.date', '=', $today);
            })
            ->selectRaw('
                companies.id as company_id,
                COALESCE(companies.name, "Unassigned") as company_name,
                COUNT(DISTINCT security_employees.id) as total_employees,
                SUM(CASE WHEN attendances.status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN attendances.status = "absent" THEN 1 ELSE 0 END) as absent
            ')
            ->groupBy('companies.id', 'companies.name')
            ->get()
            ->map(fn ($row) => [
                'company_id' => $row->company_id ? (int) $row->company_id : null,
                'company_name' => $row->company_name,
                'total_employees' => (int) $row->total_employees,
                'present' => (int) $row->present,
                'absent' => (int) $row->absent,
                'not_marked' => max(0, (int) $row->total_employees - (int) $row->present - (int) $row->absent),
            ]);

        $employeesToday = SecurityEmployee::where('agent_id', $agent->id)
            ->where('is_active', true)
            ->with([
                'company:id,name',
                'attendances' => fn ($q) => $q->where('date', $today),
            ])
            ->orderBy('name')
            ->get()
            ->map(function ($employee) {
                $attendance = $employee->attendances->first();

                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'company_id' => $employee->company_id,
                    'company_name' => $employee->company?->name,
                    'photo_url' => $employee->photo ? Storage::url($employee->photo) : null,
                    'today_status' => $attendance?->status,
                    'shift' => $attendance?->shift,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $today,
                'agent' => [
                    'id' => $agent->id,
                    'name' => $agent->name,
                    'mobile' => $agent->mobile,
                    'email' => $agent->email,
                ],
                'stats' => [
                    'total_employees' => $totalEmployees,
                    'present_today' => $presentToday,
                    'absent_today' => $absentToday,
                    'not_marked_today' => $notMarkedToday,
                    'attendance_coverage_percent' => $totalEmployees > 0
                        ? round(($markedToday / $totalEmployees) * 100, 1)
                        : 0,
                ],
                'company_summary' => $companySummary,
                'employees_today' => $employeesToday,
            ],
        ]);
    }
}
