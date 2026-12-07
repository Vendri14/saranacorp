<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_dashboard_renders_with_seeded_employees_and_summary(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Attendance station');
        $response->assertSee('Budi Santoso');
        $response->assertSee('OS-001');
        $response->assertSee('Site A - Logistics Hub');
    }

    public function test_employee_can_clock_in_once(): void
    {
        $employee = Employee::query()->where('employee_id', 'OS-005')->firstOrFail();
        $today = now()->toDateString();

        $response = $this->post(route('attendance.clock-in', $employee));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertTrue(
            Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', $today)
                ->exists(),
        );

        $this->assertDatabaseCount('attendances', 5);
    }

    public function test_employee_cannot_clock_in_twice_on_the_same_day(): void
    {
        $employee = Employee::query()->where('employee_id', 'OS-002')->firstOrFail();

        $response = $this->post(route('attendance.clock-in', $employee));

        $response->assertRedirect();
        $response->assertSessionHas('warning');

        $this->assertSame(
            1,
            Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', now()->toDateString())
                ->count(),
        );
    }

    public function test_employee_cannot_clock_out_before_clocking_in(): void
    {
        $employee = Employee::query()->where('employee_id', 'OS-005')->firstOrFail();

        $response = $this->post(route('attendance.clock-out', $employee));

        $response->assertRedirect();
        $response->assertSessionHas('warning');

        $this->assertDatabaseMissing('attendances', [
            'employee_id' => $employee->id,
            'attendance_date' => now()->toDateString(),
        ]);
    }

    public function test_employee_cannot_clock_out_twice_on_the_same_day(): void
    {
        $employee = Employee::query()->where('employee_id', 'OS-001')->firstOrFail();

        $response = $this->post(route('attendance.clock-out', $employee));

        $response->assertRedirect();
        $response->assertSessionHas('warning');

        $this->assertSame(
            '17:03:45',
            Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', now()->toDateString())
                ->value('clock_out_time'),
        );
    }

    public function test_employee_can_clock_out_after_clocking_in(): void
    {
        $employee = Employee::query()->where('employee_id', 'OS-002')->firstOrFail();

        $response = $this->post(route('attendance.clock-out', $employee));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertNotNull(
            Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', now()->toDateString())
                ->value('clock_out_time'),
        );
    }

    public function test_history_and_summary_can_be_filtered_by_site(): void
    {
        $siteA = Site::query()->where('code', 'SITE-A')->firstOrFail();
        $siteB = Site::query()->where('code', 'SITE-B')->firstOrFail();

        $response = $this->get(route('dashboard', [
            'date' => now()->toDateString(),
            'site_id' => $siteA->id,
        ]));

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertViewHas('history', fn ($history) => $history->isNotEmpty()
            && $history->every(fn (Attendance $record) => $record->employee->site_id === $siteA->id));
        $response->assertViewHas('summary', fn ($summary) => $summary['total'] === 3);

        $response = $this->get(route('dashboard', [
            'date' => now()->toDateString(),
            'site_id' => $siteB->id,
        ]));

        $response->assertOk();
        $response->assertSee('Agus Prasetyo');
        $response->assertViewHas('history', fn ($history) => $history->isNotEmpty()
            && $history->every(fn (Attendance $record) => $record->employee->site_id === $siteB->id));
        $response->assertViewHas('summary', fn ($summary) => $summary['total'] === 2);
    }

    public function test_reset_demo_data_rebuilds_the_sample_state(): void
    {
        Attendance::query()->delete();

        $response = $this->post(route('demo.reset'));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('attendances', 4);
    }
}
