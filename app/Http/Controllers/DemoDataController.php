<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Database\Seeders\DemoAttendanceSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class DemoDataController extends Controller
{
    
    public function reset(): RedirectResponse
    {
        DB::transaction(function (): void {
            Attendance::query()->delete();

            (new DemoAttendanceSeeder)->run();
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Demo attendance data has been reset to a clean testing state.');
    }
}
