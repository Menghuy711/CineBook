@extends('layouts.app')

@section('title', 'Browse Showtimes | CineBook')

@section('content')
<div class="min-h-screen bg-gray-950 px-4 py-10 text-white">
    <div class="mx-auto max-w-6xl">

        {{-- Page Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold">Browse Showtimes</h1>
                <p class="mt-2 text-gray-400">
                    Choose a movie and showtime to reserve your seats.
                </p>
            </div>

            <a href="{{ route('customer.dashboard') }}"
                class="inline-flex w-fit rounded-lg border border-gray-700 px-5 py-2.5 text-sm font-medium text-gray-300 transition hover:bg-gray-800">
                Back to Dashboard
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-700 bg-green-900/30 px-4 py-3 text-green-300">
            {{ session('success') }}
        </div>
        @endif

        {{-- Showtime Count --}}
        <div class="mb-6">
            <p class="text-sm text-gray-400">
                Available showtimes:
                <span class="font-semibold text-white">{{ $showtimes->count() }}</span>
            </p>
        </div>

        {{-- Showtime List --}}
        @if ($showtimes->isEmpty())

        <div class="rounded-xl border border-gray-800 bg-gray-900 p-10 text-center">
            <h2 class="text-xl font-semibold">No Showtimes Available</h2>

            <p class="mt-3 text-gray-400">
                There are currently no upcoming scheduled showtimes.
                Please check again later.
            </p>
        </div>

        @else

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            @foreach ($showtimes as $showtime)

            <div class="rounded-xl border border-gray-800 bg-gray-900 p-6 shadow-lg">

                {{-- Movie Information --}}
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-white">
                        {{ $showtime->movie->title }}
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        {{ $showtime->movie->genre }}
                    </p>
                </div>

                <div class="space-y-3 border-t border-gray-800 pt-5">

                    {{-- Cinema --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Cinema
                        </p>

                        <p class="mt-1 text-gray-200">
                            {{ $showtime->hall->cinema->name }}
                        </p>
                    </div>

                    {{-- Hall --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Hall
                        </p>

                        <p class="mt-1 text-gray-200">
                            {{ $showtime->hall->name }}
                        </p>
                    </div>

                    {{-- Date --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Date
                        </p>

                        <p class="mt-1 text-gray-200">
                            {{ $showtime->show_date->format('d M Y') }}
                        </p>
                    </div>

                    {{-- Time --}}
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Start Time
                        </p>

                        <p class="mt-1 text-gray-200">
                            {{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }}
                        </p>
                    </div>

                </div>

                {{-- Select Seats Button --}}
                <div class="mt-6">
                    <a href="{{ route('bookings.seats', $showtime) }}"
                        class="block w-full rounded-lg bg-amber-500 px-5 py-3 text-center font-semibold text-gray-950 transition hover:bg-amber-400">
                        Select Seats
                    </a>
                </div>

            </div>

            @endforeach

        </div>

        @endif

    </div>
</div>
@endsection