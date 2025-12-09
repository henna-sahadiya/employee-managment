<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::create([
            'full_name'   => 'Mansoor KV',
            'email'       => 'mansoor@example.com',
            'mobile'      => '9876543210',
            'department'  => 'Operations',
            'designation' => 'Restaurant Supervisor',
            'avatar'      => null,
        ]);

        Employee::create([
            'full_name'   => 'John Doe',
            'email'       => 'john@example.com',
            'mobile'      => '9876588888',
            'department'  => 'HR',
            'designation' => 'HR Executive',
            'avatar'      => null,
        ]);
    }
}
