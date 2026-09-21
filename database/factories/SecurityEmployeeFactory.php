<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\SecurityEmployee;
use Illuminate\Database\Eloquent\Factories\Factory;

class SecurityEmployeeFactory extends Factory
{
    protected $model = SecurityEmployee::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'agent_id' => fn (array $attributes) => Company::find($attributes['company_id'])?->agent_id
                ?? \App\Models\Agent::factory(),
            'name' => fake()->name(),
            'mobile' => fake()->optional()->numerify('9#########'),
            'daily_salary' => fake()->randomFloat(2, 300, 800),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
