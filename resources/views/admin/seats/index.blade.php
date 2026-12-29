<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Management | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .seat-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            flex-shrink: 0;
            border-radius: 0.5rem;
            transition: transform 150ms ease, filter 150ms ease, box-shadow 150ms ease;
        }

        .seat-btn:hover {
            transform: translateY(-2px);
        }

        .seat-btn:focus-visible {
            outline: 2px solid #818cf8;
            outline-offset: 2px;
        }

        .seat-btn[aria-pressed="true"] {
            box-shadow: 0 0 0 2px #020617, 0 0 0 4px #818cf8;
            transform: scale(1.08);
            z-index: 1;
        }

        /* Active seat: crisp filled cinema armchair */
        .seat-btn[data-status="active"] .seat-back {
            fill: #e2e8f0;
        }

        .seat-btn[data-status="active"] .seat-arm,
        .seat-btn[data-status="active"] .seat-base {
            fill: #cbd5e1;
        }

        .seat-btn[data-status="active"] .seat-num {
            color: #0f172a;
        }

        .seat-btn[data-status="active"]:hover .seat-back {
            fill: #f8fafc;
        }

        /* Inactive seat: dark interior with red outline */
        .seat-btn[data-status="inactive"] .seat-back,
        .seat-btn[data-status="inactive"] .seat-arm,
        .seat-btn[data-status="inactive"] .seat-base {
            fill: rgba(239, 68, 68, 0.12);
            stroke: #ef4444;
            stroke-width: 1.75;
        }

        .seat-btn[data-status="inactive"] .seat-num {
            color: #fca5a5;
        }

        @media (prefers-reduced-motion: reduce) {
            .seat-btn {
                transition: none;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-violet-900 p-8 text-white shadow-xl">

            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

                <div>
                    <a href="{{ auth()->user()->role === 'super_admin'
                        ? route('super_admin.dashboard')
                        : route('admin.dashboard') }}"
                        class="mb-5 inline-flex items-center gap-2 text-sm text-indigo-200 transition hover:text-white">
                        <span>&larr;</span> Back to Dashboard
                    </a>

                    <p class="mb-2 text-sm font-semibold uppercase tracking-[0.2em] text-indigo-300">
                        CineBook Administration
                    </p>

                    <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Seat Management
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300">
                        Pick a hall to view its cinema seat layout, click any seat to toggle Active/Inactive, or generate seats for an empty hall.
                    </p>
                </div>

                <a href="{{ route('seats.create', $selectedHall && $selectedHall->seats_count === 0 ? ['hall_id' => $selectedHall->id] : []) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 font-semibold text-indigo-950 shadow-lg transition hover:-translate-y-0.5 hover:bg-indigo-50">
                    <span class="text-xl">+</span>
                    Generate Seats
                </a>

            </div>
        </div>

        <!-- Success Notification -->
        @if (session('success'))
        <div
            id="success-alert"
            role="status"
            aria-live="polite"
            class="mb-8 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-900 shadow-sm">

            <div>
                <p class="text-sm font-semibold text-emerald-900">
                    Success!
                </p>

                <p class="mt-0.5 text-sm text-emerald-700">
                    {{ session('success') }}
                </p>
            </div>

            <button
                type="button"
                aria-label="Dismiss success message"
                onclick="document.getElementById('success-alert')?.remove()"
                class="shrink-0 rounded-lg p-2 text-emerald-700 transition hover:bg-emerald-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                &times;
            </button>

        </div>
        @endif

        <!-- Error Notification -->
        @if (session('error'))
        <div
            id="error-alert"
            role="alert"
            aria-live="assertive"
            class="mb-8 flex items-center justify-between gap-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-900 shadow-sm">

            <div>
                <p class="text-sm font-semibold text-red-900">
                    Unable to Complete!
                </p>

                <p class="mt-1 text-sm text-red-700">
                    {{ session('error') }}
                </p>
            </div>

            <button
                type="button"
                aria-label="Dismiss error message"
                onclick="document.getElementById('error-alert')?.remove()"
                class="shrink-0 rounded-lg p-2 text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                &times;
            </button>

        </div>
        @endif

        <!-- Validation Error Notification -->
        @if ($errors->any())
            @php
                $validationErrors = array_values(array_unique($errors->all()));
            @endphp
        <div
            id="validation-error-alert"
            role="alert"
            aria-live="assertive"
            class="mb-8 flex items-center justify-between gap-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-900 shadow-sm">

            <div>
                <p class="text-sm font-semibold text-red-900">
                    Unable to Complete!
                </p>

                @if (count($validationErrors) === 1)
                    <p class="mt-1 text-sm text-red-700">
                        {{ $validationErrors[0] }}
                    </p>
                @else
                    <ul class="mt-1 list-disc space-y-1 pl-5 text-sm text-red-700">
                        @foreach ($validationErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <button
                type="button"
                aria-label="Dismiss validation error message"
                onclick="document.getElementById('validation-error-alert')?.remove()"
                class="shrink-0 rounded-lg p-2 text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                &times;
            </button>

        </div>
        @endif

        <!-- Overall Statistics -->
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Seats
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-slate-900">
                            {{ $totalSeats }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            Across {{ $halls->count() }} {{ $halls->count() === 1 ? 'hall' : 'halls' }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-100 text-2xl" aria-hidden="true">
                        💺
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Active Seats
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-emerald-600">
                            {{ $activeSeats }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            Available for booking
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-xl font-bold text-emerald-700" aria-hidden="true">
                        ✓
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Inactive Seats
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-red-600">
                            {{ $inactiveSeats }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            Maintenance or blocked
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-100 text-xl font-bold text-red-700" aria-hidden="true">
                        !
                    </div>
                </div>
            </div>

        </div>

        @if ($halls->isEmpty())
        <!-- No Halls Yet -->
        <div class="rounded-2xl border border-slate-200 bg-white px-6 py-20 text-center shadow-sm">
            <div class="mx-auto max-w-sm">
                <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-100 to-violet-100 text-4xl" aria-hidden="true">
                    🏛️
                </div>

                <h2 class="text-xl font-bold text-slate-900">
                    No cinema halls yet
                </h2>

                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Create a cinema hall first, then come back here to generate and manage its seats.
                </p>

                <a href="{{ route('halls.create') }}"
                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-indigo-700">
                    <span class="text-lg">+</span>
                    Add Your First Hall
                </a>
            </div>
        </div>
        @else

        <!-- Hall Selector Tabs -->
        <div class="mb-6">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">
                    Select a Hall
                </h2>

                <span class="text-xs text-slate-500">
                    {{ $halls->where('seats_count', 0)->count() }} empty {{ $halls->where('seats_count', 0)->count() === 1 ? 'hall' : 'halls' }}
                </span>
            </div>

            <div class="flex flex-wrap gap-3">
                @foreach ($halls as $hall)
                    @php
                        $isSelected = $selectedHall && $selectedHall->id === $hall->id;
                    @endphp
                    <a href="{{ route('seats.index', ['hall_id' => $hall->id]) }}"
                        @if ($isSelected) aria-current="page" @endif
                        class="group flex min-w-[210px] flex-1 flex-col justify-between rounded-2xl border p-4 text-left transition sm:max-w-[280px] sm:flex-none {{ $isSelected ? 'border-indigo-500 bg-indigo-50/70 shadow-sm ring-2 ring-indigo-200' : 'border-slate-200 bg-white hover:border-indigo-300 hover:bg-slate-50' }}">

                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold {{ $isSelected ? 'text-indigo-950' : 'text-slate-900' }}">
                                    {{ $hall->name }}
                                </p>
                                <p class="mt-0.5 truncate text-xs text-slate-500">
                                    {{ $hall->cinema->name ?? 'Unknown Cinema' }}
                                </p>
                            </div>

                            <span class="shrink-0 rounded-full bg-violet-100 px-2.5 py-0.5 text-[11px] font-semibold text-violet-700">
                                {{ $hall->screening_format }}
                            </span>
                        </div>

                        <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-200/70 pt-3 text-xs">
                            <span class="font-medium text-slate-600">
                                {{ $hall->seatType->name }} — ${{ number_format($hall->seatType->base_price, 2) }}
                            </span>

                            @if ($hall->seats_count === 0)
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 font-semibold text-amber-800">
                                    No seats
                                </span>
                            @else
                                <span class="font-semibold {{ $isSelected ? 'text-indigo-700' : 'text-slate-700' }}">
                                    {{ $hall->active_seats_count }}/{{ $hall->seats_count }} active
                                </span>
                            @endif
                        </div>

                    </a>
                @endforeach
            </div>
        </div>

        @if ($selectedHall)
        <!-- Selected Hall Workspace -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <!-- Workspace Header -->
            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-6 py-5 lg:flex-row lg:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 id="selected-hall-heading" class="text-xl font-bold text-slate-900">
                            {{ $selectedHall->name }}
                        </h2>

                        <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700">
                            {{ $selectedHall->screening_format }}
                        </span>

                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                            {{ $selectedHall->seatType->name }} — ${{ number_format($selectedHall->seatType->base_price, 2) }}
                        </span>
                    </div>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $selectedHall->cinema->name ?? 'Unknown Cinema' }} ·
                        {{ $selectedHall->seats_count }} {{ $selectedHall->seats_count === 1 ? 'seat' : 'seats' }} total
                        @if ($selectedHall->seats_count > 0)
                            ({{ $selectedHall->active_seats_count }} active, {{ $selectedHall->inactive_seats_count }} inactive)
                        @endif
                    </p>
                </div>

                @if ($seats->isNotEmpty())
                <!-- View Switcher -->
                <div class="inline-flex w-fit rounded-xl border border-slate-200 bg-slate-100 p-1" role="group" aria-label="Seat display mode">
                    <button
                        type="button"
                        id="tab-map-btn"
                        aria-pressed="{{ $activeView === 'map' ? 'true' : 'false' }}"
                        class="{{ $activeView === 'map'
                            ? 'rounded-lg bg-white px-4 py-2 text-xs font-semibold text-indigo-700 shadow-sm transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'
                            : 'rounded-lg px-4 py-2 text-xs font-semibold text-slate-600 transition hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600' }}">
                        Seat Map
                    </button>

                    <button
                        type="button"
                        id="tab-list-btn"
                        aria-pressed="{{ $activeView === 'list' ? 'true' : 'false' }}"
                        class="{{ $activeView === 'list'
                            ? 'rounded-lg bg-white px-4 py-2 text-xs font-semibold text-indigo-700 shadow-sm transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'
                            : 'rounded-lg px-4 py-2 text-xs font-semibold text-slate-600 transition hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600' }}">
                        List View
                    </button>
                </div>
                @endif
            </div>

            @if ($seats->isEmpty())
            <!-- Selected Hall Empty State -->
            <div class="px-6 py-20 text-center">
                <div class="mx-auto max-w-md">
                    <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-100 to-violet-100 text-4xl" aria-hidden="true">
                        💺
                    </div>

                    <h3 class="text-xl font-bold text-slate-900">
                        No seats generated for {{ $selectedHall->name }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        All generated seats for this hall will automatically inherit the
                        <span class="font-semibold text-slate-700">{{ $selectedHall->seatType->name }}</span>
                        seat type (${{ number_format($selectedHall->seatType->base_price, 2) }}) and start as Active.
                    </p>

                    <a href="{{ route('seats.create', ['hall_id' => $selectedHall->id]) }}"
                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-indigo-700">
                        <span class="text-lg">+</span>
                        Generate Seats for {{ $selectedHall->name }}
                    </a>
                </div>
            </div>
            @else

            <!-- ========== SEAT MAP VIEW ========== -->
            <div id="seat-map-panel" class="grid grid-cols-1 gap-6 p-4 sm:p-6 lg:grid-cols-12" @if ($activeView === 'list') hidden @endif>

                <!-- Dark Cinema Stage -->
                <div class="min-w-0 lg:col-span-8">
                    <div class="overflow-hidden rounded-2xl bg-slate-950 p-4 text-white shadow-inner sm:p-8">

                        <!-- Curved Screen -->
                        <div class="mx-auto mb-8 max-w-lg text-center">
                            <svg class="mx-auto h-8 w-full" viewBox="0 0 400 32" preserveAspectRatio="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="screen-arc-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#4f46e5" stop-opacity="0.35" />
                                        <stop offset="50%" stop-color="#a5b4fc" stop-opacity="1" />
                                        <stop offset="100%" stop-color="#4f46e5" stop-opacity="0.35" />
                                    </linearGradient>
                                </defs>
                                <path d="M 8 24 Q 200 2 392 24" fill="none" stroke="url(#screen-arc-grad)" stroke-width="4" stroke-linecap="round" />
                            </svg>

                            <p class="mt-1 text-xs font-bold uppercase tracking-[0.35em] text-indigo-200">
                                Screen
                            </p>
                        </div>

                        <!-- Scrollable Seat Grid -->
                        @php
                            $maxSeatNumber = (int) $seats->max('seat_number');
                        @endphp
                        <div tabindex="0" role="region" aria-label="Seat map for {{ $selectedHall->name }}" class="overflow-x-auto pb-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-400">
                            <div class="mx-auto flex w-max min-w-full flex-col gap-3">
                                @foreach ($seatRows as $rowLabel => $rowSeats)
                                @php
                                    $rowSeatsByNumber = $rowSeats->keyBy('seat_number');
                                @endphp
                                <div class="flex items-center justify-center gap-1.5 sm:gap-3">
                                    <!-- Left Row Label -->
                                    <span class="w-4 shrink-0 text-center text-xs font-bold text-slate-400 sm:w-6" aria-hidden="true">
                                        {{ $rowLabel }}
                                    </span>

                                    <!-- Row Seats -->
                                    <div class="flex items-center justify-center gap-1 sm:gap-2">
                                        @for ($seatNumber = 1; $seatNumber <= $maxSeatNumber; $seatNumber++)
                                            @php
                                                $seat = $rowSeatsByNumber->get($seatNumber);
                                            @endphp

                                            @if ($seat)
                                                @php
                                                    $label = $seat->seat_row . $seat->seat_number;
                                                    $statusText = $seat->status === 'active' ? 'Active' : 'Inactive';
                                                    $bookingNote = $seat->booking_seats_exists ? ', has booking history' : '';
                                                @endphp
                                                <button
                                                    type="button"
                                                    class="seat-btn"
                                                    data-seat-id="{{ $seat->id }}"
                                                    data-status="{{ $seat->status }}"
                                                    aria-pressed="false"
                                                    aria-label="Seat {{ $label }}, {{ $statusText }}{{ $bookingNote }}"
                                                    title="Seat {{ $label }} — {{ $statusText }}{{ $seat->booking_seats_exists ? ' (Has bookings)' : '' }}">

                                                    <svg class="h-10 w-10" viewBox="0 0 40 40" aria-hidden="true">
                                                        <rect x="7" y="4" width="26" height="23" rx="6" class="seat-back" />
                                                        <rect x="3" y="14" width="6" height="17" rx="3" class="seat-arm" />
                                                        <rect x="31" y="14" width="6" height="17" rx="3" class="seat-arm" />
                                                        <rect x="7" y="25" width="26" height="8" rx="3" class="seat-base" />
                                                    </svg>

                                                    <span class="seat-num pointer-events-none absolute top-[9px] text-[11px] font-bold leading-none">
                                                        {{ $seat->seat_number }}
                                                    </span>

                                                    @if ($seat->booking_seats_exists)
                                                        <span class="absolute -top-0.5 -right-0.5 h-2.5 w-2.5 rounded-full bg-amber-400 ring-2 ring-slate-950" aria-hidden="true"></span>
                                                    @endif
                                                </button>
                                            @else
                                                <span class="h-10 w-10 shrink-0" aria-hidden="true"></span>
                                            @endif
                                        @endfor
                                    </div>

                                    <!-- Right Row Label -->
                                    <span class="w-4 shrink-0 text-center text-xs font-bold text-slate-400 sm:w-6" aria-hidden="true">
                                        {{ $rowLabel }}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Legend -->
                        <div class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-3 border-t border-slate-800 pt-5 text-xs text-slate-300">
                            <div class="flex items-center gap-2">
                                <svg class="h-6 w-6" viewBox="0 0 40 40" aria-hidden="true">
                                    <rect x="7" y="4" width="26" height="23" rx="6" fill="#e2e8f0" />
                                    <rect x="3" y="14" width="6" height="17" rx="3" fill="#cbd5e1" />
                                    <rect x="31" y="14" width="6" height="17" rx="3" fill="#cbd5e1" />
                                    <rect x="7" y="25" width="26" height="8" rx="3" fill="#cbd5e1" />
                                </svg>
                                <span>Active</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <svg class="h-6 w-6" viewBox="0 0 40 40" aria-hidden="true">
                                    <rect x="7" y="4" width="26" height="23" rx="6" fill="rgba(239,68,68,0.12)" stroke="#ef4444" stroke-width="2" />
                                    <rect x="3" y="14" width="6" height="17" rx="3" fill="rgba(239,68,68,0.12)" stroke="#ef4444" stroke-width="2" />
                                    <rect x="31" y="14" width="6" height="17" rx="3" fill="rgba(239,68,68,0.12)" stroke="#ef4444" stroke-width="2" />
                                    <rect x="7" y="25" width="26" height="8" rx="3" fill="rgba(239,68,68,0.12)" stroke="#ef4444" stroke-width="2" />
                                </svg>
                                <span>Inactive</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="inline-block h-4 w-4 rounded border-2 border-indigo-400 bg-slate-800" aria-hidden="true"></span>
                                <span>Selected</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="inline-block h-2.5 w-2.5 rounded-full bg-amber-400" aria-hidden="true"></span>
                                <span>Has Bookings</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Seat Inspector Panel -->
                <div class="lg:col-span-4">
                    <div id="seat-inspector" class="rounded-2xl border border-slate-200 bg-slate-50 p-6 lg:sticky lg:top-6" aria-live="polite">

                        <!-- Default Placeholder State -->
                        <div id="inspector-empty" class="text-center">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl" aria-hidden="true">
                                👆
                            </div>

                            <h3 class="text-base font-bold text-slate-900">
                                Select a Seat
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                Click any seat on the map to inspect its details, switch between Active and Inactive in one click, or delete it.
                            </p>

                            <div class="mt-5 space-y-2.5 rounded-xl border border-slate-200 bg-white p-4 text-left text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">Rows</span>
                                    @php
                                        $firstRowLabel = $seatRows->keys()->first();
                                        $lastRowLabel = $seatRows->keys()->last();
                                    @endphp
                                    <span class="font-semibold text-slate-900">
                                        {{ $firstRowLabel === $lastRowLabel ? $firstRowLabel : $firstRowLabel . '–' . $lastRowLabel }} ({{ $seatRows->count() }})
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">Hall Seat Type</span>
                                    <span class="font-semibold text-slate-900">
                                        {{ $selectedHall->seatType->name }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">Base Price</span>
                                    <span class="font-semibold text-slate-900">
                                        ${{ number_format($selectedHall->seatType->base_price, 2) }}
                                    </span>
                                </div>
                            </div>

                            <a href="{{ route('halls.edit', $selectedHall) }}"
                                class="mt-4 inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                                Edit Hall Settings
                            </a>
                        </div>

                        <!-- Selected Seat Details State -->
                        <div id="inspector-detail" hidden>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div id="inspector-badge" class="flex h-12 min-w-12 items-center justify-center rounded-xl bg-gradient-to-br from-slate-800 to-indigo-900 px-2 text-base font-bold text-white shadow-sm">
                                        A1
                                    </div>

                                    <div>
                                        <h3 id="inspector-title" class="text-lg font-bold text-slate-900">
                                            Seat A1
                                        </h3>

                                        <p id="inspector-seat-id" class="text-xs text-slate-500">
                                            Seat ID: #1
                                        </p>
                                    </div>
                                </div>

                                <span id="inspector-status-pill" class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Active
                                </span>
                            </div>

                            <dl class="mt-5 space-y-2.5 rounded-xl border border-slate-200 bg-white p-4 text-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-500">Cinema</dt>
                                    <dd id="inspector-cinema" class="font-medium text-slate-900 text-right"></dd>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-500">Hall</dt>
                                    <dd id="inspector-hall" class="font-medium text-slate-900 text-right"></dd>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-500">Seat Type</dt>
                                    <dd id="inspector-seat-type" class="font-medium text-slate-900 text-right"></dd>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-slate-500">Row / Number</dt>
                                    <dd id="inspector-position" class="font-medium text-slate-900 text-right"></dd>
                                </div>
                            </dl>

                            <p class="mt-3 text-xs leading-5 text-slate-500">
                                Seat type and base price are inherited from the hall and cannot be changed per seat.
                            </p>

                            <!-- Booking History Warning -->
                            <div id="inspector-booking-warning" hidden class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-5 text-amber-900">
                                This seat has booking history, so it is protected from deletion. You can still mark it Active or Inactive.
                            </div>

                            <!-- Quick Actions -->
                            <div class="mt-5 space-y-2.5">
                                <form id="inspector-toggle-form" method="POST" action="">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" id="inspector-toggle-status" value="inactive">

                                    <button
                                        type="submit"
                                        id="inspector-toggle-btn"
                                        class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                        Mark as Inactive
                                    </button>
                                </form>

                                <a id="inspector-edit-link" href="#"
                                    class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                                    Open Full Edit Page
                                </a>

                                <form id="inspector-delete-form" method="POST" action=""
                                    onsubmit="return confirm('Are you sure you want to delete this seat?');">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        id="inspector-delete-btn"
                                        class="w-full rounded-xl bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                        Delete Seat
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- ========== LIST VIEW ========== -->
            @php
                $visibleListCount = $activeStatusFilter === 'all'
                    ? $seats->count()
                    : $seats->where('status', $activeStatusFilter)->count();
            @endphp
            <div id="seat-list-panel" data-initial-view="{{ $activeView }}" data-initial-filter="{{ $activeStatusFilter }}" @if ($activeView !== 'list') hidden @endif>
                <!-- Status Filter Pills -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-4">
                    <h3 id="seat-list-heading" class="text-sm font-semibold text-slate-700">
                        Seats in {{ $selectedHall->name }}
                    </h3>

                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter seats by status">
                        <button type="button" data-filter="all" aria-pressed="{{ $activeStatusFilter === 'all' ? 'true' : 'false' }}"
                            class="{{ $activeStatusFilter === 'all'
                                ? 'list-filter-btn rounded-full bg-indigo-600 px-3.5 py-1.5 text-xs font-semibold text-white transition'
                                : 'list-filter-btn rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-100' }}">
                            All ({{ $seats->count() }})
                        </button>

                        <button type="button" data-filter="active" aria-pressed="{{ $activeStatusFilter === 'active' ? 'true' : 'false' }}"
                            class="{{ $activeStatusFilter === 'active'
                                ? 'list-filter-btn rounded-full bg-indigo-600 px-3.5 py-1.5 text-xs font-semibold text-white transition'
                                : 'list-filter-btn rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-100' }}">
                            Active ({{ $selectedHall->active_seats_count }})
                        </button>

                        <button type="button" data-filter="inactive" aria-pressed="{{ $activeStatusFilter === 'inactive' ? 'true' : 'false' }}"
                            class="{{ $activeStatusFilter === 'inactive'
                                ? 'list-filter-btn rounded-full bg-indigo-600 px-3.5 py-1.5 text-xs font-semibold text-white transition'
                                : 'list-filter-btn rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-100' }}">
                            Inactive ({{ $selectedHall->inactive_seats_count }})
                        </button>
                    </div>
                </div>

                <div tabindex="0" role="region" aria-labelledby="seat-list-heading" class="overflow-x-auto focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-600">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Seat
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Row / Number
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Seat Type
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($seats as $seat)
                            <tr class="seat-list-row transition duration-200 hover:bg-indigo-50/40" data-status="{{ $seat->status }}" @if ($activeStatusFilter !== 'all' && $seat->status !== $activeStatusFilter) hidden @endif>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 min-w-10 items-center justify-center rounded-lg bg-gradient-to-br from-slate-800 to-indigo-900 px-2 text-xs font-bold text-white">
                                            {{ $seat->seat_row }}{{ $seat->seat_number }}
                                        </span>

                                        <div>
                                            <p class="font-bold text-slate-900">
                                                Seat {{ $seat->seat_row }}{{ $seat->seat_number }}
                                            </p>
                                            <p class="text-xs text-slate-400">
                                                ID: #{{ $seat->id }}
                                                @if ($seat->booking_seats_exists)
                                                    · Has bookings
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                    Row {{ $seat->seat_row }}, No. {{ $seat->seat_number }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700">
                                        {{ $selectedHall->seatType->name }}
                                    </span>
                                    <span class="ml-1.5 text-xs text-slate-500">
                                        — ${{ number_format($selectedHall->seatType->base_price, 2) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($seat->status === 'active')
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Active
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <form action="{{ route('seats.update', $seat) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="{{ $seat->status === 'active' ? 'inactive' : 'active' }}">
                                            <input type="hidden" name="view" value="list">
                                            <input type="hidden" name="status_filter" class="list-status-filter-input" value="{{ $activeStatusFilter }}">
                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">
                                                {{ $seat->status === 'active' ? 'Set Inactive' : 'Set Active' }}
                                            </button>
                                        </form>

                                        <a href="{{ route('seats.edit', $seat) }}"
                                            class="inline-flex items-center justify-center rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                            Edit
                                        </a>

                                        @if ($seat->booking_seats_exists)
                                            <button type="button"
                                                disabled
                                                title="Cannot delete a seat with booking history."
                                                aria-label="Cannot delete Seat {{ $seat->seat_row }}{{ $seat->seat_number }} because it has booking history."
                                                class="inline-flex cursor-not-allowed items-center justify-center rounded-lg bg-slate-200 px-3 py-2 text-xs font-semibold text-slate-500">
                                                Delete
                                            </button>
                                        @else
                                            <form action="{{ route('seats.destroy', $seat) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this seat?');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="view" value="list">
                                                <input type="hidden" name="status_filter" class="list-status-filter-input" value="{{ $activeStatusFilter }}">
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                            <tr id="seat-list-empty-filter" @if ($visibleListCount > 0) hidden @endif>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No seats match the selected status filter.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Serialized Seat Data for the Inspector -->
            @php
                $seatPayload = $seats->mapWithKeys(function ($seat) use ($selectedHall) {
                    return [
                        $seat->id => [
                            'id' => $seat->id,
                            'label' => $seat->seat_row . $seat->seat_number,
                            'row' => $seat->seat_row,
                            'number' => $seat->seat_number,
                            'status' => $seat->status,
                            'hasBookings' => (bool) $seat->booking_seats_exists,
                            'cinema' => $selectedHall->cinema->name ?? 'Unknown Cinema',
                            'hall' => $selectedHall->name,
                            'seatType' => $selectedHall->seatType->name . ' — $' . number_format($selectedHall->seatType->base_price, 2),
                            'updateUrl' => route('seats.update', $seat),
                            'editUrl' => route('seats.edit', $seat),
                            'destroyUrl' => route('seats.destroy', $seat),
                        ],
                    ];
                });
            @endphp
            <script type="application/json" id="seats-map-data">@json($seatPayload)</script>
            @endif

            <!-- Workspace Footer -->
            @php
                $footerTotal = $selectedHall->seats_count;
                $footerSeatWord = $footerTotal === 1 ? 'seat' : 'seats';
                $footerVisible = match ($activeStatusFilter) {
                    'active' => $selectedHall->active_seats_count,
                    'inactive' => $selectedHall->inactive_seats_count,
                    default => $footerTotal,
                };
                $showFilteredFooter = $activeView === 'list' && $activeStatusFilter !== 'all';
            @endphp
            <div class="flex flex-col justify-between gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center">
                <p
                    id="workspace-footer-count"
                    class="text-xs text-slate-500"
                    data-hall-name="{{ $selectedHall->name }}"
                    data-total-seats="{{ $footerTotal }}"
                    data-active-seats="{{ $selectedHall->active_seats_count }}"
                    data-inactive-seats="{{ $selectedHall->inactive_seats_count }}">
                    @if ($showFilteredFooter)
                        Showing {{ $selectedHall->name }} · {{ $footerVisible }} of {{ $footerTotal }} {{ $footerSeatWord }} ({{ $activeStatusFilter }})
                    @else
                        Showing {{ $selectedHall->name }} · {{ $footerTotal }} {{ $footerSeatWord }}
                    @endif
                </p>

                <p class="text-xs font-medium text-slate-400">
                    CineBook Seat Management
                </p>
            </div>

        </div>
        @endif
        @endif

        <!-- Footer Note -->
        <div class="mt-6 text-center">
            <p class="text-xs text-slate-400">
                © {{ date('Y') }} CineBook. Administration Panel.
            </p>
        </div>

    </div>

    <script>
        (() => {
            const dataEl = document.getElementById('seats-map-data');
            if (!dataEl) return;

            const seatsData = JSON.parse(dataEl.textContent || '{}');
            const seatButtons = document.querySelectorAll('.seat-btn');

            // Inspector elements
            const emptyPanel = document.getElementById('inspector-empty');
            const detailPanel = document.getElementById('inspector-detail');
            const badgeEl = document.getElementById('inspector-badge');
            const titleEl = document.getElementById('inspector-title');
            const seatIdEl = document.getElementById('inspector-seat-id');
            const statusPillEl = document.getElementById('inspector-status-pill');
            const cinemaEl = document.getElementById('inspector-cinema');
            const hallEl = document.getElementById('inspector-hall');
            const seatTypeEl = document.getElementById('inspector-seat-type');
            const positionEl = document.getElementById('inspector-position');
            const bookingWarningEl = document.getElementById('inspector-booking-warning');
            const toggleForm = document.getElementById('inspector-toggle-form');
            const toggleStatusInput = document.getElementById('inspector-toggle-status');
            const toggleBtn = document.getElementById('inspector-toggle-btn');
            const editLink = document.getElementById('inspector-edit-link');
            const deleteForm = document.getElementById('inspector-delete-form');
            const deleteBtn = document.getElementById('inspector-delete-btn');
            const inspectorCard = document.getElementById('seat-inspector');

            let selectedBtn = null;

            function selectSeat(button) {
                const seat = seatsData[button.dataset.seatId];
                if (!seat) return;

                if (selectedBtn) {
                    selectedBtn.setAttribute('aria-pressed', 'false');
                }
                button.setAttribute('aria-pressed', 'true');
                selectedBtn = button;

                badgeEl.textContent = seat.label;
                titleEl.textContent = 'Seat ' + seat.label;
                seatIdEl.textContent = 'Seat ID: #' + seat.id;
                cinemaEl.textContent = seat.cinema;
                hallEl.textContent = seat.hall;
                seatTypeEl.textContent = seat.seatType;
                positionEl.textContent = 'Row ' + seat.row + ', No. ' + seat.number;

                if (seat.status === 'active') {
                    statusPillEl.textContent = 'Active';
                    statusPillEl.className = 'rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700';
                    toggleStatusInput.value = 'inactive';
                    toggleBtn.textContent = 'Mark as Inactive';
                    toggleBtn.className = 'w-full rounded-xl bg-amber-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-700';
                } else {
                    statusPillEl.textContent = 'Inactive';
                    statusPillEl.className = 'rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700';
                    toggleStatusInput.value = 'active';
                    toggleBtn.textContent = 'Mark as Active';
                    toggleBtn.className = 'w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600';
                }

                bookingWarningEl.hidden = !seat.hasBookings;
                toggleForm.action = seat.updateUrl;
                editLink.href = seat.editUrl;
                deleteForm.action = seat.destroyUrl;

                if (seat.hasBookings) {
                    deleteBtn.disabled = true;
                    deleteBtn.className = 'w-full cursor-not-allowed rounded-xl bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-500';
                    deleteBtn.textContent = 'Delete Protected (Has Bookings)';
                } else {
                    deleteBtn.disabled = false;
                    deleteBtn.className = 'w-full rounded-xl bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600';
                    deleteBtn.textContent = 'Delete Seat';
                }

                emptyPanel.hidden = true;
                detailPanel.hidden = false;

                if (window.innerWidth < 1024 && inspectorCard) {
                    inspectorCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }

            seatButtons.forEach((btn) => {
                btn.addEventListener('click', () => selectSeat(btn));
            });

            // View Switcher (Seat Map / List View)
            const tabMapBtn = document.getElementById('tab-map-btn');
            const tabListBtn = document.getElementById('tab-list-btn');
            const mapPanel = document.getElementById('seat-map-panel');
            const listPanel = document.getElementById('seat-list-panel');
            const filterInputs = document.querySelectorAll('.list-status-filter-input');
            const footerCountEl = document.getElementById('workspace-footer-count');

            let currentView = listPanel?.dataset.initialView === 'list' ? 'list' : 'map';
            let currentFilter = listPanel?.dataset.initialFilter || 'all';

            function updateFooterCount() {
                if (!footerCountEl) return;
                const hallName = footerCountEl.dataset.hallName || '';
                const total = Number(footerCountEl.dataset.totalSeats || 0);
                const seatWord = total === 1 ? 'seat' : 'seats';

                if (currentView === 'list' && (currentFilter === 'active' || currentFilter === 'inactive')) {
                    const visible = currentFilter === 'active'
                        ? Number(footerCountEl.dataset.activeSeats || 0)
                        : Number(footerCountEl.dataset.inactiveSeats || 0);
                    footerCountEl.textContent = `Showing ${hallName} · ${visible} of ${total} ${seatWord} (${currentFilter})`;
                } else {
                    footerCountEl.textContent = `Showing ${hallName} · ${total} ${seatWord}`;
                }
            }

            const activeTabClass = 'rounded-lg bg-white px-4 py-2 text-xs font-semibold text-indigo-700 shadow-sm transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600';
            const inactiveTabClass = 'rounded-lg px-4 py-2 text-xs font-semibold text-slate-600 transition hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600';

            function syncUrlState() {
                const url = new URL(window.location.href);
                if (currentView === 'list') {
                    url.searchParams.set('view', 'list');
                    if (currentFilter === 'active' || currentFilter === 'inactive') {
                        url.searchParams.set('status_filter', currentFilter);
                    } else {
                        url.searchParams.delete('status_filter');
                    }
                } else {
                    url.searchParams.delete('view');
                    url.searchParams.delete('status_filter');
                }
                window.history.replaceState({}, '', url);
            }

            function showView(view) {
                currentView = view === 'list' ? 'list' : 'map';
                const isMap = currentView === 'map';
                mapPanel.hidden = !isMap;
                listPanel.hidden = isMap;
                tabMapBtn.setAttribute('aria-pressed', String(isMap));
                tabListBtn.setAttribute('aria-pressed', String(!isMap));
                tabMapBtn.className = isMap ? activeTabClass : inactiveTabClass;
                tabListBtn.className = isMap ? inactiveTabClass : activeTabClass;
                updateFooterCount();
                syncUrlState();
            }

            tabMapBtn?.addEventListener('click', () => showView('map'));
            tabListBtn?.addEventListener('click', () => showView('list'));

            // List View status filter
            const filterBtns = document.querySelectorAll('.list-filter-btn');
            const listRows = document.querySelectorAll('.seat-list-row');
            const emptyFilterRow = document.getElementById('seat-list-empty-filter');

            const activeFilterClass = 'list-filter-btn rounded-full bg-indigo-600 px-3.5 py-1.5 text-xs font-semibold text-white transition';
            const inactiveFilterClass = 'list-filter-btn rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-100';

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const filter = btn.dataset.filter;
                    currentFilter = filter === 'active' || filter === 'inactive' ? filter : 'all';

                    filterBtns.forEach((b) => {
                        const isActive = b === btn;
                        b.setAttribute('aria-pressed', String(isActive));
                        b.className = isActive ? activeFilterClass : inactiveFilterClass;
                    });

                    filterInputs.forEach((input) => {
                        input.value = currentFilter;
                    });

                    let visibleCount = 0;
                    listRows.forEach((row) => {
                        const show = currentFilter === 'all' || row.dataset.status === currentFilter;
                        row.hidden = !show;
                        if (show) visibleCount += 1;
                    });

                    if (emptyFilterRow) {
                        emptyFilterRow.hidden = visibleCount > 0;
                    }

                    updateFooterCount();
                    syncUrlState();
                });
            });
        })();
    </script>

</body>

</html>
