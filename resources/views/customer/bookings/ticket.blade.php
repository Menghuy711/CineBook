@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 px-4 py-10">
    <div class="mx-auto max-w-3xl">

        {{-- Page Heading --}}
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900">
                Your Digital Ticket
            </h1>

            <p class="mt-2 text-gray-600">
                Your booking is confirmed. Enjoy your movie!
            </p>
        </div>

        {{-- Ticket Card --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-lg">

            {{-- Ticket Header --}}
            <div class="bg-indigo-600 px-6 py-6 text-white">
                <p class="text-sm font-medium uppercase tracking-wider text-indigo-200">
                    CineBook
                </p>

                <h2 class="mt-2 text-2xl font-bold">
                    {{ $booking->showtime->movie->title }}
                </h2>

                <p class="mt-2 text-sm text-indigo-100">
                    Booking Reference:
                    {{ $booking->booking_reference }}
                </p>
            </div>

            {{-- Ticket Information --}}
            <div class="space-y-6 p-6">

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <div>
                        <p class="text-sm text-gray-500">Cinema</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime->hall->cinema->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Hall</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime->hall->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Show Date</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime->show_date->format('d M Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Show Time</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime->start_time }}
                        </p>
                    </div>

                </div>

                {{-- Selected Seats --}}
                <div class="border-t border-dashed border-gray-300 pt-6">
                    <p class="text-sm text-gray-500">Selected Seats</p>

                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($booking->bookingSeats as $bookingSeat)
                        <span class="rounded-lg bg-indigo-50 px-4 py-2 font-semibold text-indigo-700">
                            {{ $bookingSeat->seat->seat_row }}{{ $bookingSeat->seat->seat_number }}
                        </span>
                        @endforeach
                    </div>
                </div>

                {{-- Payment Information --}}
                <div class="border-t border-dashed border-gray-300 pt-6">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Payment Status</span>

                        <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                            {{ ucfirst($booking->payment_status) }}
                        </span>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="font-semibold text-gray-700">Total Amount</span>

                        <span class="text-xl font-bold text-gray-900">
                            ${{ number_format((float) $booking->total_amount, 2) }}
                        </span>
                    </div>
                </div>

                {{-- QR Code --}}
                <div class="border-t border-dashed border-gray-300 pt-6 text-center">
                    <p class="font-semibold text-gray-900">
                        Your Ticket QR Code
                    </p>

                    <div class="mt-4 flex justify-center">
                        {!! $qrCode !!}
                    </div>

                    <p class="mt-3 text-sm text-gray-500">
                        Present this QR code when collecting your ticket.
                    </p>
                </div>

            </div>

            {{-- Ticket Footer --}}
            <div class="border-t border-gray-200 bg-gray-50 px-6 py-5 text-center">
                <p class="text-sm text-gray-500">
                    Please present this digital ticket when collecting your ticket.
                </p>

                <p class="mt-2 text-xs text-gray-400">
                    This ticket uses CineBook Demo Payment. No real payment was processed.
                </p>
            </div>

        </div>

        {{-- Back Button --}}
        <div class="mt-6 text-center">
            <a href="{{ route('customer.dashboard') }}"
                class="inline-block rounded-lg bg-gray-800 px-6 py-3 font-semibold text-white transition hover:bg-gray-700">
                Back to Dashboard
            </a>
        </div>

    </div>
</div>
@endsection