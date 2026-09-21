<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Attendance;
use App\Models\Company;
use App\Models\SecurityEmployee;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $stats = [
            'security_personnel' => SecurityEmployee::where('is_active', true)->count(),
            'agents' => Agent::where('is_active', true)->count(),
            'companies' => Company::where('is_active', true)->count(),
            'present_today' => Attendance::where('date', $today)->where('status', 'present')->count(),
            'absent_today' => Attendance::where('date', $today)->where('status', 'absent')->count(),
        ];

        // Top 5 agents by present count today
        $agentSummary = Agent::where('is_active', true)
            ->withCount([
                'attendances as present_count' => fn ($q) => $q->where('date', $today)->where('status', 'present'),
                'attendances as absent_count' => fn ($q) => $q->where('date', $today)->where('status', 'absent'),
                'securityEmployees as employee_count' => fn ($q) => $q->where('is_active', true),
                'companies as company_count' => fn ($q) => $q->where('is_active', true),
            ])
            ->orderByDesc('present_count')
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'name', 'mobile']);

        // Company-wise attendance summary for today
        $companySummary = Attendance::join('security_employees', 'security_employees.id', '=', 'attendances.employee_id')
            ->leftJoin('companies', 'companies.id', '=', 'security_employees.company_id')
            ->where('attendances.date', $today)
            ->selectRaw('COALESCE(companies.name, "Unassigned") as company_name,
                SUM(CASE WHEN attendances.status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN attendances.status = "absent" THEN 1 ELSE 0 END) as absent')
            ->groupBy('companies.name')
            ->orderBy('company_name')
            ->get();

        // Top 5 employees — present today first, then by name
        $employees = SecurityEmployee::with([
            'agent:id,name',
            'company:id,name',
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

        $performanceChart = $this->buildPerformanceChart($stats['security_personnel']);

        return view('admin.dashboard', compact('stats', 'agentSummary', 'companySummary', 'employees', 'performanceChart'));
    }

    /**
     * Build Performance By Category chart datasets (YZEN-style mixed bar/line).
     *
     * @return array{default: string, periods: array<string, array{categories: list<string>, series: list<array{name: string, type?: string, data: list<int|float>}>}>}
     */
    private function buildPerformanceChart(int $personnelCount): array
    {
        $personnelCount = max(1, $personnelCount);
        $from = Carbon::today()->subYear()->startOfDay();

        $daily = Attendance::query()
            ->where('date', '>=', $from->toDateString())
            ->selectRaw('date,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent')
            ->groupBy('date')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->date)->toDateString());

        return [
            'default' => '1Y',
            'periods' => [
                '1W' => $this->buildDailyPeriodChart($daily, 7, $personnelCount),
                '1M' => $this->buildDailyPeriodChart($daily, 30, $personnelCount),
                '6M' => $this->buildMonthlyPeriodChart($daily, 6, $personnelCount),
                '1Y' => $this->buildMonthlyPeriodChart($daily, 12, $personnelCount),
            ],
        ];
    }

    /**
     * @param  \Illuminate\Support\Collection<string, object>  $daily
     * @return array{categories: list<string>, series: list<array{name: string, type?: string, data: list<int|float>}>}
     */
    private function buildDailyPeriodChart($daily, int $days, int $personnelCount): array
    {
        $categories = [];
        $present = [];
        $absent = [];
        $unmarked = [];
        $presentRate = [];
        $coverage = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->toDateString();
            $row = $daily->get($key);
            $p = (int) ($row->present ?? 0);
            $a = (int) ($row->absent ?? 0);
            $marked = $p + $a;
            $u = max(0, $personnelCount - $marked);

            $categories[] = $date->format('d M');
            // Percent of workforce (stacks ~100) so bars align with the YZEN 0–100 axis
            $present[] = round(($p / $personnelCount) * 100, 1);
            $absent[] = round(($a / $personnelCount) * 100, 1);
            $unmarked[] = round(($u / $personnelCount) * 100, 1);
            $presentRate[] = $marked > 0 ? round(($p / $marked) * 100, 1) : 0;
            $coverage[] = round(($marked / $personnelCount) * 100, 1);
        }

        return $this->chartPayload($categories, $present, $absent, $unmarked, $presentRate, $coverage);
    }

    /**
     * @param  \Illuminate\Support\Collection<string, object>  $daily
     * @return array{categories: list<string>, series: list<array{name: string, type?: string, data: list<int|float>}>}
     */
    private function buildMonthlyPeriodChart($daily, int $months, int $personnelCount): array
    {
        $categories = [];
        $present = [];
        $absent = [];
        $unmarked = [];
        $presentRate = [];
        $coverage = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $monthStart = Carbon::today()->startOfMonth()->subMonths($i);
            $monthEnd = $monthStart->copy()->endOfMonth();
            if ($monthEnd->isFuture()) {
                $monthEnd = Carbon::today();
            }

            $p = 0;
            $a = 0;
            $dayCount = 0;
            for ($d = $monthStart->copy(); $d->lte($monthEnd); $d->addDay()) {
                $row = $daily->get($d->toDateString());
                $p += (int) ($row->present ?? 0);
                $a += (int) ($row->absent ?? 0);
                $dayCount++;
            }

            $dayCount = max(1, $dayCount);
            $avgPresent = $p / $dayCount;
            $avgAbsent = $a / $dayCount;
            $avgMarked = $avgPresent + $avgAbsent;
            $avgUnmarked = max(0, $personnelCount - $avgMarked);
            $markedTotal = $p + $a;
            $capacity = $personnelCount * $dayCount;

            $categories[] = $monthStart->format('M');
            $present[] = round(($avgPresent / $personnelCount) * 100, 1);
            $absent[] = round(($avgAbsent / $personnelCount) * 100, 1);
            $unmarked[] = round(($avgUnmarked / $personnelCount) * 100, 1);
            $presentRate[] = $markedTotal > 0 ? round(($p / $markedTotal) * 100, 1) : 0;
            $coverage[] = round(($markedTotal / $capacity) * 100, 1);
        }

        return $this->chartPayload($categories, $present, $absent, $unmarked, $presentRate, $coverage);
    }

    /**
     * @param  list<string>  $categories
     * @param  list<int>  $present
     * @param  list<int>  $absent
     * @param  list<int>  $unmarked
     * @param  list<float|int>  $presentRate
     * @param  list<float|int>  $coverage
     * @return array{categories: list<string>, series: list<array{name: string, type?: string, data: list<int|float>}>}
     */
    private function chartPayload(array $categories, array $present, array $absent, array $unmarked, array $presentRate, array $coverage): array
    {
        return [
            'categories' => $categories,
            'series' => [
                ['name' => 'Present', 'data' => $present],
                ['name' => 'Absent', 'data' => $absent],
                ['name' => 'Unmarked', 'data' => $unmarked],
                ['name' => 'Present Rate', 'type' => 'line', 'data' => $presentRate],
                ['name' => 'Coverage', 'type' => 'line', 'data' => $coverage],
            ],
        ];
    }
}
