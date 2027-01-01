@extends('layouts.app')

@section('title', 'Select Seats | CineBook')

@section('content')
<div class="min-h-screen bg-gray-950 px-4 py-10 text-white">

    {{-- Success Message --}}
    @if (session('success'))
    <div class="mx-auto mb-6 max-w-6xl rounded-lg border border-green-700 bg-green-900/30 px-4 py-3 text-green-300">
        {{ session('success') }}
    </div>
    @endif

    {{-- Payment Error Message --}}
    @if (session('error'))
    <div
        class="mx-auto mb-6 max-w-6xl rounded-lg border border-red-500 bg-red-900/30 px-4 py-3 text-red-300"
        role="alert"
        aria-live="assertive">
        {{ session('error') }}
    </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
    <div class="mx-auto mb-6 max-w-6xl rounded-lg border border-red-500 bg-red-900/30 p-4">
        <p class="font-semibold text-red-300">
            Please check your selection:
        </p>

        <ul class="mt-2 list-inside list-disc text-sm text-red-200">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="mx-auto max-w-6xl">

        {{-- Page Heading --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold">Select Your Seats</h1>
            <p class="mt-2 text-gray-400">
                Choose your preferred seats for this showtime.
            </p>
        </div>

        {{-- Showtime Information --}}
        <div class="mb-8 rounded-xl bg-gray-900 p-6">
            <h2 class="text-xl font-semibold">
                {{ $showtime->movie->title }}
            </h2>

            <p class="mt-2 text-gray-400">
                {{ $showtime->hall->cinema->name }}
                · {{ $showtime->hall->name }}
            </p>

            <p class="mt-1 text-gray-400">
                {{ $showtime->show_date->format('d M Y') }}
                · {{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }}
            </p>
        </div>

        {{-- Booking Form --}}
        <form
            id="booking-form"
            action="{{ route('bookings.store', $showtime) }}"
            method="POST">
            @csrf

            {{-- Cinema Screen --}}
            <div class="mb-10 text-center">
                <div class="mx-auto max-w-3xl">
                    <div class="rounded-t-full border-t-4 border-blue-400 py-3 text-sm tracking-[0.5em] text-blue-300">
                        SCREEN
                    </div>
                </div>
            </div>

            {{-- Seat Legend --}}
            <div class="mb-8 flex flex-wrap justify-center gap-6 text-sm">

                <div class="flex items-center gap-2">
                    <span class="h-5 w-5 rounded border border-gray-500 bg-gray-700"></span>
                    Available
                </div>

                <div class="flex items-center gap-2">
                    <span class="h-5 w-5 rounded bg-blue-500"></span>
                    Selected
                </div>

                <div class="flex items-center gap-2">
                    <span class="h-5 w-5 rounded bg-red-500"></span>
                    Booked
                </div>

                <div class="flex items-center gap-2">
                    <span class="h-5 w-5 rounded bg-gray-800"></span>
                    Inactive
                </div>

            </div>

            {{-- Seat Layout --}}
            @php
            $maxSeatNumber = $seats->max('seat_number') ?? 0;
            @endphp
            <div class="overflow-x-auto rounded-xl bg-gray-900 p-6">
                <div class="mx-auto w-fit min-w-max space-y-4">

                    @foreach ($seats->groupBy('seat_row') as $row => $rowSeats)
                    @php
                    $seatsByNumber = $rowSeats->keyBy('seat_number');
                    @endphp
                    <div class="flex items-center gap-4">

                        <span class="w-6 text-center font-bold text-gray-400">
                            {{ $row }}
                        </span>

                        <div class="flex gap-2">

                            @for ($seatNumber = 1; $seatNumber <= $maxSeatNumber; $seatNumber++)
                                @php
                                $seat=$seatsByNumber->get($seatNumber);
                                @endphp

                                @if (! $seat)
                                <span class="h-10 w-10 shrink-0" aria-hidden="true"></span>
                                @else
                                @php
                                $isBooked = $bookedSeatIds->contains($seat->id);
                                $isInactive = $seat->status !== 'active';
                                $displayPrice = (float) $seat->seatType->base_price + ($isWeekend ? 1.00 : 0.00);
                                $formattedPrice = number_format($displayPrice, 2, '.', '');

                                $seatColor = $isBooked
                                ? 'bg-red-500 cursor-not-allowed'
                                : ($isInactive
                                ? 'bg-gray-800 cursor-not-allowed'
                                : 'bg-gray-700 border border-gray-500 hover:bg-gray-600 cursor-pointer');
                                @endphp

                                <button
                                    type="button"
                                    @disabled($isBooked || $isInactive)
                                    data-seat-id="{{ $seat->id }}"
                                    data-seat-name="{{ $seat->seat_row }}{{ $seat->seat_number }}"
                                    data-seat-price="{{ $formattedPrice }}"
                                    data-seat-type="{{ $seat->seatType->name }}"
                                    class="seat-button h-10 w-10 shrink-0 rounded-t-lg text-xs font-semibold transition {{ $seatColor }}"
                                    title="Seat {{ $seat->seat_row }}{{ $seat->seat_number }} - {{ $seat->seatType->name }} (${{ $formattedPrice }})">
                                    {{ $seat->seat_number }}
                                </button>
                                @endif

                                @endfor

                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            {{-- Selected Seats Summary --}}
            <div class="mt-8 rounded-xl border border-gray-700 bg-gray-900 p-6">

                <h2 class="text-xl font-bold">Booking Summary</h2>

                {{-- Selected Seat Count --}}
                <div class="mt-5 flex justify-between text-gray-300">
                    <span>Selected Seats</span>
                    <span id="selected-seat-count">0</span>
                </div>

                {{-- Selected Seat Names --}}
                <div class="mt-3">
                    <p class="mb-2 text-sm text-gray-400">Your Seats</p>

                    <div id="selected-seat-list" class="text-gray-300">
                        No seats selected
                    </div>
                </div>

                {{-- Total Price --}}
                <div class="mt-5 flex justify-between border-t border-gray-700 pt-4">
                    <span class="text-lg font-semibold">Total Price</span>

                    <span id="total-price" class="text-xl font-bold text-blue-400">
                        $0.00
                    </span>
                </div>

                {{-- Hidden Selected Seat Inputs --}}
                <div id="selected-seat-inputs"></div>

                {{-- Continue Button --}}
                <div class="mt-6 text-right">
                    <button
                        id="continue-booking-button"
                        type="submit"
                        disabled
                        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                        Continue to Payment
                    </button>
                </div>

            </div>

        </form>

        {{-- Seat Information --}}
        <div class="mt-6 text-center text-sm text-gray-400">
            Select available seats to continue with your booking.
        </div>

    </div>
</div>
@endsection