<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    
    public function clockIn(Employee $employee): RedirectResponse
    {
        if (! $employee->is_active) {
            return back()->with('error', "{$employee->full_name} is not an active employee.");
        }

        $now = now();
        $date = $now->toDateString();
        $time = $now->format('H:i:s');

        try {
            $result = DB::transaction(function () use ($employee, $date, $time): array {
                $existing = Attendance::query()
                    ->where('employee_id', $employee->id)
                    ->whereDate('attendance_date', $date)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    return ['created' => false, 'attendance' => $existing];
                }

                $attendance = Attendance::create([
                    'employee_id' => $employee->id,
                    'attendance_date' => $date,
                    'clock_in_time' => $time,
                    'clock_out_time' => null,
                ]);

                return ['created' => true, 'attendance' => $attendance];
            });
        } catch (UniqueConstraintViolationException) {
            return back()->with('warning', "{$employee->full_name} has already clocked in today.");
        }

        if (! $result['created']) {
            
            $attendance = $result['attendance'];

            $message = $attendance->clock_out_time
                ? "{$employee->full_name} has already completed attendance for today."
                : "{$employee->full_name} already clocked in at {$attendance->clock_in_time}.";

            return back()->with('warning', $message);
        }

        return back()->with('success', "{$employee->full_name} clocked in at {$time}.");
    }

    
    public function clockOut(Employee $employee): RedirectResponse
    {
        if (! $employee->is_active) {
            return back()->with('error', "{$employee->full_name} is not an active employee.");
        }

        $now = now();
        $date = $now->toDateString();
        $time = $now->format('H:i:s');

        $result = DB::transaction(function () use ($employee, $date, $time): array {
            $attendance = Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', $date)
                ->lockForUpdate()
                ->first();

            if (! $attendance) {
                return ['updated' => false, 'reason' => 'not_clocked_in'];
            }

            if ($attendance->clock_out_time) {
                return ['updated' => false, 'reason' => 'already_clocked_out', 'attendance' => $attendance];
            }

            $attendance->update(['clock_out_time' => $time]);

            return ['updated' => true, 'attendance' => $attendance];
        });

        if (! $result['updated']) {
            if ($result['reason'] === 'not_clocked_in') {
                return back()->with('warning', "Cannot clock out — {$employee->full_name} has not clocked in today.");
            }

            
            $attendance = $result['attendance'];

            return back()->with('warning', "{$employee->full_name} already clocked out at {$attendance->clock_out_time}.");
        }

        return back()->with('success', "{$employee->full_name} clocked out at {$time}.");
    }
}
