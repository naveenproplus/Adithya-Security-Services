<?php

namespace Database\Seeders;

use App\Models\Agent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AgentSeeder extends Seeder
{
    /**
     * Demo agent credentials for mobile API testing:
     *
     * | Name      | Mobile     | Password  |
     * |-----------|------------|-----------|
     * | Agent One | 9000000001 | agent@123 |
     */
    public function run(): void
    {
        Agent::updateOrCreate(
            ['mobile' => '9000000001'],
            [
                'name' => 'Agent One',
                'password' => Hash::make('agent@123'),
                'email' => 'agent1@example.com',
                'address' => 'Main Branch',
                'is_active' => true,
            ]
        );
    }
}
