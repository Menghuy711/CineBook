@extends('layouts.app')

@section('title', 'My Tickets | CineBook')

@section('content')
<div class="min-h-screen bg-gray-100 px-4 py-10">
    <div class="mx-auto max-w-5xl">

        {{-- Page Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    My Tickets
                </h1>

                <p class="mt-2 text-gray-600">
                    Manage your upcoming movie tickets and view your collected ticket history.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a
                    href="{{ route('customer.showtimes.index') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Browse Showtimes
                </a>

                <a
                    href="{{ route('customer.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Back to Dashboard
                </a>
            </div>
        </div>

        {{-- Category Tabs --}}
        <div
            role="tablist"
            aria-label="Ticket categories"
            class="mb-6 grid grid-cols-2 gap-2 rounded-2xl bg-gray-200/80 p-1.5 sm:inline-flex sm:w-auto">

            <button
                type="button"
                id="tab-upcoming"
                role="tab"
                aria-selected="true"
                aria-controls="panel-upcoming"
                data-tab-target="upcoming"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <span>Upcoming</span>
                <span
                    data-tab-badge="upcoming"
                    class="rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-bold text-indigo-700">
                    {{ $upcomingTickets->count() }}
                </span>
            </button>

            <button
                type="button"
                id="tab-history"
                role="tab"
                aria-selected="false"
                aria-controls="panel-history"
                data-tab-target="history"
                tabindex="-1"
                class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <span>History</span>
                <span
                    data-tab-badge="history"
                    class="rounded-full bg-gray-300/70 px-2.5 py-0.5 text-xs font-bold text-gray-700">
                    {{ $historyTickets->count() }}
                </span>
            </button>
        </div>

        {{-- Upcoming Tickets Panel (collected_at IS NULL) --}}
        <section
            id="panel-upcoming"
            role="tabpanel"
            aria-labelledby="tab-upcoming"
            data-tab-panel="upcoming">

            @forelse ($upcomingTickets as $booking)
            <article class="mb-5 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
                <div class="flex flex-col md:flex-row">

                    {{-- Movie Poster --}}
                    <div class="relative w-full shrink-0 bg-gray-100 md:w-44">
                        @if ($booking->showtime->movie->poster)
                        <img
                            src="{{ asset('storage/' . $booking->showtime->movie->poster) }}"
                            alt="{{ $booking->showtime->movie->title }} poster"
                            class="h-56 w-full object-cover md:h-full">
                        @else
                        <div class="flex h-56 w-full flex-col items-center justify-center bg-gray-200 text-gray-500 md:h-full">
                            <span class="text-3xl" aria-hidden="true">🎬</span>
                            <span class="mt-2 text-xs font-medium">No Poster</span>
                        </div>
                        @endif
                    </div>

                    {{-- Ticket Details --}}
                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                <div>
                                    <div class="mb-1 flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">
                                            {{ $booking->showtime->hall->screening_format }}
                                        </span>

                                        <span class="text-xs font-medium text-gray-500">
                                            Ref:
                                            <span class="font-semibold text-gray-800">{{ $booking->booking_reference }}</span>
                                        </span>
                                    </div>

                                    <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">
                                        {{ $booking->showtime->movie->title }}
                                    </h2>
                                </div>

                                <span class="w-fit rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                    Not Collected
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm sm:grid-cols-3">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Cinema</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $booking->showtime->hall->cinema->name }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Hall</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $booking->showtime->hall->name }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Show Date</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $booking->showtime->show_date->format('d M Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Show Time</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Seats</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $booking->bookingSeats->map(fn ($bookingSeat) => $bookingSeat->seat->seat_row . $bookingSeat->seat->seat_number)->implode(', ') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Total</p>
                                    <p class="mt-1 font-bold text-gray-900">
                                        ${{ number_format((float) $booking->total_amount, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col gap-3 border-t border-dashed border-gray-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Confirmed
                                </span>

                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Paid
                                </span>
                            </div>

                            <a
                                href="{{ route('bookings.ticket', $booking) }}"
                                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                View Digital Ticket
                            </a>
                        </div>
                    </div>

                </div>
            </article>
            @empty
            <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-indigo-50 text-2xl" aria-hidden="true">
                    🎟️
                </div>

                <h2 class="mt-4 text-xl font-bold text-gray-900">
                    No Upcoming Tickets
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                    You do not have any uncollected tickets right now. Browse available showtimes to book your next movie!
                </p>

                <a
                    href="{{ route('customer.showtimes.index') }}"
                    class="mt-6 inline-block rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Browse Showtimes
                </a>
            </div>
            @endforelse

        </section>

        {{-- History Tickets Panel (collected_at IS NOT NULL) --}}
        <section
            id="panel-history"
            role="tabpanel"
            aria-labelledby="tab-history"
            data-tab-panel="history"
            hidden>

            @forelse ($historyTickets as $booking)
            <article class="mb-5 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
                <div class="flex flex-col md:flex-row">

                    {{-- Movie Poster --}}
                    <div class="relative w-full shrink-0 bg-gray-100 md:w-44">
                        @if ($booking->showtime->movie->poster)
                        <img
                            src="{{ asset('storage/' . $booking->showtime->movie->poster) }}"
                            alt="{{ $booking->showtime->movie->title }} poster"
                            class="h-56 w-full object-cover opacity-90 md:h-full">
                        @else
                        <div class="flex h-56 w-full flex-col items-center justify-center bg-gray-200 text-gray-500 md:h-full">
                            <span class="text-3xl" aria-hidden="true">🎬</span>
                            <span class="mt-2 text-xs font-medium">No Poster</span>
                        </div>
                        @endif
                    </div>

                    {{-- Ticket Details --}}
                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                <div>
                                    <div class="mb-1 flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-700">
                                            {{ $booking->showtime->hall->screening_format }}
                                        </span>

                                        <span class="text-xs font-medium text-gray-500">
                                            Ref:
                                            <span class="font-semibold text-gray-800">{{ $booking->booking_reference }}</span>
                                        </span>
                                    </div>

                                    <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">
                                        {{ $booking->showtime->movie->title }}
                                    </h2>
                                </div>

                                <span class="w-fit rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Collected
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm sm:grid-cols-3">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Cinema</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $booking->showtime->hall->cinema->name }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Hall</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $booking->showtime->hall->name }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Show Date</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $booking->showtime->show_date->format('d M Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Show Time</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Seats</p>
                                    <p class="mt-1 font-semibold text-gray-900">
                                        {{ $booking->bookingSeats->map(fn ($bookingSeat) => $bookingSeat->seat->seat_row . $bookingSeat->seat->seat_number)->implode(', ') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Total</p>
                                    <p class="mt-1 font-bold text-gray-900">
                                        ${{ number_format((float) $booking->total_amount, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col gap-3 border-t border-dashed border-gray-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Paid
                                </span>

                                <span class="text-xs text-gray-500">
                                    Collected on {{ $booking->collected_at->format('d M Y, h:i A') }}
                                </span>
                            </div>

                            <a
                                href="{{ route('bookings.ticket', $booking) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                View Digital Ticket
                            </a>
                        </div>
                    </div>

                </div>
            </article>
            @empty
            <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-2xl" aria-hidden="true">
                    🕘
                </div>

                <h2 class="mt-4 text-xl font-bold text-gray-900">
                    No Ticket History
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                    Tickets you have collected will appear here for your records.
                </p>
            </div>
            @endforelse

        </section>

    </div>
</div>

{{-- Simple Category Tab Switcher --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = Array.from(document.querySelectorAll('[data-tab-target]'));
        const panels = Array.from(document.querySelectorAll('[data-tab-panel]'));

        if (tabs.length === 0 || panels.length === 0) {
            return;
        }

        function activateTab(targetName, focusTab = false) {
            tabs.forEach(function(tab) {
                const isSelected = tab.dataset.tabTarget === targetName;
                const badge = tab.querySelector('[data-tab-badge]');

                tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                tab.setAttribute('tabindex', isSelected ? '0' : '-1');

                if (isSelected) {
                    tab.classList.add('bg-white', 'text-indigo-700', 'shadow-sm');
                    tab.classList.remove('text-gray-600', 'hover:text-gray-900');

                    if (badge) {
                        badge.classList.add('bg-indigo-100', 'text-indigo-700');
                        badge.classList.remove('bg-gray-300/70', 'text-gray-700');
                    }

                    if (focusTab) {
                        tab.focus();
                    }
                } else {
                    tab.classList.remove('bg-white', 'text-indigo-700', 'shadow-sm');
                    tab.classList.add('text-gray-600', 'hover:text-gray-900');

                    if (badge) {
                        badge.classList.remove('bg-indigo-100', 'text-indigo-700');
                        badge.classList.add('bg-gray-300/70', 'text-gray-700');
                    }
                }
            });

            panels.forEach(function(panel) {
                panel.hidden = panel.dataset.tabPanel !== targetName;
            });
        }

        tabs.forEach(function(tab, index) {
            tab.addEventListener('click', function() {
                activateTab(tab.dataset.tabTarget);
            });

            tab.addEventListener('keydown', function(event) {
                let nextIndex = null;

                if (event.key === 'ArrowRight') {
                    nextIndex = (index + 1) % tabs.length;
                } else if (event.key === 'ArrowLeft') {
                    nextIndex = (index - 1 + tabs.length) % tabs.length;
                } else if (event.key === 'Home') {
                    nextIndex = 0;
                } else if (event.key === 'End') {
                    nextIndex = tabs.length - 1;
                }

                if (nextIndex !== null) {
                    event.preventDefault();
                    activateTab(tabs[nextIndex].dataset.tabTarget, true);
                }
            });
        });
    });
</script>
@endsection
