<?php

namespace Database\Factories;

use App\Models\SecurityEmployee;
use Illuminate\Database\Eloquent\Factories\Factory;

class SecurityEmployeeFactory extends Factory
{
    protected $model = SecurityEmployee::class;

    public function definition(): array
    {
        return [
            'agent_id'        => \App\Models\Agent::factory(),
            'name'            => fake()->name(),
            'mobile'          => fake()->optional()->numerify('9#########'),
            'work_location'   => fake()->company() . ', ' . fake()->city(),
            'daily_salary'    => fake()->randomFloat(2, 300, 800),
            'extra_hour_rate' => fake()->randomFloat(2, 50, 150),
            'is_active'       => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
