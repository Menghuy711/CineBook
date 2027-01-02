<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-6xl px-4 py-10">

        <!-- Header -->
        <div class="mb-8 rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-violet-900 p-6 text-white shadow-lg sm:p-8">

            <a href="{{ route('admin.bookings.index') }}"
                class="mb-5 inline-flex items-center text-sm font-medium text-indigo-200 transition hover:text-white">
                ← Back to Bookings
            </a>

            <h1 class="text-2xl font-bold sm:text-3xl">
                Booking Details
            </h1>

            <p class="mt-2 text-sm text-indigo-100">
                Review customer reservation and ticket information.
            </p>

            <div class="mt-5">
                <p class="text-sm text-indigo-200">Booking Reference</p>
                <p class="mt-1 text-xl font-bold tracking-wide sm:text-2xl">
                    {{ $booking->booking_reference }}
                </p>
            </div>

        </div>

        <!-- Success and Error Messages -->
        @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
        @endif

        <!-- Booking Status -->
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Booking Status</p>

                <span class="mt-3 inline-flex rounded-full px-3 py-1 text-sm font-semibold
                    {{ $booking->booking_status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $booking->booking_status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $booking->booking_status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                    {{ $booking->booking_status === 'expired' ? 'bg-gray-100 text-gray-700' : '' }}">
                    {{ ucfirst($booking->booking_status) }}
                </span>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Payment Status</p>

                <span class="mt-3 inline-flex rounded-full px-3 py-1 text-sm font-semibold
                    {{ $booking->payment_status === 'paid' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $booking->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $booking->payment_status === 'failed' ? 'bg-red-100 text-red-700' : '' }}">
                    {{ ucfirst($booking->payment_status) }}
                </span>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            <!-- Customer Information -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h2 class="mb-5 text-lg font-bold text-gray-900">
                    Customer Information
                </h2>

                <div class="space-y-4">

                    <div>
                        <p class="text-sm text-gray-500">Customer Name</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->user?->name ?? 'Unknown Customer' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email Address</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->user?->email ?? 'Not available' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Booking Date</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->created_at?->format('F d, Y h:i A') ?? 'Not available' }}
                        </p>
                    </div>

                </div>

            </div>

            <!-- Movie and Showtime Information -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h2 class="mb-5 text-lg font-bold text-gray-900">
                    Movie & Showtime
                </h2>

                <div class="space-y-4">

                    <div>
                        <p class="text-sm text-gray-500">Movie</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime?->movie?->title ?? 'Not available' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Cinema</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime?->hall?->cinema?->name ?? 'Not available' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Hall</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime?->hall?->name ?? 'Not available' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Show Date</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime?->show_date?->format('F d, Y') ?? 'Not available' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Show Time</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->showtime?->start_time
                                ? \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A')
                                : 'Not available' }}
                        </p>
                    </div>

                </div>

            </div>

            <!-- Ticket Information -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">

                <h2 class="mb-5 text-lg font-bold text-gray-900">
                    Ticket Information
                </h2>

                <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-lg bg-slate-50 p-4">
                        <p class="text-sm text-gray-500">Total Seats</p>
                        <p class="mt-1 text-xl font-bold text-gray-900">
                            {{ $booking->bookingSeats->count() }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-slate-50 p-4">
                        <p class="text-sm text-gray-500">Total Amount</p>
                        <p class="mt-1 text-xl font-bold text-indigo-700">
                            ${{ number_format((float) $booking->total_amount, 2) }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-slate-50 p-4">
                        <p class="text-sm text-gray-500">Payment Method</p>
                        <p class="mt-1 text-xl font-bold text-gray-900">
                            {{ ucfirst($booking->payment_method ?? 'Not available') }}
                        </p>
                    </div>

                </div>

                <h3 class="mb-3 font-semibold text-gray-900">
                    Reserved Seats
                </h3>

                <div class="flex flex-wrap gap-3">

                    @forelse ($booking->bookingSeats as $bookingSeat)

                    @if ($bookingSeat->seat)

                    <div class="rounded-lg border border-indigo-200 bg-indigo-50 px-5 py-3 text-center">

                        <p class="text-xs font-medium text-indigo-500">
                            Seat
                        </p>

                        <p class="text-lg font-bold text-indigo-800">
                            {{ $bookingSeat->seat->seat_row }}{{ $bookingSeat->seat->seat_number }}
                        </p>

                    </div>

                    @endif

                    @empty

                    <p class="text-sm text-gray-500">
                        No seat information available.
                    </p>

                    @endforelse

                </div>

            </div>

            <!-- Additional Information -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">

                <h2 class="mb-5 text-lg font-bold text-gray-900">
                    Additional Information
                </h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <p class="text-sm text-gray-500">Booking ID</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            #{{ $booking->id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Ticket Collection Status</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->collected_at ? 'Collected' : 'Not Collected' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Ticket Collection Date</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->collected_at?->format('F d, Y h:i A') ?? 'Not Collected' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Reservation Expiration</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $booking->expires_at?->format('F d, Y h:i A') ?? 'Not applicable' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

        <!-- Footer -->
        <div class="mt-8 flex flex-col justify-between gap-4 sm:flex-row">

            <div>
                @if (
                in_array($booking->booking_status, ['pending', 'confirmed'], true)
                && $booking->collected_at === null
                )
                <form action="{{ route('admin.bookings.cancel', $booking) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to cancel this booking? This action cannot be undone.');">

                    @csrf

                    <button type="submit"
                        class="rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                        Cancel Booking
                    </button>

                </form>
                @endif
            </div>

            <a href="{{ route('admin.bookings.index') }}"
                class="rounded-lg bg-indigo-600 px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-indigo-700">
                ← Back to Booking List
            </a>

        </div>

    </div>

</body>

</html>