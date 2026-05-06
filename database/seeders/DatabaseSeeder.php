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
        User::factory()->create([
            'name' => 'Kimberly',
            'email' => 'yedrakimberlyshane16@gmail.com',
            'password' => bcrypt('kimberly123'),
        ]);

        $departments = \App\Models\Department::factory(10)->create();

    \App\Models\Employee::factory(1000)->create([
        'department_id' => fn() => $departments->random()->department_id
    ]);

    \App\Models\Project::factory(10)->create([
        'department_id' => fn() => $departments->random()->department_id
    ]);
    }
}
