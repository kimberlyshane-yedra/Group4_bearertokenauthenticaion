<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
    'employee_name' => fake()->name(),
    'email' => fake()->unique()->safeEmail(),
    'salary' => fake()->numberBetween(25000, 80000),
    'hire_date' => fake()->date(),
    ];
    }
}
