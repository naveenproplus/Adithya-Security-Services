<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\EmployeeAgentAssignment;
use App\Models\SecurityEmployee;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EmployeeAgentAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $employees = SecurityEmployee::query()->orderBy('id')->get();

        if ($employees->isEmpty()) {
            return;
        }

        $effectiveFrom = Carbon::now()->startOfMonth()->toDateString();

        foreach ($employees as $employee) {
            $agent = Agent::find($employee->agent_id);

            if (! $agent) {
                continue;
            }

            EmployeeAgentAssignment::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'agent_id' => $agent->id,
                    'effective_from' => $effectiveFrom,
                ],
                ['effective_to' => null]
            );
        }
    }
}
