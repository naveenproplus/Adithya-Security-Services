<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $agent = Agent::query()->where('mobile', '9000000001')->first();

        if (! $agent) {
            return;
        }

        Company::updateOrCreate(
            ['agent_id' => $agent->id, 'name' => 'Factory Gate A'],
            [
                'mobile' => '9800000001',
                'email' => 'factory-gate-a@example.com',
                'address' => 'Industrial Area, Hyderabad',
                'is_active' => true,
            ]
        );
    }
}
