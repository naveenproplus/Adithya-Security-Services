<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Attendance;
use App\Models\OvertimeEntry;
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
            'extra_hours_today'  => (float) OvertimeEntry::where('date', $today)->sum('hours'),
        ];

        // Agent-wise attendance summary for today
        $agentSummary = Agent::where('is_active', true)
            ->withCount([
                'attendances as present_count' => fn($q) => $q->where('date', $today)->where('status', 'present'),
                'attendances as absent_count'  => fn($q) => $q->where('date', $today)->where('status', 'absent'),
            ])
            ->get(['id', 'name']);

        // Location-wise attendance summary for today
        $locationSummary = Attendance::join('security_employees', 'security_employees.id', '=', 'attendances.employee_id')
            ->where('attendances.date', $today)
            ->selectRaw('security_employees.work_location, 
                SUM(CASE WHEN attendances.status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN attendances.status = "absent" THEN 1 ELSE 0 END) as absent')
            ->groupBy('security_employees.work_location')
            ->get();

        $employees = SecurityEmployee::with([
                'agent:id,name',
                'attendances' => fn ($q) => $q->where('date', $today),
            ])
            ->orderBy('name')
            ->get();

        return view('admin.dashboard', compact('stats', 'agentSummary', 'locationSummary', 'employees'));
    }
}
