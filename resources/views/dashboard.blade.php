@extends('layouts.app')

@section('title', 'Attendance Station')

@php
    $isToday = $filterDate === now()->toDateString();
    $displayDate = \Illuminate\Support\Carbon::parse($filterDate)->format('D, d M Y');
    $siteBadge = 'inline-flex items-center gap-1 rounded-md bg-slate-50 px-2 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-200';
@endphp

@section('content')
    
    <div class="pt-8 sm:pt-10">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-indigo-600">Attendance station</p>
                <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Clocking &amp; daily attendance</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Select an employee to clock in or out. Every action is validated on the server and stored in MySQL against today's date.
                </p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                    <path d="M16 2v4M8 2v4M3 10h18"></path>
                </svg>
                {{ now()->format('l, d F Y') }} &middot; {{ config('app.timezone') }}
            </span>
        </div>
    </div>

    
    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total employees</p>
                <span class="flex h-9 w-9 flex-none items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-inset ring-indigo-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold tabular-nums text-slate-900">{{ $summary['total'] }}</p>
            <p class="mt-1 truncate text-xs text-slate-500">{{ $filterSite?->name ?? 'All sites' }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Clocked in</p>
                <span class="flex h-9 w-9 flex-none items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <path d="m10 17 5-5-5-5M15 12H3"></path>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold tabular-nums text-slate-900">{{ $summary['clocked_in'] }}</p>
            <p class="mt-1 truncate text-xs text-slate-500">On {{ $displayDate }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Clocked out</p>
                <span class="flex h-9 w-9 flex-none items-center justify-center rounded-xl bg-sky-50 text-sky-600 ring-1 ring-inset ring-sky-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <path d="m16 17 5-5-5-5M21 12H9"></path>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold tabular-nums text-slate-900">{{ $summary['clocked_out'] }}</p>
            <p class="mt-1 truncate text-xs text-slate-500">Completed on {{ $displayDate }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Not clocked in</p>
                <span class="flex h-9 w-9 flex-none items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold tabular-nums text-slate-900">{{ $summary['not_clocked_in'] }}</p>
            <p class="mt-1 truncate text-xs text-slate-500">Awaiting clock-in</p>
        </div>
    </div>

    
    <section class="mt-8" id="clock-station">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Clock in / clock out</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Choose an employee card to record today's attendance.</p>
                    @unless ($isToday)
                        <p class="mt-2 inline-flex items-center gap-1.5 rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-100">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v4M12 16h.01"></path><circle cx="12" cy="12" r="9"></circle></svg>
                            Viewing history for {{ $displayDate }}. Clock actions still apply to today.
                        </p>
                    @endunless
                </div>

                <div class="relative w-full sm:w-72">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <input type="search" id="employee-search" placeholder="Search name, ID or site..."
                        class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                </div>
            </div>

            <div class="p-4 sm:p-6">
                <div id="employee-grid" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($employees as $employee)
                        @include('partials.employee-card', ['employee' => $employee])
                    @endforeach
                </div>

                <p id="no-employees" class="hidden rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-10 text-center text-sm text-slate-500">
                    No employees match your search.
                </p>
            </div>
        </div>
    </section>

    
    <section class="mt-8">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-1 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Attendance history</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Filter by date and placement site. The summary above follows the same filters.</p>
                </div>
                <p class="text-sm text-slate-500">
                    <span class="font-semibold text-slate-900">{{ $history->count() }}</span> record(s)
                </p>
            </div>

            <div class="border-b border-slate-100 bg-slate-50/60 p-4 sm:p-5">
                <form method="GET" action="{{ route('dashboard') }}"
                    class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-end">
                    <div>
                        <label for="date" class="block text-xs font-medium text-slate-500">Date</label>
                        <input type="date" name="date" id="date" value="{{ $filterDate }}"
                            class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <div>
                        <label for="site_id" class="block text-xs font-medium text-slate-500">Placement site</label>
                        <select name="site_id" id="site_id"
                            class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            <option value="">All sites</option>
                            @foreach ($sites as $site)
                                <option value="{{ $site->id }}" @selected((string) $filterSiteId === (string) $site->id)>
                                    {{ $site->name }} ({{ $site->employees_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"></path>
                            </svg>
                            Apply filters
                        </button>
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3">Employee</th>
                            <th scope="col" class="px-5 py-3">Site</th>
                            <th scope="col" class="px-5 py-3">Date</th>
                            <th scope="col" class="px-5 py-3">Clock in</th>
                            <th scope="col" class="px-5 py-3">Clock out</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($history as $record)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 flex-none items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600">
                                            {{ $record->employee->initials }}
                                        </span>
                                        <div>
                                            <p class="font-medium text-slate-900">{{ $record->employee->full_name }}</p>
                                            <p class="font-mono text-xs text-slate-400">{{ $record->employee->employee_id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="{{ $siteBadge }}">{{ $record->employee->site->name }}</span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-600">{{ $record->attendance_date->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono tabular-nums text-slate-700">{{ $record->clock_in_time }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono tabular-nums {{ $record->clock_out_time ? 'text-slate-700' : 'text-slate-300' }}">
                                    {{ $record->clock_out_time ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <x-status-badge :status="$record->daily_status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14">
                                    <div class="flex flex-col items-center justify-center gap-2 text-center">
                                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                                <path d="M16 2v4M8 2v4M3 10h18"></path>
                                            </svg>
                                        </span>
                                        <p class="text-sm font-medium text-slate-600">No attendance records for these filters.</p>
                                        <p class="text-xs text-slate-400">Try a different date, choose another site, or clock an employee in.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            
            <div class="space-y-3 p-4 md:hidden">
                @forelse ($history as $record)
                    <article class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 flex-none items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600">
                                    {{ $record->employee->initials }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-slate-900">{{ $record->employee->full_name }}</p>
                                    <p class="font-mono text-xs text-slate-400">{{ $record->employee->employee_id }}</p>
                                </div>
                            </div>
                            <x-status-badge :status="$record->daily_status" class="flex-none" />
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="{{ $siteBadge }}">{{ $record->employee->site->name }}</span>
                            <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                                <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                    <path d="M16 2v4M8 2v4M3 10h18"></path>
                                </svg>
                                {{ $record->attendance_date->format('d M Y') }}
                            </span>
                        </div>

                        <dl class="mt-3 grid grid-cols-3 gap-2 rounded-xl bg-slate-50/80 p-3 text-xs">
                            <div>
                                <dt class="text-slate-400">Clock in</dt>
                                <dd class="mt-0.5 font-mono font-semibold tabular-nums text-slate-800">{{ $record->clock_in_time }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-400">Clock out</dt>
                                <dd class="mt-0.5 font-mono font-semibold tabular-nums {{ $record->clock_out_time ? 'text-slate-800' : 'text-slate-300' }}">
                                    {{ $record->clock_out_time ?? '—' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-slate-400">Duration</dt>
                                <dd class="mt-0.5 font-semibold text-slate-800">{{ $record->duration ?? '—' }}</dd>
                            </div>
                        </dl>
                    </article>
                @empty
                    <div class="flex flex-col items-center justify-center gap-2 rounded-2xl border border-dashed border-slate-200 px-4 py-12 text-center">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                <path d="M16 2v4M8 2v4M3 10h18"></path>
                            </svg>
                        </span>
                        <p class="text-sm font-medium text-slate-600">No attendance records for these filters.</p>
                        <p class="text-xs text-slate-400">Try a different date, choose another site, or clock an employee in.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            var input = document.getElementById('employee-search');
            var cards = Array.prototype.slice.call(document.querySelectorAll('[data-employee-card]'));
            var empty = document.getElementById('no-employees');

            if (!input) {
                return;
            }

            var apply = function () {
                var query = input.value.trim().toLowerCase();
                var shown = 0;

                cards.forEach(function (card) {
                    var haystack = (card.getAttribute('data-search') || '').toLowerCase();
                    var matches = haystack.indexOf(query) !== -1;
                    card.classList.toggle('hidden', !matches);
                    if (matches) {
                        shown++;
                    }
                });

                if (empty) {
                    empty.classList.toggle('hidden', shown !== 0);
                }
            };

            input.addEventListener('input', apply);
        })();
    </script>
@endpush