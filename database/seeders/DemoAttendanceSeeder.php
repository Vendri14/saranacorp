<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\Seeder;


class DemoAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $today = now()->toDateString();

        $employeeIds = Employee::query()->pluck('id', 'employee_id');

        $records = [
            
            ['employee_id' => 'OS-001', 'clock_in_time' => '07:55:12', 'clock_out_time' => '17:03:45'],
            
            ['employee_id' => 'OS-002', 'clock_in_time' => '08:12:30', 'clock_out_time' => null],
            
            ['employee_id' => 'OS-003', 'clock_in_time' => '08:01:05', 'clock_out_time' => '16:58:20'],
            
            ['employee_id' => 'OS-004', 'clock_in_time' => '08:20:44', 'clock_out_time' => null],
            
        ];

        foreach ($records as $record) {
            if (! isset($employeeIds[$record['employee_id']])) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'employee_id' => $employeeIds[$record['employee_id']],
                    'attendance_date' => $today,
                ],
                [
                    'clock_in_time' => $record['clock_in_time'],
                    'clock_out_time' => $record['clock_out_time'],
                ],
            );
        }
    }
}
