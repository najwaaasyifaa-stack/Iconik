<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            [
                'name' => 'Aulia',
                'email' => 'aulia@iconik.test',
                'position' => 'Backend Developer',
                'department' => 'IT',
                'address' => 'Banjarmasin',
                'status' => 'active',
            ],
            [
                'name' => 'Budi',
                'email' => 'budi@iconik.test',
                'position' => 'Frontend Developer',
                'department' => 'IT',
                'address' => 'Banjarbaru',
                'status' => 'active',
            ],
            [
                'name' => 'Citra',
                'email' => 'citra@iconik.test',
                'position' => 'Staff',
                'department' => 'Finance',
                'address' => 'Banjarmasin',
                'status' => 'active',
            ],
        ];

        foreach ($employees as $employeeData) {
            $employee = \App\Models\Employee::create($employeeData);

            \App\Models\User::create([
                'employee_id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'password' => \Illuminate\Support\Facades\Hash::make('pegawai123'),
                'role' => 'karyawan',
            ]);
        }
    }
}
