<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Showtime | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-violet-900 p-8 text-white shadow-xl">

            <a href="{{ route('showtimes.index') }}"
                class="mb-5 inline-flex items-center gap-2 text-sm text-indigo-200 transition hover:text-white">
                <span>&larr;</span> Back to Showtimes
            </a>

            <p class="mb-2 text-sm font-semibold uppercase tracking-[0.2em] text-indigo-300">
                CineBook Administration
            </p>

            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                Edit Showtime
            </h1>

            <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300">
                Update the movie, cinema hall, screening date, or start time.
            </p>

            <p class="mt-3 text-xs font-medium text-indigo-200">
                Showtime ID: #{{ $showtime->id }}
            </p>

        </div>

        <!-- Showtime Status Warnings -->
        @if ($showtime->bookings_exists)
        <div role="note"
            class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-amber-900 shadow-sm">
            <span class="mt-0.5 text-lg" aria-hidden="true">⚠️</span>

            <div>
                <p class="text-sm font-semibold text-amber-900">
                    Existing Bookings Found
                </p>

                <p class="mt-1 text-sm leading-6 text-amber-800">
                    This showtime has existing bookings. Scheduling changes (movie, cinema hall, date, and start time) are restricted to protect booking history.
                </p>
            </div>
        </div>
        @endif

        @if ($showtime->status === 'cancelled')
        <div role="note"
            class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-900 shadow-sm">
            <span class="mt-0.5 text-lg" aria-hidden="true">✕</span>

            <div>
                <p class="text-sm font-semibold text-red-900">
                    Showtime Cancelled
                </p>

                <p class="mt-1 text-sm leading-6 text-red-800">
                    This showtime is currently cancelled and does not block other screening schedules.
                </p>
            </div>
        </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
        <div class="mb-8 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-900 shadow-sm">

            <div class="flex items-center gap-3">
                <span class="text-xl">⚠️</span>

                <p class="text-sm font-semibold">
                    Please correct the following errors:
                </p>
            </div>

            <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
        @endif

        <!-- Showtime Form -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-6">

                <h2 class="text-xl font-bold text-slate-900">
                    Showtime Information
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Review and update the existing screening schedule.
                </p>

            </div>

            <form action="{{ route('showtimes.update', $showtime) }}"
                method="POST"
                class="space-y-6 p-6">

                @csrf
                @method('PUT')

                <!-- Movie -->
                <div>
                    <label for="movie_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Select Movie <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="movie_id"
                            name="movie_id"
                            required
                            class="w-full appearance-none rounded-xl border border-slate-300 bg-white px-4 py-3 pr-10 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                            <option value="">Choose a movie</option>

                            @foreach ($movies as $movie)
                                <option value="{{ $movie->id }}"
                                    {{ old('movie_id', $showtime->movie_id) == $movie->id ? 'selected' : '' }}>
                                    {{ $movie->title }} ({{ $movie->duration }} minutes)
                                </option>
                            @endforeach

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6 8l4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    @error('movie_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Hall -->
                <div>
                    <label for="hall_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Select Cinema Hall <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="hall_id"
                            name="hall_id"
                            required
                            class="w-full appearance-none rounded-xl border border-slate-300 bg-white px-4 py-3 pr-10 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                            <option value="">Choose a cinema hall</option>

                            @foreach ($halls as $hall)
                                <option value="{{ $hall->id }}"
                                    {{ old('hall_id', $showtime->hall_id) == $hall->id ? 'selected' : '' }}>
                                    {{ $hall->cinema->name }} — {{ $hall->name }} ({{ $hall->screening_format }})
                                </option>
                            @endforeach

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6 8l4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    @error('hall_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date and Start Time -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <!-- Screening Date -->
                    <div>
                        <label for="show_date" class="mb-2 block text-sm font-semibold text-slate-700">
                            Screening Date <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="date"
                            id="show_date"
                            name="show_date"
                            value="{{ old('show_date', $showtime->show_date->format('Y-m-d')) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                        @error('show_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Start Time -->
                    <div>
                        <label for="start_time" class="mb-2 block text-sm font-semibold text-slate-700">
                            Start Time <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="time"
                            id="start_time"
                            name="start_time"
                            value="{{ old('start_time', \Carbon\CarbonImmutable::parse($showtime->start_time)->format('H:i')) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                        @error('start_time')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Cleaning Information -->
                <div class="rounded-xl border border-indigo-100 bg-indigo-50 p-4">

                    <div class="flex items-start gap-3">
                        <span class="text-xl">ℹ️</span>

                        <div>
                            <p class="text-sm font-semibold text-indigo-900">
                                15-Minute Cleaning Interval
                            </p>

                            <p class="mt-1 text-sm leading-6 text-indigo-700">
                                CineBook automatically reserves 15 minutes after each movie for hall cleaning.
                                The system checks scheduling conflicts before saving your changes.
                            </p>
                        </div>

                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('showtimes.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-indigo-700">
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

        <!-- Footer -->
        <div class="mt-6 text-center">
            <p class="text-xs text-slate-400">
                © {{ date('Y') }} CineBook. Administration Panel.
            </p>
        </div>

    </div>

</body>

</html>
