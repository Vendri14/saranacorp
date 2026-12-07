<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Site;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $siteIds = Site::query()->pluck('id', 'code');

        $employees = [
            ['employee_id' => 'OS-001', 'full_name' => 'Budi Santoso', 'site' => 'SITE-A'],
            ['employee_id' => 'OS-002', 'full_name' => 'Siti Rahmawati', 'site' => 'SITE-A'],
            ['employee_id' => 'OS-003', 'full_name' => 'Agus Prasetyo', 'site' => 'SITE-B'],
            ['employee_id' => 'OS-004', 'full_name' => 'Dewi Lestari', 'site' => 'SITE-B'],
            ['employee_id' => 'OS-005', 'full_name' => 'Rian Hidayat', 'site' => 'SITE-A'],
            ['employee_id' => 'OS-006', 'full_name' => 'Putri Maharani', 'site' => 'SITE-C'],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['employee_id' => $employee['employee_id']],
                [
                    'full_name' => $employee['full_name'],
                    'site_id' => $siteIds[$employee['site']],
                    'is_active' => true,
                ],
            );
        }
    }
}
