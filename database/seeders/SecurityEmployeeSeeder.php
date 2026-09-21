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
        $agentOne = Agent::query()->where('mobile', '9000000001')->first();
        $agentTwo = Agent::query()->where('mobile', '9000000002')->first();
        $agentThree = Agent::query()->where('mobile', '9000000003')->first();

        if (! $agentOne || ! $agentTwo || ! $agentThree) {
            return;
        }

        $companyByName = Company::query()
            ->whereIn('agent_id', [$agentOne->id, $agentTwo->id, $agentThree->id])
            ->get()
            ->keyBy(fn (Company $c) => $c->agent_id.'|'.$c->name);

        $agentOneEmployees = [
            ['name' => 'Ravi Kumar', 'mobile' => '9100000001', 'company' => 'Factory Gate A', 'daily_salary' => 850.00],
            ['name' => 'Suresh Reddy', 'mobile' => '9100000002', 'company' => 'Factory Gate B', 'daily_salary' => 860.00],
            ['name' => 'Venkatesh N', 'mobile' => '9100000003', 'company' => 'Warehouse Block A', 'daily_salary' => 870.00],
            ['name' => 'Prakash M', 'mobile' => '9100000004', 'company' => 'Warehouse Block B', 'daily_salary' => 880.00],
            ['name' => 'Anil Kumar', 'mobile' => '9100000005', 'company' => 'Office Campus A', 'daily_salary' => 890.00],
            ['name' => 'Rajesh P', 'mobile' => '9100000006', 'company' => 'Office Campus B', 'daily_salary' => 900.00],
            ['name' => 'Karthik S', 'mobile' => '9100000007', 'company' => 'Tech Park Gate 1', 'daily_salary' => 910.00],
            ['name' => 'Deepak V', 'mobile' => '9100000008', 'company' => 'Tech Park Gate 2', 'daily_salary' => 920.00],
            ['name' => 'Sunil Rao', 'mobile' => '9100000009', 'company' => 'Residential Complex A', 'daily_salary' => 930.00],
            ['name' => 'Mohan Lal', 'mobile' => '9100000010', 'company' => 'Residential Complex B', 'daily_salary' => 940.00],
        ];

        foreach ($agentOneEmployees as $employee) {
            $company = $companyByName->get($agentOne->id.'|'.$employee['company']);
            if (! $company) {
                continue;
            }

            SecurityEmployee::updateOrCreate(
                ['mobile' => $employee['mobile']],
                [
                    'company_id' => $company->id,
                    'agent_id' => $agentOne->id,
                    'name' => $employee['name'],
                    'daily_salary' => $employee['daily_salary'],
                    'is_active' => true,
                ]
            );
        }

        $companyTwo = $companyByName->get($agentTwo->id.'|Warehouse Block B (Agent Two)');
        if ($companyTwo) {
            SecurityEmployee::updateOrCreate(
                ['mobile' => '9100000011'],
                [
                    'company_id' => $companyTwo->id,
                    'agent_id' => $agentTwo->id,
                    'name' => 'Suresh Babu',
                    'daily_salary' => 900.00,
                    'is_active' => true,
                ]
            );
        }

        $companyThree = $companyByName->get($agentThree->id.'|Office Campus C');
        if ($companyThree) {
            SecurityEmployee::updateOrCreate(
                ['mobile' => '9100000012'],
                [
                    'company_id' => $companyThree->id,
                    'agent_id' => $agentThree->id,
                    'name' => 'Manoj Singh',
                    'daily_salary' => 950.00,
                    'is_active' => true,
                ]
            );
        }
    }
}
