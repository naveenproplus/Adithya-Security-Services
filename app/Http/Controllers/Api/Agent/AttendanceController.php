<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\MonthlySalarySummary;
use App\Models\SecurityEmployee;
use App\Models\Setting;
use App\Services\SalaryCalculationService;
use App\Services\SalaryPeriodService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function __construct(
        private SalaryCalculationService $salaryService,
        private SalaryPeriodService $periodService,
    ) {}

    /**
     * Mark attendance for an employee (Present / Absent).
     */
    public function store(Request $request, SecurityEmployee $employee): JsonResponse
    {
        $agent = $request->user();

        if ($denied = $this->denyIfEmployeeNotAccessible($employee, $agent)) {
            return $denied;
        }

        $request->validate([
            'date'   => 'required|date_format:Y-m-d',
            'status' => 'required|in:present,absent',
            'shift'  => [
                Rule::requiredIf($request->status === 'present'),
                'nullable',
                Rule::in([Attendance::SHIFT_DAY, Attendance::SHIFT_NIGHT, Attendance::SHIFT_BOTH]),
            ],
        ]);

        $date        = Carbon::parse($request->date);
        $today       = Carbon::today();
        $backdateLimit = Setting::getAttendanceBackdateLimit();

        if ($date->isAfter($today)) {
            return response()->json(['success' => false, 'message' => 'Cannot mark attendance for a future date.'], 422);
        }

        $daysAgo = abs((int) $today->diffInDays($date));
        if ($daysAgo > $backdateLimit) {
            return response()->json([
                'success' => false,
                'message' => "Attendance can only be marked for today and up to {$backdateLimit} past day(s).",
            ], 422);
        }

        $periodKey = $this->periodService->getPeriodKey($date);
        $finalized = MonthlySalarySummary::where('employee_id', $employee->id)
            ->where('salary_period', $periodKey)
            ->where('is_finalized', true)
            ->exists();

        if ($finalized) {
            return response()->json(['success' => false, 'message' => 'The salary period for this date is already finalized.'], 422);
        }

        $shift = $request->status === 'present' ? $request->shift : null;

        try {
            DB::beginTransaction();

            $attendance = Attendance::updateOrCreate(
                ['employee_id' => $employee->id, 'date' => $date->toDateString()],
                ['agent_id' => $agent->id, 'status' => $request->status, 'shift' => $shift]
            );

            $this->salaryService->onAttendanceChanged($attendance);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Attendance marked successfully.',
                'data'    => [
                    'date'   => $attendance->date->toDateString(),
                    'status' => $attendance->status,
                    'shift'  => $attendance->shift,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[API AttendanceController@store] '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Failed to mark attendance.'], 500);
        }
    }

    /**
     * Update an existing attendance entry (same validation applies).
     */
    public function update(Request $request, SecurityEmployee $employee, string $date): JsonResponse
    {
        $agent = $request->user();

        if ($denied = $this->denyIfEmployeeNotAccessible($employee, $agent)) {
            return $denied;
        }

        $attendance = Attendance::where('employee_id', $employee->id)->where('date', $date)->first();

        if (! $attendance) {
            return response()->json(['success' => false, 'message' => 'No attendance record found for this date.'], 404);
        }

        $request->validate([
            'status' => 'required|in:present,absent',
            'shift'  => [
                Rule::requiredIf($request->status === 'present'),
                'nullable',
                Rule::in([Attendance::SHIFT_DAY, Attendance::SHIFT_NIGHT, Attendance::SHIFT_BOTH]),
            ],
        ]);

        $parsedDate    = Carbon::parse($date);
        $today         = Carbon::today();
        $backdateLimit = Setting::getAttendanceBackdateLimit();

        if (abs((int) $today->diffInDays($parsedDate)) > $backdateLimit) {
            return response()->json(['success' => false, 'message' => 'This date is outside the allowed editing window.'], 422);
        }

        $periodKey = $this->periodService->getPeriodKey($parsedDate);
        $finalized = MonthlySalarySummary::where('employee_id', $employee->id)
            ->where('salary_period', $periodKey)
            ->where('is_finalized', true)
            ->exists();

        if ($finalized) {
            return response()->json(['success' => false, 'message' => 'The salary period for this date is already finalized.'], 422);
        }

        $shift = $request->status === 'present' ? $request->shift : null;

        try {
            DB::beginTransaction();
            $attendance->update(['status' => $request->status, 'shift' => $shift]);
            $this->salaryService->onAttendanceChanged($attendance->fresh());
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Attendance updated.',
                'data'    => [
                    'date'   => $date,
                    'status' => $request->status,
                    'shift'  => $shift,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Failed to update attendance.'], 500);
        }
    }

    /**
     * Return a detailed 404 when the employee is not assigned to this agent or is inactive.
     */
    private function denyIfEmployeeNotAccessible(SecurityEmployee $employee, $agent): ?JsonResponse
    {
        if (! $employee->belongsToAgent($agent)) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found. This employee is not assigned to your account.',
                'errors'  => [
                    'employee_id'             => (int) $employee->id,
                    'employee_agent_id'       => (int) $employee->agent_id,
                    'authenticated_agent_id'  => (int) $agent->id,
                    'reason'                  => 'not_assigned',
                ],
            ], 404);
        }

        if (! $employee->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found. This employee account is inactive.',
                'errors'  => [
                    'employee_id' => (int) $employee->id,
                    'reason'      => 'inactive',
                ],
            ], 404);
        }

        return null;
    }
}
