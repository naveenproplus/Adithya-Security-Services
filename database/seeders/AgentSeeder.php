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
     * | Name        | Mobile      | Password   |
     * |-------------|-------------|------------|
     * | Agent One   | 9000000001  | agent@123  |
     * | Agent Two   | 9000000002  | agent@123  |
     * | Agent Three | 9000000003  | agent@123  |
     */
    public function run(): void
    {
        $rows = [
            [
                'name' => 'Agent One',
                'mobile' => '9000000001',
                'password' => Hash::make('agent@123'),
                'email' => 'agent1@example.com',
                'address' => 'Main Branch',
                'is_active' => true,
            ],
            [
                'name' => 'Agent Two',
                'mobile' => '9000000002',
                'password' => Hash::make('agent@123'),
                'email' => 'agent2@example.com',
                'address' => 'North Branch',
                'is_active' => true,
            ],
            [
                'name' => 'Agent Three',
                'mobile' => '9000000003',
                'password' => Hash::make('agent@123'),
                'email' => 'agent3@example.com',
                'address' => 'South Branch',
                'is_active' => true,
            ],
        ];

        foreach ($rows as $row) {
            Agent::updateOrCreate(
                ['mobile' => $row['mobile']],
                $row
            );
        }
    }
}
