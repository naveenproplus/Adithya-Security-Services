<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\SecurityEmployee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * List of active employees assigned to the authenticated agent.
     */
    public function index(Request $request): JsonResponse
    {
        $agent = $request->user();
        $today = now()->toDateString();

        $employees = SecurityEmployee::where('agent_id', $agent->id)
            ->where('is_active', true)
            ->with([
                'company:id,name',
                'attendances' => fn ($q) => $q->whereDate('date', $today),
            ])
            ->orderBy('name')
            ->get()
            ->map(fn ($e) => $this->formatEmployee($e));

        return response()->json(['success' => true, 'data' => $employees]);
    }

    /**
     * Employee detail — only if the employee belongs to the authenticated agent.
     */
    public function show(Request $request, SecurityEmployee $employee): JsonResponse
    {
        $agent = $request->user();

        if (! $employee->belongsToAgent($agent) || ! $employee->is_active) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
        }

        $employee->load(['company:id,name', 'salaryRates', 'attendances' => fn ($q) => $q->orderByDesc('date')->limit(30)]);

        return response()->json([
            'success' => true,
            'data'    => $this->formatEmployee($employee, detailed: true),
        ]);
    }

    private function formatEmployee(SecurityEmployee $e, bool $detailed = false): array
    {
        $data = [
            'id' => $e->id,
            'name' => $e->name,
            'mobile' => $e->mobile,
            'company_id' => $e->company_id,
            'company_name' => $e->company?->name,
            'daily_salary' => (float) $e->daily_salary,
            'photo_url' => $e->photo ? Storage::url($e->photo) : null,
            'attendance' => $e->relationLoaded('attendances')
                ? $e->attendances->map(fn ($a) => [
                    'date' => $a->date->toDateString(),
                    'status' => $a->status,
                    'shift' => $a->shift,
                ])->values()->all()
                : [],
        ];

        if ($detailed) {
            $data['address'] = $e->address;
        }

        return $data;
    }
}
