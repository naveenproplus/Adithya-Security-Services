<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Company;
use App\Models\SecurityEmployee;
use Illuminate\Database\Seeder;

class SecurityEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $agent = Agent::query()->where('mobile', '9000000001')->first();
        $company = Company::query()
            ->where('agent_id', $agent?->id)
            ->where('name', 'Factory Gate A')
            ->first();

        if (! $agent || ! $company) {
            return;
        }

        $employees = [
            [
                'name' => 'Ravi Kumar',
                'mobile' => '9100000001',
                'daily_salary' => 850.00,
            ],
            [
                'name' => 'Suresh Reddy',
                'mobile' => '9100000002',
                'daily_salary' => 860.00,
            ],
        ];

        foreach ($employees as $employee) {
            SecurityEmployee::updateOrCreate(
                ['mobile' => $employee['mobile']],
                [
                    'company_id' => $company->id,
                    'agent_id' => $agent->id,
                    'name' => $employee['name'],
                    'daily_salary' => $employee['daily_salary'],
                    'is_active' => true,
                ]
            );
        }
    }
}
