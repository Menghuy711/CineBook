<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-[96rem] px-4 py-8 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-violet-900 p-8 text-white shadow-xl">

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
                    Booking Management
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300">
                    View customer bookings, ticket information, payment status, and booking details.
                </p>
            </div>

        </div>

        <!-- Booking Statistics -->
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Bookings
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-slate-900">
                            {{ $bookings->total() }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            All customer booking records
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl">
                        🎟️
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Management Status
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-emerald-600">
                            Active
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            Booking management system
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-2xl">
                        ✓
                    </div>
                </div>
            </div>

        </div>

        <!-- Booking Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <!-- Table Header -->
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-6 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-xl font-bold text-slate-900">
                        All Bookings
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Review customer reservations and payment information.
                    </p>
                </div>

                <span class="w-fit rounded-full bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700">
                    {{ $bookings->total() }} {{ \Illuminate\Support\Str::plural('Booking', $bookings->total()) }}
                </span>

            </div>

            <!-- Mobile / Tablet Scroll Hint -->
            <p class="border-b border-slate-100 bg-slate-50 px-6 py-2 text-xs text-slate-500 lg:hidden">
                Scroll horizontally to view all columns &rarr;
            </p>

            <!-- Table -->
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-100">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Reference
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Customer
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Movie & Showtime
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Cinema & Hall
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Seats
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Amount
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Booking
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Payment
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Collection
                            </th>

                            <th class="whitespace-nowrap px-3.5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500 xl:px-4">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">

                        @forelse ($bookings as $booking)

                        <tr class="transition duration-200 hover:bg-indigo-50/40">

                            <!-- Booking Reference -->
                            <td class="whitespace-nowrap px-3.5 py-4 xl:px-4">
                                <p class="text-sm font-bold text-indigo-700">
                                    {{ $booking->booking_reference }}
                                </p>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $booking->created_at->format('M d, Y') }}
                                </p>
                            </td>

                            <!-- Customer -->
                            <td class="whitespace-nowrap px-3.5 py-4 xl:px-4">
                                <p class="text-sm font-semibold text-slate-900">
                                    {{ $booking->user?->name ?? 'Unknown Customer' }}
                                </p>

                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $booking->user?->email ?? 'N/A' }}
                                </p>
                            </td>

                            <!-- Movie & Showtime -->
                            <td class="min-w-[150px] px-3.5 py-4 xl:px-4">
                                <p class="text-sm font-semibold text-slate-900">
                                    {{ $booking->showtime?->movie?->title ?? 'Movie unavailable' }}
                                </p>

                                @if ($booking->showtime)
                                <p class="mt-0.5 whitespace-nowrap text-xs text-slate-500">
                                    {{ $booking->showtime->show_date?->format('M d, Y') ?? 'Date unavailable' }}
                                    &middot;
                                    {{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}
                                </p>
                                @else
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Showtime unavailable
                                </p>
                                @endif
                            </td>

                            <!-- Cinema & Hall -->
                            <td class="min-w-[150px] px-3.5 py-4 xl:px-4">
                                <p class="text-sm font-medium text-slate-800">
                                    {{ $booking->showtime?->hall?->cinema?->name ?? 'N/A' }}
                                </p>

                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $booking->showtime?->hall?->name ?? 'Hall unavailable' }}
                                </p>
                            </td>

                            <!-- Seats -->
                            <td class="px-3.5 py-4 xl:px-4">
                                <div class="flex flex-wrap gap-1">

                                    @forelse ($booking->bookingSeats as $bookingSeat)

                                    @if ($bookingSeat->seat)
                                    <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700">
                                        {{ $bookingSeat->seat->seat_row }}{{ $bookingSeat->seat->seat_number }}
                                    </span>
                                    @endif

                                    @empty
                                    <span class="text-xs text-slate-400">
                                        No seats
                                    </span>
                                    @endforelse

                                </div>
                            </td>

                            <!-- Amount -->
                            <td class="whitespace-nowrap px-3.5 py-4 text-sm font-bold text-slate-900 xl:px-4">
                                ${{ number_format((float) $booking->total_amount, 2) }}
                            </td>

                            <!-- Booking Status -->
                            <td class="whitespace-nowrap px-3.5 py-4 xl:px-4">

                                @if ($booking->booking_status === 'confirmed')
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    Confirmed
                                </span>

                                @elseif ($booking->booking_status === 'pending')
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                    Pending
                                </span>

                                @elseif ($booking->booking_status === 'cancelled')
                                <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                                    Cancelled
                                </span>

                                @elseif ($booking->booking_status === 'expired')
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                    Expired
                                </span>

                                @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                    {{ ucfirst($booking->booking_status) }}
                                </span>
                                @endif

                            </td>

                            <!-- Payment Status -->
                            <td class="whitespace-nowrap px-3.5 py-4 xl:px-4">

                                @if ($booking->payment_status === 'paid')
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    Paid
                                </span>

                                @elseif ($booking->payment_status === 'pending')
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                    Pending
                                </span>

                                @elseif ($booking->payment_status === 'failed')
                                <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                                    Failed
                                </span>

                                @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                                @endif

                            </td>

                            <!-- Ticket Collection Status -->
                            <td class="whitespace-nowrap px-3.5 py-4 xl:px-4">

                                @if ($booking->collected_at !== null)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    Collected
                                </span>
                                @else
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                    Not Collected
                                </span>
                                @endif

                            </td>

                            <td class="whitespace-nowrap px-3.5 py-4 xl:px-4">
                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                    class="inline-flex items-center rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                    View Details &rarr;
                                </a>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="10" class="px-6 py-20 text-center">

                                <div class="mx-auto max-w-sm">

                                    <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-100 to-violet-100 text-4xl">
                                        🎟️
                                    </div>

                                    <h3 class="text-xl font-bold text-slate-900">
                                        No bookings yet
                                    </h3>

                                    <p class="mt-3 text-sm leading-6 text-slate-500">
                                        There are currently no customer bookings in the system.
                                        New bookings will appear here.
                                    </p>

                                </div>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination Footer -->
            @if ($bookings->hasPages())
            <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
                {{ $bookings->links() }}
            </div>
            @endif

        </div>

        <!-- Footer -->
        <div class="mt-6 text-center">
            <p class="text-xs text-slate-400">
                &copy; {{ date('Y') }} CineBook. Administration Panel.
            </p>
        </div>

    </div>

</body>

</html>
