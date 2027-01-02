@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 px-4 py-10">
    <div class="mx-auto max-w-6xl">

        {{-- Page Heading --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                My Tickets
            </h1>

            <p class="mt-2 text-gray-600">
                View your confirmed movie bookings and digital tickets.
            </p>
        </div>

        {{-- Booking Count --}}
        <div class="mb-6 rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Total Confirmed Bookings
            </p>

            <p class="mt-1 text-2xl font-bold text-gray-900">
                {{ $bookings->count() }}
            </p>
        </div>

        {{-- Booking List --}}
        @forelse ($bookings as $booking)

        <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm">

            <div class="flex flex-col gap-6 p-6 md:flex-row">

                {{-- Movie Poster --}}
                <div class="w-full shrink-0 md:w-40">
                    @if ($booking->showtime->movie->poster)
                    <img
                        src="{{ asset('storage/' . $booking->showtime->movie->poster) }}"
                        alt="{{ $booking->showtime->movie->title }}"
                        class="h-56 w-full rounded-lg object-cover md:h-52">
                    @else
                    <div class="flex h-56 w-full items-center justify-center rounded-lg bg-gray-200 text-gray-500 md:h-52">
                        No Poster
                    </div>
                    @endif
                </div>

                {{-- Booking Information --}}
                <div class="flex-1">

                    <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-start">

                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">
                                {{ $booking->showtime->movie->title }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Booking Reference:
                                <span class="font-semibold text-gray-800">
                                    {{ $booking->booking_reference }}
                                </span>
                            </p>
                        </div>

                        <span class="w-fit rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                            Confirmed
                        </span>

                    </div>

                    {{-- Movie and Cinema Details --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <p class="text-sm text-gray-500">Cinema</p>
                            <p class="font-medium text-gray-900">
                                {{ $booking->showtime->hall->cinema->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Hall</p>
                            <p class="font-medium text-gray-900">
                                {{ $booking->showtime->hall->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Show Date</p>
                            <p class="font-medium text-gray-900">
                                {{ $booking->showtime->show_date->format('d M Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Show Time</p>
                            <p class="font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Selected Seats</p>
                            <p class="font-medium text-gray-900">
                                {{ $booking->bookingSeats->map(fn ($bookingSeat) => $bookingSeat->seat->seat_row . $bookingSeat->seat->seat_number)->implode(', ') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Total Amount</p>
                            <p class="font-semibold text-gray-900">
                                ${{ number_format((float) $booking->total_amount, 2) }}
                            </p>
                        </div>

                    </div>

                    {{-- Payment and Collection Status --}}
                    <div class="mt-5 flex flex-wrap gap-3 border-t border-gray-200 pt-4">

                        <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-700">
                            Payment: Paid
                        </span>

                        @if ($booking->collected_at)
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-700">
                            Ticket: Collected
                        </span>
                        @else
                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-700">
                            Ticket: Not Collected
                        </span>
                        @endif

                    </div>

                    {{-- View Digital Ticket --}}
                    <div class="mt-6">
                        <a
                            href="{{ route('bookings.ticket', $booking) }}"
                            class="inline-block rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white transition hover:bg-blue-700">
                            View Digital Ticket
                        </a>
                    </div>

                </div>
            </div>
        </div>

        @empty

        {{-- Empty State --}}
        <div class="rounded-xl bg-white px-6 py-16 text-center shadow-sm">

            <h2 class="text-xl font-bold text-gray-900">
                No Tickets Yet
            </h2>

            <p class="mx-auto mt-2 max-w-md text-gray-500">
                You haven't made any confirmed movie bookings yet.
                Browse available showtimes and book your first movie!
            </p>

            <a
                href="{{ route('customer.showtimes.index') }}"
                class="mt-6 inline-block rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white transition hover:bg-blue-700">
                Browse Showtimes
            </a>

        </div>

        @endforelse

    </div>
</div>
@endsection