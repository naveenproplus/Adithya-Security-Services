<?php

namespace Database\Factories;

use App\Models\Agent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AgentFactory extends Factory
{
    protected $model = Agent::class;

    public function definition(): array
    {
        return [
            'name'      => fake()->name(),
            'mobile'    => fake()->unique()->numerify('9#########'),
            'password'  => Hash::make('password'),
            'password1' => null,
            'email'     => fake()->optional()->safeEmail(),
            'address'   => fake()->optional()->address(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
