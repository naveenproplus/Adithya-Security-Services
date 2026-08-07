<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\MonthlySalarySummary;
use App\Models\OvertimeEntry;
use App\Models\SecurityEmployee;
use App\Models\Setting;
use App\Services\SalaryCalculationService;
use App\Services\SalaryPeriodService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OvertimeController extends Controller
{
    public function __construct(
        private SalaryCalculationService $salaryService,
        private SalaryPeriodService $periodService,
    ) {}

    /**
     * Log extra hours for a Present day.
     */
    public function store(Request $request, SecurityEmployee $employee): JsonResponse
    {
        $agent = $request->user();

        if (! $employee->belongsToAgent($agent) || ! $employee->is_active) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
        }

        $request->validate([
            'date'  => 'required|date_format:Y-m-d',
            'hours' => 'required|numeric|min:0.25|max:24',
        ]);

        $date          = Carbon::parse($request->date);
        $today         = Carbon::today();
        $backdateLimit = Setting::getAttendanceBackdateLimit();

        if ($date->isAfter($today)) {
            return response()->json(['success' => false, 'message' => 'Cannot log overtime for a future date.'], 422);
        }

        if (abs((int) $today->diffInDays($date)) > $backdateLimit) {
            return response()->json(['success' => false, 'message' => "Overtime can only be logged for today and up to {$backdateLimit} past day(s)."], 422);
        }

        // Must have a Present attendance on this day
        $isPresent = Attendance::where('employee_id', $employee->id)
            ->where('date', $date->toDateString())
            ->where('status', 'present')
            ->exists();

        if (! $isPresent) {
            return response()->json(['success' => false, 'message' => 'Overtime can only be logged on days the employee is marked Present.'], 422);
        }

        // Check finalization
        $periodKey = $this->periodService->getPeriodKey($date);
        $finalized = MonthlySalarySummary::where('employee_id', $employee->id)
            ->where('salary_period', $periodKey)
            ->where('is_finalized', true)
            ->exists();

        if ($finalized) {
            return response()->json(['success' => false, 'message' => 'The salary period for this date is already finalized.'], 422);
        }

        try {
            DB::beginTransaction();

            $entry = OvertimeEntry::updateOrCreate(
                ['employee_id' => $employee->id, 'date' => $date->toDateString()],
                ['agent_id' => $agent->id, 'hours' => $request->hours]
            );

            $this->salaryService->onOvertimeChanged($entry);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Overtime logged successfully.',
                'data'    => ['date' => $entry->date->toDateString(), 'hours' => (float) $entry->hours],
            ]);
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[API OvertimeController@store] ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to log overtime.'], 500);
        }
    }

    /**
     * Update overtime hours for an existing entry.
     */
    public function update(Request $request, SecurityEmployee $employee, string $date): JsonResponse
    {
        $agent = $request->user();

        if (! $employee->belongsToAgent($agent) || ! $employee->is_active) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
        }

        $entry = OvertimeEntry::where('employee_id', $employee->id)->where('date', $date)->first();

        if (! $entry) {
            return response()->json(['success' => false, 'message' => 'No overtime entry found for this date.'], 404);
        }

        $request->validate(['hours' => 'required|numeric|min:0.25|max:24']);

        $parsedDate    = Carbon::parse($date);
        $backdateLimit = Setting::getAttendanceBackdateLimit();

        if (abs((int) Carbon::today()->diffInDays($parsedDate)) > $backdateLimit) {
            return response()->json(['success' => false, 'message' => 'This date is outside the allowed editing window.'], 422);
        }

        try {
            DB::beginTransaction();
            $entry->update(['hours' => $request->hours]);
            $this->salaryService->onOvertimeChanged($entry->fresh());
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Overtime updated.', 'data' => ['date' => $date, 'hours' => (float) $request->hours]]);
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to update overtime.'], 500);
        }
    }
}
