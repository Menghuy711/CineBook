@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-950 px-4 py-10 text-white">
    <div class="mx-auto max-w-5xl">

        {{-- Page Header --}}
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold">Complete Your Payment</h1>
            <p class="mt-2 text-gray-400">
                Your seats are temporarily reserved. Please complete the demo payment process.
            </p>
        </div>

        {{-- Reservation Countdown --}}
        <div id="countdown-container" class="mb-8 rounded-xl border border-yellow-500/30 bg-yellow-500/10 p-5 text-center">
            <p class="text-sm font-medium text-yellow-300">
                Complete your payment before your reservation expires
            </p>

            <div
                id="countdown"
                data-expires-at="{{ $booking->expires_at->timestamp }}"
                data-expire-url="{{ route('bookings.expire', $booking->id) }}"
                data-seat-selection-url="{{ route('bookings.seats', $booking->showtime_id) }}"
                class="mt-2 text-4xl font-bold tabular-nums text-yellow-400">
                10:00
            </div>

            <p class="mt-2 text-sm text-gray-400">
                Your selected seats are held for 10 minutes.
            </p>
        </div>

        {{-- Reservation Expiration Message --}}
        <div id="expiration-message"
            class="mb-8 hidden rounded-xl border border-red-500/30 bg-red-500/10 p-6 text-center">

            <h2 class="text-xl font-bold text-red-400">
                Reservation Expired
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-gray-300">
                Your 10-minute reservation has expired because payment was not completed in time.
                Your selected seats have been released and are now available for other customers.
            </p>

            <p class="mt-3 text-sm text-gray-400">
                Returning to seat selection in
                <span id="redirect-countdown" class="font-bold text-white">5</span>
                seconds...
            </p>

            <a href="{{ route('bookings.seats', $booking->showtime_id) }}"
                class="mt-5 inline-block rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-500">
                Back to Seat Selection
            </a>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">

            {{-- Booking Details --}}
            <div class="rounded-xl border border-gray-800 bg-gray-900 p-6">
                <h2 class="mb-5 text-xl font-semibold">Booking Details</h2>

                {{-- Movie Poster and Title --}}
                @php
                $movie = $booking->showtime->movie;
                @endphp

                <div class="mb-6 flex items-center gap-4">
                    @if ($movie->poster)
                    <img
                        src="{{ asset('storage/' . $movie->poster) }}"
                        alt="{{ $movie->title }} poster"
                        class="h-28 w-20 shrink-0 rounded-lg object-cover shadow-md ring-1 ring-gray-700">
                    @else
                    <div class="flex h-28 w-20 shrink-0 items-center justify-center rounded-lg bg-gray-800 text-2xl text-gray-400 ring-1 ring-gray-700">
                        🎬
                    </div>
                    @endif

                    <div>
                        <h3 class="text-lg font-semibold text-white">
                            {{ $movie->title }}
                        </h3>

                        <p class="mt-1 text-sm text-gray-400">
                            Movie
                        </p>
                    </div>
                </div>

                <div class="space-y-4 text-sm">

                    <div class="flex justify-between gap-4">
                        <span class="text-gray-400">Booking Reference</span>
                        <span class="font-semibold">
                            {{ $booking->booking_reference }}
                        </span>
                    </div>



                    <div class="flex justify-between gap-4">
                        <span class="text-gray-400">Cinema</span>
                        <span class="text-right font-semibold">
                            {{ $booking->showtime->hall->cinema->name }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-gray-400">Hall</span>
                        <span class="font-semibold">
                            {{ $booking->showtime->hall->name }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-gray-400">Date</span>
                        <span class="font-semibold">
                            {{ $booking->showtime->show_date->format('d M Y') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-gray-400">Start Time</span>
                        <span class="font-semibold">
                            {{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}
                        </span>
                    </div>

                </div>

                <hr class="my-6 border-gray-700">

                {{-- Selected Seats --}}
                <h3 class="mb-4 font-semibold">Selected Seats</h3>

                <div class="space-y-3">
                    @foreach ($booking->bookingSeats as $bookingSeat)
                    <div class="flex justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium">
                                {{ $bookingSeat->seat->seat_row }}{{ $bookingSeat->seat->seat_number }}
                            </p>

                            <p class="text-xs text-gray-400">
                                {{ $bookingSeat->seat->seatType->name }}
                            </p>
                        </div>

                        <span class="font-medium">
                            ${{ number_format($bookingSeat->ticket_price, 2) }}
                        </span>
                    </div>
                    @endforeach
                </div>

                <hr class="my-6 border-gray-700">

                {{-- Total --}}
                <div class="flex justify-between text-lg font-bold">
                    <span>Total Amount</span>
                    <span class="text-green-400">
                        ${{ number_format($booking->total_amount, 2) }}
                    </span>
                </div>
            </div>

            {{-- Payment Information --}}
            <div class="rounded-xl border border-gray-800 bg-gray-900 p-6">
                <h2 class="mb-5 text-xl font-semibold">Payment Information</h2>

                <div class="mb-5 text-center">
                    <p class="mb-4 text-gray-300">
                        ABA KHQR Demo Payment
                    </p>

                    <img
                        src="{{ asset('storage/payment/aba-khqr.JPG') }}"
                        alt="ABA KHQR Payment"
                        class="mx-auto h-auto w-44 max-w-full rounded-lg bg-white p-2 shadow-sm">
                </div>

                <div class="rounded-lg bg-gray-800 p-4 text-sm">
                    <p class="font-semibold text-white">Demo Payment Instructions</p>

                    <ol class="mt-3 list-inside list-decimal space-y-2 text-gray-300">
                        <li>Review your booking details.</li>
                        <li>Check the total amount.</li>
                        <li>View the ABA KHQR image for demonstration.</li>
                        <li>Choose a demo payment result below.</li>
                    </ol>
                </div>

                {{-- Demo Disclaimer --}}
                <div class="mt-5 rounded-lg border border-blue-500/30 bg-blue-500/10 p-4">
                    <p class="text-sm leading-relaxed text-blue-200">
                        This is a demonstration payment system. The ABA KHQR is displayed
                        for reference only. CineBook does not verify actual bank transfers.
                        No real payment is processed.
                    </p>
                </div>

                {{-- Demo Payment Actions --}}
                <div class="mt-6 space-y-4">

                    {{-- Successful Demo Payment --}}
                    <form id="pay-form" action="{{ route('bookings.pay', $booking->id) }}" method="POST">
                        @csrf

                        <button
                            id="pay-button"
                            type="submit"
                            class="w-full rounded-lg bg-green-600 px-5 py-3 font-semibold text-white transition hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-400">
                            Pay Now (Demo Success)
                        </button>
                    </form>

                    {{-- Failed Demo Payment --}}
                    <form id="fail-form" action="{{ route('bookings.fail', $booking->id) }}" method="POST">
                        @csrf

                        <button
                            id="fail-button"
                            type="submit"
                            class="w-full rounded-lg border border-red-500 bg-red-500/10 px-5 py-3 font-semibold text-red-400 transition hover:bg-red-500 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-400">
                            Simulate Payment Failure
                        </button>
                    </form>

                    <p class="text-center text-xs text-gray-500">
                        These buttons simulate payment results. No real money will be transferred.
                    </p>

                </div>


            </div>

        </div>

    </div>
</div>

{{-- Reservation Countdown Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const countdown = document.getElementById('countdown');
        const countdownContainer = document.getElementById('countdown-container');
        const expirationMessage = document.getElementById('expiration-message');
        const redirectCountdown = document.getElementById('redirect-countdown');

        const payForm = document.getElementById('pay-form');
        const failForm = document.getElementById('fail-form');
        const payButton = document.getElementById('pay-button');
        const failButton = document.getElementById('fail-button');

        if (!countdown || !countdownContainer || !expirationMessage || !redirectCountdown) {
            return;
        }

        const expiresAt = Number(countdown.dataset.expiresAt);
        const expireUrl = countdown.dataset.expireUrl;
        const seatSelectionUrl = countdown.dataset.seatSelectionUrl;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const MAX_EXPIRATION_ATTEMPTS = 3;
        let timer = null;
        let redirectTimer = null;
        let retryTimeoutId = null;
        let expirationRequestInProgress = false;
        let expirationConfirmed = false;
        let expirationAttempts = 0;

        // Disable both payment actions.
        function disablePaymentButtons() {
            if (payButton) {
                payButton.disabled = true;
                payButton.classList.add('opacity-50', 'cursor-not-allowed');
            }

            if (failButton) {
                failButton.disabled = true;
                failButton.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        // Show a clear error message inside the existing countdown container.
        function showErrorMessage(message) {
            clearInterval(timer);
            clearTimeout(retryTimeoutId);

            let errorElement = document.getElementById('expiration-error');

            if (!errorElement) {
                errorElement = document.createElement('p');
                errorElement.id = 'expiration-error';
                errorElement.setAttribute('role', 'alert');
                errorElement.className = 'mt-3 text-sm font-medium text-red-400';
                countdownContainer.appendChild(errorElement);
            }

            errorElement.textContent = message;
        }

        // Safely parse JSON without breaking the script on invalid responses.
        async function parseJsonSafely(response) {
            try {
                const text = await response.text();
                return text ? JSON.parse(text) : null;
            } catch (error) {
                console.error('Invalid JSON response from expiration endpoint:', error);
                return null;
            }
        }

        // Show the expiration message and start the 5-second redirect countdown.
        function showExpirationMessage() {
            if (redirectTimer !== null) {
                return;
            }

            disablePaymentButtons();

            clearInterval(timer);
            clearTimeout(retryTimeoutId);

            countdownContainer.classList.add('hidden');
            expirationMessage.classList.remove('hidden');

            let remainingRedirectSeconds = 5;
            redirectCountdown.textContent = remainingRedirectSeconds;

            redirectTimer = setInterval(function() {
                remainingRedirectSeconds--;
                redirectCountdown.textContent = remainingRedirectSeconds;

                if (remainingRedirectSeconds <= 0) {
                    clearInterval(redirectTimer);
                    window.location.href = seatSelectionUrl;
                }
            }, 1000);
        }

        // Retry expiration request up to MAX_EXPIRATION_ATTEMPTS total attempts.
        function retryOrShowError(delayMs, fallbackMessage) {
            if (expirationAttempts >= MAX_EXPIRATION_ATTEMPTS) {
                showErrorMessage(fallbackMessage);
                return;
            }

            clearTimeout(retryTimeoutId);
            retryTimeoutId = setTimeout(function() {
                expireReservation();
            }, delayMs);
        }

        // Ask Laravel to expire the reservation (backend is the source of truth).
        async function expireReservation() {
            if (expirationRequestInProgress || expirationConfirmed) {
                return;
            }

            if (!expireUrl || !seatSelectionUrl || !csrfToken || Number.isNaN(expiresAt)) {
                showErrorMessage('Unable to verify your reservation status. Please refresh this page.');
                return;
            }

            if (expirationAttempts >= MAX_EXPIRATION_ATTEMPTS) {
                showErrorMessage('Could not verify your reservation expiration. Please refresh this page.');
                return;
            }

            expirationRequestInProgress = true;
            expirationAttempts++;

            try {
                const response = await fetch(expireUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    credentials: 'same-origin'
                });

                const data = await parseJsonSafely(response);

                // Successful HTTP response (2xx).
                if (response.ok) {
                    if (data && data.status === 'expired') {
                        expirationConfirmed = true;
                        showExpirationMessage();
                        return;
                    }

                    retryOrShowError(
                        3000,
                        'Unexpected response while expiring your reservation. Please refresh this page.'
                    );
                    return;
                }

                // Unsuccessful HTTP responses (4xx / 5xx).
                if (response.status === 409) {
                    if (data && data.status === 'expired') {
                        expirationConfirmed = true;
                        showExpirationMessage();
                        return;
                    }

                    if (data && data.status === 'pending') {
                        retryOrShowError(
                            2000,
                            'Your reservation has not expired on the server yet. Please refresh this page to check its current status.'
                        );
                        return;
                    }

                    showErrorMessage(
                        (data && data.message) ?
                        data.message :
                        'This reservation can no longer be expired. Please refresh this page.'
                    );
                    return;
                }

                if (response.status === 401) {
                    showErrorMessage('Your session has expired. Please log in again to check your booking.');
                    return;
                }

                if (response.status === 403) {
                    showErrorMessage('You are not authorized to expire this reservation.');
                    return;
                }

                if (response.status === 419) {
                    showErrorMessage('Your page session has expired. Please refresh this page and try again.');
                    return;
                }

                retryOrShowError(
                    3000,
                    'Could not verify your reservation expiration right now. Please refresh this page.'
                );
            } catch (error) {
                console.error('Expiration request failed:', error);
                retryOrShowError(
                    3000,
                    'Network error while checking your reservation. Please check your connection and refresh this page.'
                );
            } finally {
                expirationRequestInProgress = false;
            }
        }

        // Update the reservation countdown in MM:SS format.
        function updateCountdown() {
            const currentTime = Math.floor(Date.now() / 1000);
            const remainingSeconds = expiresAt - currentTime;

            if (remainingSeconds <= 0) {
                countdown.textContent = '00:00';
                countdown.classList.remove('text-yellow-400');
                countdown.classList.add('text-red-400');

                clearInterval(timer);
                expireReservation();
                return;
            }

            const minutes = Math.floor(remainingSeconds / 60);
            const seconds = remainingSeconds % 60;

            countdown.textContent =
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');
        }

        if (!Number.isFinite(expiresAt) || expiresAt <= 0) {
            showErrorMessage('Invalid reservation expiration time. Please refresh this page.');
            return;
        }

        // Prevent multiple or conflicting payment submissions.
        if (payForm && failForm) {
            payForm.addEventListener('submit', function() {
                disablePaymentButtons();
            });

            failForm.addEventListener('submit', function() {
                disablePaymentButtons();
            });
        }

        updateCountdown();
        timer = setInterval(updateCountdown, 1000);
    });
</script>
@endsection