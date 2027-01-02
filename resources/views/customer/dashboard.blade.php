<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook Customer Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-900">

    <div class="mx-auto max-w-2xl px-4 py-12">

        <div class="rounded-lg bg-white p-8 shadow-sm">

            {{-- Dashboard Heading --}}
            <h1 class="mb-3 text-2xl font-bold">
                CineBook Customer Dashboard
            </h1>

            {{-- Welcome Message --}}
            <p class="mb-2 text-lg">
                Welcome, <strong>{{ auth()->user()?->name ?? 'Guest' }}</strong>!
            </p>

            <p class="mb-6 text-green-700">
                You are logged in as a customer.
            </p>

            {{-- Booking Success Message --}}
            @if (session('success'))
            <div
                class="mb-6 rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-green-700"
                role="status"
                aria-live="polite">
                {{ session('success') }}
            </div>
            @endif

            {{-- Customer Navigation Buttons --}}
            <div class="mb-6 flex flex-wrap gap-3">

                {{-- Browse Showtimes Button --}}
                <a href="{{ route('customer.showtimes.index') }}"
                    class="inline-block rounded-lg bg-amber-500 px-6 py-3 font-semibold text-gray-950 transition hover:bg-amber-400">
                    Browse Showtimes
                </a>

                {{-- My Tickets Button --}}
                <a href="{{ route('bookings.my-tickets') }}"
                    class="inline-block rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                    My Tickets
                </a>

            </div>

            {{-- Logout Button --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                    Logout
                </button>
            </form>

        </div>

    </div>

</body>

</html>