@php
    $attendance = $employee->todayAttendance;
    $status = $employee->daily_status;
@endphp

<article
    class="employee-card group flex flex-col rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-150 hover:border-slate-300 hover:shadow-md"
    data-employee-card
    data-search="{{ mb_strtolower($employee->full_name.' '.$employee->employee_id.' '.$employee->site->name) }}">

    <div class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            <span class="flex h-11 w-11 flex-none items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-semibold text-white shadow-sm">
                {{ $employee->initials }}
            </span>
            <div class="min-w-0">
                <p class="truncate font-semibold leading-tight text-slate-900">{{ $employee->full_name }}</p>
                <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $employee->employee_id }}</p>
            </div>
        </div>
        <x-status-badge :status="$status" class="flex-none" />
    </div>

    <div class="mt-3">
        <span class="inline-flex max-w-full items-center gap-1.5 rounded-lg bg-slate-50 px-2 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-200">
            <svg class="h-3.5 w-3.5 flex-none text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
                <circle cx="12" cy="10" r="3"></circle>
            </svg>
            <span class="truncate">{{ $employee->site->name }}</span>
        </span>
    </div>

    <dl class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-slate-50/80 p-3 text-xs">
        <div>
            <dt class="text-slate-400">Clock in</dt>
            <dd class="mt-0.5 font-semibold tabular-nums {{ $attendance ? 'text-slate-800' : 'text-slate-300' }}">
                {{ $attendance?->clock_in_time ?? '—' }}
            </dd>
        </div>
        <div>
            <dt class="text-slate-400">Clock out</dt>
            <dd class="mt-0.5 font-semibold tabular-nums {{ $attendance?->clock_out_time ? 'text-slate-800' : 'text-slate-300' }}">
                {{ $attendance?->clock_out_time ?? '—' }}
            </dd>
        </div>
    </dl>

    <div class="mt-4">
        @if ($status === 'not_clocked_in')
            <form method="POST" action="{{ route('attendance.clock-in', $employee) }}">
                @csrf
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 active:scale-[.99]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <path d="m10 17 5-5-5-5M15 12H3"></path>
                    </svg>
                    Clock in now
                </button>
            </form>
        @elseif ($status === 'clocked_in')
            <form method="POST" action="{{ route('attendance.clock-out', $employee) }}">
                @csrf
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2 active:scale-[.99]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <path d="m16 17 5-5-5-5M21 12H9"></path>
                    </svg>
                    Clock out now
                </button>
            </form>
        @else
            <div class="flex items-center justify-center gap-2 rounded-xl bg-slate-100 px-4 py-3 text-sm font-medium text-slate-500">
                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5"></path>
                </svg>
                <span>Completed today</span>
                @if ($attendance?->duration)
                    <span class="rounded-md bg-white px-1.5 py-0.5 text-xs font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">{{ $attendance->duration }}</span>
                @endif
            </div>
        @endif
    </div>
</article>
