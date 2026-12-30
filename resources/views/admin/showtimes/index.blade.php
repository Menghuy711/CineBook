<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Showtime Management | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                        Showtime Management
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300">
                        Manage movie schedules, screening halls, dates, and showtimes.
                    </p>
                </div>

                <a href="{{ route('showtimes.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 font-semibold text-indigo-950 shadow-lg transition hover:-translate-y-0.5 hover:bg-indigo-50">
                    <span class="text-xl">+</span>
                    Add New Showtime
                </a>

            </div>
        </div>

        <!-- Success Notification -->
        @if (session('success'))
        <div id="success-alert"
            role="status"
            aria-live="polite"
            class="mb-8 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-900 shadow-sm">

            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    ✓
                </div>

                <div>
                    <p class="text-sm font-semibold text-emerald-900">Success!</p>
                    <p class="mt-0.5 text-sm text-emerald-700">
                        {{ session('success') }}
                    </p>
                </div>
            </div>

            <button type="button"
                aria-label="Dismiss success message"
                onclick="document.getElementById('success-alert')?.remove()"
                class="shrink-0 rounded-lg p-2 text-emerald-700 transition hover:bg-emerald-100">
                &times;
            </button>
        </div>
        @endif

        <!-- Error Notification -->
        @if (session('error'))
        <div id="error-alert"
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

            <button type="button"
                aria-label="Dismiss error message"
                onclick="document.getElementById('error-alert')?.remove()"
                class="shrink-0 rounded-lg p-2 text-red-700 transition hover:bg-red-100">
                &times;
            </button>
        </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
        <div id="validation-error-alert"
            role="alert"
            aria-live="assertive"
            class="mb-8 flex items-start justify-between gap-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-900 shadow-sm">
            <div>
                <p class="text-sm font-semibold">Please check the following:</p>

                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <button type="button"
                aria-label="Dismiss validation error message"
                onclick="document.getElementById('validation-error-alert')?.remove()"
                class="shrink-0 rounded-lg p-2 text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-400">
                &times;
            </button>
        </div>
        @endif

        <!-- Statistics -->
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Showtimes</p>

                        <h2 class="mt-2 text-3xl font-bold text-slate-900">
                            {{ $showtimes->count() }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            All screening schedules
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl">
                        🎟️
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Scheduled</p>

                        <h2 class="mt-2 text-3xl font-bold text-emerald-600">
                            {{ $showtimes->where('status', 'scheduled')->count() }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            Active screening schedules
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-2xl">
                        ✓
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Cancelled</p>

                        <h2 class="mt-2 text-3xl font-bold text-red-600">
                            {{ $showtimes->where('status', 'cancelled')->count() }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            Cancelled screening schedules
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-100 text-2xl">
                        ✕
                    </div>
                </div>
            </div>

        </div>

        <!-- Showtime Table Card -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <!-- Table Header -->
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-6 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-xl font-bold text-slate-900">
                        All Showtimes
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        View and manage your cinema screening schedules.
                    </p>
                </div>

                <span class="w-fit rounded-full bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700">
                    {{ $showtimes->count() }} {{ \Illuminate\Support\Str::plural('Showtime', $showtimes->count()) }}
                </span>

            </div>

            <!-- Horizontal Scroll Hint (Mobile & Tablet Only) -->
            <div class="flex items-center justify-end border-b border-slate-100 bg-slate-50/70 px-6 py-2.5 lg:hidden">
                <p class="text-xs font-medium text-slate-500">
                    Swipe horizontally to view all showtime details &rarr;
                </p>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-100">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Movie
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Cinema & Hall
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Date
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Start Time
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                End Time
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Status
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">

                        @forelse ($showtimes as $showtime)

                        @php
                            $startDateTime = \Carbon\CarbonImmutable::parse(
                                $showtime->show_date->format('Y-m-d') . ' ' . $showtime->start_time
                            );

                            $endDateTime = $startDateTime->addMinutes(
                                (int) $showtime->movie->duration
                            );

                            $hasBookings = (bool) $showtime->bookings_exists;
                        @endphp

                        <tr class="transition duration-200 hover:bg-indigo-50/40">

                            <!-- Movie -->
                            <td class="whitespace-nowrap px-6 py-5">
                                <div>
                                    <p class="font-bold text-slate-900">
                                        {{ $showtime->movie->title }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Showtime ID: #{{ $showtime->id }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $showtime->movie->duration }} minutes
                                    </p>
                                </div>
                            </td>

                            <!-- Cinema and Hall -->
                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="font-semibold text-slate-800">
                                    {{ $showtime->hall->cinema->name }}
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $showtime->hall->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $showtime->hall->screening_format }}
                                </p>
                            </td>

                            <!-- Date -->
                            <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-600">
                                {{ $showtime->show_date->format('M d, Y') }}
                            </td>

                            <!-- Start Time -->
                            <td class="whitespace-nowrap px-6 py-5 text-sm font-semibold text-slate-700">
                                {{ $startDateTime->format('h:i A') }}
                            </td>

                            <!-- End Time -->
                            <td class="whitespace-nowrap px-6 py-5 text-sm font-semibold text-slate-700">
                                {{ $endDateTime->format('h:i A') }}

                                @if ($endDateTime->toDateString() !== $showtime->show_date->format('Y-m-d'))
                                    <p class="mt-1 text-xs text-slate-400">
                                        +1 day
                                    </p>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="whitespace-nowrap px-6 py-5">
                                @if ($showtime->status === 'scheduled')
                                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                        Scheduled
                                    </span>
                                @elseif ($showtime->status === 'cancelled')
                                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        Cancelled
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                        {{ ucfirst($showtime->status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="whitespace-nowrap px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('showtimes.edit', $showtime) }}"
                                        class="inline-flex items-center rounded-lg bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-600 hover:text-white">
                                        Edit
                                    </a>

                                    @if (! $hasBookings)
                                        <form action="{{ route('showtimes.destroy', $showtime) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to permanently delete this showtime?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center rounded-lg bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-600 hover:text-white">
                                                Delete
                                            </button>

                                        </form>
                                    @elseif ($showtime->status === 'scheduled')
                                        <form action="{{ route('showtimes.destroy', $showtime) }}"
                                            method="POST"
                                            onsubmit="return confirm('This showtime has bookings. Are you sure you want to cancel it? Booking history will be preserved.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center rounded-lg bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-800 transition hover:bg-amber-700 hover:text-white">
                                                Cancel
                                            </button>

                                        </form>
                                    @else
                                        <span class="inline-flex cursor-not-allowed items-center rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-400"
                                            title="This showtime is already cancelled.">
                                            Cancelled
                                        </span>
                                    @endif

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">

                                <div class="mx-auto max-w-sm">

                                    <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-100 to-violet-100 text-4xl">
                                        🎟️
                                    </div>

                                    <h3 class="text-xl font-bold text-slate-900">
                                        No showtimes yet
                                    </h3>

                                    <p class="mt-3 text-sm leading-6 text-slate-500">
                                        There are currently no screening schedules.
                                        Start by creating your first showtime.
                                    </p>

                                    <a href="{{ route('showtimes.create') }}"
                                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-indigo-700">
                                        <span class="text-lg">+</span>
                                        Add Your First Showtime
                                    </a>

                                </div>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Footer -->
            <div class="flex flex-col justify-between gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center">

                <p class="text-xs text-slate-500">
                    Showing {{ $showtimes->count() }} {{ \Illuminate\Support\Str::plural('showtime', $showtimes->count()) }}
                </p>

                <p class="text-xs font-medium text-slate-400">
                    CineBook Showtime Management
                </p>

            </div>

        </div>

        <!-- Footer Note -->
        <div class="mt-6 text-center">
            <p class="text-xs text-slate-400">
                © {{ date('Y') }} CineBook. Administration Panel.
            </p>
        </div>

    </div>

</body>

</html>
