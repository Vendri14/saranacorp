<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
        ]);

        $filterDate = $validated['date'] ?? now()->toDateString();
        $filterSiteId = $validated['site_id'] ?? null;

        $sites = Site::query()
            ->withCount(['employees' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->get();

        
        $employees = Employee::query()
            ->where('is_active', true)
            ->with(['site', 'todayAttendance'])
            ->orderBy('full_name')
            ->get();

        
        $history = Attendance::query()
            ->with(['employee.site'])
            ->whereDate('attendance_date', $filterDate)
            ->when($filterSiteId, fn ($query) => $query->whereHas(
                'employee',
                fn ($employee) => $employee->where('site_id', $filterSiteId)
            ))
            ->orderByDesc('clock_in_time')
            ->orderByDesc('id')
            ->get();

        
        $totalEmployees = Employee::query()
            ->where('is_active', true)
            ->when($filterSiteId, fn ($query) => $query->where('site_id', $filterSiteId))
            ->count();

        $attendanceForFilters = Attendance::query()
            ->whereDate('attendance_date', $filterDate)
            ->when($filterSiteId, fn ($query) => $query->whereHas(
                'employee',
                fn ($employee) => $employee->where('site_id', $filterSiteId)
            ));

        $clockedIn = (clone $attendanceForFilters)
            ->whereNotNull('clock_in_time')
            ->distinct()
            ->count('employee_id');

        $clockedOut = (clone $attendanceForFilters)
            ->whereNotNull('clock_out_time')
            ->distinct()
            ->count('employee_id');

        $summary = [
            'total' => $totalEmployees,
            'clocked_in' => $clockedIn,
            'clocked_out' => $clockedOut,
            'not_clocked_in' => max($totalEmployees - $clockedIn, 0),
        ];

        return view('dashboard', [
            'sites' => $sites,
            'employees' => $employees,
            'history' => $history,
            'summary' => $summary,
            'filterDate' => $filterDate,
            'filterSiteId' => $filterSiteId,
            'filterSite' => $filterSiteId ? $sites->firstWhere('id', (int) $filterSiteId) : null,
        ]);
    }
}
