@extends('layouts.app')

@section('title', 'Digital Ticket | CineBook')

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

        {{-- Success Notification (e.g. demo payment confirmation) --}}
        @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700"
            role="status"
            aria-live="polite">
            {{ session('success') }}
        </div>
        @endif

        {{-- Error Notification (e.g. already-collected ticket) --}}
        @if (session('error'))
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700"
            role="alert"
            aria-live="assertive">
            {{ session('error') }}
        </div>
        @endif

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
                            {{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}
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

                {{-- Ticket Collection Status --}}
                <div class="border-t border-dashed border-gray-300 pt-6">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-gray-700">
                            Ticket Collection Status
                        </span>

                        @if ($booking->collected_at)
                        <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                            Collected
                        </span>
                        @else
                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-700">
                            Not Collected
                        </span>
                        @endif
                    </div>

                    @if ($booking->collected_at)
                    <p class="mt-2 text-right text-xs text-gray-500">
                        Collected on {{ $booking->collected_at->format('d M Y, h:i A') }}
                    </p>
                    @endif
                </div>

                {{-- QR Scan Simulation Buttons --}}
                @if (!$booking->collected_at)
                <div class="border-t border-dashed border-gray-300 pt-6">
                    <h3 class="text-center font-semibold text-gray-900">
                        QR Scan Simulation
                    </h3>

                    <p class="mt-2 text-center text-sm text-gray-500">
                        Simulate scanning your ticket.
                    </p>

                    <div class="mt-5 flex flex-col justify-center gap-3 sm:flex-row">

                        {{-- Successful Scan --}}
                        <form action="{{ route('bookings.ticket.scan-success', $booking) }}"
                            method="POST">
                            @csrf

                            <button type="submit"
                                class="w-full rounded-lg bg-green-600 px-6 py-3 font-semibold text-white transition hover:bg-green-700">
                                Successful Scan
                            </button>
                        </form>

                        {{-- Failed Scan --}}
                        <form action="{{ route('bookings.ticket.scan-fail', $booking) }}"
                            method="POST">
                            @csrf

                            <button type="submit"
                                class="w-full rounded-lg bg-red-600 px-6 py-3 font-semibold text-white transition hover:bg-red-700">
                                Failed Scan
                            </button>
                        </form>

                    </div>
                </div>
                @endif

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

        {{-- Navigation Buttons --}}
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('bookings.my-tickets') }}"
                class="inline-block rounded-lg bg-indigo-600 px-6 py-3 text-center font-semibold text-white transition hover:bg-indigo-700">
                My Tickets
            </a>

            <a href="{{ route('customer.dashboard') }}"
                class="inline-block rounded-lg bg-gray-800 px-6 py-3 text-center font-semibold text-white transition hover:bg-gray-700">
                Back to Dashboard
            </a>
        </div>

    </div>
</div>

{{-- Failed Scan Dialog --}}
@if (session('scan_dialog') === 'failed' && !$booking->collected_at)
<dialog
    id="scan-result-dialog"
    aria-labelledby="scan-dialog-title"
    aria-describedby="scan-dialog-message"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-2xl border-0 bg-white p-0 text-left shadow-2xl backdrop:bg-gray-900/70 backdrop:backdrop-blur-[2px]">

    <div class="relative p-6 text-center sm:p-8">
        {{-- Close (X) Button --}}
        <button
            type="button"
            data-close-dialog
            aria-label="Close dialog"
            class="absolute right-4 top-4 rounded-full p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
            </svg>
        </button>

        {{-- Error Icon --}}
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-100 text-red-600">
            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </div>

        <h2 id="scan-dialog-title" class="mt-5 text-2xl font-bold text-gray-900">
            QR Scan Failed
        </h2>

        <p id="scan-dialog-message" class="mt-3 text-sm leading-relaxed text-gray-600">
            Your ticket is still valid. It has not been collected. Please try again.
        </p>

        <div class="mt-6">
            <button
                type="button"
                data-close-dialog
                class="w-full rounded-lg bg-red-600 px-5 py-3 font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                Try Again
            </button>
        </div>
    </div>
</dialog>
@endif

{{-- Successful Scan Dialog --}}
@if (session('scan_dialog') === 'success' && $booking->collected_at)
<dialog
    id="scan-result-dialog"
    aria-labelledby="scan-dialog-title"
    aria-describedby="scan-dialog-message"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-2xl border-0 bg-white p-0 text-left shadow-2xl backdrop:bg-gray-900/70 backdrop:backdrop-blur-[2px]">

    <div class="relative p-6 text-center sm:p-8">
        {{-- Close (X) Button --}}
        <button
            type="button"
            data-close-dialog
            aria-label="Close dialog"
            class="absolute right-4 top-4 rounded-full p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
            </svg>
        </button>

        {{-- Success Icon --}}
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-green-600">
            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
        </div>

        <h2 id="scan-dialog-title" class="mt-5 text-2xl font-bold text-gray-900">
            Ticket Collected Successfully!
        </h2>

        <p id="scan-dialog-message" class="mt-3 text-sm leading-relaxed text-gray-600">
            Your ticket has been collected successfully.
        </p>

        <div class="mt-6">
            <a
                href="{{ route('bookings.my-tickets') }}"
                class="block w-full rounded-lg bg-green-600 px-5 py-3 text-center font-semibold text-white transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                Done
            </a>
        </div>
    </div>
</dialog>
@endif

@if (session('scan_dialog'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dialog = document.getElementById('scan-result-dialog');

        if (!dialog) {
            return;
        }

        // Open the centered modal dialog when the page loads after a scan action.
        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        } else {
            dialog.setAttribute('open', 'open');
        }

        // Close the dialog when clicking the X or Try Again buttons.
        dialog.querySelectorAll('[data-close-dialog]').forEach(function(button) {
            button.addEventListener('click', function() {
                if (typeof dialog.close === 'function') {
                    dialog.close();
                } else {
                    dialog.removeAttribute('open');
                }
            });
        });

        // Allow closing by clicking the dark backdrop outside the dialog content.
        dialog.addEventListener('click', function(event) {
            if (event.target === dialog && typeof dialog.close === 'function') {
                dialog.close();
            }
        });
    });
</script>
@endif
@endsection
