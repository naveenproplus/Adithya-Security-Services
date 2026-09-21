<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(PermissionSeeder::class);
        $this->call(SettingMasterSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(AgentSeeder::class);
        $this->call(CompanySeeder::class);
        $this->call(SecurityEmployeeSeeder::class);
        $this->call(EmployeeAgentAssignmentSeeder::class);
        $this->call(EmployeeSalaryRateSeeder::class);
    }
}
