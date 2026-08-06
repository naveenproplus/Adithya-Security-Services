<?php

namespace Database\Seeders;

use App\Models\Agent;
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

        $agentOneEmployees = [
            ['name' => 'Ravi Kumar', 'mobile' => '9100000001', 'work_location' => 'Factory Gate A', 'daily_salary' => 850.00, 'extra_hour_rate' => 120.00],
            ['name' => 'Suresh Reddy', 'mobile' => '9100000002', 'work_location' => 'Factory Gate B', 'daily_salary' => 860.00, 'extra_hour_rate' => 122.00],
            ['name' => 'Venkatesh N', 'mobile' => '9100000003', 'work_location' => 'Warehouse Block A', 'daily_salary' => 870.00, 'extra_hour_rate' => 124.00],
            ['name' => 'Prakash M', 'mobile' => '9100000004', 'work_location' => 'Warehouse Block B', 'daily_salary' => 880.00, 'extra_hour_rate' => 126.00],
            ['name' => 'Anil Kumar', 'mobile' => '9100000005', 'work_location' => 'Office Campus A', 'daily_salary' => 890.00, 'extra_hour_rate' => 128.00],
            ['name' => 'Rajesh P', 'mobile' => '9100000006', 'work_location' => 'Office Campus B', 'daily_salary' => 900.00, 'extra_hour_rate' => 130.00],
            ['name' => 'Karthik S', 'mobile' => '9100000007', 'work_location' => 'Tech Park Gate 1', 'daily_salary' => 910.00, 'extra_hour_rate' => 132.00],
            ['name' => 'Deepak V', 'mobile' => '9100000008', 'work_location' => 'Tech Park Gate 2', 'daily_salary' => 920.00, 'extra_hour_rate' => 134.00],
            ['name' => 'Sunil Rao', 'mobile' => '9100000009', 'work_location' => 'Residential Complex A', 'daily_salary' => 930.00, 'extra_hour_rate' => 136.00],
            ['name' => 'Mohan Lal', 'mobile' => '9100000010', 'work_location' => 'Residential Complex B', 'daily_salary' => 940.00, 'extra_hour_rate' => 138.00],
        ];

        $rows = [];

        foreach ($agentOneEmployees as $employee) {
            $rows[] = array_merge($employee, [
                'agent_id'  => $agentOne->id,
                'is_active' => true,
            ]);
        }

        $rows[] = [
            'agent_id'        => $agentTwo->id,
            'name'            => 'Suresh Babu',
            'mobile'          => '9100000011',
            'work_location'   => 'Warehouse Block B',
            'daily_salary'    => 900.00,
            'extra_hour_rate' => 130.00,
            'is_active'       => true,
        ];

        $rows[] = [
            'agent_id'        => $agentThree->id,
            'name'            => 'Manoj Singh',
            'mobile'          => '9100000012',
            'work_location'   => 'Office Campus C',
            'daily_salary'    => 950.00,
            'extra_hour_rate' => 140.00,
            'is_active'       => true,
        ];

        foreach ($rows as $row) {
            SecurityEmployee::updateOrCreate(
                ['mobile' => $row['mobile']],
                $row
            );
        }
    }
}
