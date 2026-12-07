<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Attendance Station') &middot; {{ config('app.name') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <style>
        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        @keyframes toast-in {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes modal-in {
            from { opacity: 0; transform: translateY(10px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .toast-enter { animation: toast-in .28s ease-out both; }
        .modal-enter { animation: modal-in .22s ease-out both; }

        @media (prefers-reduced-motion: reduce) {
            .toast-enter, .modal-enter { animation: none; }
        }
    </style>
</head>
<body class="min-h-full bg-slate-50 text-slate-800 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm ring-1 ring-inset ring-indigo-500/30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v5l3 2"></path>
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                        <span class="block text-xs text-slate-500">Site attendance</span>
                    </span>
                </a>

                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-500 shadow-sm sm:flex">
                        <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                            <path d="M16 2v4M8 2v4M3 10h18"></path>
                        </svg>
                        <span>{{ now()->format('D, d M Y') }}</span>
                        <span class="h-4 w-px bg-slate-200"></span>
                        <span class="font-semibold tabular-nums text-slate-800" id="live-clock" data-tz="{{ config('app.timezone') }}">{{ now()->format('H:i:s') }}</span>
                    </div>

                    <button type="button" id="open-reset-modal"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400 focus-visible:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 2v6h6"></path>
                            <path d="M3 8a9 9 0 1 0 3.5-4.6"></path>
                        </svg>
                        <span class="hidden sm:inline">Reset demo data</span>
                        <span class="sm:hidden">Reset</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200/70 bg-white/60">
        <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-6 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>{{ config('app.name') }} &middot; Outsourced employee attendance by placement site.</p>
            <p>Times recorded in <span class="font-medium text-slate-500">{{ config('app.timezone') }}</span></p>
        </div>
    </footer>

    
    <div id="toast-container" class="pointer-events-none fixed inset-x-0 top-20 z-[60] flex flex-col items-center gap-2 px-4 sm:items-end sm:pr-6">
        @if (session('success'))
            <div class="toast-enter pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 shadow-lg" role="alert" data-toast>
                <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-emerald-500 text-white">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                </span>
                <p class="flex-1 text-sm font-medium leading-5">{{ session('success') }}</p>
                <button type="button" data-toast-close class="-mr-1 rounded-md p-1 text-emerald-500 transition hover:bg-emerald-100 hover:text-emerald-700" aria-label="Dismiss">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        @if (session('warning'))
            <div class="toast-enter pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-800 shadow-lg" role="alert" data-toast>
                <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-amber-500 text-white">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v4M12 16h.01"></path></svg>
                </span>
                <p class="flex-1 text-sm font-medium leading-5">{{ session('warning') }}</p>
                <button type="button" data-toast-close class="-mr-1 rounded-md p-1 text-amber-500 transition hover:bg-amber-100 hover:text-amber-700" aria-label="Dismiss">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="toast-enter pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 shadow-lg" role="alert" data-toast>
                <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-red-500 text-white">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v4M12 16h.01"></path></svg>
                </span>
                <p class="flex-1 text-sm font-medium leading-5">{{ session('error') }}</p>
                <button type="button" data-toast-close class="-mr-1 rounded-md p-1 text-red-500 transition hover:bg-red-100 hover:text-red-700" aria-label="Dismiss">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="toast-enter pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 shadow-lg" role="alert" data-toast>
                <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-red-500 text-white">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v4M12 16h.01"></path></svg>
                </span>
                <p class="flex-1 text-sm font-medium leading-5">{{ $errors->first() }}</p>
                <button type="button" data-toast-close class="-mr-1 rounded-md p-1 text-red-500 transition hover:bg-red-100 hover:text-red-700" aria-label="Dismiss">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif
    </div>

    
    <div id="reset-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="reset-modal-title">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-reset-cancel></div>
        <div class="modal-enter relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-900/5">
            <div class="p-6">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-inset ring-red-100">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"></path>
                            <path d="M12 9v4M12 17h.01"></path>
                        </svg>
                    </span>
                    <div>
                        <h3 id="reset-modal-title" class="text-base font-semibold text-slate-900">Reset demo attendance data?</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-500">
                            This permanently deletes every attendance record and restores the default sample for today.
                            Employees and sites are kept. This action cannot be undone.
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col-reverse gap-2 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
                <button type="button" data-reset-cancel
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2">
                    Cancel
                </button>
                <form method="POST" action="{{ route('demo.reset') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 2v6h6"></path>
                            <path d="M3 8a9 9 0 1 0 3.5-4.6"></path>
                        </svg>
                        Yes, reset data
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            
            document.querySelectorAll('[data-toast]').forEach(function (toast) {
                var dismiss = function () {
                    toast.style.transition = 'opacity .25s ease, transform .25s ease';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-6px)';
                    window.setTimeout(function () { toast.remove(); }, 260);
                };

                var close = toast.querySelector('[data-toast-close]');
                if (close) {
                    close.addEventListener('click', dismiss);
                }

                window.setTimeout(dismiss, 6000);
            });

            
            var modal = document.getElementById('reset-modal');
            var openBtn = document.getElementById('open-reset-modal');

            var showModal = function () {
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            var hideModal = function () {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            if (openBtn) {
                openBtn.addEventListener('click', showModal);
            }

            if (modal) {
                modal.querySelectorAll('[data-reset-cancel]').forEach(function (el) {
                    el.addEventListener('click', hideModal);
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    hideModal();
                }
            });

            
            var clock = document.getElementById('live-clock');
            if (clock) {
                var timezone = clock.dataset.tz || 'UTC';
                var tick = function () {
                    try {
                        clock.textContent = new Intl.DateTimeFormat('en-GB', {
                            hour: '2-digit', minute: '2-digit', second: '2-digit',
                            hour12: false, timeZone: timezone,
                        }).format(new Date());
                    } catch (e) {
                        clock.textContent = new Date().toLocaleTimeString('en-GB');
                    }
                };
                tick();
                window.setInterval(tick, 1000);
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
