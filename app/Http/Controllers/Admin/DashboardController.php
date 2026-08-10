<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Attendance;
use App\Models\SecurityEmployee;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $stats = [
            'security_personnel' => SecurityEmployee::where('is_active', true)->count(),
            'agents'             => Agent::where('is_active', true)->count(),
            'present_today'      => Attendance::where('date', $today)->where('status', 'present')->count(),
            'absent_today'       => Attendance::where('date', $today)->where('status', 'absent')->count(),
        ];

        // Top 5 agents by present count today
        $agentSummary = Agent::where('is_active', true)
            ->withCount([
                'attendances as present_count' => fn ($q) => $q->where('date', $today)->where('status', 'present'),
                'attendances as absent_count'  => fn ($q) => $q->where('date', $today)->where('status', 'absent'),
                'securityEmployees as employee_count' => fn ($q) => $q->where('is_active', true),
            ])
            ->orderByDesc('present_count')
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'name', 'mobile']);

        // Location-wise attendance summary for today
        $locationSummary = Attendance::join('security_employees', 'security_employees.id', '=', 'attendances.employee_id')
            ->where('attendances.date', $today)
            ->selectRaw('security_employees.work_location,
                SUM(CASE WHEN attendances.status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN attendances.status = "absent" THEN 1 ELSE 0 END) as absent')
            ->groupBy('security_employees.work_location')
            ->get();

        // Top 5 employees — present today first, then by name
        $employees = SecurityEmployee::with([
                'agent:id,name',
                'attendances' => fn ($q) => $q->where('date', $today),
            ])
            ->where('is_active', true)
            ->leftJoin('attendances', function ($join) use ($today) {
                $join->on('attendances.employee_id', '=', 'security_employees.id')
                    ->where('attendances.date', '=', $today);
            })
            ->orderByRaw("CASE
                WHEN attendances.status = 'present' THEN 0
                WHEN attendances.status = 'absent' THEN 1
                ELSE 2
            END")
            ->orderBy('security_employees.name')
            ->select('security_employees.*')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'agentSummary', 'locationSummary', 'employees'));
    }
}
