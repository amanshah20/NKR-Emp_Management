<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employeeRole = Role::where('name', 'employee')->first();

        // Sample Employees
        $employees = [
            [
                'user' => [
                    'name' => 'Rajesh Kumar',
                    'email' => 'rajesh@nkrtech.com',
                    'password' => Hash::make('password'),
                ],
                'employee' => [
                    'employee_id' => 'NKR001',
                    'phone' => '+91 9876543210',
                    'date_of_birth' => '1990-05-15',
                    'gender' => 'male',
                    'address' => 'Mumbai, Maharashtra',
                    'department' => 'IT',
                    'designation' => 'Senior Developer',
                    'joining_date' => '2020-01-15',
                    'salary' => 85000.00,
                    'emergency_contact' => '+91 9876543211',
                ],
            ],
            [
                'user' => [
                    'name' => 'Priya Sharma',
                    'email' => 'priya@nkrtech.com',
                    'password' => Hash::make('password'),
                ],
                'employee' => [
                    'employee_id' => 'NKR002',
                    'phone' => '+91 9876543212',
                    'date_of_birth' => '1992-08-20',
                    'gender' => 'female',
                    'address' => 'Delhi, NCR',
                    'department' => 'HR',
                    'designation' => 'HR Manager',
                    'joining_date' => '2019-06-01',
                    'salary' => 75000.00,
                    'emergency_contact' => '+91 9876543213',
                ],
            ],
            [
                'user' => [
                    'name' => 'Amit Patel',
                    'email' => 'amit@nkrtech.com',
                    'password' => Hash::make('password'),
                ],
                'employee' => [
                    'employee_id' => 'NKR003',
                    'phone' => '+91 9876543214',
                    'date_of_birth' => '1988-03-10',
                    'gender' => 'male',
                    'address' => 'Bangalore, Karnataka',
                    'department' => 'Finance',
                    'designation' => 'Finance Manager',
                    'joining_date' => '2018-03-20',
                    'salary' => 90000.00,
                    'emergency_contact' => '+91 9876543215',
                ],
            ],
            [
                'user' => [
                    'name' => 'Sneha Reddy',
                    'email' => 'sneha@nkrtech.com',
                    'password' => Hash::make('password'),
                ],
                'employee' => [
                    'employee_id' => 'NKR004',
                    'phone' => '+91 9876543216',
                    'date_of_birth' => '1995-11-25',
                    'gender' => 'female',
                    'address' => 'Hyderabad, Telangana',
                    'department' => 'IT',
                    'designation' => 'Junior Developer',
                    'joining_date' => '2022-07-01',
                    'salary' => 55000.00,
                    'emergency_contact' => '+91 9876543217',
                ],
            ],
            [
                'user' => [
                    'name' => 'Vikram Singh',
                    'email' => 'vikram@nkrtech.com',
                    'password' => Hash::make('password'),
                ],
                'employee' => [
                    'employee_id' => 'NKR005',
                    'phone' => '+91 9876543218',
                    'date_of_birth' => '1991-07-14',
                    'gender' => 'male',
                    'address' => 'Pune, Maharashtra',
                    'department' => 'Marketing',
                    'designation' => 'Marketing Executive',
                    'joining_date' => '2021-02-10',
                    'salary' => 65000.00,
                    'emergency_contact' => '+91 9876543219',
                ],
            ],
        ];

        foreach ($employees as $empData) {
            $user = User::create(array_merge($empData['user'], [
                'role_id' => $employeeRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]));

            Employee::create(array_merge($empData['employee'], [
                'user_id' => $user->id,
            ]));
        }

        $this->command->info('Sample employees created successfully!');
        $this->command->info('All employee passwords: password');
    }
}
