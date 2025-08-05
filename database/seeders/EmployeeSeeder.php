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
        $employees = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@company.com',
                'phone' => '0712345678',
                'employee_id' => 'EMP001',
                'basic_salary' => 50000.00,
                'hire_date' => '2023-01-15',
                'department' => 'IT',
                'status' => 'active'
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@company.com',
                'phone' => '0723456789',
                'employee_id' => 'EMP002',
                'basic_salary' => 75000.00,
                'hire_date' => '2023-02-20',
                'department' => 'HR',
                'status' => 'active'
            ],
            [
                'first_name' => 'Mike',
                'last_name' => 'Johnson',
                'email' => 'mike.johnson@company.com',
                'phone' => '0734567890',
                'employee_id' => 'EMP003',
                'basic_salary' => 60000.00,
                'hire_date' => '2023-03-10',
                'department' => 'Finance',
                'status' => 'active'
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Wilson',
                'email' => 'sarah.wilson@company.com',
                'phone' => '0745678901',
                'employee_id' => 'EMP004',
                'basic_salary' => 45000.00,
                'hire_date' => '2023-04-05',
                'department' => 'Marketing',
                'status' => 'active'
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@company.com',
                'phone' => '0756789012',
                'employee_id' => 'EMP005',
                'basic_salary' => 80000.00,
                'hire_date' => '2022-12-01',
                'department' => 'Engineering',
                'status' => 'active'
            ],
            [
                'first_name' => 'Lisa',
                'last_name' => 'Davis',
                'email' => 'lisa.davis@company.com',
                'phone' => '0767890123',
                'employee_id' => 'EMP006',
                'basic_salary' => 55000.00,
                'hire_date' => '2023-05-15',
                'department' => 'Operations',
                'status' => 'inactive'
            ]
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
