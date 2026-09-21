<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $agentOne = Agent::query()->where('mobile', '9000000001')->first();
        $agentTwo = Agent::query()->where('mobile', '9000000002')->first();
        $agentThree = Agent::query()->where('mobile', '9000000003')->first();

        if (! $agentOne || ! $agentTwo || ! $agentThree) {
            return;
        }

        $rows = [
            ['agent_id' => $agentOne->id, 'name' => 'Factory Gate A', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Factory Gate B', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Warehouse Block A', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Warehouse Block B', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Office Campus A', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Office Campus B', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Tech Park Gate 1', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Tech Park Gate 2', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Residential Complex A', 'is_active' => true],
            ['agent_id' => $agentOne->id, 'name' => 'Residential Complex B', 'is_active' => true],
            ['agent_id' => $agentTwo->id, 'name' => 'Warehouse Block B (Agent Two)', 'is_active' => true],
            ['agent_id' => $agentThree->id, 'name' => 'Office Campus C', 'is_active' => true],
        ];

        foreach ($rows as $row) {
            Company::updateOrCreate(
                ['agent_id' => $row['agent_id'], 'name' => $row['name']],
                $row
            );
        }
    }
}
