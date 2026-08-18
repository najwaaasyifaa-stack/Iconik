<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attendances = [
            [
                'employee_id' => 1,
                'date' => '2026-08-11',
                'check_in' => '07:55:00',
                'check_out' => '16:05:00',
                'status' => 'present',
                'note' => null,
            ],
            [
                'employee_id' => 1,
                'date' => '2026-08-12',
                'check_in' => '08:10:00',
                'check_out' => '16:00:00',
                'status' => 'present',
                'note' => 'Terlambat',
            ],
            [
                'employee_id' => 1,
                'date' => '2026-08-13',
                'check_in' => null,
                'check_out' => null,
                'status' => 'permit',
                'note' => 'Keperluan keluarga',
            ],

            [
                'employee_id' => 2,
                'date' => '2026-08-11',
                'check_in' => '07:50:00',
                'check_out' => '16:10:00',
                'status' => 'present',
                'note' => null,
            ],
            [
                'employee_id' => 2,
                'date' => '2026-08-12',
                'check_in' => null,
                'check_out' => null,
                'status' => 'sick',
                'note' => 'Sakit',
            ],

            [
                'employee_id' => 3,
                'date' => '2026-08-11',
                'check_in' => '08:00:00',
                'check_out' => '16:00:00',
                'status' => 'present',
                'note' => null,
            ],
            [
                'employee_id' => 3,
                'date' => '2026-08-12',
                'check_in' => null,
                'check_out' => null,
                'status' => 'leave',
                'note' => 'Cuti tahunan',
            ],
        ];

        foreach ($attendances as $attendance) {
            \App\Models\Attendance::create($attendance);
        }
    }
}
